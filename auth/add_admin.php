<?php
include("../config/db.php");

$name = "HyperloopX Admin";
$email = "admin@hyperloopx.com";
$password = "Admin@123";
$role = "admin";

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password, role, created_at)
     VALUES (?, ?, ?, ?, NOW())"
);
$stmt->bind_param("ssss", $name, $email, $hash, $role);
$stmt->execute();

echo "Admin created successfully";
