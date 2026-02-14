<?php
include("../includes/auth_check.php");
include("../config/db.php");

// 1. Check if we actually received POST data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // DEBUG: Uncomment the next two lines if it still fails to see what PHP is receiving
    // var_dump($_POST); 
    // die();

    $user_id = (int)$_SESSION['user_id'];
    
    // 2. Capture and clean the message
    if (isset($_POST['message']) && !empty(trim($_POST['message']))) {
        $message = $conn->real_escape_string($_POST['message']);

        // 3. Attempt Insertion
        $sql = "INSERT INTO support_tickets (user_id, message, status) VALUES ('$user_id', '$message', 'Open')";
        
        if ($conn->query($sql)) {
            // Success - Redirect to support.php with success flag
            header("Location: support.php?status=sent");
            exit();
        } else {
            // DATABASE ERROR: This will stop the redirect and show the error
            die("Database Query Failed: " . $conn->error . " | SQL: " . $sql);
        }
    } else {
        // MESSAGE WAS EMPTY: Redirect to support.php with empty flag
        header("Location: support.php?status=empty");
        exit();
    }
} else {
    // NOT A POST REQUEST: Redirect to support.php
    header("Location: support.php");
    exit();
}
?>