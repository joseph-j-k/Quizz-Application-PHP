<?php
$db="db_quizz";
$username="root";
$password="";
$server="localhost";
$con=mysqli_connect($server,$username,$password,$db);
if (!$con) {
   echo "Connection Failed";
}
?> 