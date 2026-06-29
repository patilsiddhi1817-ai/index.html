<?php

session_start();

include "db.php";


if(isset($_POST['login']))
{


$email = $_POST['email'];

$password = $_POST['password'];



$result = mysqli_query($conn,

"SELECT * FROM users
WHERE email='$email'
AND password='$password'"

);



if(mysqli_num_rows($result)>0)

{


$user = mysqli_fetch_assoc($result);



$_SESSION['user_id'] = $user['id'];



echo "Login Successful";


echo "<br><a href='orders.php'>Go to Orders</a>";


}

else

{

echo "Invalid Login";

}


}


?>


<!DOCTYPE html>

<html>

<head>

<title>Login</title>


<style>

body{

font-family:Poppins;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:#111;

}


form{

background:white;
padding:30px;
border-radius:20px;

}


input{

display:block;
padding:12px;
margin:15px;
width:250px;

}


button{

padding:12px 30px;
background:#ffd700;
border:0;
border-radius:20px;
cursor:pointer;

}

</style>


</head>


<body>


<form method="POST">


<h2>Login</h2>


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


<button name="login">

Login

</button>


</form>


</body>

</html>