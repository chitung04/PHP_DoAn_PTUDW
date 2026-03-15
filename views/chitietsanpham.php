<?php include "views/layout/header.php"; ?>

<div class="product-detail">

<div class="detail-container">

<!-- ẢNH -->
<div class="detail-img">
<img src="assets/images/sanpham/<?php echo $product['image']; ?>">
</div>

<!-- THÔNG TIN -->
<div class="detail-info">

<h1><?php echo $product['tensanpham']; ?></h1>

<p class="price">
<?php echo number_format($product['giaban']); ?> đ
</p>

<p class="desc">
<?php echo $product['motasanpham']; ?>
</p>

<p>
<b>Loại:</b> <?php echo $product['loaisanpham']; ?>
</p>

<form method="POST" id="addCartForm">

<input type="hidden" name="id" value="<?php echo $product['masanpham']; ?>">

<!-- SIZE -->
<div class="size-box">

<h3>Chọn Size</h3>

<div class="size-list">

<?php if($product['size_s'] > 0): ?>
<label>
<input type="radio" name="size" value="S" class="size-radio">
S (<?php echo $product['size_s']; ?>)
</label>
<?php endif; ?>

<?php if($product['size_m'] > 0): ?>
<label>
<input type="radio" name="size" value="M" class="size-radio">
M (<?php echo $product['size_m']; ?>)
</label>
<?php endif; ?>

<?php if($product['size_l'] > 0): ?>
<label>
<input type="radio" name="size" value="L" class="size-radio">
L (<?php echo $product['size_l']; ?>)
</label>
<?php endif; ?>

<?php if($product['size_xl'] > 0): ?>
<label>
<input type="radio" name="size" value="XL" class="size-radio">
XL (<?php echo $product['size_xl']; ?>)
</label>
<?php endif; ?>

</div>
</div>

<!-- SỐ LƯỢNG -->
<div class="quantity-box">

<h3>Số lượng</h3>

<input type="number" name="quantity" value="1" min="1" id="quantity">

</div>

<!-- BUTTON -->
<div class="product-btn">

<?php if(isset($_SESSION['user'])): ?>

<button type="button" onclick="muaNgay()" class="btn-buy">
MUA NGAY
</button>

<button type="button" onclick="themVaoGio()" class="btn-cart">
THÊM VÀO GIỎ
</button>

<?php else: ?>

<a href="index.php?page=login" class="btn-buy">MUA NGAY</a>
<a href="index.php?page=login" class="btn-cart">THÊM VÀO GIỎ</a>

<?php endif; ?>

</div>

</form>

</div>

</div>

</div>

<script>

function checkSize(){
    const size = document.querySelector('input[name="size"]:checked');
    if(!size){
        alert("Bạn phải chọn size");
        return false;
    }
    return true;
}

function muaNgay(){
    console.log("=== MUA NGAY CLICKED ===");
    
    if(!checkSize()) {
        console.log("Size not selected");
        return;
    }
    
    const form = document.getElementById("addCartForm");
    console.log("Form found:", form);
    console.log("Form data:", new FormData(form));
    
    form.action = "index.php?page=muangay";
    console.log("Form action set to:", form.action);
    console.log("Submitting form...");
    
    form.submit();
}

function themVaoGio(){
    console.log("=== THEM VAO GIO CLICKED ===");
    
    if(!checkSize()) {
        console.log("Size not selected");
        return;
    }
    
    const form = document.getElementById("addCartForm");
    form.action = "index.php?page=addcart";
    form.submit();
}

</script>

<?php include "views/layout/footer.php"; ?>