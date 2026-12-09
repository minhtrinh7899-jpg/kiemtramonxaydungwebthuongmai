<?php
// Controller: nhận request, gọi Model, chọn View để hiển thị
class ProductController
{
    private $products;
    private $categories;

    public function __construct(PDO $db)
    {
        $this->products   = new Product($db);
        $this->categories = new Category($db);
    }

    // Danh sách sản phẩm và lọc theo danh mục
    public function index(): void
    {
        // ?category_id=... ; để trống hoặc không hợp lệ thì hiển thị tất cả
        $categoryId = filter_var($_GET['category_id'] ?? '', FILTER_VALIDATE_INT);
        $categoryId = $categoryId === false ? null : $categoryId;

        $products   = $this->products->getAll($categoryId);
        $categories = $this->categories->getAll();

        // Thông báo chỉ hiện một lần
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require __DIR__ . '/../views/products/index.php';
    }

    // Thêm sản phẩm: GET thì hiện form, POST thì kiểm tra và lưu
    public function create(): void
    {
        $errors = [];
        $old    = ['name' => '', 'price' => '', 'quantity' => '', 'category_id' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (array_keys($old) as $field) {
                $value       = $_POST[$field] ?? '';
                $old[$field] = is_string($value) ? trim($value) : '';
            }

            // Lỗi được gắn theo tên ô để View hiện ngay dưới ô đó
            if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
                $errors['name'] = 'Tên sản phẩm không được để trống và tối đa 150 ký tự.';
            }
            if (!ctype_digit($old['price']) || $old['price'] > 999999999999) {
                $errors['price'] = 'Giá phải là số nguyên từ 0 đến 999.999.999.999.';
            }
            if (!ctype_digit($old['quantity']) || $old['quantity'] > 2147483647) {
                $errors['quantity'] = 'Số lượng phải là số nguyên từ 0 đến 2.147.483.647.';
            }
            if (!ctype_digit($old['category_id']) || !$this->categories->exists((int) $old['category_id'])) {
                $errors['category_id'] = 'Vui lòng chọn một danh mục hợp lệ.';
            }

            if (empty($errors)) {
                $this->products->create(
                    $old['name'],
                    (int) $old['price'],
                    (int) $old['quantity'],
                    (int) $old['category_id']
                );
                $this->setFlash('success', 'Đã lưu sản phẩm “' . $old['name'] . '”.');
                $this->redirect('index.php');
            }
        }

        $categories = $this->categories->getAll(); // dữ liệu cho dropdown

        require __DIR__ . '/../views/products/create.php';
    }

    // Xóa sản phẩm (chỉ nhận POST)
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

        if ($id !== false && $this->products->delete($id)) {
            $this->setFlash('success', 'Đã xóa sản phẩm.');
        } else {
            $this->setFlash('danger', 'Không tìm thấy sản phẩm cần xóa.');
        }

        // Quay lại đúng bộ lọc đang xem
        $categoryId = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT);
        $this->redirect($categoryId === false ? 'index.php' : 'index.php?category_id=' . $categoryId);
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
