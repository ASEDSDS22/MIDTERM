<?php
session_start();

// Unset all session variables
$_SESSION = array();

// coookies deletion, para ate and left no crumbs
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login
header("Location: login.php");
exit;
?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Logout</title>
</head>
<body>
    <h2>Are you sure you want to logout?</h2>
    <form method="post" action="">
        <button type="submit">Logout</button>
        <a href="dashboard.php">Cancel</a>
    </form>
</body>
</html>