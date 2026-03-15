<?php
require_once '../models/Order.php';

$orderModel = new Order($conn);

// Xử lý cập nhật trạng thái
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    if ($orderModel->updateStatus($order_id, $new_status)) {
        $success_message = "Cập nhật trạng thái đơn hàng thành công!";
    } else {
        $error_message = "Có lỗi xảy ra khi cập nhật!";
    }
}

// Lọc theo trạng thái
$filter_status = isset($_GET['status']) ? $_GET['status'] : null;
$orders = $orderModel->getAllOrders($filter_status);

$status_labels = [
    'pending' => 'Chờ xử lý',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];
?>

<div class="orders-page">
    <h1>Quản lý đơn hàng</h1>
    
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-error"><?= $error_message ?></div>
    <?php endif; ?>
    
    <div class="filter-bar">
        <a href="?page=orders" class="filter-btn <?= !$filter_status ? 'active' : '' ?>">Tất cả</a>
        <a href="?page=orders&status=pending" class="filter-btn <?= $filter_status == 'pending' ? 'active' : '' ?>">Chờ xử lý</a>
        <a href="?page=orders&status=processing" class="filter-btn <?= $filter_status == 'processing' ? 'active' : '' ?>">Đang xử lý</a>
        <a href="?page=orders&status=shipping" class="filter-btn <?= $filter_status == 'shipping' ? 'active' : '' ?>">Đang giao</a>
        <a href="?page=orders&status=completed" class="filter-btn <?= $filter_status == 'completed' ? 'active' : '' ?>">Hoàn thành</a>
        <a href="?page=orders&status=cancelled" class="filter-btn <?= $filter_status == 'cancelled' ? 'active' : '' ?>">Đã hủy</a>
    </div>
    
    <div class="orders-table">
        <table>
            <thead>
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>Số điện thoại</th>
                    <th>Tổng tiền</th>
                    <th>Phương thức TT</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">Không có đơn hàng nào</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td><?= htmlspecialchars($order['fullname']) ?></td>
                            <td><?= htmlspecialchars($order['phone']) ?></td>
                            <td><?= number_format($order['total_amount'], 0, ',', '.') ?>đ</td>
                            <td>
                                <?php if ($order['payment_method'] == 'Banking'): ?>
                                    <span style="color: #007bff;">💳 Chuyển khoản</span>
                                <?php else: ?>
                                    <span style="color: #28a745;">💵 COD</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $order['status'] ?>">
                                    <?= $status_labels[$order['status']] ?>
                                </span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="?page=order_detail&id=<?= $order['id'] ?>" class="btn btn-sm btn-info">Chi tiết</a>
                                
                                <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="">Đổi trạng thái</option>
                                            <?php if ($order['status'] == 'pending'): ?>
                                                <option value="processing">Xử lý</option>
                                                <option value="cancelled">Hủy</option>
                                            <?php elseif ($order['status'] == 'processing'): ?>
                                                <option value="shipping">Giao hàng</option>
                                                <option value="cancelled">Hủy</option>
                                            <?php elseif ($order['status'] == 'shipping'): ?>
                                                <option value="completed">Hoàn thành</option>
                                            <?php endif; ?>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
