<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
// Get orders
$stmt = $pdo->query("SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id=u.id ORDER BY o.id DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../inc/admin_header.php';
?>


<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="sidebar-toggle d-md-none" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <h2 class="fw-bold text-primary"><i class="bi bi-bag-check"></i> Quản lý đơn hàng</h2>
    </div>
    <div class="card shadow-lg border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Khách hàng</th>
                            <th scope="col">Tổng tiền</th>
                            <th scope="col">Trạng thái</th>
                            <th scope="col">Ngày</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td class="fw-semibold text-secondary">#<?= $o['id'] ?></td>
                            <td class="fw-bold text-dark"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($o['user_name'] ?? 'Khách vãng lai') ?></td>
                            <td class="text-success fw-bold"><?= number_format($o['total']) ?> VNĐ</td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($o['status']) ?></span></td>
                            <td class="text-muted"><?= $o['created_at'] ?></td>
                            <td>
                                <a href="detail.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i> Xem</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


