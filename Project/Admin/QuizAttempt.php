<?php include("Head.php"); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Quiz Attempts</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  }
  table {
    border-collapse: collapse;
    width: 70%;
    margin: 0 auto;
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
  h2 {
    text-align: center;
    color: #333;
  }
</style>
</head>

<body>
<h2 style="margin-top: 150px">Quiz Attempts</h2>

<table>
  <tr>
    <th>SI No</th>
    <th>User Name</th>
    <th>Quiz Title</th>
    <th>Selected Option</th>
    <th>Attempt Score</th>
    <th>Attempt Date</th>
  </tr>

<?php
// Step 1: Connect to MySQL
$conn = new mysqli("localhost", "root", "", "db_quizz");

// Step 2: Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Step 3: Get data from tbl_attempts + related tables
$sql = "
  SELECT 
    a.attempt_id,
    u.user_name,
    q.quizz_title,
    a.attempt_score,
    a.attempt_date,
    an.selected_option
  FROM tbl_attempts a
  INNER JOIN tbl_user u ON a.user_id = u.user_id
  INNER JOIN tbl_quizz_title q ON a.quizz_id = q.quizz_id
  INNER JOIN tbl_attempt_answer an ON u.user_id = an.user_id
  ORDER BY a.attempt_date DESC
";
$result = $conn->query($sql);

// Step 4: Display results
$si = 1;
if ($result->num_rows > 0) {
  while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$si}</td>
            <td>{$row['user_name']}</td>
            <td>{$row['quizz_title']}</td>
            <td>{$row['selected_option']}</td>
            <td>{$row['attempt_score']}</td>
            <td>{$row['attempt_date']}</td>
          </tr>";
    $si++;
  }
} else {
  echo "<tr><td colspan='5'>No attempts found</td></tr>";
}

$conn->close();
?>

</table>
</body>
</html>
<?php include("Foot.php"); ?>
