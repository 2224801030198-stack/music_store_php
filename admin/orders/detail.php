<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id=u.id WHERE o.id=?");
$stmt->execute([$id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$order){ echo '<div class="container mt-4"><div class="alert alert-danger">Không tìm thấy đơn hàng.</div></div>'; require_once '../../includes/footer.php'; exit; }

// items
$stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$stmt->execute([$id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status,$id]);
    header("Location: " . BASE_URL . "admin/orders/detail.php?id=$id");
    exit;
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="<?= BASE_URL ?>admin/orders/index.php" class="btn btn-secondary btn-admin-back"><i class="bi bi-arrow-left"></i> Quảy lại</a>
    <h2>Chi tiết đơn hàng #<?= $order['id'] ?></h2>
</div>

    <div class="card mb-3 p-3">
        <h5>Khách hàng</h5>
        <p><?= htmlspecialchars($order['user_name'] ?? 'Khách') ?> - <?= htmlspecialchars($order['user_email'] ?? '') ?></p>
        <h5>Địa chỉ</h5>
        <p><?= htmlspecialchars($order['shipping_address']) ?></p>
        <h5>Trạng thái</h5>
        <form method="post" class="mb-3">
            <select name="status" class="form-select w-auto d-inline-block">
                <option value="pending" <?= $order['status']==='pending'?'selected':'' ?>>pending</option>
                <option value="processing" <?= $order['status']==='processing'?'selected':'' ?>>processing</option>
                <option value="completed" <?= $order['status']==='completed'?'selected':'' ?>>completed</option>
                <option value="cancelled" <?= $order['status']==='cancelled'?'selected':'' ?>>cancelled</option>
            </select>
            <button class="btn btn-primary">Cập nhật</button>
        </form>

        <h5>Sản phẩm</h5>
        <ul>
            <?php foreach($items as $it): ?>
                <li><?= htmlspecialchars($it['name'] ?? 'Sản phẩm') ?> x <?= $it['quantity'] ?> - <?= number_format($it['price']) ?> VNĐ</li>
            <?php endforeach; ?>
        </ul>

        <h5>Tổng</h5>
        <p><?= number_format($order['total']) ?> VNĐ</p>
    </div>
<?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
