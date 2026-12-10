<?php
namespace App\Core;

class Controller
{
    protected function view(string $viewName, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $viewName . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            exit('Không tìm thấy giao diện: ' . htmlspecialchars($viewName, ENT_QUOTES, 'UTF-8'));
        }

        require __DIR__ . '/../views/layouts/header.php';
        require $viewFile;
        require __DIR__ . '/../views/layouts/footer.php';
    }

    protected function redirect(string $controller, string $action, array $params = []): void
    {
        header('Location: ' . url($controller, $action, $params));
        exit;
    }

    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Phương thức không được hỗ trợ.');
        }
    }

    protected function checkCsrf(): void
    {
        $token = $_POST['_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf_token'] ?? '', $token)) {
            http_response_code(419);
            exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang và thử lại.');
        }
    }
}
