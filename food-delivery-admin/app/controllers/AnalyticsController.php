<?php
class AnalyticsController
{
    public function index()
    {

        $db = new Database();
        $conn = $db->connect();


        $title = "Analytics";

        $viewPath = __DIR__ . '/../views/analytics/index.php';

        require_once __DIR__ . '/../views/layouts/admin.php';
    }
}