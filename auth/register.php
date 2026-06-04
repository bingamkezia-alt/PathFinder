<?php
// ============================================================
// PathFinder – Register
// File: auth/register.php
// ============================================================
require_once '../config/config.php';
if (isLoggedIn()) redirect(APP_URL . '/user/dashboard.php');

$error = $success = '';
$step  = (int)($_SESSION['reg_step'] ?? 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $act = $_POST['action'] ?? '';

  // ── STEP 1: submit registration form ──────────────────────
  if ($act === 'register') {
    $name  = sanitize($_POST['name']  ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $pass  = $_POST['password']  ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name || !$email || !$phone || !$pass) {
      $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 8) {
      $error = 'Password must be at least 8 characters.';
    } elseif ($pass !== $pass2) {
      $error = 'Passwords do not match.';
    } else {
      $exists = dbFetchOne('SELECT id FROM users WHERE email=?', 's', $email);
      if ($exists) {
        $error = 'This email is already registered. <a href="login.php">Sign in instead →</a>';
      } else {
        $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
        $uid  = dbInsert('INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)', 'ssss', $name, $email, $phone, $hash);
        if ($uid) {
          $otp = generateOTP(6);
          $exp = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINS . ' minutes'));
          dbInsert("INSERT INTO otp_verification (user_id,otp,purpose,expires_at) VALUES (?,?,'register',?)", 'iss', $uid, $otp, $exp);
          $_SESSION['reg_uid']  = $uid;
          $_SESSION['reg_email'] = $email;
          $_SESSION['reg_otp']  = $otp;  // demo only – in prod, email this
          $_SESSION['reg_step'] = 2;
          $step    = 2;
          $success = "OTP sent to <strong>$email</strong>. <br><span style='font-size:12px;opacity:.8;'>Demo OTP: <strong>$otp</strong></span>";
        } else {
          $error = 'Registration failed. Please try again.';
        }
      }
    }
  }

  // ── STEP 2: verify OTP ────────────────────────────────────
  if ($act === 'verify_otp') {
    $uid = (int)($_SESSION['reg_uid'] ?? 0);
    // Primary: assembled hidden field. Fallback: concatenate individual digit fields
    $otp = trim($_POST['otp'] ?? '');
    if (strlen($otp) !== 6) {
      $otp = ($_POST['otp_d1'] ?? '') . ($_POST['otp_d2'] ?? '') .
        ($_POST['otp_d3'] ?? '') . ($_POST['otp_d4'] ?? '') .
        ($_POST['otp_d5'] ?? '') . ($_POST['otp_d6'] ?? '');
    }
    $otp = preg_replace('/\D/', '', $otp); // digits only
    $step = 2;
    if (!$uid || !$otp) {
      $error = 'Invalid session. Please register again.';
    } else {
      $row = dbFetchOne(
        "SELECT * FROM otp_verification WHERE user_id=? AND otp=? AND purpose='register' AND used=0 AND expires_at > NOW()",
        'is',
        $uid,
        $otp
      );
      if ($row) {
        dbExecute('UPDATE users SET is_verified=1 WHERE id=?', 'i', $uid);
        dbExecute('UPDATE otp_verification SET used=1 WHERE id=?', 'i', $row['id']);
        $user = dbFetchOne('SELECT * FROM users WHERE id=?', 'i', $uid);
        setSession($user);
        addNotification($uid, '🎉 Welcome to PathFinder! Complete your profile to get started.', '🎉');
        unset($_SESSION['reg_uid'], $_SESSION['reg_email'], $_SESSION['reg_step'], $_SESSION['reg_otp']);
        redirect(APP_URL . '/user/onboarding.php');
      } else {
        $error = 'Invalid or expired OTP. Please try again.';
      }
    }
  }

  // ── Resend OTP ────────────────────────────────────────────
  if ($act === 'resend_otp') {
    $uid  = (int)($_SESSION['reg_uid'] ?? 0);
    $step = 2;
    if ($uid) {
      $otp = generateOTP(6);
      $exp = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINS . ' minutes'));
      dbExecute("UPDATE otp_verification SET used=1 WHERE user_id=? AND purpose='register'", 'i', $uid);
      dbInsert("INSERT INTO otp_verification (user_id,otp,purpose,expires_at) VALUES (?,?,'register',?)", 'iss', $uid, $otp, $exp);
      $_SESSION['reg_otp'] = $otp;
      $success = "New OTP sent! Demo OTP: <strong>$otp</strong>";
    }
  }
}

// Reset handler
if (isset($_GET['reset'])) {
  unset($_SESSION['reg_step'], $_SESSION['reg_uid'], $_SESSION['reg_email'], $_SESSION['reg_otp']);
  redirect('register.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Register | PathFinder</title>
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
        <div class="auth-title"><?= $step === 2 ? 'Verify Your Email' : 'Create Account' ?></div>
        <div class="auth-sub"><?= $step === 2 ? 'Enter the 6-digit OTP sent to your email' : 'Join PathFinder – Your AI career companion' ?></div>
      </div>

      <!-- Step indicators -->
      <div class="steps-track">
        <div class="step-dot <?= $step > 1 ? 'done' : 'current' ?>"><?= $step > 1 ? '✓' : '1' ?></div>
        <div class="step-line <?= $step > 1 ? 'done' : '' ?>"></div>
        <div class="step-dot <?= $step === 2 ? 'current' : '' ?>">2</div>
        <div class="step-line"></div>
        <div class="step-dot">3</div>
      </div>

      <?php if ($error):   echo "<div class='alert alert-danger'>$error</div>";
      endif; ?>
      <?php if ($success): echo "<div class='alert alert-success'>$success</div>";
      endif; ?>

      <?php if ($step === 1): ?>
        <!-- Registration form -->
        <form method="POST">
          <input type="hidden" name="action" value="register">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Full Name *</label>
              <input class="form-control" type="text" name="name" placeholder="e.g. Rahul Sharma" required autofocus value="<?= sanitize($_POST['name'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Phone Number *</label>
              <input class="form-control" type="tel" name="phone" placeholder="10-digit mobile" required pattern="[0-9]{10}" value="<?= sanitize($_POST['phone'] ?? '') ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Email Address *</label>
            <input class="form-control" type="email" name="email" placeholder="you@example.com" required value="<?= sanitize($_POST['email'] ?? '') ?>">
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Password *</label>
              <input class="form-control" type="password" name="password" placeholder="Min. 8 characters" required>
            </div>
            <div class="form-group">
              <label class="form-label">Confirm Password *</label>
              <input class="form-control" type="password" name="password2" placeholder="Repeat password" required>
            </div>
          </div>
          <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">Create Account &amp; Send OTP →</button>
        </form>
        <div class="auth-link">Already have an account? <a href="login.php">Sign In</a></div>

      <?php else: ?>
        <!-- OTP form -->
        <form method="POST" id="otp-form">
          <input type="hidden" name="action" value="verify_otp">
          <input type="hidden" name="otp" id="otp_hidden">
          <p style="text-align:center;font-size:13px;color:var(--text2);margin-bottom:4px;">Enter the code sent to <strong><?= htmlspecialchars($_SESSION['reg_email'] ?? '') ?></strong></p>
          <div class="otp-boxes">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" autocomplete="one-time-code" name="otp_d1">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" name="otp_d2">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" name="otp_d3">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" name="otp_d4">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" name="otp_d5">
            <input class="otp-box" type="text" maxlength="1" inputmode="numeric" name="otp_d6">
          </div>
          <button type="submit" class="btn btn-primary btn-full">Verify &amp; Activate Account →</button>
        </form>
        <script>
          // Attach submit handler via JS (avoids defer timing issues with inline onsubmit)
          document.getElementById('otp-form').addEventListener('submit', function() {
            assembleOTP();
          });
        </script>
        <div style="text-align:center;margin-top:14px;">
          <form method="POST" style="display:inline-block;">
            <input type="hidden" name="action" value="resend_otp">
            <button type="submit" class="btn btn-outline btn-sm">🔄 Resend OTP</button>
          </form>
          &nbsp;
          <a href="register.php?reset=1" class="btn btn-outline btn-sm">← Start Over</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>

</html>