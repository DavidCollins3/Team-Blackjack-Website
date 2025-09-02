<?php

//base
function checkGameOutcome($gameId) {
    $servername = "localhost";
    $username = "rchan34";
    $password = "50403824";  
    $dbname = "cse442_2024_fall_team_ag_db";  

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // getting information from table games
    $sql = "SELECT player1, hand1Value, split1Value, dealerValue FROM games WHERE gameId = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo "Error preparing query: " . $conn->error;
        $conn->close();
        return;
    }

    $stmt->bind_param("i", $gameId);
    $stmt->execute();
    $stmt->bind_result($playerId, $hand1Value, $split1Value, $dealerValue);
    $stmt->fetch();
    $stmt->close();

    if ($hand1Value === null || $dealerValue === null) {
        echo "Error: Game data not found";
        $conn->close();
        return null;
    }

    // outcome for the main hand
    $mainResult = null;
    if ($hand1Value > 21) {
        $mainResult = "loss"; 
    } elseif ($dealerValue > 21 || $hand1Value > $dealerValue) {
        $mainResult = "win";  
    } elseif ($hand1Value < $dealerValue) {
        $mainResult = "loss"; 
    } else {
        $mainResult = "tie";  
    }

    // outcome for the split hand
    $splitResult = null;
    if (!is_null($split1Value) && $split1Value > 0) {
        if ($split1Value > 21) {
            $splitResult = "loss"; 
        } elseif ($dealerValue > 21 || $split1Value > $dealerValue) {
            $splitResult = "win"; 
        } elseif ($split1Value < $dealerValue) {
            $splitResult = "loss"; 
        } else {
            $splitResult = "tie"; 
        }
    }

    // Debugging output for outcomes
     echo "Hand1 Outcome: " . $mainResult . "<br>";
     echo "Split1 Outcome: " . ($splitResult ? $splitResult : "No Split1") . "<br>";

    $conn->close();

    return array('mainResult' => $mainResult, 'splitResult' => $splitResult, 'playerId' => $playerId);
}


if (isset($_GET['gameId'])) {
    $gameId = intval($_GET['gameId']);
    $gameOutcome = checkGameOutcome($gameId);

    if ($gameOutcome) {
        $overallResult = "";
        $handMessage = "";
        $splitMessage = "";

        // handling hand result
        if ($gameOutcome['mainResult'] === "win") {
            $handMessage = "Hand: You Win!!";
        } elseif ($gameOutcome['mainResult'] === "loss") {
            $handMessage = "Hand: You Lost!!";
        } else {
            $handMessage = "Hand: Tie!!";
        }

        // handling split result
        if ($gameOutcome['splitResult']) {
            if ($gameOutcome['splitResult'] === "win") {
                $splitMessage = "Split: You Win!!";
            } elseif ($gameOutcome['splitResult'] === "loss") {
                $splitMessage = "Split: You Lost!!";
            } else {
                $splitMessage = "Split: Tie!!";
            }
        }

        // determining tie scenarios
        if (
            ($gameOutcome['mainResult'] === "win" && $gameOutcome['splitResult'] === "loss") || 
            ($gameOutcome['mainResult'] === "loss" && $gameOutcome['splitResult'] === "win")
        ) {
            // if hand and split result are mixed (one win, one loss) == TIE
            $overallResult = "Tie!!";
        } else {
            $overallResult = $gameOutcome['mainResult'] === "win" ? "You Win!!" : ($gameOutcome['mainResult'] === "loss" ? "You Lost!!" : "Tie!!");
        }

        if ($overallResult === "Tie!!" && ($handMessage !== "Hand: Tie!!" || $splitMessage !== "Split: Tie!!")) {
            echo "$overallResult ($handMessage, $splitMessage)";
        } else {
            if ($splitMessage !== "") {
                echo "$overallResult ($handMessage, $splitMessage)";
            } else {
                echo "$overallResult ($handMessage)";
            }
        }

        echo "<br>UserID: " . $gameOutcome['playerId'];
    }
} else {
    //echo "No gameId provided.";
}
?>