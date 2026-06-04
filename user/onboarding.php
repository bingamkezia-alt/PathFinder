<?php
// ============================================================
// PathFinder – Multi-Step Onboarding
// File: user/onboarding.php
// ============================================================
require_once '../config/config.php';
requireLogin();

$uid     = (int)$_SESSION['user_id'];
$user    = currentUser();
$step    = (int)($_SESSION['onboard_step'] ?? 1);
$profile = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?', 'i', $uid);
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'step1') {
        $college = sanitize($_POST['college']  ?? '');
        $degree  = sanitize($_POST['degree']   ?? '');
        $grad_yr = (int)($_POST['graduation_year'] ?? date('Y'));
        $exp     = sanitize($_POST['experience'] ?? 'Fresher');
        $bio     = sanitize($_POST['bio'] ?? '');
        if (!$college || !$degree) { $error = 'College and degree are required.'; }
        else {
            if ($profile) {
                dbExecute('UPDATE user_profile SET college=?,degree=?,graduation_year=?,experience=?,bio=? WHERE user_id=?',
                    'ssissi', $college, $degree, $grad_yr, $exp, $bio, $uid);
            } else {
                dbInsert('INSERT INTO user_profile (user_id,college,degree,graduation_year,experience,bio) VALUES (?,?,?,?,?,?)',
                    'ississ', $uid, $college, $degree, $grad_yr, $exp, $bio);
            }
            $_SESSION['onboard_step'] = 2; $step = 2;
        }
    }

    if ($act === 'step2') {
        $city      = sanitize($_POST['city']      ?? '');
        $state     = sanitize($_POST['state']     ?? '');
        $country   = sanitize($_POST['country']   ?? 'India');
        $linkedin  = sanitize($_POST['linkedin']  ?? '');
        $github    = sanitize($_POST['github']    ?? '');
        $portfolio = sanitize($_POST['portfolio'] ?? '');
        $interests = sanitize($_POST['interests'] ?? '');
        dbExecute('UPDATE user_profile SET city=?,state=?,country=?,linkedin=?,github=?,portfolio=?,interests=? WHERE user_id=?',
            'sssssssi', $city, $state, $country, $linkedin, $github, $portfolio, $interests, $uid);
        $_SESSION['onboard_step'] = 3; $step = 3;
    }

    if ($act === 'step3') {
        $skills = $_POST['skills'] ?? [];
        $levels = $_POST['levels'] ?? [];
        $cats   = $_POST['cats']   ?? [];
        dbExecute('DELETE FROM user_skills WHERE user_id=?', 'i', $uid);
        foreach ($skills as $i => $sk) {
            $sk  = sanitize($sk);
            $lv  = sanitize($levels[$i] ?? 'Beginner');
            $cat = sanitize($cats[$i]   ?? '');
            if ($sk) dbInsert('INSERT INTO user_skills (user_id,skill_name,category,level) VALUES (?,?,?,?)', 'isss', $uid, $sk, $cat, $lv);
        }
        dbExecute('UPDATE users SET is_onboarded=1 WHERE id=?', 'i', $uid);
        unset($_SESSION['onboard_step']);
        addNotification($uid, '🎊 Profile complete! Take your first assessment now.', '🎊');
        redirect(APP_URL . '/user/dashboard.php');
    }
}

$profile = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?', 'i', $uid);
$pageTitle = 'Complete Your Profile';
$depth     = '../';
include '../includes/header.php';
?>

<div style="max-width:700px;margin:0 auto;">

  <!-- Steps tracker -->
  <div class="steps-track" style="margin-bottom:32px;">
    <?php
    $labels = ['Education','Location & Links','Skills'];
    for ($i = 1; $i <= 3; $i++):
      $cls = $i < $step ? 'done' : ($i === $step ? 'current' : '');
    ?>
      <div style="display:flex;flex-direction:column;align-items:center;gap:4px;">
        <div class="step-dot <?= $cls ?>"><?= $i < $step ? '✓' : $i ?></div>
        <div style="font-size:10px;color:var(--text3);white-space:nowrap;"><?= $labels[$i-1] ?></div>
      </div>
      <?php if ($i < 3): ?><div class="step-line <?= $i < $step ? 'done' : '' ?>" style="margin-bottom:18px;"></div><?php endif; ?>
    <?php endfor; ?>
  </div>

  <?php if ($error): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>

  <!-- ── STEP 1: Education ────────────────────────────────── -->
  <?php if ($step === 1): ?>
  <div class="card">
    <div class="section-header" style="margin-bottom:22px;">
      <div>
        <div class="section-title">🎓 Education Details</div>
        <div class="section-sub">Tell us about your academic background</div>
      </div>
      <span class="badge badge-primary">Step 1 of 3</span>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="step1">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">College / University *</label>
          <input class="form-control" type="text" name="college" placeholder="e.g. MIT Pune" required
                 value="<?= htmlspecialchars($profile['college'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Degree / Program *</label>
          <input class="form-control" type="text" name="degree" placeholder="e.g. MCA, B.Tech" required
                 value="<?= htmlspecialchars($profile['degree'] ?? '') ?>">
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
          <label class="form-label">Experience Level</label>
          <select class="form-control" name="experience">
            <?php foreach (['Fresher','0-1 years','1-3 years','3-5 years','5+ years'] as $e): ?>
            <option value="<?= $e ?>" <?= ($profile['experience'] ?? 'Fresher') === $e ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Professional Bio</label>
        <textarea class="form-control" name="bio" rows="3"
                  placeholder="A short intro about yourself, your goals and interests..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Continue →</button>
      </div>
    </form>
  </div>

  <!-- ── STEP 2: Location & Links ─────────────────────────── -->
  <?php elseif ($step === 2): ?>
  <div class="card">
    <div class="section-header" style="margin-bottom:22px;">
      <div>
        <div class="section-title">🌍 Location & Online Profiles</div>
        <div class="section-sub">Where are you based? Add your portfolio links.</div>
      </div>
      <span class="badge badge-primary">Step 2 of 3</span>
    </div>
    <form method="POST">
      <input type="hidden" name="action" value="step2">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">City</label>
          <input class="form-control" type="text" name="city" placeholder="e.g. Pune"
                 value="<?= htmlspecialchars($profile['city'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">State</label>
          <input class="form-control" type="text" name="state" placeholder="e.g. Maharashtra"
                 value="<?= htmlspecialchars($profile['state'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Country</label>
        <input class="form-control" type="text" name="country"
               value="<?= htmlspecialchars($profile['country'] ?? 'India') ?>">
      </div>
      <div class="separator"></div>
      <div class="form-group">
        <label class="form-label">💼 LinkedIn URL</label>
        <input class="form-control" type="url" name="linkedin" placeholder="https://linkedin.com/in/yourname"
               value="<?= htmlspecialchars($profile['linkedin'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">🐙 GitHub URL</label>
        <input class="form-control" type="url" name="github" placeholder="https://github.com/yourusername"
               value="<?= htmlspecialchars($profile['github'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">🌐 Portfolio Website</label>
        <input class="form-control" type="url" name="portfolio" placeholder="https://yoursite.com"
               value="<?= htmlspecialchars($profile['portfolio'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">🎯 Interests & Hobbies</label>
        <input class="form-control" type="text" name="interests"
               placeholder="e.g. AI, Open Source, Gaming, Reading"
               value="<?= htmlspecialchars($profile['interests'] ?? '') ?>">
      </div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="submit" class="btn btn-primary">Continue →</button>
      </div>
    </form>
  </div>

  <!-- ── STEP 3: Skills ───────────────────────────────────── -->
  <?php else: ?>
  <div class="card">
    <div class="section-header" style="margin-bottom:22px;">
      <div>
        <div class="section-title">⚡ Add Your Skills</div>
        <div class="section-sub">What technologies and tools do you know?</div>
      </div>
      <span class="badge badge-primary">Step 3 of 3</span>
    </div>

    <!-- Suggested skill chips -->
    <div style="margin-bottom:18px;">
      <div style="font-size:12px;color:var(--text3);font-weight:700;text-transform:uppercase;letter-spacing:.7px;margin-bottom:10px;">Click to add</div>
      <div style="display:flex;flex-wrap:wrap;gap:7px;" id="suggestions">
        <?php foreach (['PHP','MySQL','JavaScript','React','Python','Node.js','HTML/CSS','Java','Git','Figma','SQL','TensorFlow','Docker','AWS','MongoDB','TypeScript'] as $sug): ?>
        <span onclick="addSuggestedSkill('<?= $sug ?>')"
              class="skill-tag" style="cursor:pointer;" title="Click to add"><?= $sug ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="separator"></div>

    <!-- Skill rows -->
    <div id="skillRows"></div>
    <button type="button" onclick="addSkillRow()" class="btn btn-outline btn-sm" style="margin-bottom:20px;">+ Add Skill Row</button>

    <form method="POST" id="skillForm">
      <input type="hidden" name="action" value="step3">
      <div id="hiddenSkills"></div>
      <div style="display:flex;justify-content:flex-end;">
        <button type="button" onclick="submitSkills()" class="btn btn-accent btn-lg">Complete Setup 🎉</button>
      </div>
    </form>
  </div>

  <script>
  const levelOptions = ['Beginner','Intermediate','Advanced','Expert'];
  const categoryOptions = ['Web Development','Data Science','UI/UX Design','Database','Cloud/DevOps','Mobile','Soft Skills','Other'];

  function addSkillRow(name = '', level = 'Beginner', cat = '') {
    const wrap = document.getElementById('skillRows');
    const row  = document.createElement('div');
    row.className = 'skill-row';
    row.style.cssText = 'display:flex;gap:10px;margin-bottom:10px;align-items:center;';
    row.innerHTML = `
      <input class="form-control skill-name" type="text" placeholder="Skill name e.g. React"
             value="${name}" style="flex:2;">
      <select class="form-control skill-cat" style="flex:1.2;">
        ${categoryOptions.map(c => `<option value="${c}" ${c === cat ? 'selected' : ''}>${c}</option>`).join('')}
      </select>
      <select class="form-control skill-level" style="flex:1;">
        ${levelOptions.map(l => `<option value="${l}" ${l === level ? 'selected' : ''}>${l}</option>`).join('')}
      </select>
      <button type="button" onclick="this.closest('.skill-row').remove()"
              style="background:none;border:1px solid var(--border);color:var(--danger);border-radius:var(--radius);width:34px;height:34px;cursor:pointer;flex-shrink:0;font-size:16px;">✕</button>
    `;
    wrap.appendChild(row);
  }

  function addSuggestedSkill(name) {
    addSkillRow(name);
    // Visual feedback
    [...document.querySelectorAll('#suggestions .skill-tag')].find(s => s.textContent === name)?.style.setProperty('opacity','.4');
  }

  function submitSkills() {
    const hidden = document.getElementById('hiddenSkills');
    hidden.innerHTML = '';
    document.querySelectorAll('.skill-row').forEach(row => {
      const name = row.querySelector('.skill-name')?.value.trim();
      const cat  = row.querySelector('.skill-cat')?.value || '';
      const lev  = row.querySelector('.skill-level')?.value || 'Beginner';
      if (name) {
        hidden.innerHTML += `<input type="hidden" name="skills[]" value="${name}">`;
        hidden.innerHTML += `<input type="hidden" name="cats[]"   value="${cat}">`;
        hidden.innerHTML += `<input type="hidden" name="levels[]" value="${lev}">`;
      }
    });
    document.getElementById('skillForm').submit();
  }

  // Pre-populate 5 common rows
  document.addEventListener('DOMContentLoaded', () => {
    [['PHP','Web Development','Intermediate'],['MySQL','Database','Intermediate'],
     ['JavaScript','Web Development','Beginner'],['HTML/CSS','Web Development','Advanced'],
     ['Python','Data Science','Beginner']].forEach(([n,c,l]) => addSkillRow(n,l,c));
  });
  </script>
  <?php endif; ?>

</div><!-- /max-width -->
<?php include '../includes/footer.php'; ?>
