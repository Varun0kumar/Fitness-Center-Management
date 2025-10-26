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

$stmt = $conn->prepare("
    SELECT 
        p.payment_id,
        p.amount,
        p.payment_date,
        p.status,
        t.name AS training_name
    FROM payments AS p
    LEFT JOIN bookings AS b ON p.booking_id = b.booking_id
    LEFT JOIN trainings AS t ON b.training_id = t.training_id
    WHERE p.user_id = ?
    ORDER BY p.payment_date DESC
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
    <title>Payment History - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- **** LINK FIXED **** -->
                <a href="../dashboard.php" class="text-2xl font-bold text-indigo-600">Fitness Center</a>
                <!-- **** LINK FIXED **** -->
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">My Payment History</h2>
                 <!-- **** LINK FIXED **** -->
                 <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment ID</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">For Program</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#<?php echo htmlspecialchars($row['payment_id']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">$<?php echo htmlspecialchars(number_format($row['amount'], 2)); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo date('M j, Y', strtotime($row['payment_date'])); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['training_name'] ?? 'General Subscription'); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php 
                                            $status = htmlspecialchars($row['status']);
                                            $color = 'bg-green-100 text-green-800';
                                            if ($status == 'FAILED') $color = 'bg-red-100 text-red-800';
                                            echo "<span class='px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full " . $color . "'>" . $status . "</span>";
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                    <p class="font-semibold">You have no payment history.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
