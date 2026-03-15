<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/auth.css">

<div class="auth-wrapper">

    <div class="auth-box">

        <!-- Tabs -->
        <div class="auth-tabs">
            <a href="index.php?page=login" class="active">ĐĂNG NHẬP</a>
            <a href="index.php?page=register">ĐĂNG KÝ</a>
        </div>

        <form method="POST" action="index.php?page=login">
    <label>Email</label>
    <input type="text" name="email" placeholder="Nhập Email" required>

    <label>Mật khẩu</label>
    <input type="password" name="password" placeholder="Mật khẩu" required>

    <button type="submit">ĐĂNG NHẬP</button>

    <div class="forgot">
        <a href="#">Bạn muốn tìm lại mật khẩu?</a>
    </div>
</form>

    </div>

</div>

<?php include "views/layout/footer.php"; ?>