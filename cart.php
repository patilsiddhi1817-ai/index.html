<?php
session_start();

if(!isset($_SESSION['cart']) || empty($_SESSION['cart']))
{
    echo "<h2>Your cart is empty</h2>";
    echo "<a href='index.php'>Continue Shopping</a>";
    exit;
}

$products = [

1=>[
"name"=>"Puma Running Shoes",
"price"=>2999,
"image"=>"images/shoe1.jpg"
],

2=>[
"name"=>"Puma Sports Shoes",
"price"=>3999,
"image"=>"images/shoe2.jpg"
],

3=>[
"name"=>"Puma Sneakers",
"price"=>2499,
"image"=>"images/shoe3.jpg"
]

];


$total=0;

?>

<!DOCTYPE html>
<html>
<head>

<title>Cart</title>

<style>

body{
font-family:Arial;
}

.card{
display:flex;
gap:20px;
padding:20px;
border:1px solid #ddd;
margin:20px;
}

img{
width:120px;
}

button{
background:black;
color:white;
padding:10px;
border:none;
}

</style>

</head>

<body>


<h1>Your Cart</h1>


<?php


foreach($_SESSION['cart'] as $id=>$qty)
{

if(isset($products[$id]))
{

$p=$products[$id];

$total += $p['price']*$qty;


?>


<div class="card">

<img src="<?php echo $p['image'];?>">


<div>

<h2><?php echo $p['name'];?></h2>

<p>
Price : ₹<?php echo $p['price'];?>
</p>

<p>
Quantity : <?php echo $qty;?>
</p>


</div>


</div>


<?php

}

}


?>


<h2>
Total Amount : ₹<?php echo $total;?>
</h2>


<a href="checkout.php">

<button>
Checkout
</button>

</a>



</body>
</html>