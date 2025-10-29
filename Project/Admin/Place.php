<?php
  include('../Assets/Connections/Connections.php');
  if(isset($_POST['btnsubmit'])){
	  $district=$_POST['sel_district'];
	  $place=$_POST['txt_place'];
	  $insertQuery="insert into tbl_place(district_id,place_name) VALUES('".$district."','".$place."')";
	  if($con->query($insertQuery)){
		  ?>
          <script>
		  alert("inserted");
		  window.location="Place.php";
		  </script>
          
          <?php
		  
		  }
	  
	  }
 if(isset($_GET['did']))
   {
    $delQuery="delete from tbl_place where place_id='".$_GET['did']."'";
	if($con->query($delQuery))
	{
      ?> 
		  <script>
		  alert("Deleted");
		  window.location="Place.php"
		  </script>
		 <?php  
	  }
   }
  
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Place</title>
</head>

<body>
<h1 align="center">Places</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="400" border="1" align="center">
    <tr>
      <td>District</td>
      <td><label for="sel_district"></label>
        <select name="sel_district" id="sel_district">
        	<option>--select--</option>
            <?php
				$selQuery="select * from tbl_district";
				$data=$con->query($selQuery);
				while($row=$data->fetch_assoc()){
					?>
					<option value="<?php echo $row['district_id']?>"><?php echo $row['district_name']?></option>
                    
                    <?php
					}
			
			?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btnsubmit" id="btnsubmit" value="Submit" />
      <input type="Reset" name="btn_reset" id="btn_reset" value="Reset" /></td>
    </tr>
  </table>
  <table width="200" border="1" align="center">
    <tr>
      <td>S.I No</td>
      <td>Place Name</td>
      <td>District
      Name </td>
      <td>Action</td>
    </tr>
     <?php
		$selQuery="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id ";
		$data=$con->query($selQuery);
		$i=0;
		while($row=$data->fetch_assoc())
		{
			
		$i++
	
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['place_name']?></td>
      <td><?php echo $row['district_name'] ?></td>
      <td><a href="Place.php?did=<?php echo $row['place_id'] ?> ">Delete</a></td>
    </tr>
    <?php
		}
		?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>