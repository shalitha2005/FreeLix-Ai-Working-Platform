<?php
session_start();
require_once '../app/config/db_connect.php';

if (isset($_SESSION['user_id'])) {
    $role_dir = strtolower($_SESSION['role']);
    header("Location: " . $role_dir . "/dashboard.php");
    exit();
}

// get open project from database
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
    <title>Welcome to Freelix - AI Freelancing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* style */
        body { display: block; height: auto; background: #f8fafc; font-family: 'Poppins', sans-serif; }
        
        /*  Navbar */
        .navbar { position: fixed; top: 20px; left: 50%; transform: translateX(-50%); width: 90%; max-width: 1200px; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 50px; z-index: 1000; border: 1px solid rgba(255,255,255,0.5); }
        .navbar img { height: 40px; }
        .navbar .links { display: flex; align-items: center; gap: 30px; }
        .navbar .links a { text-decoration: none; color: #1e293b; font-weight: 500; transition: 0.3s; position: relative; }
        .navbar .links a::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: #2563eb; transition: 0.3s; }
        .navbar .links a:hover::after { width: 100%; }
        .navbar .links .btn-login { background: #2563eb; color: white; padding: 10px 25px; border-radius: 30px; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
        .navbar .links .btn-login:hover { background: #1d4ed8; transform: translateY(-2px); }

        /* Animated Hero Section */
        .hero { position: relative; text-align: center; padding: 200px 20px 120px; background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); color: white; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%); animation: rotate 20s linear infinite; }
        @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .hero-content { position: relative; z-index: 1; max-width: 800px; margin: 0 auto; }
        .hero h1 { font-size: 55px; margin-bottom: 20px; font-weight: 700; line-height: 1.2; background: linear-gradient(to right, #60a5fa, #a78bfa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero p { font-size: 20px; margin-bottom: 40px; opacity: 0.9; font-weight: 300; }
        .hero .btn { padding: 15px 40px; font-size: 18px; text-decoration: none; border-radius: 30px; margin: 0 10px; font-weight: 600; transition: 0.3s; display: inline-block; }
        .btn-light { background: white; color: #1e3a8a; box-shadow: 0 10px 20px rgba(255,255,255,0.2); }
        .btn-light:hover { transform: translateY(-5px) scale(1.05); box-shadow: 0 15px 30px rgba(255,255,255,0.3); }
        .btn-outline { border: 2px solid rgba(255,255,255,0.5); color: white; background: rgba(255,255,255,0.05); backdrop-filter: blur(5px); }
        .btn-outline:hover { background: rgba(255,255,255,0.2); border-color: white; transform: translateY(-5px); }

        /* Projects Section */
        .projects-section { padding: 100px 20px; max-width: 1200px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 36px; color: #1e293b; margin-bottom: 15px; font-weight: 700; }
        .section-subtitle { text-align: center; color: #64748b; margin-bottom: 60px; font-size: 18px; }
        
        .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; }
        .project-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); display: flex; flex-direction: column; position: relative; overflow: hidden; border: 1px solid #f1f5f9; }
        .project-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #2563eb, #8b5cf6); opacity: 0; transition: 0.3s; }
        .project-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .project-card:hover::before { opacity: 1; }
        .project-card h3 { color: #1e293b; font-size: 22px; margin-bottom: 10px; line-height: 1.4; font-weight: 600; }
        .project-card .client { color: #64748b; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .project-card .desc { color: #475569; font-size: 15px; margin-bottom: 25px; flex-grow: 1; line-height: 1.6; }
        .project-card .footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed #e2e8f0; padding-top: 20px; }
        .project-card .budget { color: #059669; font-weight: 700; font-size: 20px; }
        .project-card .btn-view { background: #f1f5f9; color: #2563eb; text-decoration: none; padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; transition: 0.3s; }
        .project-card .btn-view:hover { background: #2563eb; color: white; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
    </style>
</head>
<body>

    <div class="navbar">
        <img src="assets/images/logo.png" alt="Freelix Logo">
        <div class="links">
            <a href="#projects">Find Projects</a>
            <a href="login.php">Login</a>
            <a href="register.php" class="btn-login">Join Freelix</a>
        </div>
    </div>

    <div class="hero">
        <div class="hero-content">
            <h1>Hire Top AI Talent, Instantly.</h1>
            <p>The ultimate platform for AI Projects and Services. Connect with world-class experts in Machine Learning, NLP, and Generative AI.</p>
            <a href="register.php" class="btn btn-light">Get Started Now</a>
            <a href="#projects" class="btn btn-outline">Browse Projects</a>
        </div>
    </div>

    <div class="projects-section" id="projects">
        <h2 class="section-title">Recent Open Projects</h2>
        <p class="section-subtitle">Discover the latest opportunities and start bidding.</p>
        
        <div class="projects-grid">
            <?php 
            $hasProjects = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasProjects = true;
            ?>
            <div class="project-card">
                <h3><?php echo htmlspecialchars($row['Title']); ?></h3>
                <p class="client">
                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                    Posted by: <strong><?php echo htmlspecialchars($row['ClientName']); ?></strong>
                </p>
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