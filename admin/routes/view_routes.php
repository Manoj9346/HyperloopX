<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$result = $conn->query("SELECT * FROM routes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Routes | Admin</title>
    <style>
        /* ===== ADMIN VIEW ROUTES ===== */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f5;
        }

        .adm-page {
            min-height: 100vh;
            padding: 40px 15px;
        }

        .adm-container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            color: #0b3c5d;
            margin-bottom: 25px;
        }

        .adm-btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
            margin-bottom: 15px;
            text-align: center;
        }

        .adm-btn-primary {
            background-color: #27ae60;
        }

        .adm-btn-primary:hover {
            background-color: #219150;
        }

        .adm-btn-secondary {
            background-color: #0b3c5d;
        }

        .adm-btn-secondary:hover {
            background-color: #09507a;
        }

        .adm-btn-danger {
            background-color: #e74c3c;
        }

        .adm-btn-danger:hover {
            background-color: #c0392b;
        }

        table.admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        table.admin-table th, table.admin-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        table.admin-table th {
            background-color: #f5f5f5;
            color: #333;
        }

        @media (max-width: 600px) {
            .adm-container {
                padding: 15px;
            }

            table.admin-table th, table.admin-table td {
                padding: 8px;
                font-size: 13px;
            }

            .adm-btn {
                padding: 8px 12px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
<div class="adm-page">
    <div class="adm-container">
        <h2>Hyperloop Routes</h2>

        <a href="add_route.php" class="adm-btn adm-btn-primary">➕ Add New Route</a>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Source</th>
                <th>Destination</th>
                <th>Distance (km)</th>
                <th>Duration (min)</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['source']) ?></td>
                <td><?= htmlspecialchars($row['destination']) ?></td>
                <td><?= htmlspecialchars($row['distance']) ?></td>
                <td><?= htmlspecialchars($row['duration']) ?></td>
                <td>
                    <a href="delete_route.php?id=<?= $row['id'] ?>" 
                       class="adm-btn adm-btn-danger" 
                       onclick="return confirm('Delete this route?')">❌ Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <a href="../dashboard.php" class="adm-btn adm-btn-secondary">⬅ Admin Dashboard</a>
    </div>
</div>
</body>
</html>
