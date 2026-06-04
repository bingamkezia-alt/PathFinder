<?php
// ============================================================
// PathFinder – All Results History
// File: assessment/result.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];

$results = dbFetchAll(
    'SELECT r.*, c.name AS cat_name, c.icon AS cat_icon
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.user_id=? ORDER BY r.created_at DESC', 'i', $uid
);
$catStats = dbFetchAll(
    'SELECT c.name, c.icon, COUNT(r.id) AS tries, AVG(r.score) AS avg, MAX(r.score) AS best
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.user_id=? GROUP BY c.id', 'i', $uid
);

$totalTests = count($results);
$avgScore   = $totalTests ? round(array_sum(array_column($results,'score'))/$totalTests,1) : 0;
$bestScore  = $totalTests ? round(max(array_column($results,'score')),1) : 0;

$pageTitle = 'My Results';
$depth     = '../';
include '../includes/header.php';
?>

<div class="grid-3" style="margin-bottom:24px;">
  <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-label">Tests Taken</div><div class="stat-value"><?= $totalTests ?></div></div>
  <div class="stat-card"><div class="stat-icon">📊</div><div class="stat-label">Average Score</div><div class="stat-value" style="color:<?= percentColor($avgScore) ?>"><?= $avgScore ?>%</div></div>
  <div class="stat-card"><div class="stat-icon">🏆</div><div class="stat-label">Best Score</div><div class="stat-value" style="color:var(--success)"><?= $bestScore ?>%</div></div>
</div>

<?php if (!empty($catStats)): ?>
<div class="card" style="margin-bottom:24px;">
  <div class="section-title" style="margin-bottom:16px;">📊 Performance by Category</div>
  <div style="position:relative;height:220px;"><canvas id="catBarChart"></canvas></div>
</div>
<div class="grid-2" style="margin-bottom:24px;">
  <?php foreach ($catStats as $cs): ?>
  <div class="card">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
      <div style="font-size:28px;"><?= $cs['icon'] ?></div>
      <div style="flex:1;">
        <div style="font-weight:700;font-size:15px;"><?= htmlspecialchars($cs['name']) ?></div>
        <div style="font-size:12px;color:var(--text2);"><?= $cs['tries'] ?> attempt<?= $cs['tries']>1?'s':'' ?></div>
      </div>
      <div style="font-size:22px;font-weight:800;color:<?= percentColor((float)$cs['best']) ?>"><?= round($cs['best']) ?>%</div>
    </div>
    <div class="progress-labels"><span>Avg: <?= round($cs['avg']) ?>%</span><span>Best: <?= round($cs['best']) ?>%</span></div>
    <div class="progress"><div class="progress-bar" data-width="<?= round($cs['avg']) ?>" style="width:0;"></div></div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="card">
  <div class="section-header">
    <div><div class="section-title">📋 All Attempts</div><div class="section-sub"><?= $totalTests ?> total</div></div>
    <a href="../assessment/index.php" class="btn btn-primary btn-sm">+ New Test</a>
  </div>
  <?php if ($results): ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>#</th><th>Category</th><th>Score</th><th>Correct</th><th>Time</th><th>Career Match</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($results as $i => $r): $m=floor($r['time_taken']/60); $s=$r['time_taken']%60; ?>
        <tr>
          <td style="color:var(--text2);"><?= $i+1 ?></td>
          <td><div style="display:flex;align-items:center;gap:8px;"><span style="font-size:18px;"><?= $r['cat_icon'] ?></span><strong><?= htmlspecialchars($r['cat_name']) ?></strong></div></td>
          <td><span style="font-size:16px;font-weight:800;color:<?= percentColor((float)$r['score']) ?>"><?= round($r['score']) ?>%</span></td>
          <td><span class="badge badge-success"><?= $r['correct_answers'] ?>/<?= $r['total_questions'] ?></span></td>
          <td style="color:var(--text2);"><?= $m ?>m <?= $s ?>s</td>
          <td><?php if($r['career_match']): ?><span class="badge badge-primary" style="font-size:11px;">🎯 <?= htmlspecialchars($r['career_match']) ?></span><?php else: ?>—<?php endif; ?></td>
          <td style="font-size:12px;color:var(--text2);"><?= formatDate($r['created_at'],'d M Y') ?></td>
          <td><a href="result_detail.php?rid=<?= $r['id'] ?>" class="btn btn-outline btn-sm">View →</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div style="text-align:center;padding:60px 0;color:var(--text2);">
    <div style="font-size:52px;margin-bottom:14px;">📝</div>
    <div style="font-size:18px;font-weight:600;margin-bottom:8px;">No tests taken yet</div>
    <a href="../assessment/index.php" class="btn btn-primary">Take Assessment →</a>
  </div>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  animateProgressBars();
  <?php if (!empty($catStats)): ?>
  applyChartDefaults();
  const d = <?= json_encode(array_values($catStats)) ?>;
  new Chart(document.getElementById('catBarChart'),{
    type:'bar',
    data:{ labels:d.map(x=>x.name),
      datasets:[
        { label:'Avg %', data:d.map(x=>+parseFloat(x.avg).toFixed(1)), backgroundColor:'rgba(108,99,255,.75)', borderRadius:8, borderSkipped:false },
        { label:'Best %',data:d.map(x=>+parseFloat(x.best).toFixed(1)),backgroundColor:'rgba(0,212,170,.65)',  borderRadius:8, borderSkipped:false }
      ]
    },
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ position:'top', labels:{ boxWidth:12, padding:16 } } },
      scales:{ y:{ min:0, max:100, grid:{ color:'rgba(255,255,255,.05)' } }, x:{ grid:{ display:false } } }
    }
  });
  <?php endif; ?>
});
</script>
<?php include '../includes/footer.php'; ?>
