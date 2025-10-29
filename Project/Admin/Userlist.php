<?php
  include('../Assets/Connections/Connections.php');
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User List</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h1 align="center">User List</h1>
  <table width="200" border="1" align="center">
    <tr>
      <td>S.I No</td>
      <td>User name</td>
      <td>User email</td>
      <td>User contact</td>
      <td>User address </td>
      <td>User photo</td>
      <td>User DOB</td>
      <td>User doj</td>
    </tr>
    <?php
	$i=0;
	$selQuery="select * from tbl_user";
	$data=$con->query($selQuery);
	while($row=$data->fetch_assoc()){
		$i++;
		
		
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['user_name'] ?></td>
      <td><?php echo $row['user_email'] ?></td>
      <td><?php echo $row['user_contact'] ?></td>
      <td><?php echo $row['user_address'] ?></td>
      <td><img src="../Assets/Files/user/<?php echo $row['user_photo'] ?>" width="100px" height="100px"/></td>
      <td><?php echo $row['user_dob'] ?></td>
      <td><?php echo $row['user_doj'] ?></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>