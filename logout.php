<?php
session_start();
$_SESSION = [];

if(ini_get("session.use_cookies")) {
    $params= session_get_cookie_params();
    setcookie(session_name(),'',time() -42000,
    $params["path"], $params["domain"],
    $params["secure"],$params["httponly"]
    );
} 

session_destroy();
header("Location:login.php")
?>

<!DOCTYPE html>
<html>
<head>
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