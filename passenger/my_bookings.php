<?php
// 1. LOGIC: Handle cancellations before any HTML output
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    if ($cancel_id > 0) {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id=? AND user_id=? AND status != 'Confirmed'");
        $stmt->bind_param("ii", $cancel_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: my_bookings.php");
    exit();
}

// 2. FETCH DATA
$stmt = $conn->prepare("
    SELECT b.id, b.passenger_name, b.age, b.contact, b.fare, b.status,
           s.departure_time, s.arrival_time,
           r.source, r.destination,
           p.pod_name
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN pods p ON s.pod_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$bookings = $stmt->get_result();
$stmt->close();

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

.m-page {
    max-width: 1100px;
    margin: auto;
    padding: 60px 20px;
    animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.m-header {
    text-align: center;
    margin-bottom: 50px;
}

.m-header h2 { font-family: 'Sora'; font-size: 32px; letter-spacing: -1px; }
.m-header p { color: var(--accent); text-transform: uppercase; font-size: 11px; letter-spacing: 2px; font-weight: 800; }

/* Dashboard Grid */
.m-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Booking Card HUD */
.m-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 25px;
    padding: 25px 35px;
    display: grid;
    grid-template-columns: 0.5fr 2fr 1fr 1fr 1fr;
    align-items: center;
    transition: 0.3s;
    backdrop-filter: blur(10px);
}

.m-card:hover {
    border-color: rgba(249, 115, 22, 0.5);
    background: rgba(255, 255, 255, 0.05);
}

.m-id { font-family: 'Sora'; color: #64748b; font-size: 13px; }
.m-route { font-family: 'Sora'; font-weight: 700; font-size: 16px; }
.m-route span { color: var(--accent); margin: 0 10px; }
.m-info { font-size: 13px; color: #94a3b8; }
.m-info strong { display: block; color: #fff; font-size: 14px; margin-top: 4px; }

/* Status Badges */
.m-badge {
    padding: 6px 14px;
    border-radius: 10px;
    font-size: 10px;
    font-weight: 900;
    text-transform: uppercase;
    display: inline-block;
}
.badge-confirmed { background: rgba(39, 174, 96, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
.badge-pending { background: rgba(241, 196, 15, 0.1); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.3); }

/* Buttons */
.m-actions { text-align: right; }
.m-btn {
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    text-transform: uppercase;
    transition: 0.3s;
    display: inline-block;
}
.btn-view { background: #fff; color: var(--bg-deep); }
.btn-cancel { border: 1px solid rgba(231, 76, 60, 0.4); color: #e74c3c; }

.m-btn:hover { transform: translateY(-2px); }
.btn-view:hover { background: var(--accent); color: #fff; }
.btn-cancel:hover { background: #e74c3c; color: #fff; }

.m-empty {
    text-align: center;
    padding: 80px;
    background: var(--glass);
    border-radius: 30px;
    border: 1px dashed var(--glass-border);
}

.m-back {
    margin-top: 40px;
    display: inline-block;
    color: #94a3b8;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}
</style>

<div class="m-page">
    <div class="m-header">
        <h2>Travel Log</h2>
        <p>Your HyperloopX Reservation History</p>
    </div>

    <div class="m-grid">
        <?php if ($bookings->num_rows > 0): ?>
            <?php while ($row = $bookings->fetch_assoc()): ?>
                <div class="m-card">
                    <div class="m-id">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></div>
                    
                    <div>
                        <div class="m-route">
                            <?= htmlspecialchars($row['source']) ?> <span>➔</span> <?= htmlspecialchars($row['destination']) ?>
                        </div>
                        <div class="m-info" style="margin-top:5px;">
                            Passenger: <?= htmlspecialchars($row['passenger_name']) ?> | Pod: <?= htmlspecialchars($row['pod_name']) ?>
                        </div>
                    </div>

                    <div class="m-info">
                        Departure
                        <strong><?= date('d M, H:i', strtotime($row['departure_time'])) ?></strong>
                    </div>

                    <div>
                        <div class="m-badge <?= ($row['status'] == 'Confirmed') ? 'badge-confirmed' : 'badge-pending' ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </div>
                    </div>

                    <div class="m-actions">
                        <?php if ($row['status'] !== 'Confirmed'): ?>
                            <a href="?cancel_id=<?= $row['id'] ?>" class="m-btn btn-cancel" onclick="return confirm('Abort this reservation protocol?')">Cancel</a>
                            <a href="payment.php?booking_id=<?= $row['id'] ?>" class="m-btn btn-view" style="margin-left:10px;">Pay</a>
                        <?php else: ?>
                            <a href="ticket.php?booking_id=<?= $row['id'] ?>" class="m-btn btn-view" target="_blank">View Ticket</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="m-empty">
                <div style="font-size: 40px; margin-bottom: 20px;">📂</div>
                <h3>No Archived Manifests</h3>
                <p style="color:#64748b; margin-bottom:20px;">You haven't initiated any travel protocols yet.</p>
                <a href="search.php" class="m-btn btn-view" style="padding: 15px 30px;">Initialize New Search</a>
            </div>
        <?php endif; ?>
    </div>

    <div style="text-align: center;">
        <a href="search.php" class="m-back">⬅ Return to Main Terminal</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>