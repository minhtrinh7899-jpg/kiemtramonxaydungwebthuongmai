<div class="page-head">
    <h1>Danh sách sản phẩm</h1>
    <p>Chọn số lượng rồi thêm vào giỏ hàng. Sản phẩm đã có trong giỏ sẽ được cộng dồn số lượng.</p>
</div>

<?php if (empty($products)): ?>
    <div class="panel empty">
        <div class="keycap" aria-hidden="true">📦</div>
        <h2>Chưa có sản phẩm</h2>
        <p class="text-soft mb-0">Hãy thêm dữ liệu vào bảng <code>products</code> hoặc import lại <code>database.sql</code>.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($products as $product):
            $stock = (int) $product['quantity'];
            [$emoji, $tone] = product_icon($product['name']);
            $stockClass = $stock < 1 ? 'is-out' : ($stock <= 10 ? 'is-low' : '');
            $stockText = $stock < 1 ? 'Hết hàng' : ($stock <= 10 ? 'Sắp hết: còn ' . $stock : 'Còn ' . $stock . ' sản phẩm');
        ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <article class="product-card">
                    <div class="keycap <?= e($tone) ?>" aria-hidden="true"><?= $emoji ?></div>
                    <h2><?= e($product['name']) ?></h2>
                    <div class="price num"><?= e(money($product['price'])) ?></div>
                    <div class="stock <?= $stockClass ?>"><?= e($stockText) ?></div>

                    <form method="post" action="<?= e(url('cart', 'add')) ?>" class="add-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <div class="qty">
                            <button type="button" data-step="-1" aria-label="Giảm số lượng">−</button>
                            <input type="number" name="quantity" value="1" min="1" max="<?= max(1, $stock) ?>" aria-label="Số lượng">
                            <button type="button" data-step="1" aria-label="Tăng số lượng">+</button>
                        </div>
                        <button class="btn btn-primary js-add flex-grow-1" type="submit" <?= $stock < 1 ? 'disabled' : '' ?>>Thêm vào giỏ</button>
                    </form>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
