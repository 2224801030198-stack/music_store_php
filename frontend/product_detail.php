<?php
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';

// Lấy ID sản phẩm từ URL và kiểm tra sản phẩm có tồn tại không
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);
if (!$product) {
    echo "<div class='container my-5 text-center'><h4 class='text-danger'>Sản phẩm không tồn tại.</h4></div>";
    require_once '../includes/footer.php';
    exit;
}

// Lấy sản phẩm tương tự (cùng danh mục, trừ sản phẩm hiện tại)
$similarProducts = getProductsByCategory($product['category_id'], 4);
?>

<div class="product-detail-page">
<div class="container my-5">
    <div class="row g-4">
        <!-- Cột trái: Hình ảnh sản phẩm -->
        <div class="col-md-5">
            <div class="product-image-card">
                <?php if ($product['sale_price']): ?>
                    <?php $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100); ?>
                    <div class="discount-badge">-<?= $discount ?>%</div>
                <?php endif; ?>
                <img src="<?= getProductImageUrl($product['thumbnail']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-main-image">
            </div>
        </div>
        
        <!-- Cột phải: Thông tin sản phẩm -->
        <div class="col-md-7">
            <div class="product-info-card">
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="product-description">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>

                <div class="product-features">
                    <div class="feature-item">
                        <span class="feature-icon">✨</span>
                        <span>Chính hãng 100%</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🚚</span>
                        <span>Giao hàng nhanh</span>
                    </div>
                    <div class="feature-item">
                        <span class="feature-icon">🛡️</span>
                        <span>Bảo hành uy tín</span>
                    </div>
                </div>

                <div class="price-section">
                    <?php if ($product['sale_price']): ?>
                        <div class="price-original">Giá gốc: <?= number_format($product['price']) ?> VNĐ</div>
                        <div class="price-sale">Giảm còn: <?= number_format($product['sale_price']) ?> VNĐ</div>
                    <?php else: ?>
                        <div class="price-normal">Giá: <?= number_format($product['price']) ?> VNĐ</div>
                    <?php endif; ?>
                </div>

                <!-- Form thêm sản phẩm vào giỏ hàng -->
                <form action="cart.php" method="post" class="cart-form">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <div class="quantity-wrapper">
                        <label for="quantity">Số lượng:</label>
                        <?php if ($product['stock'] > 0): ?>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="quantity-input">
                        <?php else: ?>
                            <input type="number" id="quantity" name="quantity" value="0" min="1" max="0" class="quantity-input" disabled>
                        <?php endif; ?>
                    </div>
                    <?php if ($product['stock'] > 0): ?>
                        <button type="submit" class="btn-add-to-cart">
                            🛒 THÊM VÀO GIỎ HÀNG
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn-add-to-cart" disabled style="background:#ccc;cursor:not-allowed;">
                            HẾT HÀNG
                        </button>
                        <div class="text-danger mt-2">Sản phẩm đã hết hàng</div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Sản phẩm tương tự: Hiển thị các sản phẩm cùng danh mục (trừ sản phẩm hiện tại) -->
<section class="similar-products my-5">
    <div class="container">
        <h3 class="mb-4 text-dark fw-bold text-center">🎶 Sản phẩm tương tự</h3>
        <div class="row g-4">
            <?php foreach ($similarProducts as $p): if ($p['id'] == $product['id']) continue; ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100">
                        <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="text-decoration-none text-dark">
                            <img src="<?= getProductImageUrl($p['thumbnail']) ?>" class="card-img-top" alt="<?= htmlspecialchars($p['name']) ?>">
                            <div class="card-body text-center">
                                <h5><?= htmlspecialchars($p['name']) ?></h5>
                                <p class="price mb-0">
                                    <?= $p['sale_price'] ? number_format($p['sale_price']) : number_format($p['price']) ?> VNĐ
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
