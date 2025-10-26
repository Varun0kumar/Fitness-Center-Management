<?php
// --- booking_handler.php (Updated to use Stored Procedure) ---

session_start();

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: login.html");
    exit();
}

// --- 1. Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 2. Get Data from the Form ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $training_id = $_POST['training_id'];
    $trainer_id = $_POST['trainer_id'];
    $booking_time = $_POST['booking_time'];

    // Basic validation
    if (empty($training_id) || empty($trainer_id) || empty($booking_time)) {
        die("Error: All fields are required.");
    }

    // --- 3. DBMS Action: Call the Stored Procedure ---
    // Instead of multiple PHP checks and queries, we make a single, secure call to the database.
    // The database now handles the logic of checking the trainer's skill and inserting the booking.
    $stmt = $conn->prepare("CALL CreateBooking(?, ?, ?, ?)");
    
    // 'iiis' means we are binding four parameters: integer, integer, integer, string.
    $stmt->bind_param("iiis", $user_id, $trainer_id, $training_id, $booking_time);

    if ($stmt->execute()) {
        // If the procedure executes without signaling an error, the booking was successful.
        echo "<html><head><title>Success</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-gray-100 flex items-center justify-center h-screen'>";
        echo "<div class='text-center bg-white p-10 rounded-lg shadow-lg'>";
        echo "<h1 class='text-2xl font-bold text-green-600'>Booking Successful!</h1>";
        echo "<p class='text-gray-700 mt-2'>Your class has been scheduled using the stored procedure.</p>";
        echo "<a href='my_bookings.php' class='mt-4 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700'>View My Bookings</a>";
        echo "<a href='dashboard.php' class='mt-4 ml-2 inline-block bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded hover:bg-gray-300'>Back to Dashboard</a>";
        echo "</div></body></html>";
    } else {
        // If the stored procedure signaled an error (like the trainer not being qualified),
        // we catch it here and display the error message from the procedure.
        echo "Error: Could not process your booking. " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();
}
?>
