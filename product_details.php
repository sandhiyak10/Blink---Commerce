<?php

session_start();
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* CHECK PRODUCT ID */

if(!isset($_GET['id'])){

    header("Location: products.php");
    exit();
}

$id = intval($_GET['id']);

/* FETCH PRODUCT */

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM products WHERE product_id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($result);

if(!$product){

    die("Product Not Found");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

<?php echo $product['product_name']; ?>

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

/* BOX */

.product-box{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* IMAGE */

.product-image{
    width:100%;
    height:420px;
    object-fit:contain;
    background:#f8f8f8;
    padding:20px;
    border-radius:15px;
}

/* TEXT */

.product-title{
    font-size:34px;
    font-weight:bold;
}

.brand{
    color:#666;
    font-size:18px;
}

.price{
    color:green;
    font-size:32px;
    font-weight:bold;
    margin-top:20px;
}

.description{
    margin-top:20px;
    color:#444;
    line-height:1.8;
}

/* BUTTON */

.btn-custom{
    padding:12px;
    font-size:16px;
    border-radius:10px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container py-5">

<div class="product-box">

<div class="row align-items-center">

<!-- IMAGE -->

<div class="col-md-6 mb-4">

<img
src="images/<?php echo $product['image']; ?>"
class="product-image">

</div>

<!-- DETAILS -->

<div class="col-md-6">

<h1 class="product-title">

<?php echo $product['product_name']; ?>

</h1>

<div class="brand">

Brand:
<b>

<?php echo $product['brand']; ?>

</b>

</div>

<div class="price">

₹<?php echo number_format($product['price'], 2); ?>

</div>

<!-- DESCRIPTION -->

<div class="description">

<?php

if(!empty($product['description'])){

    echo $product['description'];

} else {

    echo "This is a premium quality product available in Blink Ecommerce.";

}

?>

</div>

<!-- REVIEW FORM -->

<hr class="my-4">

<h3>

⭐ Add Review

</h3>

<form action="submit_review.php"
method="POST">

    <input type="hidden"
    name="product_id"
    value="<?php echo $product['product_id']; ?>">

    <!-- RATING -->

    <div class="mb-3">

        <label class="form-label">

        Rating

        </label>

        <select name="rating"
        class="form-select"
        required>

            <option value="">

            Select Rating

            </option>

            <option value="5">
            ⭐⭐⭐⭐⭐
            </option>

            <option value="4">
            ⭐⭐⭐⭐
            </option>

            <option value="3">
            ⭐⭐⭐
            </option>

            <option value="2">
            ⭐⭐
            </option>

            <option value="1">
            ⭐
            </option>

        </select>

    </div>

    <!-- REVIEW -->

    <div class="mb-3">

        <label class="form-label">

        Review

        </label>

        <textarea
        name="review"
        class="form-control"
        rows="4"
        placeholder="Write your review..."
        required></textarea>

    </div>

    <button class="btn btn-warning">

        Submit Review

    </button>

</form> 
<!-- BUTTONS -->

<div class="d-grid gap-3 mt-4">

<a href="products.php?add=<?php echo $product['product_id']; ?>"
class="btn btn-success btn-custom">

🛒 Add To Cart

</a>

<a href="wishlist.php?add=<?php echo $product['product_id']; ?>"
class="btn btn-dark btn-custom">

❤️ Add To Wishlist

</a>

<a href="checkout.php?product_id=<?php echo $product['product_id']; ?>"
class="btn btn-primary btn-custom">

Buy Now

</a>

<a href="products.php"
class="btn btn-secondary btn-custom">

← Back To Products

</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>