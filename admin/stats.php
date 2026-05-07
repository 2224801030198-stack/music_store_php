<?php
require_once '../includes/bootstrap.php';
requireLogin();

// Chỉ admin mới được vào
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

// Tổng số đơn hàng & tổng doanh thu
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = (int)$stmt->fetchColumn();

$stmt = $pdo->query("SELECT IFNULL(SUM(total),0) FROM orders");
$totalRevenue = (float)$stmt->fetchColumn();

// Tổng sản phẩm, người dùng
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = (int)$stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = (int)$stmt->fetchColumn();

// Top 10 sản phẩm bán chạy
$stmt = $pdo->query("SELECT p.id, p.name, IFNULL(SUM(oi.quantity),0) as sold
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY oi.product_id
    ORDER BY sold DESC
    LIMIT 10");
$topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Doanh thu theo tháng (12 tháng gần nhất)
$stmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as ym, IFNULL(SUM(total),0) as revenue
    FROM orders
    GROUP BY ym
    ORDER BY ym DESC
    LIMIT 12");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Build arrays for chart (reverse order to chronological)
$months = [];
$revenues = [];
if($rows){
    $rows = array_reverse($rows);
    foreach($rows as $r){
        $months[] = $r['ym'];
        $revenues[] = (float)$r['revenue'];
    }
}

require_once __DIR__ . '/inc/admin_header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-4">
    <h2 class="fw-bold text-primary"><i class="bi bi-bar-chart-line"></i> Thống kê hệ thống</h2>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card p-3 shadow-sm h-100">
            <div class="text-muted">Tổng đơn hàng</div>
            <div class="fs-3 fw-bold"><?= number_format($totalOrders) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm h-100">
            <div class="text-muted">Doanh thu</div>
            <div class="fs-3 fw-bold text-success"><?= number_format($totalRevenue) ?>₫</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm h-100">
            <div class="text-muted">Sản phẩm</div>
            <div class="fs-3 fw-bold"><?= number_format($totalProducts) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 shadow-sm h-100">
            <div class="text-muted">Người dùng</div>
            <div class="fs-3 fw-bold"><?= number_format($totalUsers) ?></div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card p-3 shadow-sm">
            <h5>Doanh thu 12 tháng gần nhất</h5>
            <canvas id="revenueChart" height="140"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 shadow-sm">
            <h5>Top 10 sản phẩm bán chạy</h5>
            <ol class="mt-2">
                <?php foreach($topProducts as $p): ?>
                    <li class="mb-2"><strong><?= htmlspecialchars($p['name']) ?></strong> — <?= (int)$p['sold'] ?> bán</li>
                <?php endforeach; ?>
            </ol>
        </div>
    </div>
</div>

<?php if(empty($months)): ?>
    <div class="alert alert-info mt-4">Chưa có dữ liệu doanh thu để hiển thị.</div>
<?php endif; ?>

<div class="card mt-4 p-3 shadow-sm">
    <h5>Đơn hàng gần đây</h5>
    <div class="table-responsive mt-2">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mã đơn</th>
                    <th>Người dùng</th>
                    <th>Tổng</th>
                    <th>Trạng thái</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $s = $pdo->query("SELECT o.*, u.name as customer FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 12");
            $recent = $s->fetchAll(PDO::FETCH_ASSOC);
            foreach($recent as $r):
            ?>
                <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td>DH<?= str_pad($r['id'],5,'0',STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($r['customer'] ?? 'Khách') ?></td>
                    <td><?= number_format($r['total']) ?>₫</td>
                    <td><?= htmlspecialchars($r['status']) ?></td>
                    <td><?= htmlspecialchars($r['created_at'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = <?= json_encode($months) ?>;
const revenues = <?= json_encode($revenues) ?>;
document.addEventListener('DOMContentLoaded', function(){
    var ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Doanh thu',
                data: revenues,
                backgroundColor: 'rgba(0,123,255,0.08)',
                borderColor: 'rgba(0,123,255,0.9)',
                fill: true,
                tension: 0.25
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>

<?php require_once __DIR__ . '/inc/admin_footer.php'; ?>
