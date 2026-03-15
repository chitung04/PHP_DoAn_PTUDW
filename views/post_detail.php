<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/post.css">

<div class="post-detail">

<h1><?php echo $post['title']; ?></h1>

<img src="assets/images/sanpham/<?php echo $post['image']; ?>">

<p>
<?php echo $post['content']; ?>
</p>

<a href="index.php?page=gioithieu">← Quay lại</a>

</div>

<?php include "views/layout/footer.php"; ?>