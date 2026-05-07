<?php
// API để lấy số lượng sản phẩm đang so sánh
require_once '../includes/bootstrap.php';
require_once '../includes/compare_chat_helper.php';

header('Content-Type: application/json');

// Tự động tạo bảng nếu chưa có
ensureCompareChatTables($pdo);

if (!isset($_SESSION['compare_session'])) {
    $_SESSION['compare_session'] = session_id();
}

$session_id = $_SESSION['compare_session'];
$user_id = isLoggedIn() ? $_SESSION['user']['id'] : null;

// Lấy số lượng sản phẩm đang so sánh
if (isset($_GET['action']) && $_GET['action'] === 'count') {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM product_compare WHERE " . 
        ($user_id ? "user_id = ?" : "session_id = ?"));
    $stmt->execute($user_id ? [$user_id] : [$session_id]);
    $count = $stmt->fetchColumn();
    
    echo json_encode(['count' => (int)$count]);
    exit;
}

// Lấy danh sách ID sản phẩm đang so sánh
if (isset($_GET['action']) && $_GET['action'] === 'list') {
    $stmt = $pdo->prepare("SELECT product_id FROM product_compare WHERE " . 
        ($user_id ? "user_id = ?" : "session_id = ?"));
    $stmt->execute($user_id ? [$user_id] : [$session_id]);
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo json_encode(['product_ids' => $ids]);
    exit;
}

echo json_encode(['error' => 'Invalid action']);
