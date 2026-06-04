<?php
// ============================================================
// PathFinder – Skills Management
// File: user/skills.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    if ($act === 'add') {
        $skill = sanitize($_POST['skill_name'] ?? '');
        $cat   = sanitize($_POST['category']   ?? '');
        $level = sanitize($_POST['level']       ?? 'Beginner');
        if (!$skill) { $error = 'Skill name is required.'; }
        else {
            $exists = dbFetchOne('SELECT id FROM user_skills WHERE user_id=? AND skill_name=?', 'is', $uid, $skill);
            if ($exists) { $error = "\"$skill\" is already in your list."; }
            else { dbInsert('INSERT INTO user_skills (user_id,skill_name,category,level) VALUES (?,?,?,?)', 'isss', $uid, $skill, $cat, $level); $success = "✅ \"$skill\" added!"; }
        }
    }
    if ($act === 'delete') {
        $sid = (int)($_POST['skill_id'] ?? 0);
        if ($sid) { dbExecute('DELETE FROM user_skills WHERE id=? AND user_id=?', 'ii', $sid, $uid); $success = '✅ Skill removed.'; }
    }
    if ($act === 'update_level') {
        $sid   = (int)($_POST['skill_id'] ?? 0);
        $level = sanitize($_POST['level'] ?? 'Beginner');
        if ($sid) { dbExecute('UPDATE user_skills SET level=? WHERE id=? AND user_id=?', 'sii', $level, $sid, $uid); $success = '✅ Level updated.'; }
    }
}

$skills    = dbFetchAll('SELECT * FROM user_skills WHERE user_id=? ORDER BY created_at DESC', 'i', $uid);
$levelMap  = ['Beginner'=>25,'Intermediate'=>55,'Advanced'=>80,'Expert'=>100];
$catGroups = [];
foreach ($skills as $sk) { $catGroups[$sk['category'] ?: 'General'][] = $sk; }
$levelCounts = array_count_values(array_column($skills, 'level'));

$suggested = ['PHP','MySQL','JavaScript','React','Python','Node.js','HTML/CSS','Java','C++','Git','Docker',
              'AWS','Figma','TensorFlow','SQL','TypeScript','MongoDB','Vue.js','Linux','REST API'];

$pageTitle = 'My Skills';
$depth     = '../';
include '../includes/header.php';
?>

<?php if ($error):   echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
<?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>

<div style="display:grid;grid-template-columns:1fr 330px;gap:24px;align-items:start;">

  <!-- LEFT: skill list -->
  <div>
    <div class="card" style="margin-bottom:16px;">
      <div class="section-header">
        <div>
          <div class="section-title">⚡ My Skill Portfolio</div>
          <div class="section-sub"><?= count($skills) ?> skills · Grouped by category</div>
        </div>
      </div>

      <?php if ($skills): ?>
        <?php foreach ($catGroups as $cat => $catSkills): ?>
        <div style="margin-bottom:20px;">
          <div style="font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.9px;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--border);"><?= htmlspecialchars($cat) ?></div>
          <?php foreach ($catSkills as $sk):
            $pct = $levelMap[$sk['level']] ?? 25;
            $color = ['Beginner'=>'var(--warn)','Intermediate'=>'var(--primary2)','Advanced'=>'var(--accent)','Expert'=>'var(--success)'][$sk['level']] ?? 'var(--primary2)';
          ?>
          <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;border:1px solid var(--border);border-radius:var(--radius);margin-bottom:8px;background:var(--glass);transition:var(--trans);"
               onmouseover="this.style.borderColor='var(--border2)'" onmouseout="this.style.borderColor='var(--border)'">
            <div style="width:40px;height:40px;border-radius:10px;background:var(--p-alpha);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">⚡</div>
            <div style="flex:1;min-width:0;">
              <div style="font-size:14px;font-weight:600;"><?= htmlspecialchars($sk['skill_name']) ?></div>
              <div style="height:4px;background:var(--bg3);border-radius:2px;margin-top:6px;overflow:hidden;">
                <div style="height:100%;width:<?= $pct ?>%;background:<?= $color ?>;border-radius:2px;transition:width .6s ease;"></div>
              </div>
            </div>
            <form method="POST" style="display:flex;gap:6px;align-items:center;flex-shrink:0;">
              <input type="hidden" name="action"   value="update_level">
              <input type="hidden" name="skill_id" value="<?= $sk['id'] ?>">
              <select class="form-control" name="level" onchange="this.form.submit()"
                      style="padding:5px 8px;font-size:12px;width:auto;min-width:110px;">
                <?php foreach (['Beginner','Intermediate','Advanced','Expert'] as $l): ?>
                <option value="<?= $l ?>" <?= $sk['level'] === $l ? 'selected' : '' ?>><?= $l ?></option>
                <?php endforeach; ?>
              </select>
            </form>
            <form method="POST" onsubmit="return confirm('Remove this skill?')">
              <input type="hidden" name="action"   value="delete">
              <input type="hidden" name="skill_id" value="<?= $sk['id'] ?>">
              <button type="submit" style="background:none;border:1px solid var(--border);color:var(--danger);border-radius:var(--radius);padding:5px 10px;cursor:pointer;font-size:13px;">✕</button>
            </form>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
      <div style="text-align:center;padding:48px 0;color:var(--text2);">
        <div style="font-size:52px;margin-bottom:12px;">⚡</div>
        <div style="font-size:18px;font-weight:600;margin-bottom:6px;">No skills yet!</div>
        <div style="font-size:14px;">Use the panel on the right to add your skills.</div>
      </div>
      <?php endif; ?>
    </div>

    <!-- Pie chart -->
    <?php if (count($skills) >= 2): ?>
    <div class="card">
      <div class="section-title" style="margin-bottom:16px;">📊 Skills by Proficiency Level</div>
      <div style="position:relative;height:200px;">
        <canvas id="skillPie"></canvas>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <!-- RIGHT: add form + suggestions -->
  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card">
      <div class="section-title" style="margin-bottom:16px;">➕ Add New Skill</div>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-group">
          <label class="form-label">Skill Name *</label>
          <input class="form-control" id="skillNameInput" type="text" name="skill_name"
                 placeholder="e.g. React, Python, Figma" required>
        </div>
        <div class="form-group">
          <label class="form-label">Category</label>
          <select class="form-control" name="category">
            <option value="">Select category</option>
            <?php foreach (['Web Development','Data Science','UI/UX Design','Database','Cloud / DevOps','Mobile Development','Soft Skills','Other'] as $c): ?>
            <option value="<?= $c ?>"><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Proficiency Level</label>
          <select class="form-control" name="level">
            <?php foreach (['Beginner','Intermediate','Advanced','Expert'] as $l): ?>
            <option><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Add Skill →</button>
      </form>
    </div>

    <div class="card">
      <div class="section-title" style="margin-bottom:12px;">💡 Popular Skills</div>
      <div style="display:flex;flex-wrap:wrap;gap:7px;">
        <?php foreach ($suggested as $sug): ?>
        <span onclick="document.getElementById('skillNameInput').value='<?= addslashes($sug) ?>';document.getElementById('skillNameInput').focus();"
              class="skill-tag" style="cursor:pointer;" title="Click to fill"><?= $sug ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<style>
@media(max-width:800px){
  div[style*="grid-template-columns:1fr 330px"] { grid-template-columns:1fr !important; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  applyChartDefaults();
  <?php if (count($skills) >= 2): ?>
  const counts = <?= json_encode($levelCounts) ?>;
  const labels = Object.keys(counts).filter(k => counts[k] > 0);
  const data   = labels.map(k => counts[k]);
  new Chart(document.getElementById('skillPie'), {
    type: 'doughnut',
    data: {
      labels,
      datasets: [{
        data,
        backgroundColor: ['rgba(255,167,38,.8)','rgba(108,99,255,.8)','rgba(0,212,170,.8)','rgba(76,175,80,.8)'],
        borderWidth: 0, hoverOffset: 6
      }]
    },
    options: { responsive:true, maintainAspectRatio:false, cutout:'70%', plugins:{ legend:{ position:'right', labels:{ boxWidth:12, padding:14 } } } }
  });
  <?php endif; ?>
});
</script>

<?php include '../includes/footer.php'; ?>
