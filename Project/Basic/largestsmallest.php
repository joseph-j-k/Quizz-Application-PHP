<?php
$Largest="";
$Smallest="";
if(isset($_POST['btn_Submit']))
{
	$num1=$_POST['txtNumber1'];
	$num2=$_POST['txtNumber2'];
	if($num1>$num2)
	{
	$Largest=$num1;
	$Smallest=$num2;
	}
	else 
	{
	$Largest=$num2;
	$Smallest=$num1;
	}
}
?>
<!DOCTYPE 
html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>largestsmallest</title>
</head>
<body>
<h1 align="center">largestsmallest</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Number1</td>
      <td><label for="txtNumber1"></label>
      <input type="text" name="txtNumber1" id="txtNumber1" /></td>
    </tr>
    <tr>
      <td>Number2</td>
      <td><label for="txtNumber2"></label>
      <input type="text" name="txtNumber2" id="txtNumber2" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
    <tr>
      <td>`Largest</td>
      <td><?php echo $Largest?></td>
    </tr>
    <tr>
      <td>Smallest</td>
      <td><?php echo $Smallest ?></td>
    </tr>
  </table>
</form>
</body


></html>  