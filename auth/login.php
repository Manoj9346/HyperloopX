<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['login'])) {

    $email    = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    $stmt = $conn->prepare(
        "SELECT id, name, password, role FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {

        $stmt->bind_result($id, $name, $db_password, $role);
        $stmt->fetch();

        $loginSuccess = false;

        /* === TRY HASHED PASSWORD FIRST === */
        if (password_verify($password, $db_password)) {
            $loginSuccess = true;
        }

        /* === FALLBACK FOR PLAIN TEXT PASSWORDS === */
        elseif ($password === $db_password) {
            $loginSuccess = true;

            // 🔐 Upgrade plain password to hashed
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $upd->bind_param("si", $newHash, $id);
            $upd->execute();
            $upd->close();
        }

        if ($loginSuccess) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $id;
            $_SESSION['name']    = $name;
            $_SESSION['role']    = $role;

            if ($role === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../passenger/dashboard.php");
            }
            exit;

        } else {
            $message = "Invalid email or password";
        }

    } else {
        $message = "Invalid email or password";
    }

    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | HyperloopX</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">

<style>
:root {
    --bg-dark: #0a0f1e;
    --bg-mid: #141a2f;
    --orange-main: #f97316;
    --orange-soft: #fdba74;
    --glass: rgba(255,255,255,0.08);
    --border-glass: rgba(255,255,255,0.18);
    --text-main: #f8fafc;
    --text-muted: #cbd5e1;
    --radius-xl: 26px;
    --radius-lg: 18px;
}

*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:"Manrope",sans-serif;background:linear-gradient(135deg,var(--bg-dark),var(--bg-mid));color:var(--text-main);display:flex;justify-content:center;align-items:center;min-height:100vh;}

.auth-shell{display:grid;grid-template-columns:1.1fr 1fr;width:100%;max-width:1100px;background:linear-gradient(180deg,rgba(10,37,64,0.95),rgba(10,37,64,0.85));border-radius:var(--radius-xl);overflow:hidden;box-shadow:0 40px 100px rgba(0,0,0,0.6);}

.auth-brand{padding:64px 56px;color:#fff;display:flex;flex-direction:column;justify-content:center;}
.auth-brand h1{font-family:"Sora",sans-serif;font-size:42px;margin-bottom:20px;background:linear-gradient(90deg,var(--orange-main),var(--orange-soft));-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.auth-brand p{font-size:16px;margin-bottom:32px;color:var(--text-muted);}
.brand-points{list-style:none;}
.brand-points li{position:relative;margin-bottom:14px;padding-left:18px;font-size:14px;}
.brand-points li::before{content:"•";position:absolute;left:0;color:var(--orange-main);}

.auth-form-panel{background:var(--glass);backdrop-filter:blur(16px);display:flex;justify-content:center;align-items:center;padding:40px;}
.auth-card{background:var(--bg-mid);border-radius:var(--radius-lg);padding:42px 38px;max-width:380px;box-shadow:0 12px 30px rgba(0,0,0,0.25);animation:enter 0.6s ease forwards;}
@keyframes enter{from{opacity:0;transform:translateY(24px) scale(0.97);}to{opacity:1;transform:translateY(0) scale(1);}}

.auth-title{font-family:"Sora",sans-serif;font-size:26px;font-weight:700;margin-bottom:6px;text-align:center;}
.auth-subtitle{font-size:14px;color:var(--text-muted);text-align:center;margin-bottom:28px;}

.auth-alert{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:12px;border-radius:12px;text-align:center;margin-bottom:24px;}

.field{position:relative;margin-bottom:24px;}
.field input{width:100%;padding:16px 14px;border-radius:12px;border:1px solid #64748b;background:#0a0f1e;color:#f8fafc;font-size:14px;}
.field label{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:13px;color:#94a3b8;background:#0a0f1e;padding:0 6px;pointer-events:none;transition:0.2s;}
.field input:focus + label,
.field input:not(:placeholder-shown)+label{top:-6px;font-size:12px;color:var(--orange-main);}

.auth-btn{width:100%;padding:15px;border-radius:12px;border:none;background:linear-gradient(135deg,var(--orange-main),var(--orange-soft));color:#fff;font-size:15px;font-weight:700;cursor:pointer;transition:0.25s;}
.auth-btn:hover{transform:translateY(-2px);box-shadow:0 16px 36px rgba(249,115,22,0.55);}

.auth-footer{margin-top:24px;text-align:center;font-size:14px;color:var(--text-muted);}
.auth-footer a{color:var(--orange-main);font-weight:700;text-decoration:none;}
.auth-footer a:hover{text-decoration:underline;}

@media(max-width:900px){.auth-shell{grid-template-columns:1fr;}.auth-brand{display:none;}}
</style>
</head>
<body>

<div class="auth-shell">

    <!-- BRAND PANEL -->
    <div class="auth-brand">
        <h1>HyperloopX</h1>
        <p>Secure access to next-gen ultra-high-speed travel systems.</p>
        <ul class="brand-points">
            <li>Enterprise-grade authentication</li>
            <li>Role-based dashboards</li>
            <li>Operational system access</li>
        </ul>
    </div>

    <!-- AUTH FORM -->
    <div class="auth-form-panel">
        <div class="auth-card">
            <div class="auth-title">Sign in</div>
            <div class="auth-subtitle">Continue to your dashboard</div>

            <?php if($message): ?>
                <div class="auth-alert"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="field">
                    <input type="email" name="email" required placeholder=" ">
                    <label>Email address</label>
                </div>
                <div class="field">
                    <input type="password" name="password" required placeholder=" ">
                    <label>Password</label>
                </div>
                <button type="submit" name="login" class="auth-btn">Sign in</button>
            </form>

            <div class="auth-footer">
                Don’t have an account? <a href="register.php">Create one</a>
            </div>
        </div>
    </div>

</div>

</body>
</html>
