
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rail Madad - Admin Home</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            /* background: url('train1.jpg') no-repeat center center fixed;
            background-size: cover; */ 
            background-color:#2563eb;
            background-size: cover;
        

  align-items: center;
  background: linear-gradient(-45deg, #1e3c72, #2a5298, #3b8d99, #6dd5ed);
  animation: gradientBG 15s ease infinite;
}

@keyframes gradientBG {
  0% {background-position: 0% 50%;}
  50% {background-position: 100% 50%;}
  100% {background-position: 0% 50%;}
}

.card {

}
 
        header {
            background-color: #;
            padding: 15px;
            color: white;
            text-align: center;
        }
        nav {
            background-color: #005A9E;
            display: flex;
            justify-content: center;
        }
        nav a {
            color: white;
            padding: 14px 20px;
            text-decoration: none;
            display: block;
        }
        nav a:hover {
            background-color: #003E73;
        }
        main {
            padding: 20px;
            text-align: center;
        }
        .role-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
        }
        .role-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0,0,0,0.2);
            margin: 15px;
            padding: 20px;
            width: 200px;
            text-align: center;
        }
        .role-card a {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background: #0078D7;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
        .role-card a:hover {
            background: #005A9E;
        }
        footer {
            background-color: #0078D7;
            padding: 10px;
            color: white;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        img{
            height: 60px;
            width: 60px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<header>
    <h1>Department Dashboard - Rail Madad</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="admin_home.php">Admin Home</a>
    <a href="contact.php">Contact Us</a>
</nav>

<main>
    <h2 style="color:white;  ">Select Your Team Login</h2>
    <div class="role-container">
        <div class="role-card">
            <img src="png\t.png" alt="t">
            <h3>Technician</h3>
            <a href="technician_login.php">Login</a>
        </div>
        <div class="role-card">
            <img src="png\p.png" alt="t">
            <h3>RPF</h3>
            <a href="rpf_login.php">Login</a>
        </div>
        <div class="role-card">
            <img src="png\tc.png" alt="t">
            <h3>Ticket Checker (TC)</h3>
            <a href="tc_login.php">Login</a>
        </div>
        <div class="role-card">
            <img src="png\c.png" alt="t">
            <h3>Canteen</h3>
            <a href="canteen_login.php">Login</a>
        </div>
    </div>
</main>

<footer>
    <p>© 2025 Rail Madad. All Rights Reserved.</p>
</footer>

</body>
</html>