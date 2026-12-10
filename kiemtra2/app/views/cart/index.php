<?= render_steps(1) ?>

<div class="page-head">
    <h1>Giỏ hàng của bạn</h1>
    <p>Kiểm tra sản phẩm và số lượng trước khi đặt hàng.</p>
</div>

<?php if (empty($cart)): ?>
    <div class="panel empty">
        <div class="keycap" aria-hidden="true">🛒</div>
        <h2>Giỏ hàng đang trống</h2>
        <p class="text-soft">Bạn chưa thêm sản phẩm nào.</p>
        <a href="<?= e(url('product', 'index')) ?>" class="btn btn-primary">Chọn sản phẩm</a>
    </div>
<?php else:
    $itemCount = 0;
    foreach ($cart as $item) { $itemCount += (int) $item['quantity']; }
?>
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="panel overflow-hidden">
                <table class="table cart-table">
                    <thead>
                        <tr>
                            <th scope="col">Sản phẩm</th>
                            <th scope="col" class="text-end">Đơn giá</th>
                            <th scope="col" class="text-center">Số lượng</th>
                            <th scope="col" class="text-end">Thành tiền</th>
                            <th scope="col"><span class="visually-hidden">Thao tác</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item): [$emoji, $tone] = product_icon($item['name']); ?>
                            <tr>
                                <td class="item-td">
                                    <div class="item-cell">
                                        <span class="keycap sm <?= e($tone) ?>" aria-hidden="true"><?= $emoji ?></span>
                                        <?= e($item['name']) ?>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap num" data-label="Đơn giá"><?= e(money($item['price'])) ?></td>
                                <td class="text-center num fw-bold" data-label="Số lượng"><?= (int) $item['quantity'] ?></td>
                                <td class="text-end text-nowrap num fw-bold" data-label="Thành tiền"><?= e(money($item['price'] * $item['quantity'])) ?></td>
                                <td class="text-end">
                                    <form method="post" action="<?= e(url('cart', 'remove')) ?>" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-remove" aria-label="Xóa <?= e($item['name']) ?> khỏi giỏ hàng">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="<?= e(url('product', 'index')) ?>" class="btn btn-ghost mt-3">← Tiếp tục mua hàng</a>
        </div>

        <aside class="col-lg-4">
            <div class="panel panel-pad summary">
                <h2>Tóm tắt đơn hàng</h2>
                <div class="summary-row"><span>Số sản phẩm</span><span class="num"><?= $itemCount ?></span></div>
                <div class="summary-total">
                    <span>Tổng tiền</span>
                    <span class="price num"><?= e(money($total)) ?></span>
                </div>
                <a href="<?= e(url('order', 'checkout')) ?>" class="btn btn-primary btn-lg w-100 mt-4">Tiến hành đặt hàng</a>
            </div>
        </aside>
    </div>
<?php endif; ?>
