<?php
// File test để kiểm tra xem form có gửi đúng dữ liệu không
session_start();

echo "<h2>Test Mua Ngay</h2>";
echo "<pre>";
echo "SESSION USER: ";
print_r($_SESSION['user'] ?? 'Chưa đăng nhập');
echo "\n\nPOST DATA: ";
print_r($_POST);
echo "\n\nSESSION CART: ";
print_r($_SESSION['cart'] ?? 'Giỏ hàng trống');
echo "</pre>";

echo "<br><a href='index.php'>Về trang chủ</a>";
?>
