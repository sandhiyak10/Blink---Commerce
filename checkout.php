<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = 0;

/* =========================
   CASE 1: BUY NOW (SINGLE PRODUCT)
========================= */
if(isset($_GET['product_id'])){

    $product_id = intval($_GET['product_id']);

    $query = "SELECT * FROM products WHERE product_id='$product_id'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 0){
        die("Product not found");
    }

    $product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Buy Now</title>
</head>

<body>

<h2>Buy Now Checkout</h2>

<img src="images/<?php echo $product['image']; ?>" width="150">

<h3><?php echo $product['product_name']; ?></h3>
<p>Brand: <?php echo $product['brand']; ?></p>
<h3>₹<?php echo $product['price']; ?></h3>

<form method="POST" action="place_order.php">

<input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

<h4>Select Payment Method</h4>

<input type="radio" name="payment_method" value="COD" checked> COD <br>
<input type="radio" name="payment_method" value="UPI"> UPI <br><br>

<button type="submit">Place Order</button>

</form>

</body>
</html>

<?php
exit();
}

/* =========================
   CASE 2: CART CHECKOUT
========================= */

$query = "
SELECT 
    c.product_id,
    p.product_name,
    p.brand,
    p.price,
    p.image
FROM cart c
JOIN products p ON c.product_id = p.product_id
WHERE c.user_id='$user_id'
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0){
    die("Cart is empty");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart Checkout</title>
</head>

<body>

<h2>Cart Checkout</h2>

<?php while($row = mysqli_fetch_assoc($result)) { 
$total += $row['price'];
?>

<div>
    <img src="images/<?php echo $row['image']; ?>" width="100">
    <h4><?php echo $row['product_name']; ?></h4>
    <p>₹<?php echo $row['price']; ?></p>
</div>

<?php } ?>

<h3>Total: ₹<?php echo $total; ?></h3>

<form method="POST" action="place_order.php">

<input type="hidden" name="from_cart" value="1">

<h4>Select Payment Method</h4>

<input type="radio" name="payment_method" value="COD" checked> COD <br>
<input type="radio" name="payment_method" value="UPI"> UPI <br><br>

<button type="submit">Place Order</button>

</form>

</body>
</html>