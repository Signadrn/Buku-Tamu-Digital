<?php
require_once 'BaseModel.php';

class Admin extends BaseModel {
    private $table = "admins";

    public function login($username, $password) {
        $query = "SELECT * FROM $this->table WHERE username = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return false;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM $this->table ORDER BY username ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
