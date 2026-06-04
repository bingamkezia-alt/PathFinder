<?php
// ============================================================
// PathFinder – Skill Gap Analysis
// File: career/skill_gap.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid        = (int)$_SESSION['user_id'];
$careerSlug = sanitize($_GET['career'] ?? 'software-engineer');

$careerNames = [
    'software-engineer'  =>'Software Engineer',
    'data-scientist'     =>'Data Scientist',
    'ui-ux-designer'     =>'UI/UX Designer',
    'ml-engineer'        =>'ML Engineer',
    'fullstack-developer'=>'Full Stack Developer',
    'product-manager'    =>'Product Manager',
];
if (!array_key_exists($careerSlug, $careerNames)) $careerSlug = 'software-engineer';
$selectedCareer = $careerNames[$careerSlug];

// Required skills per career
$required = [
    'software-engineer'  =>['PHP'=>'Advanced','JavaScript'=>'Advanced','Python'=>'Intermediate','MySQL'=>'Intermediate','Git'=>'Intermediate','REST API'=>'Intermediate','HTML/CSS'=>'Advanced','Algorithms'=>'Intermediate','OOP'=>'Advanced','Linux'=>'Beginner'],
    'data-scientist'     =>['Python'=>'Advanced','Pandas'=>'Advanced','NumPy'=>'Intermediate','Machine Learning'=>'Advanced','SQL'=>'Intermediate','TensorFlow'=>'Intermediate','Statistics'=>'Advanced','Tableau'=>'Beginner','R'=>'Beginner','Deep Learning'=>'Intermediate'],
    'ui-ux-designer'     =>['Figma'=>'Advanced','Adobe XD'=>'Intermediate','Wireframing'=>'Advanced','Prototyping'=>'Advanced','HTML/CSS'=>'Intermediate','User Research'=>'Intermediate','Color Theory'=>'Intermediate','Typography'=>'Intermediate','Usability Testing'=>'Intermediate','Photoshop'=>'Beginner'],
    'ml-engineer'        =>['Python'=>'Expert','TensorFlow'=>'Advanced','PyTorch'=>'Advanced','Docker'=>'Intermediate','AWS/Cloud'=>'Intermediate','MLOps'=>'Intermediate','SQL'=>'Intermediate','Statistics'=>'Advanced','Git'=>'Intermediate','Kubernetes'=>'Beginner'],
    'fullstack-developer'=>['React'=>'Advanced','Node.js'=>'Advanced','PHP'=>'Intermediate','MySQL'=>'Intermediate','JavaScript'=>'Expert','REST API'=>'Advanced','Git'=>'Intermediate','HTML/CSS'=>'Advanced','TypeScript'=>'Intermediate','Docker'=>'Beginner'],
    'product-manager'    =>['Communication'=>'Expert','Leadership'=>'Advanced','SQL'=>'Intermediate','Agile/Scrum'=>'Advanced','JIRA'=>'Intermediate','Analytics'=>'Intermediate','Problem Solving'=>'Advanced','UX Research'=>'Intermediate','Excel'=>'Intermediate','Stakeholder Mgmt'=>'Intermediate'],
][$careerSlug];

$levelOrd = ['Beginner'=>1,'Intermediate'=>2,'Advanced'=>3,'Expert'=>4];

// User skills map
$userMap = [];
foreach (dbFetchAll('SELECT skill_name, level FROM user_skills WHERE user_id=?','i',$uid) as $sk)
    $userMap[strtolower($sk['skill_name'])] = $sk['level'];

$have = $partial = $missing = [];
foreach ($required as $skill => $reqLv) {
    $uLv = $userMap[strtolower($skill)] ?? null;
    if (!$uLv) $missing[] = compact('skill','reqLv');
    elseif (($levelOrd[$uLv]??0) >= ($levelOrd[$reqLv]??0)) $have[] = ['skill'=>$skill,'reqLv'=>$reqLv,'uLv'=>$uLv];
    else $partial[] = ['skill'=>$skill,'reqLv'=>$reqLv,'uLv'=>$uLv];
}

$total    = count($required);
$readyPct = $total ? (int)round((count($have) + count($partial)*0.5) / $total * 100) : 0;

$pageTitle = 'Skill Gap Analysis';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Career selector -->
<div class="card" style="margin-bottom:24px;">
  <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
    <div style="flex:1;"><div class="section-title">📉 Skill Gap Analysis</div><div class="section-sub">Compare your skills vs role requirements</div></div>
    <form method="GET" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      <label class="form-label" style="margin:0;white-space:nowrap;">Career Track:</label>
      <select class="form-control" name="career" onchange="this.form.submit()" style="width:auto;">
        <?php foreach ($careerNames as $slug => $name): ?>
        <option value="<?= $slug ?>" <?= $slug===$careerSlug?'selected':'' ?>><?= $name ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
</div>

<!-- Summary stats -->
<div class="grid-4" style="margin-bottom:24px;">
  <div class="stat-card"><div class="stat-icon">🎯</div><div class="stat-label">Career Ready</div><div class="stat-value" style="color:<?= percentColor($readyPct) ?>"><?= $readyPct ?>%</div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--success)">✅</div><div class="stat-label">Skills You Have</div><div class="stat-value" style="color:var(--success)"><?= count($have) ?></div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--warn)">⚡</div><div class="stat-label">Need Improvement</div><div class="stat-value" style="color:var(--warn)"><?= count($partial) ?></div></div>
  <div class="stat-card"><div class="stat-icon" style="color:var(--danger)">❌</div><div class="stat-label">Missing Skills</div><div class="stat-value" style="color:var(--danger)"><?= count($missing) ?></div></div>
</div>

<!-- Readiness bar -->
<div class="card" style="margin-bottom:24px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <div>
      <div style="font-size:16px;font-weight:700;">Readiness for <?= htmlspecialchars($selectedCareer) ?></div>
      <div style="font-size:13px;color:var(--text2);"><?= $total ?> required skills · <?= count($have) ?> fully met · <?= count($partial) ?> partial · <?= count($missing) ?> missing</div>
    </div>
    <div style="font-size:30px;font-weight:900;color:<?= percentColor($readyPct) ?>"><?= $readyPct ?>%</div>
  </div>
  <div class="progress" style="height:12px;">
    <div class="progress-bar" data-width="<?= $readyPct ?>" style="width:0;height:12px;"></div>
  </div>
</div>

<div class="grid-2" style="margin-bottom:24px;">
  <!-- Skill lists -->
  <div style="display:flex;flex-direction:column;gap:16px;">
    <?php if ($have): ?>
    <div class="card" style="border-top:3px solid var(--success);">
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
        <span style="font-size:18px;">✅</span>
        <div class="section-title" style="font-size:15px;color:var(--success);">Skills You Have (<?= count($have) ?>)</div>
      </div>
      <?php foreach ($have as $item): ?>
      <div class="skill-gap-item">
        <div class="gap-icon" style="color:var(--success)">✅</div>
        <div class="gap-info">
          <div class="gap-name"><?= htmlspecialchars($item['skill']) ?></div>
          <div class="gap-have">
            <span class="badge badge-success">Yours: <?= $item['uLv'] ?></span>
            <span class="badge badge-gray">Required: <?= $item['reqLv'] ?></span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($partial): ?>
    <div class="card" style="border-top:3px solid var(--warn);">
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
        <span style="font-size:18px;">⚡</span>
        <div class="section-title" style="font-size:15px;color:var(--warn);">Need Improvement (<?= count($partial) ?>)</div>
      </div>
      <?php foreach ($partial as $item): ?>
      <div class="skill-gap-item">
        <div class="gap-icon" style="color:var(--warn)">⚡</div>
        <div class="gap-info">
          <div class="gap-name"><?= htmlspecialchars($item['skill']) ?></div>
          <div class="gap-have">
            <span class="badge badge-warn">Yours: <?= $item['uLv'] ?></span>
            <span style="color:var(--text2);">→ Need:</span>
            <span class="badge badge-primary"><?= $item['reqLv'] ?></span>
          </div>
          <div class="progress" style="margin-top:6px;">
            <div class="progress-bar warn" data-width="<?= min(90,round(($levelOrd[$item['uLv']]/$levelOrd[$item['reqLv']])*100)) ?>" style="width:0;"></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($missing): ?>
    <div class="card" style="border-top:3px solid var(--danger);">
      <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px;">
        <span style="font-size:18px;">❌</span>
        <div class="section-title" style="font-size:15px;color:var(--danger);">Missing Skills (<?= count($missing) ?>)</div>
      </div>
      <?php foreach ($missing as $item): ?>
      <div class="skill-gap-item">
        <div class="gap-icon" style="color:var(--danger)">❌</div>
        <div class="gap-info">
          <div class="gap-name"><?= htmlspecialchars($item['skill']) ?></div>
          <div class="gap-have">
            <span class="badge badge-danger">Not added</span>
            <span style="color:var(--text2);">Required:</span>
            <span class="badge badge-primary"><?= $item['reqLv'] ?></span>
          </div>
        </div>
        <a href="../user/skills.php" class="btn btn-outline btn-sm">+ Add</a>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Pie chart + Resources -->
  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card">
      <div class="section-title" style="margin-bottom:16px;">📊 Gap Overview</div>
      <div style="position:relative;height:210px;"><canvas id="gapChart"></canvas></div>
      <div style="display:flex;justify-content:center;gap:16px;margin-top:12px;font-size:12px;">
        <?php foreach ([['var(--success)','Have',count($have)],['var(--warn)','Partial',count($partial)],['var(--danger)','Missing',count($missing)]] as [$col,$lb,$cnt]): ?>
        <span style="display:flex;align-items:center;gap:5px;">
          <span style="width:10px;height:10px;background:<?= $col ?>;border-radius:2px;display:inline-block;"></span>
          <?= $lb ?> (<?= $cnt ?>)
        </span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <div class="section-title" style="margin-bottom:12px;">📚 Learning Resources</div>
      <?php
      $resources = [
        ['🎓','Coursera','University-grade online courses','https://coursera.org'],
        ['📖','Udemy','Affordable practical skill courses','https://udemy.com'],
        ['💻','freeCodeCamp','Free interactive coding curriculum','https://freecodecamp.org'],
        ['🧠','LeetCode','DSA & coding interview prep','https://leetcode.com'],
        ['🐙','GitHub','Open source projects & portfolio','https://github.com'],
        ['▶️','YouTube','Free tutorials on any skill','https://youtube.com'],
      ];
      foreach ($resources as [$ic,$name,$desc,$url]):
      ?>
      <div style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid var(--border);">
        <div style="font-size:18px;flex-shrink:0;"><?= $ic ?></div>
        <div style="flex:1;min-width:0;">
          <div style="font-size:13px;font-weight:600;"><?= $name ?></div>
          <div style="font-size:12px;color:var(--text2);"><?= $desc ?></div>
        </div>
        <a href="<?= $url ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Go →</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div style="display:flex;gap:12px;flex-wrap:wrap;">
  <a href="../user/skills.php"       class="btn btn-primary">⚡ Add Missing Skills →</a>
  <a href="../career/roadmap.php?career=<?= $careerSlug ?>" class="btn btn-accent">🛤️ View Roadmap →</a>
  <a href="recommendation.php"       class="btn btn-outline">← Career Match</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  animateProgressBars();
  applyChartDefaults();
  new Chart(document.getElementById('gapChart'),{
    type:'doughnut',
    data:{ labels:['Have','Partial','Missing'],
      datasets:[{ data:[<?= count($have) ?>,<?= count($partial) ?>,<?= count($missing) ?>],
        backgroundColor:['rgba(76,175,80,.8)','rgba(255,167,38,.8)','rgba(255,71,87,.8)'], borderWidth:0, hoverOffset:6 }]
    },
    options:{ responsive:true, maintainAspectRatio:false, cutout:'68%', plugins:{ legend:{ display:false } } }
  });
});
</script>
<?php include '../includes/footer.php'; ?>
