<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    public function __construct(private Order $orders)
    {
    }

    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            set_flash('error', 'Giỏ hàng đang trống. Vui lòng chọn sản phẩm trước khi đặt hàng.');
            $this->redirect('product', 'index');
        }

        $this->view('orders/checkout', [
            'pageTitle' => 'Thông tin đặt hàng',
            'cart' => $cart,
            'total' => cart_total($cart),
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            set_flash('error', 'Giỏ hàng đang trống, không thể đặt hàng.');
            $this->redirect('product', 'index');
        }

        $customerName = trim($_POST['customer_name'] ?? '');
        if ($customerName === '' || mb_strlen($customerName) > 150) {
            set_flash('error', 'Vui lòng nhập họ tên hợp lệ (tối đa 150 ký tự).');
            $this->redirect('order', 'checkout');
        }

        // Tính lại tổng tiền từ dữ liệu giỏ hàng lưu trên server.
        $total = cart_total($cart);

        try {
            $orderId = $this->orders->create($customerName, $total);

            // Chỉ xóa session sau khi INSERT đơn hàng thành công.
            unset($_SESSION['cart']);
            $_SESSION['last_order'] = [
                'id' => $orderId,
                'customer_name' => $customerName,
                'total' => $total,
                'created_at' => date('d/m/Y H:i:s'),
            ];

            $this->redirect('order', 'success');
        } catch (\Throwable $exception) {
            set_flash('error', 'Đặt hàng chưa thành công. Vui lòng kiểm tra kết nối cơ sở dữ liệu và thử lại.');
            $this->redirect('order', 'checkout');
        }
    }

    public function success(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if (!$order) {
            $this->redirect('product', 'index');
        }

        unset($_SESSION['last_order']);
        $this->view('orders/success', [
            'pageTitle' => 'Đặt hàng thành công',
            'order' => $order,
        ]);
    }
}
