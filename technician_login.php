<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "rail_madad");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Login check
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password' AND role='technician'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "technician";
        header("Location: technician_dashboard.php");
        exit();
    } else {
        $error = "Invalid Technician login!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Technician Login - Rail Madad</title>
    <style>
        body { font-family: Arial, sans-serif; 
        margin: 0;
        font-family: Arial, sans-serif;
        /* background: url('train1.jpg') no-repeat center center fixed;
        background-size: cover; */
         background-color:#2563eb;
        background-size: cover;
         }
        .login-box { 
            width: 300px;
             margin: 100px auto; 
             padding: 50px;
                     background: white; 
                     border-radius: 10px;
                      box-shadow: 0px 4px 8px gray; }
        h2 { text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { width: 100%; padding: 10px; background: #0078D7; color: white; border: none; border-radius: 5px; }
        button:hover { background: #005A9E; }
        .error { color: red; text-align: center; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Technician Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </div>
</body>
</html>