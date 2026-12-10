<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Shop Mini') ?> - SHOP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('shop-mini.css')) ?>" rel="stylesheet">
</head>

<body>
    <header class="topbar">
        <div class="container d-flex align-items-center justify-content-between py-2">
            <a class="brand" href="<?= e(url('product', 'index')) ?>">
                <span class="brand-key" aria-hidden="true">S</span>SHOP
            </a>
            <nav class="topnav" aria-label="Điều hướng chính">
                <a href="<?= e(url('product', 'index')) ?>">Sản phẩm</a>
                <a class="cart-pill" href="<?= e(url('cart', 'index')) ?>">
                    Giỏ hàng <span class="cart-count num"><?= cart_count() ?></span>
                </a>
            </nav>
        </div>
    </header>
    <main class="page container py-4 py-md-5">
        <?php $flash = get_flash(); ?>
        <?php if ($flash): $isError = $flash['type'] === 'error'; ?>
            <div class="notice <?= $isError ? 'is-error' : 'is-success' ?> alert-dismissible fade show" role="<?= $isError ? 'alert' : 'status' ?>">
                <span class="notice-icon" aria-hidden="true"><?= $isError ? '!' : '✓' ?></span>
                <span><?= e($flash['message']) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
            </div>
        <?php endif; ?>