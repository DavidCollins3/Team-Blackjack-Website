<?php

function updatePlayerRecord($playerId, $gameId, $mainResult, $splitResult = null) {

    $servername = "localhost";
    $username = "rchan34";
    $password = "50403824";  
    $dbname = "cse442_2024_fall_team_ag_db";  

    $connection = new mysqli($servername, $username, $password, $dbname);

    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    // Initialize win/loss counters and new balance
    $incrementWins = 0;
    $incrementLosses = 0;
    $newBalance = 0;

    // Retrieve wager from the database
    $sql = "SELECT wager1 FROM games WHERE gameId = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $gameId);
    $stmt->execute();
    $stmt->bind_result($wager1);
    $stmt->fetch();
    $stmt->close();

    echo "wager1: $wager1, playerId: $playerId, mainResult: $mainResult, splitResult: $splitResult<br>";

    // Main hand result handling
    if ($mainResult === "win") {
        $incrementWins++;
    } elseif ($mainResult === "loss") {
        $incrementLosses++;
    }

    // Split hand result handling
    if ($splitResult) {
        if ($splitResult === "win") {
            $incrementWins++;
        } elseif ($splitResult === "loss") {
            $incrementLosses++;
        }
    }

    // Update the record table with new win/loss counts
    $sql = "UPDATE record SET wins = wins + ?, losses = losses + ? WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("iii", $incrementWins, $incrementLosses, $playerId);
    if ($stmt->execute()) {
        echo "Record updated!<br>";
    }
    $stmt->close();

    // Count outcomes
    $wins = ($mainResult === "win" ? 1 : 0) + ($splitResult === "win" ? 1 : 0);
    $losses = ($mainResult === "loss" ? 1 : 0) + ($splitResult === "loss" ? 1 : 0);
    $ties = ($mainResult === "tie" ? 1 : 0) + ($splitResult === "tie" ? 1 : 0);

    // Calculate new balance based on outcomes
    if (!$splitResult) { // Single hand outcomes
        if ($wins === 1) {
            $newBalance += $wager1;
        } elseif ($losses === 1) {
            $newBalance -= $wager1;
        }
        // Ties: No change to balance
    } else { // Split hand outcomes
        if ($wins === 2) {
            $newBalance += 2 * $wager1;
        } elseif ($losses === 2) {
            $newBalance -= 2 * $wager1;
        } elseif ($wins === 1 && $losses === 1) {
            // No net adjustment as one win offsets the loss
        } elseif ($wins === 1 && $ties === 1) {
            $newBalance += $wager1;
        } elseif ($losses === 1 && $ties === 1) {
            $newBalance -= $wager1;
        }
        // Both Ties: No change to balance
    }

    // Update player's currency balance in playersCurrency table
    $sql = "UPDATE playersCurrency SET ducatBalance = ducatBalance + ?, updatedAt = NOW() WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ii", $newBalance, $playerId);
    if ($stmt->execute()) {
        echo "Balance updated!<br>";
    }
    $stmt->close();

    // Close the database connection
    $connection->close();
}

// Example usage:
if (isset($_GET['gameId'])) {
    // Retrieve gameId from GET parameter
    $gameId = (int) $_GET['gameId'];

    // Retrieve playerId, mainResult, and splitResult based on gameId from the games table
    $connection = new mysqli("localhost", "rchan34", "50403824", "cse442_2024_fall_team_ag_db");
    if ($connection->connect_error) {
        die("Connection failed: " . $connection->connect_error);
    }

    $sql = "SELECT player1, hand1Result, split1Result FROM games WHERE gameId = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $gameId);
    $stmt->execute();
    $stmt->bind_result($playerId, $mainResult, $splitResult);
    $stmt->fetch();
    $stmt->close();

    // Close the connection after fetching data for use in the function
    $connection->close();

    // Call the update function with gameId as a parameter
    updatePlayerRecord($playerId, $gameId, $mainResult, $splitResult);
} else {
    echo "Error: gameId parameter is missing.<br>";
}

?>
