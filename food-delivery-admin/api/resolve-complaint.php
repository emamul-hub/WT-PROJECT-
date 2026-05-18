<?php

require_once "../app/config/db.php";

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$id = $_POST['id'] ?? null;

if(!$id){
    echo json_encode(["success"=>false,"message"=>"Invalid ID"]);
    exit;
}

$stmt = $conn->prepare("UPDATE complaints SET status='resolved' WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    echo json_encode([
        "success" => true,
        "message" => "Complaint resolved"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}