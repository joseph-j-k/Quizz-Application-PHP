<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');
session_start();
include('../Connections/Connections.php');

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/ajax_error.log');

$user_id = $_SESSION['uid'] ?? 0;
$quiz_id = $_POST['quiz_id'] ?? 0;

if (!$quiz_id || !$user_id) {
    echo json_encode(['status'=>'error','message'=>'Invalid session or quiz']);
    exit;
}

$score_sql = "SELECT COUNT(*) AS score FROM tbl_attempt_answer a
INNER JOIN tbl_questions q ON a.question_id=q.question_id
WHERE a.user_id='$user_id' AND q.quizz_id='$quiz_id' AND a.is_correct=1";
$score_res = $con->query($score_sql);
$score = $score_res ? ($score_res->fetch_assoc()['score'] ?? 0) : 0;

$total_sql = "SELECT COUNT(*) AS total FROM tbl_questions WHERE quizz_id='$quiz_id'";
$total_res = $con->query($total_sql);
$total = $total_res ? ($total_res->fetch_assoc()['total'] ?? 0) : 0;

$title_res = $con->query("SELECT quizz_title FROM tbl_quizz_title WHERE quizz_id='$quiz_id'");
$title = $title_res->fetch_assoc()['quizz_title'] ?? 'Untitled Quiz';

$percentage = ($total>0)?round(($score/$total)*100,2):0;
$date = date('Y-m-d H:i:s');

$con->query("INSERT INTO tbl_attempts (user_id, quizz_id, attempt_score, attempt_date)
             VALUES ('$user_id','$quiz_id','$score','$date')");

echo json_encode([
    'status'=>'success',
    'quizz_title'=>$title,
    'score'=>$score,
    'total'=>$total,
    'percentage'=>$percentage
], JSON_UNESCAPED_UNICODE);
exit;
?>
