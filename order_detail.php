<?php
session_start();
require_once 'config/database.php';
require_once 'models/Order.php';

if (!isset($_SESSION['user']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$orderModel = new Order($conn);
$order = $orderModel->getOrderById($_GET['id']);

if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
    header('Location: my_orders.php');
    exit();
}

$order_items = $orderModel->getOrderItems($order['id']);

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
    <title>Chi tiết đơn hàng #<?= $order['id'] ?> - IUH Shop</title>
    <link rel="stylesheet" href="assets/orders.css">
</head>
<body>
    <?php include 'views/layout/header.php'; ?>
    
    <div class="order-detail-container">
        <div class="page-header">
            <h1>Chi tiết đơn hàng #<?= $order['id'] ?></h1>
            <a href="my_orders.php" class="btn btn-secondary">Quay lại</a>
        </div>
        
        <div class="detail-grid">
            <div class="detail-card">
                <h3>Thông tin đơn hàng</h3>
                <table>
                    <tr>
                        <td>Mã đơn hàng:</td>
                        <td><strong>#<?= $order['id'] ?></strong></td>
                    </tr>
                    <tr>
                        <td>Trạng thái:</td>
                        <td>
                            <span class="status-badge status-<?= $order['status'] ?>">
                                <?= $status_labels[$order['status']] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>Ngày đặt:</td>
                        <td><?= date('d/m/Y H:i:s', strtotime($order['created_at'])) ?></td>
                    </tr>
                    <tr>
                        <td>Phương thức thanh toán:</td>
                        <td><?= $order['payment_method'] ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="detail-card">
                <h3>Thông tin giao hàng</h3>
                <table>
                    <tr>
                        <td>Người nhận:</td>
                        <td><?= htmlspecialchars($order['fullname']) ?></td>
                    </tr>
                    <tr>
                        <td>Số điện thoại:</td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><?= htmlspecialchars($order['email']) ?></td>
                    </tr>
                    <tr>
                        <td>Địa chỉ:</td>
                        <td><?= htmlspecialchars($order['address']) ?></td>
                    </tr>
                    <?php if ($order['note']): ?>
                    <tr>
                        <td>Ghi chú:</td>
                        <td><?= htmlspecialchars($order['note']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
        
        <div class="products-card">
            <h3>Sản phẩm đã đặt</h3>
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Size</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= strtoupper($item['size']) ?></td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" style="text-align: right;"><strong>Tổng cộng:</strong></td>
                        <td><strong><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    
    <?php include 'views/layout/footer.php'; ?>
</body>
</html>
