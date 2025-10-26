<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}
$trainer_id = $_SESSION['user_id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// First, get the current picture URL to delete the file from the server
$stmt = $conn->prepare("SELECT profile_picture_url FROM trainers WHERE trainer_id = ?");
$stmt->bind_param("i", $trainer_id);
$stmt->execute();
$result = $stmt->get_result();
$trainer = $result->fetch_assoc();

if ($trainer && !empty($trainer['profile_picture_url'])) {
    // The file path needs to go up one directory
    $file_path = "../" . $trainer['profile_picture_url'];
    if (file_exists($file_path)) {
        unlink($file_path); // Delete the actual image file
    }
}

// Now, update the database record to remove the URL
$update_stmt = $conn->prepare("UPDATE trainers SET profile_picture_url = NULL WHERE trainer_id = ?");
$update_stmt->bind_param("i", $trainer_id);
$update_stmt->execute();

$stmt->close();
$update_stmt->close();
$conn->close();

header("Location: trainer_profile.php");
exit();
?>
