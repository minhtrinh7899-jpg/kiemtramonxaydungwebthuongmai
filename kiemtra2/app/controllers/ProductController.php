<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct(private Product $products)
    {
    }

    public function index(): void
    {
        $this->view('products/index', [
            'pageTitle' => 'Danh sách sản phẩm',
            'products' => $this->products->getAll(),
        ]);
    }
}
