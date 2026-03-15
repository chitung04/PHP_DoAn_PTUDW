<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/forum.css">

<div class="forum-container">

<h2 class="forum-title">Diễn đàn IUH Fashion</h2>


<?php if(isset($_SESSION['user'])): ?>

<button class="btn-post" onclick="togglePostForm()">
+ Đăng bài
</button>

<!-- FORM ĐĂNG BÀI -->
<div id="postForm" class="post-form">

<form action="index.php?page=forum" method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Tiêu đề bài viết..." required>

<textarea name="content" placeholder="Bạn muốn chia sẻ gì?" required></textarea>

<input type="file" name="image">

<button type="submit">
Đăng bài
</button>

</form>

</div>

<?php endif; ?>


<!-- DANH SÁCH BÀI -->
<div class="forum-list">

<?php foreach($posts as $p): ?>

<div class="forum-card">

<!-- USER -->
<div class="post-header">

<div class="avatar">
<img src="assets/images/user.png">
</div>

<div class="user-info">
<b><?php echo $p['fullname']; ?></b>
<span><?php echo $p['email']; ?></span>
</div>

</div>


<a class="post-link" href="index.php?page=forum-detail&id=<?php echo $p['id']; ?>">

<h3 class="post-title">
<?php echo $p['title']; ?>
</h3>

<p class="post-content">
<?php echo substr($p['content'],0,120); ?>...
</p>

<?php if(!empty($p['image'])): ?>
<img class="post-image" src="assets/images/forum/<?php echo $p['image']; ?>">
<?php endif; ?>

</a>

<!-- REACTION -->
<div class="post-footer">

<span>👁 <?php echo $p['views']; ?> lượt xem</span>

<span class="like">👍 <?php echo $p['likes']; ?></span>

<span class="dislike">👎 <?php echo $p['dislikes']; ?></span>

</div>

</div>

<?php endforeach; ?>

</div>

</div>


<script>

function togglePostForm(){

let form = document.getElementById("postForm");

if(form.style.display === "block"){
form.style.display = "none";
}else{
form.style.display = "block";
}

}

</script>

<?php include "views/layout/footer.php"; ?>