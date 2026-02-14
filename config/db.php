<?php
$host = "localhost";
$user = "root";        // XAMPP default
$pass = "";            // XAMPP default
$db   = "hyperloopx";  // HyperloopX database
$port = 3307;          // IMPORTANT: same as your working project

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
// else {
//     echo "Database connected successfully";
// }
?>
