<?php 
$result="";
if(isset($_POST['btnAddd']))
{
	$num1=$_POST['txtNumber1'];
	$num2=$_POST['txtNumber2'];
	$result=$num1+$num2;

	
}
if(isset($_POST['btnSub']))
{
	$num1=$_POST['txtNumber1'];
	$num2=$_POST['txtNumber2'];
	$result=$num1-$num2;
}
if(isset($_POST['btnMul']))
{
	$num1=$_POST['txtNumber1'];
	$num2=$_POST['txtNumber2'];
	$result=$num1*$num2;
}
if(isset($_POST['btnDiv']))
{
	$num1=$_POST['txtNumber1'];
	$num2=$_POST['txtNumber2'];
	$result=$num1/$num2;
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Caculator</title>
</head>

<body>
<h1 align="center">Caculator</h1>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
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
      <td colspan="2" align="center">
      <input type="submit" name="btnAddd" id="btnAddd" value="+" />
      <input type="submit" name="btnSub" id="btnSub" value="-" />
      <input type="submit" name="btnMul" id="btnMul" value="*" />
      <input type="submit" name="btnDiv" id="btnDiv" value="/" />
      </td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result?></td>
    </tr>
  </table>
</form>
</body>
</html>