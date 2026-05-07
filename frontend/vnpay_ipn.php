<?php
session_start();
require_once(__DIR__ . '/../includes/bootstrap.php');
require_once(__DIR__ . '/PayLib.php');

header('Content-Type: application/json; charset=utf-8');

$vnp_HashSecret = VNPAY_HASH_SECRET;

$pay = new PayLib();
foreach ($_REQUEST as $key => $value) {
    if (substr($key, 0, 4) === 'vnp_') {
        $pay->AddResponseData($key, $value);
    }
}

$vnp_SecureHash = $_REQUEST['vnp_SecureHash'] ?? '';
$orderId = (int)($pay->GetResponseData('vnp_TxnRef') ?? 0);
$responseCode = $pay->GetResponseData('vnp_ResponseCode');
$transactionNo = $pay->GetResponseData('vnp_TransactionNo');
$amount = (int)($pay->GetResponseData('vnp_Amount') ?? 0);

if (!$orderId) {
    echo json_encode([
        'RspCode' => '01',
        'Message' => 'Order not found'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!$pay->ValidateSignature($vnp_SecureHash, $vnp_HashSecret)) {
    echo json_encode([
        'RspCode' => '97',
        'Message' => 'Invalid signature'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare('SELECT id, total, status FROM orders WHERE id = ? LIMIT 1');
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo json_encode([
        'RspCode' => '01',
        'Message' => 'Order not found'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$expectedAmount = (int)$order['total'] * 100;
if ($amount !== $expectedAmount) {
    echo json_encode([
        'RspCode' => '04',
        'Message' => 'Invalid amount'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($responseCode === '00') {
    $stmt = $pdo->prepare('UPDATE orders SET status = ?, payment_method = ? WHERE id = ?');
    $stmt->execute(['paid', 'vnpay', $orderId]);
}

echo json_encode([
    'RspCode' => '00',
    'Message' => 'Confirm Success',
    'TransactionNo' => $transactionNo
], JSON_UNESCAPED_UNICODE);
