<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class CartController extends Controller
{
    public function __construct(private Product $products)
    {
    }

    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('cart/index', [
            'pageTitle' => 'Giỏ hàng',
            'cart' => $cart,
            'total' => cart_total($cart),
        ]);
    }

    public function add(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $addQuantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $addQuantity = $addQuantity === false || $addQuantity === null ? 1 : $addQuantity;

        if (!$productId || $addQuantity < 1) {
            set_flash('error', 'Thông tin sản phẩm hoặc số lượng không hợp lệ.');
            $this->redirect('product', 'index');
        }

        $product = $this->products->find((int) $productId);
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại.');
            $this->redirect('product', 'index');
        }

        if ((int) $product['quantity'] < 1) {
            set_flash('error', 'Sản phẩm đã hết hàng.');
            $this->redirect('product', 'index');
        }

        $cart = $_SESSION['cart'] ?? [];
        $currentQuantity = isset($cart[$productId]) ? (int) $cart[$productId]['quantity'] : 0;

        // Không cho số lượng trong giỏ vượt quá số lượng còn trong kho.
        if ($currentQuantity + $addQuantity > (int) $product['quantity']) {
            set_flash('error', 'Số lượng yêu cầu vượt quá số lượng sản phẩm còn trong kho.');
            $this->redirect('product', 'index');
        }

        if (isset($cart[$productId])) {
            // Nếu sản phẩm đã có, cộng số lượng vào dòng hiện tại.
            $cart[$productId]['quantity'] += $addQuantity;
        } else {
            // Lưu id, tên, giá và số lượng sản phẩm vào session.
            $cart[$productId] = [
                'id' => (int) $product['id'],
                'name' => $product['name'],
                'price' => (float) $product['price'],
                'quantity' => $addQuantity,
            ];
        }

        $_SESSION['cart'] = $cart;
        set_flash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
        $this->redirect('cart', 'index');
    }

    public function remove(): void
    {
        $this->requirePost();
        $this->checkCsrf();

        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        if ($productId && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            set_flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        } else {
            set_flash('error', 'Không tìm thấy sản phẩm trong giỏ hàng.');
        }

        $this->redirect('cart', 'index');
    }
}
