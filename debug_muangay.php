<?php
session_start();

echo "<h1>DEBUG MUA NGAY</h1>";

echo "<h2>1. Session User:</h2>";
echo "<pre>";
print_r($_SESSION['user'] ?? 'KHÔNG CÓ - Bạn chưa đăng nhập!');
echo "</pre>";

echo "<h2>2. POST Data:</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>3. GET Data:</h2>";
echo "<pre>";
print_r($_GET);
echo "</pre>";

echo "<h2>4. Session Cart:</h2>";
echo "<pre>";
print_r($_SESSION['cart'] ?? 'Giỏ hàng trống');
echo "</pre>";

echo "<hr>";
echo "<h2>Test Form:</h2>";
?>

<form method="POST" action="debug_muangay.php">
    <input type="hidden" name="id" value="1">
    
    <label>
        <input type="radio" name="size" value="M"> Size M
    </label>
    
    <input type="number" name="quantity" value="1">
    
    <button type="submit">Test Submit</button>
</form>

<hr>
<a href="index.php">Về trang chủ</a>
