<?php
session_start();
  include('../Assets/Connections/Connections.php');
if(isset($_POST['btn_submit'])){
	$email=$_POST['txt_email'];
	$password=$_POST['txt_password'];
	$selUser="select * from tbl_user where user_email='".$email."' AND user_password='".$password."'";
	$seladmin="select * from tbl_admin where admin_email='".$email."' AND admin_password='".$password."'";
	$Userdata=$con->query($selUser);
	$Admindata=$con->query($seladmin);
	if($userrow=$Userdata->fetch_assoc()){
		$_SESSION['uid']=$userrow['user_id'];
		$_SESSION['uname']=$userrow['user_name'];
		header("location:../User/Homepage.php");
		
		
	}
	else if($adminrow=$Admindata->fetch_assoc())
	{
		$_SESSION['aid']=$adminrow['admin_id'];
		$_SESSION['aname']=$adminrow['admin_name'];
		header("location:../Admin/Dashboard.php");
	}
	else{
		
	echo "<script>alert('No accounts found');</script>";	
	}
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Login</title>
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
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

h1 {
    color: #ffffff;
    font-size: 2.8em;
    margin-bottom: 40px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    text-align: center;
    font-weight: 600;
}

form {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    padding: 50px 60px;
    max-width: 450px;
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

/* Icon decorations */
form::before {
    content: '🔐';
    font-size: 3em;
    display: block;
    text-align: center;
    margin-bottom: 20px;
}

@media (max-width: 600px) {
    form {
        padding: 40px 30px;
    }
    
    h1 {
        font-size: 2.2em;
        margin-bottom: 30px;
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

/* Custom styling for links if needed */
a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

a:hover {
    color: #764ba2;
}
</style>
</head>

<body>
<h1 align="center">Login</h1>
<form id="form1" name="form1" method="post" action="">
  <table border="1" align="center">
    <tr>
      <td>Email</td>
      <td><label>
        <input type="text" name="txt_email" id="txt_email" />
      </label></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label>
        <input type="text" name="txt_password" id="txt_password" />
      </label></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>