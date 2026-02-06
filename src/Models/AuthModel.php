<?php
class AuthModel {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function checkLogin($username, $password) {
        try {
            $sql = "SELECT id_admin, username, nama_lengkap, role, password 
                    FROM admin WHERE username = :user LIMIT 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':user', $username, PDO::PARAM_STR);
            $stmt->execute();
            
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                if ($password === $admin['password']) {
                    unset($admin['password']);
                    return $admin;
                }
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }
}