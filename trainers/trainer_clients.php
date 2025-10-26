<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}
$trainer_id = $_SESSION['user_id'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// **** DBMS Query with GROUP BY ****
// This query selects unique users who have booked with the current trainer.
// It uses COUNT(*) to show how many classes each client has taken with this trainer.
$stmt = $conn->prepare("
    SELECT 
        u.user_id, 
        u.first_name, 
        u.last_name, 
        u.email,
        COUNT(b.booking_id) AS classes_taken
    FROM bookings AS b
    JOIN users AS u ON b.user_id = u.user_id
    WHERE b.trainer_id = ?
    GROUP BY u.user_id, u.first_name, u.last_name, u.email
    ORDER BY classes_taken DESC, u.first_name ASC
");
$stmt->bind_param("i", $trainer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Clients - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="../dashboard.php" class="text-2xl font-bold text-indigo-600">Trainer Dashboard</a>
                <a href="../logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">My Client List</h2>
                 <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Classes Taken With Me</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600"><?php echo htmlspecialchars($row['classes_taken']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-sm text-gray-500">
                                    <p class="font-semibold">You have not had any clients book a class with you yet.</p>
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
