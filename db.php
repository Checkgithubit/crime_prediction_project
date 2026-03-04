<?php
$conn = new mysqli("localhost", "root", "", "crime_prediction");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>