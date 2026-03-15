<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/css/giohang.css">

<div class="cart-page">

<h1 class="cart-title">GIỎ HÀNG</h1>

<?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

<form action="index.php?page=thanhtoan" method="POST">

<table class="cart-table">

<tr>
<th>
<input type="checkbox" id="checkAll">
</th>
<th>Ảnh</th>
<th>Tên sản phẩm</th>
<th>Size</th>
<th>Số lượng</th>
<th>Giá</th>
<th>Tổng</th>
<th>Xóa</th>
</tr>

<?php
foreach($_SESSION['cart'] as $key => $item):

$thanhtien = $item['price'] * $item['quantity'];
?>

<tr>

<td>

<input 
type="checkbox" 
class="product-check"
name="selected[]"
value="<?php echo $key; ?>"
data-price="<?php echo $thanhtien; ?>"
>

</td>

<td>

<img src="assets/images/sanpham/<?php echo $item['image']; ?>">

</td>

<td class="product-name">

<?php echo $item['name']; ?>

</td>

<td>

<?php echo $item['size']; ?>

</td>

<td>

<?php echo $item['quantity']; ?>

</td>

<td>

<?php echo number_format($item['price']); ?> đ

</td>

<td class="price-total">

<?php echo number_format($thanhtien); ?> đ

</td>

<td>

<a href="index.php?page=xoagiohang&key=<?php echo $key; ?>" class="btn-delete">
Xóa
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

<div class="cart-bottom">

<div class="cart-total">

Tổng tiền:
<span id="totalPrice">0 đ</span>

</div>

<div class="cart-actions">

<a href="index.php?page=sanpham" class="btn-back">
← Quay lại mua hàng
</a>

<button type="submit" class="btn-checkout">
Thanh toán
</button>

</div>

</div>

</form>

<?php else: ?>

<div class="cart-empty">

<h3>🛒 Giỏ hàng trống</h3>

<a href="index.php?page=sanpham" class="btn-back">
Mua sắm ngay
</a>

</div>

<?php endif; ?>

</div>


<script>

const checkboxes = document.querySelectorAll(".product-check");
const totalPrice = document.getElementById("totalPrice");
const checkAll = document.getElementById("checkAll");

function updateTotal(){

let total = 0;

checkboxes.forEach(cb => {

if(cb.checked){

total += parseInt(cb.dataset.price);

}

});

totalPrice.innerText = total.toLocaleString('vi-VN') + " đ";

}

checkboxes.forEach(cb => {

cb.addEventListener("change", updateTotal);

});

checkAll.addEventListener("change", function(){

checkboxes.forEach(cb => {

cb.checked = this.checked;

});

updateTotal();

});

</script>

<?php include "views/layout/footer.php"; ?>