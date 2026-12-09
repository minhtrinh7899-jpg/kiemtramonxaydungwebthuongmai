<?php
require __DIR__ . '/../layouts/header.php';

// Số liệu tóm tắt cho phần đang hiển thị
$categoryNames = array_column($categories, 'name', 'id');
$currentName   = $categoryId !== null ? ($categoryNames[$categoryId] ?? null) : null;
$totalQuantity = array_sum(array_column($products, 'quantity'));
$lowStock      = 5; // số lượng từ mức này trở xuống thì cảnh báo
?>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>

<div class="page-head">
    <div>
        <h1 class="page-title">Sản phẩm</h1>
        <p class="page-sub">
            <?= count($products) ?> sản phẩm<?= $currentName !== null ? ' trong danh mục ' . e($currentName) : '' ?>,
            tổng tồn kho&nbsp;<?= number_format($totalQuantity, 0, ',', '.') ?>
        </p>
    </div>
    <a href="index.php?action=create" class="btn btn-primary">Thêm sản phẩm</a>
</div>

<div class="panel">
    <!-- Lọc sản phẩm theo danh mục -->
    <form method="get" action="index.php" class="filter-bar">
        <label for="filter-category" class="form-label mb-0">Danh mục</label>
        <select id="filter-category" name="category_id" class="form-select">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= e($category['id']) ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Lọc</button>
        <?php if ($categoryId !== null): ?>
            <a href="index.php" class="btn btn-link">Bỏ lọc</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 product-table">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell">Mã</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th class="text-end">Giá</th>
                    <th class="text-end">Tồn kho</th>
                    <th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="6" class="empty">
                        Chưa có sản phẩm nào<?= $categoryId !== null ? ' trong danh mục này' : '' ?>.
                        <a href="index.php?action=create">Thêm sản phẩm</a>
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($products as $product): ?>
                <?php $isLow = $product['quantity'] <= $lowStock; ?>
                <tr>
                    <td class="col-id d-none d-sm-table-cell"><?= e($product['id']) ?></td>
                    <td class="col-name"><?= e($product['name']) ?></td>
                    <td class="col-category"><span class="tag tag-<?= (int) $product['category_id'] % 5 ?>"><?= e($product['category_name']) ?></span></td>
                    <td class="col-price text-end num"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</td>
                    <td class="col-stock text-end num <?= $isLow ? 'stock-low' : '' ?>">
                        <?php if ($isLow): ?>
                            <span class="stock-note"><?= $product['quantity'] == 0 ? 'Hết hàng' : 'Sắp hết' ?></span>
                        <?php endif; ?>
                        <?= e($product['quantity']) ?>
                    </td>
                    <td class="col-action text-end">
                        <form method="post" action="index.php?action=delete" data-name="<?= e($product['name']) ?>"
                              onsubmit="return confirm('Xóa sản phẩm “' + this.dataset.name + '”?');">
                            <input type="hidden" name="id" value="<?= e($product['id']) ?>">
                            <input type="hidden" name="category_id" value="<?= e($categoryId) ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
