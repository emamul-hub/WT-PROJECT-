<?php

require_once __DIR__ . '/../app/config/db.php';

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION['admin_id'])) {

    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);

    exit;
}

$db = new Database();
$conn = $db->connect();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if($action == "approve"){

    $stmt = $conn->prepare("
        UPDATE delivery_agents
        SET is_approved = 1
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Agent Approved"
    ]);
}

elseif($action == "reject"){

    $stmt = $conn->prepare("
        DELETE FROM delivery_agents
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo json_encode([
        "status" => "success",
        "message" => "Agent Rejected"
    ]);
}