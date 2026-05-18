<?php

require_once '../app/config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);
    exit;
}

$id = $_POST['id'] ?? 0;

$db = new Database();
$conn = $db->connect();

$query = "
    UPDATE delivery_agents
    SET is_approved = 1
    WHERE id = ?
";

$stmt = $conn->prepare($query);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Agent approved successfully"
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Approval failed"
    ]);
}