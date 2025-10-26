<?php
// --- admin_delete_user.php ---

session_start();

// Check if the user is logged in and is an 'ADMIN'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: login.html");
    exit();
}

// Check if the user ID to delete is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_users.php");
    exit();
}

$user_id_to_delete = $_GET['id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: DELETE the user ---
// The ON DELETE CASCADE constraint on the 'bookings' and 'payments' tables
// means that when a user is deleted, all their associated bookings and payments
// will be automatically deleted by the database. This is a powerful DBMS feature.
$stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND role = 'USER'");
$stmt->bind_param("i", $user_id_to_delete);

if ($stmt->execute()) {
    // If successful, redirect back to the manage users page
    header("Location: admin_users.php");
    exit();
} else {
    echo "Error: Could not delete the user. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
