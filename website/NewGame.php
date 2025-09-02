<?php

// Declares & shuffles a fresh deck of 52 cards
function shuffleDeck()
{
    $newDeck = array('AC', '2C', '3C', '4C', '5C', '6C', '7C', '8C', '9C', '10C', 'JC', 'QC', 'KC',
        'AD', '2D', '3D', '4D', '5D', '6D', '7D', '8D', '9D', '10D', 'JD', 'QD', 'KD',
        'AH', '2H', '3H', '4H', '5H', '6H', '7H', '8H', '9H', '10H', 'JH', 'QH', 'KH',
        'AS', '2S', '3S', '4S', '5S', '6S', '7S', '8S', '9S', '10S', 'JS', 'QS', 'KS',);
    shuffle($newDeck);
    return $newDeck;
}

// Removes a card from the deck and adds it to a hand
function deal($hand) {
    $hand[] = array_pop($_SESSION["deck"]);
    return $hand;
}

// Calculate the value of a hand
// Takes an array and returns an integer
function handValue1($hand)
{
    $value = 0;
    $aces = 0;

    foreach ($hand as $card) {
        $card_value = substr($card, 0, -1);

        switch ($card_value) {
            case '2':
                $value += 2;
                break;
            case '3':
                $value += 3;
                break;
            case '4':
                $value += 4;
                break;
            case '5':
                $value += 5;
                break;
            case '6':
                $value += 6;
                break;
            case '7':
                $value += 7;
                break;
            case '8':
                $value += 8;
                break;
            case '9':
                $value += 9;
                break;
            case '10':
                $value += 10;
                break;
            case 'J':
            case 'Q':
            case 'K':
                $value += 10;
                break;
            case 'A':
                $aces++;
                $value += 11;
                break;
        }
    }
    while ($value > 21 && $aces > 0) {
        $value -= 10;
        $aces--;
    }
    return $value;
}


// Update the game's hands & deck as JSON strings in the SQL database
function sendGameData1($deck, $dealer, $hand1, $split1)
{
    $servername = "localhost";
    $username = "drcollin";
    $password = "50493476";
    $dbname = "cse442_2024_fall_team_ag_db";
    // Calculate the value of the hands being submitted
    $dealerValue = handValue1($dealer);
    $hand1Value = handValue1($hand1);
    $split1Value = handValue1($split1);
    // Encode the deck and hands in JSON strings
    $deck_encoded = json_encode($deck);
    $dealer_encoded = json_encode($dealer);
    $hand1_encoded = json_encode($hand1);
    $split1_encoded = json_encode($split1);
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
        exit();
    }

    // Update the game info with the player's & dealer's hands, their values,
    // and the current remaining deck
    $query = "UPDATE games SET 
                     deckRemaining = ?, 
                     dealer = ?, dealerValue = ?, 
                     hand1 = ?, hand1Value = ?, 
                     split1 = ?, split1Value = ? 
                 WHERE gameId = ? AND player1 = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssisisiss",
        $deck_encoded,
        $dealer_encoded, $dealerValue,
        $hand1_encoded, $hand1Value,
        $split1_encoded, $split1Value,
        $_SESSION['gameId'], $_COOKIE['userId']);
    $stmt->execute();
    $stmt->close();
}


// Create & initialize row in "games" for storing game info
function initializeGameSQL1()
{
    $servername = "localhost";
    $username = "drcollin";
    $password = "50493476";
    $dbname = "cse442_2024_fall_team_ag_db";

    $playerId = $_COOKIE['userId'];

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
        exit();
    }

    $query = "INSERT INTO games (player1) VALUES (?)";
    $stmt = $conn->prepare($query);

    if (!$stmt) {
        echo(json_encode(['error' => "Prepare failed: " . $conn->error]));
        exit();
    }

    if (!$stmt->bind_param("s", $playerId)) {
        echo(json_encode(['error' => "Binding parameters failed: " . $stmt->error]));
        exit();
    }

    if (!$stmt->execute()) {
        echo(json_encode(['error' => "Execute failed: " . $stmt->error]));
        exit();
    }

    $gameId = $conn->insert_id;
    setcookie('gameId', $gameId);
    $_SESSION['gameId'] = $gameId;
    $stmt->close();
    $conn->close();
}

function newGame1()
{
    initializeGameSQL1();
    $_SESSION['split_flag'] = false;
    $_SESSION["deck"] = shuffleDeck();
    $_SESSION["dealer"] = array();
    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
    $_SESSION["hand1"] = array();
    $_SESSION["split1"] = array();
    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
    $_SESSION["flag"] = "hand1";
    sendGameData1($_SESSION["deck"], $_SESSION["dealer"], $_SESSION["hand1"], $_SESSION["split1"]);
}

// Double the wager for a Double Down
function doubleWager1()
{
    $servername = "localhost";
    $username = "drcollin";
    $password = "50493476";
    $dbname = "cse442_2024_fall_team_ag_db";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        echo(json_encode(['status' => false, 'error' => "Connection failed: " . $conn->connect_error]));
        exit();
    }

    $query = "SELECT * FROM playersCurrency WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $_COOKIE['userId']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $user_bal = $user['ducatBalance'];
    $stmt->close();

    $query = "SELECT * FROM games WHERE gameId = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $_SESSION['gameId']);
    $stmt->execute();
    $result = $stmt->get_result();
    $game = $result->fetch_assoc();
    $wager = 0;
    if ($game['wager1'] != null) {
        $wager = $game['wager1'];
    }

    if ($user_bal < $wager) {
        echo json_encode(['status' => false, 'error' => "You don't have enough Ducats to do that!"]);
        return;
    }

    $query = "UPDATE playersCurrency SET ducatBalance = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $newBal = $user_bal - $game['wager1'];
    $stmt->bind_param("ii", $newBal, $_COOKIE['userId']);
    $stmt->execute();
    $stmt->close();

    $newWager = $wager ? $wager * 2 : 0;

    $query = "UPDATE games SET wager1 = ? WHERE gameId = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $newWager, $_SESSION['gameId']);
    $stmt->execute();
    $stmt->close();
}

function hit1()
{
    // Don't deal to a hand which has more than 21
    $hand = $_SESSION["flag"];

    // Deal a card to the current hand and check to see if the new hand busts (over 21)
    $_SESSION[$hand] = deal($_SESSION[$hand]);
    $handVal = handValue1($_SESSION[$hand]);
    sendGameData1($_SESSION["deck"], $_SESSION["dealer"], $_SESSION["hand1"], $_SESSION["split1"]);
    if ($handVal >= 22) {
        stands();
    }
}

function doubleDown1()
{
    $handVal = handValue1($_SESSION[$_SESSION["flag"]]);
    if (($handVal < 9) || ($handVal > 11)) {
        print("Error: Hand's value should be 9, 10, or 11 to double down.");
        return;
    }
    hit1();
    doubleWager1();
    stands();
    sendGameData1($_SESSION["deck"], $_SESSION["dealer"], $_SESSION["hand1"], $_SESSION["split1"]);
}


// Redundant features below

//// Calculate the value of a hand
//// Takes an array and returns an integer
//function handValue($hand) {
//    $value = 0;
//    if (sizeof($hand) < 2) {
//        return $value;
//    }
//    foreach ($hand as $card) {
//        $cardRank =substr($card, 0, 1);
//        switch ($cardRank) {
//            case '2':
//                $value += 2;
//                break;
//            case '3':
//                $value += 3;
//                break;
//            case '4':
//                $value += 4;
//                break;
//            case '5':
//                $value += 5;
//                break;
//            case '6':
//                $value += 6;
//                break;
//            case '7':
//                $value += 7;
//                break;
//            case '8':
//                $value += 8;
//                break;
//            case '9':
//                $value += 9;
//                break;
//            // Handles 10s and face cards, all of which have the same value
//            case '0':
//            case 'J' :
//            case 'Q' :
//            case 'K':
//                $value += 10;
//                break;
//            // Handles Aces - if adding 11 points would make the hand bust, add 1 instead
//            case 'A':
//                if ($value >= 11) {
//                    $value += 1;
//                } else {
//                    $value += 11;
//                }
//                break;
//        }
//    }
//    return $value;
//}
//
//// Update the game's hands & deck as JSON strings in the SQL database
//function sendHandData() {
//    $servername = "localhost";
//    $username = "drcollin";
//    $password = "50493476";
//    $dbname = "cse442_2024_fall_team_ag_db";
//
//    // Calculate the value of the hands being submitted
//    $dealerValue = handValue($_SESSION["dealer"]);
//    $hand1Value = handValue($_SESSION["hand1"]);
//    $split1Value = handValue($_SESSION["split1"]);
//
//    // Encode the deck and hands in JSON strings
//    $deck_encoded = json_encode($_SESSION["deck"]);
//    $dealer_encoded = json_encode($_SESSION["dealer"]);
//    $hand1_encoded = json_encode($_SESSION["hand1"]);
//    $split1_encoded = json_encode($_SESSION["split1"]);
//
//    // Create connection
//    $conn = new mysqli($servername, $username, $password, $dbname);
//
//    // Check connection
//    if ($conn->connect_error) {
//        echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
//        exit();
//    }
//
//    // Update the game info with the player's & dealer's hands, their values,
//    // and the current remaining deck
//    $query = "UPDATE games SET
//                 deckRemaining = ?,
//                 dealer = ?, dealerValue = ?,
//                 hand1 = ?, hand1Value = ?,
//                 split1 = ?, split1Value = ?
//             WHERE gameId = ? AND player1 = ?";
//    $stmt = $conn->prepare($query);
//    $stmt->bind_param("ssisisiis",
//        $deck_encoded,
//        $dealer_encoded, $dealerValue,
//        $hand1_encoded, $hand1Value,
//        $split1_encoded, $split1Value,
//        $_COOKIE['gameId'], $_COOKIE['userId']);
//    $stmt->execute();
//    $stmt->close();
//}
//
//// Create & initialize row in "games" for storing game info
//// This function is made redundant by a function in checking_bet.php
//function initializeGameSQL() {
//    $servername = "localhost";
//    $username = "drcollin";
//    $password = "50493476";
//    $dbname = "cse442_2024_fall_team_ag_db";
//
//    // Retrieve the logged in user's userId from the cookie saved upon login.
//    $playerId = $_COOKIE['userId'];
//
//    // Create connection
//    $conn = new mysqli($servername, $username, $password, $dbname);
//
//    // Check connection
//    if ($conn->connect_error) {
//        echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
//        exit();
//    }
//
//    // Add a new row to the 'games' table for the current game
//    $query = "INSERT INTO games (player1) VALUES ($playerId)";
//    $stmt = $conn->prepare($query);
//    $stmt->execute();
//    // Retrieve the game's info & save a cookie with the current game's ID
////    $result = $stmt->get_result();
//    $gameId = $conn->insert_id;
//    setCookie('gameId', $gameId);
//    $stmt->close();
//}
//
//// Double the wager for a Double Down
//function doubleWager() {
//    $servername = "localhost";
//    $username = "drcollin";
//    $password = "50493476";
//    $dbname = "cse442_2024_fall_team_ag_db";
//
//    // Create connection
//    $conn = new mysqli($servername, $username, $password, $dbname);
//
//    // Check connection
//    if ($conn->connect_error) {
//        echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
//        exit();
//    }
//
//    // Get the wager for the current game and double it
//    $query = "SELECT * FROM games WHERE gameId = ?";
//    $stmt = $conn->prepare($query);
//    $stmt->bind_param("i",  $gameId);
//    $stmt->execute();
//    $result = $stmt->get_result();
//    $game = $result->fetch_assoc();
//    $newWager = $game['wager1'] * 2;
//
//    // Submit the new wager
//    $query = "UPDATE games SET wager1 = ?";
//    $stmt = $conn->prepare($query);
//    $stmt->bind_param("i", $newWager);
//    $stmt->execute();
//    $stmt->close();
//}
//
//function hit(){
//    // Don't deal to a hand which has more than 21
//    $handVal = handValue($_SESSION[$_SESSION["flag"]]);
//    if ($handVal >= 22) {
//        print "Error: Hand's value is more than 21. Value is: " . $handVal . "<br>";
//        return;
//    }
//    // Deal a card to the current hand and check to see if the new hand busts (over 21)
//    $_SESSION[$_SESSION["flag"]] = deal($_SESSION[$_SESSION["flag"]]);
//    $newHandVal = handValue($_SESSION[$_SESSION["flag"]]);
//    if ($newHandVal >= 22) {
//        bust();
//    }
//    sendHandData();
//}
//
//function doubleDown() {
//    $handVal = handValue($_SESSION[$_SESSION["flag"]]);
//    if (($handVal < 9) || ($handVal > 11)) {
//        print("Error: Hand's value should be 9, 10, or 11 to double down.");
//        return;
//    }
//    hit();
//    doubleWager();
//    stand();
//    sendHandData();
//}
//
//function newGame() {
//    session_start();
////    initializeGameSQL();
//    $_SESSION["deck"] = shuffleDeck();
//    $_SESSION["dealer"] = array();
//    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
//    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
//    $_SESSION["hand1"] = array();
//    $_SESSION["split1"] = array();
//    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
//    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
//    $_SESSION["flag"] = "hand1";
//    sendHandData();
//}
//
//// Test script and functions below:
//function printTestOutput() {
//    print "Dealer's hand value: " . strval(handValue($_SESSION["dealer"])) . "<br>";
//    var_dump($_SESSION["dealer"]);
//    $strDealer = $_SESSION["dealer"];
//    print "<br>" . json_encode($strDealer);
//    print "<br> Player's hand value: " . strval(handValue($_SESSION["hand1"])) . "<br>";
//    var_dump($_SESSION["hand1"]);
//    $strHand1 = $_SESSION["hand1"];
//    print "<br>" . json_encode($strHand1);
//    print "<br> Player's split hand value: " . strval(handValue($_SESSION["split1"])) . "<br>";
//    var_dump($_SESSION["split1"]);
//    print "<br> Deck remaining: <br>";
//    var_dump($_SESSION["deck"]);
//}
//
//function testHit() {
//    newGame();
//    hit();
//    hit();
//    stand();
//    printTestOutput();
//}
//
//function testDoubleDown() {
//    session_start();
//    $_SESSION["deck"] = array('AC', '2C', '3C', '4C', '5C', '7C', '8C', '9C', '0C', 'QC', 'KC',
//        'AD', '2D', '3D', '4D', '5D', '6D', '7D', '8D', '9D', '0D', 'JD', 'QD', 'KD',
//        'AH', '2H', '3H', '4H', '6H', '7H', '8H', '0H', 'JH', 'QH', 'KH',
//        'AS', '2S', '3S', '4S', '5S', '6S', '7S', '8S', '9S', '0S', 'JS', 'QS', 'KS', '5H', '6C', '9H', 'JC',);
//    $_SESSION["dealer"] = array();
//    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
//    $_SESSION["dealer"] = deal($_SESSION["dealer"]);
//    $_SESSION["hand1"] = array();
//    $_SESSION["split1"] = array();
//    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
//    $_SESSION["hand1"] = deal($_SESSION["hand1"]);
//    $_SESSION["flag"] = "hand1";
//    doubleDown();
//    printTestOutput();
//}
//
//function testDDFail() {
//    newGame();
//    doubleDown();
//    printTestOutput();
//}
//
////testHit();
////testDoubleDown();
////testDDFail
?>