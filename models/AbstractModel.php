<?php
abstract class AbstractModel {
    protected $conn;

    abstract public function getAll();

    public function __construct($db) {
        $this->conn = $db;
    }
}
