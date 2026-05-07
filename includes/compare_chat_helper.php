<?php
// Helper tự động tạo bảng cho chức năng so sánh sản phẩm và chat
// File này sẽ được gọi tự động khi cần

function ensureCompareChatTables($pdo) {
    try {
        // Kiểm tra và tạo bảng product_compare
        $pdo->exec("CREATE TABLE IF NOT EXISTS `product_compare` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) DEFAULT NULL COMMENT 'User ID nếu đã đăng nhập',
            `session_id` VARCHAR(255) DEFAULT NULL COMMENT 'Session ID cho guest user',
            `product_id` INT(11) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `session_id` (`session_id`),
            KEY `product_id` (`product_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Kiểm tra và tạo bảng chat_conversations
        $pdo->exec("CREATE TABLE IF NOT EXISTS `chat_conversations` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) DEFAULT NULL COMMENT 'User ID nếu đã đăng nhập',
            `guest_name` VARCHAR(255) DEFAULT NULL COMMENT 'Tên khách nếu chưa đăng nhập',
            `guest_email` VARCHAR(255) DEFAULT NULL COMMENT 'Email khách nếu chưa đăng nhập',
            `session_id` VARCHAR(255) NOT NULL COMMENT 'Session ID để track conversation',
            `status` ENUM('open', 'closed', 'resolved') DEFAULT 'open',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `session_id` (`session_id`),
            KEY `status` (`status`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Kiểm tra và tạo bảng chat_messages
        $pdo->exec("CREATE TABLE IF NOT EXISTS `chat_messages` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `conversation_id` INT(11) NOT NULL,
            `sender_type` ENUM('customer', 'admin') NOT NULL,
            `sender_id` INT(11) DEFAULT NULL COMMENT 'User ID của người gửi',
            `message` TEXT NOT NULL,
            `is_read` TINYINT(1) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `conversation_id` (`conversation_id`),
            KEY `sender_type` (`sender_type`),
            KEY `created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        return true;
    } catch (Exception $e) {
        error_log("Error creating compare/chat tables: " . $e->getMessage());
        return false;
    }
}
