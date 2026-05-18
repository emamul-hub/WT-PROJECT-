<?php

require_once '../app/config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success"=>false,"message"=>"Invalid request"]);
    exit;
}

$id = $_POST['id'] ?? 0;

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("DELETE FROM delivery_agents WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Agent rejected successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Reject failed"
    ]);
}