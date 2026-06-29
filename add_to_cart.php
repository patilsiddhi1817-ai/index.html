<?php

session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    echo "Please login first";
    exit;
}

$user = $_SESSION['user_id'];

$product = $_POST['product_id'];

mysqli_query($conn,"
INSERT INTO cart(user_id, product_id, quantity)
VALUES('$user','$product',1)
");

echo "Added to cart";

?>