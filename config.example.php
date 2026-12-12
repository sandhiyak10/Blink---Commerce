
<?php

$conn = mysqli_connect(
    "localhost",
    "YOUR_DATABASE_USERNAME",
    "YOUR_DATABASE_PASSWORD",
    "YOUR_DATABASE_NAME"
);

if (!$conn) {
    die("Connection Failed");
}

?>
