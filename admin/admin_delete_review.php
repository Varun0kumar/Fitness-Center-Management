<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../index.html");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_reviews.php");
    exit();
}

$review_id_to_delete = $_GET['id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("DELETE FROM reviews WHERE review_id = ?");
$stmt->bind_param("i", $review_id_to_delete);

if ($stmt->execute()) {
    header("Location: admin_reviews.php");
    exit();
} else {
    echo "Error: Could not delete the review. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
