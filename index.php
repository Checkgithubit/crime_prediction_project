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
<title>Crime Prediction</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2>Crime Prediction</h2>

<form action="predict.php" method="POST">

<input type="text" name="area" placeholder="Urban/Rural" required>

<select name="crime_type" required>
<option value="">Select Crime</option>
<option>Theft</option>
<option>Assault</option>
<option>Burglary</option>
<option>Robbery</option>
</select>

<input type="number" name="month" placeholder="Month (1-12)" required>
<input type="number" name="previous_crime" placeholder="Previous Crime Count" required>
<input type="number" name="population_density" placeholder="Population Density" required>

<select name="time_of_day" required>
<option>Morning</option>
<option>Afternoon</option>
<option>Night</option>
</select>

<select name="age_group" required>
<option>Under 18</option>
<option>18-40</option>
<option>Above 40</option>
</select>

<button type="submit">Predict</button>
</form>

<br>
<a href="dashboard.php"><button>Back to Dashboard</button></a>

</div>
</body>
</html>