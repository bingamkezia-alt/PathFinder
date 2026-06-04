<?php
// ============================================================
// PathFinder – Admin: Manage Questions
// File: admin/questions.php
// ============================================================
require_once '../config/config.php';
requireAdmin();

$error = $success = '';

// Delete
if (isset($_GET['action']) && $_GET['action']==='delete' && isset($_GET['id'])) {
    dbExecute('DELETE FROM questions WHERE id=?', 'i', (int)$_GET['id']);
    $success = '✅ Question deleted.';
}

// Save (add / edit)
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $qid    = (int)($_POST['question_id'] ?? 0);
    $catId  = (int)($_POST['category_id'] ?? 0);
    $q      = sanitize($_POST['question']    ?? '');
    $oa     = sanitize($_POST['option_a']    ?? '');
    $ob     = sanitize($_POST['option_b']    ?? '');
    $oc     = sanitize($_POST['option_c']    ?? '');
    $od     = sanitize($_POST['option_d']    ?? '');
    $cor    = sanitize($_POST['correct']     ?? 'a');
    $diff   = sanitize($_POST['difficulty']  ?? 'Medium');

    if (!$catId || !$q || !$oa || !$ob || !$oc || !$od) {
        $error = 'All fields are required.';
    } elseif (!in_array($cor,['a','b','c','d'])) {
        $error = 'Correct answer must be a, b, c or d.';
    } else {
        if ($qid) {
            dbExecute('UPDATE questions SET category_id=?,question=?,option_a=?,option_b=?,option_c=?,option_d=?,correct=?,difficulty=? WHERE id=?',
                'issssssi', $catId,$q,$oa,$ob,$oc,$od,$cor,$diff,$qid);
            $success = '✅ Question updated.';
        } else {
            dbInsert('INSERT INTO questions (category_id,question,option_a,option_b,option_c,option_d,correct,difficulty) VALUES (?,?,?,?,?,?,?,?)',
                'issssss', $catId,$q,$oa,$ob,$oc,$od,$cor,$diff);
            $success = '✅ Question added.';
        }
    }
}

// Load for edit
$editQ      = isset($_GET['edit']) ? dbFetchOne('SELECT * FROM questions WHERE id=?','i',(int)$_GET['edit']) : null;
$categories = dbFetchAll('SELECT * FROM categories ORDER BY id');
$filterCat  = (int)($_GET['cat'] ?? 0);
$questions  = $filterCat
    ? dbFetchAll('SELECT q.*, c.name AS cat_name FROM questions q JOIN categories c ON q.category_id=c.id WHERE q.category_id=? ORDER BY q.id DESC','i',$filterCat)
    : dbFetchAll('SELECT q.*, c.name AS cat_name FROM questions q JOIN categories c ON q.category_id=c.id ORDER BY q.id DESC');

$pageTitle = 'Manage Questions';
$depth     = '../';
include '../includes/header.php';
?>

<?php if ($error):   echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
<?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>

<div style="display:grid;grid-template-columns:400px 1fr;gap:24px;align-items:start;">

  <!-- Form Panel -->
  <div class="card" style="position:sticky;top:70px;">
    <div class="section-title" style="margin-bottom:18px;"><?= $editQ?'✏️ Edit Question':'➕ Add New Question' ?></div>
    <form method="POST">
      <input type="hidden" name="question_id" value="<?= $editQ['id']??0 ?>">
      <div class="form-group">
        <label class="form-label">Category *</label>
        <select class="form-control" name="category_id" required>
          <option value="">Select category</option>
          <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($editQ['category_id']??$filterCat)==$c['id']?'selected':'' ?>><?= $c['icon'] ?> <?= htmlspecialchars($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Question *</label>
        <textarea class="form-control" name="question" rows="3" placeholder="Enter question text..." required><?= htmlspecialchars($editQ['question']??'') ?></textarea>
      </div>
      <?php foreach (['a','b','c','d'] as $opt): ?>
      <div class="form-group">
        <label class="form-label">Option <?= strtoupper($opt) ?> *</label>
        <input class="form-control" type="text" name="option_<?= $opt ?>" placeholder="Option <?= strtoupper($opt) ?>..." required
               value="<?= htmlspecialchars($editQ['option_'.$opt]??'') ?>">
      </div>
      <?php endforeach; ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Correct Answer *</label>
          <select class="form-control" name="correct" required>
            <?php foreach (['a','b','c','d'] as $opt): ?>
            <option value="<?= $opt ?>" <?= ($editQ['correct']??'')===$opt?'selected':'' ?>>Option <?= strtoupper($opt) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Difficulty</label>
          <select class="form-control" name="difficulty">
            <?php foreach (['Easy','Medium','Hard'] as $d): ?>
            <option value="<?= $d ?>" <?= ($editQ['difficulty']??'Medium')===$d?'selected':'' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="btn btn-primary"><?= $editQ?'✓ Update':'+ Add Question' ?></button>
        <?php if ($editQ): ?><a href="questions.php" class="btn btn-outline">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Questions List -->
  <div class="card">
    <div class="section-header">
      <div><div class="section-title">❓ Question Bank</div><div class="section-sub"><?= count($questions) ?> questions</div></div>
    </div>

    <!-- Category filter tabs -->
    <div style="display:flex;gap:7px;margin-bottom:18px;flex-wrap:wrap;">
      <a href="questions.php" class="btn btn-sm btn-<?= !$filterCat?'primary':'outline' ?>">All (<?= array_sum(array_column($categories,'id')!==null?array_map(fn($c)=>(int)dbFetchOne('SELECT COUNT(*) AS c FROM questions WHERE category_id=?','i',$c['id'])['c'],$categories):[]) ?>)</a>
      <?php foreach ($categories as $c):
        $cnt = (int)(dbFetchOne('SELECT COUNT(*) AS c FROM questions WHERE category_id=?','i',$c['id'])['c']??0); ?>
      <a href="questions.php?cat=<?= $c['id'] ?>" class="btn btn-sm btn-<?= $filterCat===(int)$c['id']?'primary':'outline' ?>"><?= $c['icon'] ?> <?= $c['name'] ?> (<?= $cnt ?>)</a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>#</th><th>Question</th><th>Category</th><th>Difficulty</th><th>Answer</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($questions as $i => $q): ?>
          <tr>
            <td style="color:var(--text2);"><?= $i+1 ?></td>
            <td style="max-width:260px;font-size:13px;line-height:1.4;"><?= htmlspecialchars(mb_substr($q['question'],0,80)) ?><?= mb_strlen($q['question'])>80?'…':'' ?></td>
            <td><span class="badge badge-primary" style="font-size:11px;"><?= htmlspecialchars($q['cat_name']) ?></span></td>
            <td><span class="badge badge-<?= $q['difficulty']==='Easy'?'success':($q['difficulty']==='Hard'?'danger':'warn') ?>"><?= $q['difficulty'] ?></span></td>
            <td><span style="font-size:16px;font-weight:800;color:var(--success);"><?= strtoupper($q['correct']) ?></span></td>
            <td>
              <div style="display:flex;gap:6px;">
                <a href="questions.php?edit=<?= $q['id'] ?>" class="btn btn-outline btn-sm">✏️ Edit</a>
                <a href="questions.php?action=delete&id=<?= $q['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this question?')">🗑️</a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($questions)): ?>
          <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text2);">No questions found. Add one using the form.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
@media(max-width:900px){
  div[style*="grid-template-columns:400px"]{grid-template-columns:1fr !important;}
}
</style>
<?php include '../includes/footer.php'; ?>
