<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

$stmt = $pdo->query("SELECT id,name,email,role FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../inc/admin_header.php';
?>


<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="sidebar-toggle d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h2 class="fw-bold text-primary"><i class="bi bi-people"></i> Quản lý người dùng</h2>
        <a href="add.php" class="btn btn-success shadow-sm"><i class="bi bi-person-plus"></i> Thêm người dùng</a>
    </div>
    <div class="card shadow-lg border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Tên</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $u): ?>
                        <tr>
                            <td class="fw-semibold text-secondary">#<?= $u['id'] ?></td>
                            <td class="fw-bold text-dark"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($u['name']) ?></td>
                            <td class="text-muted"><i class="bi bi-envelope"></i> <?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u['role']) ?></span></td>
                            <td>
                                <a href="edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil-square"></i> Sửa</a>
                                <a href="delete.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?');"><i class="bi bi-trash"></i> Xóa</a>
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
