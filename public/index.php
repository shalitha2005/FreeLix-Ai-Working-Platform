<?php
session_start();
require_once '../app/config/db_connect.php';

if (isset($_SESSION['user_id'])) {
    $role_dir = strtolower($_SESSION['role']);
    header("Location: " . $role_dir . "/dashboard.php");
    exit();
}

// Get the 6 latest projects that are currently open
$sql = "SELECT TOP 6 p.ProjectID, p.Title, p.Description, p.Budget, p.PostedDate, u.FullName AS ClientName 
        FROM Projects p 
        JOIN Users u ON p.ClientID = u.UserID 
        WHERE p.Status = 'Open' 
        ORDER BY p.PostedDate DESC";
$stmt = sqlsrv_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Freelix</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Basic page layout */
        body {
            display: block;
            min-height: 100vh;
            background: #f2f2f2;
            font-family: Arial, sans-serif;
        }

        /* Navigation bar */
        .navbar {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .navbar img {
            height: 40px;
        }

        .navbar .links a {
            margin-left: 15px;
            text-decoration: none;
            color: #333;
        }

        .navbar .links a:hover {
            color: #3498db;
        }

        .navbar .links .btn-login {
            background: #3498db;
            color: white;
            padding: 8px 14px;
            border-radius: 4px;
        }

        /* Welcome section */
        .hero {
            text-align: center;
            padding: 60px 20px;
            background: #2c3e50;
            color: white;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 25px;
        }

        .hero .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-light {
            background: white;
            color: #2c3e50;
        }

        .btn-outline {
            border: 1px solid white;
            color: white;
        }

        /* Project list */
        .projects-section {
            padding: 40px 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .project-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .project-card h3 {
            color: #333;
            font-size: 19px;
            margin-bottom: 10px;
        }

        .project-card .client {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .project-card .desc {
            color: #444;
            font-size: 14px;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .project-card .footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .project-card .budget {
            color: #218838;
            font-weight: bold;
        }

        .project-card .btn-view {
            background: #e9ecef;
            color: #333;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 4px;
            font-size: 14px;
        }

        .project-card .btn-view:hover {
            background: #3498db;
            color: white;
        }

        /* Small screen layout */
        @media (max-width: 600px) {
            .navbar {
                padding: 12px 15px;
                flex-wrap: wrap;
                gap: 10px;
            }

            .navbar .links a {
                margin-left: 8px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .projects-section {
                padding: 25px 15px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <img src="assets/images/logo.png" alt="Freelix Logo">
        <div class="links">
            <a href="#projects">Projects</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-login">Get Started</a>
        </div>
    </div>

    <div class="hero">
        <h1>Hire Top AI Talent, Instantly.</h1>
        <p>The ultimate platform for AI Projects and Services. Connect with experts in Machine Learning, NLP, and more.</p>
        <a href="register.php" class="btn btn-light">Join Now</a>
        <a href="#projects" class="btn btn-outline">Browse Projects</a>
    </div>

    <!-- New Projects Section -->
    <div class="projects-section" id="projects">
        <h2 class="section-title">Recent Open Projects</h2>
        
        <div class="projects-grid">
            <?php 
            $hasProjects = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasProjects = true;
            ?>
            <div class="project-card">
                <h3><?php echo htmlspecialchars($row['Title']); ?></h3>
                <p class="client">Posted by: <strong><?php echo htmlspecialchars($row['ClientName']); ?></strong></p>
                <p class="desc"><?php echo substr(htmlspecialchars($row['Description']), 0, 100) . '...'; ?></p>
                <div class="footer">
                    <span class="budget">LKR <?php echo number_format($row['Budget'], 2); ?></span>
                    <a href="login.php" class="btn-view">Apply Now</a>
                </div>
            </div>
            <?php endwhile; ?>

            <?php if (!$hasProjects): ?>
                <p style="text-align: center; color: #64748b; grid-column: 1 / -1;">No open projects at the moment. Please check back later!</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>