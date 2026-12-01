<?php
// public/logout.php
session_start();

// close all session
$_SESSION = array();

// cleaned all cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// change 
session_destroy();

// back to log in page
header("Location: login.php");
exit();
?>