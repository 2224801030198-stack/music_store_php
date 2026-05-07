<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';

function sendInvoiceMail($to, $toName, $subject, $order, $items, $ctaUrl = null, $invoicePath = null) {
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->SMTPDebug = 2; // 0 = tắt debug, 2 = debug chi tiết
        $mail->Debugoutput = function($str, $level) {
            error_log("[SMTP Debug] $str");
        };
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = '2224801030198@student.tdmu.edu.vn'; // SMTP username
        $mail->Password   = 'nmew kooz okmu kyix'; // SMTP password (app password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        //Recipients
        $mail->setFrom('2224801030198@student.tdmu.edu.vn', 'Music Store');
        $mail->addAddress($to, $toName);

        // Attach invoice if exists
        if ($invoicePath && file_exists($invoicePath)) {
            // Xác định tên file đính kèm
            $fileName = basename($invoicePath);
            if (pathinfo($invoicePath, PATHINFO_EXTENSION) === 'pdf') {
                $mail->addAttachment($invoicePath, 'Hoa_don_' . str_replace('invoice_order_', '', $fileName));
            } else {
                $mail->addAttachment($invoicePath);
            }
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = buildInvoiceEmailHtml($order, $items, $ctaUrl);

        $mail->send();
        error_log('[SUCCESS] Email sent to: ' . $to);
        return true;
    } catch (Exception $e) {
        error_log('[ERROR] Mail error: ' . $mail->ErrorInfo);
        error_log('[ERROR] Exception: ' . $e->getMessage());
        return false;
    }
}

function buildInvoiceEmailHtml($order, $items, $ctaUrl = null) {
    $primary = '#0d6efd';
    $bg = '#f5f7fa';
    $card = '#ffffff';
    $border = '#e2e8f0';
    $text = '#212529';
    $muted = '#6c757d';
    $total = number_format($order['total']);
    $logoUrl = BASE_URL . 'assets/images/logo.png';
    $orderDate = date('d/m/Y H:i', strtotime($order['created_at']));
    $invoiceNumber = 'MUS' . str_pad($order['id'], 6, '0', STR_PAD_LEFT);
    $itemsHtml = '';
    foreach ($items as $item) {
        $itemsHtml .= '<tr>'
            . '<td style="padding:12px 10px;border-bottom:1px solid ' . $border . ';color:' . $text . ';">' . htmlspecialchars($item['name']) . '</td>'
            . '<td style="padding:12px 10px;text-align:center;border-bottom:1px solid ' . $border . ';color:' . $text . ';">' . $item['quantity'] . '</td>'
            . '<td style="padding:12px 10px;text-align:right;border-bottom:1px solid ' . $border . ';color:' . $text . ';">' . number_format($item['price']) . ' đ</td>'
            . '<td style="padding:12px 10px;text-align:right;border-bottom:1px solid ' . $border . ';color:' . $text . ';font-weight:600;">' . number_format($item['price'] * $item['quantity']) . ' đ</td>'
            . '</tr>';
    }
    $ctaUrl = $ctaUrl ?: (BASE_URL . 'frontend/order_history.php');
    $ctaBtn = '<a href="' . htmlspecialchars($ctaUrl) . '" style="display:inline-block;padding:16px 36px;background:' . $primary . ';color:#fff;font-weight:600;font-size:18px;border-radius:10px;text-decoration:none;margin-top:28px;box-shadow:0 2px 8px rgba(13,110,253,0.08);">Xem đơn hàng</a>';
    return '
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa đơn thanh toán</title>
</head>
<body style="background:' . $bg . ';margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background:' . $bg . ';padding:32px 0;">
        <tr>
            <td align="center">
                <table width="100%" style="max-width:600px;background:' . $card . ';border-radius:20px;box-shadow:0 4px 32px rgba(13,110,253,0.10);overflow:hidden;border:1px solid ' . $border . ';">
                    <tr>
                        <td style="background:' . $primary . ';padding:36px 24px;text-align:center;">
                            <img src="' . $logoUrl . '" alt="Music Store" style="height:56px;margin-bottom:16px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);background:#fff;" />
                            <h1 style="margin:0;color:#fff;font-size:32px;font-weight:700;letter-spacing:-1px;">Music Store</h1>
                            <p style="margin:10px 0 0;color:#e3eafc;font-size:18px;font-weight:500;">Hóa đơn thanh toán</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 24px 18px;">
                            <h2 style="margin:0 0 14px;color:' . $primary . ';font-size:24px;font-weight:700;">Xin chào ' . htmlspecialchars($order['user_name'] ?? '') . ' 👋</h2>
                            <p style="margin:0 0 20px;color:' . $text . ';font-size:17px;line-height:1.7;">Cảm ơn bạn đã tin tưởng và mua sắm tại <strong style="color:' . $primary . ';">Music Store</strong>.<br>Đơn hàng của bạn đã được xác nhận thành công!</p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:' . $bg . ';border-radius:10px;border:1px solid ' . $border . ';margin-bottom:28px;">
                                <tr>
                                    <td style="padding:16px 20px;color:' . $muted . ';font-size:16px;">Mã hóa đơn</td>
                                    <td style="padding:16px 20px;color:' . $primary . ';font-size:16px;font-weight:600;text-align:right;">' . $invoiceNumber . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 20px;color:' . $muted . ';font-size:16px;">Ngày đặt</td>
                                    <td style="padding:16px 20px;color:' . $text . ';font-size:16px;text-align:right;">' . $orderDate . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 20px;color:' . $muted . ';font-size:16px;">Email</td>
                                    <td style="padding:16px 20px;color:' . $text . ';font-size:16px;text-align:right;">' . htmlspecialchars(isset($order['user_email']) ? $order['user_email'] : ($order['email'] ?? '')) . '</td>
                                </tr>
                                <tr>
                                    <td style="padding:16px 20px;color:' . $muted . ';font-size:16px;">Địa chỉ giao hàng</td>
                                    <td style="padding:16px 20px;color:' . $text . ';font-size:16px;text-align:right;">' . htmlspecialchars($order['shipping_address']) . '</td>
                                </tr>
                            </table>
                            <h3 style="margin:0 0 12px;color:' . $primary . ';font-size:20px;font-weight:700;">Chi tiết đơn hàng</h3>
                            <table width="100%" cellpadding="0" cellspacing="0" style="border-radius:10px;border:1px solid ' . $border . ';margin-bottom:22px;">
                                <thead>
                                    <tr>
                                        <th align="left" style="padding:12px 10px;background:' . $bg . ';color:' . $muted . ';font-size:15px;font-weight:600;">Sản phẩm</th>
                                        <th align="center" style="padding:12px 10px;background:' . $bg . ';color:' . $muted . ';font-size:15px;font-weight:600;">SL</th>
                                        <th align="right" style="padding:12px 10px;background:' . $bg . ';color:' . $muted . ';font-size:15px;font-weight:600;">Đơn giá</th>
                                        <th align="right" style="padding:12px 10px;background:' . $bg . ';color:' . $muted . ';font-size:15px;font-weight:600;">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>' . $itemsHtml . '</tbody>
                            </table>
                            <div style="font-size:19px;font-weight:700;color:' . $primary . ';text-align:right;margin-bottom:28px;">TỔNG CỘNG: ' . $total . ' đ</div>
                            ' . $ctaBtn . '
                        </td>
                    </tr>
                    <tr>
                        <td style="background:' . $bg . ';padding:28px;text-align:center;border-top:1px solid ' . $border . ';color:' . $muted . ';font-size:15px;">
                            Nếu có thắc mắc, liên hệ <a href="mailto:support@musicstore.vn" style="color:' . $primary . ';text-decoration:none;font-weight:600;">support@musicstore.vn</a> | Hotline: <strong style="color:' . $primary . ';">1900 xxxx</strong><br>
                            <span style="color:' . $border . ';font-size:13px;">© 2025 Music Store. All rights reserved.</span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
}
