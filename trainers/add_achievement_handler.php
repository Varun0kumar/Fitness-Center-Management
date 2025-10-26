<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: index.html");
    exit();
}
$trainer_id = $_SESSION['user_id'];

if (isset($_POST['achievement_description']) && !empty(trim($_POST['achievement_description']))) {
    $description = trim($_POST['achievement_description']);

    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'fitness_center_db';
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO trainer_achievements (trainer_id, achievement_description) VALUES (?, ?)");
    $stmt->bind_param("is", $trainer_id, $description);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

header("Location: trainer_profile.php");
exit();
?>
