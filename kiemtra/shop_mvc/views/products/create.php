<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="form-wrap">
    <h1 class="page-title mb-3">Thêm sản phẩm</h1>

    <form method="post" action="index.php?action=create" class="panel panel-form">
        <div class="mb-3">
            <label for="name" class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                id="name" name="name" maxlength="150" required
                placeholder="Ví dụ: Bàn phím cơ" value="<?= e($old['name']) ?>">
            <div class="invalid-feedback"><?= e($errors['name'] ?? '') ?></div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-7">
                <label for="price" class="form-label">Giá (VNĐ)</label>
                <input type="number" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                    id="price" name="price" min="0" max="999999999999" required value="<?= e($old['price']) ?>">
                <div class="invalid-feedback"><?= e($errors['price'] ?? '') ?></div>
                <div class="form-text num" id="price-preview" aria-live="polite"></div>
            </div>
            <div class="col-sm-5">
                <label for="quantity" class="form-label">Số lượng</label>
                <input type="number" class="form-control <?= isset($errors['quantity']) ? 'is-invalid' : '' ?>"
                    id="quantity" name="quantity" min="0" max="2147483647" required value="<?= e($old['quantity']) ?>">
                <div class="invalid-feedback"><?= e($errors['quantity'] ?? '') ?></div>
            </div>
        </div>

        <div class="mb-4">
            <label for="category_id" class="form-label">Danh mục</label>
            <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>"
                id="category_id" name="category_id" required>
                <option value="">Chọn danh mục</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['id']) ?>" <?= $old['category_id'] === (string) $category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= e($errors['category_id'] ?? '') ?></div>
        </div>

        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
        <a href="index.php" class="btn btn-link">Hủy</a>
    </form>
</div>

<script>
    // Hiện lại giá có dấu chấm phân cách để dễ kiểm tra số lượng chữ số 0
    const price = document.getElementById('price');
    const preview = document.getElementById('price-preview');

    function showPrice() {
        preview.textContent = price.value === '' ? '' : Number(price.value).toLocaleString('vi-VN') + ' ₫';
    }

    price.addEventListener('input', showPrice);
    showPrice();
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>