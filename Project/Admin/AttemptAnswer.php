<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Attempted Answers</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 40px;
  }
  h2 {
    text-align: center;
    color: #333;
  }
  table {
    border-collapse: collapse;
    width: 70%;
    margin: 20px auto;
    background-color: #fff;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
  }
  th, td {
    border: 1px solid #ccc;
    padding: 10px 15px;
    text-align: center;
  }
  th {
    background-color: #4CAF50;
    color: white;
  }
  .correct {
    color: green;
    font-weight: bold;
  }
  .wrong {
    color: red;
    font-weight: bold;
  }
</style>
</head>

<body>

<h2>Attempted Answers</h2>

<table>
  <tr>
    <th>SI No</th>
    <th>Selected Option</th>
    <th>Correct</th>
  </tr>

<?php
// Step 1: Connect to database
$conn = new mysqli("localhost", "root", "", "db_quizz");

// Step 2: Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 3: (Optional) Get attempt_id or user_id from URL
// Example: view_attempt_answers.php?user_id=4
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 4; // default user_id = 4

// Step 4: Fetch attempted answers
$sql = "SELECT answer_id, selected_option, is_correct 
        FROM tbl_attempt_answer 
        WHERE user_id = '$user_id'";

$result = $conn->query($sql);

// Step 5: Display data
$si = 1;
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    $correctText = ($row['is_correct'] == 1) ? "<span class='correct'>Yes</span>" : "<span class='wrong'>No</span>";
    echo "<tr>
            <td>{$si}</td>
            <td>{$row['selected_option']}</td>
            <td>{$correctText}</td>
          </tr>";
    $si++;
  }
} else {
  echo "<tr><td colspan='3'>No attempted answers found</td></tr>";
}

$conn->close();
?>

</table>

</body>
</html>
