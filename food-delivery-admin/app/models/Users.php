<?php

class User {

    private $db;

    public function __construct() {

        $database = new Database();

        $this->db = $database->connect();
    }

    public function findByEmail($email) {

        $query = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->db->prepare($query);

        $stmt->bind_param("s", $email);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }
}