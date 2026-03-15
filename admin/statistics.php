<?php
require_once '../models/Order.php';

$orderModel = new Order($conn);

// Lấy năm từ query string hoặc năm hiện tại
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Lấy thống kê
$stats = $orderModel->getOrderStatistics();
$monthly_revenue = $orderModel->getMonthlyRevenue($year);
$top_products = $orderModel->getTopSellingProducts(10);

// Chuẩn bị dữ liệu cho biểu đồ
$months = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 
           'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'];
$revenue_data = array_fill(1, 12, 0);
$order_data = array_fill(1, 12, 0);

foreach ($monthly_revenue as $data) {
    $revenue_data[$data['month']] = $data['revenue'];
    $order_data[$data['month']] = $data['order_count'];
}

$status_labels = [
    'pending' => 'Chờ xử lý',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];
?>

<div class="statistics-page">
    <h1>Thống kê đơn hàng</h1>
    
    <!-- Tổng quan -->
    <div class="stats-overview">
        <h2>Tổng quan</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Tổng đơn hàng</h3>
                <p class="stat-number"><?= $stats['total_orders'] ?></p>
            </div>
            
            <div class="stat-card completed">
                <h3>Đơn hoàn thành</h3>
                <p class="stat-number"><?= $stats['completed_orders'] ?></p>
            </div>
            
            <div class="stat-card revenue">
                <h3>Tổng doanh thu</h3>
                <p class="stat-number"><?= number_format($stats['total_revenue'], 0, ',', '.') ?>đ</p>
            </div>
            
            <div class="stat-card">
                <h3>Giá trị TB/Đơn</h3>
                <p class="stat-number">
                    <?php 
                    $avg = $stats['completed_orders'] > 0 ? $stats['total_revenue'] / $stats['completed_orders'] : 0;
                    echo number_format($avg, 0, ',', '.') . 'đ';
                    ?>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Thống kê theo trạng thái -->
    <div class="status-stats">
        <h2>Phân bổ theo trạng thái</h2>
        <div class="status-grid">
            <?php foreach ($status_labels as $status => $label): ?>
                <div class="status-item status-<?= $status ?>">
                    <div class="status-label"><?= $label ?></div>
                    <div class="status-count"><?= $stats[$status . '_orders'] ?></div>
                    <div class="status-percent">
                        <?php 
                        $percent = $stats['total_orders'] > 0 ? 
                            round(($stats[$status . '_orders'] / $stats['total_orders']) * 100, 1) : 0;
                        echo $percent . '%';
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Doanh thu theo tháng -->
    <div class="monthly-stats">
        <div class="section-header">
            <h2>Doanh thu theo tháng năm <?= $year ?></h2>
            <div class="year-selector">
                <a href="?page=statistics&year=<?= $year - 1 ?>" class="btn btn-sm">◀ <?= $year - 1 ?></a>
                <span class="current-year"><?= $year ?></span>
                <a href="?page=statistics&year=<?= $year + 1 ?>" class="btn btn-sm"><?= $year + 1 ?> ▶</a>
            </div>
        </div>
        
        <div class="chart-container">
            <table class="monthly-table">
                <thead>
                    <tr>
                        <th>Tháng</th>
                        <th>Số đơn</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_orders_year = 0;
                    $total_revenue_year = 0;
                    for ($i = 1; $i <= 12; $i++): 
                        $total_orders_year += $order_data[$i];
                        $total_revenue_year += $revenue_data[$i];
                    ?>
                        <tr>
                            <td><?= $months[$i-1] ?></td>
                            <td><?= $order_data[$i] ?></td>
                            <td><?= number_format($revenue_data[$i], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td><strong>Tổng</strong></td>
                        <td><strong><?= $total_orders_year ?></strong></td>
                        <td><strong><?= number_format($total_revenue_year, 0, ',', '.') ?>đ</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- Biểu đồ cột đơn giản -->
        <div class="bar-chart">
            <?php for ($i = 1; $i <= 12; $i++): 
                $max_revenue = max($revenue_data);
                $height = $max_revenue > 0 ? ($revenue_data[$i] / $max_revenue) * 200 : 0;
            ?>
                <div class="bar-item">
                    <div class="bar" style="height: <?= $height ?>px;" title="<?= number_format($revenue_data[$i], 0, ',', '.') ?>đ">
                        <span class="bar-value"><?= $revenue_data[$i] > 0 ? number_format($revenue_data[$i]/1000, 0) . 'k' : '' ?></span>
                    </div>
                    <div class="bar-label">T<?= $i ?></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
    
    <!-- Sản phẩm bán chạy -->
    <div class="top-products">
        <h2>Top 10 sản phẩm bán chạy</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Đã bán</th>
                    <th>Doanh thu</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($top_products)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Chưa có dữ liệu</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($top_products as $index => $product): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($product['tensanpham']) ?></td>
                            <td>
                                <img src="../assets/images/sanpham/<?= $product['image'] ?>" 
                                     alt="<?= htmlspecialchars($product['tensanpham']) ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td><?= $product['total_sold'] ?> sản phẩm</td>
                            <td><?= number_format($product['total_revenue'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
