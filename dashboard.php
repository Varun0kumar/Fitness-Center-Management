<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$first_name = '';
if ($user_role == 'TRAINER') {
    $stmt = $conn->prepare("SELECT first_name FROM trainers WHERE trainer_id = ?");
} else { 
    $stmt = $conn->prepare("SELECT first_name FROM users WHERE user_id = ?");
}
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($fetched_first_name);
if ($stmt->fetch()) {
    $first_name = $fetched_first_name;
}
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; } 
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-gray-100">

    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="dashboard.php" class="text-2xl font-bold text-indigo-600">Fitness Center</a>
                <div class="flex items-center">
                    <span class="text-gray-800 font-medium mr-4">Welcome, <?php echo htmlspecialchars($first_name); ?>!</span>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-md text-sm font-medium transition-colors">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white p-8 rounded-2xl shadow-xl">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">Your Dashboard</h2>
                
                <?php if ($user_role == 'USER'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                        <a href="booking/book_class.php" class="card-hover bg-indigo-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-indigo-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-indigo-800">Book a Class</h3>
                                    <p class="text-indigo-700 text-sm">Browse programs and book a session.</p>
                                </div>
                            </div>
                        </a>
                        <a href="booking/my_bookings.php" class="card-hover bg-indigo-50 p-6 rounded-lg transition-all duration-300">
                             <div class="flex items-center gap-4">
                                <div class="bg-indigo-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-indigo-800">My Bookings</h3>
                                    <p class="text-indigo-700 text-sm">View your scheduled classes.</p>
                                </div>
                            </div>
                        </a>
                        <a href="payment/payment_history.php" class="card-hover bg-indigo-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-indigo-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-indigo-800">Payment History</h3>
                                    <p class="text-indigo-700 text-sm">Check your past payments.</p>
                                </div>
                            </div>
                        </a>
                        <a href="trainers/trainers.php" class="card-hover bg-indigo-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-indigo-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-indigo-800">Meet Our Trainers</h3>
                                    <p class="text-indigo-700 text-sm">Browse trainer profiles.</p>
                                </div>
                            </div>
                        </a>
                        <a href="user/user_profile.php" class="card-hover bg-indigo-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-indigo-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-indigo-800">My Profile</h3>
                                    <p class="text-indigo-700 text-sm">Manage your profile picture.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php elseif ($user_role == 'TRAINER'): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                         <a href="trainers/trainer_schedule.php" class="card-hover bg-green-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-green-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-green-800">My Schedule</h3>
                                    <p class="text-green-700 text-sm">View all assigned bookings.</p>
                                </div>
                            </div>
                        </a>
                        <a href="trainers/manage_skills.php" class="card-hover bg-green-50 p-6 rounded-lg transition-all duration-300">
                           <div class="flex items-center gap-4">
                                <div class="bg-green-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-12v4m-2-2h4m5 6v4m-2-2h4M17 3l-4 4M5 17l4-4M17 17l-4-4M12 5v14" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-green-800">Manage My Skills</h3>
                                    <p class="text-green-700 text-sm">Update your certified programs.</p>
                                </div>
                            </div>
                        </a>
                        <a href="trainers/trainer_profile.php" class="card-hover bg-green-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-green-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-green-800">My Profile</h3>
                                    <p class="text-green-700 text-sm">Update your picture and details.</p>
                                </div>
                            </div>
                        </a>
                        <a href="trainers/trainer_clients.php" class="card-hover bg-green-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-green-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-green-800">My Clients</h3>
                                    <p class="text-green-700 text-sm">View your client list.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php elseif ($user_role == 'ADMIN'): ?>
                     <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-8">
                        <a href="admin/admin_users.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                           <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Manage Users</h3>
                                    <p class="text-blue-700 text-sm">View, add, or remove members.</p>
                                </div>
                            </div>
                        </a>
                        <a href="admin/admin_trainers.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Manage Trainers</h3>
                                    <p class="text-blue-700 text-sm">View, add, or remove trainers.</p>
                                </div>
                            </div>
                        </a>
                         <a href="admin/admin_programs.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Manage Programs</h3>
                                    <p class="text-blue-700 text-sm">Add or edit training programs.</p>
                                </div>
                            </div>
                        </a>
                        <a href="admin/admin_reports.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Reports</h3>
                                    <p class="text-blue-700 text-sm">View financial & activity data.</p>
                                </div>
                            </div>
                        </a>
                        <a href="admin/admin_master_schedule.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Master Schedule</h3>
                                    <p class="text-blue-700 text-sm">View all bookings in a list.</p>
                                </div>
                            </div>
                        </a>
                         <a href="admin/admin_reviews.php" class="card-hover bg-blue-50 p-6 rounded-lg transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="bg-blue-200 p-3 rounded-full"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg></div>
                                <div>
                                    <h3 class="font-bold text-lg text-blue-800">Manage Reviews</h3>
                                    <p class="text-blue-700 text-sm">View and moderate all member reviews.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

</body>
</html>
