<?php

$conn = mysqli_connect(
"localhost",
"root",
"",
"pumastore",
3307
);


if(!$conn)
{
    die("Database connection failed");
}

?>