<?php
/**
 * FILE CHỨA CÁC HÀM TIỆN ÍCH CHO TOÀN HỆ THỐNG
 * Bao gồm: Quản lý user, danh mục, sản phẩm, đơn hàng, VNPay, translation
 */
require_once 'db.php';
// Load file dịch ngôn ngữ nếu có (hỗ trợ đa ngôn ngữ)
if (file_exists(__DIR__ . '/lang.php')) {
    require_once __DIR__ . '/lang.php';
}

/* ==============================
   QUẢN LÝ USER
============================== */

/**
 * Tạo người dùng mới
 * @param string $name Tên người dùng
 * @param string $email Email (duy nhất)
 * @param string $password Mật khẩu (sẽ được hash bằng bcrypt)
 * @param string $role Vai trò: 'customer' hoặc 'admin'
 * @return bool true nếu tạo thành công
 */
function createUser($name, $email, $password, $role = 'customer') {
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
    return $stmt->execute([$name, $email, $hash, $role]);
}

/**
 * Lấy thông tin người dùng theo email
 * @param string $email Email cần tìm
 * @return array|false Trả về mảng thông tin user hoặc false nếu không tìm thấy
 */
function getUserByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Kiểm tra thông tin đăng nhập
 * @param string $email Email người dùng
 * @param string $password Mật khẩu (đối chiếu với hash trong DB)
 * @return array|false Trả về thông tin user nếu đúng, false nếu sai
 */
function checkLogin($email, $password) {
    $user = getUserByEmail($email);
    if ($user) {
        // Kiểm tra nếu password đã hash
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        // Kiểm tra nếu password là plain text (để tương thích với dữ liệu cũ)
        if ($user['password'] === $password) {
            return $user;
        }
    }
    return false;
}

/* ==============================
   QUẢN LÝ DANH MỤC (CATEGORIES)
============================== */

/**
 * Lấy tất cả danh mục, sắp xếp theo tên
 * @return array Danh sách danh mục
 */
function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy thông tin danh mục theo ID
 * @param int $id ID danh mục
 * @return array|false Thông tin danh mục hoặc false
 */
function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ==============================
   QUẢN LÝ SẢN PHẨM (PRODUCTS)
============================== */

/**
 * Lấy danh sách sản phẩm với phân trang
 * @param int $limit Số sản phẩm mỗi trang
 * @param int $offset Vị trí bắt đầu
 * @return array Danh sách sản phẩm mới nhất
 */
function getAllProducts($limit = 20, $offset = 0) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy thông tin sản phẩm theo ID
 * @param int $id ID sản phẩm
 * @return array|false Thông tin sản phẩm hoặc false
 */
function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Chuẩn hóa đường dẫn ảnh sản phẩm thành URL dùng được trong website.
 * Hỗ trợ admin/uploads/..., /admin/uploads/..., /music_store/admin/uploads/..., hoặc URL đầy đủ.
 */
function getProductImageUrl($thumbnail) {
    $thumbnail = trim((string)$thumbnail);
    if ($thumbnail === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $thumbnail) || strpos($thumbnail, 'data:') === 0) {
        return $thumbnail;
    }

    $baseParts = parse_url(BASE_URL);
    $origin = '';
    if (!empty($baseParts['scheme']) && !empty($baseParts['host'])) {
        $origin = $baseParts['scheme'] . '://' . $baseParts['host'];
        if (!empty($baseParts['port'])) {
            $origin .= ':' . $baseParts['port'];
        }
    }
    $basePath = isset($baseParts['path']) ? $baseParts['path'] : '/';

    if ($thumbnail[0] === '/') {
        if ($basePath !== '/' && strpos($thumbnail, $basePath) === 0 && $origin) {
            return $origin . $thumbnail;
        }
        return rtrim(BASE_URL, '/') . '/' . ltrim($thumbnail, '/');
    }

    return rtrim(BASE_URL, '/') . '/' . ltrim($thumbnail, '/');
}

/**
 * Lấy sản phẩm theo danh mục với phân trang
 * @param int $category_id ID danh mục
 * @param int $limit Số sản phẩm mỗi trang
 * @param int $offset Vị trí bắt đầu
 * @return array Danh sách sản phẩm trong danh mục
 */
function getProductsByCategory($category_id, $limit = 20, $offset = 0) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, (int)$category_id, PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
    $stmt->bindValue(3, (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* Chức năng gửi email và tạo invoice đã bị xóa.
   Nếu cần sử dụng lại, hãy triển khai lại trong mail_helper.php */

/* ==============================
   TÍCH HỢP VNPAY
   Tạo URL thanh toán và xác thực chữ ký HMAC SHA512
   Cần thiết lập VNPAY_TMN_CODE và VNPAY_HASH_SECRET trong config.php
============================== */

/**
 * Tạo URL thanh toán VNPay để chuyển hướng khách hàng
 * @param int $order_id Mã đơn hàng
 * @param int $amount Số tiền (VNĐ)
 * @param string $returnUrl URL trở về sau khi thanh toán
 * @return string URL chuyển hướng đến VNPay
 */
function build_vnpay_payment_url($order_id, $amount, $returnUrl){
    $vnp_TmnCode = defined('VNPAY_TMN_CODE') ? VNPAY_TMN_CODE : '';
    $vnp_HashSecret = defined('VNPAY_HASH_SECRET') ? VNPAY_HASH_SECRET : '';
    $vnp_Url = defined('VNPAY_URL') ? VNPAY_URL : 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html';

    $vnp_TxnRef = $order_id;
    $vnp_OrderInfo = "Thanh toan don #$order_id";
    $vnp_OrderType = 'other';
    $vnp_Amount = $amount * 100;
    $vnp_Locale = 'vn';
    $vnp_IpAddr = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $inputData = array(
        "vnp_Version" => "2.1.0",
        "vnp_TmnCode" => $vnp_TmnCode,
        "vnp_Amount" => $vnp_Amount,
        "vnp_Command" => "pay",
        "vnp_CreateDate" => date('YmdHis'),
        "vnp_CurrCode" => "VND",
        "vnp_IpAddr" => $vnp_IpAddr,
        "vnp_Locale" => $vnp_Locale,
        "vnp_OrderInfo" => $vnp_OrderInfo,
        "vnp_OrderType" => $vnp_OrderType,
        "vnp_ReturnUrl" => $returnUrl,
        "vnp_TxnRef" => $vnp_TxnRef,
    );

    ksort($inputData);
    $query = [];
    $hashdata = '';
    foreach($inputData as $key => $value){
        $query[] = urlencode($key) . '=' . urlencode($value);
        if($hashdata) $hashdata .= '&' . $key . '=' . $value; else $hashdata .= $key . '=' . $value;
    }

    $vnp_Url .= '?' . implode('&', $query);
    if($vnp_HashSecret){
        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
        $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
    }
    return $vnp_Url;
}

/**
 * Xác thực chữ ký HMAC SHA512 từ VNPay
 * @param array $params Các tham số trả về từ VNPay ($_GET)
 * @return bool true nếu chữ ký hợp lệ, false nếu không
 */
function verify_vnpay_signature($params){
    $vnp_HashSecret = defined('VNPAY_HASH_SECRET') ? VNPAY_HASH_SECRET : '';
    if(!$vnp_HashSecret) return false;
    $hashData = '';
    ksort($params);
    foreach($params as $key => $value){
        if(substr($key,0,4) === 'vnp_' && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType'){
            if($hashData) $hashData .= '&' . $key . '=' . $value; else $hashData .= $key . '=' . $value;
        }
    }
    $secureHash = isset($params['vnp_SecureHash']) ? $params['vnp_SecureHash'] : '';
    $calculated = hash_hmac('sha512', $hashData, $vnp_HashSecret);
    return ($calculated === $secureHash);
}

/* ==============================
   QUẢN LÝ ĐƠN HÀNG (ORDERS)
   Lấy thông tin đơn hàng và chi tiết đơn hàng của user
============================== */

/**
 * Lấy tất cả đơn hàng của một người dùng
 * @param int $user_id ID người dùng
 * @return array Danh sách đơn hàng sắp xếp mới nhất
 */
function getOrdersByUser($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Lấy chi tiết các sản phẩm trong đơn hàng
 * @param int $order_id ID đơn hàng
 * @return array Danh sách sản phẩm với thông tin name, thumbnail, quantity, price
 */
function getOrderItems($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT oi.*, p.name, p.thumbnail FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ==============================
   HỖ TRỢ ĐA NGÔN NGỮ (TRANSLATION)
============================== */

/**
 * Dịch chuỗi theo ngôn ngữ hiện tại trong session
 * @param string $key Khóa cần dịch
 * @param array $replacements Mảng thay thế (ví dụ: ['%name%' => 'Foo'])
 * @return string Chuỗi đã dịch hoặc chuỗi gốc nếu không tìm thấy
 */
function t($key, $replacements = []) {
    global $LANG;
    $lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'vi';
    if (!isset($LANG) || !is_array($LANG)) return $key;
    $strings = isset($LANG[$lang]) ? $LANG[$lang] : $LANG['vi'];
    $out = isset($strings[$key]) ? $strings[$key] : $key;
    // simple replacements like ['%name%' => 'Foo']
    if ($replacements && is_array($replacements)) {
        foreach ($replacements as $k => $v) {
            $out = str_replace($k, $v, $out);
        }
    }
    return $out;
}
