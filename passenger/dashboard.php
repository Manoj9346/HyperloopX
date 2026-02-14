<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

/* ===== SESSION & DATA ===== */
$user_id   = (int)($_SESSION['user_id'] ?? 0);
$user_name = $_SESSION['name'] ?? 'Passenger';

// Data Aggregation
$upcomingTrips = $conn->query("SELECT COUNT(*) total FROM bookings WHERE user_id=$user_id AND status='Confirmed' AND travel_date >= CURDATE()")->fetch_assoc()['total'] ?? 0;
$totalBookings = $conn->query("SELECT COUNT(*) total FROM bookings WHERE user_id=$user_id")->fetch_assoc()['total'] ?? 0;
$systemAlerts  = $conn->query("SELECT COUNT(*) total FROM notifications WHERE user_id=$user_id AND is_read=0")->fetch_assoc()['total'] ?? 0;
$rewards       = 1250; // Dynamic placeholder

// FEATURE 1: Fetch the NEXT upcoming journey (Including b.id for the link and AM/PM formatting)
$nextJourney = $conn->query("
    SELECT b.id, b.travel_date, b.pnr_number, r.source, r.destination, s.departure_time 
    FROM bookings b 
    JOIN schedules s ON b.schedule_id = s.id 
    JOIN routes r ON s.route_id = r.id 
    WHERE b.user_id = $user_id AND b.status = 'Confirmed' AND b.travel_date >= CURDATE()
    ORDER BY b.travel_date ASC, s.departure_time ASC 
    LIMIT 1
")->fetch_assoc();
?>

<style>
:root {
    --bg-deep: #060a16;
    --accent: #f97316;
    --accent-glow: rgba(249, 115, 22, 0.4);
    --glass-light: rgba(255, 255, 255, 0.03);
    --glass-border: rgba(255, 255, 255, 0.08);
    --text-dim: #94a3b8;
}

body {
    background-color: var(--bg-deep);
    background-image: 
        radial-gradient(circle at 10% 10%, rgba(249, 115, 22, 0.05) 0%, transparent 40%),
        radial-gradient(circle at 90% 90%, rgba(30, 58, 138, 0.12) 0%, transparent 40%);
    color: #f8fafc;
    font-family: 'Manrope', sans-serif;
    margin: 0;
}

/* ===== FEATURE: NEURAL TICKER ===== */
.ticker-wrap {
    width: 100%;
    overflow: hidden;
    background: rgba(249, 115, 22, 0.08);
    border-bottom: 1px solid var(--glass-border);
    padding: 12px 0;
    backdrop-filter: blur(10px);
}
.ticker {
    display: inline-block;
    white-space: nowrap;
    animation: marquee 35s linear infinite;
    color: var(--accent);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2.5px;
}
@keyframes marquee {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

.page {
    max-width: 1300px;
    margin: auto;
    padding: 20px 25px 80px;
}

/* ===== REVEAL ANIMATIONS ===== */
.reveal { opacity: 0; transform: translateY(25px); transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1); }
.reveal.show { opacity: 1; transform: translateY(0); }
.delay-1 { transition-delay: 0.1s; }
.delay-2 { transition-delay: 0.2s; }
.delay-3 { transition-delay: 0.3s; }

/* ===== HERO SECTION ===== */
.hero {
    position: relative;
    padding: 80px 60px;
    margin-bottom: 40px;
    border-radius: 40px;
    overflow: hidden;
    background: #000; 
    border: 1px solid var(--glass-border);
    display: flex;
    align-items: center;
}
.hero-bg {
    position: absolute;
    top: 0; right: 0; width: 100%; height: 100%;
    background-image: url('../assets/images/pd_hero.png'); 
    background-size: cover;
    background-position: center right;
    opacity: 0.4;
    z-index: 1;
}
.hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(90deg, var(--bg-deep) 25%, rgba(6, 10, 22, 0.8) 55%, transparent 100%);
    z-index: 2;
}
.hero-content { position: relative; z-index: 3; max-width: 600px; }
.hero-content h1 { font-family: 'Sora'; font-size: 52px; margin: 10px 0; font-weight: 800; }
.hero-content span { color: var(--accent); }

/* ===== GLOWING JOURNEY CARD ===== */
.journey-glow-card {
    background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(6, 10, 22, 1));
    border: 1px solid var(--accent);
    border-radius: 30px;
    padding: 30px;
    margin-bottom: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 0 25px var(--accent-glow);
    animation: pulseGlow 3s infinite ease-in-out;
}
@keyframes pulseGlow {
    0%, 100% { box-shadow: 0 0 15px rgba(249, 115, 22, 0.2); }
    50% { box-shadow: 0 0 35px rgba(249, 115, 22, 0.5); }
}
.pnr-tag { font-family: monospace; background: var(--accent); color: #000; padding: 2px 10px; border-radius: 6px; font-weight: 900; margin-left: 10px; font-size: 14px; }
/* ===== PROFESSIONAL SPATIAL THEME ===== */



/* STATS: Removed the 'heavy container' look for a floating glass effect */
.stats-container { 
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 25px; 
    margin-bottom: 50px; 
}

.stat-box { 
    background: var(--glass-surface);
    backdrop-filter: blur(12px);
    border: 1px solid var(--glass-border); 
    padding: 30px; 
    border-radius: 28px; 
    box-shadow: var(--inner-glow), var(--outer-shadow);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
}

/* Subtle accent line at the top of stats for premium feel */
.stat-box::after {
    content: ""; position: absolute; top: 0; left: 20%; width: 60%; height: 1px;
    background: linear-gradient(90deg, transparent, var(--accent), transparent);
}

.stat-box .count { 
    font-family: 'Sora'; 
    font-size: 42px; 
    font-weight: 800; 
    margin-top: 10px; 
    color: #fff;
    letter-spacing: -1px;
    background: linear-gradient(180deg, #fff 0%, #94a3b8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* ACTION GRID: Using 'Floating Depth' instead of flat boxes */
.action-grid { 
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    gap: 30px; 
    margin-bottom: 50px; 
}

.action-card { 
    background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.01) 100%);
    backdrop-filter: blur(20px);
    border: 1px solid var(--glass-border); 
    padding: 45px 35px; 
    border-radius: 35px; 
    text-decoration: none; 
    transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
    box-shadow: var(--inner-glow), var(--outer-shadow);
}

.action-card:hover { 
    transform: translateY(-12px) scale(1.02); 
    border-color: var(--accent); 
    background: rgba(249, 115, 22, 0.03);
    box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6), 0 0 20px rgba(249, 115, 22, 0.1);
}

/* DATA PANEL: Integrated Table (The 'Borderless' Look) */
.data-panel { 
    background: var(--glass-surface); 
    border: 1px solid var(--glass-border); 
    border-radius: 40px; 
    padding: 45px; 
    box-shadow: var(--outer-shadow);
}

table { width: 100%; border-collapse: collapse; }

th { 
    text-align: left; 
    padding: 20px; 
    color: var(--accent); 
    font-size: 10px; 
    font-weight: 800;
    text-transform: uppercase; 
    letter-spacing: 2px;
    border-bottom: 1px solid var(--glass-border); 
}

td { 
    padding: 24px 20px; 
    border-bottom: 1px solid rgba(255,255,255,0.02); 
    font-size: 15px; 
    color: #cbd5e1; 
    transition: background 0.3s;
}

tr:hover td {
    background: rgba(255, 255, 255, 0.01);
}

.status-badge { 
    background: rgba(74, 222, 128, 0.05); 
    color: #4ade80; 
    padding: 8px 16px; 
    border-radius: 12px; 
    font-size: 11px; 
    font-weight: 800; 
    border: 1px solid rgba(74, 222, 128, 0.15);
    text-transform: uppercase;
}
</style>

<div class="ticker-wrap">
    <div class="ticker">
        • SYSTEM STATUS: ALL VACCUUM TUBES STABLE • NEXT DEPARTURE IN 12 MINUTES • WEATHER AT ARRIVAL TERMINAL: 28°C CLEAR • HYPERLOOPX BIOMETRIC PROTOCOL ACTIVE • PLEASE ENSURE YOUR VIRTUAL TICKET IS SYNCHRONIZED • 
    </div>
</div>

<div class="page">
    
    <section class="hero reveal">
        <div class="hero-bg"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h4 style="color:var(--accent); text-transform:uppercase; letter-spacing:3px; font-size:11px; font-weight:800; margin-bottom:12px;">Global Network Active</h4>
            <h1>Hello, <span><?= htmlspecialchars($user_name) ?></span></h1>
            <p style="color:var(--text-dim); margin: 20px 0 35px; font-size:17px; line-height:1.6;">Welcome back to the HyperloopX terminal. Your transit manifests are synchronized.</p>
            <a href="search.php" style="display:inline-block; padding:16px 40px; background:var(--accent); color:#fff; text-decoration:none; border-radius:14px; font-weight:800; font-size:14px; text-transform:uppercase; box-shadow:0 10px 20px var(--accent-glow);">Book New Route</a>
        </div>
    </section>

    <?php if($nextJourney): ?>
    <section class="journey-glow-card reveal">
        <div>
            <p style="color: var(--accent); font-weight: 800; font-size: 10px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 8px;">Incoming Transit Protocol</p>
            <h2 style="font-family:'Sora'; color:#fff; margin:0;"><?= htmlspecialchars($nextJourney['source']) ?> ⌬ <?= htmlspecialchars($nextJourney['destination']) ?> 
                <span class="pnr-tag"><?= $nextJourney['pnr_number'] ?></span>
            </h2>
            <p style="color: var(--text-dim); margin-top: 10px; font-size: 15px;">
                Boarding: <strong><?= date('h:i A', strtotime($nextJourney['departure_time'])) ?></strong> | Date: <strong><?= date('d M, Y', strtotime($nextJourney['travel_date'])) ?></strong>
            </p>
        </div>
        <div style="text-align: right;">
            <a href="ticket.php?booking_id=<?= $nextJourney['id'] ?>" style="color: #fff; text-decoration: none; border: 1px solid rgba(255,255,255,0.3); padding: 12px 25px; border-radius: 12px; font-size: 12px; font-weight: 700;">View Key</a>
        </div>
    </section>
    <?php endif; ?>

    <section class="stats-container">
        <div class="stat-box reveal delay-1">
            <label style="font-size: 10px; color: var(--text-dim); letter-spacing: 1.5px;">Confirmed Trips</label>
            <div class="count" data-target="<?= $upcomingTrips ?>">0</div>
        </div>
        <div class="stat-box reveal delay-2">
            <label style="font-size: 10px; color: var(--text-dim); letter-spacing: 1.5px;">Total Travels</label>
            <div class="count" data-target="<?= $totalBookings ?>">0</div>
        </div>
        <div class="stat-box reveal delay-3">
            <label style="font-size: 10px; color: var(--text-dim); letter-spacing: 1.5px;">System Alerts</label>
            <div class="count" data-target="<?= $systemAlerts ?>">0</div>
        </div>
        <div class="stat-box reveal">
            <label style="font-size: 10px; color: var(--text-dim); letter-spacing: 1.5px;">Rewards</label>
            <div class="count" data-target="<?= $rewards ?>">0</div>
        </div>
    </section>

    <section class="action-grid">
        <a href="my_bookings.php" class="action-card reveal delay-1">
            <i style="font-size:30px; color:var(--accent); display:block; margin-bottom:18px; font-style:normal;">📋</i>
            <h3 style="font-family:'Sora'; color:#fff; font-size:22px; margin-bottom:10px;">Travel History</h3>
            <p style="color:var(--text-dim); font-size:15px; margin:0; line-height:1.5;">Review and download your previous manifests.</p>
        </a>
        <a href="profile.php" class="action-card reveal delay-2">
            <i style="font-size:30px; color:var(--accent); display:block; margin-bottom:18px; font-style:normal;">🛡️</i>
            <h3 style="font-family:'Sora'; color:#fff; font-size:22px; margin-bottom:10px;">Security Vault</h3>
            <p style="color:var(--text-dim); font-size:15px; margin:0; line-height:1.5;">Update your biometric profile details.</p>
        </a>
        <a href="support.php" class="action-card reveal delay-3">
            <i style="font-size:30px; color:var(--accent); display:block; margin-bottom:18px; font-style:normal;">📡</i>
            <h3 style="font-family:'Sora'; color:#fff; font-size:22px; margin-bottom:10px;">Uplink Support</h3>
            <p style="color:var(--text-dim); font-size:15px; margin:0; line-height:1.5;">Immediate connection to station management.</p>
        </a>
    </section>

    <section class="data-panel reveal">
        <h2 style="font-family: 'Sora'; font-size: 22px; margin-bottom: 25px;">Live Activity Logs</h2>
        <table>
            <thead>
                <tr><th>Log ID</th><th>Passenger</th><th>System Status</th></tr>
            </thead>
            <tbody>
                <?php
                $recent = $conn->query("SELECT id, passenger_name, status FROM bookings WHERE user_id=$user_id ORDER BY id DESC LIMIT 5");
                while($r=$recent->fetch_assoc()):
                ?>
                <tr>
                    <td style="color:var(--accent); font-weight:800; font-family:monospace;">#<?= str_pad($r['id'], 5, '0', STR_PAD_LEFT) ?></td>
                    <td><strong><?= htmlspecialchars($r['passenger_name']) ?></strong></td>
                    <td><span class="status-badge"><?= $r['status'] ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>
</div>

<script>
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('show');
        }
    });
}, { threshold: 0.15 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

document.querySelectorAll('.count').forEach(el => {
    const target = +el.getAttribute('data-target');
    const updateCount = () => {
        const current = +el.innerText;
        const inc = target / 40;
        if(current < target) {
            el.innerText = Math.ceil(current + inc);
            setTimeout(updateCount, 25);
        } else { el.innerText = target; }
    };
    updateCount();
});
</script>

<?php include("../includes/footer.php"); ?>