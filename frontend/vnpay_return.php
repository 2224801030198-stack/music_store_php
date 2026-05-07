<?php
// Trang xử lý kết quả thanh toán từ VNPay - VNPay sẽ chuyển hướng khách về đây
session_start();
require_once(__DIR__ . '/../includes/bootstrap.php');
require_once(__DIR__ . '/PayLib.php');
require_once(__DIR__ . '/Util.php');

$vnp_HashSecret = VNPAY_HASH_SECRET;

// Thu thập tất cả tham số vnp_ từ URL để xác thực chữ ký
$pay = new PayLib();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $pay->AddResponseData($key, $value);
    }
}

// Lấy các tham số quan trọng: mã đơn hàng, mã kết quả, số tiền, mã giao dịch
$vnp_SecureHash = $_GET['vnp_SecureHash'] ?? '';
$order_id = intval($pay->GetResponseData("vnp_TxnRef"));
$vnp_ResponseCode = $pay->GetResponseData("vnp_ResponseCode");
$vnp_Amount = intval($pay->GetResponseData("vnp_Amount"));
$vnp_TransactionNo = $pay->GetResponseData("vnp_TransactionNo");

// Xác thực chữ ký HMAC SHA512 để đảm bảo dữ liệu từ VNPay
$isValid = $pay->ValidateSignature($vnp_SecureHash, $vnp_HashSecret);

// Lấy thông tin đơn hàng từ database để xác nhận quyền sở hữu
$order = null;
if ($order_id && isset($_SESSION['user']['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $_SESSION['user']['id']]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .payment-result-container {
            padding: 60px 0;
            animation: fadeIn 0.6s ease;
        }
        
        .result-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: none;
            overflow: hidden;
            animation: slideUp 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        .result-header {
            padding: 50px 30px 30px;
            position: relative;
        }
        
        .result-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 60px;
            animation: scaleIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.3s both;
            position: relative;
        }
        
        .result-icon.success {
            background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(34, 197, 94, 0.4);
        }
        
        .result-icon.error {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.4);
        }
        
        .result-icon.warning {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4);
        }
        
        .result-icon::after {
            content: '';
            position: absolute;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 3px solid currentColor;
            opacity: 0.3;
            animation: pulse 2s infinite;
        }
        
        .result-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
            animation: fadeInDown 0.6s ease 0.4s both;
        }
        
        .result-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 24px;
            animation: fadeInDown 0.6s ease 0.5s both;
        }
        
        .result-body {
            padding: 30px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }
        
        .info-box {
            background: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            border: 2px solid #e2e8f0;
            animation: fadeIn 0.6s ease 0.6s both;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #64748b;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-label i {
            color: #06b6d4;
        }
        
        .info-value {
            color: #0f172a;
            font-weight: 700;
            font-size: 1.05rem;
        }
        
        .order-id-badge {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(6, 182, 212, 0.4);
        }
        
        .action-buttons {
            padding: 30px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeIn 0.6s ease 0.7s both;
        }
        
        .btn-custom {
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(6, 182, 212, 0.4);
            color: white;
        }
        
        .btn-success-custom {
            background: linear-gradient(135deg, #4ade80 0%, #22c55e 100%);
            color: white;
        }
        
        .btn-success-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.4);
            color: white;
        }
        
        .btn-secondary-custom {
            background: white;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }
        
        .btn-secondary-custom:hover {
            background: #f8fafc;
            color: #0f172a;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        
        .alert-info-custom {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            border: 2px solid #3b82f6;
            border-radius: 12px;
            padding: 16px;
            color: #1e40af;
            font-weight: 600;
            animation: fadeIn 0.6s ease 0.6s both;
        }
        
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f0f;
            position: absolute;
            animation: confetti-fall 3s linear;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(60px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.3;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.1;
            }
        }
        
        @keyframes confetti-fall {
            0% {
                top: -10%;
                opacity: 1;
                transform: rotate(0deg);
            }
            100% {
                top: 100%;
                opacity: 0;
                transform: rotate(720deg);
            }
        }
        
        @media (max-width: 768px) {
            .result-icon {
                width: 100px;
                height: 100px;
                font-size: 50px;
            }
            
            .result-title {
                font-size: 1.5rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-custom {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include_once(__DIR__ . '/../includes/header.php'); ?>

<div class="payment-result-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="result-card">
                    <div class="result-header text-center">
                    <?php
                    if ($isValid) {
                        // Mã 00 = thanh toán thành công từ VNPay
                        if ($vnp_ResponseCode == "00" && $order) {
                            // Cập nhật trạng thái đơn hàng thành "completed" và phương thức thanh toán
                            $stmt = $pdo->prepare("UPDATE orders SET status = ?, payment_method = ? WHERE id = ?");
                            $stmt->execute(['completed', 'vnpay', $order_id]);
                            
                            // Xóa giỏ hàng CHỈ KHI thanh toán thành công
                            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
                            $stmt->execute([$_SESSION['user']['id']]);
                            
                            // Đánh dấu đã thanh toán thành công để gửi email trong order_success.php
                            $_SESSION['just_ordered'] = $order_id;
                            unset($_SESSION['pending_order_id']);
                            ?>
                            <div class="result-icon success">
                                <i class="fas fa-check"></i>
                            </div>
                            <h1 class="result-title text-success">Thanh toán thành công!</h1>
                            <p class="result-subtitle">
                                Cảm ơn bạn đã mua sắm tại Music Store
                            </p>
                        </div>
                        
                        <div class="result-body">
                            <div class="info-box">
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-receipt"></i>
                                        Mã đơn hàng
                                    </span>
                                    <span class="order-id-badge">#<?= $order_id ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-credit-card"></i>
                                        Mã giao dịch
                                    </span>
                                    <span class="info-value"><?= htmlspecialchars($vnp_TransactionNo) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-money-bill-wave"></i>
                                        Số tiền
                                    </span>
                                    <span class="info-value text-success"><?= number_format($vnp_Amount / 100) ?> VNĐ</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-building"></i>
                                        Phương thức
                                    </span>
                                    <span class="info-value">VNPay</span>
                                </div>
                            </div>
                            
                            <div class="alert-info-custom text-center">
                                <i class="fas fa-envelope me-2"></i>
                                Chúng tôi đã gửi email xác nhận đơn hàng đến địa chỉ của bạn!
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="<?= BASE_URL ?>frontend/order_history.php" class="btn-custom btn-primary-custom">
                                <i class="fas fa-history"></i>
                                Xem đơn hàng
                            </a>
                            <a href="<?= BASE_URL ?>frontend/products.php" class="btn-custom btn-success-custom">
                                <i class="fas fa-shopping-bag"></i>
                                Tiếp tục mua sắm
                            </a>
                            <a href="<?= BASE_URL ?>index.php" class="btn-custom btn-secondary-custom">
                                <i class="fas fa-home"></i>
                                Về trang chủ
                            </a>
                        </div>
                        
                        <script>
                            // Tạo confetti khi thanh toán thành công
                            function createConfetti() {
                                const colors = ['#4ade80', '#22c55e', '#06b6d4', '#0891b2', '#fbbf24', '#f59e0b'];
                                for(let i = 0; i < 50; i++) {
                                    setTimeout(() => {
                                        const confetti = document.createElement('div');
                                        confetti.className = 'confetti';
                                        confetti.style.left = Math.random() * 100 + '%';
                                        confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                                        confetti.style.animationDelay = Math.random() * 3 + 's';
                                        document.querySelector('.result-card').appendChild(confetti);
                                        setTimeout(() => confetti.remove(), 3000);
                                    }, i * 50);
                                }
                            }
                            createConfetti();
                        </script>
                            <?php
                        } else {
                            // Thanh toán thất bại - GIỎ HÀNG VẪN CÒN, khách có thể thử lại
                            ?>
                            <div class="result-icon error">
                                <i class="fas fa-times"></i>
                            </div>
                            <h1 class="result-title text-danger">Thanh toán thất bại!</h1>
                            <p class="result-subtitle">
                                Đã xảy ra lỗi trong quá trình thanh toán
                            </p>
                        </div>
                        
                        <div class="result-body">
                            <div class="info-box">
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Mã lỗi
                                    </span>
                                    <span class="info-value text-danger"><?= htmlspecialchars($vnp_ResponseCode) ?></span>
                                </div>
                                <?php if($order): ?>
                                <div class="info-row">
                                    <span class="info-label">
                                        <i class="fas fa-receipt"></i>
                                        Mã đơn hàng
                                    </span>
                                    <span class="info-value">#<?= $order_id ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="alert-info-custom text-center">
                                <i class="fas fa-info-circle me-2"></i>
                                Giỏ hàng của bạn vẫn được giữ nguyên. Bạn có thể quay lại và thử thanh toán lại!
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="cart.php" class="btn-custom btn-primary-custom">
                                <i class="fas fa-shopping-cart"></i>
                                Quay lại giỏ hàng
                            </a>
                            <a href="products.php" class="btn-custom btn-success-custom">
                                <i class="fas fa-shopping-bag"></i>
                                Tiếp tục mua sắm
                            </a>
                            <a href="../index.php" class="btn-custom btn-secondary-custom">
                                <i class="fas fa-home"></i>
                                Về trang chủ
                            </a>
                        </div>
                            <?php
                        }
                    } else {
                        ?>
                            <div class="result-icon warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h1 class="result-title text-warning">Chữ ký không hợp lệ!</h1>
                            <p class="result-subtitle">
                                Có vấn đề với xác thực giao dịch
                            </p>
                        </div>
                        
                        <div class="result-body">
                            <div class="alert-info-custom text-center">
                                <i class="fas fa-headset me-2"></i>
                                Vui lòng liên hệ bộ phận hỗ trợ để được giúp đỡ.
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="contact.php" class="btn-custom btn-primary-custom">
                                <i class="fas fa-phone"></i>
                                Liên hệ hỗ trợ
                            </a>
                            <a href="../index.php" class="btn-custom btn-secondary-custom">
                                <i class="fas fa-home"></i>
                                Về trang chủ
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Footer -->
    <?php include_once(__DIR__ . '/../includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
