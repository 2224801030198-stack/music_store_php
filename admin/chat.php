<?php
require_once '../includes/bootstrap.php';
require_once '../includes/compare_chat_helper.php';
requireLogin();

// Chỉ admin mới được vào
if($_SESSION['user']['role'] !== 'admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

// Tự động tạo bảng nếu chưa có
ensureCompareChatTables($pdo);

require_once __DIR__ . '/inc/admin_header.php';

// Xử lý gửi tin nhắn từ admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $conv_id = (int)$_POST['conversation_id'];
    $message = trim($_POST['message']);
    $admin_id = $_SESSION['user']['id'];
    
    if (!empty($message) && $conv_id > 0) {
        $stmt = $pdo->prepare("INSERT INTO chat_messages (conversation_id, sender_type, sender_id, message) VALUES (?, 'admin', ?, ?)");
        $stmt->execute([$conv_id, $admin_id, $message]);
        
        $pdo->prepare("UPDATE chat_conversations SET updated_at = NOW() WHERE id = ?")->execute([$conv_id]);
    }
    
    header("Location: " . BASE_URL . "admin/chat.php?id=" . $conv_id);
    exit;
}

// Xử lý xóa tin nhắn
if (isset($_GET['delete_msg']) && is_numeric($_GET['delete_msg'])) {
    $msg_id = (int)$_GET['delete_msg'];
    $conv_id = isset($_GET['conv_id']) ? (int)$_GET['conv_id'] : 0;
    
    // Chỉ admin mới được xóa
    $pdo->prepare("DELETE FROM chat_messages WHERE id = ?")->execute([$msg_id]);
    
    header("Location: " . BASE_URL . "admin/chat.php?id=" . $conv_id);
    exit;
}

// Xử lý xóa cuộc trò chuyện (xóa cả conversation và tất cả messages)
if (isset($_GET['delete_conv']) && is_numeric($_GET['delete_conv'])) {
    $conv_id = (int)$_GET['delete_conv'];
    
    // Xóa tất cả tin nhắn trong cuộc trò chuyện
    $pdo->prepare("DELETE FROM chat_messages WHERE conversation_id = ?")->execute([$conv_id]);
    
    // Xóa cuộc trò chuyện
    $pdo->prepare("DELETE FROM chat_conversations WHERE id = ?")->execute([$conv_id]);
    
    header("Location: " . BASE_URL . "admin/chat.php");
    exit;
}

// Xử lý đóng conversation
if (isset($_GET['close']) && is_numeric($_GET['close'])) {
    $pdo->prepare("UPDATE chat_conversations SET status = 'closed' WHERE id = ?")->execute([(int)$_GET['close']]);
    header("Location: " . BASE_URL . "admin/chat.php");
    exit;
}

// Lấy conversation đang xem
$viewing_conv_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

// Lấy danh sách conversations
$convStmt = $pdo->query("SELECT c.*, u.name as user_name, u.email as user_email,
    (SELECT COUNT(*) FROM chat_messages m WHERE m.conversation_id = c.id AND m.sender_type = 'customer' AND m.is_read = 0) as unread_count,
    (SELECT message FROM chat_messages m WHERE m.conversation_id = c.id ORDER BY created_at DESC LIMIT 1) as last_message
    FROM chat_conversations c 
    LEFT JOIN users u ON c.user_id = u.id 
    ORDER BY c.updated_at DESC");
$conversations = $convStmt->fetchAll(PDO::FETCH_ASSOC);

// Lấy tin nhắn của conversation đang xem
$messages = [];
if ($viewing_conv_id) {
    $msgStmt = $pdo->prepare("
        SELECT m.*, 
               u.name as sender_name,
               c.guest_name
        FROM chat_messages m
        LEFT JOIN chat_conversations c ON m.conversation_id = c.id
        LEFT JOIN users u ON m.sender_id = u.id AND m.sender_type = 'customer'
        WHERE m.conversation_id = ? 
        ORDER BY m.created_at ASC
    ");
    $msgStmt->execute([$viewing_conv_id]);
    $messages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Đánh dấu tin nhắn của customer là đã đọc
    $pdo->prepare("UPDATE chat_messages SET is_read = 1 WHERE conversation_id = ? AND sender_type = 'customer'")->execute([$viewing_conv_id]);
}
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<div class="container-fluid mt-4">
    <h2 class="mb-4"><i class="bi bi-chat-dots"></i> Quản lý Chat Hỗ trợ</h2>

<div class="chat-admin-container">
    <!-- Danh sách conversations -->
    <div class="conversations-list">
        <div class="p-3 border-bottom">
            <h5 class="mb-0">Cuộc trò chuyện</h5>
            <small class="text-muted"><?= count($conversations) ?> cuộc hội thoại</small>
        </div>
        
        <?php if (empty($conversations)): ?>
            <div class="text-center p-4 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Chưa có cuộc trò chuyện nào</p>
            </div>
        <?php else: ?>
            <?php foreach ($conversations as $conv): ?>
                <div class="conversation-item <?= $conv['id'] == $viewing_conv_id ? 'active' : '' ?>">
                    <div onclick="window.location.href='chat.php?id=<?= $conv['id'] ?>'" style="cursor: pointer;">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div class="name">
                                <?php if ($conv['user_name']): ?>
                                    <?= htmlspecialchars($conv['user_name']) ?>
                                <?php else: ?>
                                    <?= htmlspecialchars($conv['guest_name'] ?: 'Khách') ?>
                                <?php endif; ?>
                            </div>
                            <?php if ($conv['unread_count'] > 0): ?>
                                <span class="badge bg-danger"><?= $conv['unread_count'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="preview"><?= htmlspecialchars(substr($conv['last_message'] ?: 'Không có tin nhắn', 0, 50)) ?></div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <small class="text-muted"><?= date('d/m H:i', strtotime($conv['updated_at'])) ?></small>
                                <span class="badge bg-<?= $conv['status'] === 'open' ? 'success' : ($conv['status'] === 'closed' ? 'secondary' : 'info') ?> ms-2">
                                    <?= $conv['status'] ?>
                                </span>
                            </div>
                            <button class="conv-delete-btn" 
                                    onclick="event.stopPropagation(); if(confirm('⚠️ Xóa cuộc trò chuyện này?\n\nTất cả tin nhắn sẽ bị xóa vĩnh viễn!')) window.location.href='chat.php?delete_conv=<?= $conv['id'] ?>'"
                                    title="Xóa cuộc trò chuyện">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Panel tin nhắn -->
    <div class="chat-messages-panel">
        <?php if ($viewing_conv_id): ?>
            <?php 
            $conv = array_filter($conversations, fn($c) => $c['id'] == $viewing_conv_id);
            $conv = reset($conv);
            ?>
            <div class="chat-messages-header">
                <div>
                    <h5 class="mb-0">
                        <?php if ($conv['user_name']): ?>
                            <?= htmlspecialchars($conv['user_name']) ?>
                        <?php else: ?>
                            <?= htmlspecialchars($conv['guest_name'] ?: 'Khách') ?>
                        <?php endif; ?>
                    </h5>
                    <small class="text-muted">
                        <?= $conv['user_email'] ?: $conv['guest_email'] ?: 'Không có email' ?>
                    </small>
                </div>
                <div>
                    <?php if ($conv['status'] !== 'closed'): ?>
                        <a href="chat.php?close=<?= $conv['id'] ?>" class="btn btn-sm btn-outline-warning me-2" 
                           onclick="return confirm('Đóng cuộc trò chuyện này?')">
                            <i class="bi bi-x-circle"></i> Đóng
                        </a>
                    <?php endif; ?>
                    <a href="chat.php?delete_conv=<?= $conv['id'] ?>" class="btn btn-sm btn-outline-danger" 
                       onclick="return confirm('⚠️ Xóa vĩnh viễn cuộc trò chuyện này?\n\nTất cả tin nhắn sẽ bị xóa và không thể khôi phục!')">
                        <i class="bi bi-trash"></i> Xóa
                    </a>
                </div>
            </div>
            <?php if (!empty($messages)): ?>
                <div class="chat-messages-body" id="chatMessagesBody">
                    <?php foreach ($messages as $msg): ?>
                        <div class="chat-message <?= $msg['sender_type'] ?>">
                            <div class="message-bubble">
                                <a href="chat.php?delete_msg=<?= $msg['id'] ?>&conv_id=<?= $viewing_conv_id ?>" 
                                   class="message-delete-btn" 
                                   onclick="return confirm('Xóa tin nhắn này?')"
                                   title="Xóa tin nhắn">×</a>
                                <?php if ($msg['sender_type'] === 'customer'): ?>
                                    <div class="message-sender-name">
                                        <?= htmlspecialchars($msg['sender_name'] ?: $msg['guest_name'] ?: 'Khách') ?>
                                    </div>
                                <?php endif; ?>
                                <div><?= nl2br(htmlspecialchars($msg['message'])) ?></div>
                                <div class="message-time">
                                    <?= date('H:i d/m/Y', strtotime($msg['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($conv['status'] !== 'closed'): ?>
                    <form method="post" class="chat-input-form">
                        <input type="hidden" name="conversation_id" value="<?= $viewing_conv_id ?>">
                        <input type="text" name="message" class="form-control" placeholder="Nhập tin nhắn..." required>
                        <button type="submit" name="send_message" class="btn btn-primary">
                            <i class="bi bi-send"></i> Gửi
                        </button>
                    </form>
                <?php else: ?>
                    <div class="p-3 text-center text-muted border-top">
                        <i class="bi bi-lock"></i> Cuộc trò chuyện đã đóng
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center text-muted p-5">
                    <i class="bi bi-chat-left-text fs-1"></i>
                    <div class="mt-2">Không có tin nhắn</div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-chat">
                <i class="bi bi-chat-left-text fs-1"></i>
                <p class="mt-3">Chọn một cuộc trò chuyện để xem chi tiết</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Auto scroll to bottom
const chatBody = document.getElementById('chatMessagesBody');
if (chatBody) {
    chatBody.scrollTop = chatBody.scrollHeight;
}

// Auto refresh mỗi 10 giây
setInterval(() => {
    <?php if ($viewing_conv_id): ?>
    window.location.reload();
    <?php endif; ?>
}, 10000);
</script>

<?php require_once __DIR__ . '/inc/admin_footer.php'; ?>
