<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelix - Dashboard</title>
    <!-- i use this for add style and things by css file -->
    <link rel="stylesheet" href="/freelix/public/assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard-container">
        
        <!-- nav bar eka -->
                    <div class="top-navbar">
                <div class="logo-area">
                    <img src="/freelix/public/assets/images/logo.png" alt="Freelix" style="height: 45px; border-radius: 5px;">
                </div>
            <div class="user-info">
                <span>Hi, <?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['role']; ?>)</span>
                <a href="/freelix/public/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>