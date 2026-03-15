<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($fullname, $phone, $email, $password, $birthday, $gender, $region) {

        $sql = "INSERT INTO users(fullname, phone, email, password, birthday, gender, region)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssss", 
            $fullname, 
            $phone, 
            $email, 
            $password, 
            $birthday, 
            $gender, 
            $region
        );

        return $stmt->execute();
    }

    public function checkEmail($email) {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
    public function login($email, $password) {
    // Tìm user khớp email và mật khẩu
    $sql = "SELECT * FROM users WHERE email = ? AND password = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    
    $result = $stmt->get_result();
    
    // Nếu có dòng trả về -> đúng tài khoản
    if ($result->num_rows > 0) {
        return $result->fetch_assoc(); // Trả về mảng chứa thông tin user
    }
    return false;
}
}