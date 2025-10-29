<?php include("Head.php"); ?>
<?php
session_start();
  include('../Assets/Connections/Connections.php');
  $selQuery="select * from tbl_user where user_id='".$_SESSION['uid']."'";
  $data=$con->query($selQuery);
  $row=$data->fetch_assoc();
  
  if(isset($_POST['btn_submit'])){
	  $name=$_POST['txt_name'];
	  $email=$_POST['txt_email'];
	  $contact=$_POST['txt_contact'];
	  $address=$_POST['txt_address']; 	
	  $photo=$_FILES["file_photo"]["name"];
	$temp=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/Files/User/'.$photo);
	  $updateQuery="update tbl_user set user_name='".$name."',user_email='".$email."',user_contact='".$contact."',user_address='".$address."',user_photo='".$photo."'";  
	  if($con->query($updateQuery)){
		  ?>
          <script>
		  alert("Updated");
		  window.location="MyProfile.php";
		  </script>
          <?php
		  
		  }
	  }
  ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>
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

/* Edit Icon */
form::before {
    content: '✏️';
    font-size: 2.5em;
    display: block;
    text-align: center;
    margin-bottom: 15px;
    opacity: 0.8;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 15px;
    border: none !important;
}

td {
    border: none !important;
    padding: 8px;
}

/* Profile Image Row */
tr:first-child td {
    text-align: center;
    padding: 20px 0 30px 0;
}

tr:first-child td img {
    border-radius: 50%;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    border: 5px solid #f0f0f0;
    object-fit: cover;
    transition: transform 0.3s ease;
}

tr:first-child td img:hover {
    transform: scale(1.05);
}

td:first-child {
    font-weight: 600;
    color: #333;
    width: 30%;
    padding-right: 15px;
    font-size: 15px;
}

input[type="text"],
input[type="file"],
textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-family: inherit;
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
    min-height: 100px;
}

input[type="file"] {
    padding: 10px;
    cursor: pointer;
    background: #ffffff;
}

input[type="file"]::file-selector-button {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    margin-right: 10px;
    transition: background 0.3s ease;
    font-weight: 500;
}

input[type="file"]::file-selector-button:hover {
    background: #5568d3;
}

input[type="submit"] {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 14px 50px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    margin-top: 10px;
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

input[type="submit"]:active {
    transform: translateY(0);
}

/* Photo upload info */
tr:nth-last-child(2) td:last-child {
    position: relative;
}

tr:nth-last-child(2) td:last-child::after {
    content: 'Choose a new profile photo';
    display: block;
    font-size: 12px;
    color: #999;
    margin-top: 5px;
}

/* Back link */
.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #ffffff;
    text-decoration: none;
    font-weight: 500;
    opacity: 0.9;
    transition: opacity 0.3s ease;
}

.back-link:hover {
    opacity: 1;
}

@media (max-width: 600px) {
    form {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 2em;
    }
    
    table {
        border-spacing: 0 10px;
    }
    
    td:first-child {
        width: 100%;
        display: block;
        padding-bottom: 5px;
    }
    
    td:last-child {
        width: 100%;
        display: block;
    }
    
    tr:first-child td {
        padding: 15px 0 25px 0;
    }
    
    tr:first-child td img {
        width: 120px !important;
        height: 120px !important;
    }
}
</style>
</head>

<body>
<p style="margin-top:100px"></p>
<h1 align="center">Edit Profile</h1>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1" align="center">
    <tr>
      <td colspan="2"><img src="../Assets/Files/User/<?php echo $row['user_photo'] ?>" width="100px" height="100px"/></td>
    </tr> 
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" value="<?php echo $row['user_name']?>" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="text" name="txt_email" id="txt_email" value="<?php echo $row['user_email']?>" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact" id="txt_contact" value="<?php echo $row['user_contact']?>"/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address"><?php echo $row['user_address']?></textarea></td>
    </tr>
     <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" required/></td>
    </tr>
    <tr>
      <td colspan="2">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
<a href="MyProfile.php" class="back-link">← Back to Profile</a>
</body>
</html>
<?php include("Foot.php"); ?>