<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/auth.css">

<div class="auth-wrapper">
    <div class="auth-box">

        <div class="auth-tabs">
            <a href="index.php?page=login">ĐĂNG NHẬP</a>
            <a href="index.php?page=register" class="active">ĐĂNG KÝ</a>
        </div>

        <form method="POST" action="index.php?page=register">

            <label>Họ và tên *</label>
            <input type="text" name="fullname" required>

            <label>Số điện thoại *</label>
            <input type="text" name="phone" required>

            <label>Email *</label>
            <input type="email" name="email" required>

            <label>Mật khẩu *</label>
            <input type="password" name="password" required>

            <label>Ngày sinh *</label>
            <input type="date" name="birthday" max="<?= date('Y-m-d') ?>" required>

            <label>Giới tính *</label>
            <div>
                <input type="radio" name="gender" value="Nam" required> Nam
                <input type="radio" name="gender" value="Nữ"> Nữ
            </div>

            <label>Khu vực *</label>
            <select name="region" required>
                <option value="">-- Chọn khu vực --</option>
                <option>Miền Bắc</option>
                <option>Miền Trung</option>
                <option>Miền Nam</option>
            </select>

            <button type="submit">ĐĂNG KÝ</button>

        </form>

    </div>
</div>

<?php include "views/layout/footer.php"; ?>