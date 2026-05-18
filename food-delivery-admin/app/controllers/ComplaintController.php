<?php
require_once __DIR__ . '/../config/db.php';

class ComplaintController
{
    public function index()
    {
        $db = new Database();
        $conn = $db->connect();

        $result = $conn->query("
            SELECT c.id, c.subject, c.description, c.status, c.created_at,
                   u.name AS submitter
            FROM complaints c
            JOIN users u ON c.submitter_id = u.id
            ORDER BY c.created_at DESC
        ");

        $complaints = [];

        while($row = $result->fetch_assoc()){
            $complaints[] = $row;
        }

        $title = "Complaints";

        $viewPath = __DIR__ . '/../views/complaints/index.php';

        require_once __DIR__ . '/../views/layouts/admin.php';
    }
}