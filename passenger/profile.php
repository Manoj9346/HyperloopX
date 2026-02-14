<?php
include("../includes/auth_check.php");
include("../config/db.php");
include("../includes/passenger_header.php");

$user_id = (int)$_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();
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
.page { max-width: 900px; margin: auto; padding: 40px 20px 100px; }

/* HUD ALERT */
.hud-alert {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px 30px;
    border-radius: 20px;
    margin-bottom: 40px;
    background: rgba(74, 222, 128, 0.1);
    border: 1px solid #4ade80;
    color: #4ade80;
    backdrop-filter: blur(10px);
    animation: slideDown 0.4s ease-out;
}
.hud-alert.error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid #ef4444;
    color: #ef4444;
}

/* PROFILE HEADER */
.profile-header {
    display: flex;
    align-items: center;
    gap: 30px;
    padding: 40px;
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius: 40px;
    margin-bottom: 40px;
}
.avatar-circle {
    width: 100px; height: 100px;
    background: linear-gradient(135deg, var(--accent), #fb923c);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 40px; font-weight: 800; color: white;
    box-shadow: 0 0 30px var(--accent-glow);
}

/* FORM CARD */
.settings-card {
    background: var(--glass);
    border: 1px solid var(--glass-border);
    padding: 45px;
    border-radius: 40px;
    backdrop-filter: blur(10px);
}
.form-group { margin-bottom: 30px; }
.form-group label {
    display: block; font-size: 11px; text-transform: uppercase;
    letter-spacing: 2px; color: var(--accent); margin-bottom: 12px; font-weight: 800;
}
.form-group input {
    width: 100%; padding: 16px;
    background: rgba(255,255,255,0.05);
    border: 1px solid var(--glass-border);
    border-radius: 15px; color: white;
    font-size: 15px; transition: 0.3s;
}
.form-group input:focus {
    border-color: var(--accent); outline: none;
    background: rgba(255,255,255,0.08);
    box-shadow: 0 0 15px rgba(249, 115, 22, 0.1);
}

.btn-update {
    background: var(--accent); color: white; border: none;
    padding: 18px 45px; border-radius: 15px;
    font-weight: 800; cursor: pointer; font-size: 14px;
    text-transform: uppercase; letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px var(--accent-glow);
}
.btn-update:hover { transform: translateY(-3px); box-shadow: 0 15px 30px var(--accent-glow); }

@keyframes slideDown { from { transform: translateY(-15px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<div class="page">

    <?php if(isset($_GET['status'])): ?>
        <?php if($_GET['status'] == 'updated'): ?>
            <div class="hud-alert">
                <div style="font-size:24px;">🧬</div>
                <div>
                    <strong style="display:block; font-family:'Sora';">BIOMETRIC SYNC COMPLETE</strong>
                    <span style="font-size: 13px; opacity: 0.8;">Your identity manifest has been successfully updated across the network.</span>
                </div>
            </div>
        <?php elseif($_GET['status'] == 'error'): ?>
            <div class="hud-alert error">
                <div style="font-size:24px;">⚠️</div>
                <div>
                    <strong style="display:block; font-family:'Sora';">SYNC INTERRUPTED</strong>
                    <span style="font-size: 13px; opacity: 0.8;">The network was unable to save your changes. Please try again.</span>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="profile-header">
        <div class="avatar-circle"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
        <div>
            <h4 style="color:var(--accent); margin:0; letter-spacing:3px; font-size:12px;">AUTHORIZED PERSONNEL</h4>
            <h1 style="margin:5px 0 0; font-family:'Sora'; font-size:36px;">Identity Vault</h1>
            <p style="color:#94a3b8; margin:5px 0 0; font-size:14px;">Node Identifier: #<?= str_pad($user['id'], 5, '0', STR_PAD_LEFT) ?></p>
        </div>
    </div>

    <div class="settings-card">
        <form action="update_profile.php" method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label> Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Leave blank to keep current encrypted key">
                <small style="color:#64748b; display:block; margin-top:10px; font-size:11px;">Password is hashed using industry-standard BCRYPT protocols.</small>
            </div>
            
            <div style="text-align: right; margin-top: 40px;">
                <button type="submit" class="btn-update">Update Profile</button>
            </div>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>