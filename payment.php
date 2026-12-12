<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['order_id'])){
    die("Invalid Request");
}

$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['order_id']);

/* GET ORDER */
$query = "
SELECT 
    o.order_id,
    o.status,
    o.payment_status,
    o.payment_method,
    o.user_id,
    p.product_name,
    p.brand,
    p.image,
    p.price
FROM orders o
JOIN products p ON o.product_id = p.product_id
WHERE o.order_id = $order_id
LIMIT 1
";

$result = mysqli_query($conn, $query);

if(!$result || mysqli_num_rows($result) == 0){
    die("Order not found");
}

$order = mysqli_fetch_assoc($result);

/* SECURITY CHECK */
if($order['user_id'] != $user_id){
    die("Unauthorized access");
}

/* COD CHECK */
if(strtoupper($order['payment_method']) == "COD"){
    die("This order is Cash on Delivery. No online payment required.");
}

/* ALREADY PAID CHECK */
if(strtolower($order['payment_status']) == "paid"){
    header("Location: orders.php");
    exit();
}

/* PAYMENT PROCESS */
if(isset($_POST['pay_now'])){

    $update = "
    UPDATE orders 
    SET payment_status='Paid', status='Processing'
    WHERE order_id = $order_id
    AND user_id = $user_id
    ";

    if(mysqli_query($conn, $update)){
        echo "<script>
            alert('Payment Successful!');
            window.location.href='orders.php';
        </script>";
        exit();
    } else {
        die("Payment Failed");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Page</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.box{
    width:420px;
    margin:80px auto;
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

img{
    width:100%;
    height:200px;
    object-fit:contain;
}
</style>
</head>

<body>

<div class="box">

<h3>UPI Payment</h3>

<img src="images/<?php echo $order['image']; ?>">

<h5><?php echo $order['product_name']; ?></h5>
<p>Brand: <?php echo $order['brand']; ?></p>

<h3 class="text-success">₹<?php echo $order['price']; ?></h3>

<p>
<b>Status:</b> <?php echo ucfirst($order['status']); ?><br>
<b>Payment:</b> <?php echo ucfirst($order['payment_status']); ?><br>
<b>Method:</b> <?php echo strtoupper($order['payment_method']); ?>
</p>

<!-- PAYMENT BUTTON -->
<form method="POST">
<button type="submit" name="pay_now" class="btn btn-success w-100">
Pay Now (UPI)
</button>
</form>

<br>

<a href="orders.php" class="btn btn-secondary w-100">
Cancel
</a>

</div>

</body>
</html>