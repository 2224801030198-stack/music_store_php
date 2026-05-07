<?php
use Dompdf\Dompdf;
use Dompdf\Options;
require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Tạo file PDF hóa đơn cho đơn hàng
 * @param PDO $pdo - Database connection
 * @param int $orderId - Order ID
 * @return string|false - Đường dẫn file PDF nếu thành công, false nếu thất bại
 */
function generateInvoicePDF($pdo, $orderId) {
    try {
        // Lấy thông tin đơn hàng
        $stmt = $pdo->prepare("SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) return false;
        // Lấy chi tiết sản phẩm
        $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
        $stmt->execute([$orderId]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Tạo HTML đơn giản cho hóa đơn
        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Hóa đơn #' . $order['id'] . '</title><style>
            body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 14px; }
            .header { background: #667eea; color: #fff; padding: 16px; border-radius: 8px 8px 0 0; }
            .info { margin: 16px 0; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
            th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
            th { background: #f1f5f9; }
            .total { text-align: right; font-weight: bold; font-size: 16px; }
        </style></head><body>';
        $html .= '<div class="header"><h2>HÓA ĐƠN #' . $order['id'] . '</h2></div>';
        $html .= '<div class="info"><strong>Khách hàng:</strong> ' . htmlspecialchars($order['user_name']) . '<br>';
        $html .= '<strong>Email:</strong> ' . htmlspecialchars($order['user_email']) . '<br>';
        $html .= '<strong>Địa chỉ:</strong> ' . htmlspecialchars($order['shipping_address']) . '<br>';
        $html .= '<strong>Ngày đặt:</strong> ' . date('d/m/Y H:i', strtotime($order['created_at'])) . '</div>';
        $html .= '<table><thead><tr><th>STT</th><th>Sản phẩm</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead><tbody>';
        $total = 0;
        foreach ($items as $i => $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $total += $itemTotal;
            $html .= '<tr>';
            $html .= '<td>' . ($i+1) . '</td>';
            $html .= '<td>' . htmlspecialchars($item['name']) . '</td>';
            $html .= '<td>' . $item['quantity'] . '</td>';
            $html .= '<td>' . number_format($item['price']) . '</td>';
            $html .= '<td>' . number_format($itemTotal) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
        $html .= '<div class="total">TỔNG CỘNG: ' . number_format($total) . ' VNĐ</div>';
        $html .= '<div style="margin-top:24px;font-size:13px;color:#555;">Cảm ơn quý khách đã mua hàng tại Music Store!</div>';
        $html .= '</body></html>';
        // Tạo PDF
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $invoiceDir = __DIR__ . '/../storage/invoices';
        if (!is_dir($invoiceDir)) {
            mkdir($invoiceDir, 0777, true);
        }
        $pdfPath = $invoiceDir . '/invoice_order_' . $orderId . '.pdf';
        if (false === file_put_contents($pdfPath, $dompdf->output())) {
            return false;
        }
        return $pdfPath;
    } catch (Exception $e) {
        return false;
    }
}
