<?php

class HomeController {

    private $conn;
    private $user;
    private $product;
    private $forum;

    public function __construct() {

        require_once "config/database.php";
        require_once "models/User.php";
        require_once "models/Product.php";
        require_once "models/Post.php";
        require_once "models/Forum.php";

        $this->conn = $conn;

        $this->user = new User($this->conn);
        $this->product = new Product($this->conn);
        $this->forum = new Forum($this->conn);
    }

    // ================= HOME =================
    public function home() {

        $loai = isset($_GET['loai']) ? $_GET['loai'] : null;

        if ($loai) {
            $products = $this->product->getProductByLoai($loai);
        } else {
            $products = $this->product->getAllProducts();
        }

        $bestSeller = $this->product->getBestSeller();

        require "views/home.php";
    }

    // ================= LOGOUT =================
    public function logout() {

        unset($_SESSION['user']);

        header("Location: index.php?page=home");
        exit();
    }

    // ================= LOGIN =================
    public function login() {

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $email = trim($_POST['email']);
            $password_raw = $_POST['password'];

            if (empty($email) || empty($password_raw)) {
                echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
            } else {

                $password = md5($password_raw);

                $loggedInUser = $this->user->login($email, $password);

                if ($loggedInUser) {

                    $_SESSION['user'] = $loggedInUser;

                    echo "<script>
                        alert('Đăng nhập thành công!');
                        window.location='index.php?page=home';
                    </script>";

                    return;

                } else {
                    echo "<script>alert('Sai email hoặc mật khẩu!');</script>";
                }
            }
        }

        require "views/login.php";
    }

    // ================= REGISTER =================
    public function register() {

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $fullname = trim($_POST['fullname']);
            $phone = trim($_POST['phone']);
            $email = trim($_POST['email']);
            $password_raw = $_POST['password'];
            $birthday = $_POST['birthday'];
            $gender = $_POST['gender'];
            $region = trim($_POST['region']);

            if (
                empty($fullname) || empty($phone) || empty($email) ||
                empty($password_raw) || empty($birthday) ||
                empty($gender) || empty($region)
            ) {
                echo "<script>alert('Vui lòng nhập đầy đủ thông tin');</script>";
                require "views/register.php";
                return;
            }

            if ($birthday > date("Y-m-d")) {
                echo "<script>alert('Ngày sinh không hợp lệ');</script>";
                require "views/register.php";
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "<script>alert('Email không hợp lệ');</script>";
                require "views/register.php";
                return;
            }

            $password = md5($password_raw);

            if ($this->user->checkEmail($email)) {
                echo "<script>alert('Email đã tồn tại');</script>";
                require "views/register.php";
                return;
            }

            if ($this->user->create($fullname, $phone, $email, $password, $birthday, $gender, $region)) {

                echo "<script>
                    alert('Đăng ký thành công');
                    window.location='index.php?page=login';
                </script>";

                return;

            } else {

                echo "<script>alert('Lỗi đăng ký');</script>";
                require "views/register.php";
                return;
            }
        }

        require "views/register.php";
    }

    // ================= CHI TIẾT SẢN PHẨM =================
    public function chitietsanpham(){

        $id = $_GET['id'];

        $product = $this->product->getProductById($id);

        require "views/chitietsanpham.php";
    }

    // ================= ADD CART =================
    public function addcart(){

        if(!isset($_SESSION['user'])){
            header("Location: index.php?page=login");
            exit();
        }

        if(!isset($_POST['id']) || !isset($_POST['size']) || !isset($_POST['quantity'])){
            echo "<script>alert('Dữ liệu không hợp lệ');history.back();</script>";
            exit();
        }

        $id = $_POST['id'];
        $size = $_POST['size'];
        $quantity = $_POST['quantity'];

        $product = $this->product->getProductById($id);

        if(!$product){
            echo "<script>alert('Sản phẩm không tồn tại');history.back();</script>";
            exit();
        }

        if(!$size){
            echo "<script>alert('Bạn phải chọn size');history.back();</script>";
            exit();
        }

        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }

        $key = $id."_".$size;

        if(isset($_SESSION['cart'][$key])){
            $_SESSION['cart'][$key]['quantity'] += $quantity;
        }else{
            $_SESSION['cart'][$key] = [
                'product_id'=>$id,
                'name'=>$product['tensanpham'],
                'price'=>$product['giaban'],
                'image'=>$product['image'],
                'size'=>$size,
                'quantity'=>$quantity
            ];
        }

        header("Location: index.php?page=giohang");
        exit();
    }

    // ================= MUA NGAY =================
    public function muangay(){
        
        // Debug
        error_log("=== MUA NGAY CALLED ===");
        error_log("POST data: " . print_r($_POST, true));
        error_log("SESSION user: " . print_r($_SESSION['user'] ?? 'not set', true));

        if(!isset($_SESSION['user'])){
            echo "<script>alert('Bạn chưa đăng nhập!');window.location='index.php?page=login';</script>";
            exit();
        }

        if(!isset($_POST['id']) || !isset($_POST['size']) || !isset($_POST['quantity'])){
            echo "<script>alert('Dữ liệu không hợp lệ: " . json_encode($_POST) . "');history.back();</script>";
            exit();
        }

        $id = $_POST['id'];
        $size = $_POST['size'];
        $quantity = $_POST['quantity'];

        $product = $this->product->getProductById($id);

        if(!$product){
            echo "<script>alert('Sản phẩm không tồn tại');history.back();</script>";
            exit();
        }

        if(!$size){
            echo "<script>alert('Bạn phải chọn size');history.back();</script>";
            exit();
        }

        // Xóa giỏ hàng cũ và thêm sản phẩm mới
        $_SESSION['cart'] = [];

        $key = $id."_".$size;

        $_SESSION['cart'][$key] = [
            'product_id'=>$id,
            'name'=>$product['tensanpham'],
            'price'=>$product['giaban'],
            'image'=>$product['image'],
            'size'=>$size,
            'quantity'=>$quantity
        ];

        // Debug
        error_log("Cart created: " . print_r($_SESSION['cart'], true));
        error_log("Redirecting to thanhtoan...");

        // Chuyển thẳng đến trang thanh toán
        header("Location: index.php?page=thanhtoan");
        exit();
    }

    // ================= XÓA GIỎ HÀNG =================
    public function xoagiohang(){

        $key = $_GET['key'];

        unset($_SESSION['cart'][$key]);

        header("Location: index.php?page=giohang");
    }

    // ================= GIỚI THIỆU + BLOG =================
    public function gioithieu(){

        $postModel = new Post($this->conn);

        $posts = $postModel->getAll();

        require "views/gioithieu.php";
    }

    // ================= CHI TIẾT BLOG =================
    public function postDetail(){

        $id = $_GET['id'];

        $postModel = new Post($this->conn);

        $post = $postModel->getById($id);

        require "views/post_detail.php";
    }

    // ================= FORUM =================
    public function forum(){

        if($_SERVER['REQUEST_METHOD'] == 'POST'){

            $title = $_POST['title'];
            $content = $_POST['content'];
            $image = "";

            if(isset($_FILES['image']) && $_FILES['image']['name']!=""){

                $image = $_FILES['image']['name'];

                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    "assets/images/forum/".$image
                );
            }

            $user_id = $_SESSION['user']['id'];

            $this->forum->createPost($title,$content,$image,$user_id);

            header("Location: index.php?page=forum");
            exit();
        }

        $posts = $this->forum->getAll();

        require "views/forum.php";
    }

    // ================= CHI TIẾT FORUM =================
   public function forumDetail(){

$id = $_GET['id'];

$post = $this->forum->getById($id);

require_once "models/Comment.php";

$commentModel = new Comment($this->conn);

$comments = $commentModel->getByPost($id);

require "views/forum_detail.php";

}
public function addComment(){

require_once "models/Comment.php";

$commentModel = new Comment($this->conn);

$post_id = $_POST['post_id'];
$comment = $_POST['comment'];
$user_id = $_SESSION['user']['id'];

$commentModel->create($post_id,$comment,$user_id);

header("Location: index.php?page=forum-detail&id=".$post_id);
exit();

}

}