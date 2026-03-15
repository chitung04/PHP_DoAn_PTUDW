<?php
class OrderController {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Tạo đơn hàng mới
    public function createOrder($data) {
        try {
            $this->conn->begin_transaction();
            
            // Thêm đơn hàng
            $sql = "INSERT INTO orders (user_id, fullname, phone, email, address, total_amount, payment_method, status, note) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?)";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issssdss", 
                $data['user_id'],
                $data['fullname'],
                $data['phone'],
                $data['email'],
                $data['address'],
                $data['total_amount'],
                $data['payment_method'],
                $data['note']
            );
            $stmt->execute();
            
            $order_id = $this->conn->insert_id;
            
            // Thêm chi tiết đơn hàng
            $sql_item = "INSERT INTO order_items (order_id, product_id, product_name, size, quantity, price, subtotal) 
                         VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt_item = $this->conn->prepare($sql_item);
            
            foreach ($data['items'] as $item) {
                $stmt_item->bind_param("iissidi",
                    $order_id,
                    $item['product_id'],
                    $item['product_name'],
                    $item['size'],
                    $item['quantity'],
                    $item['price'],
                    $item['subtotal']
                );
                $stmt_item->execute();
                
                // Cập nhật tồn kho và số lượng bán
                $this->updateProductStock($item['product_id'], $item['size'], $item['quantity']);
            }
            
            $this->conn->commit();
            return $order_id;
            
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
    
    // Cập nhật tồn kho sản phẩm
    private function updateProductStock($product_id, $size, $quantity) {
        $size_column = 'size_' . strtolower($size);
        
        $sql = "UPDATE products 
                SET $size_column = $size_column - ?,
                    tonkho = tonkho - ?,
                    soluongban = soluongban + ?
                WHERE masanpham = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiii", $quantity, $quantity, $quantity, $product_id);
        $stmt->execute();
    }
    
    // Lấy đơn hàng của user
    public function getUserOrders($user_id) {
        $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy chi tiết đơn hàng
    public function getOrderItems($order_id) {
        $sql = "SELECT * FROM order_items WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
