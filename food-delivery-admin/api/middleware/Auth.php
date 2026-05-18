<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin()
{
    if (!isset($_SESSION['admin_id'])) {
        header("Location: http://localhost/food-delivery-admin/auth/login");
        exit;
    }
}