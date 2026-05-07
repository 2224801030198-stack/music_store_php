<?php
require_once '../../includes/bootstrap.php';
requireLogin();

if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: " . BASE_URL . "index.php");
    exit;
}

// Lấy danh sách sản phẩm
$stmt = $pdo->query("SELECT p.*, c.name AS category_name 
                     FROM products p 
                     LEFT JOIN categories c ON p.category_id = c.id 
                     ORDER BY p.id DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../inc/admin_header.php';
?>


<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="sidebar-toggle d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h2 class="fw-bold text-primary"><i class="bi bi-music-note-list"></i> Danh sách sản phẩm</h2>
        <a href="add.php" class="btn btn-success shadow-sm"><i class="bi bi-plus-circle"></i> Thêm sản phẩm mới</a>
    </div>
    <div class="card shadow-lg border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Ảnh</th>
                            <th scope="col">Tên sản phẩm</th>
                            <th scope="col">Danh mục</th>
                            <th scope="col">Giá</th>
                            <th scope="col">Giá sale</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">Chưa có sản phẩm nào.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td class="fw-semibold text-secondary">#<?= $p['id'] ?></td>
                                <td><img src="<?= BASE_URL . ltrim(htmlspecialchars($p['thumbnail']), '/') ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="admin-thumb shadow-sm"></td>
                                <td class="fw-bold text-dark"><i class="bi bi-disc"></i> <?= htmlspecialchars($p['name']) ?></td>
                                <td class="text-info fw-semibold"><i class="bi bi-tag"></i> <?= htmlspecialchars($p['category_name'] ?? 'Chưa có') ?></td>
                                <td class="text-success fw-bold"><?= number_format($p['price']) ?> VNĐ</td>
                                <td class="text-danger fw-bold"><?= $p['sale_price'] ? number_format($p['sale_price']) : '-' ?> VNĐ</td>
                                <td>
                                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil-square"></i> Sửa</a>
                                    <a href="delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');"><i class="bi bi-trash"></i> Xóa</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
