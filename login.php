<?php
session_start();
require 'db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, password, name FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $hash, $name);

    if ($stmt->fetch()) {
        if (password_verify($password, $hash)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid credentials.";
        }
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8">
  <title>Login - Rail Madad</title>
  <link rel="stylesheet" href="style.css">
  <style>
       body {
        margin: 0;
        font-family: Arial, sans-serif;
        /* background: url('train1.jpg') no-repeat center center fixed; */
         background-color:#2563eb;
         background-size: cover;
    }
    .container{
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.92);
        border-radius: 20px;
        box-shadow: 0px 15px 30px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        width: 90%;
        max-width: 1100px;
    }
      .image-section {
    flex: 2;
    height: 450px;
    width: 200px;
   /* background-image: url('https://travelinspirationmag.com/images/travel-inspiration-magazine-exploring-the-worlds-best-steam-train-journeys.jpg');*/
 background-image: url('train1.jpg'); 
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: block;
    border: box;
    border-radius: 12px;
    margin: 15px;
  }
  form {
    flex: 1;
    padding: 100px 80px;
    background: rgba(255, 255, 255, 0.95);
    border: 1px solid #2563eb;
    border-radius: 12px;

}
    </style>

</head>
<body>

  
  <?php if($error): ?><div class="notice"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <div  class="container">
        <div class="image-section"></div>
        <form method="post" action="">
                <h1>Login</h1>
                <input name="email" type="email" placeholder="Email" required>
                <input name="password" type="password" placeholder="Password" required>
                <input type="submit" value="Login">
                <p>No account? <a href="register.php">Register</a></p>
        </form>      
    </div>
</body></html>
