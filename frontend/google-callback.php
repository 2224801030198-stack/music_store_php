<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Google\Client;
use Google\Service\Oauth2;

// Khởi tạo Google Client
$client = new Client();
$client->setClientId('232154497701-6f6b4gfe9q4u4otcs64lh7hb9ph21ki5.apps.googleusercontent.com');
$client->setClientSecret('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');
$client->setRedirectUri(BASE_URL . 'frontend/google-callback.php');
$client->addScope('email');
$client->addScope('profile');

// Nếu chưa có code, redirect sang Google
if (!isset($_GET['code'])) {
    header('Location: ' . $client->createAuthUrl());
    exit;
}

// Lấy token từ code
$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    die("Lỗi xác thực Google: " . $token['error']);
}

$client->setAccessToken($token['access_token']);

// Lấy thông tin người dùng
$oauth = new Oauth2($client);
$userInfo = $oauth->userinfo->get();

// Lấy email và tên
$email = $userInfo->email;
$name  = $userInfo->name;

// Kiểm tra user đã tồn tại chưa
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    // Đã có user, đăng nhập
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role']
    ];
} else {
    // Tạo user mới
    $password = md5(uniqid()); // mật khẩu ngẫu nhiên
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'user')");
    $stmt->execute([
        'name'     => $name,
        'email'    => $email,
        'password' => $password
    ]);

    $user_id = $pdo->lastInsertId();
    $_SESSION['user'] = [
        'id'    => $user_id,
        'name'  => $name,
        'email' => $email,
        'role'  => 'user'
    ];
}

// Redirect về trang chủ project music_store
header('Location: ' . BASE_URL . 'index.php');
exit;