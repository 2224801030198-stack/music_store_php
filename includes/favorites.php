<?php
// API endpoint quản lý danh sách sản phẩm yêu thích - hỗ trợ POST (thêm), DELETE (xóa), GET (xem)
require_once 'db.php';
require_once 'auth.php';

// Kiểm tra người dùng đã đăng nhập chưa - chỉ user đã login mới dùng được tính năng yêu thích
if (!isLoggedIn()) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['error' => 'You must be logged in to access this feature.']);
    exit;
}

$userId = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Phương thức POST: Thêm sản phẩm vào danh sách yêu thích
    $productId = intval($_POST['product_id']);
    $stmt = $db->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param('ii', $userId, $productId);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Product added to favorites.']);
    } else {
        echo json_encode(['error' => 'Failed to add product to favorites.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Phương thức DELETE: Xóa sản phẩm khỏi danh sách yêu thích
    $productId = intval($_GET['product_id']);
    $stmt = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param('ii', $userId, $productId);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Product removed from favorites.']);
    } else {
        echo json_encode(['error' => 'Failed to remove product from favorites.']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Phương thức GET: Lấy danh sách tất cả sản phẩm yêu thích của user
    // JOIN với bảng products để lấy đầy đủ thông tin sản phẩm (tên, giá, hình ảnh, ...)
    $stmt = $db->prepare("SELECT products.* FROM favorites JOIN products ON favorites.product_id = products.id WHERE favorites.user_id = ?");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $favorites = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode($favorites);
} else {
    // Phương thức không được hỗ trợ - chỉ chấp nhận POST, DELETE, GET
    header('HTTP/1.1 405 Method Not Allowed');
    echo json_encode(['error' => 'Method not allowed.']);
}
?>