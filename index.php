<?php
// ============================================================
// PathFinder – Public Landing Page
// File: index.php
// ============================================================
require_once 'config/config.php';
if (isLoggedIn()) {
    redirect(APP_URL . '/user/dashboard.php');
}
$flash = getFlash('success');
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PathFinder – AI Career Guidance & Skill Intelligence Platform</title>
  <meta name="description" content="Discover your dream career with AI-powered assessments, skill gap analysis, personalised roadmaps and professional CV generation.">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="assets/js/main.js" defer></script>
</head>
<body class="landing">

<!-- ── Navigation ────────────────────────────────────────────── -->
<nav class="landing-nav">
  <div class="brand">
    <div class="logo-box" style="width:36px;height:36px;font-size:18px;border-radius:10px;">🧭</div>
    <div class="logo-name" style="font-size:20px;">PathFinder</div>
  </div>
  <div class="nav-links">
    <a href="#features">Features</a>
    <a href="#how-it-works">How It Works</a>
    <a href="#careers">Careers</a>
  </div>
  <div style="display:flex;gap:10px;align-items:center;">
    <button onclick="toggleTheme()" id="themeBtn" style="background:none;border:none;cursor:pointer;font-size:20px;line-height:1;">☀️</button>
    <a href="auth/login.php"    class="btn btn-outline btn-sm">Sign In</a>
    <a href="auth/register.php" class="btn btn-primary btn-sm">Get Started Free →</a>
  </div>
</nav>

<!-- ── Hero ──────────────────────────────────────────────────── -->
<?php if ($flash): ?><div style="text-align:center;padding:12px;background:rgba(76,175,80,.12);color:var(--success);font-size:14px;"><?= $flash ?></div><?php endif; ?>

<section class="hero">
  <div class="hero-badge">🚀 AI-Powered Career Intelligence Platform</div>
  <h1>Discover Your<br><span>Dream Career</span><br>with AI Guidance</h1>
  <p>PathFinder combines smart assessments, skill analysis, and AI-driven recommendations to guide every student to their perfect career path.</p>
  <div class="hero-btns">
    <a href="auth/register.php" class="btn btn-primary btn-lg">Start Your Journey →</a>
    <a href="auth/login.php"    class="btn btn-outline btn-lg">Sign In</a>
  </div>

  <!-- Platform stats -->
  <div style="display:flex;gap:40px;justify-content:center;margin-top:56px;flex-wrap:wrap;">
    <?php foreach ([['2K+','Students Guided'],['4','Career Tracks'],['95%','Match Accuracy'],['40+','Questions / Track']] as [$num,$label]): ?>
    <div style="text-align:center;">
      <div style="font-size:30px;font-weight:900;background:linear-gradient(135deg,var(--primary2),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;"><?= $num ?></div>
      <div style="font-size:13px;color:var(--text2);margin-top:2px;"><?= $label ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── Features ──────────────────────────────────────────────── -->
<section class="features" id="features">
  <div style="text-align:center;margin-bottom:48px;">
    <div class="hero-badge" style="margin:0 auto 14px;">✨ Everything You Need</div>
    <h2 style="font-size:clamp(24px,3vw,36px);font-weight:800;">One Platform. Complete Career Guidance.</h2>
    <p style="color:var(--text2);margin-top:10px;font-size:15px;">From your first skill to your first job offer — all powered by AI</p>
  </div>
  <div class="features-grid">
    <?php
    $features = [
      ['🧠','Smart MCQ Assessment','Dynamic tests across Web Dev, Data Science, Design & Aptitude with real-time scoring and career matching.'],
      ['🎯','Career Match Engine','AI rules engine matches you to 6+ careers with percentage accuracy based on your scores and skills.'],
      ['📉','Skill Gap Analysis','See exactly which skills you\'re missing for your target career with curated learning resources.'],
      ['🛤️','Learning Roadmap','Phase-by-phase learning plan with resources, timelines, and progress tracking for each career track.'],
      ['📄','CV / Resume Builder','Auto-generate a polished PDF resume in 3 templates using your profile, skills, and test scores.'],
      ['🤖','AI Chatbot (PathBot)','Get instant career advice, salary insights, interview tips and skill recommendations anytime.'],
      ['📊','Analytics Dashboard','Track progress with bar charts, radar charts, doughnut charts, and detailed performance breakdowns.'],
      ['🔐','Secure Authentication','OTP-verified registration, bcrypt password hashing, PHP sessions, and role-based access control.'],
    ];
    foreach ($features as [$icon,$title,$desc]): ?>
    <div class="feature-card">
      <div class="feature-icon"><?= $icon ?></div>
      <div class="feature-title"><?= $title ?></div>
      <div class="feature-desc"><?= $desc ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── How It Works ──────────────────────────────────────────── -->
<section id="how-it-works" style="padding:80px 48px;background:var(--bg2);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div style="text-align:center;margin-bottom:48px;">
    <h2 style="font-size:32px;font-weight:800;">How PathFinder Works</h2>
    <p style="color:var(--text2);margin-top:10px;">Four steps from registration to career success</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;max-width:900px;margin:0 auto;">
    <?php
    $steps = [
      ['01','Register & Verify','Create your free account with secure OTP email verification.'],
      ['02','Add Skills & Test','List your skills and take smart MCQ assessments across 4 domains.'],
      ['03','Get Career Match','Our PHP rule engine analyses your data and recommends the best careers.'],
      ['04','Build Your CV','Auto-generate a professional PDF resume and start applying!'],
    ];
    foreach ($steps as [$num,$title,$desc]): ?>
    <div style="text-align:center;padding:28px 20px;background:var(--glass);border:1px solid var(--border);border-radius:var(--radius2);transition:var(--trans);"
         onmouseover="this.style.borderColor='var(--primary)';this.style.transform='translateY(-3px)'"
         onmouseout="this.style.borderColor='var(--border)';this.style.transform=''">
      <div style="font-size:36px;font-weight:900;background:linear-gradient(135deg,var(--primary2),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:12px;"><?= $num ?></div>
      <div style="font-size:17px;font-weight:700;margin-bottom:8px;"><?= $title ?></div>
      <div style="font-size:13px;color:var(--text2);line-height:1.6;"><?= $desc ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── Career Tracks ─────────────────────────────────────────── -->
<section id="careers" style="padding:80px 48px;">
  <div style="text-align:center;margin-bottom:48px;">
    <h2 style="font-size:32px;font-weight:800;">Career Tracks We Cover</h2>
    <p style="color:var(--text2);margin-top:10px;">Explore paths perfectly aligned to your strengths</p>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;max-width:1000px;margin:0 auto;">
    <?php
    $careers = [
      ['💻','Software Engineer',   'Build systems, apps and tools that power the digital world.','₹8–20 LPA','#6c63ff'],
      ['📊','Data Scientist',       'Extract insights from data using ML, AI and statistics.','₹10–25 LPA','#00d4aa'],
      ['🎨','UI/UX Designer',       'Craft intuitive, beautiful digital experiences for users.','₹6–15 LPA','#ffa726'],
      ['🧠','ML Engineer',          'Design and deploy machine learning models at scale.','₹12–28 LPA','#ff4757'],
      ['🖥️','Full Stack Developer', 'Build both frontend and backend of production web apps.','₹7–18 LPA','#8b7cf8'],
      ['📋','Product Manager',      'Lead product strategy and cross-functional delivery teams.','₹10–22 LPA','#00b4d8'],
    ];
    foreach ($careers as [$icon,$title,$desc,$salary,$color]): ?>
    <div style="background:var(--bg2);border:1px solid var(--border);border-top:3px solid <?= $color ?>;border-radius:var(--radius2);padding:26px;transition:all .3s;cursor:default;"
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='var(--shadow)'"
         onmouseout="this.style.transform='';this.style.boxShadow=''">
      <div style="font-size:32px;margin-bottom:12px;"><?= $icon ?></div>
      <div style="font-size:17px;font-weight:700;margin-bottom:6px;"><?= $title ?></div>
      <div style="font-size:13px;color:var(--text2);line-height:1.5;margin-bottom:12px;"><?= $desc ?></div>
      <div style="font-size:14px;font-weight:700;color:<?= $color ?>;"><?= $salary ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── Tech stack ────────────────────────────────────────────── -->
<section style="padding:50px 48px;background:var(--bg2);border-top:1px solid var(--border);">
  <div style="text-align:center;margin-bottom:28px;">
    <h3 style="font-size:22px;font-weight:700;">Built With</h3>
    <p style="color:var(--text2);font-size:14px;margin-top:6px;">100% Core PHP + MySQL — No Frameworks</p>
  </div>
  <div style="display:flex;justify-content:center;gap:32px;flex-wrap:wrap;">
    <?php foreach ([['🐘','PHP 8+'],['🐬','MySQL'],['🌐','HTML5 + CSS3'],['⚡','JavaScript'],['📊','Chart.js'],['📄','dompdf']] as [$icon,$name]): ?>
    <div style="text-align:center;">
      <div style="font-size:28px;"><?= $icon ?></div>
      <div style="font-size:13px;color:var(--text2);margin-top:4px;font-weight:600;"><?= $name ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ── CTA ───────────────────────────────────────────────────── -->
<section style="padding:80px 48px;text-align:center;background:linear-gradient(135deg,rgba(108,99,255,.12),rgba(0,212,170,.08));border-top:1px solid var(--border);">
  <h2 style="font-size:36px;font-weight:800;margin-bottom:16px;">Ready to Find Your Path?</h2>
  <p style="color:var(--text2);font-size:16px;margin-bottom:32px;max-width:480px;margin-left:auto;margin-right:auto;line-height:1.6;">Join students who discovered their ideal career and landed their first job with PathFinder.</p>
  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
    <a href="auth/register.php" class="btn btn-primary btn-lg">Create Free Account →</a>
    <a href="auth/login.php"    class="btn btn-outline btn-lg">Sign In</a>
  </div>
  <div style="margin-top:24px;font-size:13px;color:var(--text3);">
    Demo: <strong>demo@pathfinder.com</strong> / <strong>Demo@123</strong> &nbsp;|&nbsp;
    Admin: <strong>admin@pathfinder.com</strong> / <strong>Admin@123</strong>
  </div>
</section>

<!-- ── Footer ────────────────────────────────────────────────── -->
<footer class="landing-footer">
  <p>© <?= date('Y') ?> <strong>PathFinder</strong> – AI Career Guidance & Skill Intelligence Platform</p>
  <p style="margin-top:6px;">MCA Final Year Project &nbsp;|&nbsp; Built with ❤️ using Core PHP &amp; MySQL &nbsp;|&nbsp; v<?= APP_VERSION ?></p>
</footer>

<style>
@media (max-width:640px) {
  .landing-nav .nav-links { display:none; }
  .features,.landing-footer { padding-left:20px; padding-right:20px; }
  #how-it-works,#careers { padding:50px 16px; }
  .hero { padding:60px 16px 40px; }
}
</style>
</body>
</html>
