<?php
session_start();
$servername = "localhost";
$username = "drcollin";
$password = "50493476";
$dbname = "cse442_2024_fall_team_ag_db";

// Retrieve the logged in user's userId from the session saved upon login.
$userId = $_SESSION['user_id'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
    exit();
}

// echo "Connected successfully";

// Get the JSON input
$input = json_decode(file_get_contents("php://input"), true);

// Update username if provided
if ($input['username'] !== null) {
    $username = $input['username'];
    $nameQuery = "UPDATE users SET username = ? WHERE id = ?";
    $stmt = $conn->prepare($nameQuery);
    $stmt->bind_param("si", $username, $userId);
    $stmt->execute();
}

// Update password if provided
if ($input['password'] !== null) {
    $password = password_hash($input['password'], PASSWORD_DEFAULT);
    $passQuery = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($passQuery);
    $stmt->bind_param("si", $password, $userId);
    $stmt->execute();
}

// Update profile picture if provided
if ($input['profilePic'] !== null) {
    $profilePic = $input['profilePic'];
    $picQuery = "UPDATE users SET profilePic = ? WHERE id = ?";
    $stmt = $conn->prepare($picQuery);
    $stmt->bind_param("si", $profilePic, $userId);
    $stmt->execute();
}

echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully']);

$stmt->close();
$conn->close();
exit();
//header('Location: Profile.html')
?>