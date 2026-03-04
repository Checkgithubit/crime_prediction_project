<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Welcome <?php echo $_SESSION['username']; ?></h2>

<a href="index.php"><button>Predict Crime</button></a><br><br>
<a href="history.php"><button>View History</button></a><br><br>
<a href="logout.php"><button>Logout</button></a>

</div>
</body>
</html>