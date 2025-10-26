<?php
session_start();

if (!isset($_SESSION['user_id'])) {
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

// Helper function to get an SVG icon based on the skill name
function getSkillIcon($skillName) {
    return '<svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M9.049,2.927a1,1,0,0,1,1.9,0l1.46,4.482a1,1,0,0,0,.951,.691h4.7a1,1,0,0,1,.588,1.809l-3.8,2.758a1,1,0,0,0-.364,1.118l1.46,4.482a1,1,0,0,1-1.54,1.118L10,16.345l-3.8,2.758a1,1,0,0,1-1.54-1.118l1.46-4.482a1,1,0,0,0-.364-1.118L2.049,9.909a1,1,0,0,1,.588-1.809h4.7a1,1,0,0,0,.951-.691Z"/></svg>';
}

$query = "
    SELECT 
        t.trainer_id, 
        t.first_name, 
        t.last_name, 
        t.profile_picture_url,
        GROUP_CONCAT(tr.name SEPARATOR ', ') AS skills
    FROM trainers t
    LEFT JOIN trainer_skills ts ON t.trainer_id = ts.trainer_id
    LEFT JOIN trainings tr ON ts.training_id = tr.training_id
    GROUP BY t.trainer_id
    ORDER BY t.first_name;
";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Trainers - Fitness Center</title>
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

    <main class="max-w-7xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8 px-4 sm:px-0">
             <h2 class="text-3xl font-bold text-gray-900">Meet Our Trainers</h2>
             <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if ($result->num_rows > 0): ?>
                <?php while($trainer = $result->fetch_assoc()): ?>
                    <a href="view_trainer.php?id=<?php echo $trainer['trainer_id']; ?>" class="bg-white rounded-2xl shadow-xl overflow-hidden transform hover:-translate-y-2 transition-transform duration-300 group">
                        <!-- **** IMAGE DISPLAY FIXED with object-cover **** -->
                        <img src="../<?php echo htmlspecialchars($trainer['profile_picture_url'] ?? 'https://placehold.co/400x400/E2E8F0/4A5568?text=No+Image'); ?>" alt="Trainer Picture" class="w-full h-56 object-cover">
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900"><?php echo htmlspecialchars($trainer['first_name'] . ' ' . $trainer['last_name']); ?></h3>
                            <p class="text-sm text-gray-500 font-semibold mt-4 mb-2">Specializes in:</p>
                            <div class="flex flex-wrap gap-2">
                                <?php
                                if (!empty($trainer['skills'])) {
                                    $skills_array = explode(', ', $trainer['skills']);
                                    foreach ($skills_array as $skill) {
                                        $icon = getSkillIcon($skill);
                                        echo "<span class='inline-flex items-center bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-1 rounded-full'>{$icon}<span class='ml-1.5'>" . htmlspecialchars($skill) . "</span></span>";
                                    }
                                } else {
                                    echo '<p class="text-gray-600 text-sm">No specialties listed</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-gray-500 col-span-full text-center">No trainers found in the system.</p>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
<?php
$conn->close();
?>
