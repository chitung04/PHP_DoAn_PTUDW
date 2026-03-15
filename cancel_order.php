<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user'])) {
header("Location: index.php?page=login");
exit();
}

if (!isset($_GET['id'])) {
header("Location: my_orders.php");
exit();
}

$order_id = intval($_GET['id']);
$user_id = $_SESSION['user']['id'];

/* kiểm tra đơn hàng */

$stmt = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
header("Location: my_orders.php");
exit();
}

/* chỉ cho hủy khi pending */

if ($order['status'] != 'pending') {
header("Location: my_orders.php");
exit();
}

/* cập nhật trạng thái */

$stmt = $conn->prepare("UPDATE orders SET status='cancelled' WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();

header("Location: my_orders.php");
exit();