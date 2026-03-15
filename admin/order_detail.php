<?php
require_once '../models/Order.php';

if (!isset($_GET['id'])) {
    header('Location: ?page=orders');
    exit();
}

$orderModel = new Order($conn);
$order = $orderModel->getOrderById($_GET['id']);

if (!$order) {
    header('Location: ?page=orders');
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

<div class="order-detail">
    <div class="page-header">
        <h1>Chi tiết đơn hàng #<?= $order['id'] ?></h1>
        <a href="?page=orders" class="btn btn-secondary">Quay lại</a>
    </div>
    
    <div class="order-info-grid">
        <div class="info-card">
            <h3>Thông tin đơn hàng</h3>
            <table class="info-table">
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
                <tr>
                    <td>Tổng tiền:</td>
                    <td><strong><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</strong></td>
                </tr>
            </table>
        </div>
        
        <div class="info-card">
            <h3>Thông tin khách hàng</h3>
            <table class="info-table">
                <tr>
                    <td>Họ tên:</td>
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
    
    <div class="order-items">
        <h3>Sản phẩm đã đặt</h3>
        <table>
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
    
    <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
    <div class="order-actions">
        <h3>Cập nhật trạng thái</h3>
        <form method="POST" action="?page=orders">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <input type="hidden" name="update_status" value="1">
            
            <select name="status" required>
                <option value="">-- Chọn trạng thái --</option>
                <?php if ($order['status'] == 'pending'): ?>
                    <option value="processing">Đang xử lý</option>
                    <option value="cancelled">Hủy đơn</option>
                <?php elseif ($order['status'] == 'processing'): ?>
                    <option value="shipping">Đang giao hàng</option>
                    <option value="cancelled">Hủy đơn</option>
                <?php elseif ($order['status'] == 'shipping'): ?>
                    <option value="completed">Hoàn thành</option>
                <?php endif; ?>
            </select>
            
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </form>
    </div>
    <?php endif; ?>
</div>
