<?php
// db.php - use in every file to connect
$host = 'localhost';
$user = 'root';
$pass = '';       // change if your root has password
$dbname = 'rail_madad';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
