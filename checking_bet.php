<?php
// Set the JSON header
header('Content-Type: application/json');

// Database connection details
$host = "localhost";
$user = "an77";
$pass = "50456523";
$db = "cse442_2024_fall_team_ag_db";

// Start session and retrieve playerId from session
session_start();

/*
if (empty($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Verify CSRF token
$data = json_decode(file_get_contents("php://input"), true);
if (empty($data['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $data['csrf_token'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(["error" => "CSRF token mismatch"]);
    exit;
}
*/
// Check for user ID in session (set by login.php)
$playerId = $_SESSION['user_id'] ?? null;

if (!$playerId) {
    echo json_encode(["error" => "User not logged in. Please log in first."]);
    exit;
}

// Create a connection to the database
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// Get the JSON payload from the request
$data = json_decode(file_get_contents("php://input"), true);
$wager1 = $data['wager1'] ?? 0;

// Check for gameId in session (set by gameplay.php)
$gameId = $_SESSION['gameId'] ?? null;

if (!$gameId) {
    // If gameId is not set, attempt to create a new game
    $newGameQuery = "INSERT INTO games (player1, wager1) VALUES (?, 0)";
    $stmt = $conn->prepare($newGameQuery);
    $stmt->bind_param("i", $playerId);

    if ($stmt->execute()) {
        $gameId = $conn->insert_id;  // Get the new game ID
        $_SESSION['gameId'] = $gameId;  // Set gameId in session for future requests

        // Return the new gameId as part of the success message
        echo json_encode([
            "success" => true,
            "gameId" => $gameId,
            "message" => "New game created successfully."
        ]);
    } else {
        echo json_encode(["error" => "Failed to create a new game"]);
        $conn->close();
        exit;
    }
}

// Check the player's balance
$playerQuery = "SELECT ducatBalance FROM playersCurrency WHERE id = ?";
$playerStmt = $conn->prepare($playerQuery);
$playerStmt->bind_param("i", $playerId);
$playerStmt->execute();
$playerResult = $playerStmt->get_result();

if ($playerResult->num_rows > 0) {
    $playerRow = $playerResult->fetch_assoc();
    $currentBalance = $playerRow['ducatBalance'];

    // Validate if the wager is within the player's balance
    if ($wager1 <= $currentBalance && $wager1 > 0) {
        // Bet is valid, update the wager in the games table
        $updateBetQuery = "UPDATE games SET wager1 = ? WHERE gameId = ?";
        $updateStmt = $conn->prepare($updateBetQuery);
        $updateStmt->bind_param("ii", $wager1, $gameId);

        if ($updateStmt->execute()) {
            // Deduct the wager from the player's balance in playersCurrency table
            $newBalance = $currentBalance - $wager1;
            $updatePlayerBalance = "UPDATE playersCurrency SET ducatBalance = ?, updatedAt = NOW() WHERE id = ?";
            $balanceStmt = $conn->prepare($updatePlayerBalance);
            $balanceStmt->bind_param("ii", $newBalance, $playerId);

            if ($balanceStmt->execute()) {
                // Success response
                echo json_encode([
                    "message" => "Bet placed successfully",
                    "newBalance" => $newBalance,
                    "gameId" => $gameId
                ]);
            } else {
                echo json_encode(["error" => "Failed to update player balance"]);
            }
        } else {
            echo json_encode(["error" => "Failed to place bet"]);
        }
    } else {
        // Invalid bet, not enough balance
        echo json_encode(["error" => "You do not have enough ducats to place this bet"]);
    }
} else {
    echo json_encode(["error" => "Player not found"]);
}

// Close the connection
$conn->close();
?>
