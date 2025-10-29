<?php

include('../Assets/Connections/Connections.php');

if(isset($_POST['btn_submit']))
	{
		$hid=$_POST['hid'];
		$district=$_POST["txt_district"];
		if($hid==""){
			
			$insQuery="insert into tbl_district(district_name) values('".$district."')";
			if($con->query($insQuery))
			{
 				?>
				<script>
				alert("Inserted");
				window.location="District.php";
			
				</script>
			<?php			
			}
			
		}
		else{
			
			$updateQuery="update tbl_district set district_name='".$district."' where district_id='$hid'";
			if($con->query($updateQuery))
			{
 				?>
				<script>
				alert("Updated");
				window.location="District.php";
			
				</script>
			<?php			
			}
			
			}
		
		  	
	}
	
?>

<?php
if(isset($_GET['did']))
{
	$delQuery="delete from tbl_district where district_id='".$_GET['did']."'";
	$con->query($delQuery);
	?>
			<script>
			alert("Deleted");
			window.location="District.php";
			
			</script>
			<?php	
}
$district_id="";
$district_name="";
if(isset($_GET['eid'])){
	$selQuery="select * from tbl_district where district_id='".$_GET['eid']."'";
	$data=$con->query($selQuery);
	$row=$data->fetch_assoc();
	$district_id=$row['district_id'];
	$district_name=$row['district_name'];
	
	
		
	
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
</head>



<body>
<h1 align="center">District</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>District name</td>
      <td>
      <input type="hidden"  name="hid" id="hid" value="<?php echo $district_id ?>"/>
      <input type="text" name="txt_district" id="txt_district"  value="<?php echo $district_name ?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />      </td>
    </tr>
  </table>
  <table width="200" border="1" align="center">
    <tr>
      <td>S.I no</td>
      <td>District name</td>
      <td>Action</td>
    </tr>
    
    <?php
		$selQuery="select * from tbl_district";
		$row=$con->query($selQuery);
		$i=0;
		while($data=$row->fetch_assoc())
		{
			
		$i++
	
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php  echo $data['district_name'] ?></td>
      <td><a href="District.php?eid=<?php echo $data['district_id'] ?>">Edit</a>||<a href="District.php?did=<?php echo $data['district_id'] ?>">Delete</a></td>
    </tr>
    <?php
    }
	?>
    
  </table>
</form>
</body>
</html>