<?php
// ============================================================
// PathFinder – Forgot / Reset Password
// File: auth/forgot.php
// ============================================================
require_once '../config/config.php';
if (isLoggedIn()) redirect(APP_URL . '/user/dashboard.php');

$error = $success = '';
$step  = (int)($_SESSION['reset_step'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    // STEP 1 – send OTP
    if ($act === 'send_otp') {
        $email = sanitize($_POST['email'] ?? '');
        $user  = dbFetchOne('SELECT * FROM users WHERE email=? AND is_verified=1', 's', $email);
        if (!$user) {
            $error = 'No verified account found with this email.';
        } else {
            $otp = generateOTP(6);
            $exp = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINS . ' minutes'));
            dbExecute("UPDATE otp_verification SET used=1 WHERE user_id=? AND purpose='reset'", 'i', $user['id']);
            dbInsert("INSERT INTO otp_verification (user_id,otp,purpose,expires_at) VALUES (?,?,'reset',?)", 'iss', $user['id'], $otp, $exp);
            $_SESSION['reset_uid']   = $user['id'];
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp']   = $otp;
            $_SESSION['reset_step']  = 2;
            $step    = 2;
            $success = "OTP sent to <strong>$email</strong>. Demo OTP: <strong>$otp</strong>";
        }
    }

    // STEP 2 – verify OTP
    if ($act === 'verify_reset_otp') {
        $uid = (int)($_SESSION['reset_uid'] ?? 0);
        $otp = sanitize($_POST['otp'] ?? '');
        $step = 2;
        $row  = dbFetchOne(
            "SELECT * FROM otp_verification WHERE user_id=? AND otp=? AND purpose='reset' AND used=0 AND expires_at > NOW()",
            'is', $uid, $otp
        );
        if ($row) {
            dbExecute('UPDATE otp_verification SET used=1 WHERE id=?', 'i', $row['id']);
            $_SESSION['reset_verified'] = true;
            $_SESSION['reset_step']     = 3;
            $step = 3;
        } else {
            $error = 'Invalid or expired OTP. Please try again.';
        }
    }

    // STEP 3 – set new password
    if ($act === 'reset_password') {
        $step = 3;
        if (empty($_SESSION['reset_verified'])) redirect('forgot.php');
        $uid   = (int)($_SESSION['reset_uid'] ?? 0);
        $pass  = $_POST['password']  ?? '';
        $pass2 = $_POST['password2'] ?? '';
        if (strlen($pass) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($pass !== $pass2) {
            $error = 'Passwords do not match.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
            dbExecute('UPDATE users SET password=? WHERE id=?', 'si', $hash, $uid);
            unset($_SESSION['reset_uid'], $_SESSION['reset_email'], $_SESSION['reset_otp'],
                  $_SESSION['reset_step'], $_SESSION['reset_verified']);
            flashMsg('success', '✅ Password reset successfully! Please sign in.');
            redirect('login.php');
        }
    }
}

$stepLabels = ['', 'Enter Email', 'Verify OTP', 'New Password'];
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Forgot Password | PathFinder</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/main.js" defer></script>
</head>
<body>
<div class="auth-page">
  <div class="auth-orb1"></div>
  <div class="auth-orb2"></div>

  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-box">🔒</div>
      <div class="auth-title"><?= $stepLabels[$step] ?></div>
      <div class="auth-sub">We'll help you get back into your account</div>
    </div>

    <!-- Step track -->
    <div class="steps-track">
      <?php for ($i = 1; $i <= 3; $i++):
        $cls = $i < $step ? 'done' : ($i === $step ? 'current' : '');
      ?>
        <div class="step-dot <?= $cls ?>"><?= $i < $step ? '✓' : $i ?></div>
        <?php if ($i < 3): ?><div class="step-line <?= $i < $step ? 'done' : '' ?>"></div><?php endif; ?>
      <?php endfor; ?>
    </div>

    <?php if ($error):   echo "<div class='alert alert-danger'>$error</div>";   endif; ?>
    <?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>

    <?php if ($step === 1): ?>
    <form method="POST">
      <input type="hidden" name="action" value="send_otp">
      <div class="form-group">
        <label class="form-label">Registered Email</label>
        <input class="form-control" type="email" name="email" placeholder="you@example.com" required autofocus>
      </div>
      <button class="btn btn-primary btn-full">Send Reset OTP →</button>
    </form>

    <?php elseif ($step === 2): ?>
    <p style="text-align:center;font-size:13px;color:var(--text2);margin-bottom:8px;">
      Code sent to <strong><?= htmlspecialchars($_SESSION['reset_email'] ?? '') ?></strong>
    </p>
    <form method="POST" onsubmit="assembleOTP()">
      <input type="hidden" name="action" value="verify_reset_otp">
      <input type="hidden" name="otp" id="otp_hidden">
      <div class="otp-boxes">
        <?php for ($i = 0; $i < 6; $i++): ?>
        <input class="otp-box" type="text" maxlength="1" inputmode="numeric"
               <?= $i === 0 ? 'autofocus autocomplete="one-time-code"' : '' ?>>
        <?php endfor; ?>
      </div>
      <button class="btn btn-primary btn-full">Verify OTP →</button>
    </form>
    <div style="text-align:center;margin-top:12px;">
      <form method="POST" style="display:inline-block;">
        <input type="hidden" name="action" value="send_otp">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['reset_email'] ?? '') ?>">
        <button type="submit" class="btn btn-outline btn-sm">🔄 Resend OTP</button>
      </form>
    </div>

    <?php else: ?>
    <form method="POST">
      <input type="hidden" name="action" value="reset_password">
      <div class="form-group">
        <label class="form-label">New Password</label>
        <input class="form-control" type="password" name="password" placeholder="Min. 8 characters" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Confirm New Password</label>
        <input class="form-control" type="password" name="password2" placeholder="Repeat password" required>
      </div>
      <button class="btn btn-primary btn-full">Reset Password →</button>
    </form>
    <?php endif; ?>

    <div class="auth-link"><a href="login.php">← Back to Sign In</a></div>
  </div>
</div>
</body>
</html>
