<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: index.html");
    exit();
}

if (!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    header("Location: my_bookings.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$booking_id = $_GET['booking_id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT * FROM v_all_bookings_details WHERE booking_id = ? AND user_id = ?");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Error: Booking not found.");
}
$booking = $result->fetch_assoc();
$amount = 25.00;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="dashboard.php" class="text-2xl font-bold text-indigo-600">Fitness Center</a>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">Complete Your Payment</h2>
                 <a href="my_bookings.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Bookings</a>
            </div>

            <div class="mb-6 border-b border-gray-200 pb-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Order Summary</h3>
                <div class="space-y-3 text-gray-600">
                    <div class="flex justify-between">
                        <span>Program:</span>
                        <span class="font-medium text-gray-900"><?php echo htmlspecialchars($booking['training_name']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Trainer:</span>
                        <span class="font-medium text-gray-900"><?php echo htmlspecialchars($booking['trainer_name']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Date:</span>
                        <span class="font-medium text-gray-900"><?php echo date('D, M j, Y, g:i A', strtotime($booking['booking_time'])); ?></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-gray-900 mt-4 pt-4 border-t border-gray-200">
                        <span>Total Amount:</span>
                        <span>$<?php echo number_format($amount, 2); ?></span>
                    </div>
                </div>
            </div>

            <form action="payment_handler.php" method="POST">
                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                
                <div class="space-y-4">
                    <div>
                        <label for="card_number" class="block text-sm font-medium text-gray-700">Card Number</label>
                        <input type="text" id="card_number" name="card_number" required placeholder="xxxx xxxx xxxx xxxx" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label for="expiry_month" class="block text-sm font-medium text-gray-700">Expiry Month</label>
                            <input type="text" id="expiry_month" name="expiry_month" required placeholder="MM" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="expiry_year" class="block text-sm font-medium text-gray-700">Expiry Year</label>
                            <input type="text" id="expiry_year" name="expiry_year" required placeholder="YY" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                        <div>
                            <label for="cvc" class="block text-sm font-medium text-gray-700">CVC</label>
                            <input type="text" id="cvc" name="cvc" required placeholder="xxx" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>
                    </div>
                     <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Pay $<?php echo number_format($amount, 2); ?>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </main>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
