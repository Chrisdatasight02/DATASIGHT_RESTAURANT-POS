<?php
$servername = "192.168.1.10"; // Replace with your server's IP address
$username   = "pos_user";     // The MySQL user you created
$password   = "your_password"; // The password you set
$database   = "summergreen";  // Your POS database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

