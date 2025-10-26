<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: ../index.html");
    exit();
}

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- DBMS Aggregate Queries ---

// 1. Get Total Revenue
$total_revenue_query = "SELECT SUM(amount) AS total_revenue FROM payments WHERE status = 'COMPLETED'";
$revenue_result = $conn->query($total_revenue_query);
$total_revenue = $revenue_result->fetch_assoc()['total_revenue'] ?? 0;

// 2. Get Total Bookings
$total_bookings_query = "SELECT COUNT(booking_id) AS total_bookings FROM bookings";
$bookings_result = $conn->query($total_bookings_query);
$total_bookings = $bookings_result->fetch_assoc()['total_bookings'] ?? 0;

// 3. Get Total Members
$total_users_query = "SELECT COUNT(user_id) AS total_users FROM users WHERE role = 'USER'";
$users_result = $conn->query($total_users_query);
$total_users = $users_result->fetch_assoc()['total_users'] ?? 0;

// 4. Get Revenue Per Program
$revenue_per_program_query = "
    SELECT t.name, SUM(p.amount) AS program_revenue
    FROM payments p
    JOIN bookings b ON p.booking_id = b.booking_id
    JOIN trainings t ON b.training_id = t.training_id
    WHERE p.status = 'COMPLETED'
    GROUP BY t.name
    ORDER BY program_revenue DESC
";
$revenue_per_program_result = $conn->query($revenue_per_program_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin: Financial Reports - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="../dashboard.php" class="text-2xl font-bold text-indigo-600">Admin Panel</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8 px-4 sm:px-0">
             <h2 class="text-3xl font-bold text-gray-900">Financial & Activity Report</h2>
             <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
        </div>

        <!-- Key Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <p class="text-sm font-medium text-gray-500">Total Revenue</p>
                <p class="text-4xl font-bold text-green-600 mt-2">$<?php echo number_format($total_revenue, 2); ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <p class="text-sm font-medium text-gray-500">Total Bookings</p>
                <p class="text-4xl font-bold text-blue-600 mt-2"><?php echo $total_bookings; ?></p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                <p class="text-sm font-medium text-gray-500">Active Members</p>
                <p class="text-4xl font-bold text-indigo-600 mt-2"><?php echo $total_users; ?></p>
            </div>
        </div>

        <!-- Revenue by Program Table -->
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <h3 class="text-xl font-semibold text-gray-800 mb-6">Revenue by Program</h3>
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Program Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($revenue_per_program_result->num_rows > 0): ?>
                            <?php while($row = $revenue_per_program_result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">$<?php echo number_format($row['program_revenue'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="px-6 py-10 text-center text-sm text-gray-500">
                                    <p class="font-semibold">No revenue data available yet.</p>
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
$conn->close();
?>
