<?php
include 'index.php';
session_start();

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user data from the database
$stmt = $pdo->prepare("SELECT username, email, profile_picture FROM users WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$user_name  = $user['username'] ?? 'User';
$user_email = $user['email'] ?? 'Not Provided';
$user_pic   = $user['profile_picture'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>

<body>
    <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>

    
    <?php if (!empty($_SESSION['upload_success'])): ?>
        <p style="color:green;"><?php echo $_SESSION['upload_success'];
                                unset($_SESSION['upload_success']); ?></p>
    <?php endif; ?>

    <?php if (!empty($_SESSION['upload_error'])): ?>
        <p style="color:red;"><?php echo $_SESSION['upload_error'];
                                unset($_SESSION['upload_error']); ?></p>
    <?php endif; ?>

    <h2>Quick account information</h2>
    <ul>
        <li>User ID: <?php echo htmlspecialchars($user_id); ?></li>
        <li>Name: <?php echo htmlspecialchars($user_name); ?></li>
        <li>Email: <?php echo htmlspecialchars($user_email); ?></li>
    </ul>
    <button><a href="edit_profile.php">Edit Info</a></button>

    <!-- Profile if meron naka upload -->
    <h3>Profile Picture</h3>
    <?php if (!empty($user_pic) && file_exists($user_pic)): ?>
        <img src="<?php echo htmlspecialchars($user_pic); ?>"
            alt="Profile Picture"
            style="max-width: 200px; border: 1px solid #ccc; padding: 5px;">
    <?php else: ?>
        <p>No profile picture uploaded yet.</p>
    <?php endif; ?>
    <br><br>

    <!--  ipasa mo baby -->
    <h3>Upload profile picture</h3>
    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="fileToUpload" required>
        <input type="submit" name="submit" value="Upload">
    </form>

    <p>
        <a href="logout.php">Logout</a>
    </p>
</body>

</html>