<?php

require_once 'core/Controller.php';

class InventoryController extends Controller {
    private function ensureInventorySchema($db) {
        try {
            $cols = $db->query("SHOW COLUMNS FROM inventory_items LIKE 'category'")->fetchAll();
            if (empty($cols)) {
                $db->exec("ALTER TABLE inventory_items ADD COLUMN category VARCHAR(100) NULL DEFAULT NULL AFTER name");
            }
        } catch (Exception $e) {
            // ignore if already present or insufficient permissions
        }
    }

    private function parseCommaList($raw) {
        $items = [];
        $seen = [];
        foreach (explode(',', (string)$raw) as $part) {
            $val = trim($part);
            if ($val !== '') {
                $key = strtolower($val);
                if (!isset($seen[$key])) {
                    $seen[$key] = true;
                    $items[] = $val;
                }
            }
        }
        return $items;
    }

    private function getInventoryMeta($db) {
        require_once __DIR__ . '/../models/Setting.php';
        $settingModel = new Setting();
        $settings = $settingModel->getSettings();

        $units = $this->parseCommaList($settings['custom_units'] ?? 'Nos, Box, Packet, Gram, KG, Litre, ML');
        $categories = $this->parseCommaList($settings['custom_inventory_categories'] ?? '');

        return ['units' => $units, 'categories' => $categories];
    }

    private function saveSettingsMetaColumn($db, $column, $list) {
        require_once __DIR__ . '/../models/Setting.php';
        $settingModel = new Setting();
        $settingModel->getSettings(); // ensures columns exist
        $joined = implode(', ', $list);
        $stmt = $db->prepare("UPDATE settings SET {$column} = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$joined]);
    }

    public function metaJson() {
        $this->requireAuth('admin');
        $db = Database::getInstance()->getConnection();
        $this->ensureInventorySchema($db);
        $meta = $this->getInventoryMeta($db);
        $this->json(['status' => 'success', 'units' => $meta['units'], 'categories' => $meta['categories']]);
    }

    public function addUnit() {
        $this->requireAuth('admin');
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            $this->json(['status' => 'error', 'message' => 'Unit name is required']);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $meta = $this->getInventoryMeta($db);
        $units = $meta['units'];
        foreach ($units as $u) {
            if (strcasecmp($u, $name) === 0) {
                $this->json(['status' => 'success', 'units' => $units, 'unit' => $u, 'message' => 'Unit already exists']);
                return;
            }
        }
        $units[] = $name;
        $this->saveSettingsMetaColumn($db, 'custom_units', $units);
        $this->json(['status' => 'success', 'units' => $units, 'unit' => $name, 'message' => 'Unit added successfully']);
    }

    public function deleteUnit() {
        $this->requireAuth('admin');
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            $this->json(['status' => 'error', 'message' => 'Unit name is required']);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $meta = $this->getInventoryMeta($db);
        $units = array_values(array_filter($meta['units'], function($u) use ($name) {
            return strcasecmp($u, $name) !== 0;
        }));
        $this->saveSettingsMetaColumn($db, 'custom_units', $units);
        $this->json(['status' => 'success', 'units' => $units, 'message' => 'Unit removed']);
    }

    public function addCategory() {
        $this->requireAuth('admin');
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            $this->json(['status' => 'error', 'message' => 'Category name is required']);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $meta = $this->getInventoryMeta($db);
        $categories = $meta['categories'];
        foreach ($categories as $c) {
            if (strcasecmp($c, $name) === 0) {
                $this->json(['status' => 'success', 'categories' => $categories, 'category' => $c, 'message' => 'Category already exists']);
                return;
            }
        }
        $categories[] = $name;
        $this->saveSettingsMetaColumn($db, 'custom_inventory_categories', $categories);
        $this->json(['status' => 'success', 'categories' => $categories, 'category' => $name, 'message' => 'Category added successfully']);
    }

    public function deleteCategory() {
        $this->requireAuth('admin');
        $name = trim((string)($_POST['name'] ?? ''));
        if ($name === '') {
            $this->json(['status' => 'error', 'message' => 'Category name is required']);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $meta = $this->getInventoryMeta($db);
        $categories = array_values(array_filter($meta['categories'], function($c) use ($name) {
            return strcasecmp($c, $name) !== 0;
        }));
        $this->saveSettingsMetaColumn($db, 'custom_inventory_categories', $categories);
        $this->json(['status' => 'success', 'categories' => $categories, 'message' => 'Category removed']);
    }

    public function index() {
        $this->requireAuth('admin');
        $this->view('admin/inventory');
    }

    public function itemsListJson() {
        $this->requireAuth('admin');
        $db = Database::getInstance()->getConnection();
        $this->ensureInventorySchema($db);
        
        $query = "
            SELECT i.*, 
            (
                SELECT MIN(t2.expiry_date)
                FROM inventory_transactions t2
                WHERE t2.inventory_item_id = i.id
                  AND t2.expiry_date IS NOT NULL
                  AND t2.expiry_date >= CURDATE()
                  AND (
                      SELECT SUM(t3.quantity)
                      FROM inventory_transactions t3
                      WHERE t3.inventory_item_id = i.id
                        AND t3.expiry_date = t2.expiry_date
                  ) > 0
            ) as nearest_expiry,
            (
                SELECT SUM(t4.quantity)
                FROM inventory_transactions t4
                WHERE t4.inventory_item_id = i.id
                  AND t4.expiry_date = (
                      SELECT MIN(t5.expiry_date)
                      FROM inventory_transactions t5
                      WHERE t5.inventory_item_id = i.id
                        AND t5.expiry_date IS NOT NULL
                        AND t5.expiry_date >= CURDATE()
                        AND (
                            SELECT SUM(t6.quantity)
                            FROM inventory_transactions t6
                            WHERE t6.inventory_item_id = i.id
                              AND t6.expiry_date = t5.expiry_date
                        ) > 0
                  )
            ) as expiring_qty
            FROM inventory_items i 
            ORDER BY name ASC
        ";
        $stmt = $db->query($query);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->json(['status' => 'success', 'data' => $items]);
    }

    public function transactionsJson($params) {
        $this->requireAuth('admin');
        $item_id = $params['item_id'] ?? null;
        if (!$item_id) {
            $this->json(['status' => 'error', 'message' => 'Item ID required']);
            return;
        }

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        
        $db = Database::getInstance()->getConnection();
        
        // Fetch current stock
        $stmt = $db->prepare("SELECT current_stock FROM inventory_items WHERE id = ?");
        $stmt->execute([$item_id]);
        $current_stock = (float)$stmt->fetchColumn();

        $opening_stock = 0;
        $closing_stock = $current_stock;

        // Base query for transactions
        $query = "
            SELECT t.*, s.name as supplier_name, u.username as chef_name
            FROM inventory_transactions t
            LEFT JOIN suppliers s ON t.supplier_id = s.id
            LEFT JOIN users u ON t.chef_id = u.id
            WHERE t.inventory_item_id = ?
        ";
        $queryParams = [$item_id];

        if ($start_date) {
            $query .= " AND t.created_at >= ?";
            $queryParams[] = $start_date . ' 00:00:00';
            
            // Calculate opening stock: current_stock - SUM(all transactions >= start_date)
            $sum_stmt = $db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM inventory_transactions WHERE inventory_item_id = ? AND created_at >= ?");
            $sum_stmt->execute([$item_id, $start_date . ' 00:00:00']);
            $sum_after_start = (float)$sum_stmt->fetchColumn();
            $opening_stock = $current_stock - $sum_after_start;
        }

        if ($end_date) {
            $query .= " AND t.created_at <= ?";
            $queryParams[] = $end_date . ' 23:59:59';
            
            // Calculate closing stock: current_stock - SUM(all transactions > end_date)
            $sum_stmt = $db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM inventory_transactions WHERE inventory_item_id = ? AND created_at > ?");
            $sum_stmt->execute([$item_id, $end_date . ' 23:59:59']);
            $sum_after_end = (float)$sum_stmt->fetchColumn();
            $closing_stock = $current_stock - $sum_after_end;
        }

        $query .= " ORDER BY t.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute($queryParams);
        $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->json([
            'status' => 'success', 
            'opening_stock' => $opening_stock,
            'closing_stock' => $closing_stock,
            'data' => $transactions
        ]);
    }
    public function expHistoryJson($params) {
        $this->requireAuth('admin');
        $item_id = $params['item_id'] ?? null;
        if (!$item_id) {
            $this->json(['status' => 'error', 'message' => 'Item ID required']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        
        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;

        $whereClause = "t.inventory_item_id = ? AND t.expiry_date IS NOT NULL";
        $queryParams = [$item_id];

        if (!empty($start_date)) {
            $whereClause .= " AND t.created_at >= ?";
            $queryParams[] = $start_date . ' 00:00:00';
        }
        if (!empty($end_date)) {
            $whereClause .= " AND t.created_at <= ?";
            $queryParams[] = $end_date . ' 23:59:59';
        }

        $query = "
            SELECT 
                MAX(t.created_at) as created_at,
                MAX(s.name) as supplier_name,
                t.expiry_date,
                SUM(t.quantity) as quantity,
                MAX(t.notes) as notes,
                MAX(t.inventory_item_id) as inventory_item_id
            FROM inventory_transactions t
            LEFT JOIN suppliers s ON t.supplier_id = s.id
            WHERE $whereClause
            GROUP BY t.expiry_date
            HAVING quantity > 0
            ORDER BY t.expiry_date ASC
        ";
        
        $stmt = $db->prepare($query);
        $stmt->execute($queryParams);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->json(['status' => 'success', 'data' => $data]);
    }

    public function saveItem() {
        $this->requireAuth('admin');
        $id = $_POST['id'] ?? null;
        $name = trim((string)($_POST['name'] ?? ''));
        $category = trim((string)($_POST['category'] ?? ''));
        $category = $category !== '' ? $category : null;
        $unit = trim((string)($_POST['unit'] ?? 'Nos'));
        if ($unit === '') $unit = 'Nos';
        $buying_price_per_unit = $_POST['buying_price_per_unit'] ?? 0;
        $selling_price = $_POST['selling_price'] ?? 0;
        $min_stock_level = $_POST['min_stock_level'] ?? 0;

        if (empty($name)) {
            $this->json(['status' => 'error', 'message' => 'Item name is required']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $this->ensureInventorySchema($db);
        if ($id) {
            $stmt = $db->prepare("UPDATE inventory_items SET name = ?, category = ?, unit = ?, buying_price_per_unit = ?, selling_price = ?, min_stock_level = ? WHERE id = ?");
            $stmt->execute([$name, $category, $unit, $buying_price_per_unit, $selling_price, $min_stock_level, $id]);
            $savedId = (int)$id;
            $msg = 'Item updated successfully';
        } else {
            $stmt = $db->prepare("INSERT INTO inventory_items (name, category, unit, buying_price_per_unit, selling_price, min_stock_level) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $category, $unit, $buying_price_per_unit, $selling_price, $min_stock_level]);
            $savedId = (int)$db->lastInsertId();
            $msg = 'Item added successfully';
        }
        $this->json([
            'status' => 'success',
            'message' => $msg,
            'item' => [
                'id' => $savedId,
                'name' => $name,
                'category' => $category,
                'unit' => $unit,
                'buying_price_per_unit' => $buying_price_per_unit,
                'selling_price' => $selling_price,
                'min_stock_level' => $min_stock_level
            ]
        ]);
    }
    public function markDamage() {
        $this->requireAuth('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $item_id = $_POST['item_id'] ?? null;
            $quantity = floatval($_POST['quantity'] ?? 0);
            $reason = $_POST['reason'] ?? '';
            $expiry_date = $_POST['expiry_date'] ?? null;
            if (empty($expiry_date)) $expiry_date = null;

            if (!$item_id || $quantity <= 0) {
                $this->json(['status' => 'error', 'message' => 'Invalid item or quantity']);
                return;
            }

            $db = Database::getInstance()->getConnection();
            try {
                $db->beginTransaction();

                // Get current stock
                $stmt = $db->prepare("SELECT current_stock FROM inventory_items WHERE id = ? FOR UPDATE");
                $stmt->execute([$item_id]);
                $item = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$item || $item['current_stock'] < $quantity) {
                    throw new Exception('Not enough stock available to mark as damaged');
                }

                $new_stock = $item['current_stock'] - $quantity;
                
                // Update stock
                $updateStmt = $db->prepare("UPDATE inventory_items SET current_stock = ? WHERE id = ?");
                $updateStmt->execute([$new_stock, $item_id]);

                // Log damage transaction
                $logStmt = $db->prepare("INSERT INTO inventory_transactions 
                    (inventory_item_id, transaction_type, quantity, notes, expiry_date, created_at) 
                    VALUES (?, 'damage', ?, ?, ?, NOW())");
                
                $logStmt->execute([
                    $item_id,
                    -$quantity,
                    "Damage/Waste: " . $reason,
                    $expiry_date
                ]);

                $db->commit();
                $this->json(['status' => 'success', 'message' => 'Item moved to damaged stock successfully']);
            } catch (Exception $e) {
                $db->rollBack();
                $this->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        }
    }

    public function manualConsume() {
        $this->requireAuth('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $item_id = (int)($_POST['item_id'] ?? 0);
            $quantity = floatval($_POST['quantity'] ?? 0);
            $entry_type = strtolower(trim((string)($_POST['entry_type'] ?? 'consumption')));
            $reason = trim((string)($_POST['reason'] ?? ''));

            if ($item_id <= 0 || $quantity <= 0) {
                $this->json(['status' => 'error', 'message' => 'Please select a valid item and quantity greater than 0']);
                return;
            }
            if (!in_array($entry_type, ['consumption', 'expired'], true)) {
                $entry_type = 'consumption';
            }

            $db = Database::getInstance()->getConnection();
            try {
                $db->beginTransaction();

                $stmt = $db->prepare("SELECT name, current_stock, unit FROM inventory_items WHERE id = ? FOR UPDATE");
                $stmt->execute([$item_id]);
                $item = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$item) {
                    throw new Exception('Inventory item not found');
                }
                if ((float)$item['current_stock'] < $quantity) {
                    throw new Exception('Not enough stock available (Current: ' . (float)$item['current_stock'] . ' ' . ($item['unit'] ?? '') . ')');
                }

                $new_stock = round((float)$item['current_stock'] - $quantity, 3);
                $updateStmt = $db->prepare("UPDATE inventory_items SET current_stock = ? WHERE id = ?");
                $updateStmt->execute([$new_stock, $item_id]);

                $txType = ($entry_type === 'expired') ? 'damage' : 'adjustment';
                $prefix = ($entry_type === 'expired') ? 'Expired / Waste' : 'Manual Consumption';
                $noteText = $reason !== '' ? ($prefix . ': ' . $reason) : $prefix;

                $logStmt = $db->prepare("INSERT INTO inventory_transactions
                    (inventory_item_id, transaction_type, quantity, notes, created_at)
                    VALUES (?, ?, ?, ?, NOW())");
                $logStmt->execute([$item_id, $txType, -$quantity, $noteText]);

                $db->commit();
                $this->json([
                    'status' => 'success',
                    'new_stock' => $new_stock,
                    'message' => $prefix . ' recorded. Stock reduced to ' . $new_stock . ' ' . ($item['unit'] ?? '')
                ]);
            } catch (Exception $e) {
                $db->rollBack();
                $this->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        }
    }

    public function deleteItem($params) {
        $this->requireAuth('admin');
        $id = $params['id'] ?? null;
        if ($id) {
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("DELETE FROM inventory_items WHERE id = ?");
            $stmt->execute([$id]);
            $this->json(['status' => 'success']);
        } else {
            $this->json(['status' => 'error', 'message' => 'Invalid ID']);
        }
    }

    public function addStock() {
        $this->requireAuth('admin');
        
        $inventory_item_ids = $_POST['inventory_item_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];
        $unit_prices = $_POST['unit_price'] ?? [];
        $expiry_dates = $_POST['expiry_date'] ?? [];
        
        $supplier_id = !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null;
        $notes = $_POST['notes'] ?? '';
        
        if (empty($inventory_item_ids) || !is_array($inventory_item_ids)) {
            $this->json(['status' => 'error', 'message' => 'No items selected for stock addition']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            for ($i = 0; $i < count($inventory_item_ids); $i++) {
                $item_id = $inventory_item_ids[$i];
                $qty = (float)($quantities[$i] ?? 0);
                $price = (float)($unit_prices[$i] ?? 0);
                $expiry = !empty($expiry_dates[$i]) ? $expiry_dates[$i] : null;
                
                if (!$item_id || $qty <= 0) continue;

                // Update stock
                $stmt = $db->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
                $stmt->execute([$qty, $item_id]);

                // Add transaction log
                $stmt = $db->prepare("INSERT INTO inventory_transactions (inventory_item_id, transaction_type, quantity, unit_price, supplier_id, notes, expiry_date) VALUES (?, 'add_stock', ?, ?, ?, ?, ?)");
                $stmt->execute([$item_id, $qty, $price, $supplier_id, $notes, $expiry]);
            }

            $db->commit();
            $this->json(['status' => 'success']);
        } catch (Exception $e) {
            $db->rollBack();
            $this->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function downloadItemsTemplate() {
        $this->requireAuth('admin');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=inventory_items_template.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Name', 'Unit', 'Buying Price', 'Selling Price']);
        fclose($output);
        exit;
    }

    public function importItems() {
        $this->requireAuth('admin');
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['status' => 'error', 'message' => 'Please upload a valid CSV file']);
            return;
        }

        $file = $_FILES['csv_file']['tmp_name'];
        if (($handle = fopen($file, 'r')) !== false) {
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();
            try {
                $header = fgetcsv($handle); // Skip header
                $successCount = 0;
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($data) < 1 || empty(trim($data[0]))) continue;
                    
                    $name = trim($data[0]);
                    $unit = isset($data[1]) && trim($data[1]) !== '' ? trim($data[1]) : 'Nos';
                    $buy = isset($data[2]) ? (float)trim($data[2]) : 0;
                    $sell = isset($data[3]) ? (float)trim($data[3]) : 0;

                    // Check if item exists
                    $stmt = $db->prepare("SELECT id FROM inventory_items WHERE name = ?");
                    $stmt->execute([$name]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($existing) {
                        $upd = $db->prepare("UPDATE inventory_items SET unit=?, buying_price_per_unit=?, selling_price=? WHERE id=?");
                        $upd->execute([$unit, $buy, $sell, $existing['id']]);
                    } else {
                        $ins = $db->prepare("INSERT INTO inventory_items (name, unit, buying_price_per_unit, selling_price, current_stock) VALUES (?, ?, ?, ?, 0)");
                        $ins->execute([$name, $unit, $buy, $sell]);
                    }
                    $successCount++;
                }
                $db->commit();
                fclose($handle);
                $this->json(['status' => 'success', 'message' => "Successfully imported $successCount items"]);
            } catch (Exception $e) {
                $db->rollBack();
                fclose($handle);
                $this->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            $this->json(['status' => 'error', 'message' => 'Failed to open uploaded file']);
        }
    }

    public function downloadStockTemplate() {
        $this->requireAuth('admin');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=add_stock_template.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Item Name', 'Quantity', 'Unit Price', 'Supplier Name', 'Notes']);
        fclose($output);
        exit;
    }

    public function importStock() {
        $this->requireAuth('admin');
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->json(['status' => 'error', 'message' => 'Please upload a valid CSV file']);
            return;
        }

        $file = $_FILES['csv_file']['tmp_name'];
        if (($handle = fopen($file, 'r')) !== false) {
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();
            try {
                $header = fgetcsv($handle); // Skip header
                $successCount = 0;
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($data) < 2 || empty(trim($data[0])) || empty(trim($data[1]))) continue;
                    
                    $itemName = trim($data[0]);
                    $qty = (float)trim($data[1]);
                    if ($qty <= 0) continue;
                    
                    $price = isset($data[2]) ? (float)trim($data[2]) : 0;
                    $supplierName = isset($data[3]) ? trim($data[3]) : '';
                    $notes = isset($data[4]) ? trim($data[4]) : '';

                    // Lookup Item ID
                    $stmtItem = $db->prepare("SELECT id FROM inventory_items WHERE name = ?");
                    $stmtItem->execute([$itemName]);
                    $item = $stmtItem->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$item) {
                        continue; // Skip if item not found
                    }
                    $inventory_item_id = $item['id'];

                    // Lookup Supplier ID
                    $supplier_id = null;
                    if (!empty($supplierName)) {
                        $stmtSupp = $db->prepare("SELECT id FROM suppliers WHERE name = ?");
                        $stmtSupp->execute([$supplierName]);
                        $supp = $stmtSupp->fetch(PDO::FETCH_ASSOC);
                        if ($supp) {
                            $supplier_id = $supp['id'];
                        }
                    }

                    // Update stock
                    $updStock = $db->prepare("UPDATE inventory_items SET current_stock = current_stock + ? WHERE id = ?");
                    $updStock->execute([$qty, $inventory_item_id]);

                    // Add transaction log
                    $insLog = $db->prepare("INSERT INTO inventory_transactions (inventory_item_id, transaction_type, quantity, unit_price, supplier_id, notes) VALUES (?, 'add_stock', ?, ?, ?, ?)");
                    $insLog->execute([$inventory_item_id, $qty, $price, $supplier_id, $notes]);

                    $successCount++;
                }
                $db->commit();
                fclose($handle);
                $this->json(['status' => 'success', 'message' => "Successfully imported $successCount stock additions"]);
            } catch (Exception $e) {
                $db->rollBack();
                fclose($handle);
                $this->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
        } else {
            $this->json(['status' => 'error', 'message' => 'Failed to open uploaded file']);
        }
    }

    // --- Recipes (BOM) ---

    public function getRecipe($params) {
        $this->requireAuth('admin');
        $product_id = $params['product_id'] ?? null;
        if (!$product_id) {
            $this->json(['status' => 'error', 'message' => 'Product ID required']);
            return;
        }
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT pr.*, i.name as item_name, i.unit FROM product_recipes pr JOIN inventory_items i ON pr.inventory_item_id = i.id WHERE pr.product_id = ?");
        $stmt->execute([$product_id]);
        $recipe = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->json(['status' => 'success', 'data' => $recipe]);
    }

    public function saveRecipe() {
        $this->requireAuth('admin');
        $product_id = $_POST['product_id'] ?? null;
        
        $inventory_item_ids = $_POST['inventory_item_id'] ?? [];
        $quantities = $_POST['quantity_required'] ?? [];

        $ingredients = [];
        if (is_array($inventory_item_ids)) {
            for ($i = 0; $i < count($inventory_item_ids); $i++) {
                if (!empty($inventory_item_ids[$i]) && !empty($quantities[$i])) {
                    $ingredients[] = [
                        'inventory_item_id' => $inventory_item_ids[$i],
                        'quantity_required' => $quantities[$i]
                    ];
                }
            }
        }

        if (!$product_id) {
            $this->json(['status' => 'error', 'message' => 'Product ID required']);
            return;
        }

        $db = Database::getInstance()->getConnection();
        $db->beginTransaction();
        try {
            // Remove old recipe
            $stmt = $db->prepare("DELETE FROM product_recipes WHERE product_id = ?");
            $stmt->execute([$product_id]);

            // Insert new ingredients
            if (!empty($ingredients)) {
                $stmt = $db->prepare("INSERT INTO product_recipes (product_id, inventory_item_id, quantity_required) VALUES (?, ?, ?)");
                foreach ($ingredients as $ing) {
                    $stmt->execute([$product_id, $ing['inventory_item_id'], $ing['quantity_required']]);
                }
            }

            $db->commit();
            $this->json(['status' => 'success']);
        } catch (Exception $e) {
            $db->rollBack();
            $this->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
    public function damageReportJson() {
        $this->requireAuth('admin');
        $db = Database::getInstance()->getConnection();
        
        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        
        $where = "t.transaction_type = 'damage'";
        $params = [];
        
        if ($start_date && $end_date) {
            $where .= " AND DATE(t.created_at) BETWEEN ? AND ?";
            $params[] = $start_date;
            $params[] = $end_date;
        } elseif ($start_date) {
            $where .= " AND DATE(t.created_at) >= ?";
            $params[] = $start_date;
        } elseif ($end_date) {
            $where .= " AND DATE(t.created_at) <= ?";
            $params[] = $end_date;
        }

        $query = "
            SELECT 
                i.name as item_name, 
                i.unit,
                i.buying_price_per_unit, 
                SUM(ABS(t.quantity)) as total_damaged_qty, 
                (SUM(ABS(t.quantity)) * i.buying_price_per_unit) as total_value
            FROM inventory_transactions t
            JOIN inventory_items i ON t.inventory_item_id = i.id
            WHERE $where
            GROUP BY t.inventory_item_id
            ORDER BY total_value DESC
        ";
        
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $this->json(['data' => $data]);
    }

    public function consumptionReportJson() {
        $this->requireAuth('admin');
        $db = Database::getInstance()->getConnection();

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        $type_filter = strtolower(trim((string)($_GET['type'] ?? 'all')));

        $where = "1=1";
        $params = [];

        if ($start_date && $end_date) {
            $where .= " AND DATE(t.created_at) BETWEEN ? AND ?";
            $params[] = $start_date;
            $params[] = $end_date;
        } elseif ($start_date) {
            $where .= " AND DATE(t.created_at) >= ?";
            $params[] = $start_date;
        } elseif ($end_date) {
            $where .= " AND DATE(t.created_at) <= ?";
            $params[] = $end_date;
        }

        if ($type_filter === 'consumption') {
            $where .= " AND t.transaction_type = 'adjustment'";
        } elseif ($type_filter === 'expired') {
            $where .= " AND t.transaction_type = 'damage'";
        } elseif ($type_filter === 'kot') {
            $where .= " AND t.transaction_type = 'consume_kot'";
        } elseif ($type_filter === 'purchase') {
            $where .= " AND t.transaction_type = 'add_stock'";
        } elseif ($type_filter === 'manual_all') {
            $where .= " AND t.transaction_type IN ('adjustment', 'damage')";
        }

        $query = "
            SELECT
                t.id,
                t.inventory_item_id,
                i.name as item_name,
                i.unit,
                i.buying_price_per_unit,
                t.transaction_type,
                t.quantity,
                (ABS(t.quantity) * COALESCE(NULLIF(t.unit_price, 0), i.buying_price_per_unit, 0)) as total_value,
                s.name as supplier_name,
                t.notes,
                t.created_at
            FROM inventory_transactions t
            JOIN inventory_items i ON t.inventory_item_id = i.id
            LEFT JOIN suppliers s ON t.supplier_id = s.id
            WHERE $where
            ORDER BY t.created_at DESC, t.id DESC
        ";

        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $this->json(['data' => $data]);
    }
}
