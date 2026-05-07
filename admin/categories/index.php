<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="sidebar-toggle d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h2 class="fw-bold text-primary"><i class="bi bi-tags"></i> Quản lý danh mục</h2>
        <a href="add.php" class="btn btn-success shadow-sm"><i class="bi bi-plus-circle"></i> Thêm danh mục</a>
    </div>
    <div class="card shadow-lg border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Icon</th>
                            <th scope="col">Tên</th>
                            <th scope="col">Mô tả</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categories as $c): ?>
                        <tr>
                            <td class="fw-semibold text-secondary"><?= $c['id'] ?></td>
                            <td style="width:60px;">
                                <?php if(!empty($c['icon'])): ?>
                                    <?php if(strpos($c['icon'], '/') !== false || strpos($c['icon'], 'http') !== false): ?>
                                        <img src="<?= htmlspecialchars($c['icon']) ?>" alt="icon" style="width:36px;height:36px;object-fit:contain;">
                                    <?php else: ?>
                                        <span style="font-size:1.5rem;"><?= htmlspecialchars($c['icon']) ?></span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <i class="bi bi-tag"></i>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold text-dark"><?= htmlspecialchars($c['name']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($c['description'] ?? '') ?></td>
                            <td>
                                <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil-square"></i> Sửa</a>
                                <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?');"><i class="bi bi-trash"></i> Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
