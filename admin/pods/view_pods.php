<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$result = $conn->query("SELECT * FROM pods");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hyperloop Pods | Admin</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2f5;
        }

        .adm-page {
            padding: 40px 15px;
            min-height: 100vh;
        }

        .adm-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 25px 20px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            color: #0b3c5d;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            text-align: center;
            padding: 10px 15px;
            margin-bottom: 10px;
            font-weight: bold;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #27ae60;
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #219150;
        }

        .btn-secondary {
            background-color: #0b3c5d;
            color: #fff;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #09507a;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: #fff;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        table.admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table.admin-table th,
        table.admin-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        table.admin-table th {
            background-color: #f5f5f5;
            color: #333;
        }

        @media (max-width: 600px) {
            .adm-container {
                padding: 15px;
            }

            table.admin-table th,
            table.admin-table td {
                font-size: 14px;
                padding: 8px;
            }

            .btn {
                padding: 8px 10px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
<div class="adm-page">
    <div class="adm-container">
        <h2>Hyperloop Pods</h2>

        <a href="add_pod.php" class="btn btn-primary">➕ Add New Pod</a>
        <br><br>

        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Pod Name</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['pod_name']) ?></td>
                <td><?= htmlspecialchars($row['capacity']) ?></td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td>
                    <a href="delete_pod.php?id=<?= $row['id'] ?>" 
                       class="btn btn-danger" onclick="return confirm('Delete this pod?')">❌ Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="../dashboard.php" class="btn btn-secondary">⬅ Admin Dashboard</a>
    </div>
</div>
</body>
</html>
