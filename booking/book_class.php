<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'USER') {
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

$trainings_query = "SELECT training_id, name, description, duration_minutes FROM trainings ORDER BY name";
$trainings_result = $conn->query($trainings_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Class - Fitness Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        select:disabled {
            background-color: #e9ecef;
            cursor: not-allowed;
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

    <main class="max-w-4xl mx-auto py-12 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-2xl shadow-xl">
            <div class="flex justify-between items-center mb-8">
                 <h2 class="text-3xl font-bold text-gray-900">Book a Training Session</h2>
                 <a href="../dashboard.php" class="text-indigo-600 hover:text-indigo-800 font-semibold transition-colors">&larr; Back to Dashboard</a>
            </div>
           
            <form id="booking-form" action="booking_handler.php" method="POST" class="space-y-6">
                
                <div>
                    <label for="training" class="block text-sm font-medium text-gray-700 mb-1">1. Choose a Program</label>
                    <select id="training" name="training_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="" disabled selected>Select a training program...</option>
                        <?php
                        if ($trainings_result->num_rows > 0) {
                            while($row = $trainings_result->fetch_assoc()) {
                                echo "<option value='" . $row['training_id'] . "'>" . htmlspecialchars($row['name']) . " (" . $row['duration_minutes'] . " mins)</option>";
                            }
                        }
                        ?>
                    </select>
                </div>

                <div>
                    <label for="trainer" class="block text-sm font-medium text-gray-700 mb-1">2. Choose a Trainer</label>
                    <select id="trainer" name="trainer_id" required disabled class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <option value="" disabled selected>Please select a program first</option>
                    </select>
                </div>

                <div>
                    <label for="booking_time" class="block text-sm font-medium text-gray-700 mb-1">3. Choose a Date and Time</label>
                    <input type="datetime-local" id="booking_time" name="booking_time" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Book Session
                    </button>
                </div>
            </form>

        </div>
    </main>

    <!-- **** NEW: NO TRAINER AVAILABLE MODAL **** -->
    <div id="no-trainer-modal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center p-4 hidden z-50">
        <div class="bg-white p-8 rounded-lg shadow-2xl max-w-sm w-full text-center">
            <h3 class="text-xl font-bold mb-4 text-gray-900">Trainer Unavailable</h3>
            <p class="mb-6 text-gray-600">We're sorry, but there are currently no trainers available for this skill. Please contact the organization for more information.</p>
            <button id="modal-ok-btn" class="px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 font-semibold transition-colors">OK</button>
        </div>
    </div>

    <script>
        const trainingSelect = document.getElementById('training');
        const trainerSelect = document.getElementById('trainer');
        const bookingForm = document.getElementById('booking-form');
        const noTrainerModal = document.getElementById('no-trainer-modal');
        const modalOkBtn = document.getElementById('modal-ok-btn');

        trainingSelect.addEventListener('change', function() {
            const trainingId = this.value; 

            trainerSelect.innerHTML = '<option value="" disabled selected>Loading trainers...</option>';
            trainerSelect.disabled = true;

            if (trainingId) {
                fetch(`get_trainers.php?training_id=${trainingId}`)
                    .then(response => response.json())
                    .then(data => {
                        trainerSelect.innerHTML = '<option value="" disabled selected>Select a qualified trainer...</option>';
                        
                        if (data.length > 0) {
                            data.forEach(trainer => {
                                const option = document.createElement('option');
                                option.value = trainer.trainer_id;
                                option.textContent = `${trainer.first_name} ${trainer.last_name}`;
                                trainerSelect.appendChild(option);
                            });
                            trainerSelect.disabled = false;
                        } else {
                            trainerSelect.innerHTML = '<option value="" disabled selected>No trainers available for this program</option>';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching trainers:', error);
                        trainerSelect.innerHTML = '<option value="" disabled selected>Error loading trainers</option>';
                    });
            }
        });

        // **** NEW: JAVASCRIPT TO HANDLE FORM SUBMISSION ****
        bookingForm.addEventListener('submit', function(event) {
            // Check if the trainer dropdown is disabled or has no valid selection
            if (trainerSelect.disabled || !trainerSelect.value) {
                // Prevent the form from submitting
                event.preventDefault();
                // Show the custom modal
                noTrainerModal.classList.remove('hidden');
            }
        });

        // Add event listener to the modal's OK button to hide it
        modalOkBtn.addEventListener('click', function() {
            noTrainerModal.classList.add('hidden');
        });
    </script>

</body>
</html>
<?php
$conn->close();
?>
