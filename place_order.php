<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_POST['payment_method'])){
    die("Invalid Request");
}

$payment_method = $_POST['payment_method'];

/* =========================
   PAYMENT STATUS
========================= */

if($payment_method == "COD"){

    $payment_status = "Pending";
    $order_status = "Pending";

} else {

    $payment_status = "Paid";
    $order_status = "Processing";
}

/* =========================
   BUY NOW FLOW
========================= */

if(isset($_POST['product_id'])){

    $product_id = intval($_POST['product_id']);

    $product = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT price FROM products
        WHERE product_id='$product_id'
    "));

    mysqli_query($conn,"
        INSERT INTO orders
        (
            user_id,
            product_id,
            total_price,
            status,
            payment_status,
            payment_method,
            order_date
        )
        VALUES
        (
            '$user_id',
            '$product_id',
            '".$product['price']."',
            '$order_status',
            '$payment_status',
            '$payment_method',
            NOW()
        )
    ");

}

/* =========================
   CART FLOW
========================= */

else {

    $cart = mysqli_query($conn,"
        SELECT c.product_id,
               c.quantity,
               p.price
        FROM cart c
        JOIN products p
        ON c.product_id = p.product_id
        WHERE c.user_id='$user_id'
    ");

    if(mysqli_num_rows($cart) == 0){
        die("Cart is empty");
    }

    while($row = mysqli_fetch_assoc($cart)){

        $total_price =
        $row['price'] * $row['quantity'];

        mysqli_query($conn,"
            INSERT INTO orders
            (
                user_id,
                product_id,
                total_price,
                status,
                payment_status,
                payment_method,
                order_date
            )
            VALUES
            (
                '$user_id',
                '".$row['product_id']."',
                '$total_price',
                '$order_status',
                '$payment_status',
                '$payment_method',
                NOW()
            )
        ");
    }

    /* CLEAR CART */

    mysqli_query($conn,"
        DELETE FROM cart
        WHERE user_id='$user_id'
    ");
}

/* =========================
   PAYMENT SUCCESS FLOW
========================= */

if($payment_method == "UPI"){

    header("Location: payment_success.php");
    exit();

} else {

    echo "
    <script>

    alert('Order placed successfully!');

    window.location.href='orders.php';

    </script>
    ";
}
?>