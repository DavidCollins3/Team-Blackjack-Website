<?php

include 'gameSituation.php'; 

//Examples
$playerId = 61; 
$gameId = 57
; 

if (isset($_GET['action'])) {
    if ($_GET['action'] == 'stand') {
        $hand = $_GET['hand'];  
        echo "<h3>Testing the stands function</h3>";
        stands($playerId, $gameId, $hand);  
    }

    if ($_GET['action'] == 'split') {
        echo "<h3>Testing the splitHand function</h3>";
        splitHand($playerId, $gameId); 
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Black Jack Functions</title>
</head>
<body>
    <h1>Stands and Splits </h1>
    
    <a href="test.php?action=stand&hand=Hand1">Stand (Hand1)</a>
    <br><br>
    
    <a href="test.php?action=stand&hand=Split1">Stand (Split1)</a>
    <br><br>
    
    <a href="test.php?action=split">Split</a>
</body>
</html>
