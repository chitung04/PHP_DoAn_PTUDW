<?php include "views/layout/header.php"; ?>

<link rel="stylesheet" href="assets/css/forum-detail.css">

<div class="forum-detail-container">

    <!-- POST -->
    <div class="forum-post">

        <h2 class="post-title"><?php echo $post['title']; ?></h2>

        <p class="post-author">
            Đăng bởi <b><?php echo $post['fullname']; ?></b>
        </p>

        <div class="post-content">
            <?php echo nl2br($post['content']); ?>
        </div>

        <?php if($post['image']){ ?>
            <div class="post-image">
                <img src="assets/images/forum/<?php echo $post['image']; ?>">
            </div>
        <?php } ?>

    </div>

    <!-- COMMENT FORM -->
    <div class="comment-box">

        <h3>Bình luận</h3>

        <?php if(isset($_SESSION['user'])){ ?>

        <form method="POST" action="index.php?page=addComment">

            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">

            <textarea name="comment" placeholder="Viết bình luận..." required></textarea>

            <button type="submit">Gửi bình luận</button>

        </form>

        <?php }else{ ?>

        <p class="login-warning">
            Bạn cần <a href="index.php?page=login">đăng nhập</a> để bình luận
        </p>

        <?php } ?>

    </div>

    <!-- COMMENT LIST -->
    <div class="comment-list">

        <h3>Danh sách bình luận</h3>

        <?php if(!empty($comments)){ ?>

            <?php foreach($comments as $c){ ?>

                <div class="comment-item">

                    <div class="comment-user">
                        <?php echo $c['fullname']; ?>
                    </div>

                    <div class="comment-text">
                        <?php echo $c['comment']; ?>
                    </div>

                </div>

            <?php } ?>

        <?php }else{ ?>

            <p>Chưa có bình luận nào</p>

        <?php } ?>

    </div>

</div>

<?php include "views/layout/footer.php"; ?>