<?php
// --- admin_delete_program.php ---

session_start();

// Check if the user is logged in and is an 'ADMIN'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: login.html");
    exit();
}

// Check if the program ID to delete is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_programs.php");
    exit();
}

$program_id_to_delete = $_GET['id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: DELETE the program ---
// Because of the ON DELETE CASCADE constraint on the 'bookings' and 'trainer_skills' tables,
// the database will automatically delete all related records from those tables as well.
// This is a powerful demonstration of referential integrity.
$stmt = $conn->prepare("DELETE FROM trainings WHERE training_id = ?");
$stmt->bind_param("i", $program_id_to_delete);

if ($stmt->execute()) {
    // If successful, redirect back to the manage programs page
    header("Location: admin_programs.php");
    exit();
} else {
    echo "Error: Could not delete the program. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
