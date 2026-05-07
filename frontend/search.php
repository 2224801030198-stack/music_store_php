<?php
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';

// Trang tìm kiếm sản phẩm: lấy từ khóa và hiển thị kết quả
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$limit = 24; // Giới hạn 24 sản phẩm
$products = [];
if ($q !== '') {
    // Tìm kiếm sản phẩm theo tên với LIKE, sắp xếp mới nhất
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY created_at DESC LIMIT ?");
    $like = "%$q%";
    $stmt->bindParam(1, $like, PDO::PARAM_STR);
    $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="search-page">
    <!-- Search Hero -->
    <div class="search-hero">
        <div class="container">
            <div class="search-hero-content">
                <h1 class="search-title">
                    <?php if($q === ''): ?>
                        <span class="search-icon">🔍</span> Tìm Kiếm Sản Phẩm
                    <?php else: ?>
                        <span class="search-icon">🔍</span> Kết Quả Tìm Kiếm
                    <?php endif; ?>
                </h1>
                <?php if($q !== ''): ?>
                    <p class="search-subtitle">Tìm thấy <strong><?= count($products) ?></strong> sản phẩm cho từ khóa "<strong><?= htmlspecialchars($q) ?></strong>"</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container search-content">
        <?php if($q === ''): ?>
            <!-- Empty Search State -->
            <div class="empty-search-state">
                <div class="empty-icon">🎵</div>
                <h2>Bạn đang tìm kiếm gì?</h2>
                <p>Nhập từ khóa vào ô tìm kiếm ở trên để bắt đầu tìm sản phẩm</p>
                <div class="quick-links">
                    <h3>Gợi ý cho bạn:</h3>
                    <div class="tags">
                        <a href="<?= BASE_URL ?>frontend/search.php?q=guitar" class="tag">Guitar</a>
                        <a href="<?= BASE_URL ?>frontend/search.php?q=piano" class="tag">Piano</a>
                        <a href="<?= BASE_URL ?>frontend/search.php?q=microphone" class="tag">Microphone</a>
                        <a href="<?= BASE_URL ?>frontend/search.php?q=headphone" class="tag">Headphone</a>
                        <a href="<?= BASE_URL ?>frontend/search.php?q=plugin" class="tag">Plugin</a>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>frontend/products.php" class="btn-browse">Xem tất cả sản phẩm</a>
            </div>
        <?php else: ?>
            <?php if(empty($products)): ?>
                <!-- No Results State -->
                <div class="no-results-state">
                    <div class="no-results-icon">😔</div>
                    <h2>Không tìm thấy kết quả</h2>
                    <p>Rất tiếc, không có sản phẩm nào khớp với "<strong><?= htmlspecialchars($q) ?></strong>"</p>
                    <div class="suggestions">
                        <h3>Gợi ý:</h3>
                        <ul>
                            <li>Kiểm tra lại chính tả từ khóa</li>
                            <li>Thử sử dụng từ khóa ngắn gọn hơn</li>
                            <li>Duyệt qua các danh mục sản phẩm</li>
                        </ul>
                    </div>
                    <div class="action-buttons">
                        <a href="/frontend/products.php" class="btn-primary-action">Xem tất cả sản phẩm</a>
                        <a href="/frontend/categories.php" class="btn-secondary-action">Xem danh mục</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Results Grid -->
                <div class="search-results-header">
                    <div class="results-info">
                        <span class="results-count"><?= count($products) ?> sản phẩm</span>
                        <span class="results-divider">•</span>
                        <span class="results-query">"<?= htmlspecialchars($q) ?>"</span>
                    </div>
                    <a href="<?= BASE_URL ?>frontend/products.php" class="btn-view-all">Xem tất cả sản phẩm</a>
                </div>

                <div class="search-results-grid">
                    <?php foreach($products as $p): ?>
                        <?php
                        $detail = BASE_URL . 'frontend/product_detail.php?id=' . $p['id'];
                        
                        // Tính % giảm giá nếu có
                        $discount = 0;
                        if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']) {
                            $discount = round((1 - ($p['sale_price'] / $p['price'])) * 100);
                        }
                        ?>
                        <div class="search-product-card">
                            <a href="<?= $detail ?>" class="card-link">
                                <?php if($discount > 0): ?>
                                    <div class="discount-badge">-<?= $discount ?>%</div>
                                <?php endif; ?>
                                <div class="card-image">
                                    <img src="<?= getProductImageUrl($p['thumbnail']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
                                </div>
                                <div class="card-content">
                                    <h3 class="card-title"><?= htmlspecialchars($p['name']) ?></h3>
                                    <p class="card-desc"><?= htmlspecialchars(mb_strimwidth(strip_tags($p['description'] ?? ''), 0, 100, '...')) ?></p>
                                    <div class="card-footer">
                                        <div class="price-info">
                                            <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                                                <span class="price-original"><?= number_format($p['price']) ?>đ</span>
                                                <span class="price-sale"><?= number_format($p['sale_price']) ?>đ</span>
                                            <?php else: ?>
                                                <span class="price-sale"><?= number_format($p['price']) ?>đ</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="card-actions">
                                            <span class="btn-view">Xem chi tiết →</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
