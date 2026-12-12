<?php

include 'config.php';

$order_id = $_GET['order_id'];

$query = "UPDATE orders 
SET status='Cancelled' 
WHERE order_id='$order_id'";

mysqli_query($conn, $query);

header("Location: orders.php");

?>