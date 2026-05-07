<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';
// Bắt buộc phải đăng nhập
requireLogin(); 

$user_id = $_SESSION['user']['id'];

// Lấy tất cả sản phẩm trong giỏ hàng của user
$stmt = $pdo->prepare("SELECT c.*, p.name, p.thumbnail, p.price, p.sale_price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
$stmt->execute([$user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Xử lý khi người dùng nhấn nút thanh toán
if($_SERVER['REQUEST_METHOD'] === 'POST' && $cartItems){
    // Lấy thông tin từ form
    $shipping_address = trim($_POST['shipping_address']);
    $payment_method = $_POST['payment_method'];
    
    // Tính tổng tiền đơn hàng
    $total = 0;
    foreach($cartItems as $item){
        $price = $item['sale_price'] ?: $item['price'];
        $total += $price * $item['quantity'];
    }
    
    // Tạo đơn hàng mới với status 'pending'
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, shipping_address, payment_method, status) VALUES (?,?,?,?,?)");
    $stmt->execute([$user_id, $total, $shipping_address, $payment_method, 'pending']);
    $order_id = $pdo->lastInsertId();
    
    // Lưu chi tiết từng sản phẩm vào bảng order_items
    foreach($cartItems as $item){
        $price = $item['sale_price'] ?: $item['price'];
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?,?,?,?)");
        $stmt->execute([$order_id, $item['product_id'], $price, $item['quantity']]);
    }
    
    // Lưu order_id vào session để xóa giỏ hàng sau khi thanh toán thành công
    $_SESSION['pending_order_id'] = $order_id;

    // Xử lý thanh toán qua VNPay
    if (strtolower($payment_method) === 'vnpay'){
        // Kiểm tra VNPay đã được cấu hình chưa
        if(defined('VNPAY_TMN_CODE') && VNPAY_TMN_CODE && defined('VNPAY_HASH_SECRET') && VNPAY_HASH_SECRET){
            // VNPay yêu cầu số tiền tối thiểu 5,000 VNĐ
            if($total < 5000){
                $checkout_error = 'Số tiền giao dịch không hợp lệ. Số tiền hợp lệ từ 5,000 VNĐ.';
            } else {
                // Chuyển hướng đến thanh toán giả lập nếu bật chế độ test local
                if (defined('VNPAY_LOCAL_TEST_MODE') && VNPAY_LOCAL_TEST_MODE) {
                    header('Location: vnpay_mock_payment.php?order_id=' . $order_id);
                } else {
                    // Chuyển hướng đến trang tạo thanh toán VNPay
                    header('Location: vnpay_create_payment.php?order_id=' . $order_id);
                }
                exit;
            }
        }
    }

    // Mặc định: chuyển đến trang thành công (COD hoặc phương thức khác)
    $_SESSION['just_ordered'] = (int)$order_id;
    header('Location: ' . BASE_URL . 'frontend/order_success.php?id=' . $order_id);
    exit;
}

require_once '../includes/header.php';
?>

<div class="container my-5" style="min-height: calc(100vh - 400px);">
    <h2 class="mb-4">Thanh toán</h2>
    
    <?php if(!$cartItems): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>⚠️ Giỏ hàng trống!</strong>
            <p>Vui lòng thêm sản phẩm vào giỏ hàng trước khi thanh toán.</p>
            <a href="products.php" class="btn btn-primary">Quay lại mua sắm</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php else: ?>
    
    <form action="checkout.php" method="post">
    <div class="row">
        <!-- Thông tin giao hàng -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm p-3">
                <h4>Thông tin giao hàng</h4>
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Địa chỉ:</label>
                        <input type="text" name="shipping_address" id="shipping_address" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['address'] ?? '') ?>" required <?= !$cartItems ? 'disabled' : '' ?>>
                    </div>
                    
                    <h5>Phương thức thanh toán</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="Thanh toán khi nhận hàng" checked <?= !$cartItems ? 'disabled' : '' ?>>
                        <label class="form-check-label" for="cod">Thanh toán khi nhận hàng</label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="vnpay" value="vnpay" <?= !$cartItems ? 'disabled' : '' ?>>
                        <label class="form-check-label" for="vnpay">VNPay</label>
                    </div>
            </div>
        </div>
        
        <!-- Giỏ hàng -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm p-3">
                <h4>Giỏ hàng của bạn</h4>
                <ul class="list-group mb-3">
                    <?php if($cartItems): ?>
                        <?php 
                        // Tính tổng tiền và hiển thị từng sản phẩm
                        $total=0; 
                        foreach($cartItems as $item):
                            $price = $item['sale_price'] ?: $item['price'];
                            $subtotal = $price * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <img src="<?= getProductImageUrl($item['thumbnail']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:50px; height:50px; object-fit:cover; margin-right:10px;">
                                <?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?>
                            </div>
                            <span><?= number_format($subtotal) ?> VNĐ</span>
                        </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item text-muted text-center py-4">
                            <i class="fas fa-shopping-cart" style="font-size: 2rem; opacity: 0.5; margin-bottom: 10px; display: block;"></i>
                            Giỏ hàng trống
                        </li>
                    <?php endif; ?>
                </ul>
                <?php if($cartItems): ?>
                    <h5 class="text-end">Tổng cộng: <span class="text-danger"><?= number_format($total) ?> VNĐ</span></h5>
                    <button type="submit" class="btn btn-warning btn-lg w-100 mt-3">Xác nhận thanh toán</button>
                <?php else: ?>
                    <h5 class="text-muted text-center">Chưa có sản phẩm</h5>
                    <a href="products.php" class="btn btn-primary btn-lg w-100 mt-3">Chọn sản phẩm</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </form>
    
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
