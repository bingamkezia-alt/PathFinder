<?php
// ============================================================
// PathFinder – Result Detail
// File: assessment/result_detail.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid = (int)$_SESSION['user_id'];
$rid = (int)($_GET['rid'] ?? 0);

$result = dbFetchOne(
    'SELECT r.*, c.name AS cat_name, c.icon AS cat_icon, c.slug
     FROM results r JOIN categories c ON r.category_id=c.id
     WHERE r.id=? AND r.user_id=?',
    'ii', $rid, $uid
);
if (!$result) redirect(APP_URL . '/assessment/result.php');

$answerLog = dbFetchAll(
    'SELECT ra.*, q.question, q.correct AS correct_ans,
            q.option_a, q.option_b, q.option_c, q.option_d
     FROM result_answers ra JOIN questions q ON ra.question_id=q.id
     WHERE ra.result_id=?', 'i', $rid
);

$score    = (float)$result['score'];
$correct  = (int)$result['correct_answers'];
$total    = (int)$result['total_questions'];
$wrong    = $total - $correct;
$mins     = floor($result['time_taken']/60);
$secs     = $result['time_taken']%60;
$grade    = $score>=90?'A+':($score>=80?'A':($score>=70?'B':($score>=60?'C':'D')));
$gColor   = percentColor($score);
$avgScore = (float)(dbFetchOne('SELECT COALESCE(AVG(score),0) AS a FROM results WHERE user_id=? AND category_id=?','ii',$uid,$result['category_id'])['a']??0);

$pageTitle = 'Test Result';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Score Hero -->
<div style="background:linear-gradient(135deg,var(--bg2),var(--bg3));border:1px solid var(--border);border-radius:var(--radius2);padding:32px;margin-bottom:24px;text-align:center;position:relative;overflow:hidden;">
  <div style="position:absolute;top:-30px;right:-30px;font-size:160px;opacity:.05;line-height:1;"><?= $result['cat_icon'] ?></div>
  <div style="font-size:14px;color:var(--text2);margin-bottom:10px;"><?= $result['cat_icon'] ?> <?= htmlspecialchars($result['cat_name']) ?> Assessment</div>
  <div style="font-size:76px;font-weight:900;line-height:1;color:<?= $gColor ?>;"><?= round($score) ?>%</div>
  <div style="font-size:26px;font-weight:700;color:<?= $gColor ?>;margin-top:4px;">Grade: <?= $grade ?></div>

  <div style="display:flex;justify-content:center;gap:36px;margin:22px 0;flex-wrap:wrap;">
    <?php foreach ([['✅','Correct',$correct,'var(--success)'],['❌','Wrong',$wrong,'var(--danger)'],['📝','Total',$total,'var(--text)'],['⏱️','Time',$mins.'m '.$secs.'s','var(--accent)']] as [$ic,$lb,$val,$col]): ?>
    <div style="text-align:center;">
      <div style="font-size:26px;font-weight:800;color:<?= $col ?>;"><?= $val ?></div>
      <div style="font-size:12px;color:var(--text2);margin-top:2px;"><?= $lb ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if ($result['career_match']): ?>
  <div style="background:var(--p-alpha);border:1px solid rgba(108,99,255,.3);border-radius:var(--radius);padding:14px 24px;display:inline-block;margin-top:4px;">
    <div style="font-size:12px;color:var(--text2);margin-bottom:3px;">🎯 Career Match</div>
    <div style="font-size:20px;font-weight:800;color:var(--primary2);"><?= htmlspecialchars($result['career_match']) ?></div>
  </div>
  <?php endif; ?>
</div>

<!-- Charts -->
<div class="grid-2" style="margin-bottom:24px;">
  <div class="card">
    <div class="section-title" style="margin-bottom:16px;">📊 Score Breakdown</div>
    <div style="position:relative;height:200px;"><canvas id="donutChart"></canvas></div>
    <div style="display:flex;justify-content:center;gap:20px;margin-top:12px;font-size:13px;">
      <span><span style="display:inline-block;width:10px;height:10px;background:var(--success);border-radius:2px;margin-right:5px;"></span>Correct (<?= $correct ?>)</span>
      <span><span style="display:inline-block;width:10px;height:10px;background:var(--danger);border-radius:2px;margin-right:5px;"></span>Wrong (<?= $wrong ?>)</span>
    </div>
  </div>
  <div class="card">
    <div class="section-title" style="margin-bottom:16px;">📈 vs Your Average</div>
    <div style="position:relative;height:200px;"><canvas id="compBar"></canvas></div>
  </div>
</div>

<!-- Answer Review -->
<div class="card" style="margin-bottom:24px;">
  <div class="section-header">
    <div><div class="section-title">📋 Answer Review</div><div class="section-sub">See what you got right and what you missed</div></div>
  </div>
  <?php foreach ($answerLog as $i => $log):
    $opts = ['a'=>$log['option_a'],'b'=>$log['option_b'],'c'=>$log['option_c'],'d'=>$log['option_d']];
  ?>
  <div style="padding:18px 0;border-bottom:1px solid var(--border);">
    <div style="display:flex;gap:10px;margin-bottom:12px;">
      <div style="width:28px;height:28px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;background:<?= $log['is_correct']?'rgba(76,175,80,.2)':'rgba(255,71,87,.2)' ?>;color:<?= $log['is_correct']?'var(--success)':'var(--danger)' ?>;"><?= $i+1 ?></div>
      <div style="font-size:14px;font-weight:600;line-height:1.5;"><?= htmlspecialchars($log['question']) ?></div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px;padding-left:38px;">
      <?php foreach ($opts as $key => $text):
        $bg = $clr = '';
        if ($key === $log['correct_ans'])                          { $bg='rgba(76,175,80,.15)'; $clr='var(--success)'; }
        elseif ($key === $log['user_answer'] && !$log['is_correct']){ $bg='rgba(255,71,87,.15)';  $clr='var(--danger)';  }
        else                                                        { $bg='var(--bg3)';           $clr='var(--text)';    }
      ?>
      <div style="background:<?= $bg ?>;color:<?= $clr ?>;padding:9px 12px;border-radius:var(--radius);font-size:13px;display:flex;align-items:center;gap:8px;">
        <span style="font-weight:700;opacity:.7;"><?= strtoupper($key) ?>.</span>
        <?= htmlspecialchars($text) ?>
        <?php if ($key === $log['correct_ans']): ?><span style="margin-left:auto;">✅</span><?php endif; ?>
        <?php if ($key === $log['user_answer'] && !$log['is_correct']): ?><span style="margin-left:auto;">❌</span><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (!$log['is_correct']): ?>
    <div style="margin-top:8px;padding-left:38px;font-size:13px;color:var(--text2);">
      💡 Correct: <strong style="color:var(--success);"><?= strtoupper($log['correct_ans']) ?> — <?= htmlspecialchars($opts[$log['correct_ans']]??'') ?></strong>
    </div>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>

<!-- Actions -->
<div class="card">
  <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;">
    <div>
      <div style="font-weight:700;font-size:16px;">What's next?</div>
      <div style="font-size:13px;color:var(--text2);margin-top:2px;">Explore your career match and build your roadmap</div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
      <a href="index.php" class="btn btn-outline">🔄 Retake Test</a>
      <a href="../career/recommendation.php" class="btn btn-primary">🎯 Career Match →</a>
      <a href="../cv_builder/index.php"      class="btn btn-accent">📄 Build CV →</a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  applyChartDefaults();
  new Chart(document.getElementById('donutChart'),{
    type:'doughnut',
    data:{ labels:['Correct','Wrong'], datasets:[{ data:[<?= $correct ?>,<?= $wrong ?>], backgroundColor:['rgba(76,175,80,.8)','rgba(255,71,87,.8)'], borderWidth:0, hoverOffset:6 }] },
    options:{ responsive:true, maintainAspectRatio:false, cutout:'72%', plugins:{ legend:{ display:false } } }
  });
  new Chart(document.getElementById('compBar'),{
    type:'bar',
    data:{
      labels:['Your Score','Your Average','Pass Mark'],
      datasets:[{ data:[<?= round($score) ?>,<?= round($avgScore) ?>,60],
        backgroundColor:['rgba(108,99,255,.8)','rgba(0,212,170,.7)','rgba(255,167,38,.6)'], borderRadius:8, borderSkipped:false }]
    },
    options:{ responsive:true, maintainAspectRatio:false,
      plugins:{ legend:{ display:false } },
      scales:{ y:{ min:0, max:100, grid:{ color:'rgba(255,255,255,.05)' } }, x:{ grid:{ display:false } } }
    }
  });
});
</script>
<?php include '../includes/footer.php'; ?>
