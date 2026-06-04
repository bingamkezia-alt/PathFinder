<?php
// ============================================================
// PathFinder – Admin: View All Results
// File: admin/results.php
// ============================================================
require_once '../config/config.php';
requireAdmin();

$search    = sanitize($_GET['q']   ?? '');
$catFilter = (int)($_GET['cat']    ?? 0);
$dateFrom  = sanitize($_GET['from']?? '');
$dateTo    = sanitize($_GET['to']  ?? '');

$categories = dbFetchAll('SELECT * FROM categories ORDER BY id');

$sql    = 'SELECT r.*, u.name AS uname, u.email AS uemail, c.name AS cname, c.icon AS cicon
           FROM results r JOIN users u ON r.user_id=u.id JOIN categories c ON r.category_id=c.id
           WHERE 1=1';
$params = [];
$types  = '';

if ($search) {
    $sql   .= ' AND (u.name LIKE ? OR u.email LIKE ?)';
    $params[]= "%$search%"; $params[]= "%$search%"; $types.='ss';
}
if ($catFilter) {
    $sql   .= ' AND r.category_id=?';
    $params[]= $catFilter; $types.='i';
}
if ($dateFrom) {
    $sql   .= ' AND DATE(r.created_at)>=?';
    $params[]= $dateFrom; $types.='s';
}
if ($dateTo) {
    $sql   .= ' AND DATE(r.created_at)<=?';
    $params[]= $dateTo; $types.='s';
}
$sql .= ' ORDER BY r.created_at DESC';

$results = $types ? dbFetchAll($sql,$types,...$params) : dbFetchAll($sql);

$total    = count($results);
$avgAll   = $total ? round(array_sum(array_column($results,'score'))/$total,1) : 0;
$above70  = count(array_filter($results,fn($r)=>$r['score']>=70));
$below50  = count(array_filter($results,fn($r)=>$r['score']<50));

$pageTitle = 'All Results';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Stats -->
<div class="grid-4" style="margin-bottom:24px;">
  <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-label">Total Results</div><div class="stat-value"><?= $total ?></div></div>
  <div class="stat-card"><div class="stat-icon">📊</div><div class="stat-label">Platform Avg</div><div class="stat-value" style="color:<?= percentColor($avgAll) ?>"><?= $avgAll ?>%</div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--success)">✅</div><div class="stat-label">Scored 70%+</div><div class="stat-value" style="color:var(--success)"><?= $above70 ?></div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--danger)">⚠️</div><div class="stat-label">Below 50%</div><div class="stat-value" style="color:var(--danger)"><?= $below50 ?></div></div>
</div>

<div class="card">
  <div class="section-header">
    <div><div class="section-title">📊 All Assessment Results</div><div class="section-sub"><?= $total ?> record<?= $total!==1?'s':'' ?></div></div>
    <?php if ($total): ?>
    <div style="font-size:13px;color:var(--text2);">
      Pass rate: <strong style="color:var(--success)"><?= $total ? round($above70/$total*100) : 0 ?>%</strong>
    </div>
    <?php endif; ?>
  </div>

  <!-- Filters -->
  <form method="GET" style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;align-items:flex-end;">
    <div>
      <label class="form-label">Search User</label>
      <input class="form-control" type="text" name="q" placeholder="Name or email..." value="<?= htmlspecialchars($search) ?>" style="max-width:200px;">
    </div>
    <div>
      <label class="form-label">Category</label>
      <select class="form-control" name="cat" style="width:auto;">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $catFilter===(int)$c['id']?'selected':'' ?>><?= $c['icon'] ?> <?= $c['name'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="form-label">From Date</label>
      <input class="form-control" type="date" name="from" value="<?= htmlspecialchars($dateFrom) ?>" style="max-width:150px;">
    </div>
    <div>
      <label class="form-label">To Date</label>
      <input class="form-control" type="date" name="to" value="<?= htmlspecialchars($dateTo) ?>" style="max-width:150px;">
    </div>
    <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    <a href="results.php" class="btn btn-outline btn-sm">Clear</a>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>#</th><th>Student</th><th>Category</th><th>Score</th>
          <th>Correct</th><th>Time</th><th>Career Match</th><th>Date</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $i => $r):
          $mins = floor($r['time_taken']/60);
          $secs = $r['time_taken']%60;
        ?>
        <tr>
          <td style="color:var(--text2);"><?= $i+1 ?></td>
          <td>
            <div style="font-weight:600;font-size:13.5px;"><?= htmlspecialchars($r['uname']) ?></div>
            <div style="font-size:11px;color:var(--text2);"><?= htmlspecialchars($r['uemail']) ?></div>
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:6px;">
              <span><?= $r['cicon'] ?></span><span style="font-size:13px;"><?= htmlspecialchars($r['cname']) ?></span>
            </div>
          </td>
          <td>
            <div style="font-size:18px;font-weight:800;color:<?= percentColor((float)$r['score']) ?>"><?= round($r['score']) ?>%</div>
            <div style="height:3px;width:50px;background:var(--bg3);border-radius:2px;overflow:hidden;margin-top:2px;">
              <div style="height:100%;width:<?= round($r['score']) ?>%;background:<?= percentColor((float)$r['score']) ?>;border-radius:2px;"></div>
            </div>
          </td>
          <td><span class="badge badge-<?= $r['correct_answers']>=$r['total_questions']*0.7?'success':'warn' ?>"><?= $r['correct_answers'] ?>/<?= $r['total_questions'] ?></span></td>
          <td style="font-size:13px;color:var(--text2);"><?= $mins ?>m <?= $secs ?>s</td>
          <td>
            <?php if ($r['career_match']): ?>
            <span class="badge badge-primary" style="font-size:11px;">🎯 <?= htmlspecialchars($r['career_match']) ?></span>
            <?php else: ?><span style="color:var(--text3);">—</span><?php endif; ?>
          </td>
          <td style="font-size:12px;color:var(--text2);"><?= formatDate($r['created_at'],'d M Y') ?></td>
          <td>
            <a href="../assessment/result_detail.php?rid=<?= $r['id'] ?>" target="_blank" class="btn btn-outline btn-sm">View →</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($results)): ?>
        <tr><td colspan="9" style="text-align:center;padding:48px;color:var(--text2);">
          <div style="font-size:36px;margin-bottom:10px;">📊</div>
          No results match your filters.
        </td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Summary footer -->
  <?php if ($total): ?>
  <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);display:flex;gap:24px;font-size:13px;color:var(--text2);flex-wrap:wrap;">
    <span>📊 Showing <strong style="color:var(--text)"><?= $total ?></strong> results</span>
    <span>📈 Avg score: <strong style="color:<?= percentColor($avgAll) ?>"><?= $avgAll ?>%</strong></span>
    <span>✅ Passed (70%+): <strong style="color:var(--success)"><?= $above70 ?></strong></span>
    <span>⚠️ Failed (&lt;50%): <strong style="color:var(--danger)"><?= $below50 ?></strong></span>
  </div>
  <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
