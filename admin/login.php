<?php
// admin/login.php - Redirect to frontend login
require_once __DIR__ . '/../includes/config.php';
header("Location: " . BASE_URL . "frontend/login.php");
exit;
?>
