<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>HOME PAGE</title>
</head>
<style>
body{
	background-color:#d9dfeb;
}	
.bar{
	display :flex;
}
.bar,ul{
	background-color: red;
	display: flex;
	color: #d9feb;
	padding: 5px;
	gap: 20%;
	position: right;
	padding-left: 20px;
	padding-top: 20px;
}
h1{
	padding-left: 5%;
}
li,a{
	text-decoration: none;
	color: white;
	font-size:15px;
}
ul li{
	list-style-type: none;
}
.main{
	height:70vh;
}
img{
width:20%;
height: 60vh;	
}
#frm{
	background-color: white;
	width: 800px;
	margin: auto;
	margin-top:30px;
	padding: 10px;
	padding-top: 30px;
	text-align: center;
	font-weight: bold;
}
#text{
	height: 40px;
	width: 300px;
	border-radius: 4px;
	border: solid 1px #ccc;
	padding: 14px;
	font-size: 14px;
}
#button{
	width: 300px;
	height: 40px;
	border radius:4px;
	cursor: pointer;
	border: none;
	background-color:green;
	color: white;
	font-weight: bold;

}
.foot{
	background-color: green;
	padding: 10px;
	text-align: center;
	color: white;
}
</style>
<body>
	<?php
include "connection.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if(isset($_POST['Register'])){
    // Collecting data
    $username = $_POST['username'];
    $Email    = $_POST['email'];
    $Gender   = $_POST['Gender'] ; // Added null check
    $password = $_POST['password'];
    $Retype   = $_POST['Retypepassword'];

    try {
        if ($password !== $Retype) {
            throw new Exception("Passwords do not match.");
        }

$sql = "INSERT INTO Signup (username, email, Gender, password, Retypepassword) VALUES ('$username', '$email', '$Gender', '$password', '$Retype')";

        $result = $conn->query($sql);

        if($result) {
            echo "<h3 style='color: green; text-align:center;'>User Account Successfully Created!</h3>";
        }

    } catch (mysqli_sql_exception $e) {
        // Catches database errors (like duplicate emails or table not found)
        echo "<h3 style='color: red; text-align:center;'>Database Error: " . $e->getMessage() . "</h3>";
    } catch (Exception $e) {
        // Catches our custom errors (like password mismatch)
        echo "<h3 style='color: orange; text-align:center;'>Error:"</h3>";
    }
}

?>
	
<div class="bar">
	<h1>Alex.Info</h1>
	<ul>
		<li> <a href="index.php" >Home </a></li>
		<li><a href=" ">AboutUs</a></li>
		<li><a href=""> Contact</a></li>
		<li><a href="signup.php" style="background-color: rgb(54,163,59); padding: 5px; padding-left: 15px; padding-right: 15px;">Signup </a></li>
		<li><a href=" login.html "style="background-color: rgb(54,163,99); padding: 5px; padding-left: 15px; padding-right: 15px;" >Login</a></li>
	<li><a href=" ">Help</a></li>
	</ul>
</div>
<div id="frm">
	<h2 style="font-family: Time New Roman; color: green;">Signup Form</h2>
	</br>
<form action="" method="Post">
	<input type="text"  id="text" name="username" placeholder="username" required><br><br>
	<input type="email"  id="text" name="email" placeholder="email" required><br><br>
	<span style="font-weight: normal;"> Gender:</span><br>
	<select style="font-size:16px;width:320px; height: 10vh;">
	<option value="Male">Male</option>
	<option value="Female"> Female</option>
	<option value="Others"> Others</option>
</select><br><br>
<input type="password"  id="text" name="password" placeholder="password" required><br><br>
	<input type="password"  id="text" name="Retypepassword" placeholder="Retypepassword" required><br><br>
	<input type="Submit" id ="button" name="Register" value="Signup">
</form>
</div>
<div class="foot">
	<h2>Alex Accadamy &copy 2018 Reserved</h2>

</div>
</div>
</body>
</html>