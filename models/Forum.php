<?php

class Forum {

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // Lấy tất cả bài viết forum
    public function getAll(){

        $sql = "SELECT 
                    forum_posts.*, 
                    users.fullname, 
                    users.email
                FROM forum_posts
                JOIN users 
                ON forum_posts.user_id = users.id
                ORDER BY forum_posts.id DESC";

        $result = $this->conn->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id){

    $sql = "SELECT 
                forum_posts.*, 
                users.fullname,
                users.email
            FROM forum_posts
            JOIN users 
            ON forum_posts.user_id = users.id
            WHERE forum_posts.id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("i",$id);

    $stmt->execute();

    $result = $stmt->get_result();

    return $result->fetch_assoc();
}

    // Tạo bài viết
    public function createPost($title,$content,$image,$user_id){

        $sql = "INSERT INTO forum_posts(title,content,image,user_id)
                VALUES(?,?,?,?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssi",$title,$content,$image,$user_id);

        $stmt->execute();
    }

}