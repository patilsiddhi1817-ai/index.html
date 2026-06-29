<?php

include "db.php";
session_start();


if(!isset($_SESSION['user_id']))
{
    echo "Please login first";
    exit;
}


$user = $_SESSION['user_id'];



$query = mysqli_query($conn,

"SELECT 
orders.id,
products.name,
products.price,
orders.quantity,
orders.order_date

FROM orders

JOIN products

ON orders.product_id = products.id

WHERE orders.user_id='$user'"

);


?>


<!DOCTYPE html>

<html>

<head>

<title>My Orders</title>


<style>

body{

font-family:Poppins;
padding:40px;

}


table{

width:100%;
border-collapse:collapse;

}


td,th{

padding:15px;
border:1px solid #ddd;

}


h1{

text-align:center;

}

</style>


</head>


<body>


<h1>My Orders</h1>



<table>


<tr>

<th>Order ID</th>

<th>Product</th>

<th>Price</th>

<th>Quantity</th>

<th>Date</th>


</tr>



<?php

while($row=mysqli_fetch_assoc($query))
{


?>


<tr>


<td>

<?= $row['id']; ?>

</td>


<td>

<?= $row['name']; ?>

</td>


<td>

₹<?= $row['price']; ?>

</td>


<td>

<?= $row['quantity']; ?>

</td>


<td>

<?= $row['order_date']; ?>

</td>


</tr>



<?php

}

?>


</table>



</body>

</html>