<?php
$host = "localhost";
$user = "root";
$pass = ""; // Update if needed
$dbname = "cybercrimedb";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>







