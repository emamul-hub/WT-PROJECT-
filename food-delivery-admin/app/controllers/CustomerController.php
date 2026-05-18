<?php
require_once __DIR__ . '/../config/db.php';

class CustomerController
{
    public function index()
    {
        $db = new Database();
        $conn = $db->connect();

        $result = $conn->query("
            SELECT id, name, email, phone, is_active, created_at
            FROM users
            WHERE role = 'customer'
        ");

        $customers = [];

        while($row = $result->fetch_assoc()){
            $customers[] = $row;
        }

        $title = "Customers";

        $viewPath = __DIR__ . '/../views/customers/index.php';

        require_once __DIR__ . '/../views/layouts/admin.php';
    }
}