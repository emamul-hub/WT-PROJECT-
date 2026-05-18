<?php

require_once __DIR__ . '/../config/db.php';

class OrderController
{
    public function index()
    {
        $db = new Database();
        $conn = $db->connect();

        $query = "
            SELECT o.id, o.total_amount, o.status, o.created_at,
                   u.name AS customer,
                   r.name AS restaurant
            FROM orders o
            JOIN users u ON o.customer_id = u.id
            JOIN restaurants r ON o.restaurant_id = r.id
            ORDER BY o.created_at DESC
        ";

        $result = $conn->query($query);

        $orders = [];

        while($row = $result->fetch_assoc()){
            $orders[] = $row;
        }

        $title = "All Orders";

        $viewPath = __DIR__ . '/../views/orders/index.php';

        require_once __DIR__ . '/../views/layouts/admin.php';
    }
}