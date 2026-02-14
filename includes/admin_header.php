<?php
// includes/admin_header.php
include(__DIR__ . "/admin_check.php");
?>

<style>
.admin-navbar {
    background: #0b3c5d;
    padding: 14px 20px;
    display: flex;
    gap: 18px;
    align-items: center;
    font-family: Arial, sans-serif;
}

.admin-navbar a {
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
    padding: 6px 10px;
    border-radius: 4px;
}

.admin-navbar a:hover {
    background: #09507a;
}

.admin-navbar .right {
    margin-left: auto;
}
</style>

<div class="admin-navbar">

    <a href="dashboard.php">HyperloopX</a>

    <a href="pods/view_pods.php">Pods</a>

    <a href="routes/view_routes.php">Routes</a>

    <a href="schedules/view_schedule.php">Schedules</a>

    <a href="view_bookings.php">Bookings</a>

    <a href="../auth/logout.php" class="right">Logout</a>

</div>
