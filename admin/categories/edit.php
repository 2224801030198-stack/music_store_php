<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$cat){ echo '<div class="container mt-4"><div class="alert alert-danger">Không tìm thấy danh mục.</div></div>'; require_once '../../includes/footer.php'; exit; }

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon'] ?? '');
    if(!$name) $errors[] = 'Tên danh mục không được để trống.';
    if(empty($errors)){
        $stmt = $pdo->prepare("UPDATE categories SET name=?, description=?, icon=? WHERE id=?");
        $stmt->execute([$name, $description, $icon, $id]);
        header('Location: ' . BASE_URL . 'admin/categories/index.php');
        exit;
    }
}
?>

<div class="container mt-4">
    <h2>Sửa danh mục</h2>
    <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($cat['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($cat['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Icon (URL hoặc emoji)</label>
            <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($cat['icon'] ?? '') ?>" placeholder="Ví dụ: /assets/icons/guitar.svg hoặc 🎸">
            <div class="form-text">Nhập emoji, đường dẫn hình (SVG/PNG) hoặc tên biểu tượng.</div>
        </div>
        <button class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

    <?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
