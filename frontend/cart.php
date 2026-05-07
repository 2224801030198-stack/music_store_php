<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';

// Xử lý giỏ hàng cho cả user đã đăng nhập (DB) và guest (session)
$user_id = !empty($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;

// Helper functions cho session cart
function session_add($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = ['product_id' => $product_id, 'quantity' => $quantity];
    }
}
function session_update($product_id, $quantity) {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) return;
    if ($quantity < 1) { unset($_SESSION['cart'][$product_id]); return; }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    }
}
function session_remove($product_id) {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) return;
    unset($_SESSION['cart'][$product_id]);
}

// Kiểm tra và xử lý action qua GET (hỗ trợ JS và link "?action=add&id=...")
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

    if ($product_id <= 0) {
        header("Location: cart.php?error=invalid_product");
        exit;
    }

    // Kiểm tra sản phẩm tồn tại
    $checkProduct = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $checkProduct->execute([$product_id]);
    if (!$checkProduct->fetch()) {
        header("Location: cart.php?error=product_not_found");
        exit;
    }

    if ($action === 'add') {
        if ($user_id) {
            $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
            $stmt->execute([$user_id, $product_id]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE id = ?");
                $stmt->execute([$quantity, $row['id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)");
                $stmt->execute([$user_id, $product_id, $quantity]);
            }
        } else {
            session_add($product_id, $quantity);
        }
    } elseif ($action === 'remove') {
        if ($user_id) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
            $stmt->execute([$user_id, $product_id]);
        } else {
            session_remove($product_id);
        }
    } elseif ($action === 'update') {
        if ($quantity < 1) $quantity = 1;
        if ($user_id) {
            $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
            $stmt->execute([$user_id, $product_id]);
            if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity=? WHERE id=?");
                $stmt->execute([$quantity, $row['id']]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)");
                $stmt->execute([$user_id, $product_id, $quantity]);
            }
        } else {
            session_update($product_id, $quantity);
        }
    }

    // Chuyển hướng về trang giỏ hàng
    header("Location: cart.php");
    exit;
}

// Xử lý các thao tác POST: thêm/xóa/cập nhật giỏ hàng (form submit)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Lấy product_id từ POST - có thể là 'product_id' hoặc 'id'
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
    
    // Kiểm tra product_id có hợp lệ không
    if($product_id <= 0) {
        header("Location: cart.php?error=invalid_product");
        exit;
    }
    
    // Kiểm tra sản phẩm có tồn tại trong database không
    $checkProduct = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $checkProduct->execute([$product_id]);
    if(!$checkProduct->fetch()) {
        header("Location: cart.php?error=product_not_found");
        exit;
    }
    
    // Nếu nhấn nút xóa
    if(isset($_POST['delete'])) {
        if ($user_id) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
            $stmt->execute([$user_id,$product_id]);
        } else {
            session_remove($product_id);
        }
    } 
    // Nếu cập nhật số lượng
    else {
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        if($quantity < 1) $quantity = 1;
        
        if ($user_id) {
            // Kiểm tra sản phẩm đã có trong giỏ chưa
            $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
            $stmt->execute([$user_id,$product_id]);
            
            if($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                // Nếu có rồi thì UPDATE số lượng
                $stmt = $pdo->prepare("UPDATE cart SET quantity=? WHERE id=?");
                $stmt->execute([$quantity,$row['id']]);
            } else {
                // Chưa có thì INSERT mới
                $stmt = $pdo->prepare("INSERT INTO cart (user_id,product_id,quantity) VALUES (?,?,?)");
                $stmt->execute([$user_id,$product_id,$quantity]);
            }
        } else {
            session_update($product_id, $quantity);
        }
    }
    // Reload lại trang để hiển thị thay đổi
    header("Location: cart.php");
    exit;
}

require_once '../includes/header.php';

// Lấy danh sách sản phẩm trong giỏ hàng: từ DB nếu user đã login, hoặc từ session cho guest
$cartItems = [];
if ($user_id) {
    $stmt = $pdo->prepare("SELECT c.*, p.name, p.thumbnail, p.price, p.sale_price FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=?");
    $stmt->execute([$user_id]);
    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $prodStmt = $pdo->prepare("SELECT id, name, thumbnail, price, sale_price FROM products WHERE id=?");
        foreach ($_SESSION['cart'] as $pid => $entry) {
            $prodStmt->execute([(int)$pid]);
            $p = $prodStmt->fetch(PDO::FETCH_ASSOC);
            if (!$p) continue;
            $cartItems[] = [
                'id' => null,
                'user_id' => null,
                'product_id' => (int)$pid,
                'quantity' => isset($entry['quantity']) ? (int)$entry['quantity'] : 1,
                'name' => $p['name'],
                'thumbnail' => $p['thumbnail'],
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
            ];
        }
    }
}
?>

<div class="cart-page">
    <div class="container">
        <?php if(count($cartItems) > 0): ?>
        <div class="cart-header">
            <h1>🛒 Giỏ hàng của bạn</h1>
            <p>Xem lại và quản lý các sản phẩm bạn đã chọn</p>
            <span class="cart-badge"><?= count($cartItems) ?> sản phẩm trong giỏ</span>
        </div>

        <?php endif; ?>

        <?php if(count($cartItems) > 0): ?>
            <div class="cart-content-grid">
                <!-- Cột trái: Danh sách sản phẩm -->
                <div class="cart-items-list">
                    <?php 
                    // Khởi tạo biến tính tổng tiền và số lượng
                    $total = 0;
                    $itemCount = 0;
                    
                    // Duyệt qua từng sản phẩm trong giỏ
                    foreach($cartItems as $item):
                        // Ưu tiên lấy giá sale, không có thì lấy giá gốc
                        $price = $item['sale_price'] ?: $item['price'];
                        $subtotal = $price * $item['quantity'];
                        $total += $subtotal;
                        $itemCount += $item['quantity'];
                    ?>
                    <div class="cart-item-card">
                        <div class="cart-item-image">
                            <img src="<?= getProductImageUrl($item['thumbnail']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                        </div>
                        <div class="cart-item-details">
                            <div>
                                <h3 class="cart-item-name"><?= htmlspecialchars($item['name']) ?></h3>
                                <div class="cart-item-price <?= $item['sale_price'] ? 'has-sale' : '' ?>">
                                    <span><?= number_format($price) ?> VNĐ</span>
                                    <?php if($item['sale_price']): 
                                        // Tính % giảm giá
                                        $discount = round((1 - ($item['sale_price'] / $item['price'])) * 100);
                                    ?>
                                        <span class="original-price"><?= number_format($item['price']) ?> VNĐ</span>
                                        <span class="sale-badge">-<?= $discount ?>%</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="cart-item-actions">
                                <!-- Form cập nhật số lượng -->
                                <form method="post" action="<?= BASE_URL ?>frontend/cart.php" style="display: contents;">
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                    <div class="quantity-control">
                                        <label style="color: #666; font-size: 0.9rem; margin: 0;">Số lượng:</label>
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="99">
                                    </div>
                                    <button type="submit" class="btn-update">Cập nhật</button>
                                </form>
                                <!-- Form xóa sản phẩm -->
                                <form method="post" action="<?= BASE_URL ?>frontend/cart.php" style="display: contents;">
                                    <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                    <button type="submit" name="delete" class="btn-delete">
                                        🗑️ Xóa
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Cột phải: Tóm tắt đơn hàng -->
                <div class="cart-summary">
                    <h2 class="summary-title">TÓM TẮT ĐƠN HÀNG</h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Số lượng sản phẩm:</span>
                        <span class="summary-value"><?= $itemCount ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Tạm tính:</span>
                        <span class="summary-value"><?= number_format($total) ?> VNĐ</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Phí vận chuyển:</span>
                        <span class="summary-value" style="color: #10b981;">Miễn phí</span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span class="summary-label">Tổng cộng:</span>
                        <span class="summary-value"><?= number_format($total) ?> VNĐ</span>
                    </div>
                    
                    <!-- Nút thanh toán -->
                    <a href="<?= BASE_URL ?>frontend/checkout.php" class="btn-checkout">THANH TOÁN NGAY</a>
                    <a href="<?= BASE_URL ?>index.php" class="btn-continue">← Tiếp tục mua sắm</a>
                </div>
            </div>
        <?php else: ?>
            <!-- Hiển thị khi giỏ hàng trống -->
            <div class="empty-cart">
                <div class="empty-cart-icon">🛒</div>
                <h2>Giỏ hàng trống</h2>
                <p>Bạn chưa có sản phẩm nào trong giỏ hàng.<br>Hãy khám phá và chọn những sản phẩm yêu thích!</p>
                <a href="../index.php" class="btn-shop-now">Khám phá sản phẩm</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
