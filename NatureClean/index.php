<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NatureClean - Waste Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        /* Navigation Bar */
        nav {
            background-color: #2c3e50;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: white;
        }

        .logo i {
            color: #2E8B57;
            margin-right: 8px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .nav-links a:hover {
            background-color: #2E8B57;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #2E8B57 0%, #1abc9c 100%);
            color: white;
            padding: 80px 40px;
            text-align: center;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 30px;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
        }

        .btn-primary {
            background-color: white;
            color: #2E8B57;
            font-weight: bold;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background-color: #1abc9c;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: white;
            color: #2E8B57;
        }

        /* Features Section */
        .features {
            padding: 60px 40px;
            background-color: #f9f9f9;
        }

        .features h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            color: #2E8B57;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            margin-bottom: 10px;
            color: #2E8B57;
        }

        .feature-card p {
            color: #666;
        }

        /* How It Works Section */
        .how-it-works {
            padding: 60px 40px;
            background-color: white;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            color: #2E8B57;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .step {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .step-number {
            background-color: #2E8B57;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 15px;
        }

        .step h3 {
            color: #2E8B57;
            margin-bottom: 10px;
        }

        .step p {
            color: #666;
        }

        /* Footer */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 30px 40px;
            text-align: center;
            border-top: 3px solid #2E8B57;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            .hero {
                padding: 40px 20px;
                min-height: auto;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }

            .features, .how-it-works {
                padding: 40px 20px;
            }

            .features h2, .how-it-works h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav>
        <div class="logo">
            <i class="fas fa-leaf"></i> NatureClean
        </div>
        <div class="nav-links">
            <a href="pages/login.php">Login</a>
            <a href="pages/register.php">Register</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero">
        <h1>♻️ Welcome to NatureClean</h1>
        <p>Your comprehensive waste management solution</p>
        <div class="hero-buttons">
            <a href="pages/register.php" class="btn btn-primary">Get Started</a>
            <a href="pages/login.php" class="btn btn-secondary">Login</a>
        </div>
    </div>

    <!-- Features Section -->
    <div class="features">
        <h2>Why Choose NatureClean?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Track Waste</h3>
                <p>Record and monitor all your waste disposal activities with detailed categorization.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>View Schedule</h3>
                <p>Check waste collection schedules for your area and never miss a pickup day.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📈</div>
                <h3>Generate Reports</h3>
                <p>Create comprehensive waste management reports and export data for analysis.</p>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div class="how-it-works">
        <h2>How It Works</h2>
        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Register</h3>
                <p>Create your free account and complete your profile.</p>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <h3>Add Records</h3>
                <p>Log your waste disposal activities with details and location.</p>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <h3>Track & Manage</h3>
                <p>View reports and analytics to manage your waste efficiently.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 NatureClean. Building a greener future! 🌱</p>
    </footer>

</body>
</html>
