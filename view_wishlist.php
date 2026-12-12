<?php

session_start();
include 'config.php';

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Logged-in User
$user_id = $_SESSION['user_id'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Wishlist</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-4">

    <!-- Heading -->
    <h1 class="text-center mb-4">
        My Wishlist
    </h1>

    <!-- Back Button -->
    <div class="text-center mb-4">

        <a href="products.php"
           class="btn btn-dark">

           Back To Products

        </a>

    </div>

    <div class="row">

<?php

$query = "
    SELECT
        w.wishlist_id,
        p.product_id,
        p.product_name,
        p.brand,
        p.price,
        p.image
    FROM wishlist w

    INNER JOIN products p
    ON w.product_id = p.product_id

    WHERE w.user_id = ?
";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $user_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


// Check Wishlist Items
if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

        <div class="col-md-4 mb-4">

            <div class="card shadow h-100">

                <!-- Product Image -->
                <img src="images/<?php echo htmlspecialchars($row['image']); ?>"
                     class="card-img-top"
                     style="height:220px; object-fit:cover;"
                     alt="Product Image">

                <div class="card-body d-flex flex-column">

                    <!-- Product Name -->
                    <h4 class="card-title">
                        <?php echo htmlspecialchars($row['product_name']); ?>
                    </h4>

                    <!-- Brand -->
                    <p class="card-text">
                        Brand:
                        <b>
                            <?php echo htmlspecialchars($row['brand']); ?>
                        </b>
                    </p>

                    <!-- Price -->
                    <h5 class="text-success mb-3">
                        ₹<?php echo htmlspecialchars($row['price']); ?>
                    </h5>

                    <!-- Remove Button -->
                    <a href="wishlist.php?remove=<?php echo $row['wishlist_id']; ?>"
                       class="btn btn-danger w-100">

                       Remove From Wishlist

                    </a>

                </div>

            </div>

        </div>

<?php

    }

} else {

?>

    <div class="col-12">

        <div class="alert alert-warning text-center">

            Your Wishlist Is Empty

        </div>

    </div>

<?php

}

?>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>