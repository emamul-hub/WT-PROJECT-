<?php

require_once "../app/config/db.php";

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

// Total users
$users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// Total restaurants
$restaurants = $conn->query("SELECT COUNT(*) as total FROM restaurants")->fetch_assoc()['total'];

// Pending agents
$agents = $conn->query("SELECT COUNT(*) as total FROM delivery_agents WHERE is_approved = 0")->fetch_assoc()['total'];

// Total orders
$orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

// Total revenue
$revenue = $conn->query("SELECT IFNULL(SUM(total_amount),0) as total FROM orders WHERE status='delivered'")
            ->fetch_assoc()['total'];

echo json_encode([
    "success" => true,
    "users" => $users,
    "restaurants" => $restaurants,
    "agents" => $agents,
    "orders" => $orders,
    "revenue" => $revenue
]);