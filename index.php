<?php
// Support local PHP built-in web server static files bypass
if (php_sapi_name() === 'cli-server') {
    $filePath = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($filePath)) {
        return false;
    }
}

// Bootstrap the application
require_once 'config.php';
require_once 'core/Database.php';
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'core/Model.php';
require_once 'core/helpers.php';
require_once 'models/OnlinePlatform.php';

// Safe class autoloader for models, core, and controllers
spl_autoload_register(function ($class) {
    $candidates = [
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/core/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php'
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Create directories for uploads if not exists
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// Instantiate router
$router = new Router();

// Views / Dashboard Routes
$router->add('GET', '/', 'HomeController@index');
$router->add('GET', '/login', 'HomeController@loginView');
$router->add('POST', '/login', 'HomeController@loginSubmit');
$router->add('GET', '/logout', 'HomeController@logout');
$router->add('GET', '/download/driver-apk', 'HomeController@downloadDriverApk');
$router->add('GET', '/download-driver', 'HomeController@downloadDriverApk');
$router->add('GET', '/download/admin-apk', 'HomeController@downloadAdminApk');
$router->add('GET', '/download-admin', 'HomeController@downloadAdminApk');
$router->add('GET', '/download/waiter-apk', 'HomeController@downloadWaiterApk');
$router->add('GET', '/download-waiter', 'HomeController@downloadWaiterApk');

// Waiter App & Driver Direct Routes
$router->add('GET', '/waiter-app', function() {
    $file = file_exists(__DIR__ . '/waiter-app-dist/index.html') ? __DIR__ . '/waiter-app-dist/index.html' : __DIR__ . '/waiter-app/dist/index.html';
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    readfile($file);
    exit;
});
$router->add('GET', '/waiter', function() {
    header('Location: /waiter-app');
    exit;
});
$router->add('GET', '/sands-kot-printer-driver', function() {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/sands-kot-printer-driver/index.html');
    exit;
});
$router->add('GET', '/driver', function() {
    header('Content-Type: text/html; charset=utf-8');
    readfile(__DIR__ . '/sands-kot-printer-driver/index.html');
    exit;
});
$router->add('POST', '/sands-kot-printer-driver/activate.php', function() {
    require __DIR__ . '/sands-kot-printer-driver/activate.php';
    exit;
});
$router->add('POST', '/sands-kot-printer-driver/activate', function() {
    require __DIR__ . '/sands-kot-printer-driver/activate.php';
    exit;
});

// Admin Panel Routes
$router->add('GET', '/admin', 'AdminController@index');
$router->add('GET', '/admin/products/list', 'AdminController@productsListJson');
$router->add('POST', '/admin/settings', 'AdminController@saveSettings');
$router->add('POST', '/admin/categories', 'AdminController@saveCategory');
$router->add('POST', '/admin/categories/reorder', 'AdminController@reorderCategory');
$router->add('POST', '/admin/categories/sort', 'AdminController@updateCategorySort');
$router->add('POST', '/admin/categories/delete/:id', 'AdminController@deleteCategory');
$router->add('POST', '/admin/products', 'AdminController@saveProduct');
$router->add('POST', '/admin/products/reorder', 'AdminController@reorderProduct');
$router->add('POST', '/admin/products/sort', 'AdminController@updateProductSort');
$router->add('POST', '/admin/products/delete/:id', 'AdminController@deleteProduct');
$router->add('POST', '/admin/tables', 'AdminController@addTable');
$router->add('POST', '/admin/tables/delete/:id', 'AdminController@deleteTable');
$router->add('POST', '/admin/users', 'AdminController@addUser');
$router->add('POST', '/admin/users/delete/:id', 'AdminController@deleteUser');
$router->add('POST', '/admin/users/status/:id', 'AdminController@toggleUserStatus');
$router->add('POST', '/admin/users/reset-password/:id', 'AdminController@resetUserPassword');
$router->add('POST', '/admin/platforms', 'AdminController@savePlatform');
$router->add('POST', '/admin/platforms/delete/:id', 'AdminController@deletePlatform');
$router->add('POST', '/admin/platforms/status/:id', 'AdminController@togglePlatformStatus');
$router->add('POST', '/user/change-password', 'HomeController@changePassword');
$router->add('GET', '/admin/tax-report/json', 'AdminController@taxReportJson');
$router->add('GET', '/admin/analytics/json', 'AdminController@analyticsJson');
$router->add('GET', '/admin/waiter-performance/json', 'AdminController@waiterPerformanceJson');
$router->add('POST', '/admin/printer/test', 'AdminController@testPrinter');
$router->add('GET', '/admin/printer/test', 'AdminController@testPrinter');
$router->add('POST', '/admin/clear-transactions', 'AdminController@clearTransactions');
$router->add('POST', '/admin/transactions/delete/:id', 'AdminController@deleteSingleTransaction');
$router->add('POST', '/counter/transactions/delete/:id', 'AdminController@deleteSingleTransaction');
$router->add('POST', '/admin/transactions/cancel/:id', 'AdminController@cancelSingleTransaction');
$router->add('POST', '/counter/transactions/cancel/:id', 'AdminController@cancelSingleTransaction');
$router->add('POST', '/admin/generate-demo-data', 'AdminController@generateDemoData');
$router->add('GET', '/admin/generate-demo-data', function() {
    require_once __DIR__ . '/seed_demo_data.php';
    exit;
});


// Inventory & Supplier Routes
$router->add('GET', '/admin/suppliers/list', 'SupplierController@suppliersListJson');
$router->add('POST', '/admin/suppliers', 'SupplierController@saveSupplier');
$router->add('POST', '/admin/suppliers/delete/:id', 'SupplierController@deleteSupplier');

$router->add('GET', '/admin/inventory/items/list', 'InventoryController@itemsListJson');
$router->add('POST', '/admin/inventory/items', 'InventoryController@saveItem');
$router->add('POST', '/admin/inventory/items/delete/:id', 'InventoryController@deleteItem');
$router->add('GET', '/admin/inventory/items/template', 'InventoryController@downloadItemsTemplate');
$router->add('POST', '/admin/inventory/items/import', 'InventoryController@importItems');
$router->add('GET', '/admin/inventory/meta', 'InventoryController@metaJson');
$router->add('POST', '/admin/inventory/units/add', 'InventoryController@addUnit');
$router->add('POST', '/admin/inventory/units/delete', 'InventoryController@deleteUnit');
$router->add('POST', '/admin/inventory/categories/add', 'InventoryController@addCategory');
$router->add('POST', '/admin/inventory/categories/delete', 'InventoryController@deleteCategory');
$router->add('GET', '/admin/inventory/transactions/:item_id', 'InventoryController@transactionsJson');
$router->add('GET', '/admin/inventory/exp-history/:item_id', 'InventoryController@expHistoryJson');
$router->add('POST', '/admin/inventory/damage', 'InventoryController@markDamage');
$router->add('POST', '/admin/inventory/consume', 'InventoryController@manualConsume');
$router->add('GET', '/admin/inventory/damage/report', 'InventoryController@damageReportJson');
$router->add('GET', '/admin/inventory/consumption/report', 'InventoryController@consumptionReportJson');

$router->add('POST', '/admin/inventory/stock/add', 'InventoryController@addStock');
$router->add('GET', '/admin/inventory/stock/template', 'InventoryController@downloadStockTemplate');
$router->add('POST', '/admin/inventory/stock/import', 'InventoryController@importStock');

$router->add('GET', '/admin/inventory/recipes/:product_id', 'InventoryController@getRecipe');
$router->add('POST', '/admin/inventory/recipes', 'InventoryController@saveRecipe');

$router->add('GET', '/admin/reports/kpi/chef', 'ReportsController@chefKpiJson');
$router->add('GET', '/admin/reports/kpi/chef/details/:id', 'ReportsController@chefDetailsJson');
$router->add('GET', '/admin/reports/kpi/supplier', 'ReportsController@supplierKpiJson');
$router->add('GET', '/admin/reports/profitability', 'ReportsController@profitabilityJson');
$router->add('GET', '/admin/reports/kpi/product-sales', 'ReportsController@productSalesKpiJson');
$router->add('GET', '/admin/reports/item-insights', 'ReportsController@itemInsightsJson');
$router->add('GET', '/admin/reports/transactions', 'ReportsController@transactionsJson');
$router->add('GET', '/counter/reports/transactions', 'ReportsController@transactionsJson');
$router->add('GET', '/reports/transactions', 'ReportsController@transactionsJson');
$router->add('GET', '/admin/reports/total-collection', 'ReportsController@totalCollectionJson');
$router->add('GET', '/counter/reports/total-collection', 'ReportsController@totalCollectionJson');
$router->add('GET', '/reports/total-collection', 'ReportsController@totalCollectionJson');
$router->add('GET', '/reports/total-collection/export', 'ReportsController@totalCollectionExport');

// Petty Cash Routes (Admin & Counter only)
$router->add('GET', '/petty-cash', 'PettyCashController@index');
$router->add('GET', '/admin/petty-cash', 'PettyCashController@index');
$router->add('GET', '/counter/petty-cash', 'PettyCashController@index');
$router->add('GET', '/petty-cash/list', 'PettyCashController@listJson');
$router->add('POST', '/petty-cash/store', 'PettyCashController@store');
$router->add('POST', '/petty-cash/delete/:id', 'PettyCashController@delete');
$router->add('GET', '/admin/order/:id', 'CounterController@orderDetails');
$router->add('GET', '/api/order/:id', 'CounterController@orderDetails');
$router->add('GET', '/print/order/:id', 'CounterController@printOrder');
$router->add('GET', '/counter/print/order/:id', 'CounterController@printOrder');
$router->add('GET', '/admin/print/order/:id', 'CounterController@printOrder');


// KOT Operations Routes
$router->add('GET', '/kot', 'KotController@index');
$router->add('GET', '/kot/items', 'KotController@itemsList');
$router->add('GET', '/kot/completed', 'KotController@completedList');
$router->add('POST', '/kot/items/ready/:id', 'KotController@markItemReady');
$router->add('POST', '/kot/ready/:id', 'KotController@markKotReady');
$router->add('POST', '/kot/dispatch/:id', 'KotController@dispatchKot');
$router->add('POST', '/kot/remove/:id', 'KotController@dispatchKot');
$router->add('GET', '/kot/print/:id', 'KotController@printKot');
$router->add('GET', '/kot/direct-print/:id', 'KotController@directPrint');
$router->add('POST', '/kot/direct-print/:id', 'KotController@directPrint');
$router->add('GET', '/kot/escpos/:id', 'KotController@getEscPos');
$router->add('POST', '/kot/items/delete/:id', 'KotController@deleteItem');
$router->add('POST', '/kot/delete/:id', 'KotController@deleteKot');
$router->add('GET', '/kot/products/list', 'KotController@productsListJson');
$router->add('POST', '/kot/products/toggle/:id', 'KotController@toggleProductAvailability');

// Counter & Billing Routes
$router->add('GET', '/counter', 'CounterController@index');
$router->add('GET', '/counter/pos', 'CounterController@posIndex');
$router->add('POST', '/counter/order/create-pos', 'CounterController@createPosOrder');
$router->add('GET', '/counter/bills', 'CounterController@billsList');
$router->add('GET', '/counter/summary', 'CounterController@summary');
$router->add('GET', '/counter/bill/:id', 'CounterController@billDetails');
$router->add('GET', '/counter/customer/lookup', 'CounterController@lookupCustomer');
$router->add('GET', '/counter/customers', 'CounterController@customersList');
$router->add('GET', '/customers/export-vcard', 'CounterController@exportCustomersVcard');
$router->add('GET', '/counter/customers/export-vcard', 'CounterController@exportCustomersVcard');
$router->add('POST', '/admin/customers/update/:id', 'CounterController@updateCustomer');
$router->add('POST', '/admin/customers/delete/:id', 'CounterController@deleteCustomer');
$router->add('GET', '/counter/print/:id', 'CounterController@printBill');
$router->add('GET', '/counter/direct-print/:id', 'CounterController@directPrintBill');
$router->add('POST', '/counter/direct-print/:id', 'CounterController@directPrintBill');
$router->add('GET', '/counter/escpos-bill/:id', 'CounterController@getEscPosBill');
$router->add('GET', '/counter/direct-print-order/:id', 'CounterController@directPrintOrder');
$router->add('POST', '/counter/direct-print-order/:id', 'CounterController@directPrintOrder');
$router->add('GET', '/counter/escpos-order/:id', 'CounterController@getEscPosOrder');
$router->add('POST', '/counter/pay/:id', 'CounterController@payBill');
$router->add('POST', '/counter/bills/delete/:id', 'CounterController@deleteBill');
$router->add('POST', '/counter/bills/merge/:table', 'CounterController@mergeBills');
$router->add('GET', '/counter/session', 'CounterController@sessionInfo');
$router->add('POST', '/counter/session/close', 'CounterController@requestClose');
$router->add('GET', '/counter/session/pending', 'CounterController@pendingClosures');
$router->add('POST', '/counter/session/approve/:id', 'CounterController@approveClose');
$router->add('POST', '/counter/session/reject/:id', 'CounterController@rejectClose');
$router->add('GET', '/counter/engaged-tables', 'CounterController@engagedTablesList');
$router->add('GET', '/counter/order/:id', 'CounterController@orderDetails');
$router->add('POST', '/counter/order/online/confirm/:id', 'CounterController@confirmOnlineOrder');
$router->add('POST', '/counter/order/cancel/:id', 'CounterController@cancelOrder');
$router->add('POST', '/counter/order/close/:id', 'CounterController@closeActiveOrder');
$router->add('GET', '/counter/products/counter-items', 'CounterController@getCounterItems');
$router->add('GET', '/counter/products/all-available', 'CounterController@getAllAvailableProducts');
$router->add('POST', '/counter/order/add-counter-items/:id', 'CounterController@addCounterItems');
$router->add('POST', '/counter/order/remove-item/:id', 'CounterController@removeOrderItem');
$router->add('GET', '/counter/delivery-queue', 'CounterController@getDeliveryQueue');
$router->add('GET', '/counter/completed-takeaways', 'CounterController@getCompletedTakeaways');
$router->add('GET', '/counter/online-orders/active', 'CounterController@getActiveOnlineOrders');
$router->add('POST', '/counter/order/online/complete/:id', 'CounterController@completeOnlineOrder');
$router->add('POST', '/counter/order/online/create', 'CounterController@createOnlineOrder');
$router->add('POST', '/counter/delivery-queue/deliver/:id', 'CounterController@markDelivered');
$router->add('GET', '/counter/refunds/pending', 'CounterController@pendingRefunds');
$router->add('GET', '/counter/refunds/completed', 'CounterController@completedRefunds');
$router->add('POST', '/counter/refunds/pay/:id', 'CounterController@processRefund');
$router->add('POST', '/counter/refunds/pay-order/:id', 'CounterController@processOrderRefund');

// Delivery Driver App Routes
$router->add('GET', '/delivery', 'DeliveryController@index');
$router->add('GET', '/delivery/login', 'DeliveryController@loginView');
$router->add('POST', '/delivery/login', 'DeliveryController@loginSubmit');
$router->add('GET', '/delivery/logout', 'DeliveryController@logout');
$router->add('GET', '/delivery/api/dashboard', 'DeliveryController@dashboardData');
$router->add('POST', '/delivery/api/claim/:id', 'DeliveryController@claimDelivery');
$router->add('POST', '/delivery/api/deliver/:id', 'DeliveryController@markDelivered');
$router->add('GET', '/delivery/api/history', 'DeliveryController@historyData');
$router->add('GET', '/delivery/api/ledger', 'DeliveryController@ledgerData');
$router->add('GET', '/delivery/confirm/:token', 'DeliveryController@customerConfirmView');
$router->add('POST', '/delivery/confirm/:token', 'DeliveryController@customerConfirmSubmit');

// Delivery Counter Operations
$router->add('POST', '/counter/delivery/dispatch', 'CounterController@dispatchDelivery');
$router->add('POST', '/admin/delivery/dispatch', 'CounterController@dispatchDelivery');
$router->add('GET', '/counter/delivery/pending-handovers', 'CounterController@pendingCodHandovers');
$router->add('POST', '/counter/delivery/confirm-handover', 'CounterController@confirmCodHandover');
$router->add('POST', '/counter/delivery/confirm-order-handover', 'CounterController@confirmOrderCodHandover');
$router->add('POST', '/admin/delivery/confirm-order-handover', 'CounterController@confirmOrderCodHandover');
$router->add('GET', '/counter/delivery/summary', 'CounterController@deliverySummaryReport');
$router->add('POST', '/counter/delivery/payout', 'CounterController@payoutDriverCommission');
$router->add('POST', '/counter/order/create-delivery-request', 'CounterController@createDeliveryRequest');
$router->add('GET', '/counter/delivery/requests', 'CounterController@getDeliveryRequests');
$router->add('POST', '/counter/delivery/send-request-kot', 'CounterController@sendDeliveryRequestToKot');
$router->add('POST', '/counter/delivery/manual-location', 'CounterController@manualUpdateDeliveryLocation');
// Waiter App & Customer API Routes
$router->add('POST', '/api/login', 'ApiController@login');
$router->add('POST', '/api/logout', 'ApiController@logout');
$router->add('GET', '/api/logout', 'ApiController@logout');
$router->add('GET', '/api/user', 'ApiController@user');
$router->add('GET', '/api/settings', 'ApiController@settings');
$router->add('GET', '/api/categories', 'ApiController@categories');
$router->add('GET', '/api/products', 'ApiController@products');
$router->add('GET', '/api/tables', 'ApiController@tables');
$router->add('GET', '/api/orders/active/:table', 'ApiController@getActiveOrder');
$router->add('POST', '/api/orders', 'ApiController@createOrder');
$router->add('POST', '/api/orders/close/:id', 'ApiController@closeOrder');
$router->add('POST', '/api/orders/customer/:id', 'ApiController@updateOrderCustomer');
$router->add('POST', '/api/orders/cancel/:id', 'ApiController@cancelOrder');
$router->add('GET', '/api/notifications', 'ApiController@getWaiterNotifications');
$router->add('POST', '/api/notifications/dispatch', 'ApiController@dispatchKotItem');
$router->add('POST', '/api/notifications/dispatch/:id', 'ApiController@dispatchKotItem');
$router->add('GET', '/api/orders/status/:id', 'ApiController@getOrderStatus');
$router->add('GET', '/api/orders/mobile/:mobile', 'ApiController@getActiveOrderByMobile');
$router->add('POST', '/api/orders/received/:id', 'ApiController@customerItemReceived');
$router->add('POST', '/api/activate-license', 'ApiController@activateLicense');
// Catch-all Customer Web Menu for scanned QR code (e.g. /customer/5)
$router->add('GET', '/customer/:table', 'HomeController@customerView');
$router->add('GET', '/takeaway', 'HomeController@takeawayView');

// Meal Packs Admin & Public API Routes
$router->add('GET', '/admin/packs', 'AdminController@packsListJson');
$router->add('POST', '/admin/packs/save', 'AdminController@savePack');
$router->add('POST', '/admin/packs/toggle/:id', 'AdminController@togglePack');
$router->add('POST', '/admin/packs/delete/:id', 'AdminController@deletePack');
$router->add('GET', '/api/packs', 'ApiController@getPacks');

// Admin Mobile/Web App Routes
$router->add('GET', '/admin-app', 'AdminAppController@index');
$router->add('POST', '/api/admin-app/login', 'AdminAppController@login');
$router->add('GET', '/api/admin-app/dashboard', 'AdminAppController@getDashboardData');
$router->add('GET', '/api/admin-app/collection', 'AdminAppController@getCollectionSummary');
$router->add('GET', '/api/admin-app/tables', 'AdminAppController@getEngagedTables');
$router->add('GET', '/api/admin-app/online-orders', 'AdminAppController@getOnlineOrders');
$router->add('GET', '/api/admin-app/takeaways', 'AdminAppController@getTakeaways');
$router->add('GET', '/api/admin-app/closures', 'AdminAppController@getClosures');
$router->add('POST', '/api/admin-app/closures/approve/:id', 'AdminAppController@approveClosure');
$router->add('POST', '/api/admin-app/closures/reject/:id', 'AdminAppController@rejectClosure');
$router->add('GET', '/api/admin-app/order/:id', 'AdminAppController@orderDetails');

// Check for license expiry
try {
    require_once 'models/Setting.php';
    $settingModel = new Setting();
    $settings = $settingModel->getSettings();
    $expiryDate = $settings['software_expiry_date'] ?? null;
    
    if ($expiryDate) {
        $today = date('Y-m-d');
        if ($today > $expiryDate) {
            $isSuperAdmin = isset($_SESSION['username']) && $_SESSION['username'] === 'superadmin';
            
            // Get clean URI path
            $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
            $prefix = ($scriptDir === '/') ? '' : $scriptDir;
            $cleanUri = '/' . rtrim(ltrim(preg_replace('/^' . preg_quote($prefix, '/') . '/', '', $requestUri), '/'), '/');
            
            // Allow login, logout, and login submission
            $allowedRoutes = ['/login', '/logout', '/api/login'];
            if (!$isSuperAdmin && !in_array($cleanUri, $allowedRoutes)) {
                if (strpos($cleanUri, '/api/') === 0) {
                    header('Content-Type: application/json');
                    http_response_code(403);
                    echo json_encode(['error' => 'Software license has expired. Please contact your vendor at 97335078079.']);
                    exit;
                }
                require_once 'views/license_expired.php';
                exit;
            }
        }
    }
} catch (Exception $e) {
    // Database or column doesn't exist yet (e.g. during initial install)
}

// Dispatch current request
$router->handle($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
