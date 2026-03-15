<?php

class Product {

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // Lấy tất cả sản phẩm
    public function getAllProducts(){

        $sql = "SELECT * FROM products ORDER BY masanpham DESC";

        $result = mysqli_query($this->conn, $sql);

        $products = [];

        while($row = mysqli_fetch_assoc($result)){
            $products[] = $row;
        }

        return $products;
    }

    // Lấy sản phẩm bán chạy
    public function getBestSeller(){

        $sql = "SELECT * FROM products
                ORDER BY soluongban DESC
                LIMIT 4";

        $result = mysqli_query($this->conn, $sql);

        $products = [];

        while($row = mysqli_fetch_assoc($result)){
            $products[] = $row;
        }

        return $products;
    }

    public function getProductByLoai($loai){
    $query = "SELECT * FROM products WHERE loaisanpham = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("s",$loai);
    $stmt->execute();
    return $stmt->get_result();
}
   public function getProductById($id){

    $sql = "SELECT * FROM products WHERE masanpham = $id";

    $result = mysqli_query($this->conn,$sql);

    return mysqli_fetch_assoc($result);
}

}