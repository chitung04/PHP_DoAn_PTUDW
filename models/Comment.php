<?php

class Comment {

    private $conn;

    public function __construct($db){
        $this->conn = $db;
    }

    // ================= ADD COMMENT =================
    public function create($post_id,$comment,$user_id){

        $sql = "INSERT INTO comments(post_id,comment,user_id)
                VALUES(?,?,?)";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt){
            die("SQL ERROR: ".$this->conn->error);
        }

        $stmt->bind_param("isi",$post_id,$comment,$user_id);

        return $stmt->execute();
    }

    // ================= GET COMMENT BY POST =================
    public function getByPost($post_id){

        $sql = "SELECT comments.*, users.fullname
                FROM comments
                JOIN users ON comments.user_id = users.id
                WHERE comments.post_id = ?
                ORDER BY comments.id DESC";

        $stmt = $this->conn->prepare($sql);

        if(!$stmt){
            die("SQL ERROR: ".$this->conn->error);
        }

        $stmt->bind_param("i",$post_id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_all(MYSQLI_ASSOC);
    }

}