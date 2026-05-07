<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$errors = [];
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $sale_price = (float)$_POST['sale_price'];
    $category_id = (int)$_POST['category_id'];
    $description = trim($_POST['description']);

    $thumbnail = $_FILES['thumbnail'] ?? null;
    $uploadDir = __DIR__ . '/../uploads/';

    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    if($thumbnail && $thumbnail['tmp_name']){
        $ext = pathinfo($thumbnail['name'], PATHINFO_EXTENSION);
        $filename = time().'_'.rand(1000,9999).'.'.$ext;
        $target = $uploadDir.$filename;
            if(move_uploaded_file($thumbnail['tmp_name'], $target)){
                $thumbnailPath = 'admin/uploads/'.$filename;
            } else {
            $errors[] = "Upload ảnh thất bại.";
        }
    } else {
        $errors[] = "Vui lòng chọn ảnh sản phẩm.";
    }

    if(empty($errors)){
        $stmt = $pdo->prepare("INSERT INTO products (name, price, sale_price, category_id, description, thumbnail) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$name,$price,$sale_price,$category_id,$description,$thumbnailPath]);
        $success = "Thêm sản phẩm thành công!";
    }
}

// Lấy danh mục
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
<h2>Thêm sản phẩm mới</h2>

<?php if($errors): ?>
<div class="alert alert-danger">
    <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
</div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data" class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Tên sản phẩm</label>
        <input type="text" class="form-control" name="name" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Giá</label>
        <input type="number" step="0.01" class="form-control" name="price" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Giá khuyến mãi</label>
        <input type="number" step="0.01" class="form-control" name="sale_price">
    </div>
    <div class="col-md-6">
        <label class="form-label">Danh mục</label>
        <select name="category_id" class="form-select">
            <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Ảnh sản phẩm</label>
        <input type="file" name="thumbnail" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>
    <div class="col-12">
        <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
    </div>
</form>
</div>

<?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
