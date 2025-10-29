<?php
include('../Assets/Connections/Connections.php');
if(isset($_POST['btn_submit'])){
	$reply=$_POST['txt_reply'];
	$updateQuery="update tbl_complaint set complaint_reply='".$reply."', complaint_status=1 where complaint_id='".$_GET['cid']."'";
	if($con->query($updateQuery)){
		?>
        <script>
		alert("Replied");
		window.location="Complaints.php";
		</script>
      <?php
		
		}
	
	
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Replies</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Reply</td>
      <td><textarea name="txt_reply" id="txt_reply" cols="45" rows="5"></textarea></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>