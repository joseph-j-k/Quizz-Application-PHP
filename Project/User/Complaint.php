<?php include("Head.php"); ?>
<?php
session_start();
  include('../Assets/Connections/Connections.php');
  if(isset($_POST['btn_submit'])){
	  
	  
	  
	  $title=$_POST['txt_title'];
	  $content=$_POST['txt_content'];
	  $insertQuery="insert into tbl_complaint(complaint_title,complaint_content,user_id) VALUES('".$title."','".$content."','".$_SESSION['uid']."')";
	    if($con->query($insertQuery)){
		  ?>
          <script>
		  alert("Submitted");
		  window.location="Complaint.php";
		  </script>
          <?php
		  
		  }
	  
	  }
	   if(isset($_GET['did'])){
	$delquery="delete from tbl_complaint where complaint_id='".$_GET['did']."'";
	if($con->query($delquery)){
		?>
        <script>
		alert("Deletd");
		window.location="Complaint.php";
		</script>
        <?php
		
		}  
  }
  
  ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaint</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

h1 {
    color: #ffffff;
    font-size: 2.5em;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    text-align: center;
    font-weight: 600;
}

form {
    max-width: 1000px;
    margin: 0 auto;
}

/* Complaint Submission Card */
.complaint-card {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    padding: 35px;
    margin-bottom: 40px;
    animation: slideDown 0.5s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.complaint-card::before {
    content: '⚠️';
    font-size: 2.5em;
    display: block;
    text-align: center;
    margin-bottom: 15px;
}

table:first-of-type {
    width: 100%;
    border: none !important;
    border-collapse: separate;
    border-spacing: 0 15px;
}

table:first-of-type td {
    border: none !important;
    padding: 8px;
}

table:first-of-type td:first-child {
    font-weight: 600;
    color: #333;
    font-size: 15px;
    padding-bottom: 8px;
    display: block;
}

input[type="text"],
textarea {
    width: 100%;
    padding: 14px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

input[type="text"]:focus,
textarea:focus {
    outline: none;
    border-color: #667eea;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

textarea {
    resize: vertical;
    min-height: 120px;
}

input[type="submit"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 14px 40px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

/* View Complaints Section */
.view-complaints-section {
    margin-top: 40px;
}

.history-card {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    padding: 35px;
    animation: fadeIn 0.5s ease 0.2s both;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.history-card h1 {
    color: #333;
    font-size: 1.8em;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f0f0f0;
    text-shadow: none;
}

.history-card h1::before {
    content: '📋 ';
    margin-right: 10px;
}

table:last-of-type {
    width: 100%;
    border-collapse: collapse;
    border: none !important;
}

table:last-of-type tr:first-child {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

table:last-of-type tr:first-child td {
    padding: 15px 12px;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

table:last-of-type td {
    border: none !important;
    padding: 15px 12px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: top;
}

table:last-of-type tr:not(:first-child):hover {
    background: #f8f9fa;
    transition: background 0.3s ease;
}

table:last-of-type tr:not(:first-child) td:first-child {
    font-weight: 600;
    color: #667eea;
    width: 70px;
}

table:last-of-type tr:not(:first-child) td:nth-child(2) {
    font-weight: 600;
    color: #333;
    max-width: 200px;
}

table:last-of-type tr:not(:first-child) td:nth-child(3) {
    color: #555;
    line-height: 1.6;
    max-width: 300px;
}

/* Status Badges */
.status-pending {
    background: rgba(255, 193, 7, 0.1);
    color: #ff9800;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-block;
}

.status-replied {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 13px;
    line-height: 1.6;
    display: block;
}

/* Delete Link Styling */
.a {
    color: #dc3545;
    text-decoration: none;
    font-weight: 600;
    padding: 8px 20px;
    border-radius: 6px;
    background: rgba(220, 53, 69, 0.1);
    transition: all 0.3s ease;
    display: inline-block;
}

.a:hover {
    background: #dc3545;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

label {
    display: block;
    width: 100%;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #999;
    font-size: 16px;
}

.empty-state::before {
    content: '📝';
    display: block;
    font-size: 3.5em;
    margin-bottom: 15px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    h1 {
        font-size: 1.8em;
    }
    
    .complaint-card,
    .history-card {
        padding: 25px 20px;
    }
    
    table:last-of-type {
        font-size: 13px;
    }
    
    table:last-of-type td {
        padding: 12px 8px;
        display: block;
        width: 100% !important;
        max-width: 100% !important;
    }
    
    table:last-of-type tr:first-child td {
        display: none;
    }
    
    table:last-of-type tr:not(:first-child) {
        display: block;
        margin-bottom: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 15px;
    }
    
    table:last-of-type tr:not(:first-child) td:first-child::before {
        content: 'SLNO: ';
        font-weight: 600;
        color: #667eea;
    }
    
    table:last-of-type tr:not(:first-child) td:nth-child(2)::before {
        content: 'Title: ';
        font-weight: 600;
        display: block;
        color: #999;
        margin-bottom: 5px;
    }
    
    table:last-of-type tr:not(:first-child) td:nth-child(3)::before {
        content: 'Content: ';
        font-weight: 600;
        display: block;
        color: #999;
        margin-bottom: 5px;
    }
    
    table:last-of-type tr:not(:first-child) td:last-child::before {
        content: 'Status: ';
        font-weight: 600;
        display: block;
        color: #999;
        margin-bottom: 5px;
    }
}
</style>
</head>

<body>
<h1 align="center" style="margin-top:100px">Complaint</h1>  
<form id="form1" name="form1" method="post" action="">
  <div class="complaint-card">
  <table border="1" align="center">
    <tr>
      <td>Title</td>
      <td><label for="txt_title"></label>
      <input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  </div>
  
  <div class="view-complaints-section">
  <div class="history-card">
  <h1 align="center">View Complaint</h1>
  <table border="1" align="center">
    <tr>
      <td>SLNO</td>
      <td>Title</td>
      <td>Content</td>
      <td>Action/Reply</td>
    </tr>
    <?php
		$i=0;
		$selQuery="select * from tbl_complaint where user_id='".$_SESSION['uid']."'";
		$data=$con->query($selQuery);
		if($data->num_rows > 0){
		while($row=$data->fetch_assoc())
		{
			$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['complaint_title']?></td>
      <td><?php echo $row['complaint_content']?></td>
      <td>
      <?php
      if($row['complaint_status']==0){
		  ?>
		  <a href="Complaint.php?did=<?php echo $row['complaint_id'] ?>" class="a">Delete</a>
          <?php
		  }
		  else{
			  ?>
			  <span class="status-replied"><?php echo $row['complaint_reply']; ?></span>
			  <?php
			  }
      ?>
      </td>
    </tr>
    <?php
		}
		} else {
	?>
	<tr>
	  <td colspan="4" class="empty-state">No complaints submitted yet.</td>
	</tr>
	<?php
		}
		?>
  </table>
  </div>
  </div>
 
</form>
</body>
</html>
<?php include("Foot.php"); ?>