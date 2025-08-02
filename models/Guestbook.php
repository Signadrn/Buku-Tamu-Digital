<?php
require_once 'AbstractModel.php';

class Guestbook extends AbstractModel {
    private $table_name = "guestbook";

    public function insert($name, $email, $message) {
        $query = "INSERT INTO $this->table_name (name, email, message) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$name, $email, $message]);
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM $this->table_name ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table_name WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $email, $message) {
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET name=?, email=?, message=? WHERE id=?");
        return $stmt->execute([$name, $email, $message, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table_name WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
