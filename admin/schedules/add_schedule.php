<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$message = "";

// Fetch Routes
$routes = $conn->query("SELECT * FROM routes");

// Fetch Available Pods
$pods = $conn->query("SELECT * FROM pods WHERE status='Available'");

if (isset($_POST['add_schedule'])) {
    $route_id  = intval($_POST['route_id']);
    $pod_id    = intval($_POST['pod_id']);
    $departure = $_POST['departure'];
    $arrival   = $_POST['arrival'];
    $fare      = floatval($_POST['fare']);

    $stmt = $conn->prepare("
        INSERT INTO schedules (route_id, pod_id, departure_time, arrival_time, fare)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iissd", $route_id, $pod_id, $departure, $arrival, $fare);
    $stmt->execute();
    $stmt->close();

    header("Location: view_schedule.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Schedule | Admin</title>

    <style>
    /* ===== ADMIN ADD SCHEDULE PAGE ===== */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #eef2f5;
    }

    .adm-page {
        min-height: 100vh;
        padding: 40px 15px;
    }

    .adm-box {
        max-width: 520px;
        margin: auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 6px 22px rgba(0,0,0,0.15);
    }

    .adm-box h2 {
        text-align: center;
        color: #0b3c5d;
        margin-bottom: 25px;
    }

    .adm-form label {
        display: block;
        margin-top: 14px;
        font-weight: bold;
        color: #333;
    }

    .adm-form select,
    .adm-form input {
        width: 100%;
        padding: 11px;
        margin-top: 6px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .adm-form input:focus,
    .adm-form select:focus {
        outline: none;
        border-color: #0b3c5d;
    }

    .adm-btn {
        width: 100%;
        padding: 12px;
        margin-top: 22px;
        background: #0b3c5d;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        font-size: 15px;
    }

    .adm-btn:hover {
        background: #09507a;
    }

    .adm-back {
        display: block;
        margin-top: 18px;
        text-align: center;
        text-decoration: none;
        color: #0b3c5d;
        font-weight: bold;
    }

    .adm-back:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>

<div class="adm-page">
    <div class="adm-box">

        <h2>Add Hyperloop Schedule</h2>

        <form method="POST" class="adm-form">

            <label>Route</label>
            <select name="route_id" required>
                <option value="">-- Select Route --</option>
                <?php while($row = $routes->fetch_assoc()){ ?>
                    <option value="<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['source']) ?> → <?= htmlspecialchars($row['destination']) ?>
                    </option>
                <?php } ?>
            </select>

            <label>Pod</label>
            <select name="pod_id" required>
                <option value="">-- Select Pod --</option>
                <?php while($row = $pods->fetch_assoc()){ ?>
                    <option value="<?= $row['id'] ?>">
                        <?= htmlspecialchars($row['pod_name']) ?> (Capacity: <?= htmlspecialchars($row['capacity']) ?>)
                    </option>
                <?php } ?>
            </select>

            <label>Departure Time</label>
            <input type="datetime-local" name="departure" required>

            <label>Arrival Time</label>
            <input type="datetime-local" name="arrival" required>

            <label>Fare</label>
            <input type="number" step="0.01" name="fare" placeholder="Enter fare" required>

            <button type="submit" name="add_schedule" class="adm-btn">
                ➕ Add Schedule
            </button>

        </form>

        <a href="view_schedule.php" class="adm-back">⬅ Back to Schedules</a>

    </div>
</div>

</body>
</html>
