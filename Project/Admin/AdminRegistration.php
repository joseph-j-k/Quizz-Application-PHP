<?php
include("../Assets/Connections/Connections.php");
if(isset($_POST['btn_submit']))
{	
	$hid=$_POST['hid'];
	$adminname=$_POST['txt_name'];
	$adminemail=$_POST['txt_email'];
	$adminconctact=$_POST['txt_contact'];
	$adminpassword=$_POST['txt_password'];
	if($hid==""){
		
		$insQuery="insert into tbl_admin(admin_name,admin_email,admin_contact,admin_password) values('"			.$adminname."','".$adminemail."','".$adminconctact."','".$adminpassword."')";
 if($con->query($insQuery))
 {
	 ?>
	 <script>
			alert("Admin Registration Successful");
			window.location="AdminRegistration.php";
      </script>
      <?php
 }
		
		}
		else{
			
			$updateQuery="update tbl_admin set admin_name='".$adminname."',admin_email='".$adminemail."', admin_contact='".$adminconctact."' ,admin_password='".$adminpassword."' where admin_id='$hid'";
			if($con->query($updateQuery))
			{
 				?>
				<script>
				alert("Updated");
				window.location="AdminRegistration.php";
			
				</script>
			<?php			
			}
		
			}
  }
if(isset($_GET['did'])){
	{
	$delQuery="delete from tbl_admin where admin_id='".$_GET['did']."'";
	if($con->query($delQuery)){
	?>
			<script>
			alert("Deleted");
			window.location="AdminRegistration.php";
			
			</script>
			<?php	
	}
}
}
$admin_id="";
$admin_name="";
$admin_email="";
$admin_contact="";
$admin_password="";
if(isset($_GET['eid'])){
	$selQuery="select * from tbl_admin where admin_id='".$_GET['eid']."'";
	$data=$con->query($selQuery);
	$row=$data->fetch_assoc();
	$admin_id=$row['admin_id'];
	$admin_name=$row['admin_name'];
	$admin_email=$row['admin_email'];
	$admin_contact=$row['admin_contact'];
	$admin_password=$row['admin_password'];
		
}




?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registration</title>
</head>
<body>
<h1 align="center">Admin Registration</h1>
<form id="form1" name="form1" method="post" action="">
  <table border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label>
      <input type="hidden"  value="<?php echo $admin_id?>" name="hid" id="hid"/>
        <input type="text" name="txt_name" id="txt_name" value="<?php echo $admin_name?>" />
      </label></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label>
        <input type="text" name="txt_email" id="txt_email" value="<?php echo $admin_email ?>" />
      </label></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label>
        <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $admin_contact?>" />
      </label></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label>
        <input type="text" name="txt_password" id="txt_password" value="<?php echo $admin_password ?>"/>
      </label></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  <h1 align="center">View Admin</h1>
  <table width="200" border="1" align="center">
    <tr>
      <td>S.I No</td>
      <td>Admin Name</td>
      <td>Admin Email</td>
      <td>Admin Contact</td>
      <td>Admin Password</td>
      <td>Actions</td>
    </tr>
    <?php
	$i=0;
		$selQuery="Select * from tbl_admin";
		$data=$con->query($selQuery);
		while($row=$data->fetch_assoc()){
			$i++;
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['admin_name']?></td>
      <td><?php echo $row['admin_email']?></td>
      <td><?php echo $row['admin_contact']?></td>
      <td><?php echo $row['admin_password']?></td>
      <td colspan="2" align="center"> 
        <a href="AdminRegistration.php?eid=<?php echo $row['admin_id']?> ">Edit</a>
        <a href="AdminRegistration.php?did=<?php echo $row['admin_id']?> ">Delete</a></td>
    </tr>
    <?php
		}
		?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>