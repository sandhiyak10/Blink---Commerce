<?php

include 'config.php';

$id = $_GET['id'];

$query = "DELETE FROM wishlist WHERE product_id='$id'";

mysqli_query($conn, $query);

header("Location: view_wishlist.php");

?>