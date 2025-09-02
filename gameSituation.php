<?php

require ('NewGame.php');
//require ('checkGameStatus.php');
//require ('updateGameStatus.php');

//session_start(); 

$host = "localhost";
$username = "rchan34";
$password = "50403824";
$db = "cse442_2024_fall_team_ag_db";

$connection = mysqli_connect($host, $username, $password, $db);
if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}

function splitHand() {
    //echo "splitHand function called.<br>";
    //error_log("splitHand function called.");

    doubleWager1();

    if (isset($_SESSION['invalid_move'])) {
        return; 
    }

    // Check if hand1 exists and contains exactly two cards
    if (!isset($_SESSION['hand1']) || count($_SESSION['hand1']) !== 2) {
        //echo "Cannot split - hand does not have exactly two cards.<br>";
        //error_log("Cannot split - hand does not have exactly two cards.");
        return;
    }

    // Extract the values of the two cards in hand1
    $firstCard = $_SESSION['hand1'][0];
    $secondCard = $_SESSION['hand1'][1];

    // Check if both cards have the same value (e.g., '10' and '10' or 'K' and 'K')
    $firstCardValue = substr($firstCard, 0, -1);
    $secondCardValue = substr($secondCard, 0, -1);

    // Convert face cards (J, Q, K) to '10' for matching purposes
    $firstCardValue = ($firstCardValue == 'J' || $firstCardValue == 'Q' || $firstCardValue == 'K') ? '10' : $firstCardValue;
    $secondCardValue = ($secondCardValue == 'J' || $secondCardValue == 'Q' || $secondCardValue == 'K') ? '10' : $secondCardValue;

    // If the values don't match, return an error message
    if ($firstCardValue !== $secondCardValue) {
        //echo "Cannot split - cards do not have the same value.<br>";
        //error_log("Cannot split - cards do not have the same value.");
        return;
    }

    // Check if there are enough cards in the deck to continue
    if (count($_SESSION["deck"]) < 2) {
        //echo "Not enough cards in the deck to split.<br>";
        //error_log("Not enough cards in the deck to split.");
        return;
    }

    // Split hand1 into hand1 and split1
    $_SESSION['split1'] = [$secondCard, array_pop($_SESSION["deck"])];
    $_SESSION['hand1'] = [$firstCard, array_pop($_SESSION["deck"])]; 


    // Set the flag to indicate that we are currently on hand1
    $_SESSION['flag'] = 'hand1';
    $_SESSION['split_flag'] = true;

    // Update game data in the database
    sendGameData1($_SESSION["deck"], $_SESSION["dealer"], $_SESSION["hand1"], $_SESSION["split1"]);

    // Confirm split completed
    //echo "Split successful, attempting to update database.<br>";
}


function stands() {
    global $connection;

    $hand = $_SESSION['flag'];

    // Check that hand1 and split1 are initialized properly
    if (!isset($_SESSION['hand1'])) {
        $_SESSION['hand1'] = [];
    }
    if (!isset($_SESSION['split1'])) {
        $_SESSION['split1'] = [];
    }

    // Update the database to reflect that the player has stood on the current hand
    if ($hand === 'hand1') {
        $stmt = $connection->prepare("UPDATE games SET Hand1_Stood = 1 WHERE gameId = ? AND player1 = ?");
        $stmt->bind_param("is", $_SESSION['gameId'], $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();

        // If player has a split hand, update the flag to act on it next
        if (!empty($_SESSION['split1'])) {
            $_SESSION['flag'] = 'split1';
        } else {
            $_SESSION['flag'] = 'dealer';
            dealerTurn();
        }
    } else if ($hand === 'split1') {
        $_SESSION['flag'] = 'dealer';
        dealerTurn();
    }

    // Send updated game data to the database
    sendGameData1($_SESSION["deck"], $_SESSION["dealer"], $_SESSION["hand1"], $_SESSION["split1"]);

    // Force session write to save changes across requests
    session_write_close();
}

function dealerTurn() {
    global $connection;

    // Dealer draws cards until reaching at least 17
    while (handValue1($_SESSION['dealer']) < 17) {
        $_SESSION['dealer'] = deal1($_SESSION['dealer']);
    }

    // Check for valid dealer hand
    if (empty($_SESSION['dealer'])) {
        echo "Error: Dealer's hand is empty.";
        return;
    }

    $dealerValue = handValue1($_SESSION['dealer']);
    if ($dealerValue === null) {
        echo "Error: Unable to calculate dealer's hand value.";
        return;
    }

    // Determine the results for hand1 and split1
    $hand1Result = determineOutcome($_SESSION['hand1'], $dealerValue);
    $split1Result = !empty($_SESSION['split1']) ? determineOutcome($_SESSION['split1'], $dealerValue) : null;

    // Encode dealer's hand and update in the database
    $dealerJson = json_encode($_SESSION['dealer']);
    if ($dealerJson === false) {
        echo "Error: JSON encoding failed for dealer's hand.";
        return;
    }

    $stmt = $connection->prepare("UPDATE games SET dealer = ?, dealerValue = ? WHERE gameId = ? AND player1 = ?");
    if ($stmt) {
        $stmt->bind_param("sisi", $dealerJson, $dealerValue, $_SESSION['gameId'], $_SESSION['user_id']);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "SQL preparation error: " . $connection->error;
        return;
    }

    // Update game outcome
    $stmt = $connection->prepare("UPDATE games SET hand1Result = ?, split1Result = ? WHERE gameId = ? AND player1 = ?");
    $stmt->bind_param("ssis", $hand1Result, $split1Result, $_SESSION['gameId'], $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    // Update player record based on game outcome
    updatePlayerRecord1($_SESSION['user_id'], $hand1Result, $split1Result);

    // Force session write to ensure data persistence
    session_write_close();
}


//final/edited from checkGameStatus.php
function determineOutcome($playerHand, $dealerValue) {
    $playerValue = handValue1($playerHand);

    if ($playerValue > 21) {
        return 'loss'; // Player busts
    } elseif ($dealerValue > 21) {
        return 'win'; // Dealer busts
    } elseif ($playerValue > $dealerValue) {
        return 'win'; // Player wins
    } elseif ($playerValue < $dealerValue) {
        return 'loss'; // Dealer wins
    } else {
        return 'tie'; // It's a tie
    }
}

function checkGameOutcome1($gameId) {
    global $connection;  // Ensure access to the database connection

    $sql = "SELECT player1, hand1Value, split1Value, dealerValue FROM games WHERE gameId = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $gameId);
    $stmt->execute();
    $stmt->bind_result($playerId, $hand1Value, $split1Value, $dealerValue);
    $stmt->fetch();
    $stmt->close();

    // Determine outcomes
    $mainResult = determineOutcome($hand1Value, $dealerValue);
    $splitResult = !is_null($split1Value) && $split1Value > 0 ? determineOutcome($split1Value, $dealerValue) : null;

    return array('mainResult' => $mainResult, 'splitResult' => $splitResult, 'playerId' => $playerId);
}

//final/edited from updateGameStatus.php for wager1 has already been deducted when game starts
function updatePlayerRecord1($playerId, $mainResult, $splitResult = null) {
    global $connection;  // Ensure access to the database connection

    // Increment counters for wins and losses
    $incrementWins = 0;
    $incrementLosses = 0;
    $newBalance = 0;

    $sql = "SELECT wager1 FROM games WHERE gameId = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $_SESSION['gameId']);
    $stmt->execute();
    $stmt->bind_result($wager1);
    $stmt->fetch();
    $stmt->close();

    if ($mainResult === "win") {
        $incrementWins++;
        // $newBalance += $wager12;
    } elseif ($mainResult === "loss") {
        $incrementLosses++;
        //$newBalance -= $wager1;
    }

    if ($splitResult) {
        if ($splitResult === "win") {
            $incrementWins++;
            //$newBalance += $wager12;
        } elseif ($splitResult === "loss") {
            $incrementLosses++;
            //$newBalance -= $wager1;
        }
    }

    // SQL update statement
    $sql = "UPDATE record SET wins = wins + ?, losses = losses + ? WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("iii", $incrementWins, $incrementLosses, $playerId);
    $stmt->execute();
    $stmt->close();

    $wins = 0;
    $losses = 0;
    $ties = 0;

    // Count main hand result
    if ($mainResult === "win") {
        $wins++;
    } elseif ($mainResult === "loss") {
        $losses++;
    } elseif ($mainResult === "tie") {
        $ties++;
    }

    // Count split hand result if available
    if ($splitResult) {
        if ($splitResult === "win") {
            $wins++;
        } elseif ($splitResult === "loss") {
            $losses++;
        } elseif ($splitResult === "tie") {
            $ties++;
        }
    }  
    
    //echo "Wins count: " . $wins . "<br>";

    if (!$splitResult) {
        if ($wins === 1){
            $newBalance += 2 * $wager1;
        } elseif ($ties === 1){
            $newBalance += $wager1;
        }
    } else {
        if ($wins === 2){
            $newBalance += 2 * $wager1;
        } 
        if ($ties === 2){
            $newBalance += $wager1;
        }
        if ($losses === 2){
            $newBalance = 0;
        }

        if ($wins === 1){
            if ($losses == 1){
                $newBalance += $wager1;
            } elseif ($ties == 1){
                $newBalance += 1.5 * $wager1;
            }
        }
        if ($losses === 1){
            if ($ties === 1){
                $newBalance += 0.5 * $wager1;
            }
        }
    }

    //echo "New Balance calculated: " . $newBalance . "<br>";

    $sql = "UPDATE playersCurrency SET ducatBalance = ducatBalance + ?, updatedAt = NOW() WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("ii", $newBalance, $playerId);
    $stmt->execute();
    $stmt->close();
    }
?>
