<?php
// ============================================================
// PathFinder – My Profile
// File: user/profile.php
// ============================================================
require_once '../config/config.php';
requireLogin();

$uid     = (int)$_SESSION['user_id'];
$user    = currentUser();
$profile = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?', 'i', $uid);
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name      = sanitize($_POST['name']      ?? '');
  $phone     = sanitize($_POST['phone']     ?? '');
  $college   = sanitize($_POST['college']   ?? '');
  $degree    = sanitize($_POST['degree']    ?? '');
  $grad      = (int)($_POST['graduation_year'] ?? 0);
  $exp       = sanitize($_POST['experience']   ?? 'Fresher');
  $bio       = sanitize($_POST['bio']           ?? '');
  $city      = sanitize($_POST['city']          ?? '');
  $state     = sanitize($_POST['state']         ?? '');
  $country   = sanitize($_POST['country']       ?? 'India');
  $linkedin  = sanitize($_POST['linkedin']      ?? '');
  $github    = sanitize($_POST['github']        ?? '');
  $portfolio = sanitize($_POST['portfolio']     ?? '');
  $interests = sanitize($_POST['interests']     ?? '');

  if (!$name) {
    $error = 'Name is required.';
  } else {
    dbExecute('UPDATE users SET name=?, phone=? WHERE id=?', 'ssi', $name, $phone, $uid);
    $_SESSION['user_name'] = $name;

    if ($profile) {
      dbExecute(
        'UPDATE user_profile SET college=?,degree=?,graduation_year=?,experience=?,bio=?,city=?,state=?,country=?,linkedin=?,github=?,portfolio=?,interests=? WHERE user_id=?',
        'ssisssssssssi',
        $college,
        $degree,
        $grad,
        $exp,
        $bio,
        $city,
        $state,
        $country,
        $linkedin,
        $github,
        $portfolio,
        $interests,
        $uid
      );
    } else {
      dbInsert(
        'INSERT INTO user_profile (user_id,college,degree,graduation_year,experience,bio,city,state,country,linkedin,github,portfolio,interests) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
        'ississsssssss',
        $uid,
        $college,
        $degree,
        $grad,
        $exp,
        $bio,
        $city,
        $state,
        $country,
        $linkedin,
        $github,
        $portfolio,
        $interests
      );
    }
    $user    = currentUser();
    $profile = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?', 'i', $uid);
    $success = '✅ Profile updated successfully!';
  }
}

$initials   = avatarInitials($user['name']);
$skillCount = (int)(dbFetchOne('SELECT COUNT(*) AS c FROM user_skills WHERE user_id=?', 'i', $uid)['c'] ?? 0);
$testCount  = (int)(dbFetchOne('SELECT COUNT(*) AS c FROM results WHERE user_id=?',   'i', $uid)['c'] ?? 0);
$bestScore  = round((float)(dbFetchOne('SELECT COALESCE(MAX(score),0) AS m FROM results WHERE user_id=?', 'i', $uid)['m'] ?? 0));

$pageTitle = 'My Profile';
$depth     = '../';
include '../includes/header.php';
?>

<?php if ($error):   echo "<div class='alert alert-danger'>$error</div>";
endif; ?>
<?php if ($success): echo "<div class='alert alert-success'>$success</div>";
endif; ?>

<div style="display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:start;">

  <!-- LEFT: profile card -->
  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card" style="text-align:center;">
      <div class="avatar avatar-xl" style="margin:0 auto 16px;"><?= $initials ?></div>
      <div style="font-size:20px;font-weight:800;"><?= htmlspecialchars($user['name']) ?></div>
      <div style="color:var(--text2);font-size:14px;margin:4px 0;"><?= htmlspecialchars($profile['degree'] ?? 'Student') ?></div>
      <?php if ($profile && $profile['college']): ?>
        <div style="font-size:13px;color:var(--text2);">🎓 <?= htmlspecialchars($profile['college']) ?></div>
      <?php endif; ?>
      <?php if ($profile && $profile['city']): ?>
        <div style="font-size:13px;color:var(--text2);margin-top:4px;">📍 <?= htmlspecialchars($profile['city']) ?>, <?= htmlspecialchars($profile['state'] ?? '') ?></div>
      <?php endif; ?>

      <div class="separator"></div>

      <div style="display:flex;flex-direction:column;gap:9px;text-align:left;">
        <div style="font-size:13px;display:flex;align-items:center;gap:8px;word-break:break-all;"><span>📧</span><?= htmlspecialchars($user['email']) ?></div>
        <div style="font-size:13px;display:flex;align-items:center;gap:8px;"><span>📱</span><?= htmlspecialchars($user['phone']) ?></div>
        <?php if ($profile && $profile['linkedin']): ?><a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank" style="font-size:13px;display:flex;align-items:center;gap:8px;"><span>💼</span>LinkedIn</a><?php endif; ?>
        <?php if ($profile && $profile['github']):   ?><a href="<?= htmlspecialchars($profile['github']) ?>" target="_blank" style="font-size:13px;display:flex;align-items:center;gap:8px;"><span>🐙</span>GitHub</a><?php endif; ?>
        <?php if ($profile && $profile['portfolio']): ?><a href="<?= htmlspecialchars($profile['portfolio']) ?>" target="_blank" style="font-size:13px;display:flex;align-items:center;gap:8px;"><span>🌐</span>Portfolio</a><?php endif; ?>
      </div>

      <div class="separator"></div>
      <span class="badge badge-<?= $user['role'] === 'admin' ? 'danger' : 'accent' ?>">
        <?= $user['role'] === 'admin' ? '🛡️ Administrator' : '🎓 Student' ?>
      </span>
      <div style="margin-top:8px;font-size:12px;color:var(--text3);">Member since <?= formatDate($user['created_at'], 'M Y') ?></div>
    </div>

    <!-- Mini stats -->
    <div class="card">
      <?php foreach ([['⚡', 'Skills', $skillCount], ['📝', 'Tests', $testCount], ['🏆', 'Best Score', $bestScore . '%']] as [$ic, $lb, $val]): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
          <div style="font-size:13px;color:var(--text2);"><?= $ic ?> <?= $lb ?></div>
          <div style="font-size:16px;font-weight:700;"><?= $val ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- RIGHT: edit form -->
  <div class="card">
    <div class="section-title" style="margin-bottom:22px;">✏️ Edit Profile</div>
    <form method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Full Name *</label>
          <input class="form-control" type="text" name="name" required value="<?= htmlspecialchars($user['name']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Phone</label>
          <input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">College / University</label>
          <input class="form-control" type="text" name="college" value="<?= htmlspecialchars($profile['college'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Degree / Program</label>
          <input class="form-control" type="text" name="degree" value="<?= htmlspecialchars($profile['degree'] ?? '') ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Graduation Year</label>
          <select class="form-control" name="graduation_year">
            <?php for ($y = date('Y') + 3; $y >= 2015; $y--): ?>
              <option value="<?= $y ?>" <?= ($profile['graduation_year'] ?? '') == $y ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Experience</label>
          <select class="form-control" name="experience">
            <?php foreach (['Fresher', '0-1 years', '1-3 years', '3-5 years', '5+ years'] as $e): ?>
              <option value="<?= $e ?>" <?= ($profile['experience'] ?? 'Fresher') === $e ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Professional Bio</label>
        <textarea class="form-control" name="bio" rows="3"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
      </div>
      <div class="separator"></div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">City</label>
          <input class="form-control" type="text" name="city" value="<?= htmlspecialchars($profile['city'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">State</label>
          <input class="form-control" type="text" name="state" value="<?= htmlspecialchars($profile['state'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Country</label>
        <input class="form-control" type="text" name="country" value="<?= htmlspecialchars($profile['country'] ?? 'India') ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">LinkedIn URL</label>
          <input class="form-control" type="url" name="linkedin" value="<?= htmlspecialchars($profile['linkedin'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">GitHub URL</label>
          <input class="form-control" type="url" name="github" value="<?= htmlspecialchars($profile['github'] ?? '') ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Portfolio Website</label>
          <input class="form-control" type="url" name="portfolio" value="<?= htmlspecialchars($profile['portfolio'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Interests / Hobbies</label>
          <input class="form-control" type="text" name="interests" value="<?= htmlspecialchars($profile['interests'] ?? '') ?>">
        </div>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:10px;">
        <a href="dashboard.php" class="btn btn-outline">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Changes ✓</button>
      </div>
    </form>
  </div>
</div>

<style>
  @media(max-width:800px) {
    div[style*="grid-template-columns:280px"] {
      grid-template-columns: 1fr !important;
    }
  }
</style>
<?php include '../includes/footer.php'; ?>