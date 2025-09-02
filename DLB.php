<?php

session_start();

// Check if the user_id is set in the session
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in.']);
    exit();
}

// Retrieve the user_id from the session
$userId = $_SESSION['user_id'];

// Connect to your database (replace with your connection details)
$host = 'localhost';
$dbname = 'cse442_2024_fall_team_ag_db';
$username = 'xvlu';
$password = '50406715';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Step 1: Check if the user has a record in the logintracker table
$stmt = $pdo->prepare("SELECT last_login FROM logintracker WHERE id = :user_id");
$stmt->bindParam(':user_id', $userId);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    // If a record exists, check when the user last logged in
    $lastLogin = new DateTime($result['last_login']);
    $now = new DateTime();
    $interval = $now->getTimestamp() - $lastLogin->getTimestamp();

    // Check if 24 hours (86400 seconds) have passed
    if ($interval >= 86400) {
        // Step 2: Update the ducatBalance in the playersCurrency table
        $stmt = $pdo->prepare("UPDATE playersCurrency SET ducatBalance = ducatBalance + 250 WHERE id = :user_id");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        // Step 3: Update the last login time in the logintracker table
        $stmt = $pdo->prepare("UPDATE logintracker SET last_login = NOW() WHERE id = :user_id");
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        // Success response
        echo json_encode(['success' => true, 'message' => 'Bonus claimed!']);
    } else {
        // Less than 24 hours since the last login
        echo json_encode(['success' => false, 'message' => 'Bonus not claimable yet. Try again later.']);
    }
} else {
    // If no record exists, insert a new record for the user
    $stmt = $pdo->prepare("INSERT INTO logintracker (id, last_login) VALUES (:user_id, NOW())");
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();

    // Step 2: Update the ducatBalance in the playersCurrency table (since it's their first login)
    $stmt = $pdo->prepare("UPDATE playersCurrency SET ducatBalance = ducatBalance + 250 WHERE id = :user_id");
    $stmt->bindParam(':user_id', $userId);
    $stmt->execute();

    // Success response
    echo json_encode(['success' => true, 'message' => 'Welcome! Bonus claimed for the first login.']);
}
?>