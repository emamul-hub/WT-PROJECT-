<?php


require_once __DIR__ . "/../config/db.php";

class RestaurantController extends Controller {

    public function pending() {

        //session_start();

        if (!isset($_SESSION['admin_id'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        $db = new Database();
        $conn = $db->connect();

        $result = $conn->query("SELECT * FROM restaurants WHERE is_approved = 0");

        $restaurants = [];

        while ($row = $result->fetch_assoc()) {
            $restaurants[] = $row;
        }

        $this->view("restaurants/pending", [
            "restaurants" => $restaurants
        ]);
    }
    
}
