<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('gameSituation.php'); #stand & split



header('Content-Type: application/json');


session_start();
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'];



if ($data['action'] == "hit") {
    hit1();
    respond_game_info_hidden();
}


if ($data['action'] == "stand") {
    if (!$_SESSION["split_flag"] || $data['flag'] == 'Hand 2') {
        stands();
        respond_game_info_revealed();
        return;
    } else {
        stands();
        respond_game_info_hidden();
        return;
        // if ($data['flag'] == 'Hand 2'){
        //     stands();
        //     respond_game_info_revealed();
        //     return;
        // }
    }
}


if ($data['action'] == "split") {
    // $player = $data['user_id'];
    // $gameId = $data['game_id'];

    //user stands and let dealer finish its hand, then compute the result

    // $_SESSION["player_hand1"] = [$_SESSION["player_hand"][0], array_shift($_SESSION["deck"])];
    // $_SESSION["player_hand2"] = [$_SESSION["player_hand"][1], array_shift($_SESSION["deck"])];

    splitHand($_COOKIE['userId'], $_SESSION['gameId']);
    $_SESSION["split_flag"] = true;
    respond_game_info_hidden();

}

if ($data['action'] == "double_down") {
    doubleDown1();

    //check if user has enough Ducats for doubling, if yes,
    //double the bet amount then only draw 1 card and compute 
    //result, if not, return error

    //if enough
    respond_game_info_revealed();

    //if not enough
    // $response = [
    //     'status' => false,
    //     'game_id' => $gameId,
    //     'user_id' => $player,
    //     'message' => "Not enough Ducats."
    // ];
}

// if ($data['action'] == "insurance") {
//     $player = $data['user_id'];
//     $gameId = $data['game_id'];

//     //check if dealer's up card is an Ace

//     $response = [
//         'status' => true,
//         'game_id' => $gameId,
//         'user_id' => $player,
//         'player_hand' => ["XX", "XX"],
//         'player_hand_value' => 00,
//         'dealer_hand' => ["AX", "XX"],
//         'dealer_hand_value' => 00,
//         'bet' => 25,
//         'result' => 'win/lose/draw'
//     ];

//     echo json_encode($response);
// }

if ($data['action'] == "start") {
    // $_SESSION['player_id'] = $data['user_id'];
    // $_SESSION['game_id'] = $data['game_id'];

    // $player = $data['user_id'];
    // $gameId = $data['game_id'];

    // simulateDeck()

    newGame1();
    respond_game_info_hidden();
}

if ($data['action'] == "initialize"){
    respond_game_info_hidden();
}

// function simulateDeck() {
//     $suits = ['C', 'D', 'H', 'S'];
//     $values = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '0', 'J', 'Q', 'K'];
//     $_SESSION["deck"] = [];

//     foreach ($suits as $suit) {
//         foreach ($values as $value) {
//             $_SESSION["deck"][] =  $suit. $value;
//         }
//     }

//     shuffle($_SESSION["deck"]);
// }

//mysqli_close($connection);




function respond_game_info_hidden()
{
    $host = "localhost";
    $username = "xuanrenc";
    $password = "50467552";
    $db = "cse442_2024_fall_team_ag_db";

    $connection = mysqli_connect($host, $username, $password, $db);

    $stmt = mysqli_prepare($connection, "SELECT * FROM games WHERE player1 = ? AND gameId = ? ORDER BY gameId DESC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $_COOKIE['userId'], $_SESSION['gameId']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $game = mysqli_fetch_assoc($result);

    //user stands and let dealer finish its hand, then compute the result

    if ($game) {
        $player_hand = json_decode($game['hand1']);
        $player_split = json_decode($game['split1']);
        $dealer_hand = json_decode($game['dealer']);

        $dealer_hand_value = (int) $dealer_hand[0][0];
        if ($dealer_hand_value <= 1) {
            $dealer_hand_value = 10;
        }

        $response = [
            'status' => true,
            'game_id' => $game['gameId'],
            'user_id' => $game['player1'],
            'player_hand' => $player_hand,
            'player_hand_value' => $game['hand1Value'],
            'player_hand_result' => $game['hand1Result'],
            'player_split' => $player_split,
            'player_split_value' => $game['split1Value'],
            'player_split_result' => $game['split1Result'],
            'dealer_hand' => [$dealer_hand[0], "??"],
            'dealer_hand_value' => $dealer_hand_value,
            'wager' => (int) $game['wager1']
        ];
    } else {
        $response = ['status' => false, 'error' => 'Game not found'];
    }

    mysqli_close($connection);
    echo json_encode($response);
}

function respond_game_info_revealed()
{
    $host = "localhost";
    $username = "xuanrenc";
    $password = "50467552";
    $db = "cse442_2024_fall_team_ag_db";

    $connection = mysqli_connect($host, $username, $password, $db);

    $stmt = mysqli_prepare($connection, "SELECT * FROM games WHERE player1 = ? AND gameId = ? ORDER BY gameId DESC LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $_COOKIE['userId'], $_SESSION['gameId']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $game = mysqli_fetch_assoc($result);

    //user stands and let dealer finish its hand, then compute the result

    if ($game) {
        $player_hand = json_decode($game['hand1']);
        $player_split = json_decode($game['split1']);
        $dealer_hand = json_decode($game['dealer']);

        $response = [
            'status' => true,
            'game_id' => $game['gameId'],
            'user_id' => $game['player1'],
            'player_hand' => $player_hand,
            'player_hand_value' => $game['hand1Value'],
            'player_hand_result' => $game['hand1Result'],
            'player_split' => $player_split,
            'player_split_value' => $game['split1Value'],
            'player_split_result' => $game['split1Result'],
            'dealer_hand' => $dealer_hand,
            'dealer_hand_value' => $game['dealerValue'],
            'wager' => (int) $game['wager1']
        ];
    } else {
        $response = ['status' => false, 'error' => 'Game not found'];
    }

    mysqli_close($connection);
    echo json_encode($response);

}

