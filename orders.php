<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT 
    o.order_id,
    o.total_price,
    o.status,
    o.payment_status,
    o.payment_method,
    o.order_date,
    p.product_name,
    p.brand,
    p.image
FROM orders o
JOIN products p ON o.product_id = p.product_id
WHERE o.user_id = '$user_id'
ORDER BY o.order_id DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.container{
    margin-top:30px;
}

/* ORDER CARD */

.order-card{
    background:#fff;
    border-radius:15px;
    padding:20px;
    margin-bottom:25px;
    display:flex;
    gap:20px;
    align-items:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    transition:0.3s;
}

.order-card:hover{
    transform:scale(1.01);
}

.order-card img{
    width:140px;
    height:140px;
    object-fit:contain;
    border-radius:10px;
    background:#f8f8f8;
    padding:10px;
}

/* TEXT */

.price{
    font-size:20px;
    color:green;
    font-weight:bold;
}

.small-text{
    font-size:14px;
    color:#555;
    margin-top:4px;
}

/* STATUS BADGE */

.badge-status{
    padding:6px 14px;
    border-radius:20px;
    color:white;
    font-size:13px;
    display:inline-block;
    font-weight:bold;
}

.pending{background:orange;}
.processing{background:#0ea5e9;}
.shipped{background:#2563eb;}
.delivered{background:#16a34a;}
.cancelled{background:red;}

/* CANCEL BUTTON */

.cancel-btn{
    display:inline-block;
    margin-top:12px;
    padding:7px 14px;
    background:red;
    color:white;
    text-decoration:none;
    border-radius:6px;
    font-size:13px;
    transition:0.3s;
}

.cancel-btn:hover{
    background:darkred;
}

/* ORDER TRACKING */

.tracking-container{
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    margin-top:18px;
}

.step{
    padding:7px 14px;
    border-radius:20px;
    background:#d1d5db;
    color:black;
    font-size:12px;
    font-weight:bold;
}

.active{
    background:green;
    color:white;
}

.line{
    width:35px;
    height:3px;
    background:#9ca3af;
}

/* MOBILE */

@media(max-width:768px){

.order-card{
    flex-direction:column;
    text-align:center;
}

.tracking-container{
    justify-content:center;
}

}

</style>
</head>

<body>

<div class="container">

<h2 class="text-center mb-4">🧾 My Orders</h2>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)) {

$status = $row['status'];
$status_lower = strtolower($status);

?>

<div class="order-card">

    <!-- PRODUCT IMAGE -->
    <img src="images/<?php echo $row['image']; ?>">

    <!-- ORDER DETAILS -->
    <div style="width:100%">

        <h4>
            <?php echo $row['product_name']; ?>
        </h4>

        <div class="small-text">
            Brand: <b><?php echo $row['brand']; ?></b>
        </div>

        <div class="small-text">
            Order Date: <?php echo $row['order_date']; ?>
        </div>

        <div class="price">
            ₹<?php echo number_format($row['total_price'], 2); ?>
        </div>

        <div class="small-text">
            Payment Method:
            <?php echo $row['payment_method']; ?>
        </div>

        <div class="small-text">
            Payment Status:
            <b><?php echo $row['payment_status']; ?></b>
        </div>

        <!-- STATUS BADGE -->

        <div class="mt-3">

            <span class="badge-status <?php echo $status_lower; ?>">

                <?php echo ucfirst($status); ?>

            </span>

        </div>

        <!-- ORDER TRACKING -->

        <?php if($status != "Cancelled"){ ?>

        <div class="tracking-container">

            <div class="step <?php
            if($status == 'Pending' || $status == 'Processing' || $status == 'Shipped' || $status == 'Delivered')
            echo 'active';
            ?>">
                Pending
            </div>

            <div class="line"></div>

            <div class="step <?php
            if($status == 'Processing' || $status == 'Shipped' || $status == 'Delivered')
            echo 'active';
            ?>">
                Processing
            </div>

            <div class="line"></div>

            <div class="step <?php
            if($status == 'Shipped' || $status == 'Delivered')
            echo 'active';
            ?>">
                Shipped
            </div>

            <div class="line"></div>

            <div class="step <?php
            if($status == 'Delivered')
            echo 'active';
            ?>">
                Delivered
            </div>

        </div>

        <?php } ?>

        <!-- CANCELLED MESSAGE -->

        <?php if($status == "Cancelled"){ ?>

            <div style="margin-top:15px;color:red;font-weight:bold;">
                Order Cancelled ❌
            </div>

        <?php } ?>

        <!-- CANCEL BUTTON -->

        <?php if($status_lower == "pending"){ ?>

            <a class="cancel-btn"
               href="remove_order.php?order_id=<?php echo $row['order_id']; ?>"
               onclick="return confirm('Are you sure you want to cancel this order?')">

               Cancel Order

            </a>

        <?php } ?>

    </div>

</div>

<?php
}

} else {

echo "
<div class='alert alert-warning text-center'>
No Orders Found
</div>
";

}
?>

</div>

</body>
</html>