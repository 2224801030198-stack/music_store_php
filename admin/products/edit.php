<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$product){
    echo "<p>Sản phẩm không tồn tại.</p>";
    require_once '../../includes/footer.php';
    exit;
}

$errors = [];
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $price = (float)$_POST['price'];
    $sale_price = (float)$_POST['sale_price'];
    $category_id = (int)$_POST['category_id'];
    $description = trim($_POST['description']);
    $stock = max(0, (int)($_POST['stock'] ?? 0)); // Thêm dòng này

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
        $thumbnailPath = $product['thumbnail'];
    }

    if(empty($errors)){
        $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, sale_price=?, category_id=?, description=?, thumbnail=?, stock=? WHERE id=?");
        $stmt->execute([$name,$price,$sale_price,$category_id,$description,$thumbnailPath,$stock,$id]);
        $success = "✅ Cập nhật sản phẩm thành công!";
        $product = array_merge($product, [
            'name'=>$name, 'price'=>$price, 'sale_price'=>$sale_price,
            'category_id'=>$category_id, 'description'=>$description, 'thumbnail'=>$thumbnailPath, 'stock'=>$stock
        ]);
    }
}

// Lấy danh mục
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">✏️ Sửa sản phẩm</h2>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="btn btn-secondary btn-admin-back">
            <i class="bi bi-arrow-left"></i> Quay lại Dashboard
        </a>
    </div>

    <?php if($errors): ?>
    <div class="alert alert-danger">
        <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
    </div>
    <?php endif; ?>

    <?php if($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data" class="row g-3 bg-light p-4 rounded shadow-sm">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Tên sản phẩm</label>
            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Giá</label>
            <input type="number" step="0.01" class="form-control" name="price" value="<?= $product['price'] ?>" required>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Giá khuyến mãi</label>
            <input type="number" step="0.01" class="form-control" name="sale_price" value="<?= $product['sale_price'] ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Danh mục</label>
            <select name="category_id" class="form-select">
                <?php foreach($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $cat['id']==$product['category_id']?'selected':'' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Số lượng tồn kho</label>
            <input type="number" class="form-control" name="stock" min="0" value="<?= isset($product['stock']) ? $product['stock'] : 0 ?>" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Ảnh sản phẩm</label>
            <input type="file" name="thumbnail" class="form-control">
            <div class="mt-2">
                <?php if($product['thumbnail']): ?>
                    <img src="<?= getProductImageUrl($product['thumbnail']) ?>" style="max-width:150px; border-radius:10px;">
                <?php endif; ?>
            </div>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold">Mô tả</label>
            <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary px-4">💾 Cập nhật sản phẩm</button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
