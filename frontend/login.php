<?php
require_once '../includes/bootstrap.php';

if(isLoggedIn()){
    // nếu đã đăng nhập thì redirect
    if($_SESSION['user']['role'] === 'admin'){
        header("Location: " . BASE_URL . "admin/dashboard.php");
    } else {
        header("Location: " . BASE_URL . "index.php");
    }
    exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = checkLogin($email, $password);

    if($user){
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        // Redirect admin hoặc customer
        if($user['role'] === 'admin'){
            header("Location: " . BASE_URL . "admin/dashboard.php");
        } else {
            header("Location: " . BASE_URL . "index.php");
        }
        exit;
    } else {
        $errors[] = "Email hoặc mật khẩu không đúng.";
    }
}
require_once '../includes/header.php';
?>

<div class="container mt-5" style="max-width: 400px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title mb-3 text-center">Đăng nhập</h3>

            <?php if($errors): ?>
                <div class="alert alert-danger">
                    <?php foreach($errors as $e) echo "<div>$e</div>"; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
            </form>

            <div class="mt-3 text-center">
                <a href="register.php">Chưa có tài khoản? Đăng ký</a>
            </div>

            <!-- Nút Google nằm ngay dưới link đăng ký -->
            <div class="d-grid mt-3">
                <a href="google-login.php" class="btn btn-danger">Đăng nhập với Google</a>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
