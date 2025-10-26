<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'TRAINER') {
    header("Location: ../index.html");
    exit();
}
$trainer_id = $_SESSION['user_id'];

// --- Function to display a styled message ---
function showMessage($title, $message, $isSuccess = true) {
    $titleColor = $isSuccess ? 'text-green-600' : 'text-red-600';
    $buttonColor = $isSuccess ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-gray-600 hover:bg-gray-700';
    
    echo "
    <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Upload Status</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body{font-family:'Inter',sans-serif;}</style></head><body class='bg-gray-100 flex items-center justify-center h-screen'>
        <div class='text-center bg-white p-10 rounded-lg shadow-xl'>
            <h1 class='text-2xl font-bold {$titleColor}'>{$title}</h1>
            <p class='text-gray-700 mt-2'>{$message}</p>
            <a href='trainer_profile.php' class='mt-6 inline-block {$buttonColor} text-white font-bold py-2 px-4 rounded-md transition-colors'>Back to Profile</a>
        </div>
    </body></html>
    ";
    exit();
}

// --- File Upload Logic ---
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    
    $target_dir = "../uploads/"; 
    
    if (!file_exists($target_dir)) {
        if (!mkdir($target_dir, 0777, true)) {
            showMessage('Upload Failed', 'Error: Could not create the uploads directory.', false);
        }
    }
    
    $file_extension = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . "trainer_" . $trainer_id . "_" . time() . "." . $file_extension;
    $db_path = "uploads/trainer_" . $trainer_id . "_" . time() . "." . $file_extension;

    $allowed_types = ['jpg', 'png', 'jpeg', 'gif', 'webp'];
    if (!in_array($file_extension, $allowed_types)) {
        showMessage('Upload Failed', 'Sorry, only JPG, JPEG, PNG, WEBP & GIF files are allowed.', false);
    }

    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
        $db_host = 'localhost';
        $db_user = 'root';
        $db_pass = '';
        $db_name = 'fitness_center_db';
        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

        if ($conn->connect_error) {
            showMessage('Database Error', 'Connection failed: ' . $conn->connect_error, false);
        }

        $stmt = $conn->prepare("UPDATE trainers SET profile_picture_url = ? WHERE trainer_id = ?");
        $stmt->bind_param("si", $db_path, $trainer_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            showMessage('Success!', 'Your profile picture has been updated.');
        } else {
            showMessage('Database Error', 'Could not update your profile picture in the database.', false);
        }
    } else {
        showMessage('Upload Failed', 'Sorry, there was an error moving your file.', false);
    }
} else {
    showMessage('Upload Failed', 'No file was uploaded or an error occurred.', false);
}
?>
