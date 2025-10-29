<?php
include('../Assets/Connections/Connections.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Complaints</title>
</head>

<body>
<h1 align="center">Complaints </h1>
<form id="form1" name="form1" method="post" action="">
<table width="200" border="1" align="center">
    <tr>
      <td>S.I NO</td>
      <td>Title</td>
      <td>Content</td>
      <td>Action/Reply</td>
    </tr>
    <?php
		$i=0;
		$selQuery="select * from tbl_complaint";
		$data=$con->query($selQuery);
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
		  <a href="Reply.php?cid=<?php echo $row['complaint_id'] ?>">Reply</a>
          <?php
		  }
		  else{
			  echo $row['complaint_reply'];
			  
			  }
      ?>
      </td>
    </tr>
    <?php
		}
		?>
  </table>
</form>
</body>
</html>