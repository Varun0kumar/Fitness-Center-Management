<?php
// --- mark_completed.php ---
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../trainers/trainer_schedule.php");
    exit();
}

$trainer_id = $_SESSION['user_id'];
$booking_id = $_GET['id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update the booking status to 'COMPLETED'
// We also check the trainer_id to ensure a trainer can't complete another trainer's class.
$stmt = $conn->prepare("UPDATE bookings SET status = 'COMPLETED' WHERE booking_id = ? AND trainer_id = ?");
$stmt->bind_param("ii", $booking_id, $trainer_id);

if ($stmt->execute()) {
    // **** THIS IS THE CORRECTED REDIRECT ****
    header("Location: ../trainers/trainer_schedule.php");
    exit();
} else {
    echo "Error: Could not update the booking status. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
