<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['order_id'])){
    die("Invalid Request");
}

$order_id = intval($_GET['order_id']);

/* CHECK OWNERSHIP */
$query = "
SELECT * FROM orders 
WHERE order_id=$order_id 
AND user_id=$user_id
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    die("Order not found");
}

/* CANCEL ORDER (NOT DELETE) */
$update = "
UPDATE orders 
SET status='Cancelled'
WHERE order_id=$order_id 
AND user_id=$user_id
";

if(mysqli_query($conn, $update)){

    echo "<script>
        alert('Order Cancelled Successfully');
        window.location.href='orders.php';
    </script>";

} else {
    echo "Error cancelling order";
}
?>