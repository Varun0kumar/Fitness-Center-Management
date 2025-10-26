<?php
// --- admin_delete_trainer.php ---

session_start();

// Check if the user is logged in and is an 'ADMIN'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: login.html");
    exit();
}

// Check if the trainer ID to delete is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_trainers.php");
    exit();
}

$trainer_id_to_delete = $_GET['id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: DELETE the trainer ---
// The ON DELETE CASCADE constraint on the 'bookings' and 'trainer_skills' tables
// means that when a trainer is deleted, all their associated bookings and skills
// will be automatically deleted by the database. This demonstrates referential integrity.
$stmt = $conn->prepare("DELETE FROM trainers WHERE trainer_id = ?");
$stmt->bind_param("i", $trainer_id_to_delete);

if ($stmt->execute()) {
    // If successful, redirect back to the manage trainers page
    header("Location: admin_trainers.php");
    exit();
} else {
    echo "Error: Could not delete the trainer. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
