<?php
// --- admin_add_program_handler.php ---

session_start();

// Check if the user is logged in and is an 'ADMIN'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: login.html");
    exit();
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin_programs.php");
    exit();
}

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Get Data from the Form ---
$name = $_POST['name'];
$description = $_POST['description'];
$duration = $_POST['duration'];

// --- DBMS Action: INSERT the new program ---
$stmt = $conn->prepare("INSERT INTO trainings (name, description, duration_minutes) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $description, $duration);

if ($stmt->execute()) {
    // If successful, redirect back to the manage programs page
    header("Location: admin_programs.php");
    exit();
} else {
    echo "Error: Could not add the program. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
