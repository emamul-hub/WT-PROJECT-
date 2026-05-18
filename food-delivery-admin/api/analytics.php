<?php

require_once "../app/config/db.php";

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

// Total revenue
$revenue = $conn->query("
    SELECT IFNULL(SUM(total_amount),0) as total 
    FROM orders WHERE status='delivered'
")->fetch_assoc()['total'];

// Orders by status
$pending = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='pending'")->fetch_assoc()['c'];
$delivered = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='delivered'")->fetch_assoc()['c'];
$cancelled = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='cancelled'")->fetch_assoc()['c'];

// Top restaurant
$topRestaurant = $conn->query("
    SELECT r.name, COUNT(o.id) as total_orders
    FROM restaurants r
    JOIN orders o ON r.id = o.restaurant_id
    GROUP BY r.id
    ORDER BY total_orders DESC
    LIMIT 1
")->fetch_assoc();

// Busiest delivery agent
$topAgent = $conn->query("
    SELECT u.name, COUNT(d.id) as deliveries
    FROM delivery_agents da
    JOIN users u ON da.user_id = u.id
    JOIN delivery_assignments d ON da.id = d.agent_id
    GROUP BY da.id
    ORDER BY deliveries DESC
    LIMIT 1
")->fetch_assoc();

echo json_encode([
    "success" => true,
    "revenue" => $revenue,
    "pending" => $pending,
    "delivered" => $delivered,
    "cancelled" => $cancelled,
    "topRestaurant" => $topRestaurant,
    "topAgent" => $topAgent
]);