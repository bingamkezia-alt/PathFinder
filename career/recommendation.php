<?php
// ============================================================
// PathFinder – Career Recommendation Engine (PHP Rule-Based)
// File: career/recommendation.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];

// Best scores per category slug
$scores = dbFetchAll(
    'SELECT c.slug, c.name, c.icon, MAX(r.score) AS best
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.user_id=? GROUP BY c.id',
    'i', $uid
);
$sm = [];
foreach ($scores as $s) $sm[$s['slug']] = (float)$s['best'];

$devScore    = $sm['development']  ?? 0;
$dataScore   = $sm['data-science'] ?? 0;
$designScore = $sm['design']       ?? 0;
$aptScore    = $sm['aptitude']     ?? 0;

// User skills for skill-based bonus
$skillNames = array_map('strtolower', array_column(
    dbFetchAll('SELECT skill_name FROM user_skills WHERE user_id=?','i',$uid), 'skill_name'
));

function calcMatch(float $testScore, array $userSkills, array $relSkills): int {
    $skillBonus = min(30, count(array_intersect($userSkills, array_map('strtolower',$relSkills))) * 8);
    return (int)min(100, round($testScore * 0.70 + $skillBonus));
}

// ── PHP Rule-Based Career Definitions ────────────────────────
$careers = [
  [
    'title'=>'Software Engineer','icon'=>'💻','color'=>'#6c63ff','slug'=>'software-engineer',
    'match'=>calcMatch($devScore,$skillNames,['php','javascript','python','java','c++','node.js','react','html/css','rest api','git']),
    'desc'=>'Design, build and maintain software systems and applications that power businesses worldwide.',
    'salary'=>'₹8 – 20 LPA','growth'=>'22% ↑','difficulty'=>'Medium',
    'skills'=>['PHP','JavaScript','Python','MySQL','Git','REST API','Algorithms','OOP'],
    'industries'=>['Tech','Finance','Healthcare','E-commerce'],
  ],
  [
    'title'=>'Data Scientist','icon'=>'📊','color'=>'#00d4aa','slug'=>'data-scientist',
    'match'=>calcMatch($dataScore,$skillNames,['python','r','machine learning','pandas','sql','tensorflow','statistics','tableau']),
    'desc'=>'Extract valuable insights from large datasets using ML, statistics and AI to drive data-driven decisions.',
    'salary'=>'₹10 – 25 LPA','growth'=>'35% ↑','difficulty'=>'Hard',
    'skills'=>['Python','Pandas','NumPy','SQL','TensorFlow','Statistics','Tableau','R'],
    'industries'=>['Tech','Healthcare','Finance','Research'],
  ],
  [
    'title'=>'UI/UX Designer','icon'=>'🎨','color'=>'#ffa726','slug'=>'ui-ux-designer',
    'match'=>calcMatch($designScore,$skillNames,['figma','adobe xd','wireframing','prototyping','ui/ux','html/css','photoshop','canva']),
    'desc'=>'Craft beautiful, intuitive digital experiences that solve real user problems and delight customers.',
    'salary'=>'₹6 – 15 LPA','growth'=>'13% ↑','difficulty'=>'Medium',
    'skills'=>['Figma','Adobe XD','Wireframing','Prototyping','HTML/CSS','Usability Testing'],
    'industries'=>['Tech','Media','Marketing','Startups'],
  ],
  [
    'title'=>'ML Engineer','icon'=>'🧠','color'=>'#ff4757','slug'=>'ml-engineer',
    'match'=>calcMatch(max($devScore,$dataScore),$skillNames,['python','tensorflow','pytorch','machine learning','deep learning','sql','aws','docker']),
    'desc'=>'Build and deploy ML models and AI pipelines that run reliably at production scale.',
    'salary'=>'₹12 – 28 LPA','growth'=>'40% ↑','difficulty'=>'Hard',
    'skills'=>['Python','TensorFlow','PyTorch','Docker','Cloud','MLOps','Statistics'],
    'industries'=>['AI/ML','Healthcare','Autonomous','FinTech'],
  ],
  [
    'title'=>'Full Stack Developer','icon'=>'🖥️','color'=>'#8b7cf8','slug'=>'fullstack-developer',
    'match'=>calcMatch($devScore,$skillNames,['javascript','react','node.js','php','mysql','html/css','rest api','git','typescript']),
    'desc'=>'Build both client-side and server-side of web applications end-to-end. Extremely versatile and in demand.',
    'salary'=>'₹7 – 18 LPA','growth'=>'25% ↑','difficulty'=>'Medium',
    'skills'=>['React','Node.js','PHP','MySQL','JavaScript','REST API','TypeScript','Git'],
    'industries'=>['Startups','Agencies','Enterprise','Freelance'],
  ],
  [
    'title'=>'Product Manager','icon'=>'📋','color'=>'#00b4d8','slug'=>'product-manager',
    'match'=>calcMatch($aptScore,$skillNames,['communication','leadership','sql','jira','analytics','problem solving','agile','excel']),
    'desc'=>'Lead product strategy, define roadmaps and collaborate with cross-functional teams to ship great products.',
    'salary'=>'₹10 – 22 LPA','growth'=>'19% ↑','difficulty'=>'Medium',
    'skills'=>['Agile','JIRA','SQL','Analytics','Communication','Leadership','UX Research'],
    'industries'=>['Tech','Finance','E-commerce','SaaS'],
  ],
];

usort($careers, fn($a,$b) => $b['match'] <=> $a['match']);
$top        = $careers[0];
$hasResults = !empty($scores);

$pageTitle = 'Career Recommendations';
$depth     = '../';
include '../includes/header.php';
?>

<?php if (!$hasResults): ?>
<div class="card" style="text-align:center;padding:60px 30px;">
  <div style="font-size:60px;margin-bottom:16px;">🎯</div>
  <div style="font-size:22px;font-weight:700;margin-bottom:10px;">Complete an Assessment First!</div>
  <div style="color:var(--text2);margin-bottom:24px;max-width:400px;margin-left:auto;margin-right:auto;">
    Take at least one assessment to unlock AI-powered career recommendations tailored to your results.
  </div>
  <a href="../assessment/index.php" class="btn btn-primary btn-lg">Take Assessment →</a>
</div>
<?php else: ?>

<!-- Top Match Banner -->
<div style="background:linear-gradient(135deg,<?= $top['color'] ?>22,<?= $top['color'] ?>08);border:2px solid <?= $top['color'] ?>44;border-radius:var(--radius2);padding:28px 32px;margin-bottom:24px;position:relative;overflow:hidden;">
  <div style="position:absolute;right:-20px;top:-20px;font-size:120px;opacity:.07;line-height:1;"><?= $top['icon'] ?></div>
  <span class="badge badge-accent" style="margin-bottom:12px;">⭐ Best Career Match</span>
  <div style="display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
    <div style="font-size:68px;font-weight:900;color:<?= $top['color'] ?>;line-height:1;"><?= $top['match'] ?>%</div>
    <div>
      <div style="font-size:26px;font-weight:800;"><?= $top['icon'] ?> <?= htmlspecialchars($top['title']) ?></div>
      <div style="color:var(--text2);margin:6px 0 10px;max-width:500px;"><?= htmlspecialchars($top['desc']) ?></div>
      <div style="display:flex;gap:18px;font-size:13px;flex-wrap:wrap;color:var(--text2);">
        <span>💰 <?= $top['salary'] ?></span>
        <span>📈 Growth: <?= $top['growth'] ?></span>
        <span>🎓 Difficulty: <?= $top['difficulty'] ?></span>
      </div>
    </div>
  </div>
</div>

<!-- All Career Cards -->
<div class="section-header">
  <div><div class="section-title">🎯 All Career Matches</div>
  <div class="section-sub">Ranked by match % · Based on assessments + skills</div></div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
  <?php foreach ($careers as $i => $c): ?>
  <div class="career-card" style="border-top-color:<?= $c['color'] ?>;"
       onclick="window.location='skill_gap.php?career=<?= $c['slug'] ?>'">
    <?php if ($i === 0): ?><span class="badge badge-accent" style="margin-bottom:10px;font-size:11px;">⭐ Top Match</span><br><?php endif; ?>
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
      <div style="font-size:36px;"><?= $c['icon'] ?></div>
      <div style="font-size:42px;font-weight:900;color:<?= $c['color'] ?>;line-height:1;"><?= $c['match'] ?>%</div>
    </div>
    <div class="career-name"><?= htmlspecialchars($c['title']) ?></div>
    <div class="career-desc"><?= htmlspecialchars($c['desc']) ?></div>
    <div class="progress" style="margin-top:12px;">
      <div class="progress-bar" data-width="<?= $c['match'] ?>" style="width:0;background:<?= $c['color'] ?>"></div>
    </div>
    <div style="display:flex;gap:14px;margin-top:10px;font-size:12px;color:var(--text2);">
      <span>💰 <?= $c['salary'] ?></span><span>📈 <?= $c['growth'] ?></span>
    </div>
    <div class="career-tags" style="margin-top:10px;">
      <?php foreach (array_slice($c['skills'],0,4) as $sk): ?>
      <span class="badge badge-gray" style="font-size:11px;"><?= $sk ?></span>
      <?php endforeach; ?>
      <?php if (count($c['skills'])>4): ?><span class="badge badge-gray" style="font-size:11px;">+<?= count($c['skills'])-4 ?> more</span><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Assessment Scores Summary -->
<div class="card" style="margin-bottom:24px;">
  <div class="section-title" style="margin-bottom:16px;">📊 Your Assessment Scores</div>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;">
    <?php foreach ($scores as $s): ?>
    <div style="background:var(--bg3);border-radius:var(--radius);padding:16px;text-align:center;">
      <div style="font-size:26px;margin-bottom:8px;"><?= $s['icon'] ?></div>
      <div style="font-size:13px;font-weight:600;margin-bottom:8px;"><?= htmlspecialchars($s['name']) ?></div>
      <div style="font-size:24px;font-weight:800;color:<?= percentColor((float)$s['best']) ?>"><?= round($s['best']) ?>%</div>
      <div class="progress" style="margin-top:8px;">
        <div class="progress-bar" data-width="<?= round($s['best']) ?>" style="width:0;"></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Horizontal Match Chart -->
<div class="card">
  <div class="section-title" style="margin-bottom:16px;">📈 Career Match Overview</div>
  <div style="position:relative;height:280px;"><canvas id="matchChart"></canvas></div>
</div>

<div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
  <a href="../career/skill_gap.php" class="btn btn-primary">📉 Skill Gap Analysis →</a>
  <a href="../career/roadmap.php"   class="btn btn-accent">🛤️ View Roadmap →</a>
  <a href="../cv_builder/index.php" class="btn btn-outline">📄 Build CV →</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  animateProgressBars();
  applyChartDefaults();
  const labels = <?= json_encode(array_column($careers,'title')) ?>;
  const data   = <?= json_encode(array_column($careers,'match')) ?>;
  const colors = <?= json_encode(array_column($careers,'color')) ?>;
  new Chart(document.getElementById('matchChart'),{
    type:'bar',
    data:{ labels, datasets:[{ label:'Match %', data, backgroundColor:colors.map(c=>c+'BB'), borderRadius:8, borderSkipped:false }] },
    options:{
      indexAxis:'y', responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ display:false }, tooltip:{ callbacks:{ label:ctx=>` ${ctx.raw}% match` } } },
      scales:{ x:{ min:0, max:100, grid:{ color:'rgba(255,255,255,.05)' } }, y:{ grid:{ display:false } } }
    }
  });
});
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>
