<?php
require_once '../includes/bootstrap.php';
requireLogin();

// Chỉ admin mới được vào
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

// Bỏ header, dùng sidebar riêng cho admin

// Thống kê cơ bản
$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM categories");
$totalCategories = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = $stmt->fetchColumn();
?>


<?php require_once __DIR__ . '/inc/admin_header.php'; ?>

    <h2 class="mb-4 fw-bold text-primary" style="letter-spacing:1px;"><i class="bi bi-bar-chart"></i> Dashboard Admin</h2>
    <div class="dashboard-stats d-flex flex-column gap-4 align-items-center w-100" style="max-width:500px;margin:auto;">
        <div class="card shadow border-0 w-100">
            <div class="card-body d-flex align-items-center justify-content-center gap-3 py-3">
                <div class="display-5 text-primary"><i class="bi bi-music-note-list"></i></div>
                <div>
                    <div class="fw-bold fs-5 text-dark mb-1">Thống kê sản phẩm</div>
                    <div class="fs-2 fw-bold text-warning mb-0"><?= $totalProducts ?></div>
                </div>
            </div>
        </div>
        <div class="card shadow border-0 w-100">
            <div class="card-body d-flex align-items-center justify-content-center gap-3 py-3">
                <div class="display-5 text-warning"><i class="bi bi-tags"></i></div>
                <div>
                    <div class="fw-bold fs-5 text-dark mb-1">Thống kê danh mục</div>
                    <div class="fs-2 fw-bold text-warning mb-0"><?= $totalCategories ?></div>
                </div>
            </div>
        </div>
        <div class="card shadow border-0 w-100">
            <div class="card-body d-flex align-items-center justify-content-center gap-3 py-3">
                <div class="display-5 text-info"><i class="bi bi-person-circle"></i></div>
                <div>
                    <div class="fw-bold fs-5 text-dark mb-1">Thống kê người dùng</div>
                    <div class="fs-2 fw-bold text-warning mb-0"><?= $totalUsers ?></div>
                </div>
            </div>
        </div>
        <div class="card shadow border-0 w-100">
            <div class="card-body d-flex align-items-center justify-content-center gap-3 py-3">
                <div class="display-5 text-danger"><i class="bi bi-bag-check"></i></div>
                <div>
                    <div class="fw-bold fs-5 text-dark mb-1">Thống kê đơn hàng</div>
                    <div class="fs-2 fw-bold text-warning mb-0"><?= $totalOrders ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-lg border-0 mt-5 mb-4 admin-chart-card">
        <div class="card-body">
            <div class="chart-wrapper">
                <canvas id="dashboardChart" height="320"></canvas>
            </div>
            <?php
            // Prepare legend data server-side so it matches the chart colors
            $labelsArr = ['Sản phẩm','Danh mục','Người dùng','Đơn hàng'];
            $valuesArr = [ (int)$totalProducts, (int)$totalCategories, (int)$totalUsers, (int)$totalOrders ];
            $totalSum = array_sum($valuesArr);
            $swatches = [
                'rgba(35,41,70,0.95)',
                'rgba(255,215,0,0.95)',
                'rgba(41,128,185,0.95)',
                'rgba(231,76,60,0.95)'
            ];
            ?>
            <div class="chart-legend" role="list" aria-label="Chú thích biểu đồ">
                <?php foreach($labelsArr as $i=>$lab):
                    $v = $valuesArr[$i];
                    $pct = $totalSum ? round($v / $totalSum * 100, 1) : 0;
                ?>
                    <div class="legend-item" role="listitem">
                        <span class="swatch" style="background: <?= htmlspecialchars($swatches[$i]) ?>"></span>
                        <span class="label"><?= htmlspecialchars($lab) ?></span>
                        <span class="value"><?= $v ?> (<?= $pct ?>%)</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('dashboardChart').getContext('2d');
        var rawData = [<?= $totalProducts ?>, <?= $totalCategories ?>, <?= $totalUsers ?>, <?= $totalOrders ?>];
        var labels = ['Sản phẩm', 'Danh mục', 'Người dùng', 'Đơn hàng'];
        var bgColors = [
            'rgba(35,41,70,0.95)',
            'rgba(255,215,0,0.95)',
            'rgba(41,128,185,0.95)',
            'rgba(231,76,60,0.95)'
        ];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{ data: rawData, backgroundColor: bgColors, borderColor: '#ffffff22', borderWidth: 1 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '50%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.75)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255,255,255,0.06)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context){
                                var v = context.dataset.data[context.dataIndex] || 0;
                                var total = context.dataset.data.reduce(function(a,b){return a+b;},0);
                                var p = total ? (v/total*100).toFixed(1) : 0;
                                return context.label + ': ' + v + ' ('+p+'%)';
                            }
                        }
                    }
                }
            }
        });
    });
    </script>

<?php require_once __DIR__ . '/inc/admin_footer.php'; ?>

