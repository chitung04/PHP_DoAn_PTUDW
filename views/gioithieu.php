<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/gioithieu.css">

<div class="about-page">

<!-- BANNER -->
<div class="about-banner">
    <h1>IUH FASHION SHOP</h1>
    <p>Phong cách trẻ trung – Cá tính – Hiện đại</p>
</div>

<!-- GIỚI THIỆU SHOP -->
<div class="about-shop">

<h2>Giới thiệu về IUH Shop</h2>

<p>
IUH Shop là thương hiệu thời trang trẻ trung dành cho sinh viên và giới trẻ yêu thích phong cách năng động. 
Chúng tôi mang đến những sản phẩm thời trang chất lượng cao với thiết kế hiện đại, phù hợp cho nhiều hoàn cảnh 
như đi học, đi làm, dạo phố hoặc du lịch.
</p>

<p>
IUH Shop cam kết mang lại trải nghiệm mua sắm tốt nhất với:
</p>

<ul>
<li>✔ Chất liệu cao cấp</li>
<li>✔ Thiết kế thời trang hiện đại</li>
<li>✔ Giá cả hợp lý</li>
<li>✔ Dịch vụ khách hàng tận tâm</li>
</ul>

</div>


<!-- BÀI VIẾT THỜI TRANG -->
<div class="fashion-news">

<h2>Bài viết thời trang</h2>

<div class="news-grid">

<?php foreach($posts as $post): ?>

<div class="news-card">

<img src="assets/images/sanpham/<?php echo $post['image']; ?>">

<h3><?php echo $post['title']; ?></h3>

<p>
<?php echo substr($post['content'],0,120); ?>...
</p>

<a href="index.php?page=post-detail&id=<?php echo $post['id']; ?>">
Xem thêm
</a>

</div>

<?php endforeach; ?>

</div>
</div>

</div>

</div>


<!-- CAM KẾT -->
<div class="about-commit">

<h2>Cam kết của chúng tôi</h2>

<div class="commit-grid">

<div>
<h3>Chất lượng</h3>
<p>Sản phẩm được kiểm tra kỹ trước khi đến tay khách hàng.</p>
</div>

<div>
<h3>Thời trang</h3>
<p>Cập nhật xu hướng thời trang mới nhất.</p>
</div>

<div>
<h3>Giá tốt</h3>
<p>Mang lại sản phẩm chất lượng với giá hợp lý.</p>
</div>

</div>

</div>

</div>

<?php include "views/layout/footer.php"; ?>