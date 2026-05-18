<?php

class Database {

    private $conn;

    public function __construct() {

        $this->conn = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME,
            DB_PORT
        );

        if ($this->conn->connect_error) {
            die("Database Connection Failed");
        }
    }

    public function connect() {
        return $this->conn;
    }
}