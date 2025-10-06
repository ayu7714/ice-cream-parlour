<?php
$host = "localhost";
$user = "root";       // your MySQL username
$pass = "";           // your MySQL password (often empty in XAMPP)
$db   = "frozen_bliss";  // database name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>