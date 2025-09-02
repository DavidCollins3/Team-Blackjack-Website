<?php
function connectToDatabase() {
    // Define your database credentials
    $servername = "localhost";
    $username = "an77";
    $password = "50456523";
    $dbname = "cse442_2024_fall_team_ag_db";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    echo "Connected successfully";
    
    return $conn;  // Return the connection object for further use
}

// Usage
$conn = connectToDatabase();

// After performing queries to close the connection
$conn->close();
?>
