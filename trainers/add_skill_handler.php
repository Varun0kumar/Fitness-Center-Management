<?php
// --- add_skill_handler.php ---

session_start();

// Check if the user is logged in and is a 'TRAINER'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: login.html");
    exit();
}

// Check if the form was submitted and the training_id is set
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['training_id'])) {
    // If not, redirect back to the skills page
    header("Location: manage_skills.php");
    exit();
}

$trainer_id = $_SESSION['user_id'];
$training_id = $_POST['training_id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: Insert the new skill into the trainer_skills table ---
// This prepared statement inserts a new record into the junction table,
// creating the link between the trainer and the training program.

$stmt = $conn->prepare("INSERT INTO trainer_skills (trainer_id, training_id) VALUES (?, ?)");
$stmt->bind_param("ii", $trainer_id, $training_id);

if ($stmt->execute()) {
    // If the insertion is successful, redirect back to the manage skills page.
    // The user will see the newly added skill in their list.
    header("Location: manage_skills.php");
    exit();
} else {
    // If there was an error (e.g., a duplicate entry)
    // The UNIQUE constraint in the database will prevent adding the same skill twice.
    echo "Error: Could not add the skill. It might already exist. " . $stmt->error;
}

$stmt->close();
$conn->close();

?>
