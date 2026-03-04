<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>User Login</h2>

<form method="POST">
<input type="text" name="username" required placeholder="Username">
<input type="password" name="password" required placeholder="Password">
<button type="submit" name="login">Login</button>
</form>

<p>Don't have account?</p>
<a href="register.php"><button>Register</button></a>

</div>
</body>
</html>