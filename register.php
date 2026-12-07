<?php
session_start();
require 'db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $mobile = trim($_POST['mobile'] ?? '');
    $city = trim($_POST['city'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,mobile,city) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $name, $email, $hash, $mobile, $city);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $stmt->insert_id;
                header("Location: dashboard.php");
                exit;
            } else {
                $errors[] = "Database error: " . $stmt->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - Rail Madad</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: "Poppins", sans-serif;
    background: linear-gradient(135deg, #3b82f6, #06b6d4, #8b5cf6);
    background-size: 300% 300%;
    animation: gradientMove 8s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.container {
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
    flex: 1;
    height: 450px;
    /*background-image: url('https://upload.wikimedia.org/wikipedia/commons/e/ee/R761-mx1.jpg');*/
     background-image: url('train1.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    /* display: block; */
    border: box;
    border-radius: 12px;
    margin: 15px;
    

  }


form {
    flex: 1;
    padding: 40px;
    background: rgba(255, 255, 255, 0.95);
    
}

h2 {
    text-align: center;
    color: #1e293b;
    margin-bottom: 20px;
    font-size: 26px;
}

.form-group {
    position: relative;
    margin-bottom: 22px;
}

label {
    position: absolute;
    left: 15px;
    top: 12px;
    color: #6b7280;
    font-size: 14px;
    pointer-events: none;
    transition: 0.3s ease;
}

input, textarea {
    width: 100%;
    padding: 14px 14px 14px 15px;
    border: 2px solid #cbd5e1;
    border-radius: 10px;
    font-size: 15px;
    background: transparent;
    outline: none;
    transition: 0.3s ease;
}

input:focus + label,
input:not(:placeholder-shown) + label,
textarea:focus + label,
textarea:not(:placeholder-shown) + label {
    top: -9px;
    left: 10px;
    background: white;
    padding: 0 6px;
    font-size: 12px;
    color: #3b82f6;
}

button {
    background: #2563eb;
    color: white;
    border: none;
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #1d4ed8;
}

.notice {
    background: #ffdddd;
    padding: 10px;
    margin-bottom: 10px;
    border-left: 5px solid #f44336;
    color: #333;
}

@media (max-width: 850px) {
    .container {
        flex-direction: column;
        width: 95%;
    }
    .image-section {
        display: none;
    }
    form {
        width: 100%;
    }
}
</style>
</head>
<body>

<div class="container">
  <div class="image-section"></div>

  <form method="post" action="">
    <h2>Create Account</h2>

    <?php if($errors): ?>
      <div class="notice"><?php echo implode("<br>", array_map('htmlspecialchars', $errors)); ?></div>
    <?php endif; ?>

    <div class="form-group">
      <input type="text" name="name" required placeholder=" ">
      <label>Passenger Name</label>
    </div>

    <div class="form-group">
      <input type="email" name="email" required placeholder=" ">
      <label>Email</label>
    </div>

    <div class="form-group">
      <input type="password" name="password" required placeholder=" ">
      <label>Password</label>
    </div>

    <div class="form-group">
      <input type="text" name="mobile" placeholder=" ">
      <label>Mobile</label>
    </div>

    <div class="form-group">
      <input type="text" name="city" placeholder=" ">
      <label>City</label>
    </div>

    <button type="submit">Submit</button>

    <p style="margin-top:15px; text-align:center;">Back to Home page? <a href="index.php">Back</a></p>
    <p style="text-align:center;">Already have account? <a href="login.php">Login</a></p>
  </form>
</div>

</body>
</html>