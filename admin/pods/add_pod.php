<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$message = "";

if (isset($_POST['add_pod'])) {
    $pod_name = trim($_POST['pod_name']);
    $capacity = intval($_POST['capacity']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO pods (pod_name, capacity, status) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $pod_name, $capacity, $status);
    $stmt->execute();
    $stmt->close();

    header("Location: view_pods.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin | Add Pod</title>

    <style>
        /* ===== ADMIN ADD POD PAGE ONLY ===== */
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: #eef2f5;
        }

        .admin-page {
            min-height: 100vh;
            padding: 40px 15px;
        }

        .container {
            background: #ffffff;
            max-width: 420px;
            margin: auto;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        h2 {
            text-align: center;
            color: #0b3c5d;
            margin-bottom: 25px;
        }

        .form-card input,
        .form-card select {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        .form-card input:focus,
        .form-card select:focus {
            outline: none;
            border-color: #0b3c5d;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            background: #0b3c5d;
            color: #fff;
            transition: 0.3s;
        }

        .btn:hover {
            background: #09507a;
        }

        .btn-secondary {
            display: inline-block;
            text-align: center;
            margin-top: 12px;
            padding: 10px;
            background: #6c757d;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            background: #e74c3c;
            color: #fff;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 15px;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="admin-page">
    <div class="container">
        <h2>Add Hyperloop Pod</h2>

        <?php if($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" class="form-card">
            <input type="text" name="pod_name" placeholder="Pod Name" required>
            <input type="number" name="capacity" placeholder="Capacity" required>

            <select name="status" required>
                <option value="">Select Status</option>
                <option value="Available">Available</option>
                <option value="Maintenance">Maintenance</option>
            </select>

            <button type="submit" name="add_pod" class="btn">Add Pod</button>
        </form>

        <a href="view_pods.php" class="btn-secondary">⬅ Back to Pods</a>
    </div>
</div>

</body>
</html>
