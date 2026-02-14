<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$result = $conn->query("
    SELECT s.id, r.source, r.destination, p.pod_name,
           s.departure_time, s.arrival_time, s.fare
    FROM schedules s
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Schedules | Admin</title>

    <style>
    /* ===== ADMIN SCHEDULE LIST ===== */
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #eef2f5;
    }

    .adm-page {
        min-height: 100vh;
        padding: 35px 15px;
    }

    .adm-box {
        max-width: 1000px;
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

    .adm-top-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .adm-btn {
        padding: 10px 16px;
        border-radius: 6px;
        font-weight: bold;
        text-decoration: none;
        color: #fff;
        display: inline-block;
        font-size: 14px;
    }

    .adm-btn-add {
        background: #27ae60;
    }

    .adm-btn-add:hover {
        background: #219150;
    }

    .adm-btn-back {
        background: #0b3c5d;
    }

    .adm-btn-back:hover {
        background: #09507a;
    }

    .adm-btn-delete {
        background: #e74c3c;
        padding: 8px 12px;
        border-radius: 5px;
        font-size: 13px;
    }

    .adm-btn-delete:hover {
        background: #c0392b;
    }

    .adm-table-wrap {
        overflow-x: auto;
    }

    table.adm-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-size: 14px;
    }

    .adm-table th,
    .adm-table td {
        padding: 12px 10px;
        border-bottom: 1px solid #ddd;
        text-align: center;
        white-space: nowrap;
    }

    .adm-table th {
        background: #0b3c5d;
        color: #fff;
    }

    .adm-table tr:hover {
        background: #f5f9fc;
    }

    @media (max-width: 700px) {
        .adm-table th,
        .adm-table td {
            font-size: 13px;
            padding: 10px;
        }
    }
    </style>
</head>

<body>

<div class="adm-page">
    <div class="adm-box">

        <h2>Hyperloop Schedules</h2>

        <div class="adm-top-actions">
            <a href="add_schedule.php" class="adm-btn adm-btn-add">➕ Add Schedule</a>
            <a href="../dashboard.php" class="adm-btn adm-btn-back">⬅ Admin Dashboard</a>
        </div>

        <div class="adm-table-wrap">
            <table class="adm-table">
                <tr>
                    <th>ID</th>
                    <th>Route</th>
                    <th>Pod</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Fare ($)</th>
                    <th>Action</th>
                </tr>

                <?php while($row = $result->fetch_assoc()){ ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['source']) ?> → <?= htmlspecialchars($row['destination']) ?></td>
                    <td><?= htmlspecialchars($row['pod_name']) ?></td>
                    <td><?= htmlspecialchars($row['departure_time']) ?></td>
                    <td><?= htmlspecialchars($row['arrival_time']) ?></td>
                    <td><?= htmlspecialchars(number_format($row['fare'], 2)) ?></td>
                    <td>
                        <a href="delete_schedule.php?id=<?= $row['id'] ?>"
                           class="adm-btn-delete"
                           onclick="return confirm('Delete this schedule?')">
                           ❌ Delete
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>
</div>

</body>
</html>
