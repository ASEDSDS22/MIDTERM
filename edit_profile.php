<?php
session_start();
include('index.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Determine target user (admin can edit via ?id, normal users edit themselves)
$user_id = $_SESSION['user_id'];
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $user_id = (int) $_GET['id'];
}

// Handle Update
if (isset($_POST['update_user'])) {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');

    if (empty($username) || empty($email)) {
        $error_message = "⚠️ Both fields are required!";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':id'       => $user_id
            ]);
            $success_message = "✅ Profile updated successfully!";
        } catch (PDOException $e) {
            $error_message = "Error: " . $e->getMessage();
        }
    }
}

// Handle Delete
if (isset($_POST['delete_user'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);

        // If user deletes themselves → log out
        if ($user_id == $_SESSION['user_id']) {
            session_destroy();
            header("Location: login.php");
            exit;
        } else {
            header("Location: view_users.php?deleted=1");
            exit;
        }
    } catch (PDOException $e) {
        $error_message = "Error deleting user: " . $e->getMessage();
    }
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <style>
        .error {
            color: red;
        }

        .success {
            color: green;
        }

        .btn-delete {
            background: red;
            color: white;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            margin-left: 10px;
        }
    </style>
</head>

<body>
    <h2>Edit User Profile</h2>

    <?php if (!empty($error_message)): ?>
        <p class="error"><?= htmlspecialchars($error_message) ?></p>
    <?php elseif (!empty($success_message)): ?>
        <p class="success"><?= htmlspecialchars($success_message) ?></p>
    <?php endif; ?>


    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

        <button type="submit" name="update_user">Update</button>
        <button type="submit" name="delete_user" class="btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
        <a href="dashboard.php" class="btn-back">Back</a>
    </form>
</body>

</html>