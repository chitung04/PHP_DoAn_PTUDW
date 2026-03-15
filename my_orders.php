<?php
session_start();
require_once 'config/database.php';
require_once 'controllers/OrderController.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit();
}

$orderController = new OrderController($conn);
$orders = $orderController->getUserOrders($_SESSION['user']['id']);

$status_labels = [
    'pending' => 'Chờ xử lý',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đơn hàng của tôi - IUH Shop</title>
<link rel="stylesheet" href="assets/orders.css">
</head>

<body>

<?php include 'views/layout/header.php'; ?>

<div class="orders-container">

<h1>Đơn hàng của tôi</h1>

<?php if (empty($orders)): ?>

<div class="empty-orders">
<p>Bạn chưa có đơn hàng nào</p>
<a href="index.php" class="btn btn-primary">Mua sắm ngay</a>
</div>

<?php else: ?>

<div class="orders-list">

<?php foreach ($orders as $order): ?>

<div class="order-card">

<div class="order-header">

<div class="order-id">
<strong>Đơn hàng #<?= $order['id'] ?></strong>
<span class="order-date">
<?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
</span>
</div>

<span class="status-badge status-<?= $order['status'] ?>">
<?= $status_labels[$order['status']] ?>
</span>

</div>


<div class="order-body">

<?php 
$items = $orderController->getOrderItems($order['id']);
foreach ($items as $item): 
?>

<div class="order-item">

<span>
<?= htmlspecialchars($item['product_name']) ?>
(Size: <?= strtoupper($item['size']) ?>)
x<?= $item['quantity'] ?>
</span>

<span>
<?= number_format($item['subtotal'],0,',','.') ?>đ
</span>

</div>

<?php endforeach; ?>

</div>


<div class="order-footer">

<div class="order-total">

<strong>Tổng tiền:</strong>

<span class="total-amount">
<?= number_format($order['total_amount'],0,',','.') ?>đ
</span>

</div>

<div class="order-actions">

<a href="order_detail.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-primary">
Chi tiết
</a>

<?php if ($order['status'] == 'pending'): ?>

<a href="cancel_order.php?id=<?= $order['id'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Bạn có chắc muốn hủy đơn hàng này?')">
Hủy đơn
</a>

<?php endif; ?>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>

<?php include 'views/layout/footer.php'; ?>

</body>
</html>