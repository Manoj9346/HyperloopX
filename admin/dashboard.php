<?php
include("../includes/admin_check.php");
include("../includes/admin_header.php");
?>

<style>
/* ===== ADMIN DASHBOARD ONLY ===== */
.adm-page {
    min-height: 100vh;
    background: #eef2f5;
    padding: 40px 15px;
    font-family: Arial, sans-serif;
}

.adm-wrapper {
    max-width: 1000px;
    margin: auto;
}

.adm-title {
    text-align: center;
    color: #0b3c5d;
    margin-bottom: 35px;
}

.adm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
}

.adm-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 25px 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.adm-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.18);
}

.adm-icon {
    font-size: 40px;
    margin-bottom: 15px;
}

.adm-card h3 {
    color: #0b3c5d;
    margin-bottom: 10px;
}

.adm-card p {
    font-size: 14px;
    color: #555;
    margin-bottom: 18px;
}

.adm-btn {
    display: inline-block;
    padding: 10px 18px;
    background: #0b3c5d;
    color: #fff;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.adm-btn:hover {
    background: #09507a;
}
</style>

<div class="adm-page">
    <div class="adm-wrapper">

        <h2 class="adm-title">Admin Dashboard</h2>

        <div class="adm-grid">

            <div class="adm-card">
                <div class="adm-icon">🛣</div>
                <h3>Manage Routes</h3>
                <p>Add, edit, or delete routes between locations.</p>
                <a href="routes/view_routes.php" class="adm-btn">Go</a>
            </div>

            <div class="adm-card">
                <div class="adm-icon">🚄</div>
                <h3>Manage Pods</h3>
                <p>Create and manage Hyperloop pods.</p>
                <a href="pods/view_pods.php" class="adm-btn">Go</a>
            </div>

            <div class="adm-card">
                <div class="adm-icon">⏰</div>
                <h3>Manage Schedules</h3>
                <p>Assign routes, pods, and fares.</p>
                <a href="schedules/view_schedule.php" class="adm-btn">Go</a>
            </div>

            <div class="adm-card">
                <div class="adm-icon">📄</div>
                <h3>View Bookings</h3>
                <p>Monitor all passenger bookings.</p>
                <a href="view_bookings.php" class="adm-btn">Go</a>
            </div>

        </div>

    </div>
</div>

<?php include("../includes/footer.php"); ?>
