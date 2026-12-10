<?= render_steps(2) ?>

<div class="page-head">
    <h1>Thông tin đặt hàng</h1>
    <p>Nhập tên khách hàng để hoàn tất đơn hàng.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-7 order-2 order-lg-1">
        <div class="panel panel-pad">
            <h2>Thông tin khách hàng</h2>
            <form method="post" action="<?= e(url('order', 'store')) ?>">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label for="customer_name" class="form-label">Họ và tên khách hàng</label>
                    <input type="text" class="form-control" id="customer_name" name="customer_name"
                           maxlength="150" required autocomplete="name" placeholder="Ví dụ: Nguyễn Văn A">
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">Xác nhận đặt hàng</button>
                    <a href="<?= e(url('cart', 'index')) ?>" class="btn btn-ghost btn-lg">Quay lại giỏ hàng</a>
                </div>
            </form>
        </div>
    </div>

    <aside class="col-lg-5 order-1 order-lg-2">
        <div class="panel panel-pad summary">
            <h2>Đơn hàng của bạn</h2>
            <?php foreach ($cart as $item): ?>
                <div class="line-item">
                    <span>
                        <strong><?= e($item['name']) ?></strong>
                        <small class="num"><?= (int) $item['quantity'] ?> × <?= e(money($item['price'])) ?></small>
                    </span>
                    <span class="text-nowrap num fw-bold"><?= e(money($item['price'] * $item['quantity'])) ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-total">
                <span>Tổng cộng</span>
                <span class="price num"><?= e(money($total)) ?></span>
            </div>
        </div>
    </aside>
</div>
