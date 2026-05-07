<?php
// Khởi tạo và load header
require_once __DIR__ . '/includes/bootstrap.php';
// Thiết lập class cho body để sử dụng layout kiểu Bose cho trang chủ
$bodyClass = 'bose homepage';
require_once __DIR__ . '/includes/header.php';
?>
<?php
// Lấy dữ liệu sản phẩm từ database
try {
    $featuredProducts = getAllProducts(8);
    $musicInstruments = getProductsByCategory(1, 8);
    $albums = getProductsByCategory(2, 8);
    $tools = getProductsByCategory(3, 8);
    $bestSellers = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
    $mixingHeadphones = $pdo->query("SELECT * FROM products WHERE name LIKE '%tai nghe%' OR name LIKE '%mixing%' OR category_id=4 LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
    $discountedProducts = $pdo->query("SELECT * FROM products WHERE sale_price IS NOT NULL AND sale_price > 0 AND sale_price < price ORDER BY ((price - sale_price) / price) DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
    $newProducts = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("[" . date('Y-m-d H:i:s') . "] Lỗi truy vấn sản phẩm: " . $e->getMessage() . "\n", 3, __DIR__ . '/../storage/logs/db_error.log');
    die("Không thể tải dữ liệu sản phẩm. Vui lòng thử lại sau.");
}
?>

<!-- ===== Banner toàn màn hình với hiệu ứng Fade & CTA ===== -->
<section class="banner container-fluid px-0" aria-label="Hero banner">
    <div id="carouselExampleIndicators" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="<?= BASE_URL ?>assets/images/banner1.jpg" class="d-block w-100" alt="Banner 1">
                <div class="banner-overlay">
                    <div class="banner-content">
                        <h1>Khuyến mãi mùa này - Nhạc cụ & thiết bị pro</h1>
                        <p>Âm thanh chuẩn, giá tốt - giao hàng nhanh toàn quốc.</p>
                        <div class="banner-ctas">
                            <a href="<?= BASE_URL ?>frontend/products.php" class="btn btn-cta btn-primary">Mua ngay</a>
                            <a href="<?= BASE_URL ?>frontend/categories.php" class="btn btn-cta btn-outline">Xem bộ sưu tập</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/banner2.jpg" class="d-block w-100" alt="Banner 2">
                <div class="banner-overlay">
                    <div class="banner-content">
                        <h1>Khám phá bộ sưu tập độc quyền</h1>
                        <p>Sản phẩm chọn lọc cho âm nhạc chuyên nghiệp.</p>
                        <div class="banner-ctas">
                            <a href="<?= BASE_URL ?>frontend/products.php?sort=featured" class="btn btn-cta btn-primary">Mua ngay</a>
                            <a href="<?= BASE_URL ?>frontend/categories.php" class="btn btn-cta btn-outline">Xem bộ sưu tập</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/banner3.jpg" class="d-block w-100" alt="Banner 3">
                <div class="banner-overlay">
                    <div class="banner-content">
                        <h1>Thiết bị thu âm & mixing</h1>
                        <p>Nâng tầm sản xuất âm nhạc của bạn ngay hôm nay.</p>
                        <div class="banner-ctas">
                            <a href="<?= BASE_URL ?>frontend/products.php?cat=mixing-dj" class="btn btn-cta btn-primary">Mua ngay</a>
                            <a href="<?= BASE_URL ?>frontend/categories.php?cat=mixing-dj" class="btn btn-cta btn-outline">Xem bộ sưu tập</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/banner4.jpg" class="d-block w-100" alt="Banner 4">
            </div>
            <div class="carousel-item">
                <img src="<?= BASE_URL ?>assets/images/banner5.jpg" class="d-block w-100" alt="Banner 5">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<?php
/**
 * Hàm hiển thị section sản phẩm với card
 * @param string $title Tiêu đề section
 * @param array $products Danh sách sản phẩm
 * @param string $id ID duy nhất cho section
 */
function renderSection($title, $products, $id){
    if(!$products) return;
?>
<?php $sectionClass = 'section container featured-section'; ?>
<section class="<?= $sectionClass ?>" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title section-title-<?= htmlspecialchars($id) ?>"><?= $title ?></h2>
    </div>
    <div id="<?= $id ?>" class="product-row">
        <?php foreach($products as $p): ?>
                <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="product-card text-decoration-none" data-aos="zoom-in">
                    <?php // Nếu là section giảm giá và có sale, hiển thị badge % giảm ?>
                    <?php if($id === 'discounted-products' && !empty($p['sale_price']) && $p['sale_price'] < $p['price']):
                        $pct = round((1 - ($p['sale_price'] / $p['price'])) * 100);
                    ?>
                        <span class="discount-badge">-<?= $pct ?>%</span>
                    <?php endif; ?>
                    <img src="<?= getProductImageUrl($p['thumbnail']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <div class="info p-3">
                    <h5><?= htmlspecialchars($p['name']) ?></h5>
                    <?php if(!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                        <p>
                            <span class="sale-price"><?= number_format($p['sale_price']) ?> VNĐ</span>
                            <span class="orig-price"><?= number_format($p['price']) ?> VNĐ</span>
                        </p>
                    <?php else: ?>
                        <p><?= number_format($p['price']) ?> VNĐ</p>
                    <?php endif; ?>
                    <div class="card-actions">
                        <button class="btn btn-sm btn-compare" data-product-id="<?= $p['id'] ?>" title="So sánh">
                            <i class="bi bi-shuffle"></i>
                        </button>
                        <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-light">Xem chi tiết</a>
                        <a href="frontend/cart.php?action=add&id=<?= $p['id'] ?>" class="btn btn-sm btn-buy">Mua ngay</a>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php } ?>

<!-- ===== CÁC PHẦN NỘI DUNG ===== -->

<!-- Sản phẩm nổi bật -->
<?php renderSection('SẢN PHẨM NỔI BẬT', $featuredProducts, 'featured-products'); ?>

<!-- Danh mục nổi bật với auto-scroll -->
<section class="section container cat-section" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">DANH MỤC NỔI BẬT</h2>
    </div>
    <div class="cat-grid auto-scroll" id="categoryAutoScroll">
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=2" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🎵
            </div>
            <h4>Đĩa nhạc</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=5" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🔊
            </div>
            <h4>Loa & Âm thanh</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=6" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🎤
            </div>
            <h4>Micro & Thu âm</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=4" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🎛️
            </div>
            <h4>Mixing & DJ</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=3" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🎸
            </div>
            <h4>Nhạc cụ</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=7" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                💻
            </div>
            <h4>Phần mềm & Plugin</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=8" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🔌
            </div>
            <h4>Phụ kiện</h4>
        </a>
        <a href="<?= BASE_URL ?>frontend/products.php?category_id=1" class="cat-card text-decoration-none">
            <div class="cat-icon" aria-hidden="true">
                🎧
            </div>
            <h4>Tai nghe</h4>
        </a>
    </div>
</section>

<!-- Sản phẩm nhạc cụ -->
<?php renderSection('NHẠC CỤ PHỔ BIẾN', $musicInstruments, 'instruments'); ?>

<!-- Sản phẩm album nhạc -->
<?php renderSection('ALBUM NHẠC NỔITIẾNG', $albums, 'albums'); ?>

<!-- Sản phẩm công cụ làm nhạc -->
<?php renderSection('CÔNG CỤ LÀM NHẠC', $tools, 'tools'); ?>

<!-- Phần nổi bật - Giới thiệu sản phẩm nổi bật -->
<section class="section container highlight-section" data-aos="fade-up">
    <div class="highlight d-flex align-items-center gap-4">
        <div class="row w-100">
            <div class="col-md-6">
                <div class="highlight-images">
                    <img src="assets/images/bass1.jpg" alt="Bass Guitar" class="img-fluid rounded mb-3">
                    <img src="assets/images/bass2.jpg" alt="Bass Performance" class="img-fluid rounded">
                </div>
            </div>
            <div class="col-md-6 d-flex flex-column justify-content-center">
                <h3 class="highlight-title">Âm thanh thuần khiết - Thiết kế tối giản.</h3>
                <p class="highlight-subtitle">Công nghệ giảm ồn, âm trường rộng và rõ ràng - để bạn nghe được từng chi tiết.</p>
                <a href="<?= BASE_URL ?>frontend/discover.php" class="btn btn-primary btn-lg mt-3">Tìm hiểu thêm</a>
            </div>
        </div>
    </div>
</section>

<!-- Sản phẩm bán chạy với marquee auto-scroll -->
<?php $bestSellingProducts = $bestSellers; ?>
<section class="section container" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title">SẢN PHẨM BÁN CHẠY</h2>
    </div>
    <div class="product-marquee">
        <div class="marquee-track">
            <?php foreach($bestSellingProducts as $p): ?>
                <div class="product-tile">
                    <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="d-block text-decoration-none text-reset">
                        <img src="<?= getProductImageUrl($p['thumbnail']) ?>" loading="lazy" alt="<?= htmlspecialchars($p['name']) ?>">
                        <div class="p-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="p-price"><?= $p['sale_price'] ? number_format($p['sale_price']) : number_format($p['price']) ?> VNĐ</div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Sản phẩm giảm giá và sản phẩm mới -->
<?php
// Thêm section Sản phẩm giảm giá và Sản phẩm mới trên trang chủ
renderSection('SẢN PHẨM GIẢM GIÁ', $discountedProducts, 'discounted-products');
renderSection('SẢN PHẨM MỚI', $newProducts, 'new-products');
$recommendedProducts = getProductsByCategory(2, 8);
?>

<!-- Sản phẩm có thể bạn thích với premium tiles -->
<section class="section container premium-section" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title gradient-title">
            <span class="title-icon">✨</span>
            NHỮNG SẢN PHẨM CÓ THỂ BẠN THÍCH
        </h2>
    </div>
    <div class="premium-marquee-wrapper">
        <div class="premium-marquee">
            <div class="premium-track">
                <?php foreach($recommendedProducts as $p): ?>
                    <div class="premium-tile">
                        <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="d-block text-decoration-none text-reset">
                            <div class="tile-image-wrapper">
                                <img src="<?= getProductImageUrl($p['thumbnail']) ?>" loading="lazy" alt="<?= htmlspecialchars($p['name']) ?>">
                                <div class="tile-overlay">
                                    <span class="quick-view">Xem ngay</span>
                                </div>
                            </div>
                            <div class="tile-content">
                                <div class="p-name"><?= htmlspecialchars($p['name']) ?></div>
                                <div class="p-price"><?= $p['sale_price'] ? number_format($p['sale_price']) : number_format($p['price']) ?> VNĐ</div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Nhạc cụ giá rẻ dưới 1 triệu -->
<?php
$affordableInstruments = $pdo->query("SELECT * FROM products WHERE category_id=3 AND price < 1000000 LIMIT 8")->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="section container premium-section affordable-section" data-aos="fade-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title gradient-title affordable-title">
            <span class="title-icon">🎸</span>
            NHẠC CỤ GIÁ RẺ
        </h2>
    </div>
    <div class="premium-marquee-wrapper">
        <div class="premium-marquee">
            <div class="premium-track">
                <?php foreach($affordableInstruments as $p): ?>
                    <div class="premium-tile">
                        <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="d-block text-decoration-none text-reset">
                            <div class="tile-image-wrapper">
                                <img src="<?= getProductImageUrl($p['thumbnail']) ?>" loading="lazy" alt="<?= htmlspecialchars($p['name']) ?>">
                                <div class="tile-overlay">
                                    <span class="quick-view">Xem ngay</span>
                                </div>
                            </div>
                            <div class="tile-content">
                                <div class="p-name"><?= htmlspecialchars($p['name']) ?></div>
                                <div class="p-price"><?= $p['sale_price'] ? number_format($p['sale_price']) : number_format($p['price']) ?> VNĐ</div>
                                <div class="affordable-badge">Giá tốt</div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<style>
/* Phần nổi bật - Bố cục lưới hiện đại */
.highlight-section .highlight {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
    border-radius: 30px;
    padding: 60px 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
}

.highlight-section .highlight-images {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    width: 100%;
}

.highlight-section .highlight-images img {
    width: 100%;
    height: 100%;
    min-height: 250px;
    aspect-ratio: 1;
    object-fit: cover;
    border-radius: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.highlight-section .highlight-images img:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.3);
}

.highlight-section .highlight-title {
    font-size: 2.5rem;
    font-weight: 900;
    line-height: 1.2;
    margin-bottom: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.highlight-section .highlight-subtitle {
    font-size: 1.2rem;
    line-height: 1.7;
    color: #4a5568;
    margin-bottom: 30px;
}

.highlight-section .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 18px 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
    text-decoration: none;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.highlight-section .btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2) 0%, transparent 100%);
    transform: translateX(-100%);
    transition: transform 0.6s ease;
}

.highlight-section .btn-primary:hover::before {
    transform: translateX(100%);
}

.highlight-section .btn-primary:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
    color: white;
}

.highlight-section .btn-primary::after {
    content: '→';
    margin-left: 8px;
    font-size: 1.3rem;
    transition: transform 0.4s ease;
}

.highlight-section .btn-primary:hover::after {
    transform: translateX(5px);
}

@media (max-width: 768px) {
    .highlight-section .highlight {
        padding: 40px 25px;
        border-radius: 20px;
    }
    
    .highlight-section .highlight-images {
        gap: 12px;
        margin-bottom: 30px;
    }
    
    .highlight-section .highlight-images img {
        min-height: 150px;
    }
    
    .highlight-section .highlight-title {
        font-size: 1.8rem;
    }
    
    .highlight-section .highlight-subtitle {
        font-size: 1rem;
    }
    
    .highlight-section .btn-primary {
        width: 100%;
        justify-content: center;
        padding: 16px 30px;
        font-size: 1rem;
    }
}
</style>

<script src="<?= BASE_URL ?>assets/js/index.js"></script>

<?php require_once 'includes/footer.php'; ?>
