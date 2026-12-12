<?php

include 'config.php';

$product_id = $_GET['id'];

$query = "INSERT INTO cart(user_id, product_id)
VALUES ('1', '$product_id')";

mysqli_query($conn, $query);

header("Location: view_cart.php");

?>