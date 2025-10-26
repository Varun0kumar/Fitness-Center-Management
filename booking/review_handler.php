<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: ../index.html");
    exit();
}

// Check if the form was submitted with the required data
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['booking_id'], $_POST['trainer_id'], $_POST['rating'])) {
    header("Location: my_bookings.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_POST['booking_id'];
$trainer_id = $_POST['trainer_id'];
$rating = $_POST['rating'];
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : null;

// --- Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Action: Insert the new review ---
// The UNIQUE constraint on booking_id in the reviews table will prevent a user
// from submitting more than one review for the same booking.
$stmt = $conn->prepare("
    INSERT INTO reviews (booking_id, user_id, trainer_id, rating, comment) 
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("iiiis", $booking_id, $user_id, $trainer_id, $rating, $comment);

if ($stmt->execute()) {
    // If successful, show a styled success message
    echo "
    <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Review Submitted</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body{font-family:'Inter',sans-serif;}</style></head><body class='bg-gray-100 flex items-center justify-center h-screen'>
        <div class='text-center bg-white p-10 rounded-lg shadow-xl'>
            <h1 class='text-2xl font-bold text-green-600'>Thank You!</h1>
            <p class='text-gray-700 mt-2'>Your review has been submitted successfully.</p>
            <a href='my_bookings.php' class='mt-6 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors'>Back to My Bookings</a>
        </div>
    </body></html>
    ";
} else {
    // Handle potential errors, like trying to review the same class twice
    echo "Error: Could not submit your review. You may have already reviewed this class. " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
