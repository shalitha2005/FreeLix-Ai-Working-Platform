<?php
session_start();
require_once '../app/config/db_connect.php';

if (isset($_SESSION['user_id'])) {
    $role_dir = strtolower($_SESSION['role']);
    header("Location: " . $role_dir . "/dashboard.php");
    exit();
}

// Database එකෙන් දැනට 'Open' තියෙන අලුත්ම Projects 6ක් ගන්නවා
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
        body { display: block; height: auto; background: #f0f2f5; font-family: 'Poppins', sans-serif; }
        
        /* Navbar */
        .navbar { background: #fff; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 15px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .navbar img { height: 45px; }
        .navbar .links a { margin-left: 25px; text-decoration: none; color: #1e293b; font-weight: 600; transition: 0.3s; }
        .navbar .links a:hover { color: #2563eb; }
        .navbar .links .btn-login { background: #2563eb; color: white; padding: 10px 20px; border-radius: 8px; }
        
        /* Hero Section */
        .hero { text-align: center; padding: 100px 20px; background: linear-gradient(135deg, #1e293b 0%, #2563eb 100%); color: white; }
        .hero h1 { font-size: 48px; margin-bottom: 20px; font-weight: 700; }
        .hero p { font-size: 20px; margin-bottom: 40px; opacity: 0.9; }
        .hero .btn { padding: 15px 35px; font-size: 18px; text-decoration: none; border-radius: 8px; margin: 0 10px; font-weight: 600; transition: 0.3s; }
        .btn-light { background: white; color: #2563eb; }
        .btn-light:hover { background: #f1f5f9; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .btn-outline { border: 2px solid white; color: white; }
        .btn-outline:hover { background: rgba(255,255,255,0.1); transform: translateY(-3px); }

        /* Projects Section */
        .projects-section { padding: 80px 50px; max-width: 1200px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 32px; color: #1e293b; margin-bottom: 50px; }
        
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; }
        
        .project-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: all 0.3s ease; display: flex; flex-direction: column; }
        .project-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: #cbd5e1; }
        .project-card h3 { color: #1e293b; font-size: 20px; margin-bottom: 10px; }
        .project-card .client { color: #64748b; font-size: 14px; margin-bottom: 20px; }
        .project-card .desc { color: #475569; font-size: 15px; margin-bottom: 25px; flex-grow: 1; }
        .project-card .footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .project-card .budget { color: #059669; font-weight: 700; font-size: 18px; }
        .project-card .btn-view { background: #f1f5f9; color: #2563eb; text-decoration: none; padding: 8px 15px; border-radius: 6px; font-size: 14px; font-weight: 600; transition: 0.3s;}
        .project-card .btn-view:hover { background: #2563eb; color: white; }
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