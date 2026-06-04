<?php
// ============================================================
// PathFinder – Assessment Home
// File: assessment/index.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid        = (int)$_SESSION['user_id'];
$categories = dbFetchAll('SELECT c.*, COUNT(q.id) AS q_count FROM categories c LEFT JOIN questions q ON q.category_id=c.id GROUP BY c.id ORDER BY c.id');
$attempts   = dbFetchAll('SELECT category_id, MAX(score) AS best, COUNT(*) AS tries, MAX(created_at) AS last FROM results WHERE user_id=? GROUP BY category_id', 'i', $uid);
$attMap     = [];
foreach ($attempts as $a) $attMap[$a['category_id']] = $a;

$pageTitle = 'Take Assessment';
$depth     = '../';
include '../includes/header.php';
?>
<div class="section-header">
  <div><div class="section-title">📝 Choose Your Assessment</div>
  <div class="section-sub">Select a category · 10 questions · 15 minutes · Instant scoring</div></div>
</div>

<div class="glass-card" style="margin-bottom:24px;display:flex;gap:20px;flex-wrap:wrap;align-items:center;">
  <div style="font-size:40px;">📋</div>
  <div style="flex:1;">
    <div style="font-weight:700;font-size:16px;margin-bottom:8px;">Assessment Rules</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:8px;font-size:13px;color:var(--text2);">
      <div>⏱️ 15 minutes per test</div><div>❓ 10 MCQ questions</div>
      <div>✅ Instant score &amp; feedback</div><div>📊 Results saved permanently</div>
      <div>🔄 Retake anytime</div><div>🎯 Career match auto-assigned</div>
    </div>
  </div>
</div>

<div class="grid-2">
  <?php
  $colors = ['#6c63ff','#00d4aa','#ffa726','#ff4757'];
  foreach ($categories as $i => $cat):
    $a     = $attMap[$cat['id']] ?? null;
    $color = $colors[$i] ?? '#6c63ff';
  ?>
  <div class="card" style="border-top:3px solid <?= $color ?>;">
    <div style="display:flex;gap:16px;">
      <div style="width:56px;height:56px;border-radius:14px;background:<?= $color ?>22;display:flex;align-items:center;justify-content:center;font-size:28px;flex-shrink:0;"><?= $cat['icon'] ?></div>
      <div style="flex:1;">
        <div style="font-size:18px;font-weight:700;"><?= htmlspecialchars($cat['name']) ?></div>
        <div style="font-size:13px;color:var(--text2);margin:4px 0 12px;"><?= htmlspecialchars($cat['description']) ?></div>
        <div style="display:flex;gap:14px;font-size:12px;color:var(--text2);margin-bottom:14px;">
          <span>❓ <?= $cat['q_count'] ?> questions</span>
          <span>⏱️ 15 min</span><span>📊 Mixed</span>
        </div>
        <?php if ($a): ?>
        <div style="background:var(--bg3);border-radius:var(--radius);padding:10px 14px;margin-bottom:14px;font-size:13px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
            <span><strong style="color:<?= percentColor((float)$a['best']) ?>"><?= round($a['best']) ?>%</strong> best &nbsp;·&nbsp; <?= $a['tries'] ?> attempt<?= $a['tries']>1?'s':'' ?></span>
            <span style="font-size:11px;color:var(--text3);"><?= formatDate($a['last'],'d M Y') ?></span>
          </div>
          <div class="progress"><div class="progress-bar" data-width="<?= round($a['best']) ?>" style="width:0;background:<?= $color ?>"></div></div>
        </div>
        <?php endif; ?>
        <a href="take_test.php?cat=<?= $cat['id'] ?>" class="btn btn-primary btn-sm">
          <?= $a ? '🔄 Retake Test' : '▶ Start Test' ?>
        </a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<script>document.addEventListener('DOMContentLoaded',animateProgressBars);</script>
<?php include '../includes/footer.php'; ?>
