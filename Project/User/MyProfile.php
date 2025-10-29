<?php include("Head.php"); ?>
<?php
session_start();
  include('../Assets/Connections/Connections.php');
  $selQuery="select * from tbl_user where user_id='".$_SESSION['uid']."'";
  $data=$con->query($selQuery);
  $row=$data->fetch_assoc();
  ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>My Profile</title>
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
    padding: 40px;
    max-width: 600px;
    width: 100%;
    animation: fadeIn 0.5s ease;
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

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    border: none !important;
}

td {
    border: none !important;
    padding: 15px 20px;
}

/* Profile Image Row */
tr:first-child td {
    padding: 20px 0 30px 0;
}

tr:first-child td .img {
    border-radius: 50%;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    border: 5px solid #f0f0f0;
    object-fit: cover;
    transition: transform 0.3s ease;
}

tr:first-child td .img:hover {
    transform: scale(1.05);
}

/* Data Rows */
tr:not(:first-child):not(:last-child) {
    border-bottom: 1px solid #f0f0f0;
}

td:first-child {
    font-weight: 600;
    color: #667eea;
    width: 35%;
    font-size: 15px;
}

td:last-child {
    color: #333;
    font-size: 15px;
}

/* Action Links Row */
tr:last-child td {
    padding-top: 30px;
    padding-bottom: 10px;
}

.a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    font-size: 15px;
    padding: 12px 25px;
    border-radius: 8px;
    transition: all 0.3s ease;
    display: inline-block;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    margin: 5px;
}

.a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

/* Profile Card Header */
form::before {
    content: '👤';
    font-size: 2.5em;
    display: block;
    text-align: center;
    margin-bottom: 10px;
    opacity: 0.3;
}

/* Responsive Design */
@media (max-width: 600px) {
    form {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 2em;
        margin-bottom: 20px;
    }
    
    td {
        padding: 12px 15px;
        font-size: 14px;
    }
    
    td:first-child {
        display: block;
        width: 100%;
        padding-bottom: 5px;
        font-size: 13px;
    }
    
    td:last-child {
        display: block;
        width: 100%;
        padding-top: 0;
    }
    
    tr:first-child td .img {
        width: 120px !important;
        height: 120px !important;
    }
    
    a {
        display: block;
        margin: 10px 0;
        text-align: center;
    }
}

/* Info Icon for each field */
tr:not(:first-child):not(:last-child) td:first-child::before {
    content: '▸';
    margin-right: 8px;
    color: #764ba2;
}

/* Separator styling */
tr:last-child td {
    text-align: center;
}
</style>
</head>

<body>
<p style="margin-top: 100px"></p>
<h1 align="center">My Profile</h1>
<form id="form1" name="form1" method="post" action="">
  <table border="1" align="center">
    <tr>
      <td colspan="2" align="center"><img src="../Assets/Files/User/<?php echo $row['user_photo'] ?>" Style="width:200px; height:200px"/></td>
    </tr> 
    <tr>
      <td>Name</td>
      <td><?php echo $row['user_name'] ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row['user_email'] ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row['user_contact'] ?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $row['user_address'] ?></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <a href="ChangePassword.php" class="a">Change Password</a>|| <a href="EditProfile.php" class="a">Edit Profile</a> </td>
    </tr>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>