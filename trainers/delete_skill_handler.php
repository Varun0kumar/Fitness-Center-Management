<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_skills.php");
    exit();
}

$trainer_id = $_SESSION['user_id'];
$trainer_skill_id = $_GET['id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Security check: Ensure the skill being deleted belongs to the logged-in trainer
$stmt = $conn->prepare("DELETE FROM trainer_skills WHERE trainer_skill_id = ? AND trainer_id = ?");
$stmt->bind_param("ii", $trainer_skill_id, $trainer_id);

if ($stmt->execute()) {
    header("Location: manage_skills.php");
    exit();
} else {
    echo "Error: Could not remove the skill. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
