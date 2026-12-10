<?= render_steps(3) ?>

<div class="receipt">
    <div class="keycap tone-screen" aria-hidden="true">✓</div>
    <h1>Đặt hàng thành công!</h1>
    <p class="text-center text-soft mb-0">Cảm ơn <?= e($order['customer_name']) ?> đã mua hàng.</p>

    <dl class="receipt-lines">
        <div><dt>Mã đơn hàng</dt><dd class="num">#<?= (int) $order['id'] ?></dd></div>
        <div><dt>Khách hàng</dt><dd><?= e($order['customer_name']) ?></dd></div>
        <div><dt>Thời gian</dt><dd class="num"><?= e($order['created_at']) ?></dd></div>
        <div class="grand"><dt>Tổng tiền</dt><dd class="num"><?= e(money($order['total'])) ?></dd></div>
    </dl>
</div>

<div class="receipt-actions">
    <p class="text-soft small">Đơn hàng đã được lưu vào cơ sở dữ liệu và giỏ hàng đã được xóa.</p>
    <a href="<?= e(url('product', 'index')) ?>" class="btn btn-primary btn-lg">Tiếp tục mua hàng</a>
</div>
