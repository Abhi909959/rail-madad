<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'technician') {
    header("Location: technician_login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "rail_madad");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX status update
if (isset($_POST['complaint_id'], $_POST['status'])) {
    $id = intval($_POST['complaint_id']);
    $status = strtolower(trim($_POST['status'])); // Clean value

    // Only accept 'working' or 'resolve'
    if ($status !== 'working' && $status !== 'resolve') {
        echo json_encode(['success' => false, 'error' => 'Invalid status']);
        exit();
    }

    // Update DB
    $stmt = $conn->prepare("UPDATE complaint1 SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'status' => $status]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Technician Dashboard - Rail Madad</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background-color:#2563eb;
    }
    .logout { text-align:right; margin:10px; color:white; }
    table { width:100%; border-collapse: collapse; margin-top:20px; background-color:white;}
    th, td { border:1px solid #ccc; padding:10px; text-align:left;}
    th { background:#0078D7; color:white;}
    button {
        border:none;
        padding:5px 10px;
        border-radius:5px;
        color:white;
        cursor:pointer;
        margin-right:5px;
    }
    .working { background:red; }
    .resolve { background:green; }
  </style>
</head>
<body>

<div class="logout">
    Welcome <?php echo $_SESSION['username']; ?> (Technician) |
    <a href="admin_home.php" style="color:white;">Admin Home</a> |
    <a href="adminlogout.php" style="color:white;">Logout</a>
</div>

<h2 style="color:white; text-align:center;">Technician Dashboard - Complaints</h2>

<table id="complaintsTable">
    <tr>
      <th>ID</th>
      <th>Passenger</th>
      <th>Complaint</th>
      <th>Status</th>
      <th>Created At</th>
      <th>Action</th>
    </tr>
    <?php
      $sql = "SELECT * FROM complaint1 WHERE category='technician' ORDER BY created_at ASC";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $statusText = htmlspecialchars($row['status'] ?: 'pending'); // default pending
              echo "<tr id='row_{$row['id']}'>
                    <td>{$row['id']}</td>
                    <td>{$row['passenger_name']}</td>
                    <td>{$row['complaint_details']}</td>
                    <td class='status'>{$statusText}</td>
                    <td>{$row['created_at']}</td>
                    <td>
                        <button class='working' onclick='updateStatus({$row['id']}, \"working\")'>Working</button>
                        <button class='resolve' onclick='updateStatus({$row['id']}, \"resolve\")'>Resolve</button>
                    </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='6'>No complaints found</td></tr>";
      }
    ?>
</table>

<script>
function updateStatus(id, status) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        if (xhr.status === 200) {
            const res = JSON.parse(xhr.responseText);
            if (res.success) {
                document.querySelector("#row_" + id + " .status").innerText = res.status;
            } else {
                alert("Error: " + res.error);
            }
        }
    };
    xhr.send("complaint_id=" + id + "&status=" + encodeURIComponent(status));
}
</script>

</body>
</html>

<?php $conn->close(); ?>