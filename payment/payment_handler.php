<?php
// FILE: htdocs/fitness-center/payment/payment_handler.php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: ../index.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['booking_id'])) {
    header("Location: ../booking/my_bookings.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_POST['booking_id'];
$amount = $_POST['amount'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->begin_transaction();

try {
    $payment_status = 'COMPLETED';
    $stmt1 = $conn->prepare("INSERT INTO payments (user_id, booking_id, amount, status) VALUES (?, ?, ?, ?)");
    $stmt1->bind_param("iids", $user_id, $booking_id, $amount, $payment_status);
    $stmt1->execute();

    $booking_status = 'CONFIRMED';
    $stmt2 = $conn->prepare("UPDATE bookings SET status = ? WHERE booking_id = ? AND user_id = ?");
    $stmt2->bind_param("sii", $booking_status, $booking_id, $user_id);
    $stmt2->execute();

    $conn->commit();

    // **** LINK FIXED IN SUCCESS MESSAGE ****
    echo "<html><head><title>Payment Success</title><script src='https://cdn.tailwindcss.com'></script></head><body class='bg-gray-100 flex items-center justify-center h-screen'><div class='text-center bg-white p-10 rounded-lg shadow-xl'><h1 class='text-2xl font-bold text-green-600'>Payment Successful!</h1><p class='text-gray-700 mt-2'>Your booking is now confirmed.</p><a href='../booking/my_bookings.php' class='mt-4 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700'>View My Bookings</a></div></body></html>";

} catch (mysqli_sql_exception $exception) {
    $conn->rollback();
    echo "Payment failed. Please try again. Error: " . $exception->getMessage();
}

$stmt1->close();
$stmt2->close();
$conn->close();
?>
