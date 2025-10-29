<?php
session_start();
include('../Assets/Connections/Connections.php');

if(isset($_POST['btn_submit'])){
    $quizz = $_POST['sel_quizz'];
    $question = $_POST['txt_question'];
    $insertQuery = "insert into tbl_questions(quizz_id,question_text, admin_id) VALUES('".$quizz."','".$question."', '".$_SESSION["aid"]."')";
    if($con->query($insertQuery)){
        ?>
        <script>
        alert("Inserted");
        window.location="Add_quiz_question.php";
        </script>
        <?php
    }
}

if(isset($_GET['did'])){
    $delQuery = "delete from tbl_questions where question_id ='".$_GET['did']."'";
    if($con->query($delQuery)){
        ?>
        <script>
        alert("Deleted");
        window.location="Add_quiz_question.php";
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
<title>Add Quiz Questions</title>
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
    max-width: 1400px;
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
select,
textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 5px;
    font-size: 14px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transition: all 0.3s ease;
    outline: none;
    resize: vertical;
}

input[type="text"]:focus,
select:focus,
textarea:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

select {
    cursor: pointer;
    background-color: #ffffff;
}

textarea {
    min-height: 120px;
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

.a {
    color: #dc3545;
    text-decoration: none;
    font-weight: bold;
    padding: 8px 16px;
    border-radius: 5px;
    transition: all 0.3s ease;
    display: inline-block;
}

.a:hover {
    background: #dc3545;
    color: #ffffff;
    transform: scale(1.05);
}

.view-table {
    margin-top: 50px;
    max-width: 1200px;
}

.view-table td {
    text-align: center;
}

.view-table tr:first-child {
    background: #764ba2;
}

.view-table td:nth-child(3) {
    text-align: left;
    max-width: 400px;
    word-wrap: break-word;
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
        font-size: 12px;
    }
    
    .view-table td:nth-child(3) {
        max-width: 200px;
    }
}
</style>
</head>

<body>
<h1 style="margin-top:100px">Add Quiz Questions</h1>
<form id="form1" name="form1" method="post" action="">
  <table>
    <tr>
      <td width="200">Quiz Title</td>
      <td>
        <select name="sel_quizz" id="sel_quizz" required>
          <option value="">Select Quiz Title</option>
          <?php
            $selQuery = "select * from tbl_quizz_title where admin_id = '".$_SESSION["aid"]."'";
            $data = $con->query($selQuery);
            while($row = $data->fetch_assoc()){
          ?>
            <option value="<?php echo $row['quizz_id']?>"><?php echo $row['quizz_title']?></option>         
          <?php
            }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Question Text</td>
      <td>
        <textarea name="txt_question" id="txt_question" cols="45" rows="5" required placeholder="Enter your question here..."></textarea>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align: center; padding: 20px;">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  
  <h1>View Quiz Questions</h1>
  <table class="view-table">
    <tr>
      <td>SL NO</td>
      <td>Quiz Title</td>
      <td>Question</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php 
    $i = 0;
    $selectQuizTitle = "select * from tbl_questions q inner join tbl_quizz_title t on q.quizz_id = t.quizz_id inner join tbl_category c on c.category_id = t.category_id where q.admin_id = '".$_SESSION["aid"]."'";
    $dataTitle = $con->query($selectQuizTitle);
    while($resulTitle = $dataTitle->fetch_assoc()) {
      $i++;
    ?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $resulTitle["quizz_title"] ?></td>
      <td><?php echo $resulTitle["question_text"] ?></td>
      <td><?php echo $resulTitle["category_name"] ?></td>
      <td><a href="Add_quiz_question.php?did=<?php echo $resulTitle['question_id']?>" onclick="return confirm('Are you sure you want to delete this question?')" class="a">Delete</a></td>
    </tr>
    <?php } ?>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>