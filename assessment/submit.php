<?php
// ============================================================
// PathFinder – Submit & Score Test (PHP Rule Engine)
// File: assessment/submit.php
// ============================================================
require_once '../config/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(APP_URL . '/assessment/index.php');

$uid       = (int)$_SESSION['user_id'];
$catId     = (int)($_POST['cat_id']    ?? 0);
$total     = (int)($_POST['total']     ?? 0);
$timeTaken = (int)($_POST['time_taken'] ?? 0);
$answers   = $_POST['answers'] ?? [];
$qids      = $_SESSION['test_qids'] ?? [];

if (!$catId || !$total || empty($qids)) redirect(APP_URL . '/assessment/index.php');

// Fetch correct answers
$ph        = implode(',', array_fill(0, count($qids), '?'));
$types     = str_repeat('i', count($qids));
$questions = dbFetchAll("SELECT id,correct FROM questions WHERE id IN ($ph)", $types, ...$qids);

// ── Score calculation ─────────────────────────────────────────
$correct    = 0;
$answerLog  = [];
foreach ($questions as $q) {
    $userAns   = strtolower(trim($answers[$q['id']] ?? ''));
    $isCorrect = (int)($userAns === $q['correct']);
    if ($isCorrect) $correct++;
    $answerLog[] = ['question_id' => $q['id'], 'user_answer' => $userAns, 'is_correct' => $isCorrect];
}
$score    = $total > 0 ? round(($correct / $total) * 100, 2) : 0;
$category = dbFetchOne('SELECT slug, name FROM categories WHERE id=?', 'i', $catId);
$slug     = $category['slug'] ?? '';

// ── PHP Rule-based Career Recommendation ─────────────────────
// Rule: based on category slug + score threshold
if ($slug === 'development') {
    if      ($score >= 80) $careerMatch = 'Software Engineer';
    elseif  ($score >= 60) $careerMatch = 'Web Developer';
    elseif  ($score >= 40) $careerMatch = 'Junior Developer';
    else                   $careerMatch = 'Tech Enthusiast';
} elseif ($slug === 'data-science') {
    if      ($score >= 80) $careerMatch = 'Data Scientist';
    elseif  ($score >= 60) $careerMatch = 'Data Analyst';
    elseif  ($score >= 40) $careerMatch = 'Business Analyst';
    else                   $careerMatch = 'Data Learner';
} elseif ($slug === 'design') {
    if      ($score >= 80) $careerMatch = 'UI/UX Designer';
    elseif  ($score >= 60) $careerMatch = 'Graphic Designer';
    elseif  ($score >= 40) $careerMatch = 'Junior Designer';
    else                   $careerMatch = 'Creative Learner';
} elseif ($slug === 'aptitude') {
    if      ($score >= 80) $careerMatch = 'Systems Analyst';
    elseif  ($score >= 60) $careerMatch = 'Product Manager';
    elseif  ($score >= 40) $careerMatch = 'Business Strategist';
    else                   $careerMatch = 'Critical Thinker';
} else {
    $careerMatch = $score >= 70 ? 'Software Engineer' : 'Tech Learner';
}

// ── Save result ───────────────────────────────────────────────
$resultId = dbInsert(
    'INSERT INTO results (user_id,category_id,total_questions,correct_answers,score,time_taken,career_match) VALUES (?,?,?,?,?,?,?)',
    'iiiddis', $uid, $catId, $total, $correct, $score, $timeTaken, $careerMatch
);

if ($resultId) {
    foreach ($answerLog as $log) {
        dbInsert('INSERT INTO result_answers (result_id,question_id,user_answer,is_correct) VALUES (?,?,?,?)',
            'iisi', $resultId, $log['question_id'], $log['user_answer'], $log['is_correct']);
    }
}

// Notification
$emoji = $score >= 80 ? '🏆' : ($score >= 60 ? '✅' : '💪');
addNotification($uid, "{$emoji} {$category['name']} test — Score: {$score}%  Career: {$careerMatch}", $emoji);

// Clean session
unset($_SESSION['test_qids'], $_SESSION['test_cat'], $_SESSION['test_start']);

redirect(APP_URL . '/assessment/result_detail.php?rid=' . $resultId);
