<?php 

$servername = "localhost";
$username = "sa1793d8_user";
$password = "sa1793d8_kerala";
$dbname = "sa1793d8_kerala"; // Apne database ka naam yahan likhein

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>