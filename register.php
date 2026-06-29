<?php

include "db.php";


if(isset($_POST['register']))
{


$name = $_POST['name'];

$email = $_POST['email'];

$password = $_POST['password'];



$sql =
"INSERT INTO users(name,email,password)

VALUES

('$name','$email','$password')";



if(mysqli_query($conn,$sql))
{

echo "Registration Successful";

}

else

{

echo "Registration Failed";

}


}

?>


<!DOCTYPE html>

<html>

<head>

<title>Register</title>


<style>

body{

font-family:Poppins;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
background:#111;

}


form{

background:white;
padding:30px;
border-radius:20px;

}


input{

display:block;
margin:15px;
padding:12px;
width:250px;

}


button{

padding:12px 30px;
background:#ffd700;
border:none;
border-radius:20px;
cursor:pointer;

}

</style>


</head>


<body>


<form method="POST">


<h2>Create Account</h2>


<input 
type="text"
name="name"
placeholder="Name"
required>



<input 
type="email"
name="email"
placeholder="Email"
required>



<input 
type="password"
name="password"
placeholder="Password"
required>



<button name="register">

Register

</button>


</form>


</body>

</html>