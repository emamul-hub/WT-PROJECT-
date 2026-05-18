<?php

require_once "../app/config/db.php";

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$order_id = $_POST['order_id'] ?? null;
$status = $_POST['status'] ?? null;

if(!$order_id || !$status){
    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);
    exit;
}

$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $order_id);

if($stmt->execute()){
    echo json_encode([
        "success" => true,
        "message" => "Order updated"
    ]);
}else{
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
