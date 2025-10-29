<?php
include("../Assets/Connections/Connections.php");
if(isset($_POST['btn_submit']))
{
	$username=$_POST['txt_name'];				
	$email=$_POST['txt_email'];
	$pass=$_POST['txt_password'];
	$contact=$_POST['txt_contact'];
	$add=$_POST['txt_Address'];
	$dob=$_POST['txt_dob'];
	$place=$_POST['sel_place'];
	$photo=$_FILES["file_photo"]["name"];
	$temp=$_FILES["file_photo"]["tmp_name"];
	move_uploaded_file($temp,'../Assets/Files/User/'.$photo);

	$inQuery="insert into tbl_user(user_name,user_email,user_password,user_contact,user_address,user_photo,user_dob,user_doj,place_id) values('".$username."','".$email."','".$pass."','".$contact."','".$add."','".$photo."','".$dob."',CURDATE(),'".$place."')";
if($con->query($inQuery)){
			?>
			<script>
			alert("User registration successful");
			window.location="registrationuser.php";
        	</script>
			<?php
}

}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Registration-User</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

h1 {
    color: #ffffff;
    font-size: 2.5em;
    margin-bottom: 30px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    text-align: center;
}

form {
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    padding: 40px;
    max-width: 600px;
    width: 100%;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 15px;
    border: none !important;
}

td {
    border: none !important;
    padding: 8px;
}

td:first-child {
    font-weight: 600;
    color: #333;
    width: 35%;
    padding-right: 20px;
}

input[type="text"],
input[type="date"],
input[type="file"],
select,
textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    font-family: inherit;
}

input[type="text"]:focus,
input[type="date"]:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

textarea {
    resize: vertical;
    min-height: 100px;
}

select {
    cursor: pointer;
    background-color: #fff;
}

input[type="file"] {
    padding: 10px;
    cursor: pointer;
}

input[type="file"]::file-selector-button {
    background: #667eea;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    margin-right: 10px;
    transition: background 0.3s ease;
}

input[type="file"]::file-selector-button:hover {
    background: #5568d3;
}

input[type="submit"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 14px 50px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

input[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

input[type="submit"]:active {
    transform: translateY(0);
}

label {
    width: 100%;
    display: block;
}

@media (max-width: 600px) {
    form {
        padding: 30px 20px;
    }
    
    h1 {
        font-size: 2em;
    }
    
    table {
        border-spacing: 0 10px;
    }
    
    td:first-child {
        width: 100%;
        display: block;
        padding-bottom: 5px;
    }
    
    td:last-child {
        width: 100%;
        display: block;
    }
}
</style>
</head>

<body>
<h1 align="center">Registration-User</h1>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label>
        <input type="text" name="txt_name" id="txt_name" />
      </label></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label>
        <input type="text" name="txt_email" id="txt_email" />
      </label></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label>
        <input type="text" name="txt_password" id="txt_password" />
      </label></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label>
        <input type="text" name="txt_contact" id="txt_contact" />
      </label></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label>
        <textarea name="txt_Address" id="txt_Address" cols="45" rows="5"></textarea>
      </label></td>
    </tr>
    <tr>
      <td>DOB</td>
      <td><label>
        <input type="date" name="txt_dob" id="txt_dob" />
      </label></td>
    </tr>
    <tr>
      <td>District</td>
     <td><label for="sel_district"></label>
        <select name="sel_district" id="sel_district" onchange="getPlace(this.value)">
        	<option>District</option>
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
      <td>
      	<select name="sel_place" id="sel_place">
        	<option>Place</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label>
      <input type="file" name="file_photo" id="file_photo" />
      </label></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div>
    </td>
    </tr>
  </table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }
</script>