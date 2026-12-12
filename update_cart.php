<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['action']) && isset($_GET['id'])){

    $cart_id = intval($_GET['id']);

    $action = $_GET['action'];

    // GET CURRENT QUANTITY

    $query = "
    SELECT quantity
    FROM cart
    WHERE cart_id='$cart_id'
    AND user_id='$user_id'
    ";

    $result = mysqli_query($conn, $query);

    $row = mysqli_fetch_assoc($result);

    if($row){

        $quantity = $row['quantity'];

        // INCREASE QUANTITY

        if($action == "increase"){

            $new_quantity = $quantity + 1;

            mysqli_query(
                $conn,
                "UPDATE cart
                SET quantity='$new_quantity'
                WHERE cart_id='$cart_id'"
            );
        }

        // DECREASE QUANTITY

        elseif($action == "decrease"){

            $new_quantity = $quantity - 1;

            // REMOVE ITEM IF 0

            if($new_quantity <= 0){

                mysqli_query(
                    $conn,
                    "DELETE FROM cart
                    WHERE cart_id='$cart_id'"
                );

            } else {

                mysqli_query(
                    $conn,
                    "UPDATE cart
                    SET quantity='$new_quantity'
                    WHERE cart_id='$cart_id'"
                );
            }
        }
    }
}

header("Location: view_cart.php");
exit();
?>