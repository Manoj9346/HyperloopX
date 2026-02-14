<?php
// 1. LOGIC FIRST: Essential for redirecting without "Headers already sent" errors.
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

// Get the Schedule ID and the specific Travel Date passed from search.php
$schedule_id = isset($_GET['schedule_id']) ? intval($_GET['schedule_id']) : 0;
$travel_date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : date('Y-m-d');

if (isset($_POST['book'])) {
    $passenger_name = mysqli_real_escape_string($conn, $_POST['passenger_name']);
    $age = intval($_POST['age']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $user_id = $_SESSION['user_id'];
    $fare = $_POST['fare'];

    // Generate a unique PNR (Passenger Name Record) for the ticket
    $pnr = "HX-" . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

    /* CAPACITY CHECK: Ensure the pod isn't overbooked for this specific date */
    $cap_query = $conn->prepare("
        SELECT p.capacity, 
        (SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND travel_date = ?) as booked_count 
        FROM schedules s 
        JOIN pods p ON s.pod_id = p.id 
        WHERE s.id = ?
    ");
    $cap_query->bind_param("isi", $schedule_id, $travel_date, $schedule_id);
    $cap_query->execute();
    $cap_res = $cap_query->get_result()->fetch_assoc();

    if ($cap_res['booked_count'] >= $cap_res['capacity']) {
        echo "<script>alert('Error: This corridor is fully booked for the selected date.'); window.location.href='search.php';</script>";
        exit();
    }

    // INSERT: Including the new travel_date and pnr_number columns
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, schedule_id, travel_date, pnr_number, passenger_name, age, contact, fare, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("iisssisd", $user_id, $schedule_id, $travel_date, $pnr, $passenger_name, $age, $contact, $fare);

    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        $stmt->close();
        header("Location: payment.php?booking_id=$booking_id");
        exit();
    }
}

// 2. FETCH ROUTE DETAILS
$stmt = $conn->prepare("
    SELECT s.fare, r.source, r.destination, p.pod_name, s.departure_time 
    FROM schedules s 
    JOIN routes r ON s.route_id = r.id 
    JOIN pods p ON s.pod_id = p.id 
    WHERE s.id = ?
");
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$sched = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$sched) {
    die("Invalid Protocol ID. Please return to the search terminal.");
}

// 3. START UI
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

.pbook-page {
    max-width: 850px;
    margin: auto;
    padding: 60px 20px;
}

.pbook-glass-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 50px;
    border-radius: 40px;
    backdrop-filter: blur(20px);
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
    position: relative;
    overflow: hidden;
}

/* Futuristic grid background effect */
.pbook-glass-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: linear-gradient(var(--glass-border) 1px, transparent 1px), 
                      linear-gradient(90deg, var(--glass-border) 1px, transparent 1px);
    background-size: 50px 50px;
    opacity: 0.1;
    z-index: -1;
}

.pbook-header { text-align: center; margin-bottom: 40px; }
.pbook-header h2 { font-family: 'Sora'; font-size: 28px; margin: 0; }
.pbook-header p { color: var(--accent); font-weight: 700; letter-spacing: 2px; text-transform: uppercase; font-size: 11px; margin-top: 8px; }

.reservation-details {
    display: flex;
    justify-content: space-between;
    background: rgba(255,255,255,0.02);
    padding: 30px;
    border-radius: 24px;
    margin-bottom: 40px;
    border: 1px solid var(--glass-border);
}

.detail-item span { font-size: 9px; color: #64748b; text-transform: uppercase; display: block; letter-spacing: 1.5px; margin-bottom: 6px; }
.detail-item strong { font-family: 'Sora'; font-size: 18px; color: #fff; }

.pbook-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}

.pbook-group { margin-bottom: 10px; }
.pbook-group label {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    color: #94a3b8;
    margin-bottom: 12px;
    letter-spacing: 1.5px;
    font-weight: 700;
}

.pbook-input {
    width: 100%;
    padding: 16px;
    background: #0f172a !important;
    border: 1px solid var(--glass-border);
    border-radius: 14px;
    color: white;
    font-size: 15px;
    transition: 0.3s;
}

.pbook-input:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 15px var(--accent-glow);
}

.pbook-btn {
    grid-column: 1 / -1;
    padding: 20px;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 16px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    cursor: pointer;
    margin-top: 20px;
    box-shadow: 0 10px 25px var(--accent-glow);
    transition: 0.4s;
}

.pbook-btn:hover {
    transform: translateY(-4px);
    filter: brightness(1.1);
}

@media (max-width: 650px) {
    .pbook-form-grid { grid-template-columns: 1fr; }
    .reservation-details { flex-direction: column; gap: 20px; text-align: center; }
}
</style>

<div class="pbook-page">
    <div class="pbook-glass-card">
        <div class="pbook-header">
            <h2>Passenger Manifest</h2>
            <p>Initiating Digital Reservation Protocol</p>
        </div>

        <div class="reservation-details">
            <div class="detail-item">
                <span>Route</span>
                <strong><?= htmlspecialchars($sched['source']) ?> ⌬ <?= htmlspecialchars($sched['destination']) ?></strong>
            </div>
            <div class="detail-item" style="text-align: center;">
                <span>Travel Date</span>
                <strong><?= date('d M, Y', strtotime($travel_date)) ?></strong>
            </div>
            <div class="detail-item" style="text-align: right;">
                <span>Vessel</span>
                <strong><?= htmlspecialchars($sched['pod_name']) ?></strong>
            </div>
        </div>

        <form method="POST" class="pbook-form-grid">
            <input type="hidden" name="fare" value="<?= $sched['fare'] ?>">
            
            <div class="pbook-group" style="grid-column: 1 / -1;">
                <label>Full Passenger Name</label>
                <input type="text" name="passenger_name" class="pbook-input" placeholder="Name as per Government ID" required>
            </div>

            <div class="pbook-group">
                <label>Age</label>
                <input type="number" name="age" class="pbook-input" placeholder="Years" required min="1" max="110">
            </div>

            <div class="pbook-group">
                <label>Contact Number</label>
                <input type="text" name="contact" class="pbook-input" placeholder="+91 XXXXX XXXXX" required>
            </div>

            <button type="submit" name="book" class="pbook-btn">
                Confirm Reservation & Pay ₹<?= number_format($sched['fare']) ?>
            </button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>