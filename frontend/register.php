<?php
require_once '../includes/bootstrap.php';
require_once '../includes/header.php';

if(isLoggedIn()){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if(!$name || !$email || !$password || !$confirm){
        $errors[] = "Vui lòng điền đầy đủ thông tin.";
    }
    if($password !== $confirm){
        $errors[] = "Mật khẩu xác nhận không khớp.";
    }

    // Kiểm tra email đã tồn tại
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()){
        $errors[] = "Email đã được đăng ký.";
    }

    if(empty($errors)){
        // Insert user không hash password
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
        $stmt->execute([$name,$email,$password,'customer']);
        $_SESSION['user'] = [
            'id' => $pdo->lastInsertId(),
            'name' => $name,
            'email' => $email,
            'role' => 'customer'
        ];
        header("Location: " . BASE_URL . "index.php");
        exit;
    }
}
?>

<div class="container mt-5" style="max-width: 400px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-3 text-center">Đăng ký</h3>

            <?php if($errors): ?>
                <div class="alert alert-danger">
                    <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="post">
                <div class="mb-3">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Xác nhận mật khẩu</label>
                    <input type="password" name="confirm" class="form-control" required>
                </div>
                <button class="btn btn-success w-100" type="submit">Đăng ký</button>
                <a href="google-login.php" class="btn btn-danger w-100 mt-2" style="background:#ea4335;border:none">
                    Đăng ký bằng Google
                </a>
            </form>
            <div class="mt-3 text-center">
                <a href="login.php">Đã có tài khoản? Đăng nhập</a>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
