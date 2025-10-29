<?php
include('../Connections/Connections.php');
session_start();

$user_id = $_SESSION['uid'];
$question_id = $_POST['question_id'];
$selected_option = $_POST['selected_option'];
$correct_option = $_POST['correct_option'];

$is_correct = ($selected_option === $correct_option) ? 1 : 0;

// ✅ Check if record exists
$check = "SELECT * FROM tbl_attempt_answer WHERE user_id='$user_id' AND question_id='$question_id'";
$res = $con->query($check);

if($res->num_rows > 0){
    // Update existing answer
    $update = "UPDATE tbl_attempt_answer 
               SET selected_option='$selected_option', is_correct='$is_correct' 
               WHERE user_id='$user_id' AND question_id='$question_id'";
    $con->query($update);
} else {
    // Insert new answer
    $insert = "INSERT INTO tbl_attempt_answer (user_id, question_id, selected_option, is_correct) 
               VALUES ('$user_id', '$question_id', '$selected_option', '$is_correct')";
    $con->query($insert);
}

echo json_encode(["status" => "saved"]);
?>
