<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/inc/admin_header.php';

// Simple auth check - reuse existing admin auth if available
if(!function_exists('isAdmin') || !isAdmin()){
    // fallback: redirect to login
    header('Location: ' . BASE_URL . 'frontend/login.php'); exit;
}

$errors = [];
$success = false;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $source = trim($_POST['source'] ?? '');
    $thumb = trim($_POST['thumb'] ?? '');
    $category = trim($_POST['category'] ?? 'Khác');
    $pubdate = trim($_POST['pubdate'] ?? '');
    if(!$title && !$link) $errors[] = 'Phải có tiêu đề hoặc link.';
    // allow link-only posts: content optional
    if(empty($errors)){
        $file = __DIR__ . '/../storage/manual_news.json';
        $list = [];
        if(file_exists($file)){
            $list = json_decode(file_get_contents($file), true) ?: [];
        }
        $item = [
            'title' => $title,
            'link' => $link,
            'content' => $content,
            'source' => $source,
            'thumb' => $thumb,
            'category' => $category,
            'time' => $pubdate ? strtotime($pubdate) : time()
        ];
        array_unshift($list, $item); // newest first
        if(@file_put_contents($file, json_encode($list, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)) !== false){
            $success = true;
        } else {
            $errors[] = 'Không thể lưu tin. Kiểm tra quyền ghi thư mục storage.';
        }
    }
}
?>
<div class="container mt-4">
    <h2>Thêm tin tức (nhập tay)</h2>
    <?php if($success): ?>
        <div class="alert alert-success">Tin đã được lưu.</div>
    <?php endif; ?>
    <?php if($errors): ?>
        <div class="alert alert-danger"><?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tiêu đề</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
        </div>
            <div class="mb-3">
                <label class="form-label">Link bài báo (URL)</label>
                <input type="url" name="link" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($_POST['link'] ?? '') ?>">
                <div class="form-text">Bạn có thể chỉ dán link, hệ thống sẽ hiển thị tiêu đề/link ở frontend.</div>
            </div>
        <div class="mb-3">
            <label class="form-label">Nội dung / Trích đoạn (HTML allowed)</label>
            <textarea name="content" rows="6" class="form-control"><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
        </div>
        <div class="mb-3 row">
            <div class="col-md-4">
                <label class="form-label">Nguồn</label>
                <input type="text" name="source" class="form-control" value="<?= htmlspecialchars($_POST['source'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Thumbnail URL</label>
                <input type="text" name="thumb" class="form-control" placeholder="https://..." value="<?= htmlspecialchars($_POST['thumb'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ngày (YYYY-MM-DD)</label>
                <input type="date" name="pubdate" class="form-control" value="<?= htmlspecialchars($_POST['pubdate'] ?? '') ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên mục</label>
            <select name="category" class="form-select">
                <option> Sản phẩm</option>
                <option> Phần mềm</option>
                <option> Nghệ sĩ</option>
                <option> Tin âm nhạc</option>
                <option selected> Khác</option>
            </select>
        </div>
        <button class="btn btn-primary">Lưu tin</button>
        <a href="news_list.php" class="btn btn-secondary">Danh sách tin</a>
    </form>
</div>
<?php require_once __DIR__ . '/inc/admin_footer.php'; ?>
