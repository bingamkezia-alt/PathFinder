<?php
// ============================================================
// PathFinder – Take Test
// File: assessment/take_test.php
// ============================================================
require_once '../config/config.php';
requireLogin();
$uid   = (int)$_SESSION['user_id'];
$catId = (int)($_GET['cat'] ?? 0);
if (!$catId) redirect(APP_URL . '/assessment/index.php');

$category  = dbFetchOne('SELECT * FROM categories WHERE id=?', 'i', $catId);
if (!$category) redirect(APP_URL . '/assessment/index.php');

$questions = dbFetchAll('SELECT * FROM questions WHERE category_id=? ORDER BY RAND() LIMIT 10', 'i', $catId);
if (empty($questions)) {
    flashMsg('error','No questions in this category yet.');
    redirect(APP_URL . '/assessment/index.php');
}

$_SESSION['test_cat']   = $catId;
$_SESSION['test_qids']  = array_column($questions, 'id');
$_SESSION['test_start'] = time();

$pageTitle = $category['name'] . ' Assessment';
$depth     = '../';
include '../includes/header.php';
?>

<!-- Sticky timer bar -->
<div style="position:sticky;top:62px;z-index:80;background:var(--bg2);border-bottom:1px solid var(--border);padding:12px 0;margin:-28px -28px 28px;">
  <div style="padding:0 28px;">
    <div class="timer-display">
      <div style="display:flex;align-items:center;gap:12px;">
        <span style="font-size:15px;font-weight:600;"><?= $category['icon'] ?> <?= htmlspecialchars($category['name']) ?></span>
        <span class="badge badge-primary"><?= count($questions) ?> Questions</span>
      </div>
      <div id="timerDisplay" class="timer-clock">15:00</div>
    </div>
    <div class="timer-strip"><div class="timer-fill" id="timerFill" style="width:100%;"></div></div>
    <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text2);margin-top:4px;">
      <span>Q <span id="currentQ">1</span> / <?= count($questions) ?></span>
      <span>Answered: <span id="answeredCount">0</span> / <?= count($questions) ?></span>
    </div>
  </div>
</div>

<form method="POST" action="submit.php" id="testForm" onsubmit="return confirmSubmit()">
  <input type="hidden" name="cat_id"    value="<?= $catId ?>">
  <input type="hidden" name="total"     value="<?= count($questions) ?>">
  <input type="hidden" name="time_taken" id="timeTaken" value="0">

  <?php foreach ($questions as $idx => $q): ?>
  <div class="q-card" id="qcard_<?= $q['id'] ?>" data-q="<?= $q['id'] ?>">
    <div class="q-number">
      Question <?= $idx + 1 ?> of <?= count($questions) ?>
      <span class="badge badge-<?= $q['difficulty']==='Easy'?'success':($q['difficulty']==='Hard'?'danger':'warn') ?>" style="margin-left:8px;"><?= $q['difficulty'] ?></span>
    </div>
    <div class="q-text"><?= htmlspecialchars($q['question']) ?></div>
    <input type="hidden" name="answers[<?= $q['id'] ?>]" id="ans_<?= $q['id'] ?>" value="">
    <div class="q-options">
      <?php foreach (['a'=>'A','b'=>'B','c'=>'C','d'=>'D'] as $key => $letter): ?>
      <div class="option" onclick="selectOption(this,<?= $q['id'] ?>,'<?= $key ?>')" data-q="<?= $q['id'] ?>">
        <div class="opt-letter"><?= $letter ?></div>
        <div><?= htmlspecialchars($q['option_'.$key]) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endforeach; ?>

  <div style="display:flex;gap:12px;justify-content:space-between;align-items:center;margin-top:8px;">
    <a href="index.php" class="btn btn-outline" onclick="return confirm('Leave test? All progress will be lost.')">← Exit</a>
    <button type="submit" class="btn btn-accent btn-lg">Submit Test 🚀</button>
  </div>
</form>

<script>
let answered = 0;
const totalQ = <?= count($questions) ?>;
const startTS = Date.now();

document.addEventListener('DOMContentLoaded', () => {
  startTimer(900, () => {
    document.getElementById('timeTaken').value = 900;
    document.getElementById('testForm').submit();
  });
});

// Override selectOption to track answered count
const _origSelect = window.selectOption;
window.selectOption = function(el, qid, ans) {
  const wasEmpty = document.getElementById('ans_' + qid).value === '';
  _origSelect(el, qid, ans);
  if (wasEmpty) {
    answered++;
    document.getElementById('answeredCount').textContent = answered;
  }
};

function confirmSubmit() {
  const unanswered = totalQ - answered;
  if (unanswered > 0 && !confirm(unanswered + ' question(s) unanswered. Submit anyway?')) return false;
  document.getElementById('timeTaken').value = Math.round((Date.now() - startTS) / 1000);
  return true;
}

// Track current question via IntersectionObserver
const cards = document.querySelectorAll('.q-card');
new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      document.getElementById('currentQ').textContent = [...cards].indexOf(e.target) + 1;
    }
  });
}, { threshold: 0.6 }).observe.apply(null, cards);
cards.forEach(c => new IntersectionObserver(entries => {
  if (entries[0].isIntersecting) document.getElementById('currentQ').textContent = [...cards].indexOf(c) + 1;
}, { threshold: 0.6 }).observe(c));
</script>

<?php include '../includes/footer.php'; ?>
