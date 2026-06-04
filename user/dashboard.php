<?php
// ============================================================
// PathFinder – User Dashboard
// File: user/dashboard.php
// ============================================================
require_once '../config/config.php';
requireLogin();

$uid     = (int)$_SESSION['user_id'];
$user    = currentUser();
$profile = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?', 'i', $uid);

// Stats
$skillCount = (int)(dbFetchOne('SELECT COUNT(*) AS c FROM user_skills WHERE user_id=?', 'i', $uid)['c'] ?? 0);
$testCount  = (int)(dbFetchOne('SELECT COUNT(*) AS c FROM results WHERE user_id=?',     'i', $uid)['c'] ?? 0);
$avgScore   = (float)(dbFetchOne('SELECT COALESCE(AVG(score),0) AS a FROM results WHERE user_id=?', 'i', $uid)['a'] ?? 0);
$bestCareer = dbFetchOne('SELECT career_match FROM results WHERE user_id=? AND career_match IS NOT NULL ORDER BY score DESC LIMIT 1', 'i', $uid);
$bestCareer = $bestCareer['career_match'] ?? 'Not yet assessed';

// Chart – scores per category
$catScores = dbFetchAll(
    'SELECT c.name, c.icon, ROUND(AVG(r.score),1) AS avg_score, COUNT(r.id) AS attempts
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.user_id=? GROUP BY c.id ORDER BY c.id',
    'i', $uid
);

// Recent results
$recentResults = dbFetchAll(
    'SELECT r.*, c.name AS cat_name, c.icon AS cat_icon
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 5',
    'i', $uid
);

// Skills
$skills = dbFetchAll('SELECT * FROM user_skills WHERE user_id=? ORDER BY created_at DESC LIMIT 10', 'i', $uid);

$pageTitle = 'Dashboard';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,var(--primary),#8b7cf8 50%,var(--accent));border-radius:var(--radius2);padding:28px 32px;margin-bottom:24px;position:relative;overflow:hidden;">
  <div style="position:absolute;right:-20px;top:-20px;font-size:130px;opacity:.07;line-height:1;">🧭</div>
  <div style="font-size:22px;font-weight:800;color:#fff;">
    Hey <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?>! 👋
  </div>
  <div style="color:rgba(255,255,255,.82);margin-top:6px;font-size:14px;">
    <?php if ($profile && $profile['degree']): ?>
      <?= htmlspecialchars($profile['degree']) ?> Student
      <?= $profile['college'] ? ' @ ' . htmlspecialchars($profile['college']) : '' ?>
    <?php else: ?>
      Welcome to PathFinder — complete your profile to get personalized recommendations!
    <?php endif; ?>
  </div>
  <?php if (!$profile || !$profile['college']): ?>
  <a href="onboarding.php" class="btn btn-sm" style="margin-top:14px;background:#fff;color:var(--primary);font-weight:700;">Complete Profile →</a>
  <?php elseif ($testCount === 0): ?>
  <a href="../assessment/index.php" class="btn btn-sm" style="margin-top:14px;background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.4);">📝 Take First Assessment →</a>
  <?php endif; ?>
</div>

<!-- Stat Cards -->
<div class="grid-4" style="margin-bottom:24px;">
  <div class="stat-card">
    <div class="stat-icon">⚡</div>
    <div class="stat-label">Skills Added</div>
    <div class="stat-value"><?= $skillCount ?></div>
    <div class="stat-trend">📈 Keep growing!</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📝</div>
    <div class="stat-label">Tests Taken</div>
    <div class="stat-value"><?= $testCount ?></div>
    <div class="stat-trend">🎯 Stay consistent</div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">📊</div>
    <div class="stat-label">Average Score</div>
    <div class="stat-value" style="color:<?= percentColor($avgScore) ?>"><?= round($avgScore, 1) ?>%</div>
    <div class="stat-trend <?= $avgScore < 60 ? 'down' : '' ?>"><?= $avgScore >= 70 ? '✅ Above average' : ($avgScore >= 50 ? '💪 Keep improving' : '⚠️ Needs work') ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon">🎯</div>
    <div class="stat-label">Career Match</div>
    <div class="stat-value" style="font-size:15px;font-weight:700;line-height:1.2;"><?= htmlspecialchars($bestCareer) ?></div>
    <div class="stat-trend">🚀 Best match</div>
  </div>
</div>

<!-- Charts Row -->
<div class="grid-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="section-header">
      <div>
        <div class="section-title">📊 Performance by Category</div>
        <div class="section-sub">Average score per assessment track</div>
      </div>
    </div>
    <div style="position:relative;height:220px;">
      <canvas id="barChart"></canvas>
    </div>
  </div>

  <div class="card">
    <div class="section-header">
      <div>
        <div class="section-title">🕸️ Skill Radar</div>
        <div class="section-sub">Multi-dimension competency view</div>
      </div>
    </div>
    <div style="position:relative;height:220px;">
      <canvas id="radarChart"></canvas>
    </div>
  </div>
</div>

<!-- Skills + Recent Tests -->
<div class="grid-2" style="margin-bottom:24px;">
  <!-- My Skills -->
  <div class="card">
    <div class="section-header">
      <div class="section-title">⚡ My Skills</div>
      <a href="skills.php" class="btn btn-outline btn-sm">Manage →</a>
    </div>
    <?php if ($skills): ?>
      <div class="skills-wrap">
        <?php foreach ($skills as $sk): ?>
        <span class="skill-tag">
          <?= htmlspecialchars($sk['skill_name']) ?>
          <span class="badge badge-gray" style="font-size:10px;padding:1px 6px;margin-left:2px;"><?= $sk['level'] ?></span>
        </span>
        <?php endforeach; ?>
        <?php if ($skillCount > 10): ?><span style="font-size:12px;color:var(--text3);">+<?= $skillCount - 10 ?> more</span><?php endif; ?>
      </div>
    <?php else: ?>
      <div style="text-align:center;padding:30px 0;color:var(--text2);">
        <div style="font-size:40px;margin-bottom:10px;">⚡</div>
        <div>No skills yet. <a href="skills.php">Add your skills →</a></div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Recent Tests -->
  <div class="card">
    <div class="section-header">
      <div class="section-title">📝 Recent Tests</div>
      <a href="../assessment/result.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <?php if ($recentResults): ?>
      <?php foreach ($recentResults as $r): ?>
      <div class="skill-gap-item">
        <div class="gap-icon"><?= $r['cat_icon'] ?></div>
        <div class="gap-info">
          <div class="gap-name"><?= htmlspecialchars($r['cat_name']) ?></div>
          <div class="gap-have">
            <?= $r['correct_answers'] ?>/<?= $r['total_questions'] ?> correct &nbsp;·&nbsp;
            <?= formatDate($r['created_at'], 'd M Y') ?>
          </div>
        </div>
        <a href="../assessment/result_detail.php?rid=<?= $r['id'] ?>"
           style="font-size:16px;font-weight:800;color:<?= percentColor((float)$r['score']) ?>;text-decoration:none;">
          <?= round($r['score']) ?>%
        </a>
      </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div style="text-align:center;padding:30px 0;color:var(--text2);">
        <div style="font-size:40px;margin-bottom:10px;">📝</div>
        <div>No tests yet. <a href="../assessment/index.php">Take one →</a></div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Quick Actions -->
<div class="card">
  <div class="section-title" style="margin-bottom:16px;">⚡ Quick Actions</div>
  <div style="display:flex;flex-wrap:wrap;gap:10px;">
    <a href="../assessment/index.php"         class="btn btn-primary">📝 Take Assessment</a>
    <a href="../career/recommendation.php"    class="btn btn-accent">🎯 Career Match</a>
    <a href="../career/skill_gap.php"         class="btn btn-outline">📉 Skill Gap</a>
    <a href="../career/roadmap.php"           class="btn btn-outline">🛤️ Roadmap</a>
    <a href="../cv_builder/index.php"         class="btn btn-outline">📄 Build CV</a>
    <a href="../chatbot/index.php"            class="btn btn-outline">🤖 Ask PathBot</a>
    <a href="skills.php"                      class="btn btn-outline">⚡ Manage Skills</a>
    <a href="profile.php"                     class="btn btn-outline">👤 Edit Profile</a>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  applyChartDefaults();

  const catData   = <?= json_encode(array_values($catScores)) ?>;
  const catLabels = catData.length ? catData.map(d => d.name) : ['Dev','Data Sci','Design','Aptitude'];
  const catScoresArr = catData.length ? catData.map(d => parseFloat(d.avg_score)) : [0,0,0,0];
  const bgColors  = ['rgba(108,99,255,.75)','rgba(0,212,170,.75)','rgba(255,167,38,.75)','rgba(255,71,87,.75)'];

  // Bar chart
  new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
      labels: catLabels,
      datasets: [{ label:'Avg Score (%)', data:catScoresArr, backgroundColor:bgColors, borderRadius:8, borderSkipped:false }]
    },
    options: {
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ display:false } },
      scales:{
        y:{ min:0, max:100, grid:{ color:'rgba(255,255,255,.05)' } },
        x:{ grid:{ display:false } }
      }
    }
  });

  // Radar chart
  const radarLabels = ['Development','Data Science','Design','Aptitude','Problem Solving'];
  const radarData   = catData.length
    ? radarLabels.map((l, i) => {
        const match = catData.find(d => d.name.toLowerCase().includes(l.toLowerCase().split(' ')[0]));
        return match ? parseFloat(match.avg_score) : (20 + i * 5);
      })
    : [30, 20, 15, 40, 25];

  new Chart(document.getElementById('radarChart'), {
    type:'radar',
    data:{
      labels: radarLabels,
      datasets:[{
        label:'Competency', data:radarData,
        borderColor:'#6c63ff', backgroundColor:'rgba(108,99,255,.15)',
        pointBackgroundColor:'#6c63ff', pointBorderColor:'#fff', pointHoverRadius:6
      }]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ display:false } },
      scales:{ r:{ min:0, max:100, grid:{ color:'rgba(255,255,255,.07)' }, angleLines:{ color:'rgba(255,255,255,.07)' }, ticks:{ display:false }, pointLabels:{ font:{ size:12 } } } }
    }
  });
});
</script>

<?php include '../includes/footer.php'; ?>
