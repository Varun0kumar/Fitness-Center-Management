<?php
// --- get_trainers.php ---
// This file acts as a simple API to fetch trainers based on a skill.

// Check if a training_id was sent to this script
if (!isset($_GET['training_id'])) {
    echo json_encode([]); // Return empty array if no ID is provided
    exit();
}

$training_id = $_GET['training_id'];

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Query: Get all trainers who have the required skill ---
// This query joins the trainers and trainer_skills tables to find matching trainers.
$stmt = $conn->prepare("
    SELECT tr.trainer_id, tr.first_name, tr.last_name
    FROM trainers AS tr
    JOIN trainer_skills AS ts ON tr.trainer_id = ts.trainer_id
    WHERE ts.training_id = ?
    ORDER BY tr.first_name
");
$stmt->bind_param("i", $training_id);
$stmt->execute();
$result = $stmt->get_result();

$trainers = [];
while ($row = $result->fetch_assoc()) {
    $trainers[] = $row;
}

$stmt->close();
$conn->close();

// Set the header to indicate the response is JSON
header('Content-Type: application/json');
// Encode the array of trainers into JSON format and send it back
echo json_encode($trainers);
?>
