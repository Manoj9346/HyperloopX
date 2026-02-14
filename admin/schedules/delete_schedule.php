<?php
include("../../includes/admin_check.php");
include("../../config/db.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id > 0){
    $stmt = $conn->prepare("DELETE FROM schedules WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: view_schedule.php");
exit();
