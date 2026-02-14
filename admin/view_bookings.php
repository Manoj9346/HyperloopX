<?php
include("../includes/admin_check.php");
include("../config/db.php");

/* Fetch all bookings */
$result = $conn->query("
    SELECT 
        b.id,
        b.passenger_name,
        b.age,
        b.contact,
        b.fare,
        b.status,
        s.departure_time,
        s.arrival_time,
        r.source,
        r.destination,
        p.pod_name,
        u.email
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin | View Bookings</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #eef2f5;
            margin: 0;
        }

        .admin-page {
            padding: 40px 15px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            color: #0b3c5d;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #0b3c5d;
            color: #fff;
        }

        tr:nth-child(even) {
            background: #f5f7f9;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #0b3c5d;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .btn:hover {
            background: #09507a;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

<div class="admin-page">
    <div class="container">

        <h2>All Passenger Bookings</h2>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>User Email</th>
                    <th>Passenger</th>
                    <th>Age</th>
                    <th>Contact</th>
                    <th>Route</th>
                    <th>Pod</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Fare</th>
                    <th>Status</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['passenger_name']) ?></td>
                    <td><?= $row['age'] ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td><?= htmlspecialchars($row['source']) ?> → <?= htmlspecialchars($row['destination']) ?></td>
                    <td><?= htmlspecialchars($row['pod_name']) ?></td>
                    <td><?= $row['departure_time'] ?></td>
                    <td><?= $row['arrival_time'] ?></td>
                    <td>$<?= number_format($row['fare'], 2) ?></td>
                    <td><?= htmlspecialchars($row['status']) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center;">No bookings found.</p>
        <?php endif; ?>

        <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>

    </div>
</div>

</body>
</html>
