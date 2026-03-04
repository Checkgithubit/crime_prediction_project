<?php
include 'db.php';

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "INSERT INTO users (username,email,password)
            VALUES ('$username','$email','$password')";
    
    if($conn->query($sql)){
        header("Location: login.php");
        exit();
    } else {
        echo "<script>alert('Username already exists');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>User Registration</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="register">Register</button>
</form>

<p>Already have account?</p>
<a href="login.php"><button>Login</button></a>

</div>
</body>
</html>