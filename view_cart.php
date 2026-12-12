<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   GET CART ITEMS
========================= */

$query = "
SELECT 
    c.cart_id,
    c.product_id,
    c.quantity,
    p.product_name,
    p.brand,
    p.price,
    p.image
FROM cart c
JOIN products p ON c.product_id = p.product_id
WHERE c.user_id = '$user_id'
";

$result = mysqli_query($conn, $query);

$grand_total = 0;
?>

<!DOCTYPE html>
<html>
<head>

<title>Cart Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:60%;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.item{
    text-align:center;
    border-bottom:1px solid #ddd;
    padding:15px;
}

.item img{
    width:150px;
    height:150px;
    object-fit:contain;
}

.remove-btn{
    display:inline-block;
    margin-top:10px;
    padding:5px 10px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

/* QUANTITY BUTTONS */

.qty-btn{
    padding:5px 12px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    font-weight:bold;
}

.minus{
    background:red;
}

.plus{
    background:green;
}

.quantity-box{
    margin-top:10px;
}

</style>
</head>

<body>

<div class="box">

<h2 class="text-center">Cart Checkout</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)) { 

$item_total = $row['price'] * $row['quantity'];

$grand_total += $item_total;

?>

<div class="item">

    <img src="images/<?php echo $row['image']; ?>">

    <h4><?php echo $row['product_name']; ?></h4>

    <p>Brand: <?php echo $row['brand']; ?></p>

    <p>
        Price: ₹<?php echo number_format($row['price'], 2); ?>
    </p>

    <!-- QUANTITY -->

    <div class="quantity-box">

        <a href="update_cart.php?action=decrease&id=<?php echo $row['cart_id']; ?>"
           class="qty-btn minus">

           -

        </a>

        <span style="margin:0 15px;font-weight:bold;font-size:18px;">

            <?php echo $row['quantity']; ?>

        </span>

        <a href="update_cart.php?action=increase&id=<?php echo $row['cart_id']; ?>"
           class="qty-btn plus">

           +

        </a>

    </div>

    <!-- ITEM TOTAL -->

    <h5 class="text-success mt-3">

        Total:
        ₹<?php echo number_format($item_total, 2); ?>

    </h5>

    <!-- REMOVE BUTTON -->

    <a href="remove_cart.php?cart_id=<?php echo $row['cart_id']; ?>"
       class="remove-btn">

        Remove

    </a>

</div>

<?php } ?>

<hr>

<h3 class="text-center">

    Total:
    ₹<?php echo number_format($grand_total, 2); ?>

</h3>

<form method="POST" action="place_order.php">

    <input type="hidden" name="from_cart" value="1">

    <h5>Select Payment Method</h5>

    <label>
        <input type="radio"
               name="payment_method"
               value="COD"
               checked>

        Cash on Delivery
    </label>

    <br><br>

    <label>
        <input type="radio"
               name="payment_method"
               value="UPI">

        UPI
    </label>

    <br><br>

    <button class="btn btn-success w-100">

        Place Order

    </button>

</form>

<?php } else { ?>

<h3 class="text-danger text-center">

    Cart is empty

</h3>

<?php } ?>

</div>

</body>
</html>