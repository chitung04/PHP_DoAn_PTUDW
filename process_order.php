<?php
session_start();
require_once 'config/database.php';
require_once 'controllers/OrderController.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit();
}

// Kiểm tra giỏ hàng
if (empty($_SESSION['cart'])) {
    header('Location: index.php?page=giohang');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Chuẩn bị dữ liệu đơn hàng
        $cart = $_SESSION['cart'];
        $items = [];
        $total = 0;
        
        foreach ($cart as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            
            $items[] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $subtotal
            ];
        }
        
        $order_data = [
            'user_id' => $_SESSION['user']['id'],
            'fullname' => $_POST['fullname'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'address' => $_POST['address'],
            'total_amount' => $total,
            'payment_method' => $_POST['payment_method'],
            'note' => $_POST['note'] ?? '',
            'items' => $items
        ];
        
        // Tạo đơn hàng
        $orderController = new OrderController($conn);
        $order_id = $orderController->createOrder($order_data);
        
        // Xóa giỏ hàng
        unset($_SESSION['cart']);
        
        // Chuyển đến trang thành công
        header('Location: order_success.php?order_id=' . $order_id);
        exit();
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Có lỗi xảy ra khi đặt hàng: ' . $e->getMessage();
        header('Location: index.php?page=thanhtoan');
        exit();
    }
} else {
    header('Location: index.php?page=thanhtoan');
    exit();
}
