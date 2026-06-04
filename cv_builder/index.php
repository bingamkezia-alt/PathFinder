<?php
// ============================================================
// PathFinder – CV Builder Index
// File: cv_builder/index.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid      = (int)$_SESSION['user_id'];
$user     = currentUser();
$profile  = dbFetchOne('SELECT * FROM user_profile WHERE user_id=?','i',$uid);
$skills   = dbFetchAll('SELECT * FROM user_skills WHERE user_id=? ORDER BY level DESC','i',$uid);
$results  = dbFetchAll('SELECT r.score, c.name FROM results r JOIN categories c ON r.category_id=c.id WHERE r.user_id=? ORDER BY r.score DESC','i',$uid);
$template = sanitize($_GET['template'] ?? 'modern');
if (!in_array($template,['modern','minimal','creative'])) $template='modern';

$pageTitle = 'CV Builder';
$depth     = '../';
include '../includes/header.php';
?>

<div class="card" style="margin-bottom:24px;">
  <div class="section-header">
    <div><div class="section-title">📄 CV Builder</div><div class="section-sub">Auto-generated from your profile, skills &amp; test scores</div></div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="generate.php?template=<?= $template ?>" target="_blank" class="btn btn-outline btn-sm">👁️ Preview</a>
      <a href="generate.php?template=<?= $template ?>&download=1" class="btn btn-primary">⬇️ Download PDF</a>
    </div>
  </div>

  <!-- Template selector -->
  <div style="display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap;">
    <?php foreach (['modern'=>['🎯','Modern','Clean professional with gradient header'],'minimal'=>['⬜','Minimal','Simple, classic and elegant'],'creative'=>['🎨','Creative','Two-column with sidebar for designers']] as $key=>[$ic,$nm,$dc]): ?>
    <a href="?template=<?= $key ?>" style="flex:1;min-width:140px;text-align:center;padding:16px 12px;border-radius:var(--radius2);border:2px solid <?= $template===$key?'var(--primary)':'var(--border)' ?>;background:<?= $template===$key?'var(--p-alpha)':'var(--bg2)' ?>;text-decoration:none;transition:var(--trans);">
      <div style="font-size:26px;margin-bottom:6px;"><?= $ic ?></div>
      <div style="font-weight:700;color:<?= $template===$key?'var(--primary2)':'var(--text)' ?>;font-size:14px;"><?= $nm ?></div>
      <div style="font-size:12px;color:var(--text2);"><?= $dc ?></div>
    </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- Live Preview -->
<div class="card" style="padding:0;overflow:hidden;">
  <div style="background:var(--bg3);padding:10px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;font-size:13px;font-weight:600;">
    <span>📋 Preview — <?= ucfirst($template) ?> Template</span>
    <span class="badge badge-accent">Live</span>
  </div>
  <div style="padding:24px;background:var(--bg);">
    <?php include "templates/cv_{$template}.php"; ?>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
