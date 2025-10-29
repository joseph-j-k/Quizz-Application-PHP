<?php
session_start();
include('../Assets/Connections/Connections.php');

if(isset($_POST['btn_submit'])){
    $question = $_POST['sel_question'];
    $optiona = $_POST['txt_optiona'];
    $optionb = $_POST['txt_optionb'];
    $optionc = $_POST['txt_optionc'];
    $optiond = $_POST['txt_optiond'];
    $correct = $_POST['txt_correctoption'];
    $insertQuery = "insert into tbl_quizzbody(question_id,option_a,option_b,option_c,option_d,correct_option) VALUES('".$question."','".$optiona."','".$optionb."','".$optionc."','".$optiond."','".$correct."')";
    if($con->query($insertQuery)){
        ?>
        <script>
        alert("Options Inserted Successfully");
        window.location="Add_quiz_options.php";
        </script>
        <?php
    }
}

if(isset($_GET['did'])){
    $delQuery = "delete from tbl_quizzbody where body_id ='".$_GET['did']."'";
    if($con->query($delQuery)){
        ?> 
        <script>
        alert("Options Deleted Successfully");
        window.location="Add_quiz_options.php";
        </script>
        <?php  
    }
}
?>
<?php include("Head.php"); ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Quiz Options</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
}

h1 {
    text-align: center;
    color: #ffffff;
    margin: 30px 0;
    font-size: 2.5em;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

form {
    max-width: 1600px;
    margin: 0 auto;
}

table {
    width: 100%;
    max-width: 900px;
    margin: 0 auto 40px;
    background: #ffffff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    border-collapse: collapse;
}

table td {
    padding: 15px 20px;
    border: none;
}

table tr:first-child td {
    background: #667eea;
    color: #ffffff;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
}

table tr:nth-child(even) {
    background: #f8f9fa;
}

input[type="text"],
select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 14px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: all 0.3s ease;
    outline: none;
}

input[type="text"]:focus,
select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

select {
    cursor: pointer;
    background-color: #ffffff;
}

input[type="submit"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #ffffff;
    padding: 12px 40px;
    border: none;
    border-radius: 25px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

input[type="submit"]:active {
    transform: translateY(0);
}

a {
    color: #dc3545;
    text-decoration: none;
    font-weight: bold;
    padding: 8px 16px;
    border-radius: 5px;
    transition: all 0.3s ease;
    display: inline-block;
}

a:hover {
    background: #dc3545;
    color: #ffffff;
    transform: scale(1.05);
}

.view-table {
    margin-top: 50px;
    max-width: 1500px;
}

.view-table td {
    text-align: center;
    font-size: 13px;
}

.view-table tr:first-child {
    background: #764ba2;
}

.view-table td:nth-child(3) {
    text-align: left;
    max-width: 250px;
    word-wrap: break-word;
}

.option-label {
    background: #667eea;
    color: white;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 11px;
    font-weight: bold;
    display: inline-block;
    margin-right: 5px;
}

.correct-badge {
    background: #28a745;
    color: white;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
}

@media (max-width: 1200px) {
    .view-table {
        font-size: 11px;
    }
    
    .view-table td {
        padding: 10px 8px;
    }
}

@media (max-width: 768px) {
    h1 {
        font-size: 1.8em;
    }
    
    table {
        font-size: 14px;
    }
    
    table td {
        padding: 10px;
    }
    
    .view-table {
        font-size: 10px;
        overflow-x: auto;
        display: block;
    }
}
</style>
</head>

<body>
<h1 style="margin-top:100px">Add Quiz Options</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td width="180">Question</td>
      <td>
        <select name="sel_question" id="sel_question" required>
          <option value="">Select Question</option>
          <?php
            $selQuery = "select q.*, t.quizz_title from tbl_questions q inner join tbl_quizz_title t on q.quizz_id = t.quizz_id where q.admin_id = '".$_SESSION["aid"]."'";
            $data = $con->query($selQuery);
            while($row = $data->fetch_assoc()){
          ?>
            <option value="<?php echo $row['question_id']?>">[<?php echo $row['quizz_title']?>] <?php echo substr($row['question_text'], 0, 60)?>...</option>
          <?php
            }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Option A</td>
      <td>
        <input type="text" name="txt_optiona" id="txt_optiona" required placeholder="Enter option A" />
      </td>
    </tr>
    <tr>
      <td>Option B</td>
      <td>
        <input type="text" name="txt_optionb" id="txt_optionb" required placeholder="Enter option B" />
      </td>
    </tr>
    <tr>
      <td>Option C</td>
      <td>
        <input type="text" name="txt_optionc" id="txt_optionc" required placeholder="Enter option C" />
      </td>
    </tr>
    <tr>
      <td>Option D</td>
      <td>
        <input type="text" name="txt_optiond" id="txt_optiond" required placeholder="Enter option D" />
      </td>
    </tr>
    <tr>
      <td>Correct Option</td>
      <td>
        <select name="txt_correctoption" id="txt_correctoption" required>
          <option value="">Select Correct Option</option>
          <option value="A">Option A</option>
          <option value="B">Option B</option>
          <option value="C">Option C</option>
          <option value="D">Option D</option>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: center; padding: 20px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  
  <h1>View Quiz Options</h1>
  <table class="view-table">
    <tr>
      <td>SL NO</td>
      <td>Quiz Title</td>
      <td>Question</td>
      <td>Option A</td>
      <td>Option B</td>
      <td>Option C</td>
      <td>Option D</td>
      <td>Correct Option</td>
      <td>Action</td>
    </tr>
    <?php
    $i = 0;
    $selectQuizOption = "select * from tbl_quizzbody b inner join tbl_questions q on q.question_id = b.question_id inner join tbl_quizz_title t on t.quizz_id = q.quizz_id where q.admin_id = '".$_SESSION["aid"]."'";
    $dataQuizOption = $con->query($selectQuizOption);
    while($resultOption = $dataQuizOption->fetch_assoc()) {
      $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $resultOption["quizz_title"] ?></td>
      <td><?php echo substr($resultOption["question_text"], 0, 50)?>...</td>
      <td><?php echo $resultOption["option_a"] ?></td>
      <td><?php echo $resultOption["option_b"] ?></td>
      <td><?php echo $resultOption["option_c"] ?></td>
      <td><?php echo $resultOption["option_d"] ?></td>
      <td><span class="correct-badge"><?php echo $resultOption["correct_option"] ?></span></td>
      <td>
        <a href="Add_quiz_options.php?did=<?php echo $resultOption['body_id']?>" onclick="return confirm('Are you sure you want to delete this option set?')">Delete</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>