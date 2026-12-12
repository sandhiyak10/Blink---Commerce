<?php
session_start();
include 'config.php';

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


// ======================================
// ADD TO WISHLIST (product_id)
// ======================================
if (isset($_GET['add'])) {

    $product_id = intval($_GET['add']);

    // Check if already exists
    $check_query = "
        SELECT wishlist_id 
        FROM wishlist 
        WHERE user_id = ? 
        AND product_id = ?
    ";

    $stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 0) {

        $insert_query = "
            INSERT INTO wishlist (user_id, product_id)
            VALUES (?, ?)
        ";

        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($insert_stmt);
    }

    header("Location: view_wishlist.php");
    exit();
}


// ======================================
// TOGGLE WISHLIST (NEW ADDED FEATURE)
// ======================================
if (isset($_GET['toggle'])) {

    $product_id = intval($_GET['toggle']);

    $check_toggle = "
        SELECT wishlist_id 
        FROM wishlist 
        WHERE user_id = ? 
        AND product_id = ?
    ";

    $stmt = mysqli_prepare($conn, $check_toggle);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // IF EXISTS → REMOVE
    if (mysqli_num_rows($result) > 0) {

        $delete_query = "
            DELETE FROM wishlist
            WHERE user_id = ? 
            AND product_id = ?
        ";

        $delete_stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($delete_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($delete_stmt);
    }

    // IF NOT EXISTS → ADD
    else {

        $insert_query = "
            INSERT INTO wishlist (user_id, product_id)
            VALUES (?, ?)
        ";

        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, "ii", $user_id, $product_id);
        mysqli_stmt_execute($insert_stmt);
    }

    header("Location: view_wishlist.php");
    exit();
}


// ======================================
// REMOVE FROM WISHLIST (wishlist_id)
// ======================================
if (isset($_GET['remove'])) {

    $wishlist_id = intval($_GET['remove']);

    $delete_query = "
        DELETE FROM wishlist
        WHERE wishlist_id = ?
        AND user_id = ?
    ";

    $delete_stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($delete_stmt, "ii", $wishlist_id, $user_id);
    mysqli_stmt_execute($delete_stmt);

    header("Location: view_wishlist.php");
    exit();
}

?>