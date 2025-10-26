<?php
// --- login_handler.php (with debugging and styled errors) ---

// **** START OF DEBUGGING CODE ****
// These lines will display any PHP errors on the screen.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// **** END OF DEBUGGING CODE ****


// This starts a session, which is how we keep a user logged in across pages.
session_start();

// --- 1. Database Connection ---
$db_host = 'localhost';
$db_user = 'root'; // Default XAMPP username
$db_pass = '';     // Default XAMPP password is blank
$db_name = 'fitness_center_db'; // The database we created earlier

// Create a connection to the database
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check if the connection failed
if ($conn->connect_error) {
    // If it fails, stop the script and show an error.
    die("Connection failed: " . $conn->connect_error);
}


// --- 2. Get Data From the HTML Form ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // --- 3. Prepare and Execute the SQL Query ---
    
    // Prepare a statement to prevent SQL injection.
    $stmt = $conn->prepare("SELECT user_id, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // User found in the 'users' table
        $stmt->bind_result($id, $hashed_password, $role);
        $stmt->fetch();

        if ($password === $hashed_password) { // This is a simplified check
            // Login successful
            $_SESSION['user_id'] = $id;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;

            // Redirect to a dashboard page
            header("Location: dashboard.php");
            exit();
        } else {
            // Incorrect password
            echo "
            <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Login Failed</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body{font-family:'Inter',sans-serif;background-image:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?q=80&w=1975&auto=format&fit=crop');background-size:cover;background-position:center}.glass-form{background:rgba(255,255,255,0.65);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.3)}</style></head><body class='bg-gray-900'><div class='flex items-center justify-center min-h-screen'><div class='w-full max-w-md p-8 space-y-6 text-center glass-form rounded-xl shadow-2xl'><h1 class='text-3xl font-bold text-red-600'>Login Failed</h1><p class='mt-2 text-gray-700'>The password you entered is incorrect.</p><a href='index.html' class='mt-6 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded-md hover:bg-indigo-700'>Try Again</a></div></div></body></html>
            ";
        }
    } else {
        // If not found in users, check trainers
        $stmt->close(); // Close the previous statement before creating a new one
        $stmt = $conn->prepare("SELECT trainer_id, password_hash FROM trainers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hashed_password);
            $stmt->fetch();

            if ($password === $hashed_password) { // Simplified check
                // Login successful for trainer
                $_SESSION['user_id'] = $id;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = 'TRAINER';

                header("Location: dashboard.php");
                exit();
            } else {
                 // Incorrect password for trainer
                echo "
                <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Login Failed</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body{font-family:'Inter',sans-serif;background-image:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?q=80&w=1975&auto=format&fit=crop');background-size:cover;background-position:center}.glass-form{background:rgba(255,255,255,0.65);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.3)}</style></head><body class='bg-gray-900'><div class='flex items-center justify-center min-h-screen'><div class='w-full max-w-md p-8 space-y-6 text-center glass-form rounded-xl shadow-2xl'><h1 class='text-3xl font-bold text-red-600'>Login Failed</h1><p class='mt-2 text-gray-700'>The password you entered is incorrect.</p><a href='index.html' class='mt-6 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded-md hover:bg-indigo-700'>Try Again</a></div></div></body></html>
                ";
            }
        } else {
            // No user or trainer found with that email
            echo "
            <!DOCTYPE html><html lang='en'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>Account Not Found</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body{font-family:'Inter',sans-serif;background-image:url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?q=80&w=1975&auto=format&fit=crop');background-size:cover;background-position:center}.glass-form{background:rgba(255,255,255,0.65);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,0.3)}</style></head><body class='bg-gray-900'><div class='flex items-center justify-center min-h-screen'><div class='w-full max-w-md p-8 space-y-6 text-center glass-form rounded-xl shadow-2xl'><h1 class='text-3xl font-bold text-red-600'>Account Not Found</h1><p class='mt-2 text-gray-700'>No account was found with that email address.</p><p class='mt-4 text-gray-600'>Please <a href='register.html' class='font-semibold text-indigo-600 hover:underline'>sign up for a new account</a> or try a different email.</p><a href='index.html' class='mt-6 inline-block bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-md hover:bg-gray-300'>Back to Login</a></div></div></body></html>
            ";
        }
    }

    $stmt->close();
}

$conn->close();

?>
