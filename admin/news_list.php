<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/inc/admin_header.php';
if(!function_exists('isAdmin') || !isAdmin()){ header('Location: ' . BASE_URL . 'frontend/login.php'); exit; }
$file = __DIR__ . '/../storage/manual_news.json';
$list = [];
if(file_exists($file)) $list = json_decode(file_get_contents($file), true) ?: [];
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_index'])){
    $idx = (int)$_POST['delete_index'];
    if(isset($list[$idx])){ array_splice($list,$idx,1); file_put_contents($file,json_encode($list, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)); }
    header('Location: ' . BASE_URL . 'admin/news_list.php'); exit;
}
?>
<div class="container mt-4">
    <h2>Danh sách tin đã nhập tay</h2>
    <a href="news_add.php" class="btn btn-primary mb-3">Thêm tin mới</a>
    <?php if(empty($list)): ?>
        <div class="alert alert-info">Chưa có tin nào.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach($list as $i=>$it): ?>
                <div class="list-group-item mb-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5>
                                <?php if(!empty($it['link'])): ?>
                                    <a href="<?= htmlspecialchars($it['link']) ?>" target="_blank" rel="noopener noreferrer"><?= htmlspecialchars($it['title'] ?: $it['link']) ?></a>
                                <?php else: ?>
                                    <?= htmlspecialchars($it['title']) ?>
                                <?php endif; ?>
                            </h5>
                            <div class="text-muted"><?= htmlspecialchars($it['source'] ?? '') ?> · <?= date('d/m/Y', $it['time']) ?></div>
                        </div>
                        <form method="post" onsubmit="return confirm('Xóa?')">
                            <input type="hidden" name="delete_index" value="<?= $i ?>">
                            <button class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </div>
                    <div class="mt-2"><?= $it['content'] ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/inc/admin_footer.php'; ?>