<?php
// Header chung cho toàn bộ website - Bao gồm navigation, search, cart, user menu
require_once 'auth.php';
?><!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Trang chủ - Music Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS for scroll animations (loaded globally) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Ensure only style.css is used for styling -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css?v=3">
    <!-- Mobile optimizations -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/mobile.css?v=1" media="screen and (max-width: 768px)">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- PWA manifest for mobile app-like experience -->
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
</head>
<body class="d-flex flex-column min-vh-100 <?= isset($bodyClass) ? htmlspecialchars($bodyClass) : '' ?>">
<?php
// Đếm số lượng sản phẩm trong giỏ hàng: ưu tiên từ DB nếu đã login, fallback sang session
$cartCount = 0;
// If user is logged in, prefer counting cart items from DB; otherwise fall back to session-based cart if present
if (function_exists('isLoggedIn') && isLoggedIn()) {
    $userId = !empty($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
    if ($userId && isset($pdo)) {
        try {
            $stmt = $pdo->prepare("SELECT SUM(quantity) as cnt FROM cart WHERE user_id = ?");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $cartCount = (int)($row['cnt'] ?? 0);
        } catch (Exception $e) {
            // silently fallback to session-based if DB read fails
            $cartCount = 0;
        }
    }
} 
// fallback for anonymous/session cart structure (if used elsewhere)
if ($cartCount === 0 && !empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $ck => $cv) {
        if (is_array($cv) && isset($cv['quantity'])) $cartCount += (int)$cv['quantity'];
        elseif (is_numeric($cv)) $cartCount += (int)$cv;
        else $cartCount++;
    }
}
// Lấy chữ cái đầu tiên của tên user để hiển thị trong avatar
$userInitial = '';
if (!empty($_SESSION['user']['name'])) {
    $userInitial = strtoupper(mb_substr(trim($_SESSION['user']['name']), 0, 1));
}
?>
<!-- Header navigation: Logo, Menu, Search, Cart, User account -->
<header class="site-header py-2">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_URL ?>index.php">🎵 <span>Music Store</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav nav-center mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php"><?= htmlspecialchars(t('Trang chủ')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/products.php"><?= htmlspecialchars(t('Sản phẩm')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/categories.php"><?= htmlspecialchars(t('Danh mục')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/about.php"><?= htmlspecialchars(t('Về chúng tôi')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/recruitment.php"><?= htmlspecialchars(t('Tuyển dụng')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/news.php"><?= htmlspecialchars(t('tin tức')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/warranty.php"><?= htmlspecialchars(t('bảo hành')) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>frontend/contact.php"><?= htmlspecialchars(t('liên hệ')) ?></a></li>
                </ul>

                <div class="d-flex align-items-center w-100">
                    <!-- Form tìm kiếm với AJAX suggestions -->
                    <div class="header-search me-3 ms-auto" style="min-width:220px;">
                        <form class="d-flex align-items-center" action="<?= BASE_URL ?>frontend/search.php" method="get" autocomplete="off">
                            <input id="header-search-input" class="form-control form-control-sm" type="search" name="q" placeholder="<?= htmlspecialchars(t('tìm kiếm sản phẩm')) ?>">
                            <button class="btn btn-search" type="submit" aria-label="Tìm kiếm">
                                <!-- simple magnifier SVG -->
                                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                            </button>
                        </form>
                        <div id="search-suggestions" class="search-suggestions d-none" aria-hidden="true"></div>
                    </div>

                    <!-- Nút So sánh sản phẩm -->
                    <a href="<?= BASE_URL ?>frontend/compare.php" class="btn btn-sm btn-compare-header me-2" title="So sánh sản phẩm">
                        <i class="bi bi-shuffle"></i>
                        <span class="badge bg-danger ms-1 compare-count-badge" style="display: none;">0</span>
                    </a>

                    <!-- Dropdown giỏ hàng với số lượng sản phẩm -->
                    <div class="dropdown me-2">
                        <button class="btn btn-cart-modern" type="button" id="cartDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-haspopup="true">
                            <i class="bi bi-cart3"></i>
                            <span class="cart-text">Giỏ hàng</span>
                            <?php if($cartCount > 0): ?>
                                <span class="cart-badge-modern" aria-live="polite"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end mini-cart-modern" aria-labelledby="cartDropdown">
                            <li class="mini-cart-modern-header">
                                <h6 class="mb-0"><i class="bi bi-bag-check-fill text-success me-2"></i>Giỏ hàng của bạn</h6>
                                <span class="cart-count-badge"><?= $cartCount ?> sản phẩm</span>
                            </li>
                            <li class="mini-cart-divider"></li>
                            <?php if($cartCount > 0): ?>
                                <li class="mini-cart-info">
                                    <p class="mb-0"><i class="bi bi-info-circle me-2"></i>Bạn có <?= $cartCount ?> sản phẩm trong giỏ</p>
                                </li>
                            <?php else: ?>
                                <li class="mini-cart-empty">
                                    <i class="bi bi-cart-x empty-icon"></i>
                                    <p>Giỏ hàng trống</p>
                                </li>
                            <?php endif; ?>
                            <li class="mini-cart-divider"></li>
                            <li class="mini-cart-actions">
                                    <a class="btn btn-cart-view" href="<?= BASE_URL ?>frontend/cart.php">
                                    <i class="bi bi-eye me-2"></i>Xem giỏ hàng
                                </a>
                                <?php if($cartCount > 0): ?>
                                    <a class="btn btn-cart-checkout" href="<?= BASE_URL ?>frontend/checkout.php">
                                        <i class="bi bi-credit-card me-2"></i>Thanh toán
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-cart-checkout" disabled>
                                        <i class="bi bi-credit-card me-2"></i>Thanh toán
                                    </button>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>

                    <!-- Dropdown tài khoản: Profile, Order history, Admin (nếu có quyền) -->
                    <div class="dropdown">
                        <?php if(isLoggedIn()): ?>
                            <button class="btn btn-sm dropdown-toggle profile-button" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar-circle bg-light text-primary me-2"><?= $userInitial ?: 'U' ?></span>
                                <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>frontend/profile.php">Thông tin cá nhân</a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>frontend/order_history.php">Lịch sử đơn hàng</a></li>
                                <?php if(!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
                                    <li><a class="dropdown-item" href="<?= BASE_URL ?>admin/dashboard.php">Dashboard Admin</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>frontend/logout.php">Đăng xuất</a></li>
                            </ul>
                        <?php else: ?>
                            <button class="btn btn-sm dropdown-toggle profile-button" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar-circle bg-light text-primary me-2">A</span>
                                <span class="d-none d-md-inline"><?= htmlspecialchars(t('Tài khoản')) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>frontend/login.php"><?= htmlspecialchars(t('Đăng nhập')) ?></a></li>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>frontend/register.php"><?= htmlspecialchars(t('Đăng ký')) ?></a></li>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
// Expose translations cho JavaScript (dùng trong search suggestions)
window.BASE_URL = <?= json_encode(BASE_URL) ?>;
// Nếu BASE_URL do PHP trả về không hợp lệ (ví dụ root '/'), cố gắng tính lại theo URL hiện tại
try {
    window.TRANS = <?= json_encode([
        'no_results' => t('no_results'),
        'conn_error' => t('conn_error'),
        'view_all' => t('view_all'),
        'search_placeholder' => t('search_placeholder'),
    ]) ?>;
} catch (e) {
    window.TRANS = {};
}

if (!window.BASE_URL || window.BASE_URL === '/' || window.BASE_URL === '') {
    // Tìm xem URL có chứa thư mục dự án (ví dụ 'music_store') và xây dựng BASE_URL tương ứng
    try {
        var parts = location.pathname.split('/').filter(Boolean);
        var idx = parts.indexOf('music_store');
        if (idx !== -1) {
            var root = '/' + parts.slice(0, idx + 1).join('/') + '/';
            window.BASE_URL = location.origin + root;
        } else {
            window.BASE_URL = location.origin + '/';
        }
    } catch (e) {
        window.BASE_URL = location.origin + '/';
    }
}
</script>

<script src="<?= BASE_URL ?>assets/js/header.js?v=3"></script>
<script src="<?= BASE_URL ?>assets/js/compare_chat.js?v=1"></script>
<main class="container mt-3">
