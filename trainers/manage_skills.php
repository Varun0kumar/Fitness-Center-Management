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

// **** QUERY UPDATED to fetch trainer_skill_id for deletion ****
$current_skills_stmt = $conn->prepare("
    SELECT ts.trainer_skill_id, t.name 
    FROM trainer_skills ts
    JOIN trainings t ON ts.training_id = t.training_id
    WHERE ts.trainer_id = ?
    ORDER BY t.name
");
$current_skills_stmt->bind_param("i", $trainer_id);
$current_skills_stmt->execute();
$current_skills_result = $current_skills_stmt->get_result();

// Get available trainings the trainer DOES NOT have
$available_trainings_stmt = $conn->prepare("
    SELECT training_id, name 
    FROM trainings 
    WHERE training_id NOT IN (SELECT training_id FROM trainer_skills WHERE trainer_id = ?)
    ORDER BY name
");
$available_trainings_stmt->bind_param("i", $trainer_id);
$available_trainings_stmt->execute();
$available_trainings_result = $available_trainings_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage My Skills - Fitness Center</title>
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

    <main class="max-w-4xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">Manage My Skills</h2>
                 <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Your Current Skills</h3>
                    <?php if ($current_skills_result->num_rows > 0): ?>
                        <ul class="space-y-3">
                            <?php while($row = $current_skills_result->fetch_assoc()): ?>
                                <li class="flex items-center justify-between text-gray-700 bg-white p-3 rounded-md shadow-sm">
                                    <span><?php echo htmlspecialchars($row['name']); ?></span>
                                    <!-- **** NEW DELETE LINK **** -->
                                    <a href="delete_skill_handler.php?id=<?php echo $row['trainer_skill_id']; ?>" class="text-red-500 hover:text-red-700 font-semibold text-sm" onclick="return confirm('Are you sure you want to remove this skill?');">Remove</a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-gray-500">You have not added any skills yet.</p>
                    <?php endif; ?>
                </div>

                <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Add a New Skill</h3>
                    <?php if ($available_trainings_result->num_rows > 0): ?>
                        <form action="add_skill_handler.php" method="POST" class="space-y-4">
                            <div>
                                <label for="training" class="block text-sm font-medium text-gray-700">Select a program to add:</label>
                                <select id="training" name="training_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <?php while($row = $available_trainings_result->fetch_assoc()): ?>
                                        <option value="<?php echo $row['training_id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors">
                                    Add Skill
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <p class="text-gray-500">Congratulations! You are certified in all available training programs.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
<?php
$current_skills_stmt->close();
$available_trainings_stmt->close();
$conn->close();
?>
