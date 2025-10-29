<?php
  include('../Assets/Connections/Connections.php');
  if(isset($_POST['btn_submit']))
  {
	  $hid=$_POST['hid'];
	  $category=$_POST["txt_categoryname"];
	  if($hid==""){
		   $insQuery="insert into tbl_category(category_name) values('".$category."')";
	  if($con->query($insQuery))
	  {
		  ?>
		  <script>
		  alert("Inserted");
		  window.location="Catagory.php";
		  </script>
		 <?php  
	  }
		  
	 }
	  else{
	  
	  $updateQuery="update tbl_category set category_name='".$category."' where category_id='$hid'";
			if($con->query($updateQuery))
			{
 				?>
				<script>
		  alert("Updated");
		  window.location="Catagory.php";
		  </script>
			<?php			
			}
	  
  		}
 
	}
?>
<?php
   if(isset($_GET['did']))
   {
    $delQuery="delete from tbl_category where category_id='".$_GET['did']."'";
	if($con->query($delQuery))
	{
      ?> 
		  <script>
		  alert("Deleted");
		  window.location="Catagory.php"
		  </script>
		 <?php  
	  }
   }
$category_id="";
$category_name="";
if(isset($_GET['eid'])){
	$selQuery="select * from tbl_category where category_id='".$_GET['eid']."'";
	$data=$con->query($selQuery);
	$row=$data->fetch_assoc();
	$category_id=$row['category_id'];
	$category_name=$row['category_name'];
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<title>Category</title>
</head>	
<body>
<h1 align="center">Category</h1>
<form id="form1" name="form1" method="post" action="Catagory.php">
  <table border="1" align="center">
    <tr>
      <td>Category Name</td>
      <td><label for="txt_categoryname"></label>
      <input type="hidden" name="hid" id="hid" value="<?php echo $category_id?>"/>
      <input type="text" name="txt_categoryname" id="txt_categoryname" value="<?php echo $category_name?>"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
		<input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
	</td>
    </tr>
  </table>
  <table border="1" align="center">
    <tr>
      <td>SLNO</td>
      <td>Category Name</td>
      <td>Action</td>
    </tr>
    <?php
	    $selQuery="select * from tbl_category";
		$row=$con->query($selQuery);
		$i=0;
		while($data=$row->fetch_assoc())
		{
		$i++  	
		?>
		<tr>
		<td><?php echo $i ?></td>
		<td><?php  echo $data['category_name']?></td>
		<td>
			<a href="Catagory.php?eid=<?php echo $data['category_id']?>">Edit</a>
			<a href="Catagory.php?did=<?php echo $data['category_id']?>">Delete</a>
		</td>
		<?php
			}
		?>
    </tr>
  </table>
</form>
</body>
</html>