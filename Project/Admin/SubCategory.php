<?php
  include('../Assets/Connections/Connections.php');
  if(isset($_POST['btn_submit'])){
	  $category=$_POST['sel_category'];
	  $subcategory=$_POST['txt_subcategoryname'];
	  $insertQuery="insert into tbl_subcategory(category_id,subcat_name) VALUES('".$category."','".$subcategory."')";
	  if($con->query($insertQuery)){
		  ?>
          <script>
		  alert("inserted");
		  window.location="Subcategory.php";
		  </script>
          
          <?php
		  
		  }
	  
	  }
 if(isset($_GET['did']))
   {
    $delQuery="delete from tbl_subcategory where subcat_id ='".$_GET['did']."'";
	if($con->query($delQuery))
	{
      ?> 
		  <script>
		  alert("Deleted");
		  window.location="Subcategory.php"
		  </script>
		 <?php  
	  }
   }
  
  ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Subcategory</title>
</head>

<body>
<h1 align="center">Subcategory</h1>
<form id="form1" name="form1" method="post" action="Subcategory.php">
  <table border="1" align="center">
  <tr>
      <td>Category</td>
      <td><select name="sel_category" id="sel_category">
    	  <option>Category</option>
   			  <?php
				$selQuery="select * from tbl_category";
				$data=$con->query($selQuery);
				while($row=$data->fetch_assoc()){
					?>
					<option value="<?php echo $row['category_id']?>"><?php echo $row['category_name']?></option>          
          <?php
					}
			?>
      </select></td>
    </tr>
    <tr>
      <td>Subcategory</td>
      <td><label for="txt_subcategoryname"></label>
      <input type="text" name="txt_subcategoryname" id="txt_subcategoryname" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  <table width="200" border="1" align="center">
    <tr>
      <td>S.I NO</td>
      <td>Category</td>
      <td>Subcategory</td>
      <td>Action</td>
    </tr>
   <?php
		$selQuery="select * from tbl_subcategory p inner join tbl_category d on p.category_id=d.category_id ";
		$data=$con->query($selQuery);
		$i=0;
		while($row=$data->fetch_assoc())
		{
			
		$i++
	
	?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['category_name']?></td>
      <td><?php echo $row['subcat_name'] ?></td>
      <td><a href="Subcategory.php?did=<?php echo $row['subcat_id'] ?> ">Delete</a></td>
    </tr>
    <?php
		}
		?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>