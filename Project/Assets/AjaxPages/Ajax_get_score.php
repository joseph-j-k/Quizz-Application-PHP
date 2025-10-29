<?php
include('../Connections/Connections.php');
session_start();
$user_id = $_SESSION['uid'];

// Count how many answers are correct for this user
$query = "SELECT COUNT(*) AS score FROM tbl_attempt_answer WHERE user_id='$user_id' AND is_correct=1";
$result = $con->query($query);
$row = $result->fetch_assoc();

echo $row['score'];
?>
