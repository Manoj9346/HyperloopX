<?php
// Prevent direct access to this logic file for security
if (!isset($conn)) { include("../config/db.php"); }

date_default_timezone_set('Asia/Kolkata'); 
$now = new DateTime();

// Fetch Confirmed Bookings
$query = "SELECT b.id, b.user_id, b.pnr_number, b.travel_date, s.departure_time 
          FROM bookings b 
          JOIN schedules s ON b.schedule_id = s.id 
          WHERE b.status = 'Confirmed'";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    $departureStr = $row['travel_date'] . ' ' . $row['departure_time'];
    $departureTime = new DateTime($departureStr);
    
    // Calculate difference in minutes
    $diff = $departureTime->getTimestamp() - $now->getTimestamp();
    $minutesLeft = round($diff / 60);

    // Thresholds: 12h (720m), 3h (180m), 30m
    $checkpoints = [
        ['time' => 720, 'label' => '12 Hours', 'slug' => '12H'],
        ['time' => 180, 'label' => '3 Hours', 'slug' => '3H'],
        ['time' => 30,  'label' => '30 Minutes', 'slug' => '30M']
    ];

    foreach ($checkpoints as $cp) {
        // Trigger if within the specific time window (within 15 mins of the target)
        if ($minutesLeft <= $cp['time'] && $minutesLeft > ($cp['time'] - 15)) {
            $pnr = $row['pnr_number'];
            $title = "Expedited Transit: " . $cp['label'] . " Remaining";
            $message = "Attention: PNR $pnr is scheduled for departure in approximately " . $cp['label'] . ". Please ensure biometric sync is complete.";
            
            // Check if THIS specific checkpoint notification already exists to avoid duplicates
            $check = $conn->prepare("SELECT id FROM notifications WHERE user_id = ? AND title = ?");
            $check->bind_param("is", $row['user_id'], $title);
            $check->execute();
            
            if ($check->get_result()->num_rows == 0) {
                $ins = $conn->prepare("INSERT INTO notifications (user_id, title, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
                $ins->bind_param("iss", $row['user_id'], $title, $message);
                $ins->execute();
            }
        }
    }
}