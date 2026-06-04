<?php
// ============================================================
// PathFinder – CV Generator / PDF Download
// File: cv_builder/generate.php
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

// ── Try dompdf if installed ───────────────────────────────────
if (isset($_GET['download'])) {
    $dompdfPath = __DIR__ . '/../vendor/dompdf/autoload.inc.php';
    if (file_exists($dompdfPath)) {
        require_once $dompdfPath;
        ob_start();
        include "templates/cv_{$template}.php";
        $cvHtml = ob_get_clean();
        $fullHtml = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
body{font-family:Arial,Helvetica,sans-serif;font-size:12px;color:#1a1f2e;margin:0;padding:0;}
.cv-preview{padding:40px;max-width:700px;margin:0 auto;}
.cv-header-line{height:4px;background:linear-gradient(90deg,#6c63ff,#00d4aa);margin-bottom:24px;}
.cv-name{font-size:24px;font-weight:bold;}
.cv-title{font-size:13px;color:#6c63ff;}
.cv-contact{font-size:11px;color:#666;display:flex;gap:14px;flex-wrap:wrap;margin-top:6px;}
.cv-section{margin-top:16px;}
.cv-sec-title{font-size:11px;font-weight:bold;color:#6c63ff;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #eee;padding-bottom:4px;margin-bottom:8px;}
.cv-skill-grid{display:flex;flex-wrap:wrap;gap:5px;}
.cv-skill-pill{padding:3px 10px;background:#eeedfe;color:#6c63ff;border-radius:12px;font-size:10px;font-weight:bold;}
.cv-bio{font-size:12px;color:#444;line-height:1.6;}
.cv-score-row{display:flex;align-items:center;gap:10px;padding:5px 0;border-bottom:1px solid #f0f0f0;}
.cv-score-name{font-size:12px;font-weight:600;flex:1;}
.cv-score-pct{font-size:12px;font-weight:bold;color:#6c63ff;}
</style></head><body>' . $cvHtml . '</body></html>';
        $dompdf = new Dompdf\Dompdf(['defaultPaperSize'=>'a4']);
        $dompdf->loadHtml($fullHtml);
        $dompdf->render();
        $fname = 'CV_' . preg_replace('/[^A-Za-z0-9_]','_',$user['name']??'User') . '_PathFinder.pdf';
        $dompdf->stream($fname, ['Attachment'=>true]);
        exit;
    }
    // Fallback: render page with print instructions
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>CV – <?= htmlspecialchars($user['name']??'') ?> | PathFinder</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;}
    body{background:#f0f2f8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;padding:30px 20px;display:flex;flex-direction:column;align-items:center;}
    .action-bar{width:100%;max-width:780px;background:#fff;border-radius:12px;padding:14px 20px;display:flex;gap:12px;align-items:center;margin-bottom:24px;box-shadow:0 2px 12px rgba(0,0,0,.08);flex-wrap:wrap;}
    .action-bar h3{flex:1;font-size:16px;color:#1a1f2e;min-width:200px;}
    .btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;text-decoration:none;}
    .btn-primary{background:linear-gradient(135deg,#6c63ff,#8b7cf8);color:#fff;}
    .btn-outline{background:transparent;border:1px solid #ddd;color:#444;}
    .btn:hover{opacity:.88;}
    select{padding:8px 10px;border-radius:8px;border:1px solid #ddd;font-size:13px;cursor:pointer;}
    #cvWrap{width:100%;max-width:780px;}

    /* CV styles for print */
    .cv-preview{background:#fff;color:#1a1f2e;padding:44px;border-radius:12px;box-shadow:0 4px 24px rgba(0,0,0,.1);}
    .cv-header-line{height:4px;background:linear-gradient(90deg,#6c63ff,#00d4aa);margin-bottom:26px;border-radius:2px;}
    .cv-name{font-size:28px;font-weight:800;}
    .cv-title{font-size:15px;color:#6c63ff;margin:5px 0;}
    .cv-contact{display:flex;gap:18px;flex-wrap:wrap;font-size:13px;color:#666;margin-top:8px;}
    .cv-section{margin-top:20px;}
    .cv-sec-title{font-size:13px;font-weight:700;color:#6c63ff;text-transform:uppercase;letter-spacing:1.2px;padding-bottom:6px;border-bottom:2px solid #eeedfe;margin-bottom:10px;}
    .cv-skill-grid{display:flex;flex-wrap:wrap;gap:7px;}
    .cv-skill-pill{padding:4px 13px;background:#eeedfe;color:#6c63ff;border-radius:20px;font-size:12px;font-weight:600;}
    .cv-bio{font-size:13.5px;color:#444;line-height:1.6;}
    .cv-score-row{display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid #f0f2f5;}
    .cv-score-row:last-child{border-bottom:none;}
    .cv-score-name{font-size:14px;font-weight:600;flex:1;}
    .cv-score-pct{font-size:14px;font-weight:700;color:#6c63ff;}

    @media print{
      body{background:#fff;padding:0;}
      .action-bar{display:none;}
      .cv-preview{box-shadow:none;border-radius:0;}
    }
  </style>
</head>
<body>
<div class="action-bar">
  <h3>📄 CV Preview — <?= ucfirst($template) ?> Template</h3>
  <select onchange="location.href='generate.php?template='+this.value">
    <option value="modern"   <?= $template==='modern'?'selected':''   ?>>Modern</option>
    <option value="minimal"  <?= $template==='minimal'?'selected':''  ?>>Minimal</option>
    <option value="creative" <?= $template==='creative'?'selected':'' ?>>Creative</option>
  </select>
  <button onclick="window.print()" class="btn btn-primary">🖨️ Save as PDF</button>
  <a href="index.php?template=<?= $template ?>" class="btn btn-outline">← Back</a>
</div>

<div id="cvWrap">
  <?php include "templates/cv_{$template}.php"; ?>
</div>

<div style="margin-top:20px;font-size:13px;color:#666;text-align:center;max-width:500px;">
  💡 <strong>How to save PDF:</strong> Click "Save as PDF" above → In the print dialog, change destination to <strong>"Save as PDF"</strong> → Click Save.<br><br>
  <?php if (!file_exists(__DIR__.'/../vendor/dompdf/autoload.inc.php')): ?>
  <span style="color:#888;">For server-side PDF with dompdf: run <code style="background:#f0f0f0;padding:2px 6px;border-radius:4px;">composer require dompdf/dompdf</code> in your project root.</span>
  <?php endif; ?>
</div>
</body>
</html>
