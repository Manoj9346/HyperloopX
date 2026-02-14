<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$user_id = (int)$_SESSION['user_id'];
$booking_id = (int)($_GET['booking_id'] ?? 0);

/**
 * FETCH DATA: 
 * Using Joins to ensure pod_name, source, and destination are all available.
 */
$query = $conn->prepare("
    SELECT b.*, r.source, r.destination, s.departure_time, s.arrival_time, p.pod_name 
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    WHERE b.id = ? AND b.user_id = ?
");
$query->bind_param("ii", $booking_id, $user_id);
$query->execute();
$booking = $query->get_result()->fetch_assoc();

if (!$booking) {
    echo "<div style='padding:100px; text-align:center; background:#060a16; color:#fff; height:100vh;'>
            <h1 style='color:#f97316;'>📡 DATA DESYNC</h1>
            <p>Manifest not found or unauthorized access.</p>
            <a href='dashboard.php' style='color:#f97316;'>Return to Terminal</a>
          </div>";
    exit;
}
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
    --text-dim: #94a3b8;
}

body { background: var(--bg-deep); color: #fff; font-family: 'Manrope', sans-serif; }

.ticket-container {
    max-width: 800px;
    margin: 60px auto;
    padding: 20px;
}

.ticket-card {
    background: linear-gradient(145deg, #0f172a, #060a16);
    border: 1px solid var(--glass-border);
    border-radius: 40px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
}

.ticket-header {
    background: var(--accent);
    padding: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #000;
}

.ticket-header h2 { margin: 0; font-family: 'Sora'; font-weight: 800; }
.pnr-badge { font-family: monospace; font-size: 18px; font-weight: 900; border: 2px solid #000; padding: 4px 10px; border-radius: 8px; }

.ticket-body { padding: 40px; }

.route-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    text-align: center;
}

.city h3 { font-size: 32px; margin: 0; font-family: 'Sora'; }
.city p { color: var(--text-dim); margin: 5px 0 0; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; }

.plane-icon { color: var(--accent); font-size: 24px; position: relative; flex-grow: 1; }
.plane-icon::before, .plane-icon::after {
    content: ''; position: absolute; top: 50%; width: 30%; height: 1px; background: var(--glass-border);
}
.plane-icon::before { left: 15%; }
.plane-icon::after { right: 15%; }

.info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    border-top: 1px solid var(--glass-border);
    padding-top: 30px;
}

.info-item label { display: block; color: #64748b; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px; }
.info-item span { font-size: 15px; font-weight: 700; color: #f8fafc; }

.ticket-footer {
    background: rgba(255,255,255,0.02);
    padding: 30px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px dashed var(--glass-border);
}

.btn-print {
    background: transparent;
    border: 1px solid var(--accent);
    color: var(--accent);
    padding: 12px 25px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 800;
    transition: 0.3s;
    text-transform: uppercase;
    font-size: 11px;
}

.btn-print:hover { background: var(--accent); color: #000; }

@media print {
    .btn-print, .passenger-header, footer, .back-link { display: none !important; }
    body { background: white; }
    .ticket-card { box-shadow: none; border: 1px solid #000; color: black !important; }
}
</style>

<div class="ticket-container">
    <div class="ticket-card">
        <div class="ticket-header">
            <div>
                <p style="margin:0; font-size:10px; font-weight:800; text-transform:uppercase; letter-spacing:1px;">Official Manifest</p>
                <h2>HyperloopX</h2>
            </div>
            <div class="pnr-badge"><?= $booking['pnr_number'] ?></div>
        </div>

        <div class="ticket-body">
            <div class="route-info">
                <div class="city">
                    <h3><?= strtoupper(substr($booking['source'], 0, 3)) ?></h3>
                    <p><?= htmlspecialchars($booking['source']) ?></p>
                </div>
                
                <div class="plane-icon">⌬</div>

                <div class="city">
                    <h3><?= strtoupper(substr($booking['destination'], 0, 3)) ?></h3>
                    <p><?= htmlspecialchars($booking['destination']) ?></p>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Passenger</label>
                    <span><?= htmlspecialchars($booking['passenger_name']) ?></span>
                </div>
                <div class="info-item">
                    <label>Date</label>
                    <span><?= date('d M, Y', strtotime($booking['travel_date'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Departure</label>
                    <span><?= date('h:i A', strtotime($booking['departure_time'])) ?></span>
                </div>
                <div class="info-item">
                    <label>Pod Transit</label>
                    <span><?= htmlspecialchars($booking['pod_name']) ?></span>
                </div>
                <div class="info-item">
                    <label>Seat Class</label>
                    <span><?= htmlspecialchars($booking['seat_class'] ?? 'Standard') ?></span>
                </div>
                <div class="info-item">
                    <label>Status</label>
                    <span style="color:#4ade80;">CONFIRMED</span>
                </div>
            </div>
        </div>

        <div class="ticket-footer">
            <div style="font-size: 10px; color: #64748b; line-height: 1.5;">
                SECURE ACCESS KEY: <?= strtoupper(md5($booking['pnr_number'])) ?><br>
                Valid for single entry at Gate <?= rand(1, 12) ?>.
            </div>
            <button class="btn-print" onclick="window.print()">Download Manifest</button>
        </div>
    </div>
    
    <div class="back-link" style="text-align:center; margin-top:30px;">
        <a href="dashboard.php" style="color:var(--text-dim); text-decoration:none; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px;">← Back to Command Center</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>