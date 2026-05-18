<?php
error_reporting(0);
header("Content-Type: application/json");

require_once __DIR__ . "/../app/config/db.php";

//header("Content-Type: application/json");

$db = new Database();
$conn = $db->connect();

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if(!$id){
    echo json_encode([
        "status" => "error",
        "message" => "Invalid ID"
    ]);
    exit;
}

if($action == "approve"){

    $query = "UPDATE restaurants SET is_approved = 1 WHERE id = $id";

    if($conn->query($query)){
        echo json_encode([
            "status" => "success",
            "message" => "Restaurant Approved"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Approve Failed"
        ]);
    }
}

elseif($action == "reject"){

    $query = "DELETE FROM restaurants WHERE id = $id";

    if($conn->query($query)){
        echo json_encode([
            "status" => "success",
            "message" => "Restaurant Rejected"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Reject Failed"
        ]);
    }
}

else{
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Action"
    ]);
}