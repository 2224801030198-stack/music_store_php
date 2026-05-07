<?php
// Khởi tạo session nếu chưa được khởi tạo - đảm bảo session chỉ bắt đầu một lần
if (session_status() !== PHP_SESSION_ACTIVE) {
    // Cho phép test đồng thời user và admin bằng cách thêm ?session=admin hoặc ?session=user
    $sessionType = null;
    
    // Kiểm tra từ URL
    if (isset($_GET['session']) && in_array($_GET['session'], ['admin', 'user'])) {
        $sessionType = $_GET['session'];
        // Lưu vào cookie để giữ session type
        setcookie('session_type', $sessionType, time() + 3600, '/');
    } 
    // Kiểm tra từ cookie nếu không có trong URL
    elseif (isset($_COOKIE['session_type']) && in_array($_COOKIE['session_type'], ['admin', 'user'])) {
        $sessionType = $_COOKIE['session_type'];
    }
    
    // Đặt tên session khác nhau cho user và admin
    if ($sessionType) {
        session_name('MUSIC_STORE_' . strtoupper($sessionType));
    }
    
    session_start();
}
require_once 'functions.php';

/**
 * Kiểm tra xem người dùng đã đăng nhập chưa
 * @return bool true nếu có thông tin user trong session, false nếu chưa đăng nhập
 */
function isLoggedIn() {
    return isset($_SESSION['user']);
}

/**
 * Kiểm tra xem người dùng có quyền admin không
 * @return bool true nếu đã đăng nhập VÀ role là 'admin', false trong các trường hợp khác
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'admin';
}

/**
 * Xử lý đăng nhập người dùng
 * @param string $email Email của người dùng
 * @param string $password Mật khẩu (chưa mã hóa)
 * @return bool true nếu đăng nhập thành công và lưu thông tin vào session, false nếu sai email/password
 */
function login($email, $password) {
    // Gọi hàm checkLogin từ functions.php để kiểm tra thông tin đăng nhập trong database
    $user = checkLogin($email, $password);
    if ($user) {
        // Lưu thông tin người dùng vào session (id, email, name, role, ...)
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

/**
 * Xử lý đăng xuất người dùng
 * Hủy toàn bộ session bao gồm thông tin user, giỏ hàng, ...
 */
function logout() {
    session_destroy();
}

/**
 * Bắt buộc người dùng phải đăng nhập mới được truy cập trang
 * Nếu chưa đăng nhập sẽ redirect về trang login
 * @param string $redirect Đường dẫn trang login (mặc định: BASE_URL . frontend/login.php)
 * Sử dụng: gọi ở đầu các trang yêu cầu đăng nhập như profile.php, checkout.php, ...
 */
function requireLogin($redirect = null) {
    if (!isLoggedIn()) {
        if ($redirect === null) {
            $redirect = BASE_URL . 'frontend/login.php';
        }
        header("Location: $redirect");
        exit;
    }
}

/**
 * Bắt buộc người dùng phải là admin mới được truy cập trang
 * Nếu không phải admin sẽ redirect về trang login
 * @param string $redirect Đường dẫn trang login (mặc định: frontend/login.php)
 * Sử dụng: gọi ở đầu các trang quản trị như admin/dashboard.php, admin/products/, ...
 */
function requireAdmin($redirect = null) {
    if (!isAdmin()) {
        if ($redirect === null) {
            $redirect = BASE_URL . 'frontend/login.php';
        }
        header("Location: $redirect");
        exit;
    }
}
