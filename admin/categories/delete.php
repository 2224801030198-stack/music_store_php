<?php
require_once '../../includes/bootstrap.php';
requireLogin();
if($_SESSION['user']['role']!=='admin'){
    header("Location: " . BASE_URL . "index.php");
    exit;
}
$id = (int)($_GET['id'] ?? 0);
if($id){
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
}
header('Location: ' . BASE_URL . 'admin/categories/index.php');
exit;
?>
