<?php
include('index.php');
session_start();

$error_message = '';
$success_message = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // try and catch block for error handling
    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($role) ||
        !in_array($role, ['user', 'admin'])
    ) {
        $error_message = "All fields are required and role must be user or admin!";
    } else {
        try {
            // Hash password, parang si mark tahimik lang
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Check if username or email already exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username OR email = :email");
            $stmt->execute([':username' => $username, ':email' => $email]);

            if ($stmt->fetchColumn() > 0) {
                $error_message = "Username or email already exists!";
            } else {
                // Insert user
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) 
                                       VALUES (:username, :email, :password, :role)");
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $hashed_password,
                    ':role' => $role
                ]);

                // Success message and redirect
                $_SESSION['success'] = "Registration successful! Please log in.";
                header("Location: login.php");
                exit;
            }
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="style.css">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <div class="container">
        <h2>User Registration</h2>

        <?php if ($error_message): ?>
            <p class="error"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <label for="username">Username: </label>
            <input type="text" name="username" required><br><br>

            <label for="email">Email:</label>
            <input type="email" name="email" required><br><br>

            <label for="password">Password:</label>
            <input type="password" name="password" required><br><br>

            <label for="role">Role:</label>
            <select name="role" required>
                <option value="">Select role</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select><br><br>

            <button type="submit" name="register">Register</button>
        </form>
    </div>

    <p>Have an account? <a href="login.php">Login</a></p><br>
</body>

</html>