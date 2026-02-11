<?php
// db.php
$servername = "localhost";
$username = "root"; // badilisha kama una username tofauti
$password = "";     // badilisha kama una password
$dbname = "gsm_food";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully";
?>
