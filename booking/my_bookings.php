<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
    header("Location: ../index.html");
    exit();
}
$user_id = $_SESSION['user_id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// This query now also checks if a review already exists for a completed booking
$stmt = $conn->prepare("
    SELECT 
        b.booking_id, t.name AS training_name, 
        tr.first_name AS trainer_first_name, tr.last_name AS trainer_last_name, 
        b.booking_time, b.status,
        (SELECT COUNT(*) FROM reviews r WHERE r.booking_id = b.booking_id) AS has_review
    FROM bookings AS b
    JOIN trainings AS t ON b.training_id = t.training_id
    JOIN trainers AS tr ON b.trainer_id = tr.trainer_id
    WHERE b.user_id = ?
    ORDER BY b.booking_time DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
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

    <main class="max-w-6xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">My Bookings</h2>
                 <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trainer</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['training_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['trainer_first_name'] . ' ' . $row['trainer_last_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo date('D, M j, Y, g:i A', strtotime($row['booking_time'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php 
                                            $status = htmlspecialchars($row['status']);
                                            $color = 'bg-gray-100 text-gray-800';
                                            if ($status == 'SCHEDULED') $color = 'bg-yellow-100 text-yellow-800';
                                            if ($status == 'CONFIRMED') $color = 'bg-blue-100 text-blue-800';
                                            if ($status == 'COMPLETED') $color = 'bg-green-100 text-green-800';
                                            if ($status == 'CANCELLED') $color = 'bg-red-100 text-red-800';
                                            echo "<span class='px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full " . $color . "'>" . $status . "</span>";
                                        ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-4">
                                        <?php if ($row['status'] == 'SCHEDULED'): ?>
                                            <!-- **** LINK FIXED **** -->
                                            <a href="../payment/payment_page.php?booking_id=<?php echo $row['booking_id']; ?>" class="text-green-600 hover:text-green-800 font-semibold">Pay Now</a>
                                            <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" data-message="Are you sure you want to cancel this booking?" class="cancel-link text-red-600 hover:text-red-800 font-semibold">Cancel</a>
                                        <?php elseif ($row['status'] == 'CONFIRMED'): ?>
                                            <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>" data-message="Are you sure you want to cancel? Your payment will be refunded within 3-5 business days." class="cancel-link text-red-600 hover:text-red-800 font-semibold">Cancel</a>
                                        <?php elseif ($row['status'] == 'COMPLETED' && $row['has_review'] == 0): ?>
                                            <!-- **** LINK FIXED **** -->
                                            <a href="leave_reviews.php?booking_id=<?php echo $row['booking_id']; ?>" class="text-indigo-600 hover:text-indigo-800 font-semibold">Leave a Review</a>
                                        <?php elseif ($row['status'] == 'COMPLETED' && $row['has_review'] > 0): ?>
                                            <span class="text-gray-400 font-semibold">Reviewed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                    <p class="font-semibold">You have no bookings yet.</p>
                                    <a href="book_class.php" class="mt-2 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors">Book a class now!</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <!-- Custom Modal and Script would go here -->
    <div id="custom-confirm-modal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl max-w-sm w-full">
            <h3 class="text-xl font-bold mb-4 text-gray-900">Confirm Action</h3>
            <p id="modal-text" class="mb-6 text-gray-600"></p>
            <div class="flex justify-end space-x-4">
                <button id="modal-cancel-btn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 font-semibold transition-colors">Cancel</button>
                <a id="modal-confirm-btn" href="#" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 font-semibold transition-colors">Confirm</a>
            </div>
        </div>
    </div>
    <script>
        const modal = document.getElementById('custom-confirm-modal');
        const modalText = document.getElementById('modal-text');
        const confirmBtn = document.getElementById('modal-confirm-btn');
        const cancelBtn = document.getElementById('modal-cancel-btn');
        const cancelLinks = document.querySelectorAll('.cancel-link');

        const showModal = (message, url) => {
            modalText.textContent = message;
            confirmBtn.href = url;
            modal.classList.remove('hidden');
        };

        const hideModal = () => {
            modal.classList.add('hidden');
        };

        cancelLinks.forEach(link => {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                const message = this.getAttribute('data-message');
                const url = this.href;
                showModal(message, url);
            });
        });

        cancelBtn.addEventListener('click', hideModal);
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                hideModal();
            }
        });
    </script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
