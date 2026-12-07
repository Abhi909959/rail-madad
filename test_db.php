<?php
$conn = new mysqli("localhost", "root", "", "rail_madad");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Database Connected Successfully!";
$conn->close();
?>