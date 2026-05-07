<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
require_once __DIR__ . '/../inc/admin_header.php';

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    if(!$name || !$email || !$password) $errors[] = 'Vui lòng điền đầy đủ thông tin.';
    // check exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()) $errors[] = 'Email đã tồn tại.';
    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
        $stmt->execute([$name,$email,$hash,$role]);
        header('Location: ' . BASE_URL . 'admin/users/index.php'); exit;
    }
}
?>

<div class="container mt-4">
    <h2>Thêm người dùng</h2>
    <?php if($errors): ?><div class="alert alert-danger"><?php foreach($errors as $e) echo "<div>$e</div>"; ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Tên</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="admin">admin</option>
                <option value="customer" selected>customer</option>
                <option value="user">user</option>
            </select>
        </div>
        <button class="btn btn-success">Lưu</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>

    <?php require_once __DIR__ . '/../inc/admin_footer.php'; ?>
