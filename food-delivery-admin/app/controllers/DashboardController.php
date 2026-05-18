<?php
require_once __DIR__ . "/../config/db.php";
class DashboardController extends Controller {

    public function index() {

        //session_start();

        if (!isset($_SESSION['admin_id'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }

        $db = new Database();
        $conn = $db->connect();

        // TOTAL USERS
        $users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();

        // TOTAL RESTAURANTS
        $restaurants = $conn->query("SELECT COUNT(*) as total FROM restaurants")->fetch_assoc();

        // PENDING RESTAURANTS
        $pendingRestaurants = $conn->query("SELECT COUNT(*) as total FROM restaurants WHERE is_approved = 0")->fetch_assoc();

        // TOTAL ORDERS
        $orders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc();

        // OPEN COMPLAINTS
        $complaints = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status = 'open'")->fetch_assoc();

        $data = [
            "title" => "Admin Dashboard",
            "total_users" => $users['total'],
            "total_restaurants" => $restaurants['total'],
            "pending_restaurants" => $pendingRestaurants['total'],
            "total_orders" => $orders['total'],
            "open_complaints" => $complaints['total']
        ];

        $this->view("dashboard/index", $data);
    }
}