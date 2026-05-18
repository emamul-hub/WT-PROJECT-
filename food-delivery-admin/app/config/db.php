<?php

if (!class_exists('Database')) {

    class Database {

        public function connect() {

            $host = "localhost";
            $user = "root";
            $pass = "";
            $db   = "food_delivery";
            $port = 3306;

            $conn = new mysqli($host, $user, $pass, $db, $port);

            if ($conn->connect_error) {
                die("Database Connection Failed: " . $conn->connect_error);
            }

            return $conn;
        }
    }
}