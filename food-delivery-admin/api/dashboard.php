<?php

require_once "../app/config/db.php";

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$restaurants = $conn->query("SELECT COUNT(*) as total FROM restaurants")->fetch_assoc()['total'];

$pending = $conn->query("SELECT COUNT(*) as total FROM restaurants WHERE is_approved = 0")->fetch_assoc()['total'];

$orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

$complaints = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status='open'")->fetch_assoc()['total'];

echo json_encode([
    "users" => $users,
    "restaurants" => $restaurants,
    "pending" => $pending,
    "orders" => $orders,
    "complaints" => $complaints
]);