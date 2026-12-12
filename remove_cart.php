<?php

session_start();

include 'config.php';

/* CHECK LOGIN */

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* CHECK CART ID */

if(isset($_GET['cart_id'])){

    $cart_id = intval($_GET['cart_id']);

    /* DELETE PRODUCT */

    $delete = mysqli_query(
        $conn,
        "DELETE FROM cart
        WHERE cart_id='$cart_id'
        AND user_id='$user_id'"
    );

}

/* REDIRECT */

header("Location: view_cart.php");

exit();

?>