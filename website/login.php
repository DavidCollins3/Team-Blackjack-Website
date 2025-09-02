<?php
// Enable error reporting for debugging (disable in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session to track logged-in users
session_start();

// Database connection settings
$host = 'localhost';
$dbname = 'cse442_2024_fall_team_ag_db';   
$dbuser = 'xvlu';                       
$dbpass = '50406715';                     

try {
    // Connect to the MySQL database using PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $dbuser, $dbpass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if POST data is received (username/email and password)
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $usernameOrEmail = $_POST['username']; // This can be either username or email
        $password = $_POST['password'];

        // Prepare the SQL query to find the user by username or email
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute([
            'username' => $usernameOrEmail,
            'email' => $usernameOrEmail
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if the user exists and verify the password
        if ($user && password_verify($password, $user['password'])) {
            // If the password is correct, start a session and store user info
            $_SESSION['user_id'] = $user['id'];            // Store user ID in session
            $_SESSION['username'] = $user['username'];      // Optional: store username in session
            
            // Optionally, you could also set a cookie (like user ID) here, but it's not required
            //setcookie('userId', $user['id'], time() + (86400 * 30), "/"); // Cookie lasts for 30 days
            
            // Return a success response
            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            // If the credentials are incorrect, return a failure response
            echo json_encode(['success' => false, 'message' => 'Invalid username/email or password']);
        }
    } else {
        // If POST data is missing, return an error response
        echo json_encode(['success' => false, 'message' => 'Username/email and password are required']);
    }
} catch (PDOException $e) {
    // Return a JSON error message in case of database connection issues
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>