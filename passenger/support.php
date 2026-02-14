<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$user_id = (int)$_SESSION['user_id'];

/* Fetch previous tickets for this user */
$history_query = "SELECT * FROM support_tickets WHERE user_id = $user_id ORDER BY created_at DESC";
$history_result = $conn->query($history_query);
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.1);
}

body { background: var(--bg-deep); color: #f8fafc; font-family: 'Manrope', sans-serif; }
.page { max-width: 1100px; margin: auto; padding: 40px 20px 100px; }

/* HUD Alerts */
.hud-alert {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 30px;
    border-radius: 20px;
    margin-bottom: 40px;
    backdrop-filter: blur(10px);
    animation: slideIn 0.5s ease-out;
}
.hud-alert.success { background: rgba(74, 222, 128, 0.1); border: 1px solid #4ade80; color: #4ade80; }
.hud-alert.error { background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; }

/* Support Layout */
.support-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 50px;
}
.support-box {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 35px;
    border-radius: 35px;
    backdrop-filter: blur(10px);
}
.support-box h3 { font-family: 'Sora'; color: var(--accent); margin: 0 0 20px; }

/* Table Styling */
.history-panel {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 35px;
    padding: 40px;
    margin-top: 30px;
}
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { text-align: left; padding: 15px; color: var(--accent); font-size: 12px; text-transform: uppercase; border-bottom: 1px solid var(--glass-border); }
td { padding: 18px 15px; font-size: 14px; border-bottom: 1px solid rgba(255,255,255,0.03); }

.status-badge {
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
}
.status-Open { background: rgba(249, 115, 22, 0.2); color: var(--accent); border: 1px solid var(--accent); }
.status-Resolved { background: rgba(74, 222, 128, 0.2); color: #4ade80; border: 1px solid #4ade80; }

@keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<div class="page">

    <?php if(isset($_GET['status'])): ?>
        <?php if($_GET['status'] == 'sent'): ?>
            <div class="hud-alert success">
                <div>📡</div>
                <div><strong>UPLINK SUCCESSFUL</strong>: Message logged in the travel manifest history.</div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div style="text-align:center; margin-bottom:50px;">
        <h4 style="color:var(--accent); letter-spacing:3px; font-weight:800;">UPLINK ACTIVE</h4>
        <h1 style="font-family:'Sora'; font-size:45px; margin:10px 0;">How can we assist you?</h1>
        <p style="color:#94a3b8;">Direct connection to HyperloopX Station Command</p>
    </div>

    <div class="support-grid">
        <div class="support-box">
            <h3>Standard Protocols</h3>
            <details style="padding:10px 0; border-bottom:1px solid var(--glass-border);">
                <summary style="cursor:pointer; font-weight:600;">How early should I arrive?</summary>
                <p style="color:#94a3b8; font-size:14px; padding-top:10px;">Arrive 15 minutes early for biometric sync.</p>
            </details>
            <details style="padding:10px 0;">
                <summary style="cursor:pointer; font-weight:600;">Baggage constraints?</summary>
                <p style="color:#94a3b8; font-size:14px; padding-top:10px;">Maximum 2 magnetic-stowage units per passenger.</p>
            </details>
        </div>

        <div class="support-box">
            <h3>Emergency Contact</h3>
            <form action="send_ticket.php" method="POST">
                <textarea name="message" required style="width:100%; height:120px; background:rgba(255,255,255,0.05); border:1px solid var(--glass-border); border-radius:15px; color:white; padding:15px; margin-bottom:20px; font-family:inherit;" placeholder="Describe your technical or travel issue..."></textarea>
                <button type="submit" style="width:100%; padding:15px; background:var(--accent); border:none; border-radius:12px; color:white; font-weight:800; cursor:pointer; transition:0.3s;">Broadcast Message</button>
            </form>
        </div>
    </div>

    <section class="history-panel">
        <h3 style="font-family:'Sora'; margin:0;">Transmission History</h3>
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Message Fragment</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($history_result->num_rows > 0): ?>
                    <?php while($row = $history_result->fetch_assoc()): ?>
                    <tr>
                        <td style="color:#94a3b8; font-size:12px;"><?= date('M d, H:i', strtotime($row['created_at'])) ?></td>
                        <td><?= htmlspecialchars(substr($row['message'], 0, 50)) ?><?= strlen($row['message']) > 50 ? '...' : '' ?></td>
                        <td><span class="status-badge status-<?= $row['status'] ?>"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center; color:#94a3b8; padding:40px;">No prior transmissions found in your account.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</div>

<?php include("../includes/footer.php"); ?>