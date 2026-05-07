<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}

// Lấy ID sản phẩm
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Xóa sản phẩm
$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
