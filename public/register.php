<?php
// public/register.php
session_start();
require_once '../app/config/db_connect.php';

// check when user login
if (isset($_SESSION['user_id'])) {
    $role_dir = strtolower($_SESSION['role']);
    header("Location: " . $role_dir . "/dashboard.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $role = trim($_POST['role']);
    $contact = trim($_POST['contact']);

    // validation data 
    if (empty($fullName) || empty($email) || empty($password) || empty($role)) {
        $error = "Please fill all required fields.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($role === 'Admin' || $role === 'Manager') {
        $error = "You cannot register as an Admin or Manager.";
    } else {
        // chack e mail is used or not
        $checkSql = "SELECT UserID FROM Users WHERE Email = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($email));

        if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $error = "This email is already registered. Please login.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // insert user
            $sql = "INSERT INTO Users (FullName, Email, PasswordHash, UserRole, ContactNo) VALUES (?, ?, ?, ?, ?)";
            $params = array($fullName, $email, $hashedPassword, $role, $contact);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt) {
                // i use this part for new ID create
                $getID = sqlsrv_query($conn, "SELECT TOP 1 UserID FROM Users WHERE Email = ?", array($email));
                $row = sqlsrv_fetch_array($getID, SQLSRV_FETCH_ASSOC);
                $newUserID = $row['UserID'];

                // when user is freelancer ,page go to freelacer dashboard
                if ($role === 'Freelancer') {
                    $profileSql = "INSERT INTO FreelancerProfiles (UserID, Bio, HourlyRate) VALUES (?, '', 0)";
                    sqlsrv_query($conn, $profileSql, array($newUserID));
                }

                $success = "Registration successful! You can now login.";
            } else {
                $error = "Error creating account. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Freelix</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background-color: #f4f7f6; padding: 40px 0; height: auto; }
        .login-container { width: 500px; padding: 30px 40px; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="assets/images/logo.png" alt="Freelix Logo" style="width:120px; margin-bottom:10px;">
        <h2>Create an Account</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success" style="background:#d4edda; color:#155724; border:1px solid #c3e6cb;">
                <?php echo $success; ?><br>
                <a href="login.php" style="color:#155724; font-weight:bold;">Click here to Login</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="fullName">Full Name *</label>
                <input type="text" name="fullName" id="fullName" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="form-group">
                    <label for="confirmPassword">Confirm Password *</label>
                    <input type="password" name="confirmPassword" id="confirmPassword" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="role">I am a... *</label>
                    <select name="role" id="role" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">-- Select Role --</option>
                        <option value="Client">Client (I want to hire)</option>
                        <option value="Freelancer">Freelancer (I want to work)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="contact">Contact No</label>
                    <input type="text" name="contact" id="contact">
                </div>
            </div>

            <button type="submit" class="btn-primary" style="margin-top: 15px;">Register Now</button>
        </form>

        <p style="margin-top: 20px; font-size: 14px;">
            Already have an account? <a href="login.php" style="color: #0056b3; text-decoration: none; font-weight: bold;">Login here</a>
        </p>
    </div>
</body>
</html>