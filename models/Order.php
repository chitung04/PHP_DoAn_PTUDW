<?php
class Order {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Lấy tất cả đơn hàng
    public function getAllOrders($status = null) {
        $sql = "SELECT o.*, u.fullname as user_name 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id";
        
        if ($status) {
            $sql .= " WHERE o.status = ?";
        }
        
        $sql .= " ORDER BY o.created_at DESC";
        
        $stmt = $this->conn->prepare($sql);
        
        if ($status) {
            $stmt->bind_param("s", $status);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy chi tiết đơn hàng
    public function getOrderById($id) {
        $sql = "SELECT o.*, u.fullname as user_name, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
    
    // Lấy các sản phẩm trong đơn hàng
    public function getOrderItems($order_id) {
        $sql = "SELECT * FROM order_items WHERE order_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Cập nhật trạng thái đơn hàng
    public function updateStatus($id, $status) {
        $sql = "UPDATE orders SET status = ? WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $id);
        
        return $stmt->execute();
    }
    
    // Thống kê đơn hàng theo trạng thái
    public function getOrderStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                    SUM(CASE WHEN status = 'shipping' THEN 1 ELSE 0 END) as shipping_orders,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_orders,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                    SUM(CASE WHEN status = 'completed' THEN total_amount ELSE 0 END) as total_revenue
                FROM orders";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
    
    // Thống kê doanh thu theo tháng
    public function getMonthlyRevenue($year = null) {
        if (!$year) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                    MONTH(created_at) as month,
                    COUNT(*) as order_count,
                    SUM(total_amount) as revenue
                FROM orders 
                WHERE YEAR(created_at) = ? AND status = 'completed'
                GROUP BY MONTH(created_at)
                ORDER BY month";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $year);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Sản phẩm bán chạy nhất
    public function getTopSellingProducts($limit = 10) {
        $sql = "SELECT 
                    p.masanpham,
                    p.tensanpham,
                    p.image,
                    SUM(oi.quantity) as total_sold,
                    SUM(oi.subtotal) as total_revenue
                FROM order_items oi
                JOIN products p ON oi.product_id = p.masanpham
                JOIN orders o ON oi.order_id = o.id
                WHERE o.status = 'completed'
                GROUP BY p.masanpham
                ORDER BY total_sold DESC
                LIMIT ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
