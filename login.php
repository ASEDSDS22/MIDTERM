<?php
include('index.php');
session_start();

$error = '';
//Para hindi balik-balik sa login page pag naka login na,mag ask muna na mag logout ka.
if (isset($_SESSION['user_id'])) {
    die("❌ Error: You are already logged in. Please <a href='logout.php'>logout</a> first.");
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? '';

    // validation sa user input
    if (empty($username) || empty($password) || empty($role)) {
        $error = "Username, password, and role are required!";
    } else {
        try {
            // user by username only
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verification sa password at role
            if ($user && password_verify($password, $user['password'])) {
                if ($user['role'] === $role) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];

                    // depends sa role, redirect sa tamang page
                    if ($user['role'] === 'admin') {
                        header("Location:view_users.php");
                    } else {
                        header("Location:dashboard.php");
                    }
                    exit;
                } else {
                    $error = "Role does not match your account!";
                }
            } else {
                $error = "Invalid username or password!";
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="login-box">
        <h1 class="login-titlr">Login</h1>
        <?php if ($error): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <label>Username:</label>
            <input type="text" name="username" required><br><br>

            <label>Password:</label>
            <input type="password" name="password" required><br><br>

            <label>Role:</label>
            <select name="role" required>
                <option value="">Select role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select><br><br>

            <button type="submit">Login</button>
            <p>Do not have an account yet? <a href="register.php">Register</a></p><br>
        </form>
    </div>
</body>

</html>