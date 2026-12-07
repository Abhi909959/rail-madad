
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Rail Madad</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-train"></i>
                <span>Rail Madad</span>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link active">Home</a>
                </li>
                <li class="nav-item">
                    <a href="register.php" class="nav-link">Registration</a>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Login</a>
                </li>
                <li class="nav-item">
                    <a href="complaint_form.php" class="nav-link">Complaint Form</a>
                </li>
                <li class="nav-item">
                    <a href="adminlogin.php" class="nav-link">Admin Login</a>
                </li>
                   <li class="nav-item">
                    <a href="admin_home.php" class="nav-link">Department login</a>
                </li>
                <li class="nav-item">
                    <a href="contact.php" class="nav-link">Contact Us</a>
                </li>
              
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="container">
                <h1 class="hero-title">Welcome to Rail Madad</h1>
                <div class="hero-card">
                    <div class="card-content">
                        <h2 class="card-title">Railway Complaint Management System</h2>
                        <p class="card-description">
                            Register, login, and track your complaints easily using our AI-powered Rail Madad system.
                        </p>
                        <div class="cta-buttons">
                            <button class="btn btn-primary"
                               onclick="window.location.href ='register.php'">
                                <i class="fas fa-user-plus"></i>
                                Get Started
                            </button>
                            <button class="btn btn-secondary"
                            onclick="window.location.href ='login.php'">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </main>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>AI-Powered System</h3>
                    <p>Advanced AI technology to efficiently manage and resolve your complaints</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Track Progress</h3>
                    <p>Real-time tracking of your complaint status and resolution progress</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Quick Response</h3>
                    <p>Fast and efficient complaint registration and response system</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <i class="fas fa-train"></i>
                    <span>Rail Madad</span>
                </div>
                <p class="footer-text">© 2025 Rail Madad. All Rights Reserved.</p>
                <!-- Extra Footer Section -->
<section style="background:#1f2937; color:#fff; padding:40px 20px;">
  <div style="display:flex; flex-wrap:wrap; justify-content:space-between; max-width:1200px; margin:auto;">

    <!-- Quick Links -->
    <div style="flex:1; min-width:200px; margin:10px;">
      <h3 style="margin-bottom:15px; border-left:4px solid #3b82f6; padding-left:8px;">Quick Links</h3>
      <ul style="list-style:none; padding:0; line-height:1.8;">
        <li><a href="index.php" style="color:#bbb; text-decoration:none;">Home</a></li>
        <li><a href="complaint_form.php" style="color:#bbb; text-decoration:none;">Register Complaint</a></li>
        <li><a href="Dashboard.php" style="color:#bbb; text-decoration:none;">Track Complaint</a></li>
        <li><a href="about.html" style="color:#bbb; text-decoration:none;">About Us</a></li>
        <li><a href="contact.html" style="color:#bbb; text-decoration:none;">Contact</a></li>
      </ul>
    </div>

    <div style="flex:1; min-width:200px; margin:10px;">
      <h3 style="margin-bottom:15px; border-left:4px solid #3b82f6; padding-left:8px;">Services</h3>
      <ul style="list-style:none; padding:0; line-height:1.8;">
        <li>Complaint Registration</li>
        <li>AI Auto-Assign</li>
        <li>Technician Updates</li>
        <li>User Dashboard</li>
        <li>Real-time Tracking</li>
      </ul>
    </div>

    
    <div style="flex:1; min-width:200px; margin:10px;">
      <h3 style="margin-bottom:15px; border-left:4px solid #3b82f6; padding-left:8px;">Guidance</h3>
      <p>Guided By: Prof. Shahazad Shaikh</p>
      <p>Project: Enhancing Rail Madad with - AI Complaint Management</p>
    </div>

    <!-- Contact Info -->
    <div style="flex:1; min-width:200px; margin:10px;">
      <h3 style="margin-bottom:15px; border-left:4px solid #3b82f6; padding-left:8px;">Contact</h3>
      <p>📍 Railway Dept / Theem College of Engineering</p>
      <p>📞 +91 -1234567890</p>
      <p>📧 support@railmadad.com</p>
      <div style="margin-top:10px;">
      </div>
    </div>

  </div>
</section>
            </div>
        </div>
    </footer>
    <script>
        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navMenu.classList.remove('active');
        }));

        // Smooth scrolling for scroll indicator
        document.querySelector('.scroll-indicator').addEventListener('click', () => {
            document.querySelector('.features').scrollIntoView({ behavior: 'smooth' });
        });

        // Add scroll effect to navbar
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>