<?php include "views/layout/header.php"; ?>

<div class="home">

    <!-- HERO BANNER -->
    <section class="hero">
        <div class="hero-content">
            <p>Thời trang cao cấp - Tinh tế & Hiện đại</p>
            <a href="#" class="btn-primary">KHÁM PHÁ NGAY</a>
        </div>
    </section>

    <!-- MENU PHÂN LOẠI -->
    <section class="filter-menu">
        <div class="filter-list">
            <a href="index.php?page=home" class="active">TẤT CẢ</a>
            <a href="index.php?page=home&loai=Áo">ÁO</a>
            <a href="index.php?page=home&loai=Quần">QUẦN</a>
            <a href="index.php?page=home&loai=Giày">GIÀY</a>
            <a href="index.php?page=home&loai=Phụ kiện">PHỤ KIỆN</a>
        </div>
    </section>

<section class="product-section">
    <h2>TẤT CẢ SẢN PHẨM</h2>

    <div class="product-grid" id="productGrid">

        <?php foreach($products as $index => $product): ?>

        <a href="index.php?page=chitietsanpham&id=<?php echo $product['masanpham']; ?>" 
           class="product-link product-item <?php echo ($index >= 8) ? 'hidden-product' : ''; ?>">

            <div class="product-card">

                <div class="product-img">
                    <img src="assets/images/sanpham/<?php echo $product['image']; ?>" alt="">
                </div>

                <div class="product-info">
                    <h4><?php echo $product['tensanpham']; ?></h4>

                    <p class="price">
                        <?php echo number_format($product['giaban']); ?> đ
                    </p>
                </div>

            </div>

        </a>

        <?php endforeach; ?>

    </div>

    <!-- nút xem thêm -->
    <div class="view-more">
        <button id="viewMoreBtn">XEM THÊM</button>
    </div>

</section>

    <!-- SẢN PHẨM BÁN CHẠY -->
<section class="best-seller">
    <h2>SẢN PHẨM BÁN CHẠY</h2>

    <div class="product-grid">

        <?php $index = 1; foreach($bestSeller as $product): ?>

        <a href="index.php?page=chitietsanpham&id=<?php echo $product['masanpham']; ?>" class="product-link">

            <div class="product-card highlight top-<?php echo $index; ?>">

                <div class="product-img">

                    <img src="assets/images/sanpham/<?php echo $product['image']; ?>" alt="">

                    <span class="rank">
                        <?php 
                            if($index == 1){
                                echo "👑";
                            }else{
                                echo $index;
                            }
                        ?>
                    </span>

                </div>

                <div class="product-info">
                    <h4><?php echo $product['tensanpham']; ?></h4>

                    <p class="price">
                        <?php echo number_format($product['giaban']); ?> đ
                    </p>
                </div>

            </div>

        </a>

        <?php $index++; endforeach; ?>

    </div>
</section>

</div>

<script>
document.getElementById("viewMoreBtn").addEventListener("click", function(){

    const hiddenProducts = document.querySelectorAll(".hidden-product");

    hiddenProducts.forEach(function(product){
        product.style.display = "block";
    });

    // ẩn nút sau khi bấm
    this.style.display = "none";
});
</script>

<?php include "views/layout/footer.php"; ?>