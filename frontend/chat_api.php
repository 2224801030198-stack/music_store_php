<?php
// API xử lý chat support - gửi và nhận tin nhắn
require_once '../includes/bootstrap.php';
require_once '../includes/compare_chat_helper.php';

header('Content-Type: application/json');

// Tự động tạo bảng nếu chưa có
ensureCompareChatTables($pdo);

// Lấy session_id
if (!isset($_SESSION['chat_session'])) {
    $_SESSION['chat_session'] = session_id();
}
$session_id = $_SESSION['chat_session'];
$user_id = isLoggedIn() ? $_SESSION['user']['id'] : null;

// Lấy hoặc tạo conversation
function getOrCreateConversation($pdo, $user_id, $session_id, $guest_name = null, $guest_email = null) {
    // Tìm conversation hiện có
    $stmt = $pdo->prepare("SELECT * FROM chat_conversations WHERE session_id = ? AND status != 'closed' ORDER BY id DESC LIMIT 1");
    $stmt->execute([$session_id]);
    $conv = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$conv) {
        // Tạo conversation mới
        $stmt = $pdo->prepare("INSERT INTO chat_conversations (user_id, session_id, guest_name, guest_email, status) VALUES (?, ?, ?, ?, 'open')");
        $stmt->execute([$user_id, $session_id, $guest_name, $guest_email]);
        $conv_id = $pdo->lastInsertId();
        
        return ['id' => $conv_id, 'user_id' => $user_id, 'session_id' => $session_id, 'status' => 'open'];
    }
    
    return $conv;
}

// Gửi tin nhắn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send') {
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    $guest_name = isset($_POST['guest_name']) ? trim($_POST['guest_name']) : null;
    $guest_email = isset($_POST['guest_email']) ? trim($_POST['guest_email']) : null;
    
    if (empty($message)) {
        echo json_encode(['success' => false, 'error' => 'Tin nhắn không được để trống']);
        exit;
    }
    
    // Lấy hoặc tạo conversation
    $conv = getOrCreateConversation($pdo, $user_id, $session_id, $guest_name, $guest_email);
    
    // Lưu tin nhắn
    $stmt = $pdo->prepare("INSERT INTO chat_messages (conversation_id, sender_type, sender_id, message) VALUES (?, 'customer', ?, ?)");
    $stmt->execute([$conv['id'], $user_id, $message]);
    
    // Cập nhật thời gian conversation
    $pdo->prepare("UPDATE chat_conversations SET updated_at = NOW() WHERE id = ?")->execute([$conv['id']]);
    
    echo json_encode(['success' => true, 'message' => 'Đã gửi tin nhắn']);
    exit;
}

// Lấy danh sách tin nhắn
if (isset($_GET['action']) && $_GET['action'] === 'get_messages') {
    $conv = getOrCreateConversation($pdo, $user_id, $session_id);
    
    $stmt = $pdo->prepare("SELECT * FROM chat_messages WHERE conversation_id = ? ORDER BY created_at ASC");
    $stmt->execute([$conv['id']]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(['success' => true, 'messages' => $messages, 'conversation_id' => $conv['id']]);
    exit;
}

// Đánh dấu đã đọc
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'mark_read') {
    $conv_id = isset($_POST['conversation_id']) ? (int)$_POST['conversation_id'] : 0;
    
    if ($conv_id > 0) {
        $stmt = $pdo->prepare("UPDATE chat_messages SET is_read = 1 WHERE conversation_id = ? AND sender_type = 'admin'");
        $stmt->execute([$conv_id]);
    }
    
    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Invalid action']);
