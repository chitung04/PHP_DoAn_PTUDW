<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>IUH Shop</title>

    <link rel="stylesheet" href="assets/header.css">
    <link rel="stylesheet" href="assets/footer.css">
    <link rel="stylesheet" href="assets/home.css">
    <link rel="stylesheet" href="assets/auth.css">
    <link rel="stylesheet" href="assets/product.css">
    <link rel="stylesheet" href="assets/giohang.css">
    <link rel="stylesheet" href="assets/forum.css">
    <link rel="stylesheet" href="assets/forum-detail.css">
    <link rel="stylesheet" href="assets/post.css">
    <link rel="stylesheet" href="assets/gioithieu.css">

    <!-- Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<header class="header">
    <div class="container">

        <!-- Logo -->
        <div class="logo">
            <img src="assets/images/logo/LOGO.png" alt="Logo">
        </div>

        <!-- Menu -->
        <nav class="menu">
            <a href="index.php?page=home">Trang chủ</a>
            <a href="index.php?page=products">Sản Phẩm</a>
            <a href="index.php?page=gioithieu">Giới thiệu</a>
            <a href="index.php?page=forum">Diễn đàn</a>
        </nav>

        <!-- Right side -->
        <div class="header-right">

            <!-- Search -->
            <div class="search-box">
                <input type="text" placeholder="Tìm kiếm...">
                <i class="fa fa-search"></i>
            </div>

            <!-- Icons -->
            <div class="icons">

                <?php if (isset($_SESSION['user'])): ?>
                    <div class="user-logged-in" style="display:flex;align-items:center;gap:10px;">
                        <span style="font-size:14px;font-weight:bold;">
                            Xin chào! <?php echo htmlspecialchars($_SESSION['user']['fullname']); ?>
                        </span>

                        <a href="index.php?page=logout" style="color:#ff4d4f;font-size:14px;text-decoration:none;">
                            <i class="fa fa-sign-out-alt"></i> Đăng xuất
                        </a>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login">
                        <i class="fa fa-user"></i>
                    </a>
                <?php endif; ?>

                <?php if(isset($_SESSION['user'])): ?>

                <?php
                $cartCount = 0;

                if(isset($_SESSION['cart'])){
                    foreach($_SESSION['cart'] as $item){
                        $cartCount += $item['quantity'];
                    }
                }
                ?>

                <!-- Giỏ hàng -->
                <a href="index.php?page=giohang" class="cart">
                    <i class="fa fa-bag-shopping"></i>
                    <span class="cart-count"><?php echo $cartCount; ?></span>
                </a>

                <!-- Đơn hàng của tôi -->
                <a href="my_orders.php" class="orders">
                    <i class="fa fa-box"></i>
                </a>

                <?php endif; ?>

                <!-- Language -->
                <div class="lang">
                    <span class="active">Vi</span>
                    <span>En</span>
                </div>

            </div>

        </div>

    </div>
</header>