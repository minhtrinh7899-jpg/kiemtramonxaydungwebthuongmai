<?php
declare(strict_types=1);

use App\Core\Database;
use App\Models\Order;
use App\Models\Product;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;

session_start();

// Tự động nạp class theo cấu trúc thư mục app/.
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/../app/helpers.php';

$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
define('BASE_URL', rtrim($basePath, '/') ?: '');

try {
    $db = Database::connect();
    $productModel = new Product($db);
    $orderModel = new Order($db);

    $productController = new ProductController($productModel);
    $cartController = new CartController($productModel);
    $orderController = new OrderController($orderModel);

    $controller = $_GET['controller'] ?? 'product';
    $action = $_GET['action'] ?? 'index';

    $routes = [
        'product' => [
            'index' => [$productController, 'index'],
        ],
        'cart' => [
            'index' => [$cartController, 'index'],
            'add' => [$cartController, 'add'],
            'remove' => [$cartController, 'remove'],
        ],
        'order' => [
            'checkout' => [$orderController, 'checkout'],
            'store' => [$orderController, 'store'],
            'success' => [$orderController, 'success'],
        ],
    ];

    if (!isset($routes[$controller][$action])) {
        http_response_code(404);
        echo 'Không tìm thấy trang yêu cầu.';
        exit;
    }

    [$target, $method] = $routes[$controller][$action];
    $target->$method();
} catch (Throwable $exception) {
    http_response_code(500);
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Lỗi</title>';
    echo '<div style="max-width:700px;margin:50px auto;font:16px Arial">';
    echo '<h2>Không thể tải website</h2>';
    echo '<p>Hãy kiểm tra MySQL đã chạy và đã import file database.sql vào phpMyAdmin.</p>';
    echo '<p>Đồng thời kiểm tra thông tin kết nối trong app/config/database.php.</p>';
    echo '</div></html>';
}
