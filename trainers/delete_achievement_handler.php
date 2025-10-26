<?php
session_start();

// Security check: ensure user is a logged-in trainer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}

// Ensure an achievement ID was provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: trainer_profile.php");
    exit();
}

$trainer_id = $_SESSION['user_id'];
$achievement_id = $_GET['id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: Delete the achievement ---
// Security check: We also ensure the achievement belongs to the logged-in trainer before deleting.
$stmt = $conn->prepare("DELETE FROM trainer_achievements WHERE achievement_id = ? AND trainer_id = ?");
$stmt->bind_param("ii", $achievement_id, $trainer_id);

if ($stmt->execute()) {
    // If successful, redirect back to the profile page
    header("Location: trainer_profile.php");
    exit();
} else {
    echo "Error: Could not remove the achievement. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
