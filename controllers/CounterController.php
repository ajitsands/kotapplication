<?php
require_once __DIR__ . '/../models/Bill.php';
require_once __DIR__ . '/../models/Setting.php';
require_once __DIR__ . '/../models/CounterSession.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';

class CounterController extends Controller {
    public function __construct() {
        if (strpos($_SERVER['REQUEST_URI'], '/counter/print/') !== 0) {
            $this->requireAuth('counter');
            if (!empty($_SESSION['user_id'])) {
                $userModel = new User();
                $userModel->setLoggedIn($_SESSION['user_id'], 1);
            }
        }
    }

    /**
     * Dynamically resolve the cashier's unified active session across any number of logged-in locations.
     */
    private function resolveActiveCounterSession() {
        $cashierId = $_SESSION['user_id'] ?? null;
        if (!$cashierId) {
            return null;
        }
        $csModel = new CounterSession();
        $activeSession = $csModel->getActiveSession($cashierId);
        if ($activeSession) {
            if ($activeSession['status'] === 'close_requested') {
                unset($_SESSION['counter_session_id']);
                return null;
            }
            $_SESSION['counter_session_id'] = $activeSession['id'];
            return (int)$activeSession['id'];
        }
        if (($_SESSION['user_role'] ?? '') === 'counter') {
            $sessionId = $csModel->ensureSession($cashierId);
            $_SESSION['counter_session_id'] = $sessionId;
            return (int)$sessionId;
        }
        return $_SESSION['counter_session_id'] ?? null;
    }

    public function index() {
        $settingsModel = new Setting();
        $settings = $settingsModel->getSettings();

        // Ensure an active shift session exists for cashier users
        $cashierId = $_SESSION['user_id'] ?? null;
        $sessionId = null;
        $pendingApproval = false;
        $activeSession = null;

        if ($cashierId && ($_SESSION['user_role'] ?? '') === 'counter') {
            $csModel = new CounterSession();
            $activeSession = $csModel->getActiveSession($cashierId);
            if ($activeSession && $activeSession['status'] === 'close_requested') {
                $pendingApproval = true;
                unset($_SESSION['counter_session_id']);
            } else {
                $sessionId = $csModel->ensureSession($cashierId);
                $_SESSION['counter_session_id'] = $sessionId;
                $activeSession = $csModel->getSession($sessionId);
            }
        }

        require_once __DIR__ . '/../models/OnlinePlatform.php';
        $platformModel = new OnlinePlatform();
        $platforms = $platformModel->getAllActive();

        $this->render('counter_display', [
            'settings'  => $settings,
            'sessionId' => $sessionId,
            'pendingApproval' => $pendingApproval,
            'activeSession' => $activeSession,
            'platforms' => $platforms,
            'activePage' => 'billing'
        ]);
    }

    public function posIndex() {
        require_once __DIR__ . '/../models/Category.php';
        require_once __DIR__ . '/../models/Product.php';
        require_once __DIR__ . '/../models/OnlinePlatform.php';

        $settingsModel = new Setting();
        $settings = $settingsModel->getSettings();

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $productModel = new Product();
        $products = $productModel->getAll();

        require_once __DIR__ . '/../models/Pack.php';
        $packModel = new Pack();
        $packs = $packModel->getPacksForMenu();

        // Separate normal products from meal packs
        $normalProducts = array_values(array_filter($products, function($p) {
            return empty($p['is_pack']);
        }));

        $orderModel = new Order();
        $tables = $orderModel->getTablesState();

        // Ensure an active shift session exists for cashier users
        $cashierId = $_SESSION['user_id'] ?? null;
        $sessionId = null;
        $pendingApproval = false;
        $activeSession = null;

        if ($cashierId && ($_SESSION['user_role'] ?? '') === 'counter') {
            $csModel = new CounterSession();
            $activeSession = $csModel->getActiveSession($cashierId);
            if ($activeSession && $activeSession['status'] === 'close_requested') {
                $pendingApproval = true;
                unset($_SESSION['counter_session_id']);
            } else {
                $sessionId = $csModel->ensureSession($cashierId);
                $_SESSION['counter_session_id'] = $sessionId;
                $activeSession = $csModel->getSession($sessionId);
            }
        }

        $platformModel = new OnlinePlatform();
        $platforms = $platformModel->getAllActive();

        $this->render('counter_pos', [
            'settings'        => $settings,
            'categories'      => $categories,
            'products'        => $normalProducts,
            'packs'           => $packs,
            'tables'          => $tables,
            'sessionId'       => $sessionId,
            'pendingApproval' => $pendingApproval,
            'activeSession'   => $activeSession,
            'platforms'       => $platforms,
            'activePage'      => 'pos'
        ]);
    }

    public function createPosOrder() {
        require_once __DIR__ . '/../models/Kot.php';
        require_once __DIR__ . '/../services/PrinterService.php';

        $data = $this->getJsonInput();
        $orderType = $data['order_type'] ?? 'take_away';
        $tableNumber = (int)($data['table_number'] ?? 0);
        $platformId = (int)($data['platform_id'] ?? 0);
        $platformOrderNumber = trim($data['platform_order_number'] ?? '');
        $customerName = trim($data['customer_name'] ?? '');
        $customerMobile = trim($data['customer_mobile'] ?? '');
        $items = $data['items'] ?? [];
        $payNow = !empty($data['pay_now']);
        $paymentMethod = $data['payment_method'] ?? 'cash';
        $discountPercent = (float)($data['discount_percent'] ?? 0);
        $deliveryFee = (float)($data['delivery_fee'] ?? 0);
        $serviceFee = (float)($data['service_fee'] ?? 0);
        $discountAmount = (float)($data['discount_amount'] ?? 0);
        $gender = trim($data['gender'] ?? '');
        $printerIp = $data['printer_ip'] ?? null;
        $printerPort = $data['printer_port'] ?? null;

        if (empty($items)) {
            $this->json(['success' => false, 'error' => 'Cart is empty. Please select products.'], 400);
            return;
        }

        if ($orderType === 'dine_in' && $tableNumber <= 0) {
            $this->json(['success' => false, 'error' => 'Please select a valid table for Dine-In.'], 400);
            return;
        }

        if ($orderType === 'online') {
            if ($platformId <= 0 || $platformOrderNumber === '') {
                $this->json(['success' => false, 'error' => 'Platform and Order Number are required for Online Orders.'], 400);
                return;
            }
        }

        $cashierId = $_SESSION['user_id'] ?? null;
        $this->resolveActiveCounterSession();

        // Resolve Pack items if submitted via pack_id
        require_once __DIR__ . '/../models/Pack.php';
        $packModel = new Pack();
        foreach ($items as &$it) {
            if (!empty($it['is_pack']) || !empty($it['pack_id'])) {
                $packId = !empty($it['pack_id']) ? (int)$it['pack_id'] : 0;
                $pInfo = $packId ? $packModel->getById($packId) : null;
                if ($pInfo) {
                    if (empty($it['product_id']) && !empty($pInfo['product_id'])) {
                        $it['product_id'] = (int)$pInfo['product_id'];
                    }
                    if (!isset($it['price'])) {
                        $it['price'] = (float)$pInfo['price'];
                    }
                }
                if (!empty($it['pack_selections']) && is_array($it['pack_selections'])) {
                    $parts = [];
                    foreach ($it['pack_selections'] as $sel) {
                        $q = !empty($sel['quantity']) ? (int)$sel['quantity'] : 1;
                        $n = $sel['product_name'] ?? $sel['name'] ?? 'Item';
                        $parts[] = "{$q}x {$n}";
                    }
                    if (!empty($parts)) {
                        $it['notes'] = implode(', ', $parts);
                    }
                }
            }
        }
        unset($it);

        // Process item prices based on platform markup
        require_once __DIR__ . '/../models/Product.php';
        $productModel = new Product();
        $markupPercent = 0.0;
        if ($orderType === 'online' && $platformId > 0) {
            require_once __DIR__ . '/../models/OnlinePlatform.php';
            $platformModel = new OnlinePlatform();
            $platformData = $platformModel->getById($platformId);
            $markupPercent = (float)($platformData['markup_percent'] ?? 0.0);
        }

        foreach ($items as &$item) {
            $prod = $productModel->getById($item['product_id']);
            $basePrice = (float)($prod['price'] ?? 0.0);
            if ($orderType === 'online') {
                if (!isset($item['price']) || $item['price'] === null) {
                    $item['price'] = ($markupPercent > 0) ? round($basePrice * (1 + $markupPercent / 100), 3) : $basePrice;
                } else {
                    $item['price'] = (float)$item['price'];
                }
            } else {
                // Take Away & Dine In: item prices are strictly the standard catalog price
                $item['price'] = $basePrice;
            }
        }
        unset($item);

        $orderModel = new Order();
        if ($orderType === 'online') {
            $orderId = $orderModel->createOnlineOrder(
                $platformId,
                $platformOrderNumber,
                $customerName !== '' ? $customerName : null,
                $customerMobile !== '' ? $customerMobile : null,
                $deliveryFee,
                $serviceFee,
                $discountAmount
            );
        } else {
            $orderId = $orderModel->createOrder(
                $tableNumber,
                $cashierId,
                $orderType,
                $customerName !== '' ? $customerName : null,
                $customerMobile !== '' ? $customerMobile : null
            );
        }

        if (!$orderId) {
            $this->json(['success' => false, 'error' => 'Failed to initialize order.'], 500);
            return;
        }

        $kotModel = new Kot();
        $kotId = $kotModel->createKot($orderId, $cashierId, $items);

        if (!$kotId) {
            $this->json(['success' => false, 'error' => 'Failed to generate KOT ticket.'], 500);
            return;
        }

        // Print KOT to kitchen printer (strictly target KOT printer from Settings, default 192.168.8.102)
        $kotPrintResult = null;
        try {
            $settingsModel = new Setting();
            $settings = $settingsModel->getSettings();
            $kotTargetIp = !empty($settings['kot_printer_ip']) ? trim($settings['kot_printer_ip']) : '192.168.8.102';
            $kotTargetPort = !empty($settings['kot_printer_port']) ? (int)$settings['kot_printer_port'] : 9100;
            if (($settings['printer_mode'] ?? 'network') !== 'browser') {
                $kotPrintResult = PrinterService::printKot($kotId, $kotTargetIp, $kotTargetPort);
            } else {
                $kotPrintResult = PrinterService::getKotEscPos($kotId, $kotTargetIp, $kotTargetPort);
            }
        } catch (Exception $e) {
            // Silently continue if printer offline
        }

        // If Takeaway, Online, or Dine-in with immediate pay, close order to generate bill
        $billId = null;
        if ($orderType === 'take_away' || $orderType === 'online' || $payNow) {
            $orderModel->closeOrder($orderId);
            $db = Database::getInstance()->getConnection();
            $stmtBill = $db->prepare("SELECT id FROM bills WHERE order_id = ? ORDER BY id DESC LIMIT 1");
            $stmtBill->execute([$orderId]);
            $billRow = $stmtBill->fetch();
            if ($billRow) {
                $billId = (int)$billRow['id'];
            }
        }

        // If Pay Now is selected or auto_print_bill on Takeaway, print bill to Counter / Billing printer (192.168.8.101)
        $billPrintResult = null;
        if ($billId && ($payNow || ($orderType === 'take_away' && !empty($settings['auto_print_bill'])))) {
            if ($payNow) {
                $breakdown = [
                    'cash_amount'   => (float)($data['cash_amount'] ?? 0),
                    'card_amount'   => (float)($data['card_amount'] ?? 0),
                    'qr_amount'     => (float)($data['qr_amount'] ?? 0),
                    'online_amount' => (float)($data['online_amount'] ?? 0)
                ];
                $payPlatformId = (int)($data['online_platform_id'] ?? $data['platform_id'] ?? $platformId);
                $billModel = new Bill();
                $billModel->payBill($billId, $paymentMethod, $discountPercent, $cashierId, $customerName, $customerMobile, $gender, $breakdown, $payPlatformId);
            }
            
            try {
                $billTargetIp = !empty($settings['billing_printer_ip']) ? trim($settings['billing_printer_ip']) : (!empty($printerIp) ? $printerIp : ($settings['printer_ip'] ?? '192.168.8.101'));
                $billTargetPort = !empty($settings['billing_printer_port']) ? (int)$settings['billing_printer_port'] : (!empty($printerPort) ? (int)$printerPort : 9100);

                if (($settings['printer_mode'] ?? 'network') !== 'browser' && ($payNow || !empty($settings['auto_print_bill']))) {
                    $billPrintResult = PrinterService::printBill($billId, $billTargetIp, $billTargetPort);
                } else if (($settings['printer_mode'] ?? 'network') !== 'browser') {
                    $billPrintResult = PrinterService::getBillEscPos($billId, $billTargetIp, $billTargetPort);
                }
            } catch (Exception $e) {}
        }

        $orderInfo = $orderModel->getOrderDetails($orderId);

        $this->json([
            'success'           => true,
            'order_id'          => $orderId,
            'kot_id'            => $kotId,
            'bill_id'           => $billId,
            'token_number'      => $orderInfo['token_number'] ?? null,
            'paid'              => $payNow,
            'kot_print_result'  => $kotPrintResult,
            'bill_print_result' => $billPrintResult,
            'print_result'      => $kotPrintResult,
            'message'           => $payNow ? 'Order placed, sent to KOT, and payment completed!' : 'Order sent to KOT successfully!'
        ]);
    }

    public function billsList() {
        $billModel = new Bill();
        $bills = $billModel->getPendingBills();
        $this->json(['bills' => $bills]);
    }

    public function billDetails($params) {
        $billId = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $bill = $billModel->getBillDetails($billId);
        if ($bill) {
            $this->json(['bill' => $bill]);
        } else {
            $this->json(['error' => 'Bill not found'], 404);
        }
    }

    public function getDeliveryQueue() {
        $startDate = !empty($_GET['start']) ? trim($_GET['start']) : null;
        $endDate = !empty($_GET['end']) ? trim($_GET['end']) : null;
        $orderModel = new Order();
        $orders = $orderModel->getReadyTakeawayOrders($startDate, $endDate);
        $this->json(['orders' => $orders]);
    }

    public function getActiveOnlineOrders() {
        $db = Database::getInstance()->getConnection();
        
        $sql = "SELECT o.id, o.token_number, o.status, p.name as platform_name, o.platform_order_number, 
                       COALESCE(o.delivery_fee, 0.0) as delivery_fee,
                       COALESCE(o.service_fee, 0.0) as service_fee,
                       COALESCE(o.discount_amount, 0.0) as discount_amount,
                       COALESCE(b.grand_total, 0.0) as bill_grand_total,
                       (SELECT COALESCE(SUM(COALESCE(ki.price, IF(p.markup_percent > 0, ROUND(p2.price * (1 + p.markup_percent / 100), 3), p2.price)) * ki.quantity), 0)
                        FROM kot_items ki JOIN kots k ON ki.kot_id = k.id JOIN products p2 ON ki.product_id = p2.id WHERE k.order_id = o.id AND ki.status != 'cancelled') as food_subtotal,
                       (SELECT COUNT(*) FROM kots k JOIN kot_items ki ON k.id = ki.kot_id WHERE k.order_id = o.id AND ki.status = 'pending') as pending_items_count,
                       (SELECT COUNT(*) FROM kots k WHERE k.order_id = o.id) as kot_exists
                FROM orders o
                LEFT JOIN online_platforms p ON o.platform_id = p.id
                LEFT JOIN bills b ON b.order_id = o.id
                WHERE o.order_type = 'online' AND o.status IN ('active', 'closed')
                ORDER BY o.created_at DESC";
                
        $stmt = $db->query($sql);
        $orders = $stmt->fetchAll();

        foreach ($orders as &$ord) {
            $foodSub = (float)$ord['food_subtotal'];
            $disc = (float)$ord['discount_amount'];
            $delFee = (float)$ord['delivery_fee'];
            $servFee = (float)$ord['service_fee'];
            $gross = (float)$ord['bill_grand_total'] > 0 ? (float)$ord['bill_grand_total'] : max(0.0, ($foodSub - $disc) + $servFee + $delFee);
            $ord['gross_total'] = $gross;
            $ord['net_total'] = $gross;
        }
        unset($ord);

        $this->json(['success' => true, 'orders' => $orders]);
    }
    
    public function completeOnlineOrder($params) {
        $orderId = (int)($params['id'] ?? 0);
        $db = Database::getInstance()->getConnection();
        
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("UPDATE orders SET status = 'completed' WHERE id = ? AND order_type = 'online'");
            $stmt->execute([$orderId]);
            
            // Mark KOTs as dispatched to remove them from KOT screen
            $stmtKot = $db->prepare("UPDATE kots SET status = 'dispatched' WHERE order_id = ?");
            $stmtKot->execute([$orderId]);
            
            $stmtKotItems = $db->prepare("UPDATE kot_items ki JOIN kots k ON ki.kot_id = k.id SET ki.status = 'dispatched' WHERE k.order_id = ?");
            $stmtKotItems->execute([$orderId]);

            // Also mark bill as paid if exists
            $stmtBill = $db->prepare("UPDATE bills SET status = 'paid' WHERE order_id = ? AND status = 'pending'");
            $stmtBill->execute([$orderId]);
            
            $db->commit();
            $this->json(['success' => true]);
        } catch (Exception $e) {
            $db->rollBack();
            $this->json(['success' => false, 'error' => 'Database error']);
        }
    }
    
    public function getCompletedTakeaways() {
        $start = $_GET['start'] ?? date('Y-m-d');
        $end = $_GET['end'] ?? date('Y-m-d');
        
        $orderModel = new Order();
        $orders = $orderModel->getCompletedTakeawayOrders($start, $end);
        
        $summary = [
            'total_amount' => 0,
            'total_count' => 0,
            'cash_amount' => 0,
            'cash_count' => 0,
            'card_amount' => 0,
            'card_count' => 0,
            'qr_amount' => 0,
            'qr_count' => 0,
            'online_amount' => 0,
            'online_count' => 0
        ];
        
        foreach ($orders as $o) {
            $amt = (float)$o['grand_total'];
            $method = strtolower($o['payment_method'] ?? 'cash');
            
            $summary['total_amount'] += $amt;
            $summary['total_count']++;
            
            if ($method === 'cash') {
                $summary['cash_amount'] += $amt;
                $summary['cash_count']++;
            } elseif ($method === 'card') {
                $summary['card_amount'] += $amt;
                $summary['card_count']++;
            } elseif ($method === 'online') {
                $summary['online_amount'] += $amt;
                $summary['online_count']++;
            } else {
                $summary['qr_amount'] += $amt;
                $summary['qr_count']++;
            }
        }
        
        $this->json(['orders' => $orders, 'summary' => $summary]);
    }

    public function markDelivered($params) {
        $orderId = (int)($params['id'] ?? 0);
        $orderModel = new Order();
        $success = $orderModel->markOrderCompleted($orderId);
        $this->json(['success' => $success]);
    }

    public function payBill($params) {
        $billId = (int)($params['id'] ?? 0);
        $data = $this->getJsonInput();
        if (empty($data)) {
            $data = $_POST;
        }
        $method = $data['payment_method'] ?? 'cash';
        $discountPercent = (float)($data['discount_percent'] ?? 0.00);
        $customerName = trim($data['customer_name'] ?? '');
        $customerMobile = trim($data['customer_mobile'] ?? '');
        $gender = trim($data['gender'] ?? '');
        $cashierId = $_SESSION['user_id'] ?? null;

        // Safety check: Ensure cashier has an active open session (synced across locations)
        if ($cashierId && ($_SESSION['user_role'] ?? '') === 'counter') {
            $this->resolveActiveCounterSession();
            $csModel = new CounterSession();
            $activeSession = $csModel->getActiveSession($cashierId);
            if (!$activeSession || $activeSession['status'] !== 'open') {
                $this->json(['error' => 'No active open counter session. Cannot perform payments.'], 403);
                return;
            }
        }

        $platformId = !empty($data['platform_id']) ? (int)$data['platform_id'] : (!empty($data['online_platform_id']) ? (int)$data['online_platform_id'] : null);
        $breakdown = [
            'cash_amount'   => (float)($data['cash_amount'] ?? 0),
            'card_amount'   => (float)($data['card_amount'] ?? 0),
            'qr_amount'     => (float)($data['qr_amount'] ?? 0),
            'online_amount' => (float)($data['online_amount'] ?? 0)
        ];

        $billModel = new Bill();
        $success = $billModel->payBill($billId, $method, $discountPercent, $cashierId, $customerName, $customerMobile, $gender, $breakdown, $platformId);
        if ($success) {
            try {
                require_once __DIR__ . '/../services/PrinterService.php';
                $settingsModel = new Setting();
                $settings = $settingsModel->getSettings();
                if (!empty($settings['auto_print_bill']) && ($settings['printer_mode'] ?? 'network') !== 'browser') {
                    $billTargetIp = !empty($settings['billing_printer_ip']) ? $settings['billing_printer_ip'] : ($settings['printer_ip'] ?? '192.168.8.101');
                    $billTargetPort = !empty($settings['billing_printer_port']) ? (int)$settings['billing_printer_port'] : (int)($settings['printer_port'] ?? 9100);
                    PrinterService::printBill($billId, $billTargetIp, $billTargetPort);
                }
            } catch (Exception $e) {}
        }
        $this->json(['success' => $success]);
    }

    public function lookupCustomer() {
        $mobile = $_GET['mobile'] ?? '';
        if (empty($mobile)) {
            $this->json(['success' => false, 'error' => 'Mobile number is required']);
            return;
        }

        $billModel = new Bill();
        $data = $billModel->lookupCustomerByMobile($mobile);

        if ($data) {
            $this->json([
                'success' => true,
                'exists' => true,
                'customer' => $data['customer'],
                'total_spent' => $data['total_spent'],
                'total_discount' => $data['total_discount'],
                'visit_count' => $data['visit_count'],
                'visits' => $data['visits']
            ]);
        } else {
            $this->json([
                'success' => true,
                'exists' => false
            ]);
        }
    }

    public function customersList() {
        $this->requireAuth('counter');
        $billModel = new Bill();
        $customers = $billModel->getCustomersList();
        $this->json(['customers' => $customers]);
    }

    public function updateCustomer($params) {
        $this->requireAuth('admin');
        $id = (int)($params['id'] ?? 0);
        $data = $this->getJsonInput();
        if (empty($data)) {
            $data = $_POST;
        }
        $billModel = new Bill();
        $res = $billModel->updateCustomer(
            $id,
            $data['name'] ?? '',
            $data['mobile'] ?? '',
            $data['gender'] ?? ''
        );
        $this->json($res, $res['success'] ? 200 : 400);
    }

    public function deleteCustomer($params) {
        $this->requireAuth('admin');
        $id = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $ok = $billModel->deleteCustomer($id);
        $this->json(['success' => $ok, 'error' => $ok ? null : 'Customer not found or could not be deleted.'], $ok ? 200 : 400);
    }

    public function exportCustomersVcard() {
        $this->requireAuth('counter');
        $billModel = new Bill();
        $customers = $billModel->getCustomersList();

        $filename = 'Customers_Business_Cards_' . date('Y-m-d') . '.vcf';
        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $escVcard = function($val) {
            $val = str_replace(["\\", "\r\n", "\r", "\n", ";", ","], ["\\\\", "\\n", "\\n", "\\n", "\\;", "\\,"], (string)$val);
            return trim($val);
        };

        $out = '';
        foreach ($customers as $c) {
            $name = trim((string)($c['name'] ?? ''));
            $mobile = trim((string)($c['mobile'] ?? ''));
            if ($mobile === '') continue;
            if ($name === '') $name = $mobile;

            $note = 'Loyalty Visits: ' . (int)($c['visit_count'] ?? 0)
                  . ' | Spent: ' . number_format((float)($c['total_spent'] ?? 0), 3);
            if (!empty($c['gender'])) {
                $note .= ' | Gender: ' . $c['gender'];
            }

            $out .= "BEGIN:VCARD\r\n";
            $out .= "VERSION:3.0\r\n";
            $out .= "N:" . $escVcard($name) . ";;;;\r\n";
            $out .= "FN:" . $escVcard($name) . "\r\n";
            $out .= "TEL;TYPE=CELL:" . $escVcard($mobile) . "\r\n";
            $out .= "NOTE:" . $escVcard($note) . "\r\n";
            $out .= "END:VCARD\r\n";
        }
        echo $out;
        exit;
    }

    public function deleteBill($params) {
        $billId = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $success = $billModel->deleteBill($billId);
        $this->json(['success' => $success]);
    }

    public function mergeBills($params) {
        $tableNumber = (int)($params['table'] ?? 0);
        $billModel = new Bill();
        $success = $billModel->mergeTableBills($tableNumber);
        $this->json(['success' => $success]);
    }

    public function printBill($params) {
        $billId = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $bill = $billModel->getBillDetails($billId);
        if (!$bill) {
            echo "<h1>Bill Not Found</h1>";
            exit;
        }
        $settingsModel = new Setting();
        $settings = $settingsModel->getSettings();
        $this->render('print_bill', ['bill' => $bill, 'settings' => $settings]);
    }

    public function directPrintBill($params) {
        require_once __DIR__ . '/../services/PrinterService.php';
        $billId = (int)($params['id'] ?? 0);
        $ip = $_POST['printer_ip'] ?? $_GET['printer_ip'] ?? null;
        $port = $_POST['printer_port'] ?? $_GET['printer_port'] ?? null;
        $result = PrinterService::printBill($billId, $ip, $port);
        $this->json($result);
    }

    public function getEscPosBill($params) {
        require_once __DIR__ . '/../services/PrinterService.php';
        $billId = (int)($params['id'] ?? 0);
        $result = PrinterService::getBillEscPos($billId);
        $this->json($result);
    }

    public function directPrintOrder($params) {
        require_once __DIR__ . '/../services/PrinterService.php';
        $orderId = (int)($params['id'] ?? 0);
        $ip = $_POST['printer_ip'] ?? $_GET['printer_ip'] ?? null;
        $port = $_POST['printer_port'] ?? $_GET['printer_port'] ?? null;
        $result = PrinterService::printOrder($orderId, $ip, $port);
        $this->json($result);
    }

    public function getEscPosOrder($params) {
        require_once __DIR__ . '/../services/PrinterService.php';
        $orderId = (int)($params['id'] ?? 0);
        $result = PrinterService::getOrderEscPos($orderId);
        $this->json($result);
    }

    public function printOrder($params) {
        $orderId = (int)($params['id'] ?? 0);
        $orderModel = new Order();
        $order = $orderModel->getOrderDetails($orderId);
        if (!$order) {
            echo "<h1>Order Not Found</h1>";
            exit;
        }

        $billModel = new Bill();
        $bill = null;
        if (!empty($order['bill_id'])) {
            $bill = $billModel->getBillDetails($order['bill_id']);
        }

        $settingsModel = new Setting();
        $settings = $settingsModel->getSettings();

        if (!$bill) {
            $subtotal = 0.0;
            if (!empty($order['items'])) {
                foreach ($order['items'] as $item) {
                    $subtotal += (float)($item['subtotal_price'] ?? ($item['price'] * $item['total_quantity']));
                }
            }
            $taxType = $settings['tax_type'] ?? 'VAT';
            $taxAmount = 0.0;
            if ($taxType === 'VAT') {
                $vatPercent = (float)($settings['vat_percent'] ?? 10.00);
                $taxAmount = $subtotal * ($vatPercent / 100.0);
            } else {
                $cgstPercent = (float)($settings['cgst_percent'] ?? 2.50);
                $sgstPercent = (float)($settings['sgst_percent'] ?? 2.50);
                $taxAmount = $subtotal * (($cgstPercent + $sgstPercent) / 100.0);
            }

            $bill = [
                'id' => $order['id'],
                'order_id' => $order['id'],
                'table_number' => $order['table_number'] ?? '-',
                'order_type' => $order['order_type'],
                'platform_name' => $order['platform_name'] ?? null,
                'platform_order_number' => $order['platform_order_number'] ?? null,
                'token_number' => $order['token_number'] ?? null,
                'customer_name' => $order['customer_name'] ?? null,
                'customer_mobile' => $order['customer_mobile'] ?? null,
                'waiter_name' => $order['waiter_name'] ?? 'Self-Order',
                'created_at' => $order['created_at'],
                'status' => $order['status'],
                'payment_method' => $order['payment_method'] ?? 'pending',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'grand_total' => $subtotal + $taxAmount,
                'items' => $order['items'] ?? []
            ];
        } else {
            $bill['order_type'] = $order['order_type'];
            $bill['platform_name'] = $order['platform_name'] ?? null;
            $bill['platform_order_number'] = $order['platform_order_number'] ?? null;
            $bill['token_number'] = $order['token_number'] ?? null;
            if (empty($bill['customer_name'])) $bill['customer_name'] = $order['customer_name'] ?? null;
            if (empty($bill['customer_mobile'])) $bill['customer_mobile'] = $order['customer_mobile'] ?? null;
        }

        $this->render('print_bill', ['bill' => $bill, 'settings' => $settings]);
    }

    public function summary() {
        $startDate = trim((string)($_GET['start_date'] ?? $_GET['date'] ?? ''));
        $endDate   = trim((string)($_GET['end_date'] ?? $_GET['date'] ?? ''));
        $startTime = trim((string)($_GET['start_time'] ?? ''));
        $endTime   = trim((string)($_GET['end_time'] ?? ''));
        $preset    = trim((string)($_GET['preset'] ?? ''));

        if ($startDate === '' || $endDate === '') {
            $shiftWin = getShopShiftWindow('today');
            if ($startDate === '') $startDate = $shiftWin['start_date'];
            if ($endDate === '') $endDate = $shiftWin['end_date'];
            if ($startTime === '') $startTime = $shiftWin['start_time'];
            if ($endTime === '') $endTime = $shiftWin['end_time'];
        }

        $startDateTime = $startTime !== '' ? ($startDate . ' ' . (strlen($startTime) === 5 ? $startTime . ':00' : $startTime)) : ($startDate . ' 00:00:00');
        $endDateTime   = $endTime !== '' ? ($endDate . ' ' . (strlen($endTime) === 5 ? $endTime . ':59' : $endTime)) : ($endDate . ' 23:59:59');

        $userRole = $_SESSION['user_role'] ?? 'counter';
        $userId = $_SESSION['user_id'] ?? 0;
        $billModel = new Bill();

        if ($userRole === 'admin') {
            $onlineData = $billModel->getOnlineOrdersBreakdown($startDateTime, $endDateTime);
            $summary    = $billModel->getCollectionSummary($startDateTime, $endDateTime, null);
            $breakdown  = $billModel->getCashiersBreakdown($startDateTime, $endDateTime);
            $refundTotal = $billModel->getRefundTotal($startDateTime, $endDateTime);

            $summary['refund_total'] = (float)$refundTotal;
            $summary['online_total'] = (float)$onlineData['total'];
            $summary['online_breakdown'] = $onlineData['breakdown'];
            $summary['online_summary'] = $onlineData['summary_totals'] ?? null;
            $summary['online_received_total'] = (float)($summary['online_received_total'] ?? 0.0);
            $summary['online_provider_collections'] = $billModel->getOnlineProviderCollections($startDateTime, $endDateTime);
            // Paid online bills are already included inside grand_total; only add unpaid closed online orders if any
            $unpaidOnlineTotal = (float)($onlineData['unpaid_total'] ?? 0.0);
            $summary['actual_total'] = max(0, (float)$summary['grand_total'] - (float)$refundTotal + $unpaidOnlineTotal);

            $this->json([
                'role' => 'admin',
                'summary' => $summary,
                'breakdown' => $breakdown,
                'range' => ['start_datetime' => $startDateTime, 'end_datetime' => $endDateTime]
            ]);
        } else {
            $this->resolveActiveCounterSession();
            $useLiveSession = ($preset === 'current') || ($startDate === date('Y-m-d') && $endDate === date('Y-m-d') && $startTime === '' && $endTime === '');
            $queryStart = $startDateTime;
            $queryEnd   = $endDateTime;

            if ($useLiveSession) {
                $csModel = new CounterSession();
                $activeSession = $csModel->getActiveSession($userId);
                if (!$activeSession) {
                    $activeSession = $csModel->getLastSession($userId);
                }

                if ($activeSession) {
                    if ($activeSession['status'] === 'open') {
                        $totals = $csModel->refreshSessionTotals($activeSession['id'], null, null, false);
                        $queryStart = !empty($activeSession['opened_at']) ? $activeSession['opened_at'] : $startDateTime;
                        $queryEnd   = date('Y-m-d H:i:s');
                    } else {
                        $totals = [
                            'cash_total' => $activeSession['cash_total'],
                            'card_total' => $activeSession['card_total'],
                            'qr_total' => $activeSession['qr_total'],
                            'online_total' => $activeSession['online_total'] ?? 0.000,
                            'system_total' => $activeSession['system_total']
                        ];
                        $queryStart = !empty($activeSession['opened_at']) ? $activeSession['opened_at'] : $startDateTime;
                        $queryEnd   = !empty($activeSession['closed_at']) ? $activeSession['closed_at'] : $endDateTime;
                    }
                    $summary = [
                        'cash_total' => $totals['cash_total'],
                        'card_total' => $totals['card_total'],
                        'qr_total' => $totals['qr_total'],
                        'online_received_total' => $totals['online_total'] ?? 0.000,
                        'grand_total' => $totals['system_total'],
                        'takeaway_total' => 0.000
                    ];
                } else {
                    $summary = [
                        'cash_total' => 0.000,
                        'card_total' => 0.000,
                        'qr_total' => 0.000,
                        'online_received_total' => 0.000,
                        'grand_total' => 0.000,
                        'takeaway_total' => 0.000
                    ];
                }
            } else {
                $summary = $billModel->getCollectionSummary($queryStart, $queryEnd, $userId);
            }

            $onlineData  = $billModel->getOnlineOrdersBreakdown($queryStart, $queryEnd);
            $refundTotal = $billModel->getRefundTotal($queryStart, $queryEnd);
            $summary['refund_total'] = (float)$refundTotal;
            $summary['online_total'] = (float)$onlineData['total'];
            $summary['online_breakdown'] = $onlineData['breakdown'];
            $summary['online_summary'] = $onlineData['summary_totals'] ?? null;
            $summary['online_received_total'] = (float)($summary['online_received_total'] ?? 0.0);
            $summary['online_provider_collections'] = $billModel->getOnlineProviderCollections($queryStart, $queryEnd);
            // Paid online bills are already included inside grand_total; only add unpaid closed online orders if any
            $unpaidOnlineTotal = (float)($onlineData['unpaid_total'] ?? 0.0);
            $summary['actual_total'] = max(0, (float)$summary['grand_total'] - (float)$refundTotal + $unpaidOnlineTotal);

            $this->json([
                'role' => 'counter',
                'summary' => $summary,
                'breakdown' => [],
                'range' => ['start_datetime' => $queryStart, 'end_datetime' => $queryEnd]
            ]);
        }
    }

    // AJAX: Get current session info + live totals
    public function sessionInfo() {
        $sessionId = $this->resolveActiveCounterSession() ?: ($_SESSION['counter_session_id'] ?? null);
        if (!$sessionId) {
            $this->json(['session' => null]);
            return;
        }
        $startTime = $_GET['start_time'] ?? null;
        $endTime   = $_GET['end_time'] ?? null;

        $csModel = new CounterSession();
        // Preview totals without persisting start_time/end_time window to DB
        $totals  = $csModel->refreshSessionTotals($sessionId, $startTime, $endTime, false);
        $session = $csModel->getSession($sessionId);
        if ($session) {
            $session['daily_breakdown'] = $csModel->getSessionDailyBreakdown(
                $session['cashier_id'],
                !empty($startTime) ? $startTime : $session['opened_at'],
                !empty($endTime) ? $endTime : date('Y-m-d H:i:s')
            );
        }
        $billModel = new Bill();
        $sessStart = !empty($startTime) ? date('Y-m-d', strtotime($startTime)) : date('Y-m-d', strtotime($session['opened_at'] ?? 'today'));
        $sessEnd = !empty($endTime) ? date('Y-m-d', strtotime($endTime)) : date('Y-m-d');
        $onlineData = $billModel->getOnlineOrdersBreakdown($sessStart, $sessEnd);

        $this->json([
            'session'          => $session, 
            'totals'           => $totals,
            'online_summary'   => $onlineData['summary_totals'] ?? null,
            'online_breakdown' => $onlineData['breakdown'] ?? []
        ]);
    }

    // AJAX: Cashier submits close counter request
    public function requestClose() {
        $sessionId = $this->resolveActiveCounterSession() ?: ($_SESSION['counter_session_id'] ?? null);
        if (!$sessionId) {
            $this->json(['success' => false, 'error' => 'No active session']);
            return;
        }
        $data          = $this->getJsonInput();
        $collectedCash = (float)($data['collected_cash'] ?? 0);
        $collectedCard = (float)($data['collected_card'] ?? 0);
        $collectedQr   = (float)($data['collected_qr'] ?? 0);
        $notes         = trim($data['notes'] ?? '');
        $startTime     = $data['start_time'] ?? null;
        $endTime       = $data['end_time'] ?? null;

        $csModel = new CounterSession();
        // Persist window only when actually submitting the close request
        $csModel->refreshSessionTotals($sessionId, $startTime, $endTime, true);
        $success = $csModel->requestClose($sessionId, $collectedCash, $collectedCard, $collectedQr, $notes, $endTime);
        $this->json(['success' => $success]);
    }

    // AJAX Admin: Get pending closures + history
    public function pendingClosures() {
        $this->requireAuth('admin');
        $csModel = new CounterSession();
        $this->json([
            'pending' => $csModel->getPendingClosures(),
            'history' => $csModel->getClosedSessions(30),
        ]);
    }

    // AJAX Admin: Approve a closure
    public function approveClose($params) {
        $this->requireAuth('admin');
        $sessionId = (int)($params['id'] ?? 0);
        $adminId   = $_SESSION['user_id'];
        $csModel   = new CounterSession();
        $success   = $csModel->approveClose($sessionId, $adminId);
        $this->json(['success' => $success]);
    }

    // AJAX Admin: Reject a closure (reopens session)
    public function rejectClose($params) {
        $this->requireAuth('admin');
        $sessionId = (int)($params['id'] ?? 0);
        $csModel   = new CounterSession();
        $success   = $csModel->rejectClose($sessionId);
        $this->json(['success' => $success]);
    }

    // AJAX: Get engaged tables list
    public function engagedTablesList() {
        $orderModel = new Order();
        $tables = $orderModel->getEngagedTables();
        $this->json(['tables' => $tables]);
    }

    // AJAX: Get active/closed order details by ID
    public function orderDetails($params) {
        $orderId = (int)($params['id'] ?? 0);
        $orderModel = new Order();
        $order = $orderModel->getOrderDetails($orderId);
        
        if ($order) {
            $settingsModel = new Setting();
            $settings = $settingsModel->getSettings();
            $taxType = $settings['tax_type'] ?? 'VAT';

            if (!empty($order['bill'])) {
                $b = $order['bill'];
                $order['subtotal'] = (float)$b['subtotal'];
                $order['tax_amount'] = (float)$b['tax_amount'];
                $order['discount_percent'] = (float)$b['discount_percent'];
                $order['discount_amount'] = (float)$b['discount_amount'];
                $order['grand_total'] = (float)$b['grand_total'];
                $order['payment_method'] = $b['payment_method'];
                $order['cash_amount'] = (float)($b['cash_amount'] ?? 0);
                $order['card_amount'] = (float)($b['card_amount'] ?? 0);
                $order['qr_amount'] = (float)($b['qr_amount'] ?? 0);
            } else {
                // Calculate totals from items
                $subtotal = 0.0;
                if (!empty($order['items'])) {
                    foreach ($order['items'] as $item) {
                        $subtotal += (float)($item['subtotal_price'] ?? ($item['price'] * $item['total_quantity']));
                    }
                }
                
                $taxAmount = 0.0;
                if ($taxType === 'VAT') {
                    $vatPercent = (float)($settings['vat_percent'] ?? 10.00);
                    $taxAmount = $subtotal * ($vatPercent / 100.0);
                } else { // GST
                    $cgstPercent = (float)($settings['cgst_percent'] ?? 2.50);
                    $sgstPercent = (float)($settings['sgst_percent'] ?? 2.50);
                    $taxAmount = $subtotal * (($cgstPercent + $sgstPercent) / 100.0);
                }
                
                $order['subtotal'] = $subtotal;
                $order['tax_amount'] = $taxAmount;
                $order['discount_percent'] = 0;
                $order['discount_amount'] = 0;
                $order['grand_total'] = $subtotal + $taxAmount;
            }
            
            $this->json(['order' => $order, 'settings' => $settings]);
        } else {
            $this->json(['error' => 'Order not found'], 404);
        }
    }

    public function confirmOnlineOrder($params) {
        $orderId = (int)($params['id'] ?? 0);
        $db = Database::getInstance()->getConnection();
        
        // Just mark it as 'closed' so it's considered confirmed by the cashier
        $stmt = $db->prepare("UPDATE orders SET status = 'closed' WHERE id = ? AND order_type = 'online'");
        $stmt->execute([$orderId]);
        
        $this->json(['success' => true]);
    }

    public function cancelOrder($params) {
        $orderId = (int)($params['id'] ?? 0);
        $db = Database::getInstance()->getConnection();
        
        // Mark order as cancelled
        $stmt = $db->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
        $stmt->execute([$orderId]);
        
        // Also cancel any KOTs and KOT items
        $stmtKot = $db->prepare("UPDATE kots SET status = 'cancelled' WHERE order_id = ?");
        $stmtKot->execute([$orderId]);
        
        $stmtKotItems = $db->prepare("UPDATE kot_items ki JOIN kots k ON ki.kot_id = k.id SET ki.status = 'cancelled' WHERE k.order_id = ?");
        $stmtKotItems->execute([$orderId]);
        
        $this->json(['success' => true]);
    }

    // AJAX: Cashier closes an active order session and generates a pending bill
    public function closeActiveOrder($params) {
        $orderId = (int)($params['id'] ?? 0);
        $orderModel = new Order();
        $success = $orderModel->closeOrder($orderId);
        $this->json(['success' => $success]);
    }

    // AJAX: Get list of products tagged as counter items
    public function getCounterItems() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT id, name, price FROM products WHERE is_counter_item = 1 ORDER BY name ASC");
        $items = $stmt->fetchAll();
        $this->json(['success' => true, 'items' => $items]);
    }

    public function getAllAvailableProducts() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT id, name, price FROM products WHERE is_available = 1 ORDER BY name ASC");
        $items = $stmt->fetchAll();
        $this->json(['success' => true, 'items' => $items]);
    }

    // AJAX: Add counter items directly to an order/bill
    public function createOnlineOrder() {
        $data = $this->getJsonInput();
        $platformId = (int)($data['platform_id'] ?? 0);
        $platformOrderNumber = trim($data['platform_order_number'] ?? '');
        $customerName = trim($data['customer_name'] ?? '');
        $customerMobile = trim($data['customer_mobile'] ?? '');

        if ($platformId <= 0 || $platformOrderNumber === '') {
            $this->json(['success' => false, 'error' => 'Platform and Order Number are required.']);
            return;
        }

        $orderModel = new Order();
        try {
            $orderId = $orderModel->createOnlineOrder($platformId, $platformOrderNumber, $customerName, $customerMobile);
            $this->json(['success' => true, 'order_id' => $orderId]);
        } catch (Exception $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function removeOrderItem($params) {
        $orderId = (int)($params['id'] ?? 0);
        $data = $this->getJsonInput();
        $productId = (int)($data['product_id'] ?? 0);
        
        if ($orderId <= 0 || $productId <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid parameters.']);
            return;
        }

        $orderModel = new Order();
        $success = $orderModel->removeOrderItem($orderId, $productId);
        
        if ($success) {
            $this->json(['success' => true]);
        } else {
            $this->json(['success' => false, 'error' => 'Failed to remove item.']);
        }
    }

    // AJAX: Add counter items directly to an order/bill
    public function addCounterItems($params) {
        $orderId = (int)($params['id'] ?? 0);
        $data = $this->getJsonInput();
        
        $productId = (int)($data['product_id'] ?? 0);
        $quantity = (int)($data['quantity'] ?? 1);
        
        if ($orderId <= 0 || $productId <= 0 || $quantity <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid parameters.']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        
        // 1. Verify the order exists and is not completed
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND status IN ('active', 'closed')");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        if (!$order) {
            $this->json(['success' => false, 'error' => 'Order not found or already completed.']);
            return;
        }

        // Get product details
        $stmtProd = $db->prepare("SELECT name, price FROM products WHERE id = ? AND (is_available = 1 OR is_counter_item = 1)");
        $stmtProd->execute([$productId]);
        $product = $stmtProd->fetch();
        if (!$product) {
            $this->json(['success' => false, 'error' => 'Product not found or unavailable.']);
            return;
        }

        $db->beginTransaction();
        try {
            $isOnline = ($order['order_type'] === 'online');
            $status = $isOnline ? 'pending' : 'dispatched';
            
            // Look for an existing KOT that hasn't been completed/prepared yet
            $stmtExist = $db->prepare("SELECT id FROM kots WHERE order_id = ? AND status = ? ORDER BY id DESC LIMIT 1");
            $stmtExist->execute([$orderId, $status]);
            $existingKot = $stmtExist->fetch();
            
            if ($existingKot) {
                $kotId = $existingKot['id'];
            } else {
                $kotNumber = 'KOT-CNTR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
                $stmtKot = $db->prepare("INSERT INTO kots (order_id, waiter_id, kot_number, status) VALUES (?, NULL, ?, ?)");
                $stmtKot->execute([$orderId, $kotNumber, $status]);
                $kotId = $db->lastInsertId();
            }

            $itemPrice = (float)($product['price'] ?? 0.0);
            if ($isOnline && !empty($order['platform_id'])) {
                $stmtPlat = $db->prepare("SELECT markup_percent FROM online_platforms WHERE id = ?");
                $stmtPlat->execute([(int)$order['platform_id']]);
                $platRow = $stmtPlat->fetch();
                $markup = (float)($platRow['markup_percent'] ?? 0.0);
                if ($markup > 0) {
                    $itemPrice = round($itemPrice * (1 + $markup / 100), 3);
                }
            }

            $notes = $isOnline ? 'Online Order' : 'Counter Sale';
            
            // Check if item already exists in this KOT with the same status
            $stmtCheckItem = $db->prepare("SELECT id, quantity FROM kot_items WHERE kot_id = ? AND product_id = ? AND status = ?");
            $stmtCheckItem->execute([$kotId, $productId, $status]);
            $existingItem = $stmtCheckItem->fetch();
            
            if ($existingItem) {
                $newQuantity = $existingItem['quantity'] + $quantity;
                $stmtUpdateItem = $db->prepare("UPDATE kot_items SET quantity = ?, price = ?, notes = ? WHERE id = ?");
                $stmtUpdateItem->execute([$newQuantity, $itemPrice, $notes, $existingItem['id']]);
            } else {
                $stmtItem = $db->prepare("INSERT INTO kot_items (kot_id, product_id, quantity, price, status, notes) VALUES (?, ?, ?, ?, ?, ?)");
                $stmtItem->execute([$kotId, $productId, $quantity, $itemPrice, $status, $notes]);
            }

            // 3. Recalculate totals
            $sqlItems = "SELECT SUM(COALESCE(ki.price, IF(o.order_type = 'online' AND op.markup_percent > 0, ROUND(p.price * (1 + op.markup_percent / 100), 3), p.price)) * ki.quantity) as subtotal
                         FROM kot_items ki 
                         JOIN kots k ON ki.kot_id = k.id 
                         JOIN orders o ON k.order_id = o.id
                         LEFT JOIN online_platforms op ON o.platform_id = op.id
                         JOIN products p ON ki.product_id = p.id 
                         WHERE k.order_id = ? AND ki.status != 'cancelled'";
            $stmtSum = $db->prepare($sqlItems);
            $stmtSum->execute([$orderId]);
            $subtotal = (float)$stmtSum->fetchColumn();

            // Get settings for Taxes
            $settingsModel = new Setting();
            $settings = $settingsModel->getSettings();
            $taxType = $settings['tax_type'] ?? 'VAT';
            $taxAmount = 0.0;
            if ($taxType === 'VAT') {
                $vatPercent = (float)($settings['vat_percent'] ?? 10.00);
                $taxAmount = $subtotal * ($vatPercent / 100.0);
            } else { // GST
                $cgstPercent = (float)($settings['cgst_percent'] ?? 2.50);
                $sgstPercent = (float)($settings['sgst_percent'] ?? 2.50);
                $taxAmount = $subtotal * (($cgstPercent + $sgstPercent) / 100.0);
            }
            $grandTotal = $subtotal + $taxAmount;

            // 4. Update the bill if it exists
            $stmtBillCheck = $db->prepare("SELECT id FROM bills WHERE order_id = ? AND status = 'pending'");
            $stmtBillCheck->execute([$orderId]);
            $bill = $stmtBillCheck->fetch();
            if ($bill) {
                $stmtUpdateBill = $db->prepare("UPDATE bills SET subtotal = ?, tax_amount = ?, grand_total = ? WHERE id = ?");
                $stmtUpdateBill->execute([$subtotal, $taxAmount, $grandTotal, $bill['id']]);
            }

            $db->commit();
            $this->json(['success' => true, 'message' => 'Item added successfully.']);
        } catch (Exception $e) {
            $db->rollBack();
            $this->json(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
    }

    public function pendingRefunds() {
        $startDate = !empty($_GET['start']) ? trim($_GET['start']) : (!empty($_GET['start_date']) ? trim($_GET['start_date']) : null);
        $endDate = !empty($_GET['end']) ? trim($_GET['end']) : (!empty($_GET['end_date']) ? trim($_GET['end_date']) : null);
        $billModel = new Bill();
        $refunds = $billModel->getPendingRefunds($startDate, $endDate);
        $this->json(['refunds' => $refunds]);
    }

    public function completedRefunds() {
        $startDate = $_GET['start_date'] ?? date('Y-m-d');
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        $billModel = new Bill();
        $refunds = $billModel->getRefundedItems($startDate, $endDate);
        
        // Calculate total amount for the datatable summary
        $totalAmount = 0;
        foreach ($refunds as $order) {
            $totalAmount += (float)$order['total_refund_amount'];
        }
        
        $this->json([
            'refunds' => $refunds,
            'summary' => [
                'total_refund_amount' => $totalAmount,
                'total_count' => count($refunds)
            ]
        ]);
    }

    public function processRefund($params) {
        $itemId = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $success = $billModel->processRefund($itemId);
        $this->json(['success' => $success]);
    }

    public function processOrderRefund($params) {
        $orderId = (int)($params['id'] ?? 0);
        $billModel = new Bill();
        $success = $billModel->processRefundOrder($orderId);
        $this->json(['success' => $success]);
    }

    public function dispatchDelivery() {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $billId = !empty($_POST['bill_id']) ? (int)$_POST['bill_id'] : null;
        $customerMobile = trim($_POST['customer_mobile'] ?? '');

        if ($orderId <= 0 || empty($customerMobile)) {
            $this->json(['success' => false, 'error' => 'Order ID and Customer Mobile number are required.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();

        // Check if delivery already exists for this order
        $existing = $deliveryModel->getDeliveryByOrderId($orderId);
        if ($existing && in_array($existing['status'], ['pending_pickup', 'out_for_delivery', 'delivered'])) {
            $statusLabel = $existing['status'] === 'delivered' ? 'already delivered' : 'already in delivery queue';
            $this->json(['success' => false, 'error' => "This order is $statusLabel and cannot be queued again."]);
            return;
        }

        $paymentType = ($_POST['payment_type'] ?? 'paid') === 'cod' ? 'cod' : 'paid';
        $codAmount = (float)($_POST['cod_amount'] ?? 0);

        $id = $deliveryModel->createDelivery([
            'order_id' => $orderId,
            'bill_id' => $billId,
            'customer_name' => trim($_POST['customer_name'] ?? ''),
            'customer_mobile' => $customerMobile,
            'customer_address' => trim($_POST['customer_address'] ?? ''),
            'google_maps_link' => trim($_POST['google_maps_link'] ?? ''),
            'delivery_notes' => trim($_POST['delivery_notes'] ?? ''),
            'payment_type' => $paymentType,
            'cod_amount' => $codAmount
        ]);

        if ($id) {
            $this->json(['success' => true, 'delivery_id' => $id]);
        } else {
            $this->json(['success' => false, 'error' => 'Failed to dispatch delivery.']);
        }
    }

    public function pendingCodHandovers() {
        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $drivers = $deliveryModel->getCodPendingHandoverSummary();
        $this->json(['success' => true, 'drivers' => $drivers]);
    }

    public function confirmOrderCodHandover() {
        $deliveryId = (int)($_POST['delivery_id'] ?? 0);
        if ($deliveryId <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid delivery ID.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        require_once __DIR__ . '/../models/CounterSession.php';

        $counterSessionModel = new CounterSession();
        $activeSession = $counterSessionModel->getActiveSession($_SESSION['user_id'] ?? 0);
        $sessionId = $activeSession ? (int)$activeSession['id'] : null;

        $deliveryModel = new Delivery();
        $res = $deliveryModel->confirmSingleDeliveryHandover($deliveryId, $sessionId, $_SESSION['user_id'] ?? null);
        $this->json($res);
    }

    public function confirmCodHandover() {
        $driverId = (int)($_POST['driver_id'] ?? 0);
        if ($driverId <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid driver ID.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        require_once __DIR__ . '/../models/CounterSession.php';

        $counterSessionModel = new CounterSession();
        $activeSession = $counterSessionModel->getActiveSession($_SESSION['user_id'] ?? 0);
        $sessionId = $activeSession ? (int)$activeSession['id'] : null;

        $deliveryModel = new Delivery();
        $res = $deliveryModel->handoverCodCash($driverId, $sessionId, $_SESSION['user_id'] ?? null);
        $this->json($res);
    }

    public function deliverySummaryReport() {
        $startDate = !empty($_GET['start']) ? trim($_GET['start']) : null;
        $endDate = !empty($_GET['end']) ? trim($_GET['end']) : null;

        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $report = $deliveryModel->getDriversPerformanceSummary($startDate, $endDate);
        $this->json(['success' => true, 'report' => $report]);
    }

    public function payoutDriverCommission() {
        $driverId = (int)($_POST['driver_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');

        if ($driverId <= 0 || $amount <= 0) {
            $this->json(['success' => false, 'error' => 'Driver ID and a valid payout amount are required.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $res = $deliveryModel->payoutDriverCommission($driverId, $amount, $notes, $_SESSION['user_id'] ?? null);
        $this->json($res);
    }

    public function createDeliveryRequest() {
        require_once __DIR__ . '/../models/Kot.php';
        require_once __DIR__ . '/../models/Delivery.php';
        require_once __DIR__ . '/../models/Product.php';

        $data = $this->getJsonInput();
        $customerName = trim($data['customer_name'] ?? '');
        $customerMobile = trim($data['customer_mobile'] ?? '');
        $paymentType = ($data['payment_type'] ?? 'cod') === 'paid' ? 'paid' : 'cod';
        $items = $data['items'] ?? [];

        if (empty($customerMobile)) {
            $this->json(['success' => false, 'error' => 'Customer Mobile number is required to send confirmation.'], 400);
            return;
        }

        if (empty($items)) {
            $this->json(['success' => false, 'error' => 'Cart is empty. Please select products.'], 400);
            return;
        }

        try {
            $cashierId = $_SESSION['user_id'] ?? null;
            $productModel = new Product();
            $subtotal = 0;
            $itemsList = [];

            foreach ($items as &$item) {
                $prod = $productModel->getById($item['product_id']);
                $price = (float)($item['price'] ?? $prod['price'] ?? 0.0);
                $qty = (int)($item['quantity'] ?? 1);
                $item['price'] = $price;
                $subtotal += ($price * $qty);
                $itemsList[] = [
                    'name' => $prod['name'] ?? 'Item',
                    'quantity' => $qty,
                    'price' => $price
                ];
            }
            unset($item);

            $settingsModel = new Setting();
            $settings = $settingsModel->getSettings();
            $taxType = $settings['tax_type'] ?? 'VAT';
            $taxPercent = ($taxType === 'VAT') ? (float)($settings['vat_percent'] ?? 10.0) : ((float)($settings['cgst_percent'] ?? 2.5) + (float)($settings['sgst_percent'] ?? 2.5));
            $taxAmount = round($subtotal * ($taxPercent / 100), 3);
            $grandTotal = $subtotal + $taxAmount;
            $currency = $settings['currency_code'] ?? 'BHD';

            // Create order (kept active; held from kitchen via delivery record)
            $orderModel = new Order();
            $orderId = $orderModel->createOrder(0, $cashierId, 'take_away', $customerName ?: null, $customerMobile);
            if (!$orderId) {
                $this->json(['success' => false, 'error' => 'Failed to initialize delivery order.'], 500);
                return;
            }

            $db = Database::getInstance()->getConnection();

            // Get Token Number
            $stmtTok = $db->prepare("SELECT token_number FROM orders WHERE id = ?");
            $stmtTok->execute([$orderId]);
            $tokenNumber = $stmtTok->fetchColumn() ?: $orderId;

            // Create KOT in pending state
            $kotModel = new Kot();
            $kotId = $kotModel->createKot($orderId, $cashierId, $items);

            // Generate confirmation token & delivery record (status: pending_confirmation)
            $confirmToken = bin2hex(random_bytes(16));
            $deliveryModel = new Delivery();
            $deliveryId = $deliveryModel->createDelivery([
                'order_id' => $orderId,
                'customer_name' => $customerName,
                'customer_mobile' => $customerMobile,
                'payment_type' => $paymentType,
                'cod_amount' => ($paymentType === 'cod') ? $grandTotal : 0,
                'status' => 'pending_confirmation',
                'confirm_token' => $confirmToken
            ]);

            // Build URLs
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
            $rootPath = dirname($_SERVER['SCRIPT_NAME'] ?? '');
            $rootPath = ($rootPath === '/' || $rootPath === '\\') ? '' : rtrim($rootPath, '/\\');
            $confirmUrl = $protocol . $host . $rootPath . '/delivery/confirm/' . $confirmToken;

            // Format WhatsApp message
            $cleanPhone = preg_replace('/[^0-9]/', '', $customerMobile);
            if (strlen($cleanPhone) === 8) {
                $cleanPhone = '973' . $cleanPhone;
            }
            $msg = "Hello " . ($customerName ?: 'Customer') . "! 👋\n";
            $msg .= "Thank you for your order with " . ($settings['restaurant_name'] ?? 'us') . "!\n\n";
            $msg .= "🛍️ *Order #" . $tokenNumber . "*\n";
            foreach ($itemsList as $it) {
                $msg .= "• " . $it['quantity'] . "x " . $it['name'] . " (" . number_format($it['price'] * $it['quantity'], 3) . " " . $currency . ")\n";
            }
            $msg .= "\n💰 *Total: " . number_format($grandTotal, 3) . " " . $currency . "*\n";
            $msg .= "💵 Payment: " . ($paymentType === 'cod' ? 'Cash on Delivery (COD)' : 'Already Paid') . "\n\n";
            $msg .= "📍 *Please tap the link below to confirm your order and send your delivery location:*\n";
            $msg .= $confirmUrl . "\n\nThank you!";

            $waUrl = "https://api.whatsapp.com/send?phone=" . urlencode($cleanPhone) . "&text=" . urlencode($msg);

            $this->json([
                'success' => true,
                'order_id' => $orderId,
                'token_number' => $tokenNumber,
                'delivery_id' => $deliveryId,
                'confirm_token' => $confirmToken,
                'confirm_url' => $confirmUrl,
                'whatsapp_url' => $waUrl,
                'message_text' => $msg
            ]);
        } catch (Throwable $e) {
            $this->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function getDeliveryRequests() {
        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $requests = $deliveryModel->getDeliveryRequests();
        $this->json(['success' => true, 'requests' => $requests]);
    }

    public function sendDeliveryRequestToKot() {
        $deliveryId = (int)($_POST['delivery_id'] ?? 0);
        if ($deliveryId <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid delivery ID.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $res = $deliveryModel->sendDeliveryRequestToKot($deliveryId, $_SESSION['user_id'] ?? null);
        $this->json($res);
    }

    public function manualUpdateDeliveryLocation() {
        $deliveryId = (int)($_POST['delivery_id'] ?? 0);
        $googleMapsLink = trim($_POST['google_maps_link'] ?? '');
        $address = trim($_POST['customer_address'] ?? '');
        $notes = trim($_POST['delivery_notes'] ?? '');

        if ($deliveryId <= 0) {
            $this->json(['success' => false, 'error' => 'Invalid delivery ID.']);
            return;
        }

        require_once __DIR__ . '/../models/Delivery.php';
        $deliveryModel = new Delivery();
        $res = $deliveryModel->manualUpdateDeliveryLocation($deliveryId, $googleMapsLink, $address, $notes);
        $this->json($res);
    }
}
