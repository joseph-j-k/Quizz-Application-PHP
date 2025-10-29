<?php
include('../Assets/Connections/Connections.php');
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Feedback list</title>
</head>

<body>
<h1 align="center">Feed back list</h1>
<form id="form1" name="form1" method="post" action="">
   <table width="200" border="1" align="center">
    <tr>
      <td>S.I NO</td>
      <td>Content</td>
      <td>User</td>
    </tr>
    <?php
	$i=0;
	$selQuery="select * from tbl_feedback f inner join tbl_user u on f.user_id=u.user_id";
	$data=$con->query($selQuery);
	while($row=$data->fetch_assoc()){
		$i++;
		
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['feedback_content']?></td>
      <td><?php echo $row['user_name']?></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>