<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Simplified CRUD System Landing Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* CSS Variables for Easy Theming */
        :root {
            --primary-color: #007bff; /* Vibrant Blue */
            --primary-hover: #0056b3;
            --background-light: #f4f7f9;
            --text-dark: #212529;
            --text-muted: #6c757d;
            --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.08);
            --header-background: #ffffff;
            --border-color: #e9ecef;
        }

        /* Base & Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background-color: var(--background-light);
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-dark);
        }

        /* Navigation/Header Bar */
        .navbar {
            width: 100%;
            background: var(--header-background);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .logo i {
            color: var(--primary-color);
            margin-right: 10px;
        }

        .nav-links a {
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            margin-left: 25px;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
            transition: color 0.3s, border-bottom-color 0.3s;
        }

        .nav-links a:hover {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }

        /* Hero Section */
        .hero-section {
            flex-grow: 1; 
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            padding: 60px 20px;
        }

        .hero-content {
            text-align: center;
            max-width: 700px;
            background: #ffffff;
            padding: 50px;
            border-radius: 12px;
            box-shadow: var(--shadow-light);
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-content h2 {
            font-size: 44px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 18px;
            color: var(--text-muted);
            margin-bottom: 35px;
            line-height: 1.6;
        }

        /* Feature Section Styling */
        .feature-section {
            padding: 80px 40px;
            width: 100%;
            text-align: center;
            background-color: #ffffff;
        }

        .feature-section h2 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .feature-grid {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .feature-item {
            flex: 1 1 250px; 
            max-width: 300px;
            background: var(--background-light);
            padding: 30px 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
        }

        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .feature-item i {
            font-size: 36px;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .feature-item h3 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .feature-item p {
            font-size: 15px;
            color: var(--text-muted);
        }
        
        /* Auth/CTA Links & Button Styling */
        .auth-links {
            display: flex;
            justify-content: center;
            gap: 20px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        }

        .btn-secondary {
            background: none;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-2px);
        }

        /* About Section */
        .about-section, .contact-section {
            padding: 60px 40px;
            width: 100%;
            text-align: center;
            background-color: var(--background-light);
            border-top: 1px solid var(--border-color);
        }

        .about-section h2, .contact-section h2 {
            font-size: 30px;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .about-section p, .contact-section p {
            font-size: 17px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Footer */
        footer {
            width: 100%;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: var(--text-muted);
            border-top: 1px solid var(--border-color);
            background-color: var(--header-background);
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            .nav-links {
                display: none; 
            }
            .hero-content h2 {
                font-size: 32px;
            }
            .hero-content {
                padding: 40px 25px;
            }
            .auth-links {
                flex-direction: column;
                gap: 15px;
            }
            .btn {
                width: 100%;
            }
            .feature-section {
                padding: 50px 20px;
            }
            .feature-grid {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>

<?php 
if (isset($_SESSION['valid'])) {
    echo ""; 
} else {
    echo "";
}
?>
<div class="navbar">
    <a href="#" class="logo">
        <i class="fas fa-database"></i> Simplified CRUD System
    </a>
    <div class="nav-links">
        <a href="#features">Features</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
    </div>
</div>

<div class="hero-section">
    <?php if(isset($_SESSION['valid'])) { ?>

    <div class="hero-content">
        <h2 style="color: var(--primary-color);">Welcome Back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
        <p>Your session is active. Access your secured database management system now.</p>
        <div class="auth-links">
            <a href="view.php" class="btn btn-primary">
                <i class="fas fa-th-large"></i> Go To Dashboard
            </a>
            <a href="logout.php" class="btn btn-secondary">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <?php } else { ?>

    <div class="hero-content">
        <h2>Simplified CRUD System Final Project</h2>
        <p>A clean and intuitive platform for seamless data management and secure user authentication. Start simplifying your workflow today.</p>
        <div class="auth-links">
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Login Now
            </a>
            <a href="register.php" class="btn btn-secondary">
                <i class="fas fa-user-plus"></i> Create Account
            </a>
        </div>
    </div>

    <?php } ?>
</div>

<div class="feature-section" id="features">
    <h2>Core System Features</h2>
    <div class="feature-grid">
        <div class="feature-item">
            <i class="fas fa-plus-circle"></i>
            <h3>ADD (Create)</h3>
            <p>Easily create and input new data records into the database with a streamlined form interface.</p>
        </div>

        <div class="feature-item">
            <i class="fas fa-pen-square"></i>
            <h3>EDIT (Update)</h3>
            <p>Modify existing records efficiently. Update fields and save changes instantly to maintain data integrity.</p>
        </div>

        <div class="feature-item">
            <i class="fas fa-trash-alt"></i>
            <h3>DELETE (Delete)</h3>
            <p>Securely remove unnecessary or obsolete data entries from the system with confirmation prompts.</p>
        </div>
    </div>
</div>

<div class="about-section" id="about">
    <h2>About The Project</h2>
    <p>The Simplified CRUD System is designed as a final project demonstration to showcase secure user authentication (Login/Registration) and foundational database operations (Create, Read, Update, Delete) using PHP and modern web design principles.</p>
</div>

<div class="contact-section" id="contact">
    <h2>Contact Information</h2>
    <p>N/A</p>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Simplified CRUD System Final Project | All Rights Reserved.
</footer>

</body>
</html>