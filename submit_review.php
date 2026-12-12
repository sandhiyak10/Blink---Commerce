<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $product_id = intval($_POST['product_id']);

    $rating = intval($_POST['rating']);

    $review = mysqli_real_escape_string(
        $conn,
        $_POST['review']
    );

    mysqli_query($conn,"
        INSERT INTO reviews
        (
            user_id,
            product_id,
            rating,
            review
        )
        VALUES
        (
            '$user_id',
            '$product_id',
            '$rating',
            '$review'
        )
    ");

    echo "
    <script>

    alert('Review submitted successfully!');

    window.location.href='product_details.php?id=$product_id';

    </script>
    ";
}
?>