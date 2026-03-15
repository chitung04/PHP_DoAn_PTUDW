<?php
require_once '../models/Order.php';

$orderModel = new Order($conn);
$stats = $orderModel->getOrderStatistics();
?>

<div class="dashboard">
    <h1>Dashboard</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Tổng đơn hàng</h3>
            <p class="stat-number"><?= $stats['total_orders'] ?></p>
        </div>
        
        <div class="stat-card pending">
            <h3>Chờ xử lý</h3>
            <p class="stat-number"><?= $stats['pending_orders'] ?></p>
        </div>
        
        <div class="stat-card processing">
            <h3>Đang xử lý</h3>
            <p class="stat-number"><?= $stats['processing_orders'] ?></p>
        </div>
        
        <div class="stat-card shipping">
            <h3>Đang giao</h3>
            <p class="stat-number"><?= $stats['shipping_orders'] ?></p>
        </div>
        
        <div class="stat-card completed">
            <h3>Hoàn thành</h3>
            <p class="stat-number"><?= $stats['completed_orders'] ?></p>
        </div>
        
        <div class="stat-card cancelled">
            <h3>Đã hủy</h3>
            <p class="stat-number"><?= $stats['cancelled_orders'] ?></p>
        </div>
        
        <div class="stat-card revenue">
            <h3>Doanh thu</h3>
            <p class="stat-number"><?= number_format($stats['total_revenue'], 0, ',', '.') ?>đ</p>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Thao tác nhanh</h2>
        <div class="action-buttons">
            <a href="?page=orders&status=pending" class="btn btn-primary">Xem đơn chờ xử lý</a>
            <a href="?page=statistics" class="btn btn-secondary">Xem thống kê chi tiết</a>
        </div>
    </div>
</div>
