<?php
// cv_builder/templates/cv_modern.php
// Variables: $user, $profile, $skills, $results
$name    = htmlspecialchars($user['name']    ?? 'Your Name');
$email   = htmlspecialchars($user['email']   ?? '');
$phone   = htmlspecialchars($user['phone']   ?? '');
$college = htmlspecialchars($profile['college']  ?? '');
$degree  = htmlspecialchars($profile['degree']   ?? '');
$gradYr  = htmlspecialchars($profile['graduation_year'] ?? '');
$city    = htmlspecialchars($profile['city']     ?? '');
$state   = htmlspecialchars($profile['state']    ?? '');
$bio     = htmlspecialchars($profile['bio']      ?? 'Passionate student eager to apply technical skills to real-world challenges.');
$linkedin= htmlspecialchars($profile['linkedin'] ?? '');
$github  = htmlspecialchars($profile['github']   ?? '');
$exp     = htmlspecialchars($profile['experience'] ?? 'Fresher');
$interests = htmlspecialchars($profile['interests'] ?? '');
$levelMap  = ['Beginner'=>25,'Intermediate'=>55,'Advanced'=>80,'Expert'=>100];
?>
<div class="cv-preview" id="cvPreview">
  <div class="cv-header-line"></div>
  <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
    <div>
      <div class="cv-name"><?= $name ?></div>
      <div class="cv-title"><?= $degree ?><?= $gradYr?" ($gradYr)":'' ?> · <?= $exp ?></div>
      <div class="cv-contact">
        <?php if($email): ?>📧 <?= $email ?><?php endif; ?>
        <?php if($phone): ?>📱 <?= $phone ?><?php endif; ?>
        <?php if($city):  ?>📍 <?= $city ?><?= $state?', '.$state:'' ?><?php endif; ?>
        <?php if($linkedin): ?>💼 LinkedIn<?php endif; ?>
        <?php if($github):   ?>🐙 GitHub<?php endif; ?>
      </div>
    </div>
    <div style="width:68px;height:68px;border-radius:16px;background:linear-gradient(135deg,#6c63ff,#00d4aa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:26px;font-weight:800;flex-shrink:0;">
      <?= strtoupper(substr($user['name']??'U',0,1)) ?>
    </div>
  </div>

  <?php if($bio): ?>
  <div class="cv-section">
    <div class="cv-sec-title">Professional Summary</div>
    <div class="cv-bio"><?= $bio ?></div>
  </div>
  <?php endif; ?>

  <div class="cv-section">
    <div class="cv-sec-title">Education</div>
    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
      <div>
        <div style="font-size:15px;font-weight:700;color:#1a1f2e;"><?= $degree ?></div>
        <div style="font-size:13px;color:#555;"><?= $college ?></div>
      </div>
      <?php if($gradYr): ?><span style="font-size:13px;color:#888;font-weight:600;"><?= $gradYr ?></span><?php endif; ?>
    </div>
  </div>

  <?php if($skills): ?>
  <div class="cv-section">
    <div class="cv-sec-title">Technical Skills</div>
    <div class="cv-skill-grid">
      <?php foreach($skills as $sk): ?>
      <div style="text-align:center;">
        <span class="cv-skill-pill"><?= htmlspecialchars($sk['skill_name']) ?></span>
        <div style="font-size:10px;color:#999;margin-top:2px;"><?= $sk['level'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if($results): ?>
  <div class="cv-section">
    <div class="cv-sec-title">Assessment Scores</div>
    <?php foreach($results as $r): ?>
    <div class="cv-score-row">
      <div class="cv-score-name"><?= htmlspecialchars($r['name']) ?> Assessment</div>
      <div class="cv-score-pct"><?= round($r['score']) ?>%</div>
      <div style="flex:1;margin:0 12px;">
        <div style="height:5px;background:#eeedfe;border-radius:3px;overflow:hidden;">
          <div style="height:100%;width:<?= round($r['score']) ?>%;background:linear-gradient(90deg,#6c63ff,#00d4aa);border-radius:3px;"></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="cv-section">
    <div class="cv-sec-title">Projects</div>
    <div style="margin-bottom:12px;">
      <div style="font-size:14px;font-weight:700;color:#1a1f2e;">PathFinder – AI Career Guidance Platform</div>
      <div style="font-size:12px;color:#6c63ff;margin:3px 0;">MCA Final Year Project · PHP · MySQL · JavaScript · Chart.js</div>
      <div style="font-size:13px;color:#444;line-height:1.6;">Full-stack career guidance platform with MCQ assessment engine, AI chatbot, skill gap analysis, career recommendation engine, and automated PDF CV generation.</div>
    </div>
    <div>
      <div style="font-size:14px;font-weight:700;color:#1a1f2e;">Student Management System</div>
      <div style="font-size:12px;color:#6c63ff;margin:3px 0;">Academic Project · PHP · MySQL · Bootstrap</div>
      <div style="font-size:13px;color:#444;line-height:1.6;">CRUD-based system managing student records, attendance, and exam results with role-based access control for admin and faculty.</div>
    </div>
  </div>

  <?php if($interests): ?>
  <div class="cv-section">
    <div class="cv-sec-title">Interests</div>
    <div style="font-size:13.5px;color:#444;"><?= $interests ?></div>
  </div>
  <?php endif; ?>

  <div style="margin-top:22px;padding-top:12px;border-top:2px solid #eeedfe;text-align:center;">
    <div style="font-size:11px;color:#bbb;">Generated by PathFinder AI Platform · <?= date('F Y') ?></div>
  </div>
</div>
