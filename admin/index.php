<?php
// ============================================================
// PathFinder – Admin Dashboard
// File: admin/index.php
// ============================================================
require_once '../config/config.php';
requireAdmin();

// Platform stats
$totalUsers   = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM users WHERE role='user'")['c'] ?? 0);
$verifiedU    = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM users WHERE role='user' AND is_verified=1")['c'] ?? 0);
$totalTests   = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM results")['c'] ?? 0);
$totalQ       = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM questions")['c'] ?? 0);
$avgScore     = (float)(dbFetchOne("SELECT COALESCE(AVG(score),0) AS a FROM results")['a'] ?? 0);
$totalSkills  = (int)(dbFetchOne("SELECT COUNT(*) AS c FROM user_skills")['c'] ?? 0);

// Category performance
$catStats = dbFetchAll(
    "SELECT c.name, c.icon, COUNT(r.id) AS attempts, COALESCE(AVG(r.score),0) AS avg_score
     FROM categories c LEFT JOIN results r ON r.category_id=c.id
     GROUP BY c.id ORDER BY c.id"
);

// Score distribution
$dist = [
    '90–100' => (int)(dbFetchOne("SELECT COUNT(*) AS c FROM results WHERE score>=90")['c']??0),
    '70–89'  => (int)(dbFetchOne("SELECT COUNT(*) AS c FROM results WHERE score>=70 AND score<90")['c']??0),
    '50–69'  => (int)(dbFetchOne("SELECT COUNT(*) AS c FROM results WHERE score>=50 AND score<70")['c']??0),
    '<50'    => (int)(dbFetchOne("SELECT COUNT(*) AS c FROM results WHERE score<50")['c']??0),
];

// Recent users
$recentUsers   = dbFetchAll("SELECT * FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 7");

// Recent results
$recentResults = dbFetchAll(
    "SELECT r.*, u.name AS uname, c.name AS cname
     FROM results r JOIN users u ON r.user_id=u.id JOIN categories c ON r.category_id=c.id
     ORDER BY r.created_at DESC LIMIT 8"
);

$pageTitle = 'Admin Dashboard';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Admin Banner -->
<div style="background:linear-gradient(135deg,#ff4757,#ff6b81,#ffa726);border-radius:var(--radius2);padding:24px 32px;margin-bottom:24px;position:relative;overflow:hidden;">
  <div style="position:absolute;right:-10px;top:-10px;font-size:110px;opacity:.07;line-height:1;">🛡️</div>
  <div style="font-size:20px;font-weight:800;color:#fff;">🧑‍💼 Admin Control Panel</div>
  <div style="color:rgba(255,255,255,.85);margin-top:4px;font-size:14px;">Manage users, questions, results and view platform analytics</div>
  <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap;">
    <a href="users.php"     class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);">👥 Users</a>
    <a href="questions.php" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);">❓ Questions</a>
    <a href="results.php"   class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.35);">📊 Results</a>
  </div>
</div>

<!-- Stat Cards -->
<div class="grid-4" style="margin-bottom:24px;">
  <div class="stat-card"><div class="stat-icon">👥</div><div class="stat-label">Total Users</div><div class="stat-value"><?= $totalUsers ?></div><div class="stat-trend"><?= $verifiedU ?> verified</div></div>
  <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-label">Tests Taken</div><div class="stat-value"><?= $totalTests ?></div><div class="stat-trend">Avg: <?= round($avgScore) ?>%</div></div>
  <div class="stat-card"><div class="stat-icon">❓</div><div class="stat-label">Questions</div><div class="stat-value"><?= $totalQ ?></div><div class="stat-trend">4 categories</div></div>
  <div class="stat-card"><div class="stat-icon">⚡</div><div class="stat-label">Skills Added</div><div class="stat-value"><?= $totalSkills ?></div><div class="stat-trend">Across all users</div></div>
</div>

<!-- Charts -->
<div class="grid-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="section-title" style="margin-bottom:16px;">📊 Tests per Category</div>
    <div style="position:relative;height:220px;"><canvas id="catChart"></canvas></div>
  </div>
  <div class="card">
    <div class="section-title" style="margin-bottom:16px;">📈 Score Distribution</div>
    <div style="position:relative;height:220px;"><canvas id="distChart"></canvas></div>
  </div>
</div>

<!-- Users + Results -->
<div class="grid-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="section-header">
      <div class="section-title">👥 Recent Users</div>
      <a href="users.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <?php foreach ($recentUsers as $u): ?>
    <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--border);">
      <div class="avatar" style="width:34px;height:34px;font-size:12px;"><?= avatarInitials($u['name']) ?></div>
      <div style="flex:1;min-width:0;">
        <div style="font-size:13.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($u['name']) ?></div>
        <div style="font-size:12px;color:var(--text2);"><?= htmlspecialchars($u['email']) ?></div>
      </div>
      <span class="badge badge-<?= $u['is_verified']?'success':'warn' ?>"><?= $u['is_verified']?'Active':'Pending' ?></span>
    </div>
    <?php endforeach; ?>
    <?php if (empty($recentUsers)): ?><div style="text-align:center;padding:24px;color:var(--text2);">No users yet.</div><?php endif; ?>
  </div>

  <div class="card">
    <div class="section-header">
      <div class="section-title">📝 Recent Results</div>
      <a href="results.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <?php foreach ($recentResults as $r): ?>
    <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--border);">
      <div style="flex:1;min-width:0;">
        <div style="font-size:13px;font-weight:600;"><?= htmlspecialchars($r['uname']) ?></div>
        <div style="font-size:12px;color:var(--text2);"><?= htmlspecialchars($r['cname']) ?> · <?= formatDate($r['created_at'],'d M') ?></div>
      </div>
      <div style="font-size:16px;font-weight:800;color:<?= percentColor((float)$r['score']) ?>;flex-shrink:0;"><?= round($r['score']) ?>%</div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($recentResults)): ?><div style="text-align:center;padding:24px;color:var(--text2);">No results yet.</div><?php endif; ?>
  </div>
</div>

<!-- Category Table -->
<div class="card">
  <div class="section-title" style="margin-bottom:18px;">📋 Category Performance Summary</div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Category</th><th>Attempts</th><th>Avg Score</th><th>Performance Bar</th></tr></thead>
      <tbody>
        <?php foreach ($catStats as $cs): ?>
        <tr>
          <td><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:18px;"><?= $cs['icon'] ?></span><strong><?= htmlspecialchars($cs['name']) ?></strong></div></td>
          <td><?= $cs['attempts'] ?></td>
          <td style="font-weight:700;color:<?= percentColor((float)$cs['avg_score']) ?>"><?= round($cs['avg_score']) ?>%</td>
          <td style="min-width:140px;"><div class="progress"><div class="progress-bar" data-width="<?= round($cs['avg_score']) ?>" style="width:0;"></div></div></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  animateProgressBars();
  applyChartDefaults();

  const cats = <?= json_encode(array_values($catStats)) ?>;
  new Chart(document.getElementById('catChart'),{
    type:'bar',
    data:{ labels:cats.map(d=>d.name),
      datasets:[{ label:'Attempts', data:cats.map(d=>parseInt(d.attempts)),
        backgroundColor:['rgba(108,99,255,.75)','rgba(0,212,170,.75)','rgba(255,167,38,.75)','rgba(255,71,87,.75)'],
        borderRadius:8, borderSkipped:false }]
    },
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ display:false } },
      scales:{ y:{ grid:{ color:'rgba(255,255,255,.05)' } }, x:{ grid:{ display:false } } }
    }
  });

  const dist = <?= json_encode($dist) ?>;
  new Chart(document.getElementById('distChart'),{
    type:'doughnut',
    data:{
      labels: Object.keys(dist),
      datasets:[{ data:Object.values(dist),
        backgroundColor:['rgba(76,175,80,.8)','rgba(108,99,255,.8)','rgba(255,167,38,.8)','rgba(255,71,87,.8)'],
        borderWidth:0, hoverOffset:6 }]
    },
    options:{ responsive:true, maintainAspectRatio:false, cutout:'65%',
      plugins:{ legend:{ position:'right', labels:{ boxWidth:10, padding:12, font:{ size:11 } } } }
    }
  });
});
</script>

<?php include '../includes/footer.php'; ?>
