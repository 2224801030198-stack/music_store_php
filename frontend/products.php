<?php
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';

// --- Cấu hình phân trang & lọc: 12 sản phẩm/trang, lấy tham số từ URL ---
$limit = 12;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Lấy các tham số tìm kiếm, lọc danh mục và sắp xếp từ URL
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// --- Lấy danh sách tất cả danh mục để hiển thị trong dropdown ---
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// --- Xây dựng câu query động dựa trên tìm kiếm và lọc ---
$query = "SELECT * FROM products WHERE 1 ";
$params = [];

if ($search) {
    $query .= " AND name LIKE ? ";
    $params[] = "%$search%";
}
if ($category_id) {
    $query .= " AND category_id = ? ";
    $params[] = $category_id;
}

// Thêm điều kiện sắp xếp: mới nhất, giá tăng/giảm dần
switch ($sort) {
    case 'price_asc':
        $query .= " ORDER BY price ASC ";
        break;
    case 'price_desc':
        $query .= " ORDER BY price DESC ";
        break;
    default:
        $query .= " ORDER BY created_at DESC ";
}

// Đếm tổng số sản phẩm để tính số trang
$countStmt = $pdo->prepare(str_replace("SELECT *", "SELECT COUNT(*) AS total", $query));
$countStmt->execute($params);
$total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total / $limit);

// Thực thi query lấy sản phẩm với LIMIT và OFFSET cho phân trang
$query .= " LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container mt-4 mb-5">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 mb-4">
            <div class="sidebar-wrapper">
                <form method="GET" class="sidebar">
                    <h5>🔎 Tìm kiếm & Lọc</h5>
                    <div class="mb-3">
                        <label for="search" class="form-label">Từ khóa</label>
                        <input type="text" name="q" id="search" class="form-control" placeholder="Nhập tên sản phẩm..." value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Danh mục</label>
                        <select name="category" class="form-select">
                            <option value="0">-- Tất cả --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $category_id == $cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Sắp xếp</label>
                        <select name="sort" class="form-select">
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                        </select>
                    </div>

                    <button type="submit" class="btn w-100" style="background:#ff8c42; color:white;">Áp dụng</button>
                </form>
            </div>
        </div>

        <!-- DANH SÁCH SẢN PHẨM -->
        <div class="col-md-9">
           
            <div class="product-list">
                <?php if (empty($products)): ?>
                    <div class="text-center text-muted w-100 mt-4">
                        <i class="bi bi-emoji-frown" style="font-size:2rem;"></i>
                        <p class="mt-2">Không tìm thấy sản phẩm nào.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <div class="product-card" style="position: relative;">
                            <a href="<?= BASE_URL ?>frontend/product_detail.php?id=<?= $p['id'] ?>" class="text-decoration-none">
                                <img src="<?= getProductImageUrl($p['thumbnail']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-100">
                                <div class="product-info">
                                    <h5><?= htmlspecialchars($p['name']) ?></h5>
                                    <div class="price">
                                        <?php if ($p['sale_price']): ?>
                                            <span class="old-price"><?= number_format($p['price']) ?>₫</span>
                                            <span class="sale-price"><?= number_format($p['sale_price']) ?>₫</span>
                                        <?php else: ?>
                                            <span class="sale-price"><?= number_format($p['price']) ?>₫</span>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn-view w-100">Xem chi tiết</button>
                                </div>
                            </a>
                            <!-- Nút so sánh nằm ngoài thẻ <a> -->
                            <button class="btn btn-sm btn-compare" data-product-id="<?= $p['id'] ?>" 
                                    style="position: absolute; top: 10px; right: 10px; z-index: 10; background: white; border-radius: 50%; width: 35px; height: 35px; padding: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.15);" 
                                    title="So sánh">
                                <i class="bi bi-shuffle"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- PHÂN TRANG: Giữ nguyên tham số tìm kiếm, lọc, sắp xếp khi chuyển trang -->
            <?php if ($total_pages > 1): ?>
                <nav>
                    <ul class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" 
                                   href="?q=<?= urlencode($search) ?>&category=<?= $category_id ?>&sort=<?= $sort ?>&page=<?= $i ?>">
                                   <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
