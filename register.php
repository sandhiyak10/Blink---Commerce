<?php

include 'config.php';

if(isset($_POST['register']))
{
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO users(first_name, last_name, email, password, phone)
    VALUES('$first_name', '$last_name', '$email', '$password', '$phone')";

    mysqli_query($conn, $query);

    header("Location: login.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <style>

        body{
            font-family: Arial;
            background-color: #f5f5f5;
        }

        .form-box{
            width: 350px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            margin-top: 15px;
            cursor: pointer;
        }

    </style>

</head>
<body>

<div class="form-box">

<h2>Register</h2>

<form method="POST">

    <input type="text" name="first_name" placeholder="First Name" required>

    <input type="text" name="last_name" placeholder="Last Name">

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <input type="text" name="phone" placeholder="Phone Number">

    <button type="submit" name="register">Register</button>

</form>

</div>

</body>
</html>