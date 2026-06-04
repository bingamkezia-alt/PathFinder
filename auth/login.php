<?php
// ============================================================
// PathFinder – Login
// File: auth/login.php
// ============================================================
require_once '../config/config.php';
if (isLoggedIn()) redirect(APP_URL . '/user/dashboard.php');

$error = getFlash('error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        $error = 'Please enter both email and password.';
    } else {
        $user = dbFetchOne('SELECT * FROM users WHERE email = ?', 's', $email);
        if (!$user) {
            $error = 'No account found with this email address.';
        } elseif (!$user['is_verified']) {
            $error = 'Please verify your email first. <a href="register.php">Resend OTP →</a>';
        } elseif (!password_verify($pass, $user['password'])) {
            $error = 'Incorrect password. <a href="forgot.php">Forgot password?</a>';
        } else {
            setSession($user);
            addNotification((int)$user['id'], '✅ You signed in successfully.', '✅');
            $dest = ($user['role'] === 'admin')
                ? APP_URL . '/admin/index.php'
                : ($user['is_onboarded']
                    ? APP_URL . '/user/dashboard.php'
                    : APP_URL . '/user/onboarding.php');
            redirect($dest);
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Sign In | PathFinder</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/main.js" defer></script>
</head>
<body>
<div class="auth-page">
  <div class="auth-orb1"></div>
  <div class="auth-orb2"></div>

  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-box">🧭</div>
      <div class="auth-title">Welcome Back!</div>
      <div class="auth-sub">Sign in to continue your career journey</div>
    </div>

    <?php if ($error): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>

    <form method="POST">
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input class="form-control" type="email" name="email" placeholder="you@example.com"
               required autofocus value="<?= sanitize($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label" style="display:flex;justify-content:space-between;">
          Password <a href="forgot.php" style="font-size:12px;font-weight:400;">Forgot password?</a>
        </label>
        <input class="form-control" type="password" name="password" placeholder="Your password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">Sign In →</button>
    </form>

    <div class="auth-divider">demo accounts</div>

    <div style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);padding:14px 16px;font-size:13px;">
      <div style="font-weight:700;margin-bottom:8px;color:var(--text);">🔑 Quick Demo Access</div>
      <div style="color:var(--text2);margin-bottom:6px;">
        📧 <strong>demo@pathfinder.com</strong> &nbsp; 🔒 <strong>Demo@123</strong>
      </div>
      <div style="color:var(--text2);">
        🛡️ <strong>admin@pathfinder.com</strong> &nbsp; 🔒 <strong>Admin@123</strong>
      </div>
      <div style="margin-top:8px;font-size:11px;color:var(--text3);">
        ⚠️ Note: Demo passwords use a static hash for portability. If login fails,<br>
        run <code>UPDATE users SET password='$2y$12$...' WHERE email='demo@...'</code> with a fresh hash.
      </div>
    </div>

    <div class="auth-link" style="margin-top:18px;">
      Don't have an account? <a href="register.php">Create one free →</a>
    </div>
  </div>
</div>
</body>
</html>
