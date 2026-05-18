<?php
require_once __DIR__ . '/../config/db.php';

class AgentController
{
    private $conn;

    public function __construct()
    {
       // session_start();

        $db = new Database();
        $this->conn = $db->connect();

        if (!isset($_SESSION['admin_id'])) {
            header("Location: " . BASE_URL . "auth/login");
            exit;
        }
    }

    public function pending()
    {
        $query = "
            SELECT 
                delivery_agents.id,
                users.name,
                users.phone,
                delivery_agents.vehicle_type,
                delivery_agents.total_earnings
            FROM delivery_agents
            JOIN users 
            ON delivery_agents.user_id = users.id
            WHERE delivery_agents.is_approved = 0
        ";

        $result = $this->conn->query($query);

        $agents = [];

        while($row = $result->fetch_assoc()){
            $agents[] = $row;
        }

        $title = "Pending Delivery Agents";
        $viewPath = __DIR__ . '/../views/agents/pending.php';

        require_once __DIR__ . '/../views/layouts/admin.php';
    }
}