<?php
session_start();
$servername = "localhost";
$username = "drcollin";
$password = "50493476";
$dbname = "cse442_2024_fall_team_ag_db";
$userId = $_SESSION['user_id'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo(json_encode(['error' => "Connection failed: " . $conn->connect_error]));
    exit();
}

// echo "Connected successfully";

$query = "SELECT * FROM playersCurrency WHERE id= ? ";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$output = $result->fetch_assoc();

// Get the JSON output
$data = json_encode($output, true);
echo $data;

// Close connection
$stmt->close();
$conn->close();
?>