<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: admin_home.php");
    exit();
}

$role = $_SESSION['role']; // Example: "RPF Team", "Canteen Team", etc.

echo "<h2>Welcome, " . $_SESSION['username'] . " (" . $role . ")</h2>";
echo "<a href='logout.php'>Logout</a><br><br>";

if ($role == "admin") {
    $sql = "SELECT * FROM complaint1 ORDER BY id DESC";
} else {
    // FIX: column name changed to assigned_team
    $sql = "SELECT * FROM complaint1 WHERE assigned_team='$role' ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Complaint</th><th>Status</th><th>Action</th></tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['complaint_details']."</td>"; // changed to correct column name
        
        // FIX: $row['status'] instead of $complaint['status']
        $status = $row['status'];

        echo "<td>".$status."</td>";

        echo "<td>
            <form method='POST' action='update_status.php'>
                <input type='hidden' name='complaint_id' value='".$row['id']."'>
                <select name='status'>
                    <option value='Pending' ".($status=='Pending'?'selected':'').">Pending</option>
                    <option value='Working' ".($status=='Working'?'selected':'').">Working</option>
                    <option value='Resolved' ".($status=='Resolved'?'selected':'').">Resolved</option>
                </select>
                <button type='submit'>Update</button>
            </form>
        </td>";

        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "No complaints found for your team.";
}
?>