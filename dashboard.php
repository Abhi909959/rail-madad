<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require 'db.php';

$stmt = $conn->prepare("SELECT id, title, status, created_at FROM complaint1 WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html><head>
  <meta charset="utf-8">
  <title>Dashboard - Rail Madad</title>
  <link rel="stylesheet" href="style.css">
  <style>
       body {
        margin: 0;
        font-family: Arial, sans-serif;
        /* background: url('train1.jpg') no-repeat center center fixed; */
                   background-color:#2563eb;
            background-size: cover;

    }
    table{
      border: 2px solid #2563eb;
      border-radius: 22px
    }
    </style>
</head><body>
<div class="container">
  <h1>Your Complaints</h1>
  <p>Hello, <?=htmlspecialchars($_SESSION['user_name'] ?? '')?> — <a href="complaint_form.php">New Complaint</a> | <a href="logout.php">Logout</a></p>

  <table class="table" border="1">
    <thead><tr><th>Title</th><th>Status</th><th>Created</th></tr></thead>
    <tbody>
    <?php while ($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($row['title'])?></td>
        <td class="<?= $row['status']=='open' ? 'status-open' : '' ?>"><?=htmlspecialchars($row['status'])?></td>
        <td><?=htmlspecialchars($row['created_at'])?></td>
        
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>


</body></html>
