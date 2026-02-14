<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

if (isset($_POST['add_route'])) {
    $source = trim($_POST['source']);
    $destination = trim($_POST['destination']);
    $distance = floatval($_POST['distance']);
    $duration = intval($_POST['duration']);

    $stmt = $conn->prepare(
        "INSERT INTO routes (source, destination, distance, duration)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssdi", $source, $destination, $distance, $duration);
    $stmt->execute();
    $stmt->close();

    header("Location: view_routes.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Route | Admin</title>

    <style>
    /* ===== ADMIN ADD ROUTE ===== */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #eef2f5;
    }

    .adm-page {
        min-height: 100vh;
        padding: 40px 15px;
    }

    .adm-card {
        max-width: 450px;
        margin: auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 6px 22px rgba(0,0,0,0.15);
    }

    .adm-card h2 {
        text-align: center;
        color: #0b3c5d;
        margin-bottom: 25px;
    }

    .adm-form label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #333;
    }

    .adm-form input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .adm-form input:focus {
        border-color: #0b3c5d;
        outline: none;
    }

    .adm-btn {
        width: 100%;
        padding: 12px;
        font-weight: bold;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 15px;
        color: #fff;
        margin-top: 5px;
    }

    .adm-btn-save {
        background: #27ae60;
    }

    .adm-btn-save:hover {
        background: #219150;
    }

    .adm-back {
        display: block;
        text-align: center;
        margin-top: 15px;
        text-decoration: none;
        font-weight: bold;
        color: #0b3c5d;
    }

    .adm-back:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>

<div class="adm-page">
    <div class="adm-card">

        <h2>Add Hyperloop Route</h2>

        <form method="POST" class="adm-form">
            <label>Source Station</label>
            <input type="text" name="source" required>

            <label>Destination Station</label>
            <input type="text" name="destination" required>

            <label>Distance (km)</label>
            <input type="number" step="0.01" name="distance" required>

            <label>Duration (minutes)</label>
            <input type="number" name="duration" required>

            <button type="submit" name="add_route" class="adm-btn adm-btn-save">
                ➕ Add Route
            </button>
        </form>

        <a href="view_routes.php" class="adm-back">⬅ Back to Routes</a>

    </div>
</div>

</body>
</html>
