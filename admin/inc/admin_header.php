<?php
// admin/inc/admin_header.php
require_once __DIR__ . '/../../includes/bootstrap.php';
if (!isLoggedIn()) {
    header("Location: " . BASE_URL . "frontend/login.php");
    exit;
}
if($_SESSION['user']['role'] !== 'admin'){
    header('Location: ' . BASE_URL . 'index.php');
    exit;
}
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Music Store</title>
    <link href="<?= BASE_URL ?>assets/css/admin.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="admin">
<!-- Nút sidebar-toggle đã bị loại bỏ -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <h2>Music Admin</h2>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>admin/stats.php" class="nav-item"><i class="bi bi-bar-chart-line"></i><span>Thống kê</span></a>
        <a href="<?= BASE_URL ?>admin/dashboard.php" class="nav-item"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
        <a href="<?= BASE_URL ?>admin/products/index.php" class="nav-item"><i class="bi bi-music-note-list"></i><span>Sản phẩm</span></a>
        <a href="<?= BASE_URL ?>admin/categories/index.php" class="nav-item"><i class="bi bi-tags"></i><span>Danh mục</span></a>
        <a href="<?= BASE_URL ?>admin/orders/index.php" class="nav-item"><i class="bi bi-bag-check"></i><span>Đơn hàng</span></a>
        <a href="<?= BASE_URL ?>admin/users/index.php" class="nav-item"><i class="bi bi-person-circle"></i><span>Người dùng</span></a>
        <a href="<?= BASE_URL ?>admin/chat.php" class="nav-item"><i class="bi bi-chat-dots"></i><span>Chat hỗ trợ</span></a>
        <a href="<?= BASE_URL ?>frontend/logout.php" class="nav-item logout"><i class="bi bi-box-arrow-right"></i><span>Đăng xuất</span></a>
    </nav>
</aside>
<main class="admin-main" id="adminMain">

</script>
<script>
// Sidebar-toggle hoạt động trên mọi trang admin
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');
    const adminMain = document.getElementById('adminMain');
    if (sidebarToggle && adminSidebar && adminMain) {
        sidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('collapsed');
            adminMain.classList.toggle('collapsed');
        });
    }
});
</script>
</script>
