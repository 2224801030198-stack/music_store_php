<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$user){ echo '<div class="container mt-4"><div class="alert alert-danger">Không tìm thấy người dùng.</div></div>'; require_once '../../includes/footer.php'; exit; }

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = $_POST['password'];
    if(!$name || !$email) $errors[] = 'Vui lòng điền đầy đủ thông tin.';
    if(empty($errors)){
        if($password){
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=?, role=? WHERE id=?");
            $stmt->execute([$name,$email,$hash,$role,$id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, role=? WHERE id=?");
            $stmt->execute([$name,$email,$role,$id]);
        }
        header('Location: ' . BASE_URL . 'admin/users/index.php'); exit;
    }
}
?>

<div class="container mt-4">
    <h2>Sửa người dùng</h2>
    <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu (để trống nếu không đổi)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>admin</option>
                <option value="customer" <?= $user['role']==='customer'?'selected':'' ?>>customer</option>
                <option value="user" <?= $user['role']==='user'?'selected':'' ?>>user</option>
            </select>
        </div>
        <button class="btn btn-primary">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

    <?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
