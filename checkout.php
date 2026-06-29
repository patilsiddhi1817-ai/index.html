<?php

include "db.php";
include "session.php";


if(!isset($_SESSION['user_id']))
{

echo "Please login first";

exit;

}


$user=$_SESSION['user_id'];



$cart=mysqli_query($conn,

"SELECT * FROM cart
WHERE user_id='$user'"

);



while($item=mysqli_fetch_assoc($cart))
{


$product=$item['product_id'];

$qty=$item['quantity'];



mysqli_query($conn,

"INSERT INTO orders
(user_id,product_id,quantity)

VALUES

('$user','$product','$qty')"

);


}



echo "Order Placed Successfully";


?>