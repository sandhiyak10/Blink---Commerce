<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
              WHERE email='$email' 
              AND password='$password'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];

        // Redirect to products page
        header("Location: products.php");
        exit();

    }else{
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.login-box{
    width:350px;
    background:white;
    padding:30px;
    margin:100px auto;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:darkgreen;
}

.error{
    color:red;
    text-align:center;
}

.register-link{
    text-align:center;
    margin-top:15px;
}

a{
    text-decoration:none;
    color:blue;
}

</style>

</head>

<body>

<div class="login-box">

<h2>Login</h2>

<?php
if(isset($error)){
    echo "<p class='error'>$error</p>";
}
?>

<form method="POST">

<input type="email" 
name="email" 
placeholder="Enter Email" 
required>

<input type="password" 
name="password" 
placeholder="Enter Password" 
required>

<button type="submit" name="login">
Login
</button>

</form>

<div class="register-link">

<p>
Don't have an account?
<a href="register.php">Register</a>
</p>

</div>

</div>

</body>
</html>