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

// Fetch trainer's main details
$trainer_stmt = $conn->prepare("SELECT first_name, last_name, email, profile_picture_url FROM trainers WHERE trainer_id = ?");
$trainer_stmt->bind_param("i", $trainer_id);
$trainer_stmt->execute();
$trainer_result = $trainer_stmt->get_result();
$trainer = $trainer_result->fetch_assoc();

// Fetch trainer's skills
$skills_stmt = $conn->prepare("SELECT t.name FROM trainer_skills ts JOIN trainings t ON ts.training_id = t.training_id WHERE ts.trainer_id = ? ORDER BY t.name");
$skills_stmt->bind_param("i", $trainer_id);
$skills_stmt->execute();
$skills_result = $skills_stmt->get_result();

// Fetch trainer's achievements
$achievements_stmt = $conn->prepare("SELECT achievement_id, achievement_description FROM trainer_achievements WHERE trainer_id = ? ORDER BY date_added DESC");
$achievements_stmt->bind_param("i", $trainer_id);
$achievements_stmt->execute();
$achievements_result = $achievements_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Fitness Center</title>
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

    <main class="max-w-5xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
             <h2 class="text-3xl font-bold text-gray-900">My Profile</h2>
             <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-1 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                    <img src="../<?php echo htmlspecialchars($trainer['profile_picture_url'] ?? 'https://placehold.co/200x200/E2E8F0/4A5568?text=No+Image'); ?>" alt="Profile Picture" class="w-40 h-40 rounded-full mx-auto mb-4 border-4 border-indigo-500 object-cover">
                    <h3 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($trainer['first_name'] . ' ' . $trainer['last_name']); ?></h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($trainer['email']); ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Manage Profile Picture</h4>
                    <form action="upload_picture_handler.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Upload New Picture:</label>
                            <input type="file" name="profile_picture" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors text-sm font-medium">Update</button>
                            <?php if (!empty($trainer['profile_picture_url'])): ?>
                                <a href="delete_picture_handler.php" onclick="return confirm('Are you sure you want to delete your profile picture?');" class="flex-1 bg-red-500 text-white py-2 px-4 rounded-md hover:bg-red-600 transition-colors text-sm font-medium text-center">Delete</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="md:col-span-2 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-lg font-semibold text-gray-800">My Skills</h4>
                        <a href="manage_skills.php" class="text-sm text-indigo-600 hover:underline font-semibold">Add/Remove Skills &rarr;</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <?php if ($skills_result->num_rows > 0): ?>
                            <?php while($row = $skills_result->fetch_assoc()): ?>
                                <span class="bg-indigo-100 text-indigo-800 text-sm font-medium px-3 py-1 rounded-full"><?php echo htmlspecialchars($row['name']); ?></span>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No skills added yet.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">My Achievements</h4>
                    <ul class="space-y-4 mb-6">
                        <?php if ($achievements_result->num_rows > 0): ?>
                            <?php while($row = $achievements_result->fetch_assoc()): ?>
                                <li class="flex items-center justify-between text-gray-700 bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500">
                                    <span><?php echo htmlspecialchars($row['achievement_description']); ?></span>
                                    <a href="delete_achievement_handler.php?id=<?php echo $row['achievement_id']; ?>" class="text-red-500 hover:text-red-700 font-semibold text-sm" onclick="return confirm('Are you sure?');">Remove</a>
                                </li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No achievements added yet.</p>
                        <?php endif; ?>
                    </ul>
                    <hr class="my-6">
                    <h5 class="text-md font-semibold text-gray-800 mb-2">Add New Achievement</h5>
                    <form action="add_achievement_handler.php" method="POST">
                        <textarea name="achievement_description" rows="3" required class="w-full border border-gray-300 rounded-md p-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="e.g., Gold medal in national level boxing..."></textarea>
                        <button type="submit" class="mt-2 w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors">Add Achievement</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
