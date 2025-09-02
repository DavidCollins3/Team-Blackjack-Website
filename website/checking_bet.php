<?php
// Set the JSON header
header('Content-Type: application/json');

// Database connection details
$host = "localhost";
$user = "an77";
$pass = "50456523";
$db = "cse442_2024_fall_team_ag_db";

// Start session and retrieve playerId from session or cookie
session_start();
$playerId = $_SESSION['userId'] ?? $_COOKIE['userId'] ?? null;

if (!$playerId) {
    echo json_encode(["error" => "Player not found"]);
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

// Retrieve wager amount from the JSON data
$wager1 = $data['wager1'];
$gameId = $_COOKIE['gameId'] ?? null;  // Check for gameId in the cookie

// Only create a new game if gameId is not set
if (!$gameId) {
    // Insert a new row in the games table
    $newGameQuery = "INSERT INTO games (player1, wager1) VALUES (?, 0)";
    $stmt = $conn->prepare($newGameQuery);
    $stmt->bind_param("i", $playerId);

    if ($stmt->execute()) {
        $gameId = $conn->insert_id;  // Get the new game ID
        setcookie("gameId", $gameId, time() + (86400 * 30), "/");  // Set gameId cookie for future requests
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
