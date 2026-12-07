<?php
include 'db.php';
$complaint_id = $_GET['complaint_id'];
$result = mysqli_query($conn, "SELECT status FROM complaint1 WHERE id=$complaint_id");
$row = mysqli_fetch_assoc($result);
echo $row['status'];
?>