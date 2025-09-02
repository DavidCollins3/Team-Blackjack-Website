<?php
function createTable($connection){
    $sql = "CREATE TABLE IF NOT EXISTS clients (name VARCHAR(255), balance INT, wins INT, losses INT);";

    if(!mysqli_query($connection, $sql)) {
        echo("Error creating table 'clients': " . mysqli_error($connection) . "\r\n");
    } else {
        echo "Table 'clients' created/already exists. \r\n\r\n";
    }
    
    $sql = "SHOW TABLES;";
    $result = mysqli_query($connection, $sql);
    if($result){
        echo "Tables in the 'cse442_2024_fall_team_ag_db' database: \r\n";
        while ($row = mysqli_fetch_array($result)) {
            echo $row[0] . "\r\n";
        }
        echo "\r\n";
    } else {
        echo "Error showing tables: " . mysqli_error($connection) . "\r\n";
    }

}

function addItem($connection){
    $sql = "INSERT INTO clients (name, balance, wins, losses) VALUES ('John', 1000, 0, 0);";

    if(!mysqli_query($connection, $sql)) {
        echo("Error adding item: " . mysqli_error($connection) . "\r\n");
    } else {
        echo "Item ('John', 1000, 0, 0) added. \r\n\r\n";
    }
    
    $sql = "SELECT * FROM clients";
    $result = mysqli_query($connection, $sql);

    if ($result) {
        echo "Items in the 'clients' table:\r\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "Name: " . $row['name'] . " | Balance: " . $row['balance'] . " | Wins: " . $row['wins'] . " | Losses: " . $row['losses'] . "\r\n";
        }
    } else {
        echo "Error showing items " . mysqli_error($connection) . "\r\n";
    }

}


$connection = mysqli_connect("localhost", "xuanrenc", "50467552", "cse442_2024_fall_team_ag_db");

if(!$connection){
    die("Connection failed" . mysqli_connect_error());
} else {
    echo "Connected to database: cse442_2024_fall_team_ag_db \r\n";
}

// $sql = "CREATE DATABASE IF NOT EXISTS test;";
// mysqli_query($connection, $sql);

// $sql = "USE test;";
// if (mysqli_query($connection, $sql)) {
//     echo "Now using the 'test' database.\r\n";
// } else {
//     echo "Error using database: " . mysqli_error($connection) . "\r\n";
// }

createTable($connection);
addItem($connection);

mysqli_close($connection);

?>