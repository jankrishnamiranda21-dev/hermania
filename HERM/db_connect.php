<?php
$host = "localhost";
$user = "root";  // change if your DB uses another username
$pass = "";       // your MySQL password
$dbname = "food_store";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
