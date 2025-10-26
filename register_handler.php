<?php
// --- register_handler.php (with styled success message) ---

// --- 1. Database Connection ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'fitness_center_db';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 2. Get Data From the HTML Form ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // In a real app, you MUST hash this!

    // For this project, we'll store the password as plain text to keep it simple.
    $password_hash = $password; 

    // All new signups are regular 'USER's by default.
    $role = 'USER';

    // --- 3. Prepare and Execute the INSERT Statement ---

    // First, check if the email already exists to avoid duplicates
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Email already exists - Styled error message
        echo "<html><head><title>Registration Failed</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body { font-family: 'Inter', sans-serif; }</style></head><body class='bg-gray-100 flex items-center justify-center h-screen'>";
        echo "<div class='text-center bg-white p-10 rounded-lg shadow-lg'>";
        echo "<h1 class='text-2xl font-bold text-red-600'>Registration Failed</h1>";
        echo "<p class='text-gray-700 mt-2'>An account with this email address already exists.</p>";
        echo "<a href='index.html' class='mt-6 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700'>Login Here</a>";
        echo "</div></body></html>";
    } else {
        // Email is unique, proceed with insertion
        $stmt->close(); // Close the previous statement

        // The '?' are placeholders for our data.
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        
        // 'sssss' means we are binding 5 string parameters.
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $password_hash, $role);

        // Execute the query
        if ($stmt->execute()) {
            // If insertion is successful - Styled success message
            echo "<html><head><title>Registration Successful</title><script src='https://cdn.tailwindcss.com'></script><link href='https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap' rel='stylesheet'><style>body { font-family: 'Inter', sans-serif; }</style></head><body class='bg-gray-100 flex items-center justify-center h-screen'>";
            echo "<div class='text-center bg-white p-10 rounded-lg shadow-lg'>";
            echo "<h1 class='text-2xl font-bold text-green-600'>Registration Successful!</h1>";
            echo "<p class='text-gray-700 mt-2'>Your account has been created.</p>";
            echo "<a href='index.html' class='mt-6 inline-block bg-indigo-600 text-white font-bold py-2 px-4 rounded hover:bg-indigo-700'>Click Here to Login</a>";
            echo "</div></body></html>";
        } else {
            // If there was an error with the insertion
            echo "Error: " . $stmt->error;
        }
    }

    // Close the statement and the connection
    $stmt->close();
    $conn->close();
}
?>
