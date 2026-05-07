<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';
// Bắt buộc phải đăng nhập
requireLogin();

// Lấy ID đơn hàng từ URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Kiểm tra đơn hàng có tồn tại và thuộc về user hiện tại, đồng thời lấy thông tin user để gửi mail
$stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id=? AND o.user_id=?");
$stmt->execute([$order_id, $_SESSION['user']['id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order){
    echo "<p>Đơn hàng không tồn tại.</p>";
    require_once '../includes/footer.php';
    exit;
}

// Kiểm tra xem có phải vừa thanh toán xong không (để gửi email)
$isJustOrdered = isset($_SESSION['just_ordered']) && $_SESSION['just_ordered'] == $order_id;

// Xóa giỏ hàng CHỈ KHI vào trang thành công lần đầu (sau khi thanh toán)
if($isJustOrdered){
    $user_id = $_SESSION['user']['id'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id=?");
    $stmt->execute([$user_id]);
}

require_once '../includes/header.php';

// Lấy danh sách sản phẩm trong đơn hàng
$stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$stmt->execute([$order_id]);
$orderItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<div class="container my-5">
    <div class="card shadow-lg p-4 mx-auto" style="max-width:600px;">
        <div class="text-center">
            <svg width="64" height="64" fill="#28a745" viewBox="0 0 16 16"><path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM7.293 10.293l4-4a1 1 0 0 0-1.414-1.414L7 7.586 6.121 6.707A1 1 0 0 0 4.707 8.121l2 2a1 1 0 0 0 1.414 0z"/></svg>
            <h2 class="mt-3 text-success">Đặt hàng thành công!</h2>
            <p class="lead">Cảm ơn bạn đã mua hàng tại Music Store.</p>
        </div>
        <hr>
        <div class="mb-3">
            <strong>Mã đơn hàng:</strong> #<?= $order['id'] ?><br>
            <strong>Địa chỉ giao hàng:</strong> <?= htmlspecialchars($order['shipping_address']) ?><br>
            <strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?><br>
            <strong>Trạng thái:</strong> <span class="badge bg-info text-dark"><?= $order['status'] ?></span>
        </div>
        <h4 class="mt-4">Chi tiết đơn hàng</h4>
        <ul class="list-group mb-3">
        <?php 
        // Hiển thị từng sản phẩm và tính tổng tiền
        $total=0; 
        foreach($orderItems as $item):
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
        ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?></span>
                <span class="text-danger fw-bold"><?= number_format($subtotal) ?> VNĐ</span>
            </li>
        <?php endforeach; ?>
        </ul>
        <h5 class="text-end">Tổng cộng: <span class="text-danger fw-bold"><?= number_format($total) ?> VNĐ</span></h5>
        <?php
        // Debug: Hiển thị trạng thái session
        echo '<!-- Debug: isJustOrdered = ' . ($isJustOrdered ? 'true' : 'false') . ' -->';
        echo '<!-- Debug: Session just_ordered = ' . ($_SESSION['just_ordered'] ?? 'not set') . ' -->';
        echo '<!-- Debug: Order ID = ' . $order_id . ' -->';
        echo '<!-- Debug: User Email = ' . ($_SESSION['user']['email'] ?? 'not set') . ' -->';
        
        // Chỉ gửi email và tạo hóa đơn khi lần đầu vào trang (sau thanh toán)
        if ($isJustOrdered) {
            echo '<!-- Debug: Entering isJustOrdered block -->';
            require_once '../includes/pdf_helper.php'; // Đảm bảo include trước khi gọi hàm
            // Tạo file PDF hóa đơn
            $invoicePath = generateInvoicePDF($pdo, $order['id']);
            
            require_once '../includes/mail_helper.php';
            $userEmail = $_SESSION['user']['email'] ?? null;
            $userName = $_SESSION['user']['name'] ?? '';
            $mailSent = false;
            
            echo '<!-- Debug: User email = ' . ($userEmail ?? 'NULL') . ' -->';
            echo '<!-- Debug: Invoice path = ' . ($invoicePath ?: 'FAILED') . ' -->';
            
            // Gửi email hóa đơn nếu có email
            if ($userEmail) {
                echo '<!-- Debug: Attempting to send email -->';
                $subject = 'Hóa đơn đơn hàng #' . $order['id'] . ' tại Music Store';
                $ctaUrl = BASE_URL . 'frontend/order_history.php';
                require_once '../includes/mail_helper.php';
                $mailSent = sendInvoiceMail($userEmail, $userName, $subject, $order, $orderItems, $ctaUrl, $invoicePath ?: null);
                echo '<!-- Debug: Mail sent result = ' . ($mailSent ? 'SUCCESS' : 'FAILED') . ' -->';
            } else {
                echo '<!-- Debug: No email address found -->';
            }
            
            // Hiển thị link tải hóa đơn nếu file tồn tại
            if($invoicePath && file_exists($invoicePath)){
                echo '<p class="mt-3">Hóa đơn đã được tạo. <a href="../storage/invoices/'.basename($invoicePath).'" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fa fa-file-pdf"></i> Tải hóa đơn PDF</a></p>';
            }
            
            // Hiển thị thông báo trạng thái gửi email
            if($mailSent){
                echo '<p class="mt-3 text-success"><i class="fa fa-check-circle"></i> Hóa đơn PDF đã được gửi tới email: <strong>' . htmlspecialchars($userEmail) . '</strong></p>';
            } else if(!empty($userEmail)) {
                echo '<p class="mt-3 text-warning"><i class="fa fa-exclamation-triangle"></i> Không gửi được email hóa đơn. Vui lòng kiểm tra log PHP để biết chi tiết.</p>';
            }

            // Xóa flag sau khi xử lý xong
            unset($_SESSION['just_ordered']);
            unset($_SESSION['pending_order_id']);
        } else {
            // Chế độ xem thông tin (từ lịch sử đơn hàng) - không gửi email
            echo '<p class="mt-3 text-muted"><i class="fa fa-info-circle"></i> Bạn đang xem thông tin đơn hàng đã đặt trước đó.</p>';
        }
        ?>
        <div class="text-center mt-4">
            <a href="/index.php" class="btn btn-success btn-lg">Quay về trang chủ</a>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
