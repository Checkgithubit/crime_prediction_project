<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'db.php';
$result = $conn->query("SELECT * FROM predictions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>History</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Prediction History</h2>

<table border="1" width="100%">
<tr>
<th>Area</th>
<th>Crime</th>
<th>Risk</th>
<th>Probability</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['area']; ?></td>
<td><?php echo $row['crime_type']; ?></td>
<td><?php echo $row['risk_level']; ?></td>
<td><?php echo $row['probability']; ?>%</td>
<td><?php echo $row['prediction_date']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php"><button>Back to Dashboard</button></a>

</div>
</body>
</html>