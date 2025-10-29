<?php
include('../Connections/Connections.php');
session_start();

$user_id = $_SESSION['uid'];
$quiz_id = $_POST['quiz_id'];

$query = "SELECT a.question_id, a.selected_option, q.correct_option 
          FROM tbl_attempt_answer a
          INNER JOIN tbl_questions q ON a.question_id = q.question_id
          WHERE a.user_id='$user_id' AND q.quizz_id='$quiz_id'";

$res = $con->query($query);

$data = [];
while($row = $res->fetch_assoc()){
    $data[$row['question_id']] = [
        'selected_option' => $row['selected_option'],
        'correct_option' => $row['correct_option']
    ];
}

echo json_encode($data);
?>
