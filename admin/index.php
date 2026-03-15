<?php
session_start();
require_once '../config/database.php';

// Kiểm tra đăng nhập admin
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Kiểm tra quyền admin
$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user || $user['role'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - IUH Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="admin-container">
    <aside class="sidebar" id="sidebar">

<div class="logo">
    <span class="toggle-btn" onclick="toggleSidebar()">☰</span>
    <span class="logo-text">IUH Shop</span>
</div>

<nav class="menu">

<a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
    <span class="icon">📊</span>
    <span class="text">Dashboard</span>
</a>

<a href="?page=orders" class="<?= $page == 'orders' ? 'active' : '' ?>">
    <span class="icon">📦</span>
    <span class="text">Đơn hàng</span>
</a>

<a href="?page=statistics" class="<?= $page == 'statistics' ? 'active' : '' ?>">
    <span class="icon">📈</span>
    <span class="text">Thống kê</span>
</a>

<a href="logout.php">
    <span class="icon">🚪</span>
    <span class="text">Đăng xuất</span>
</a>

</nav>

</aside>
        <main class="main-content">
            <?php
            switch($page) {
                case 'orders':
                    include 'orders.php';
                    break;
                case 'statistics':
                    include 'statistics.php';
                    break;
                case 'order_detail':
                    include 'order_detail.php';
                    break;
                default:
                    include 'dashboard.php';
            }
            ?>
        </main>
    </div>
</body>
<script>

function toggleSidebar(){

    const sidebar = document.querySelector(".sidebar");
    const main = document.querySelector(".main-content");

    sidebar.classList.toggle("collapsed");
    main.classList.toggle("expanded");

}

</script>
</html>
