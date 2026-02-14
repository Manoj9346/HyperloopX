<?php
include("../includes/auth_check.php");
include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = (int)$_SESSION['user_id'];
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // 1. Update Basic Info
    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$user_id";
    
    if ($conn->query($sql)) {
        // Update Session so the header name changes immediately
        $_SESSION['name'] = $name;

        // 2. Handle Password (Only if user typed something)
        if (!empty(trim($password))) {
            $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password='$hashed_pw' WHERE id=$user_id");
        }

        header("Location: profile.php?status=updated");
        exit();
    } else {
        header("Location: profile.php?status=error");
        exit();
    }
} else {
    header("Location: profile.php");
    exit();
}
?>