<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>

<title>Home Page</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container py-5">

<h1 class="text-center">
Welcome to Blink Project
</h1>

<?php

if(isset($_SESSION['user'])){

    echo "<h3 class='text-success text-center'>
    Login Successful
    </h3>";

}else{

    echo "<h3 class='text-danger text-center'>
    User Not Logged In
    </h3>";
}

?>

</div>

</body>
</html>