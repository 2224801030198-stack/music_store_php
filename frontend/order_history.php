<?php
// Khởi tạo kết nối database và session
require_once '../includes/bootstrap.php';
// Bắt buộc phải đăng nhập
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_order_id'])) {
    $deleteOrderId = (int)$_POST['delete_order_id'];
    if ($deleteOrderId > 0) {
        $stmt = $pdo->prepare('SELECT id FROM orders WHERE id = ? AND user_id = ?');
        $stmt->execute([$deleteOrderId, $_SESSION['user']['id']]);
        $ownedOrder = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($ownedOrder) {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('DELETE FROM order_items WHERE order_id = ?');
                $stmt->execute([$deleteOrderId]);

                $stmt = $pdo->prepare('DELETE FROM orders WHERE id = ? AND user_id = ?');
                $stmt->execute([$deleteOrderId, $_SESSION['user']['id']]);

                $pdo->commit();
                $_SESSION['flash_success'] = 'Đã xóa đơn hàng #' . $deleteOrderId . ' khỏi lịch sử.';
            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $_SESSION['flash_error'] = 'Không thể xóa đơn hàng, vui lòng thử lại.';
            }
        } else {
            $_SESSION['flash_error'] = 'Bạn không có quyền xóa đơn hàng này.';
        }
    }

    header('Location: order_history.php');
    exit;
}

require_once '../includes/header.php';

$user_id = $_SESSION['user']['id'];

// Thiết lập phân trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Đảm bảo page >= 1
$limit = 10; // Số đơn hàng mỗi trang
$offset = ($page - 1) * $limit;

// Đếm tổng số đơn hàng của user
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id=?");
$stmt->execute([$user_id]);
$totalOrders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalOrders / $limit);

// Lấy danh sách đơn hàng với phân trang (mới nhất trước)
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $user_id, PDO::PARAM_INT);
$stmt->bindValue(2, $limit, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-history"></i> Lịch sử đơn hàng
        </h2>
        <span class="badge bg-primary fs-6"><?= $totalOrders ?> đơn hàng</span>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <?php if(empty($orders)): ?>
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-shopping-bag fa-3x mb-3 text-muted"></i>
            <h4>Bạn chưa có đơn hàng nào</h4>
            <p class="mb-3">Hãy khám phá các sản phẩm tuyệt vời của chúng tôi</p>
            <a href="/frontend/products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-cart"></i> Mua ngay
            </a>
        </div>
    <?php else: ?>
        <div class="order-list">
            <?php 
            // Duyệt qua từng đơn hàng
            foreach($orders as $order): 
                // Format ngày tháng
                $created = isset($order['created_at']) ? date('d/m/Y H:i', strtotime($order['created_at'])) : '-';
                
                // Xác định màu badge và icon theo trạng thái
                $statusClass = 'bg-secondary';
                $statusIcon = 'fa-clock';
                switch(strtolower($order['status'])) {
                    case 'pending':
                    case 'chờ xử lý':
                        $statusClass = 'bg-warning text-dark';
                        $statusIcon = 'fa-clock';
                        break;
                    case 'processing':
                    case 'đang xử lý':
                        $statusClass = 'bg-info text-dark';
                        $statusIcon = 'fa-spinner';
                        break;
                    case 'completed':
                    case 'hoàn thành':
                        $statusClass = 'bg-success';
                        $statusIcon = 'fa-check-circle';
                        break;
                    case 'cancelled':
                    case 'đã hủy':
                        $statusClass = 'bg-danger';
                        $statusIcon = 'fa-times-circle';
                        break;
                }
            ?>
                <div class="order-card mb-4 shadow-sm">
                    <div class="order-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-1">
                                    <i class="fas fa-receipt"></i> 
                                    Mã đơn: <span class="text-primary">#<?= htmlspecialchars($order['id']) ?></span>
                                </h5>
                                <small class="text-muted">
                                    <i class="far fa-calendar-alt"></i> <?= $created ?>
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                <span class="badge <?= $statusClass ?> px-3 py-2">
                                    <i class="fas <?= $statusIcon ?>"></i> 
                                    <?= htmlspecialchars($order['status']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="order-info">
                                    <div class="info-item">
                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                        <strong>Địa chỉ:</strong>
                                        <span><?= htmlspecialchars($order['shipping_address']) ?></span>
                                    </div>
                                    <div class="info-item">
                                        <i class="fas fa-credit-card text-success"></i>
                                        <strong>Thanh toán:</strong>
                                        <span><?= htmlspecialchars($order['payment_method']) ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="order-total">
                                    <div class="total-label">Tổng cộng</div>
                                    <div class="total-amount"><?= number_format($order['total'] ?? 0) ?> VNĐ</div>
                                </div>
                                <a href="<?= BASE_URL ?>frontend/order_success.php?id=<?= (int)$order['id'] ?>" class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="fas fa-eye"></i> Xem chi tiết
                                </a>
                                <form method="post" class="d-inline" onsubmit="return confirm('Xóa đơn hàng #<?= (int)$order['id'] ?> khỏi lịch sử?');">
                                    <input type="hidden" name="delete_order_id" value="<?= (int)$order['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm mt-2">
                                        <i class="fas fa-trash"></i> Xóa lịch sử
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if($totalPages > 1): ?>
            <nav aria-label="Phân trang đơn hàng" class="mt-4">
                <ul class="pagination justify-content-center pagination-modern">
                    <!-- Nút trang trước -->
                    <?php if($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page - 1 ?>" aria-label="Trang trước">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </span>
                        </li>
                    <?php endif; ?>

                    <!-- Hiển thị các số trang -->
                    <?php
                    // Tính toán range hiển thị (hiện 5 trang: trang hiện tại +/- 2)
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    
                    // Hiển thị trang 1 và dấu ... nếu cần
                    if($startPage > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1">1</a>
                        </li>
                        <?php if($startPage > 2): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php 
                    // Vòng lặp hiển thị các trang trong range
                    for($i = $startPage; $i <= $endPage; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php 
                    // Hiển thị dấu ... và trang cuối nếu cần
                    if($endPage < $totalPages): ?>
                        <?php if($endPage < $totalPages - 1): ?>
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        <?php endif; ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $totalPages ?>"><?= $totalPages ?></a>
                        </li>
                    <?php endif; ?>

                    <!-- Nút trang sau -->
                    <?php if($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page + 1 ?>" aria-label="Trang sau">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Trang <?= $page ?> / <?= $totalPages ?> 
                        (<?= $totalOrders ?> đơn hàng)
                    </small>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
