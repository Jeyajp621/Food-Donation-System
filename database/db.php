<?php
$servername = "localhost";
$port = "3307"; 
$username = "root";
$password = "";
$database = "food_donation";

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

