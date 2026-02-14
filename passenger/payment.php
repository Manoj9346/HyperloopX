<?php
// 1. LOGIC FIRST: Must be before any include or HTML
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

// Handle Payment Submission
if (isset($_POST['pay'])) {
    // We update the status to 'Confirmed' so the ticket becomes accessible
    $stmt = $conn->prepare("UPDATE bookings SET status='Confirmed' WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $stmt->close();
        // Redirect to ticket.php now that it is Confirmed
        header("Location: ticket.php?booking_id=$booking_id");
        exit();
    }
}

// Fetch Booking Details - Including travel_date and pnr_number
$stmt = $conn->prepare("
    SELECT b.id, b.passenger_name, b.fare, b.status, b.travel_date, b.pnr_number,
           r.source, r.destination, p.pod_name,
           s.departure_time
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    WHERE b.id=? AND b.user_id=?
");
$stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) {
    include("../includes/passenger_header.php");
    echo "<div style='min-height:80vh; display:flex; align-items:center; justify-content:center; background:#060a16; color:white; font-family:Sora;'>
            <div style='text-align:center;'>
                <h1 style='color:#f97316;'>⚠️ ACCESS DENIED</h1>
                <p>Invalid Manifest ID or Unauthorized Access.</p>
                <a href='search.php' style='color:white; text-decoration:underline;'>Return to Terminal</a>
            </div>
          </div>";
    include("../includes/footer.php");
    exit();
}

include("../includes/passenger_header.php");
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
}

body { 
    background: var(--bg-deep) !important; 
    color: #f8fafc; 
    font-family: 'Manrope', sans-serif; 
}

.ppay-page {
    max-width: 550px;
    margin: 60px auto;
    padding: 0 20px;
}

.ppay-box {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 40px;
    border-radius: 40px;
    backdrop-filter: blur(25px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    text-align: center;
}

.ppay-summary {
    background: rgba(0,0,0,0.3);
    padding: 25px;
    border-radius: 25px;
    margin: 30px 0;
    border: 1px solid var(--glass-border);
    text-align: left;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.summary-item:last-child { border: none; }

.summary-item label {
    font-size: 10px;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 1px;
}

.summary-item span {
    font-weight: 600;
    font-size: 14px;
    color: #f1f5f9;
}

.total-section {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 2px dashed rgba(249, 115, 22, 0.3);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.total-amount { font-family: 'Sora'; font-size: 28px; font-weight: 800; color: var(--accent); }

.ppay-btn {
    width: 100%;
    padding: 20px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 18px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    box-shadow: 0 10px 25px var(--accent-glow);
    transition: 0.3s;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

.ppay-btn:hover {
    transform: translateY(-3px);
    filter: brightness(1.1);
}

.pnr-display {
    display: inline-block;
    background: rgba(249, 115, 22, 0.1);
    color: var(--accent);
    padding: 4px 12px;
    border-radius: 8px;
    font-family: monospace;
    font-weight: bold;
}

/* Added Security Animation */
.shield-icon {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>

<div class="ppay-page">
    <div class="ppay-box">
        <div class="shield-icon" style="font-size: 40px; margin-bottom: 20px;">🛡️</div>
        <h2 style="font-family:'Sora'">Payment Portal</h2>
        <p style="color:#94a3b8; font-size:12px; letter-spacing:1px;">REFERENCE: <span class="pnr-display"><?= $booking['pnr_number'] ?></span></p>

        <div class="ppay-summary">
            <div class="summary-item">
                <label>Passenger</label>
                <span><?= htmlspecialchars($booking['passenger_name']) ?></span>
            </div>
            <div class="summary-item">
                <label>Date of Travel</label>
                <span style="color:var(--accent)"><?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
            </div>
            <div class="summary-item">
                <label>Route</label>
                <span><?= htmlspecialchars($booking['source']) ?> ➔ <?= htmlspecialchars($booking['destination']) ?></span>
            </div>
            <div class="summary-item">
                <label>Departure Time</label>
                <span><?= date('h:i A', strtotime($booking['departure_time'])) ?></span>
            </div>
            
            <div class="total-section">
                <span style="font-weight:800">TOTAL</span>
                <span class="total-amount">₹<?= number_format($booking['fare'], 0) ?></span>
            </div>
        </div>

        <form method="POST">
            <button type="submit" name="pay" class="ppay-btn">
                Authorize Payment <span>➔</span>
            </button>
        </form>

        <a href="search.php" style="display:block; margin-top:25px; color:#64748b; text-decoration:none; font-size:11px; text-transform:uppercase; font-weight:700;">Cancel Transaction</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>