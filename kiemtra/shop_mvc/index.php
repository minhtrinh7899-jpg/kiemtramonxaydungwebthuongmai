<?php
// Điểm vào duy nhất (router): mọi request đi qua đây rồi chuyển đến Controller
session_start();

require __DIR__ . '/config/database.php';
require __DIR__ . '/models/Category.php';
require __DIR__ . '/models/Product.php';
require __DIR__ . '/controllers/ProductController.php';

// Mã hóa dữ liệu trước khi in ra HTML (chống XSS)
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

try {
    $db = Database::connect();
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Không kết nối được CSDL: ' . e($ex->getMessage()));
}

$controller = new ProductController($db);

switch ($_GET['action'] ?? 'index') {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        http_response_code(404);
        echo '404 - Không tìm thấy trang';
}
