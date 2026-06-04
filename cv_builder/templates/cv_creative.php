<?php
// cv_builder/templates/cv_creative.php
$name  = htmlspecialchars($user['name']    ?? 'Your Name');
$email = htmlspecialchars($user['email']   ?? '');
$phone = htmlspecialchars($user['phone']   ?? '');
$college=htmlspecialchars($profile['college']  ?? '');
$degree=htmlspecialchars($profile['degree']   ?? '');
$gradYr=htmlspecialchars($profile['graduation_year'] ?? '');
$city  = htmlspecialchars($profile['city'] ?? '');
$state = htmlspecialchars($profile['state'] ?? '');
$bio   = htmlspecialchars($profile['bio']  ?? '');
$exp   = htmlspecialchars($profile['experience'] ?? 'Fresher');
$levelMap=['Beginner'=>25,'Intermediate'=>55,'Advanced'=>80,'Expert'=>100];
?>
<div id="cvPreview" style="background:#fff;color:#1a1f2e;border-radius:12px;overflow:hidden;font-family:-apple-system,sans-serif;box-shadow:0 8px 32px rgba(0,0,0,.12);">
  <div style="display:grid;grid-template-columns:210px 1fr;">
    <!-- Sidebar -->
    <div style="background:linear-gradient(180deg,#6c63ff 0%,#4a44c2 100%);padding:32px 18px;color:#fff;">
      <div style="width:68px;height:68px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;margin:0 auto 14px;border:3px solid rgba(255,255,255,.4);">
        <?= strtoupper(substr($user['name']??'U',0,1)) ?>
      </div>
      <div style="font-size:17px;font-weight:800;text-align:center;margin-bottom:4px;"><?= $name ?></div>
      <div style="font-size:12px;opacity:.8;text-align:center;margin-bottom:20px;"><?= $degree ?> · <?= $exp ?></div>
      <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;opacity:.6;margin-bottom:8px;">Contact</div>
      <?php if($email): ?><div style="font-size:11px;margin-bottom:6px;word-break:break-all;opacity:.9;">📧 <?= $email ?></div><?php endif; ?>
      <?php if($phone): ?><div style="font-size:11px;margin-bottom:6px;opacity:.9;">📱 <?= $phone ?></div><?php endif; ?>
      <?php if($city):  ?><div style="font-size:11px;margin-bottom:6px;opacity:.9;">📍 <?= $city ?><?= $state?', '.$state:'' ?></div><?php endif; ?>
      <?php if($skills): ?>
      <div style="font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;opacity:.6;margin:18px 0 10px;">Skills</div>
      <?php foreach(array_slice($skills,0,8) as $sk):
        $pct=$levelMap[$sk['level']]??25; ?>
      <div style="margin-bottom:9px;">
        <div style="font-size:11px;display:flex;justify-content:space-between;margin-bottom:3px;"><span><?= htmlspecialchars($sk['skill_name']) ?></span><span style="opacity:.7;font-size:10px;"><?= $sk['level'] ?></span></div>
        <div style="height:3px;background:rgba(255,255,255,.2);border-radius:2px;overflow:hidden;"><div style="height:100%;width:<?= $pct ?>%;background:rgba(255,255,255,.85);border-radius:2px;"></div></div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <!-- Main content -->
    <div style="padding:30px 26px;">
      <?php if($bio): ?>
      <div style="margin-bottom:20px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#6c63ff;padding-bottom:6px;border-bottom:2px solid #eeedfe;margin-bottom:10px;">About Me</div>
        <div style="font-size:13.5px;color:#444;line-height:1.7;"><?= $bio ?></div>
      </div>
      <?php endif; ?>
      <div style="margin-bottom:20px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#6c63ff;padding-bottom:6px;border-bottom:2px solid #eeedfe;margin-bottom:10px;">Education</div>
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap;">
          <div><div style="font-size:15px;font-weight:700;"><?= $degree ?></div><div style="font-size:13px;color:#666;"><?= $college ?></div></div>
          <?php if($gradYr): ?><span style="background:#eeedfe;color:#6c63ff;font-size:12px;font-weight:700;padding:3px 12px;border-radius:20px;white-space:nowrap;"><?= $gradYr ?></span><?php endif; ?>
        </div>
      </div>
      <?php if($results): ?>
      <div style="margin-bottom:20px;">
        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#6c63ff;padding-bottom:6px;border-bottom:2px solid #eeedfe;margin-bottom:10px;">Assessment Scores</div>
        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;">
          <?php foreach($results as $r):
            $col=$r['score']>=80?'#4caf50':($r['score']>=60?'#ff9800':'#f44336'); ?>
          <div style="background:#f8f9fa;border-radius:8px;padding:10px 12px;border-left:3px solid <?= $col ?>;">
            <div style="font-size:12px;color:#666;"><?= htmlspecialchars($r['name']) ?></div>
            <div style="font-size:20px;font-weight:800;color:<?= $col ?>"><?= round($r['score']) ?>%</div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      <div>
        <div style="font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#6c63ff;padding-bottom:6px;border-bottom:2px solid #eeedfe;margin-bottom:10px;">Projects</div>
        <div style="margin-bottom:12px;"><div style="font-size:14px;font-weight:700;">PathFinder AI Career Platform</div><div style="font-size:11px;color:#6c63ff;margin:2px 0;">PHP · MySQL · JS · Chart.js</div><div style="font-size:13px;color:#555;line-height:1.6;margin-top:4px;">MCA final year project — full-stack career guidance with AI chatbot, skill gap analysis, PDF CV generation.</div></div>
        <div><div style="font-size:14px;font-weight:700;">Student Management System</div><div style="font-size:11px;color:#6c63ff;margin:2px 0;">PHP · MySQL · Bootstrap</div><div style="font-size:13px;color:#555;line-height:1.6;margin-top:4px;">Academic records management with CRUD, attendance tracking and role-based access control.</div></div>
      </div>
    </div>
  </div>
</div>
