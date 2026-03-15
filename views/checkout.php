<?php

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit();
}

// Kiểm tra sản phẩm được chọn
if (!isset($_POST['selected']) || empty($_POST['selected'])) {
    echo "<script>
        alert('Vui lòng chọn sản phẩm cần thanh toán');
        window.location='index.php?page=giohang';
    </script>";
    exit();
}

$selected = $_POST['selected'];

// Lấy thông tin user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user']['id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Lấy giỏ hàng
$cart = $_SESSION['cart'];

$total = 0;
$cart_items = [];

// Chỉ lấy sản phẩm được chọn
foreach ($selected as $key) {

    if (!isset($cart[$key])) continue;

    $item = $cart[$key];

    $subtotal = $item['price'] * $item['quantity'];

    $total += $subtotal;

    $cart_items[] = [
        'key' => $key,
        'product_id' => $item['product_id'],
        'product_name' => $item['name'],
        'image' => $item['image'],
        'size' => $item['size'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'subtotal' => $subtotal
    ];
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Thanh toán - IUH Shop</title>

<link rel="stylesheet" href="assets/checkout-page.css">

</head>

<body>

<?php include 'views/layout/header.php'; ?>

<div class="checkout-container">

<h1>Thanh toán đơn hàng</h1>

<form action="process_order.php" method="POST">

<!-- gửi key sản phẩm sang process_order -->
<?php foreach ($selected as $key): ?>
<input type="hidden" name="selected[]" value="<?= $key ?>">
<?php endforeach; ?>

<div class="checkout-grid">

<!-- THÔNG TIN GIAO HÀNG -->
<div class="shipping-info">

<h2>Thông tin giao hàng</h2>

<div class="form-group">
<label>Họ và tên *</label>
<input type="text" name="fullname"
value="<?= htmlspecialchars($user['fullname']) ?>" required>
</div>

<div class="form-group">
<label>Số điện thoại *</label>
<input type="tel" name="phone"
value="<?= htmlspecialchars($user['phone']) ?>" required>
</div>

<div class="form-group">
<label>Email *</label>
<input type="email" name="email"
value="<?= htmlspecialchars($user['email']) ?>" required>
</div>

<div class="form-group">
<label>Địa chỉ giao hàng *</label>
<textarea name="address" rows="3" required></textarea>
</div>

<div class="form-group">
<label>Ghi chú</label>
<textarea name="note" rows="2"></textarea>
</div>

<div class="form-group">
<label>Phương thức thanh toán *</label>

<select name="payment_method" required>

<option value="COD">Thanh toán khi nhận hàng (COD)</option>

<option value="Banking">Chuyển khoản ngân hàng</option>

</select>

</div>

</div>


<!-- ĐƠN HÀNG -->
<div class="order-summary">

<h2>Đơn hàng của bạn</h2>

<div class="order-items">

<?php foreach ($cart_items as $item): ?>

<div class="order-item">

<img src="assets/images/sanpham/<?= $item['image'] ?>">

<div class="item-info">

<h4><?= htmlspecialchars($item['product_name']) ?></h4>

<p>
Size: <?= strtoupper($item['size']) ?> |
SL: <?= $item['quantity'] ?>
</p>

<p class="item-price">
<?= number_format($item['subtotal'],0,',','.') ?>đ
</p>

</div>

</div>

<?php endforeach; ?>

</div>


<div class="order-total">

<div class="total-row">
<span>Tạm tính:</span>
<span><?= number_format($total,0,',','.') ?>đ</span>
</div>

<div class="total-row">
<span>Phí vận chuyển:</span>
<span>Miễn phí</span>
</div>

<div class="total-row final">
<span>Tổng cộng:</span>
<span><?= number_format($total,0,',','.') ?>đ</span>
</div>

</div>

<button type="submit" class="btn-order">
Đặt hàng
</button>

<a href="index.php?page=giohang" class="btn-back-cart">
← Quay lại giỏ hàng
</a>

</div>

</div>

</form>

</div>

<?php include 'views/layout/footer.php'; ?>

</body>

</html>