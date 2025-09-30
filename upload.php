<?php
include("index.php");
session_start();

if (empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Make sure the form was submitted and a file was uploaded
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["fileToUpload"])) {

    $target_dir = "uploads/";
    $file_name = basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image is real
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check === false) {
        $_SESSION['upload_error'] = "File is not a valid image.";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        $_SESSION['upload_error'] = "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size (500KB limit)
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        $_SESSION['upload_error'] = "Sorry, your file is too large (max 500KB).";
        $uploadOk = 0;
    }

    // Allow only specific formats
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        $_SESSION['upload_error'] = "Only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    // Try to upload if everything is OK
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            // Save file path in DB for the user
            $stmt = $pdo->prepare("UPDATE users SET profile_picture = :profile_picture WHERE id = :id");
            $stmt->execute([
                ':profile_picture' => $target_file,
                ':id' => $user_id
            ]);

            $_SESSION['upload_success'] = "The file " . htmlspecialchars($file_name) . " has been uploaded.";
        } else {
            $_SESSION['upload_error'] = "Sorry, there was an error uploading your file.";
        }
    }
} else {
    $_SESSION['upload_error'] = "No file uploaded.";
}

header("Location: dashboard.php");
exit();
