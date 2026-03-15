<?php

class Post {

    private $conn;
    private $table = "posts";

    public function __construct($db){
        $this->conn = $db;
    }

    public function getAll(){

        $sql = "SELECT * FROM posts ORDER BY id DESC";

        $result = $this->conn->query($sql);

        $posts = [];

        while($row = $result->fetch_assoc()){
            $posts[] = $row;
        }

        return $posts;
    }

    public function getById($id){

        $sql = "SELECT * FROM posts WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

}