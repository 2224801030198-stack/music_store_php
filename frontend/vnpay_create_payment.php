<?php
session_start();
require_once(__DIR__ . '/../includes/bootstrap.php');
require_once(__DIR__ . '/PayLib.php');
require_once(__DIR__ . '/Util.php');

// Lấy thông tin từ config
$vnp_TmnCode = VNPAY_TMN_CODE;
$vnp_HashSecret = VNPAY_HASH_SECRET;
$vnp_Url = VNPAY_URL;

if (defined('VNPAY_LOCAL_TEST_MODE') && VNPAY_LOCAL_TEST_MODE) {
    header('Location: vnpay_mock_payment.php' . (!empty($_GET['order_id']) ? '?order_id=' . (int)$_GET['order_id'] : ''));
    exit;
}

// Lấy order_id từ URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if (!$order_id) {
    die('Không tìm thấy đơn hàng');
}

// Lấy thông tin đơn hàng từ database
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $_SESSION['user']['id'] ?? 0]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die('Không tìm thấy đơn hàng');
}

$total = intval($order['total']); // Tổng tiền đã tính sẵn từ đơn hàng

// Tạo đối tượng PayLib
$pay = new PayLib();

$vnp_Returnurl = VNPAY_RETURN_URL;
$vnp_IpnUrl = VNPAY_IPN_URL;
$clientIp = Util::GetIpAddress();
if ($clientIp === '::1' || $clientIp === '127.0.0.1' || empty($clientIp)) {
    $clientIp = '127.0.0.1';
}
$vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes'));

$txnRef = $order_id; // Sử dụng order_id làm mã giao dịch

$pay->AddRequestData("vnp_Version", "2.1.0");
$pay->AddRequestData("vnp_Command", "pay");
$pay->AddRequestData("vnp_TmnCode", $vnp_TmnCode);
$pay->AddRequestData("vnp_Amount", $total * 100);
$pay->AddRequestData("vnp_CreateDate", date('YmdHis'));
$pay->AddRequestData("vnp_CurrCode", "VND");
$pay->AddRequestData("vnp_ExpireDate", $vnp_ExpireDate);
$pay->AddRequestData("vnp_IpAddr", $clientIp);
$pay->AddRequestData("vnp_Locale", "vn");
$pay->AddRequestData("vnp_OrderInfo", "Thanh toán đơn hàng");
$pay->AddRequestData("vnp_OrderType", "billpayment");
$pay->AddRequestData("vnp_ReturnUrl", $vnp_Returnurl);
$pay->AddRequestData("vnp_TxnRef", $txnRef);

$paymentUrl = $pay->CreateRequestUrl($vnp_Url, $vnp_HashSecret);

// Debug logging
$debug_info = [
    'timestamp' => date('Y-m-d H:i:s'),
    'order_id' => $order_id,
    'total' => $total,
    'tmn_code' => $vnp_TmnCode,
    'return_url' => $vnp_Returnurl,
    'ip_addr' => $clientIp,
    'expire_date' => $vnp_ExpireDate,
];

file_put_contents(
    __DIR__ . '/vnpay_debug.log', 
    json_encode($debug_info) . "\n" . $paymentUrl . "\n\n", 
    FILE_APPEND
);

// Redirect to VNPay
header('Location: ' . $paymentUrl);
exit;
exit;
?>
