<?php
session_start();
require_once(__DIR__ . '/../includes/bootstrap.php');

requireLogin();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : (int)($_POST['order_id'] ?? 0);
if (!$order_id) {
    die('Không tìm thấy đơn hàng');
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$order_id, $_SESSION['user']['id'] ?? 0]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('Không tìm thấy đơn hàng');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_payment'])) {
    $stmt = $pdo->prepare('UPDATE orders SET status = ?, payment_method = ? WHERE id = ?');
    $stmt->execute(['paid', 'vnpay', $order_id]);

    $_SESSION['just_ordered'] = $order_id;
    $_SESSION['pending_order_id'] = $order_id;

    header('Location: ' . BASE_URL . 'frontend/order_success.php?id=' . $order_id);
    exit;
}

require_once(__DIR__ . '/../includes/header.php');
?>

<div class="container my-5" style="min-height: calc(100vh - 400px);">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 overflow-hidden">
                <div class="card-header text-white" style="background: linear-gradient(135deg, #0068ff 0%, #00b3ff 100%);">
                    <h3 class="mb-0">VNPay - Chế độ mô phỏng</h3>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info">
                        Đây là luồng thanh toán nội bộ để test khi sandbox VNPay chặn website chưa được phê duyệt.
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <strong>Mã đơn hàng</strong><br>
                                #<?= (int)$order['id'] ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <strong>Số tiền</strong><br>
                                <?= number_format((int)$order['total']) ?> VNĐ
                            </div>
                        </div>
                    </div>

                    <form method="post">
                        <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                        <input type="hidden" name="confirm_payment" value="1">

                        <div class="mb-3">
                            <label class="form-label">Ngân hàng test</label>
                            <input class="form-control" value="NCB" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Số thẻ test</label>
                            <input class="form-control" value="9704198526191432198" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tên chủ thẻ</label>
                            <input class="form-control" value="NGUYEN VAN A" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ngày phát hành</label>
                            <input class="form-control" value="07/15" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mật khẩu OTP</label>
                            <input class="form-control" value="123456" disabled>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">Thanh toán giả lập</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>