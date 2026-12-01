<?php
// app/views/sidebar.php
$role = strtolower($_SESSION['role']);
?>
        <!-- Sidebar -->
        <div class="sidebar">
            <ul>
                <?php if($role == 'admin'): ?>
                    <li><a href="/freelix/public/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="/freelix/public/admin/manage_users.php">Manage Users</a></li>
                    <li><a href="/freelix/public/admin/manage_skills.php">Manage Skills</a></li>
                    <li><a href="/freelix/public/admin/monitor_projects.php">Monitor Projects</a></li> <!-- මේක අලුතින් -->
                    <li><a href="/freelix/public/admin/manage_payments.php">Manage Payments</a></li>
                    <li><a href="/freelix/public/admin/reports.php">System Reports</a></li>

                <?php elseif($role == 'client'): ?>
                    <li><a href="/freelix/public/client/dashboard.php">My Dashboard</a></li>
                    <li><a href="/freelix/public/client/post_project.php">Post a Project</a></li>
                    <li><a href="/freelix/public/client/my_projects.php">My Projects</a></li>
                    <li><a href="/freelix/public/client/view_proposals.php">Review Proposals</a></li>
                    <li><a href="/freelix/public/client/payments.php">Payments</a></li>
                    <li><a href="/freelix/public/client/reviews.php">Leave a Review</a></li>

                <?php elseif($role == 'freelancer'): ?>
                    <li><a href="/freelix/public/freelancer/dashboard.php">My Dashboard</a></li>
                    <li><a href="/freelix/public/freelancer/profile.php">My Profile & Skills</a></li>
                    <li><a href="/freelix/public/freelancer/browse_projects.php">Find Projects</a></li>
                    <li><a href="/freelix/public/freelancer/payments.php">My Earnings</a></li> 
                    <li><a href="/freelix/public/freelancer/my_proposals.php">My Proposals</a></li>
                    <li><a href="/freelix/public/freelancer/reviews.php">Reviews & Ratings</a></li>

                <?php elseif($role == 'manager'): ?>
                    <li><a href="/freelix/public/manager/dashboard.php">Dashboard</a></li>
                    <li><a href="/freelix/public/manager/reports.php">Reports</a></li>

                <?php endif; ?>
            </ul>
        </div>
        
        <!-- use of main content part -->
        <div class="main-content">