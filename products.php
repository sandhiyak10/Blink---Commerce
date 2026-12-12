<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   ADD TO CART (SECURE)
========================= */

if (isset($_GET['add'])) {

    $product_id = intval($_GET['add']);

    $stmt = mysqli_prepare($conn, "SELECT product_id FROM products WHERE product_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $check = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check) > 0) {

        $stmt2 = mysqli_prepare($conn,
            "SELECT cart_id FROM cart WHERE user_id = ? AND product_id = ?"
        );
        mysqli_stmt_bind_param($stmt2, "ii", $user_id, $product_id);
        mysqli_stmt_execute($stmt2);
        $cart_check = mysqli_stmt_get_result($stmt2);

        if (mysqli_num_rows($cart_check) > 0) {

            $stmt3 = mysqli_prepare($conn,
                "UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?"
            );
            mysqli_stmt_bind_param($stmt3, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt3);

        } else {

            $stmt4 = mysqli_prepare($conn,
                "INSERT INTO cart (user_id, product_id, quantity, added_at)
                 VALUES (?, ?, 1, NOW())"
            );
            mysqli_stmt_bind_param($stmt4, "ii", $user_id, $product_id);
            mysqli_stmt_execute($stmt4);
        }
    }

    header("Location: view_cart.php");
    exit();
}

/* =========================
   PRODUCT QUERY (SEARCH + FILTER + PRICE + SORT)
========================= */

$query = "SELECT * FROM products WHERE 1=1";

/* SEARCH */
if (!empty($_GET['search'])) {

    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $query .= " AND (product_name LIKE '%$search%' OR brand LIKE '%$search%')";
}

/* CATEGORY */
if (!empty($_GET['category'])) {

    $category_id = intval($_GET['category']);

    $query .= " AND category_id = $category_id";
}

/* PRICE FILTER */
if (!empty($_GET['min_price']) && !empty($_GET['max_price'])) {

    $min = intval($_GET['min_price']);
    $max = intval($_GET['max_price']);

    $query .= " AND price BETWEEN $min AND $max";
}

/* SORT */
if (!empty($_GET['sort'])) {

    if ($_GET['sort'] == "low_high") {
        $query .= " ORDER BY price ASC";
    }
    elseif ($_GET['sort'] == "high_low") {
        $query .= " ORDER BY price DESC";
    }
    elseif ($_GET['sort'] == "newest") {
        $query .= " ORDER BY product_id DESC";
    }

} else {
    $query .= " ORDER BY product_id DESC";
}

$result = mysqli_query($conn, $query);

/* =========================
   GET CATEGORIES
========================= */

$category_result = mysqli_query($conn, "SELECT * FROM categories");

?>

<!DOCTYPE html>
<html>
<head>

<title>Products</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card-box{
    border:none;
    border-radius:15px;
    overflow:hidden;
    transition:0.3s;
}

.card-box:hover{
    transform:scale(1.03);
}

.img-box{
    height:220px;
    object-fit:contain;
    background:white;
    padding:10px;
}

.product-link{
    text-decoration:none;
    color:black;
}

.product-link:hover{
    color:#0d6efd;
}

</style>

</head>

<body>

<div class="container py-4">

<h1 class="text-center mb-4">🛍 Blink Ecommerce</h1>

<div class="text-center mb-4">

    <a href="view_cart.php" class="btn btn-success me-2">View Cart</a>
    <a href="view_wishlist.php" class="btn btn-warning me-2">Wishlist</a>
    <a href="orders.php" class="btn btn-primary me-2">Orders</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>

</div>

<!-- SEARCH -->
<form method="GET" class="mb-4">

    <div class="input-group">

        <input type="text"
               name="search"
               class="form-control"
               placeholder="Search products..."
               value="<?php echo $_GET['search'] ?? ''; ?>">

        <button class="btn btn-dark">Search</button>

    </div>

</form>

<!-- CATEGORY -->
<div class="mb-4 text-center">

<a href="products.php" class="btn btn-secondary me-2 mb-2">All</a>

<?php while($cat = mysqli_fetch_assoc($category_result)) { ?>

<a href="products.php?category=<?php echo $cat['category_id']; ?>"
   class="btn btn-dark me-2 mb-2">

   <?php echo $cat['category_name']; ?>

</a>

<?php } ?>

</div>

<!-- PRICE + SORT FILTER -->
<form method="GET" class="mb-4">

<div class="row">

    <div class="col-md-3">
        <input type="number" name="min_price" class="form-control" placeholder="Min Price">
    </div>

    <div class="col-md-3">
        <input type="number" name="max_price" class="form-control" placeholder="Max Price">
    </div>

    <div class="col-md-3">
        <select name="sort" class="form-control">

            <option value="">Sort By</option>
            <option value="low_high">Low → High</option>
            <option value="high_low">High → Low</option>
            <option value="newest">Newest First</option>

        </select>

    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">Apply</button>
    </div>

</div>

</form>

<!-- PRODUCTS -->
<div class="row">

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">

<div class="card card-box shadow text-center h-100">

    <a href="product_details.php?id=<?php echo $row['product_id']; ?>">

        <img src="images/<?php echo $row['image']; ?>" class="img-box w-100">

    </a>

    <div class="card-body">

        <h4>
            <a href="product_details.php?id=<?php echo $row['product_id']; ?>" class="product-link">
                <?php echo $row['product_name']; ?>
            </a>
        </h4>

        <p>Brand: <b><?php echo $row['brand']; ?></b></p>

        <h5 class="text-success">
            ₹<?php echo number_format($row['price'], 2); ?>
        </h5>

        <!-- WISHLIST -->
        <a href="wishlist.php?add=<?php echo $row['product_id']; ?>"
           class="btn btn-warning w-100 mb-2">
           ❤️ Add to Wishlist
        </a>

        <!-- CART -->
        <a href="products.php?add=<?php echo $row['product_id']; ?>"
           class="btn btn-success w-100 mb-2">
           🛒 Add to Cart
        </a>

        <!-- BUY -->
        <a href="checkout.php?product_id=<?php echo $row['product_id']; ?>"
           class="btn btn-primary w-100 mb-2">
           Buy Now
        </a>

        <!-- DETAILS -->
        <a href="product_details.php?id=<?php echo $row['product_id']; ?>"
           class="btn btn-dark w-100">
           View Details
        </a>

    </div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>