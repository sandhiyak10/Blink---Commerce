<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Payment Success</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.box{
    width:400px;
    margin:100px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.success{
    font-size:70px;
    color:green;
}

</style>

</head>

<body>

<div class="box">

<div class="success">

✅

</div>

<h2 class="mt-3">

Payment Successful

</h2>

<p>

Your order has been placed successfully.

</p>

<a href="orders.php"
class="btn btn-success mt-3">

View Orders

</a>

</div>

</body>
</html>