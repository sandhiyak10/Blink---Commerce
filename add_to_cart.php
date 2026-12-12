<?php

session_start();
include 'config.php';

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Logged-in User
$user_id = $_SESSION['user_id'];


// ======================================
// ADD TO CART
// ======================================
if (isset($_GET['product_id'])) {

    $product_id = intval($_GET['product_id']);

    // Check if product already exists in cart
    $check_query = "
        SELECT * FROM cart
        WHERE user_id = '$user_id'
        AND product_id = '$product_id'
    ";

    $check_result = mysqli_query($conn, $check_query);


    // If NOT exists -> insert
    if (mysqli_num_rows($check_result) == 0) {

        $insert_query = "
            INSERT INTO cart(
                user_id,
                product_id
            )

            VALUES(
                '$user_id',
                '$product_id'
            )
        ";

        mysqli_query($conn, $insert_query);
    }

    header("Location: view_cart.php");
    exit();
}



// ======================================
// REMOVE FROM CART
// ======================================
if (isset($_GET['remove'])) {

    $cart_id = intval($_GET['remove']);

    $delete_query = "
        DELETE FROM cart
        WHERE cart_id = '$cart_id'
        AND user_id = '$user_id'
    ";

    mysqli_query($conn, $delete_query);

    header("Location: view_cart.php");
    exit();
}

?>