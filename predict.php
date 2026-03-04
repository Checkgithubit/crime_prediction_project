<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

$area = $_POST['area'];
$crime_type = $_POST['crime_type'];
$month = $_POST['month'];
$previous_crime = $_POST['previous_crime'];
$population_density = $_POST['population_density'];
$time_of_day = $_POST['time_of_day'];
$age_group = $_POST['age_group'];

$score = 0;
$score += ($previous_crime * 0.4);
$score += ($population_density / 1000) * 0.2;

if($area == "Urban") $score += 2;
if($time_of_day == "Night") $score += 3;
if($age_group == "18-40") $score += 2;

if($score >= 8) $risk = "High Crime Risk";
elseif($score >= 4) $risk = "Medium Crime Risk";
else $risk = "Low Crime Risk";

$probability = min(100, round($score * 10,2));

$sql = "INSERT INTO predictions 
(area,crime_type,month,previous_crime,population_density,time_of_day,age_group,risk_score,probability,risk_level)
VALUES
('$area','$crime_type','$month','$previous_crime','$population_density','$time_of_day','$age_group','$score','$probability','$risk')";

$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<h2><?php echo $risk; ?></h2>
<p>Probability: <?php echo $probability; ?>%</p>

<a href="index.php"><button>Predict Again</button></a>
<a href="history.php"><button>View History</button></a>
<a href="dashboard.php"><button>Dashboard</button></a>

</div>
</body>
</html>