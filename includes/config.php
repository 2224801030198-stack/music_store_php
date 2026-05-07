<?php
// config.php - cấu hình chung

date_default_timezone_set('Asia/Ho_Chi_Minh');

define('DB_HOST', 'localhost');
define('DB_NAME', 'music_store');
define('DB_USER', 'root');
define('DB_PASS', ''); // đổi theo mật khẩu MySQL

// BASE_URL tự động - luôn trỏ đến gốc của ứng dụng
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];

// Robust BASE_URL detection:
// Compute project web path by comparing realpath of project root to server DOCUMENT_ROOT.
// Fall back to legacy method if DOCUMENT_ROOT is not available.
$projectRootFs = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$docRootFs = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])) : null;
$webPath = '';
if ($docRootFs && strpos($projectRootFs, $docRootFs) === 0) {
    $rel = substr($projectRootFs, strlen($docRootFs));
    $webPath = '/' . trim(str_replace('\\', '/', $rel), '/');
} else {
    // Last resort: try to infer from SCRIPT_NAME
    $script_name = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/';
    $parts = explode('/', trim(str_replace('\\', '/', dirname($script_name)), '/'));
    $webPath = '/' . (count($parts) ? implode('/', $parts) : '');
}
if ($webPath === '') $webPath = '/';
define('BASE_URL', rtrim("$protocol://$host" . $webPath, '/') . '/');

// VNPay sandbox
define('VNPAY_TMN_CODE', '58E0F3U7');  // Mã terminal
define('VNPAY_HASH_SECRET', 'LVNLLM4RLW14N66YCXJBOMMNA746IT2R'); // Chuỗi bí mật
define('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'); // URL thanh toán
define('VNPAY_LOCAL_TEST_MODE', false);

// Cho phép cấu hình URL đã được VNPay duyệt qua biến môi trường hoặc hằng số riêng
if (!defined('VNPAY_RETURN_URL')) {
    $configuredReturnUrl = getenv('VNPAY_RETURN_URL');
    define('VNPAY_RETURN_URL', $configuredReturnUrl ? $configuredReturnUrl : BASE_URL . 'frontend/vnpay_return.php');
}
if (!defined('VNPAY_IPN_URL')) {
    $configuredIpnUrl = getenv('VNPAY_IPN_URL');
    define('VNPAY_IPN_URL', $configuredIpnUrl ? $configuredIpnUrl : BASE_URL . 'frontend/vnpay_ipn.php');
}

// Key NewsAPI 
define('NEWSAPI_KEY', '8d08902176de4269b0dfc03bb4c75156');
