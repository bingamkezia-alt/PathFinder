<?php
// ============================================================
// PathFinder – Learning Roadmap
// File: career/roadmap.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid        = (int)$_SESSION['user_id'];
$careerSlug = sanitize($_GET['career'] ?? '');

if (!$careerSlug) {
    $top = dbFetchOne('SELECT c.slug FROM results r JOIN categories c ON r.category_id=c.id WHERE r.user_id=? ORDER BY r.score DESC LIMIT 1','i',$uid);
    $map = ['development'=>'software-engineer','data-science'=>'data-scientist','design'=>'ui-ux-designer','aptitude'=>'product-manager'];
    $careerSlug = $map[$top['slug'] ?? ''] ?? 'software-engineer';
}

$careerNames = [
    'software-engineer'  =>'Software Engineer',
    'data-scientist'     =>'Data Scientist',
    'ui-ux-designer'     =>'UI/UX Designer',
    'ml-engineer'        =>'ML Engineer',
    'fullstack-developer'=>'Full Stack Developer',
    'product-manager'    =>'Product Manager',
];
if (!array_key_exists($careerSlug,$careerNames)) $careerSlug='software-engineer';
$selectedCareer = $careerNames[$careerSlug];

// ── Roadmap data ──────────────────────────────────────────────
$allRoadmaps = [
    'software-engineer'=>[
        ['phase'=>'Web Foundations','icon'=>'📚','status'=>'done','duration'=>'1–2 months','steps'=>['HTML5, CSS3, Responsive Design','JavaScript fundamentals (ES6+)','How browsers & HTTP work','Version control with Git & GitHub'],'resources'=>['MDN Web Docs','freeCodeCamp','JavaScript.info']],
        ['phase'=>'Backend with PHP','icon'=>'⚙️','status'=>'done','duration'=>'2–3 months','steps'=>['PHP syntax, OOP, error handling','MySQL CRUD, joins, indexing','REST API design & building','Sessions, auth, security basics'],'resources'=>['PHP Manual','MySQL Docs','Laracasts Free']],
        ['phase'=>'DSA & Architecture','icon'=>'🧩','status'=>'current','duration'=>'2–3 months','steps'=>['Data Structures & Algorithms','Design patterns (MVC, Singleton)','Unit & integration testing','Docker & deployment basics'],'resources'=>['LeetCode','GeeksforGeeks','CS50 Harvard']],
        ['phase'=>'Projects & Portfolio','icon'=>'🏗️','status'=>'upcoming','duration'=>'1–2 months','steps'=>['Build 3 full-stack projects','Deploy on Linux / cloud','Open-source contributions','Technical blog writing'],'resources'=>['GitHub','DigitalOcean','Dev.to']],
        ['phase'=>'Job Ready','icon'=>'💼','status'=>'upcoming','duration'=>'1 month','steps'=>['Resume & LinkedIn optimization','Mock technical interviews','System design basics','Apply to 20+ companies'],'resources'=>['Pramp','Interviewing.io','LinkedIn']],
    ],
    'data-scientist'=>[
        ['phase'=>'Math & Stats','icon'=>'📐','status'=>'done','duration'=>'1–2 months','steps'=>['Linear Algebra & Probability','Statistics & distributions','Hypothesis testing','SQL for data extraction'],'resources'=>['Khan Academy','StatQuest','Mode SQL Tutorial']],
        ['phase'=>'Python for Data','icon'=>'🐍','status'=>'done','duration'=>'2 months','steps'=>['Python fundamentals','NumPy & Pandas mastery','Matplotlib & Seaborn','Jupyter Notebook workflow'],'resources'=>['Kaggle Learn','Real Python','DataCamp']],
        ['phase'=>'Machine Learning','icon'=>'🤖','status'=>'current','duration'=>'2–3 months','steps'=>['Supervised: regression & classification','Unsupervised: clustering & PCA','Scikit-learn pipelines','Model evaluation & validation'],'resources'=>['Hands-On ML Book','fast.ai','Coursera ML Specialization']],
        ['phase'=>'Deep Learning','icon'=>'🧠','status'=>'upcoming','duration'=>'2 months','steps'=>['Neural networks & backprop','TensorFlow / PyTorch','CNNs for computer vision','NLP & transformer concepts'],'resources'=>['deeplearning.ai','PyTorch Tutorials','HuggingFace']],
        ['phase'=>'Portfolio & Jobs','icon'=>'📊','status'=>'upcoming','duration'=>'1 month','steps'=>['3 end-to-end Kaggle projects','Technical blog on Medium','Data Science interview prep','Apply to DS & analyst roles'],'resources'=>['Kaggle','Towards Data Science','LinkedIn']],
    ],
    'ui-ux-designer'=>[
        ['phase'=>'Design Principles','icon'=>'🎨','status'=>'done','duration'=>'1 month','steps'=>['Colour theory & typography','Gestalt principles','Visual hierarchy','Intro to Figma'],'resources'=>['Figma Learn','Canva Design School','GoodUI']],
        ['phase'=>'UX Research','icon'=>'🔍','status'=>'done','duration'=>'1–2 months','steps'=>['User research & surveys','Personas & empathy maps','Information architecture','Card sorting & tree testing'],'resources'=>['NN Group','UX Mastery','IxDF Courses']],
        ['phase'=>'UI Design','icon'=>'🖼️','status'=>'current','duration'=>'2 months','steps'=>['Wireframing techniques','High-fidelity Figma mockups','Design systems & components','Responsive & mobile-first design'],'resources'=>['Figma Community','Material Design','Apple HIG']],
        ['phase'=>'Prototyping & Testing','icon'=>'🧪','status'=>'upcoming','duration'=>'1–2 months','steps'=>['Interactive prototypes in Figma','Usability testing methods','Accessibility (WCAG 2.1)','Design handoff to devs'],'resources'=>['UserTesting','Maze.co','Zeplin']],
        ['phase'=>'Portfolio Launch','icon'=>'🚀','status'=>'upcoming','duration'=>'1 month','steps'=>['3 UX case studies','Behance / Dribbble portfolio','UX interview preparation','Apply to design roles'],'resources'=>['Behance','Dribbble','ADPList Mentorship']],
    ],
    'fullstack-developer'=>[
        ['phase'=>'Frontend Mastery','icon'=>'🖥️','status'=>'done','duration'=>'2 months','steps'=>['Advanced HTML5, CSS3, Grid/Flexbox','JavaScript ES6+, async/await','React.js fundamentals & hooks','State management basics'],'resources'=>['React Docs','CSS Tricks','javascript.info']],
        ['phase'=>'Backend Development','icon'=>'⚙️','status'=>'done','duration'=>'2 months','steps'=>['Node.js & Express REST APIs','PHP & MySQL backends','JWT authentication & sessions','Database design & optimization'],'resources'=>['Node Docs','Express Guide','PHP Manual']],
        ['phase'=>'DevOps Basics','icon'=>'🔧','status'=>'current','duration'=>'1–2 months','steps'=>['Git advanced: branching, PRs','Docker containerization','CI/CD with GitHub Actions','Nginx / Apache deployment'],'resources'=>['Docker Docs','GitHub Actions','DigitalOcean Tutorials']],
        ['phase'=>'Production Projects','icon'=>'📈','status'=>'upcoming','duration'=>'2 months','steps'=>['Full-stack e-commerce app','Real-time app with WebSockets','PWA & performance optimization','Code review & architecture patterns'],'resources'=>['freeCodeCamp Projects','GitHub','Web.dev']],
        ['phase'=>'Job Ready','icon'=>'💼','status'=>'upcoming','duration'=>'1 month','steps'=>['Portfolio with 4+ projects','DSA interview prep','System design basics','First job offer negotiation'],'resources'=>['Pramp','LeetCode','levels.fyi']],
    ],
    'ml-engineer'=>[
        ['phase'=>'ML Foundations','icon'=>'📐','status'=>'done','duration'=>'2 months','steps'=>['Statistics & probability','Python: NumPy, Pandas, Scikit-learn','Supervised & unsupervised learning','Model evaluation metrics'],'resources'=>['fast.ai','Kaggle Learn','StatQuest']],
        ['phase'=>'Deep Learning','icon'=>'🧠','status'=>'done','duration'=>'2 months','steps'=>['Neural networks & backprop','TensorFlow 2 / PyTorch','CNNs, RNNs, Transformers','Transfer learning & fine-tuning'],'resources'=>['deeplearning.ai','PyTorch Tutorials','Papers With Code']],
        ['phase'=>'MLOps & Production','icon'=>'🔧','status'=>'current','duration'=>'2 months','steps'=>['Docker & containerization','Model serving with FastAPI/Flask','MLflow experiment tracking','Cloud ML (AWS SageMaker / GCP)'],'resources'=>['MLflow Docs','AWS ML Blog','Made With ML']],
        ['phase'=>'Advanced AI','icon'=>'🚀','status'=>'upcoming','duration'=>'2 months','steps'=>['LLMs & prompt engineering','Vector databases & RAG','Distributed training','ML system design'],'resources'=>['HuggingFace','LangChain Docs','CS 329S Stanford']],
        ['phase'=>'Portfolio & Jobs','icon'=>'💼','status'=>'upcoming','duration'=>'1 month','steps'=>['3 deployed ML projects','Research blog or paper','ML engineer interview prep','Apply to AI/ML roles'],'resources'=>['arXiv','Kaggle','LinkedIn']],
    ],
    'product-manager'=>[
        ['phase'=>'PM Fundamentals','icon'=>'📋','status'=>'done','duration'=>'1 month','steps'=>['Product thinking & vision','User stories & requirements','Agile & Scrum methodology','Stakeholder management basics'],'resources'=>['Inspired Book','PM School','Coursera PM']],
        ['phase'=>'Analytics & Data','icon'=>'📊','status'=>'done','duration'=>'1–2 months','steps'=>['SQL for product analytics','Google Analytics & Mixpanel','A/B testing methodology','KPIs & OKRs framework'],'resources'=>['Mode Analytics','Amplitude Academy','Reforge']],
        ['phase'=>'Design & UX','icon'=>'🎨','status'=>'current','duration'=>'1–2 months','steps'=>['Design thinking process','User interviews & research','Wireframing with Figma','UX writing basics'],'resources'=>['IDEO Design Thinking','Figma Basics','NN Group']],
        ['phase'=>'Technical Literacy','icon'=>'⚙️','status'=>'upcoming','duration'=>'1 month','steps'=>['How the web & APIs work','Understanding engineering estimates','Reading technical documentation','Working with engineering teams'],'resources'=>['Web Dev Simplified','Codecademy','The Pragmatic PM']],
        ['phase'=>'Portfolio & Jobs','icon'=>'💼','status'=>'upcoming','duration'=>'1 month','steps'=>['PM portfolio case studies','Product sense interview prep','Estimation & metrics practice','Apply to APM / PM roles'],'resources'=>['Exponent','PM Interview','LinkedIn']],
    ],
];

$roadmap = $allRoadmaps[$careerSlug] ?? $allRoadmaps['software-engineer'];
$doneCount = count(array_filter($roadmap, fn($p)=>$p['status']==='done'));
$currCount = count(array_filter($roadmap, fn($p)=>$p['status']==='current'));
$total     = count($roadmap);
$pct       = $total ? (int)round(($doneCount + $currCount * 0.5) / $total * 100) : 0;

$pageTitle = 'Learning Roadmap';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Header card -->
<div class="glass-card" style="margin-bottom:24px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
  <div style="flex:1;">
    <div class="section-title">🛤️ Your Learning Roadmap</div>
    <div class="section-sub" style="margin-top:4px;">Step-by-step plan for <strong><?= htmlspecialchars($selectedCareer) ?></strong></div>
  </div>
  <form method="GET" style="display:flex;gap:10px;align-items:center;">
    <label class="form-label" style="margin:0;white-space:nowrap;">Track:</label>
    <select class="form-control" name="career" onchange="this.form.submit()" style="width:auto;">
      <?php foreach ($careerNames as $slug => $name): ?>
      <option value="<?= $slug ?>" <?= $slug===$careerSlug?'selected':'' ?>><?= $name ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</div>

<!-- Progress -->
<div class="card" style="margin-bottom:24px;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
    <div>
      <div style="font-size:16px;font-weight:700;">Overall Progress</div>
      <div style="font-size:13px;color:var(--text2);"><?= $doneCount ?> of <?= $total ?> phases complete</div>
    </div>
    <div style="font-size:30px;font-weight:900;color:var(--primary2);"><?= $pct ?>%</div>
  </div>
  <div class="progress" style="height:10px;">
    <div class="progress-bar" data-width="<?= $pct ?>" style="width:0;height:10px;"></div>
  </div>
  <div style="display:flex;gap:20px;margin-top:10px;font-size:12px;color:var(--text2);flex-wrap:wrap;">
    <span>✅ <?= $doneCount ?> Completed</span>
    <span>🔄 <?= $currCount ?> In Progress</span>
    <span>⏳ <?= $total - $doneCount - $currCount ?> Upcoming</span>
  </div>
</div>

<!-- Roadmap steps -->
<div class="roadmap-wrap">
  <div class="roadmap-line"></div>
  <?php foreach ($roadmap as $i => $phase): ?>
  <div class="roadmap-step">
    <div class="roadmap-dot <?= $phase['status'] ?>">
      <?php if ($phase['status']==='done'): ?>✓
      <?php else: ?><?= $phase['icon'] ?><?php endif; ?>
    </div>
    <div class="roadmap-body" style="<?= $phase['status']==='current' ? 'border-color:var(--primary);' : '' ?>">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;">
        <div>
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
            <span class="badge badge-<?= $phase['status']==='done'?'success':($phase['status']==='current'?'primary':'gray') ?>">Phase <?= $i+1 ?></span>
            <span class="badge badge-<?= $phase['status']==='done'?'success':($phase['status']==='current'?'warn':'gray') ?>" style="font-size:11px;">
              <?= $phase['status']==='done' ? '✅ Completed' : ($phase['status']==='current' ? '🔄 In Progress' : '⏳ Upcoming') ?>
            </span>
          </div>
          <div class="roadmap-title"><?= $phase['icon'] ?> <?= htmlspecialchars($phase['phase']) ?></div>
          <div class="roadmap-sub">⏱️ Est. time: <?= htmlspecialchars($phase['duration']) ?></div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 180px;gap:16px;align-items:start;">
        <div>
          <div style="font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">Learning Goals</div>
          <ul style="display:flex;flex-direction:column;gap:6px;">
            <?php foreach ($phase['steps'] as $step): ?>
            <li style="font-size:13.5px;display:flex;align-items:flex-start;gap:8px;line-height:1.4;">
              <span style="color:<?= $phase['status']==='done'?'var(--success)':($phase['status']==='current'?'var(--primary2)':'var(--text3)') ?>;flex-shrink:0;margin-top:2px;font-size:12px;">
                <?= $phase['status']==='done'?'✓':'›' ?>
              </span>
              <?= htmlspecialchars($step) ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div>
          <div style="font-size:11px;font-weight:700;color:var(--text3);text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">Resources</div>
          <?php foreach ($phase['resources'] as $res): ?>
          <div style="font-size:12.5px;color:var(--text2);display:flex;align-items:center;gap:6px;margin-bottom:5px;">
            📖 <?= htmlspecialchars($res) ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div style="margin-top:8px;display:flex;gap:12px;flex-wrap:wrap;">
  <a href="recommendation.php"                             class="btn btn-primary">🎯 Career Match →</a>
  <a href="skill_gap.php?career=<?= $careerSlug ?>"        class="btn btn-accent">📉 Skill Gap →</a>
  <a href="../cv_builder/index.php"                        class="btn btn-outline">📄 Build CV →</a>
</div>

<script>document.addEventListener('DOMContentLoaded',animateProgressBars);</script>
<?php include '../includes/footer.php'; ?>
