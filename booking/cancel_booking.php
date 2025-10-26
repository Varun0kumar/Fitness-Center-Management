<?php
// --- cancel_booking.php ---

session_start();

// Check if the user is logged in and is a 'USER'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: login.html");
    exit();
}

// Check if the booking ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: my_bookings.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_GET['id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: UPDATE the booking status ---
// This prepared statement updates the 'status' of a booking to 'CANCELLED'.
// Crucially, the WHERE clause ensures two things:
// 1. The booking_id matches the one from the URL.
// 2. The user_id matches the one from the session.
// This prevents a user from cancelling someone else's booking by changing the ID in the URL.
$stmt = $conn->prepare("
    UPDATE bookings 
    SET status = 'CANCELLED' 
    WHERE booking_id = ? AND user_id = ?
");
$stmt->bind_param("ii", $booking_id, $user_id);

if ($stmt->execute()) {
    // If the update is successful, redirect back to the 'My Bookings' page.
    // The user will see the updated status immediately.
    header("Location: my_bookings.php");
    exit();
} else {
    // If there was an error
    echo "Error: Could not cancel the booking. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
