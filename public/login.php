<?php
// public/login.php
session_start();
require_once '../app/config/db_connect.php';

// when you log in auto redirect
if (isset($_SESSION['user_id'])) {
    $role_dir = strtolower($_SESSION['role']);
    if ($role_dir == 'admin') { header("Location: admin/dashboard.php"); exit(); }
    if ($role_dir == 'client') { header("Location: client/dashboard.php"); exit(); }
    if ($role_dir == 'freelancer') { header("Location: freelancer/dashboard.php"); exit(); }
    if ($role_dir == 'manager') { header("Location: manager/dashboard.php"); exit(); }
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        // find user in database
        $sql = "SELECT UserID, FullName, PasswordHash, UserRole FROM Users WHERE Email = ?";
        $params = array($email);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt === false) {
            // show error
            die("<h3>Database Error:</h3>" . print_r(sqlsrv_errors(), true));
        }

                if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // password security 
            $db_password = $row['PasswordHash'];
            $is_valid = false;

            if (password_verify($password, $db_password)) {
                $is_valid = true;
            } elseif ($password === $db_password) {
                $is_valid = true;

                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateSql = "UPDATE Users SET PasswordHash = ? WHERE UserID = ?";
                sqlsrv_query($conn, $updateSql, array($newHash, $row['UserID']));
            }

            if ($is_valid) {
                $_SESSION['user_id'] = $row['UserID'];
                $_SESSION['full_name'] = $row['FullName'];
                $_SESSION['role'] = trim($row['UserRole']);
                
                $role_dir = strtolower($_SESSION['role']);
                header("Location: " . $role_dir . "/dashboard.php");
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No account found with that email.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Freelix</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <!--logo freelix -->
        <img src="assets/images/logo.png" alt="Freelix Logo">
        <h2>Welcome Back</h2>

        <?php if ($error): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn-primary">Login to Freelix</button>
        </form>
<p style="margin-top: 20px; font-size: 14px;">
    Don't have an account? <a href="register.php" style="color: #0056b3; text-decoration: none; font-weight: bold;">Register here</a>
</p>
    </div>
</body>
</html>