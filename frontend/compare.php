<?php
require_once '../includes/bootstrap.php';
require_once '../includes/compare_chat_helper.php';

// Tự động tạo bảng nếu chưa có
ensureCompareChatTables($pdo);

// Lấy session_id để track guest user
if (!isset($_SESSION['compare_session'])) {
    $_SESSION['compare_session'] = session_id();
}
$session_id = $_SESSION['compare_session'];
$user_id = isLoggedIn() ? $_SESSION['user']['id'] : null;

// Xử lý AJAX request thêm sản phẩm (trả về JSON)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    header('Content-Type: application/json');
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    
    if ($product_id > 0) {
        // Kiểm tra xem đã có trong danh sách chưa
        $check = $pdo->prepare("SELECT id FROM product_compare WHERE product_id = ? AND " . 
            ($user_id ? "user_id = ?" : "session_id = ?"));
        $check->execute($user_id ? [$product_id, $user_id] : [$product_id, $session_id]);
        
        if (!$check->fetch()) {
            // Giới hạn tối đa 4 sản phẩm để so sánh
            $count = $pdo->prepare("SELECT COUNT(*) FROM product_compare WHERE " . 
                ($user_id ? "user_id = ?" : "session_id = ?"));
            $count->execute($user_id ? [$user_id] : [$session_id]);
            
            if ($count->fetchColumn() < 4) {
                $stmt = $pdo->prepare("INSERT INTO product_compare (user_id, session_id, product_id) VALUES (?, ?, ?)");
                $stmt->execute([$user_id, $session_id, $product_id]);
                echo json_encode(['success' => true, 'message' => 'Đã thêm vào danh sách so sánh']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Tối đa 4 sản phẩm để so sánh']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Sản phẩm đã có trong danh sách']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
    }
    exit;
}

// Xử lý xóa sản phẩm (POST form thông thường)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    if ($product_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM product_compare WHERE product_id = ? AND " . 
            ($user_id ? "user_id = ?" : "session_id = ?"));
        $stmt->execute($user_id ? [$product_id, $user_id] : [$product_id, $session_id]);
    }
    header("Location: compare.php");
    exit;
}

// Load header sau khi xử lý POST
$bodyClass = 'compare-page-bg';
require_once '../includes/header.php';

// Lấy danh sách sản phẩm đang được so sánh
$stmt = $pdo->prepare("SELECT p.*, COALESCE(c.name, 'Chưa phân loại') AS category_name
    FROM products p
    INNER JOIN product_compare pc ON p.id = pc.product_id
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE " . ($user_id ? "pc.user_id = ?" : "pc.session_id = ?") . "
    ORDER BY pc.created_at ASC");
$stmt->execute($user_id ? [$user_id] : [$session_id]);
$compareProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
$comparisonRows = [
    ['label' => 'Giá', 'type' => 'price'],
    ['label' => 'Mô tả', 'type' => 'description'],
    ['label' => 'Tình trạng', 'type' => 'stock'],
    ['label' => 'Danh mục', 'type' => 'category'],
    ['label' => 'Hành động', 'type' => 'actions'],
];

function compareEffectivePrice(array $product) {
    $salePrice = isset($product['sale_price']) ? (float)$product['sale_price'] : 0;
    $price = isset($product['price']) ? (float)$product['price'] : 0;
    return ($salePrice > 0 && $salePrice < $price) ? $salePrice : $price;
}

$bestPrice = null;
foreach ($compareProducts as $compareProduct) {
    $effectivePrice = compareEffectivePrice($compareProduct);
    if ($bestPrice === null || $effectivePrice < $bestPrice) {
        $bestPrice = $effectivePrice;
    }
}
?>

<div class="compare-page">
    <div class="container py-5">
        <div class="compare-shell" data-aos="fade-up">
            <section class="compare-hero mb-0">
                <div class="compare-hero-copy">
                    <span class="compare-eyebrow"><i class="bi bi-shuffle"></i> So sánh thông minh</span>
                    <h1>Chọn sản phẩm nhanh hơn bằng bảng so sánh trực quan</h1>
                    <p>Đặt các sản phẩm cạnh nhau để xem giá, tình trạng và thao tác mua hàng trên cùng một màn hình.</p>
                </div>
                <div class="compare-hero-meta">
                    <div class="compare-meta-card">
                        <span>Đang so sánh</span>
                        <strong><?= count($compareProducts) ?></strong>
                    </div>
                    <div class="compare-meta-card">
                        <span>Tối đa</span>
                        <strong>4 sản phẩm</strong>
                    </div>
                </div>
            </section>

            <?php if (count($compareProducts) === 0): ?>
                <div class="compare-empty-state" data-aos="fade-up">
                    <div class="empty-state-icon">
                        <i class="bi bi-grid-1x2-fill"></i>
                    </div>
                    <h3>Chưa có sản phẩm nào để so sánh</h3>
                    <p>Thêm sản phẩm từ trang sản phẩm để tạo bảng đối chiếu gọn hơn và dễ chọn hơn.</p>
                    <a href="<?= BASE_URL ?>frontend/products.php" class="btn btn-primary compare-empty-action">
                        <i class="bi bi-arrow-left"></i> Xem sản phẩm
                    </a>
                </div>
            <?php else: ?>
                <section class="compare-board compare-board-outer" data-aos="fade-up" data-aos-delay="100">
                    <div class="compare-board-head">
                        <div>
                            <span class="compare-board-kicker">Product matrix</span>
                            <h2>Thông tin được gom lại theo từng hàng để bạn đọc nhanh hơn</h2>
                        </div>
                        <div class="compare-board-note">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <span>Gọn, rõ, dễ scan trên cả desktop và mobile</span>
                        </div>
                    </div>

                    <div class="compare-product-strip">
                        <?php foreach ($compareProducts as $product): ?>
                            <article class="compare-product-card">
                                <div class="compare-product-visual">
                                    <img src="<?= getProductImageUrl($product['thumbnail']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                    <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                        <?php $discount = round((1 - ($product['sale_price'] / $product['price'])) * 100); ?>
                                        <span class="compare-product-badge">-<?= $discount ?>%</span>
                                    <?php endif; ?>
                                </div>
                                <div class="compare-product-body">
                                    <div class="compare-product-category"><?= htmlspecialchars($product['category_name']) ?></div>
                                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                                    <div class="compare-product-price">
                                        <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
                                            <strong><?= number_format($product['sale_price']) ?>₫</strong>
                                            <span><?= number_format($product['price']) ?>₫</span>
                                        <?php else: ?>
                                            <strong><?= number_format($product['price']) ?>₫</strong>
                                        <?php endif; ?>
                                    </div>
                                    <div class="compare-product-meta">
                                        <span class="compare-product-stock <?= $product['stock'] > 0 ? 'is-available' : 'is-empty' ?>">
                                            <?= $product['stock'] > 0 ? 'Còn hàng · ' . (int)$product['stock'] : 'Hết hàng' ?>
                                        </span>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                            <input type="hidden" name="action" value="remove">
                                            <button type="submit" class="btn btn-link compare-remove-link">
                                                <i class="bi bi-x-circle"></i> Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="compare-section-heading">
                        <span>Chi tiết so sánh</span>
                    </div>

                    <div class="compare-rows">
                        <?php foreach ($comparisonRows as $row): ?>
                            <div class="compare-row">
                                <div class="compare-row-label">
                                    <span><?= htmlspecialchars($row['label']) ?></span>
                                </div>
                                <div class="compare-row-values">
                                    <?php foreach ($compareProducts as $product): ?>
                                        <div class="compare-value-card">
                                            <?php if ($row['type'] === 'price'): ?>
                                                <?php $effectivePrice = compareEffectivePrice($product); ?>
                                                <div class="compare-price-value">
                                                    <strong><?= number_format($effectivePrice) ?>₫</strong>
                                                    <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
                                                        <small><?= number_format($product['price']) ?>₫</small>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($bestPrice !== null && $effectivePrice === $bestPrice): ?>
                                                    <span class="compare-value-chip compare-best-chip">Giá tốt nhất</span>
                                                <?php endif; ?>
                                            <?php elseif ($row['type'] === 'description'): ?>
                                                <?php
                                                    $description = trim(strip_tags((string)($product['description'] ?? '')));
                                                    $summary = function_exists('mb_strimwidth')
                                                        ? mb_strimwidth($description, 0, 150, '...')
                                                        : substr($description, 0, 150) . (strlen($description) > 150 ? '...' : '');
                                                ?>
                                                <p class="compare-description"><?= htmlspecialchars($summary !== '' ? $summary : 'Đang cập nhật mô tả') ?></p>
                                            <?php elseif ($row['type'] === 'stock'): ?>
                                                <span class="compare-value-chip <?= $product['stock'] > 0 ? 'is-available' : 'is-empty' ?>">
                                                    <?= $product['stock'] > 0 ? 'Còn hàng' : 'Hết hàng' ?>
                                                </span>
                                                <?php if ($product['stock'] > 0): ?>
                                                    <small class="compare-muted">Tồn kho: <?= (int)$product['stock'] ?></small>
                                                <?php endif; ?>
                                            <?php elseif ($row['type'] === 'category'): ?>
                                                <span class="compare-value-chip compare-category-chip"><?= htmlspecialchars($product['category_name']) ?></span>
                                            <?php elseif ($row['type'] === 'actions'): ?>
                                                <div class="compare-action-stack">
                                                    <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= (int)$product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-eye"></i> Xem chi tiết
                                                    </a>
                                                    <?php if ($product['stock'] > 0): ?>
                                                        <form action="<?= BASE_URL ?>frontend/cart.php" method="post">
                                                            <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                                            <input type="hidden" name="quantity" value="1">
                                                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                                                <i class="bi bi-cart-plus"></i> Thêm vào giỏ
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <button class="btn btn-secondary btn-sm w-100" disabled>Hết hàng</button>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <div class="text-center mt-4">
                    <a href="<?= BASE_URL ?>frontend/products.php" class="btn btn-outline-primary compare-add-more-btn">
                        <i class="bi bi-plus-circle"></i> Thêm sản phẩm khác
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
