<?php
$host = "localhost";
$username = "root";
$password = ""; // WAMP mặc định không có mật khẩu
$database = "iuhshop";

// Tạo kết nối
$conn = new mysqli($host, $username, $password, $database);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Thiết lập charset UTF-8
$conn->set_charset("utf8");

// echo "Kết nối thành công!";
?>