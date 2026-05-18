<!DOCTYPE html>

<html>

<head>
    

    <title><?= $title ?? 'Admin Panel' ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>public/assets/css/style.css">

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            Food Admin
        </div>

        <nav>

    <a href="<?= BASE_URL ?>dashboard">
        Dashboard
    </a>

    <a href="<?= BASE_URL ?>restaurant/pending">
        Restaurants
    </a>

    <a href="<?= BASE_URL ?>agent/pending">
        Delivery Agents
    </a>

    <a href="<?= BASE_URL ?>customer/index">Customers</a>
    <a href="<?= BASE_URL ?>order/index">Orders</a>
    <a href="<?= BASE_URL ?>complaint/index">Complaints</a>

    <a href="<?= BASE_URL ?>analytics">
        Analytics
    </a>

    <a href="<?= BASE_URL ?>auth/logout">
        Logout
    </a>

</nav>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOPBAR -->

        <div class="topbar">

            <div>
                Welcome,
               <?= isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'LOG IN FIRST' ?>
            </div>

            <div>
                Platform Admin
            </div>

        </div>

        <!-- PAGE CONTENT -->

        <div class="page-content">

            <?php require_once $viewPath; ?>

        </div>

    </main>

</div>

<script src="<?= BASE_URL ?>public/assets/js/app.js"></script></body>
</html>