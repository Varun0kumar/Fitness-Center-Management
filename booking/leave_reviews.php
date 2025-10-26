<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: ../index.html");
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

// Fetch booking details to ensure it belongs to the user and is completed
$stmt = $conn->prepare("
    SELECT b.booking_id, b.trainer_id, t.name AS training_name, 
           CONCAT(tr.first_name, ' ', tr.last_name) AS trainer_name
    FROM bookings b
    JOIN trainings t ON b.training_id = t.training_id
    JOIN trainers tr ON b.trainer_id = tr.trainer_id
    WHERE b.booking_id = ? AND b.user_id = ? AND b.status = 'COMPLETED'
");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Invalid booking or booking not completed yet.");
}
$booking = $result->fetch_assoc();
$trainer_id = $booking['trainer_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave a Review - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Star rating styles */
        .rating { display: inline-block; }
        .rating input { display: none; }
        .rating label {
            float: right;
            cursor: pointer;
            color: #ddd;
            transition: color 0.2s;
        }
        .rating label:before {
            content: '★';
            font-size: 2.5rem; /* Larger stars */
        }
        .rating input:checked ~ label,
        .rating label:hover,
        .rating label:hover ~ label {
            color: #f5b301; /* Gold color for stars */
        }
    </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="../dashboard.php" class="text-2xl font-bold text-indigo-600">Fitness Center</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-2xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">Leave a Review</h2>
                 <a href="my_bookings.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to My Bookings</a>
            </div>

            <div class="mb-6 border-b pb-4">
                <p class="text-gray-600">You are reviewing the class:</p>
                <p class="text-lg font-bold text-gray-900"><?php echo htmlspecialchars($booking['training_name']); ?></p>
                <p class="text-gray-600">with trainer <span class="font-semibold"><?php echo htmlspecialchars($booking['trainer_name']); ?></span></p>
            </div>

            <!-- Review Form -->
            <form action="review_handler.php" method="POST" class="space-y-6">
                <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                <input type="hidden" name="trainer_id" value="<?php echo $trainer_id; ?>">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">1. Your Rating</label>
                    <div class="rating">
                        <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="5 stars"></label>
                        <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars"></label>
                        <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars"></label>
                        <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars"></label>
                        <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star"></label>
                    </div>
                </div>

                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700">2. Your Comments (Optional)</label>
                    <textarea id="comment" name="comment" rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Tell us about your experience..."></textarea>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Submit Review
                    </button>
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
