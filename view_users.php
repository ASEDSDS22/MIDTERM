<?php
session_start();
include('index.php');

// Restrict access to admins only 
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Condition to update the user as a admin
if (isset($_POST['update_user'])) {
    $id       = (int) $_POST['id'];
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $profile_picture = $_POST['profile_picture'] ?? null;
    $role     = trim($_POST['role']);

    if ($id && $username && $email && $role) {
        $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email, role = :role WHERE id = :id");
        $stmt->execute([
            ':username' => $username,
            ':email'    => $email,
            ':role'     => $role,
            ':profile_picture' => $profile_picture,
            ':id'       => $id
        ]);
        $success_message = "User updated successfully!";
    } else {
        $error_message = "All fields are required!";
    }
}

// Condition to delete the user as a admin
if (isset($_POST['delete_user'])) {
    $id = (int) $_POST['id'];
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $success_message = "🗑️ User deleted successfully!";
    }
}

// Fetch all users to display sa admin
$stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" align="center">
        <h2>👋 Welcome Admin! Manage All Users</h2>

        <?php if (!empty($success_message)): ?>
            <p class="success"><?= htmlspecialchars($success_message) ?></p>
        <?php elseif (!empty($error_message)): ?>
            <p class="error"><?= htmlspecialchars($error_message) ?></p>
        <?php endif; ?>

        <table>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Profile Picture</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($users as $user): ?>
            <tr>
                <form method="post">
                    <td><?= htmlspecialchars($user['id']) ?>
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                    </td>
                    <td><input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required></td>
                    <td><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></td>
                    <td>
                        <select name="role" required>
                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </td>
                    <td>
                        <?php if (!empty($user['profile_picture']) && file_exists($user['profile_picture'])): ?>
                            <img src="<?= htmlspecialchars($user['profile_picture']) ?>" alt="Profile Picture" style="max-width: 50px; max-height: 50px;">
                        <?php else: ?>
                            Not uploaded yet.
                        <?php endif; ?>
                    </td>
                    <td>
                        <button type="submit" name="update_user" class="btn btn-edit">Update</button>
                        <button type="submit" name="delete_user" class="btn btn-delete" onclick="return confirm('Delete this user?')">Delete</button>
                    </td>
                </form>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="register.php" class="btn-add"> Register New User</a><br><br>
        <a href="logout.php" class="btn-back"> Logout</a>
    </div>
</body>
</html> 
