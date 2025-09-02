<?php

function updatePlayerRecord($playerId, $mainResult, $splitResult = null) {
    $servername = "localhost";
    $username = "rchan34";  
    $password = "50403824";  
    $dbname = "cse442_2024_fall_team_ag_db"; 

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // counters for wins and losses
    $incrementWins = 0;
    $incrementLosses = 0;

    // handle main hand result
    if ($mainResult === "win") {
        $incrementWins++;
    } elseif ($mainResult === "loss") {
        $incrementLosses++;
    }

    // handle split hand result
    if ($splitResult) {
        if ($splitResult === "win") {
            $incrementWins++;
        } elseif ($splitResult === "loss") {
            $incrementLosses++;
        }
    }

    // SQL update statement
    $sql = "UPDATE record SET wins = wins + ?, losses = losses + ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("iii", $incrementWins, $incrementLosses, $playerId);
        if (!$stmt->execute()) {
            //echo "Error executing update: " . $stmt->error . "<br>";
        } else {
            //echo "Record updated successfully: Wins: $incrementWins, Losses: $incrementLosses<br>";
        }
        $stmt->close();
    } else {
        //echo "Error preparing update query: " . $conn->error . "<br>";
    }

    $conn->close();
}

?>
