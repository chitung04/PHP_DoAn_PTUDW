<?php
session_start();
require_once 'config/database.php';
require_once 'models/Order.php';

if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit();
}

$orderModel = new Order($conn);
$order = $orderModel->getOrderById($_GET['order_id']);

if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
    header('Location: index.php');
    exit();
}

$order_items = $orderModel->getOrderItems($order['id']);

$bank_info = [
    'bank_name' => 'Vietcombank',
    'account_name' => 'DO CHI TUNG',
    'account_no' => 'QRGD00093982668901',
    'branch' => 'PGD Văn Phúc',
    'qr_image' => 'assets/images/qr_vietcombank.jpg'
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đặt hàng thành công - IUH Shop</title>
<link rel="stylesheet" href="assets/checkout.css">
</head>

<body>

<?php include 'views/layout/header.php'; ?>

<div class="success-container">

<div class="success-box">

<div class="success-header">
<div class="success-icon">✓</div>
<h1>Đặt hàng thành công</h1>
<p>Cảm ơn bạn đã mua hàng tại IUH Shop</p>
</div>

<div class="success-grid">

<!-- LEFT -->
<div>

<div class="card">
<h3>📦 Thông tin đơn hàng</h3>

<div class="order-row">
<span>Mã đơn hàng</span>
<strong>#<?= $order['id'] ?></strong>
</div>

<div class="order-row">
<span>Ngày đặt</span>
<strong><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></strong>
</div>

<div class="order-row">
<span>Thanh toán</span>
<strong>
<?= $order['payment_method']=='Banking'
? 'Chuyển khoản ngân hàng'
: 'Thanh toán khi nhận hàng (COD)' ?>
</strong>
</div>

<div class="order-row total">
<span>Tổng tiền</span>
<strong><?= number_format($order['total_amount'],0,',','.') ?>đ</strong>
</div>

</div>


<div class="card">
<h3>🚚 Thông tin giao hàng</h3>

<p><strong>Người nhận:</strong> <?= htmlspecialchars($order['fullname']) ?></p>
<p><strong>Điện thoại:</strong> <?= htmlspecialchars($order['phone']) ?></p>
<p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['address']) ?></p>

</div>


<div class="card">
<h3>🛍 Sản phẩm đã đặt</h3>

<?php foreach ($order_items as $item): ?>

<div class="product-row">
<div>
<?= htmlspecialchars($item['product_name']) ?>
<small>Size: <?= strtoupper($item['size']) ?> × <?= $item['quantity'] ?></small>
</div>

<strong>
<?= number_format($item['subtotal'],0,',','.') ?>đ
</strong>
</div>

<?php endforeach; ?>

</div>

</div>


<!-- RIGHT -->
<div class="card payment-card">

<?php if ($order['payment_method']=='Banking'): ?>

<h3>💳 Thanh toán QR</h3>

<div class="amount-box">
<?= number_format($order['total_amount'],0,',','.') ?>đ
</div>

<img src="<?= $bank_info['qr_image'] ?>" class="qr-code">

<div class="bank-info">

<p><strong>Ngân hàng:</strong> <?= $bank_info['bank_name'] ?></p>
<p><strong>Chủ TK:</strong> <?= $bank_info['account_name'] ?></p>
<p><strong>Số TK:</strong> <?= $bank_info['account_no'] ?></p>

<p><strong>Nội dung CK:</strong>
<span class="transfer-code">
DH<?= $order['id'] ?>
</span>
</p>

</div>

<?php else: ?>

<h3>Thanh toán khi nhận hàng</h3>

<div class="cod-box">
<h2><?= number_format($order['total_amount'],0,',','.') ?>đ</h2>
<p>Bạn sẽ thanh toán khi nhận hàng.</p>
</div>

<div class="cod-info">

<p>📦 Đơn hàng đang được xử lý</p>
<p>🚚 Giao hàng trong <strong>2-4 ngày</strong></p>
<p>💵 Chuẩn bị tiền khi nhận hàng</p>

</div>

<?php endif; ?>

</div>

</div>

<div class="success-actions">

<a href="index.php" class="btn btn-primary">
Về trang chủ
</a>

<a href="index.php?page=my_orders" class="btn btn-secondary">
Đơn hàng của tôi
</a>

</div>

</div>

</div>

<?php include 'views/layout/footer.php'; ?>

</body>
</html>