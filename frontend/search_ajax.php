<?php
// API endpoint cho tìm kiếm AJAX - trả về JSON
require_once __DIR__ . '/../includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

// Lấy từ khóa tìm kiếm từ query string, giới hạn 6 kết quả
// Lấy và chuẩn hóa từ khóa (giới hạn chiều dài, loại ký tự wildcard để tránh abuse)
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$q = mb_substr($q, 0, 150);
$q = str_replace(['%', '_'], ['', ''], $q);
$limit = 6;

// Cấu trúc kết quả trả về: tổng số và danh sách sản phẩm
$result = ['total' => 0, 'items' => []];
if ($q !== '') {
    // Đếm tổng số sản phẩm khớp với từ khóa (để hiển thị "Xem tất cả X kết quả")
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ?");
    $like = "%$q%";
    $countStmt->execute([$like]);
    $result['total'] = (int)$countStmt->fetchColumn();

    // Lấy danh sách sản phẩm (tối đa 6 sản phẩm) sắp xếp theo ngày tạo mới nhất
    $stmt = $pdo->prepare("SELECT id, name, thumbnail, price, sale_price FROM products WHERE name LIKE ? ORDER BY created_at DESC LIMIT ?");
    $stmt->bindParam(1, $like, PDO::PARAM_STR);
    $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        // Chuẩn hóa đường dẫn hình ảnh: nếu không phải absolute URL thì prepend BASE_URL
        $thumb = trim((string)$r['thumbnail']);
        if ($thumb === '') {
            $thumb = BASE_URL . 'admin/uploads/no-image.png';
        } elseif (strpos($thumb, 'http://') === 0 || strpos($thumb, 'https://') === 0) {
            // giữ nguyên
        } else {
            $thumb = BASE_URL . ltrim($thumb, '/');
        }

        // Tạo đường dẫn chi tiết sản phẩm đầy đủ để frontend không phải ghép thủ công
        $url = BASE_URL . 'frontend/product_detail.php?id=' . urlencode($r['id']);

        $result['items'][] = [
            'id' => $r['id'],
            'name' => $r['name'],
            'thumbnail' => $thumb,
            'price' => $r['price'],
            'sale_price' => $r['sale_price'],
            'url' => $url,
        ];
    }
}

// Trả về JSON với encoding UTF-8 để hiển thị tiếng Việt đúng
echo json_encode($result, JSON_UNESCAPED_UNICODE);
exit;
