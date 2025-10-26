<?php
// --- admin_add_user_handler.php ---

session_start();

// Check if the user is logged in and is an 'ADMIN'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: login.html");
    exit();
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin_users.php");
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
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$password = $_POST['password']; // In a real app, this should be hashed.

// For simplicity, we store it as plain text.
$password_hash = $password;
$role = 'USER'; // Admins can only add regular users through this form.

// --- DBMS Action: INSERT the new user ---

// First, check if email already exists
$stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    die("Error: A user with this email already exists. <a href='admin_users.php'>Go back</a>.");
}
$stmt->close();

// Prepare the INSERT statement
$stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $first_name, $last_name, $email, $password_hash, $role);

if ($stmt->execute()) {
    // If successful, redirect back to the manage users page
    header("Location: admin_users.php");
    exit();
} else {
    echo "Error: Could not add the user. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
