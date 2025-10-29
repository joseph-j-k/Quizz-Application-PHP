<?php include("Head.php"); ?>
<?php
 session_start();
  include('../Assets/Connections/Connections.php');
  $selQuery="select * from tbl_user where user_id= '".$_SESSION['uid']."' ";
  $data=$con->query($selQuery);
  $row=$data->fetch_assoc();
  if(isset($_POST["btn_submit"])){
	  $currpass=$_POST["txt_currentpassword"];
	  $newpass=$_POST["txt_Newpassword"];
	  $retype=$_POST["txt_confirmpassword"];
	  if($currpass==$row["user_password"]){	
	  		if($newpass==$retype){
					$updateQuery="update tbl_user set user_password='".$newpass."' where user_id='".$_SESSION['uid']."'";
			if($con -> query($updateQuery))
			{ 
				?>
        <script>
          alert("Password Updated");
          window.location="MyProfile.php";
        </script>
        <?php 
			}
	  
	  }else{ echo "<script>alert('Password MissMatch');</script>"; }
	  }else{ echo "<script>alert('Incorrect Password');</script>"; }
  }
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Password</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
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
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    padding: 50px 60px;
    max-width: 500px;
    width: 100%;
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Security Icon */
form::before {
    content: '🔒';
    font-size: 3em;
    display: block;
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 20px;
    border: none !important;
}

td {
    border: none !important;
    padding: 8px 0;
}

td:first-child {
    font-weight: 600;
    color: #333;
    font-size: 15px;
    padding-bottom: 8px;
    display: block;
}

td:last-child {
    display: block;
}

input[type="text"],
input[type="password"] {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 15px;
    transition: all 0.3s ease;
    font-family: inherit;
    background: #f8f9fa;
}

input[type="text"]:focus,
input[type="password"]:focus {
    outline: none;
    border-color: #667eea;
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

input[type="submit"] {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px;
    font-size: 17px;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    margin-top: 10px;
    letter-spacing: 0.5px;
}

input[type="submit"]:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

input[type="submit"]:active {
    transform: translateY(-1px);
}

label {
    width: 100%;
    display: block;
}

tr:last-child td {
    padding-top: 10px;
}

/* Password strength indicator styles */
.password-info {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 13px;
    color: #555;
    text-align: center;
}

.password-info::before {
    content: 'ℹ️ ';
    margin-right: 5px;
}

/* Back button styling */
.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.back-link:hover {
    color: #764ba2;
}

@media (max-width: 600px) {
    form {
        padding: 40px 30px;
    }
    
    h1 {
        font-size: 2em;
        margin-bottom: 25px;
    }
    
    input[type="text"],
    input[type="password"] {
        padding: 12px 16px;
        font-size: 14px;
    }
    
    input[type="submit"] {
        padding: 14px;
        font-size: 16px;
    }
}
</style>
</head>

<body>
<p style="margin-top: 100px"></p>
<h1 align="center">Change Password</h1>
<form id="form1" name="form1" method="post">
  <table border="1" align="center">
    <tr>
      <td>Current password</td>
      <td><label for="txt_currentpassword"></label>
        <input type="text" name="txt_currentpassword" id="txt_currentpassword" /></td>
    </tr>
    <tr>
      <td>New password</td>
      <td><label for="txt_Newpassword"></label>
        <input type="text" name="txt_Newpassword" id="txt_Newpassword" /></td>
    </tr>
    <tr>
      <td>Confirm password</td>
      <td><label for="txt_confirmpassword"></label>
        <input type="text" name="txt_confirmpassword" id="txt_confirmpassword" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>