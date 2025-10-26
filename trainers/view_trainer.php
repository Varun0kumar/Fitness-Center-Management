<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.html");
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: trainers.php");
    exit();
}
$trainer_id = $_GET['id'];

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
if ($trainer_result->num_rows == 0) {
    die("Trainer not found.");
}
$trainer = $trainer_result->fetch_assoc();

// Fetch trainer's skills
$skills_stmt = $conn->prepare("SELECT t.name FROM trainer_skills ts JOIN trainings t ON ts.training_id = t.training_id WHERE ts.trainer_id = ? ORDER BY t.name");
$skills_stmt->bind_param("i", $trainer_id);
$skills_stmt->execute();
$skills_result = $skills_stmt->get_result();

// Fetch trainer's achievements
$achievements_stmt = $conn->prepare("SELECT achievement_description FROM trainer_achievements WHERE trainer_id = ? ORDER BY date_added DESC");
$achievements_stmt->bind_param("i", $trainer_id);
$achievements_stmt->execute();
$achievements_result = $achievements_stmt->get_result();

// Fetch trainer's reviews and calculate average rating
$reviews_stmt = $conn->prepare("
    SELECT r.rating, r.comment, r.review_date, u.first_name AS user_first_name
    FROM reviews r
    JOIN users u ON r.user_id = u.user_id
    WHERE r.trainer_id = ?
    ORDER BY r.review_date DESC
");
$reviews_stmt->bind_param("i", $trainer_id);
$reviews_stmt->execute();
$reviews_result = $reviews_stmt->get_result();

$total_rating = 0;
$review_count = $reviews_result->num_rows;
$reviews = [];
if ($review_count > 0) {
    while ($row = $reviews_result->fetch_assoc()) {
        $reviews[] = $row;
        $total_rating += $row['rating'];
    }
    $average_rating = round($total_rating / $review_count, 1);
} else {
    $average_rating = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($trainer['first_name'] . ' ' . $trainer['last_name']); ?>'s Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Inter', sans-serif; } 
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

    <main class="max-w-5xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="flex justify-end items-center mb-8 px-4 sm:px-0">
             <a href="trainers.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to All Trainers</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Left Column: Profile Picture and Details -->
            <div class="md:col-span-1 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl text-center">
                    <img src="../<?php echo htmlspecialchars($trainer['profile_picture_url'] ?? 'https://placehold.co/200x200/E2E8F0/4A5568?text=No+Image'); ?>" alt="Profile Picture" class="w-40 h-40 rounded-full mx-auto mb-4 border-4 border-indigo-500 object-cover">
                    <h3 class="text-2xl font-bold text-gray-900"><?php echo htmlspecialchars($trainer['first_name'] . ' ' . $trainer['last_name']); ?></h3>
                    <p class="text-gray-600"><?php echo htmlspecialchars($trainer['email']); ?></p>
                    <div class="flex items-center justify-center mt-4">
                        <span class="text-lg font-bold text-yellow-500 mr-2"><?php echo $average_rating; ?></span>
                        <div class="flex">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <svg class="w-5 h-5 <?php echo ($i <= $average_rating) ? 'text-yellow-400' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927a1 1 0 011.9 0l1.46 4.482a1 1 0 00.951.691h4.7a1 1 0 01.588 1.809l-3.8 2.758a1 1 0 00-.364 1.118l1.46 4.482a1 1 0 01-1.54 1.118L10 16.345l-3.8 2.758a1 1 0 01-1.54-1.118l1.46-4.482a1 1 0 00-.364-1.118L2.049 9.909a1 1 0 01.588-1.809h4.7a1 1 0 00.951-.691L9.049 2.927z"></path></svg>
                            <?php endfor; ?>
                        </div>
                        <span class="text-sm text-gray-500 ml-2">(<?php echo $review_count; ?> reviews)</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Skills, Achievements, and Reviews -->
            <div class="md:col-span-2 space-y-8">
                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Specialized Skills</h4>
                    <!-- **** THIS IS THE CORRECTED SKILLS DISPLAY **** -->
                    <div class="flex flex-wrap gap-2">
                        <?php if ($skills_result->num_rows > 0): ?>
                            <?php while($row = $skills_result->fetch_assoc()): ?>
                                <span class="bg-indigo-100 text-indigo-800 text-sm font-medium px-3 py-1 rounded-full"><?php echo htmlspecialchars($row['name']); ?></span>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No skills listed for this trainer.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Achievements</h4>
                    <!-- **** THIS IS THE CORRECTED ACHIEVEMENTS DISPLAY **** -->
                    <ul class="space-y-4">
                        <?php if ($achievements_result->num_rows > 0): ?>
                            <?php while($row = $achievements_result->fetch_assoc()): ?>
                                <li class="text-gray-700 bg-gray-50 p-3 rounded-md border-l-4 border-indigo-500"><?php echo htmlspecialchars($row['achievement_description']); ?></li>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">No achievements listed for this trainer.</p>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Client Reviews</h4>
                    <div class="space-y-6">
                        <?php if ($review_count > 0): ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="border-b border-gray-200 pb-4">
                                    <div class="flex items-center justify-between">
                                        <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($review['user_first_name']); ?></p>
                                        <div class="flex">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <svg class="w-4 h-4 <?php echo ($i <= $review['rating']) ? 'text-yellow-400' : 'text-gray-300'; ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927a1 1 0 011.9 0l1.46 4.482a1 1 0 00.951.691h4.7a1 1 0 01.588 1.809l-3.8 2.758a1 1 0 00-.364 1.118l1.46 4.482a1 1 0 01-1.54 1.118L10 16.345l-3.8 2.758a1 1 0 01-1.54-1.118l1.46-4.482a1 1 0 00-.364-1.118L2.049 9.909a1 1 0 01.588-1.809h4.7a1 1 0 00.951-.691L9.049 2.927z"></path></svg>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-gray-600 mt-2 italic">"<?php echo htmlspecialchars($review['comment']); ?>"</p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-gray-500 text-sm">This trainer has no reviews yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
<?php
$trainer_stmt->close();
$skills_stmt->close();
$achievements_stmt->close();
$reviews_stmt->close();
$conn->close();
?>
