<?php
ob_start();
include("../includes/auth_check.php");
include("../config/db.php");

// Trigger the background check
if (file_exists("check_notifications.php")) {
    include("check_notifications.php");
}

include("../includes/passenger_header.php");

$user_id = $_SESSION['user_id'];

// Fetch Notifications
$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$results = $stmt->get_result();
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
}

body { background: var(--bg-deep) !important; color: #f8fafc; font-family: 'Manrope', sans-serif; }

.noti-container { max-width: 850px; margin: 60px auto; padding: 0 20px; }

.noti-header { margin-bottom: 40px; border-left: 4px solid var(--accent); padding-left: 20px; }
.noti-header h2 { font-family: 'Sora'; font-size: 32px; margin: 0; font-weight: 800; }
.noti-header p { color: #94a3b8; font-size: 14px; margin-top: 5px; }

.noti-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 30px;
    border-radius: 25px;
    margin-bottom: 20px;
    display: flex;
    gap: 25px;
    transition: 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    backdrop-filter: blur(10px);
}

.noti-card:hover { 
    background: rgba(255,255,255,0.06); 
    border-color: var(--accent);
    transform: translateX(5px);
}

.noti-icon {
    width: 60px; height: 60px;
    background: rgba(249, 115, 22, 0.1);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    color: var(--accent); font-size: 24px; flex-shrink: 0;
}

.noti-content { flex-grow: 1; }
.noti-content h3 { font-family: 'Sora'; font-size: 18px; margin: 0 0 8px 0; color: #fff; }
.noti-content p { font-size: 15px; color: #cbd5e1; margin: 0 0 15px 0; line-height: 1.6; }
.noti-time { font-size: 11px; color: #64748b; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }

/* Status Styles */
.noti-card.urgent { border-left: 5px solid #ef4444; }
.noti-card.urgent .noti-icon { color: #ef4444; background: rgba(239, 68, 68, 0.1); }

.unread-badge {
    position: absolute; top: 30px; right: 30px;
    background: var(--accent); color: #000;
    font-size: 10px; font-weight: 900; padding: 4px 10px; border-radius: 8px;
    text-transform: uppercase;
}

.noti-empty {
    text-align: center; padding: 120px 20px;
    background: var(--glass); border-radius: 40px;
    border: 1px dashed var(--glass-border);
}
</style>

<div class="noti-container">
    <div class="noti-header">
        <h2>System Alerts</h2>
        <p>Operational updates and countdown reminders for PNR manifest.</p>
    </div>

    <?php if ($results->num_rows > 0): ?>
        <?php while($noti = $results->fetch_assoc()): 
            $isUrgent = (strpos($noti['title'], '30 Minutes') !== false);
        ?>
            <div class="noti-card <?= $isUrgent ? 'urgent' : '' ?>">
                <div class="noti-icon"><?= $isUrgent ? '⚠️' : '🔔' ?></div>
                <div class="noti-content">
                    <h3><?= htmlspecialchars($noti['title']) ?></h3>
                    <p><?= htmlspecialchars($noti['message']) ?></p>
                    <div class="noti-time">
                        📡 LOGGED: <?= date('d M Y • h:i A', strtotime($noti['created_at'])) ?>
                    </div>
                </div>
                <?php if($noti['is_read'] == 0): ?>
                    <span class="unread-badge">New</span>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <?php 
        // Mark all as read after display
        $conn->query("UPDATE notifications SET is_read = 1 WHERE user_id = $user_id");
        ?>
        
    <?php else: ?>
        <div class="noti-empty">
            <div style="font-size: 60px; margin-bottom: 25px;">🏜️</div>
            <h3 style="font-family:'Sora';">Clear Horizons</h3>
            <p style="color:#64748b;">Your notification uplink is currently idle.</p>
        </div>
    <?php endif; ?>
</div>

<?php include("../includes/footer.php"); ?>