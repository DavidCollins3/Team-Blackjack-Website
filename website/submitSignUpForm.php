<?php

// connecting to database
$servername = "localhost";
$username = "rchan34";
$password = "50403824";
$dbname = "cse442_2024_fall_team_ag_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(['error' => 'Connection failed: ' . $conn->connect_error]));
}

$data = json_decode(file_get_contents("php://input"), true);

$reg_date = date("Y-m-d H:i:s");
$username = $data['username'];
$password = $data['password'];
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hash the password
$email = $data['email'];
$verification_status = 0;
$verification_code = NULL;
$verification_code_expiry = NULL;
$profilePic = 'defaultProfile.png'; 
$ducats = 200; 
$leaderboardPos = 0; 

// Validate that the email ends with @buffalo.edu
if (!preg_match('/@buffalo\.edu$/', $email)) {
    echo json_encode(['error' => 'Only @buffalo.edu email addresses are allowed.']);
    exit();
}

// checking for existing username
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$username_result = $stmt->get_result();

if ($username_result->num_rows > 0) {
    echo json_encode(['error' => 'Username has been taken. Try again OR Log In']);
    $stmt->close();
    $conn->close();
    exit();
}

// checking for existing email address
$sql = "SELECT * FROM users WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$email_result = $stmt->get_result();

if ($email_result->num_rows > 0) {
    echo json_encode(['error' => 'Email address has been taken. Try again OR Log In']);
    $stmt->close();
    $conn->close();
    exit();
}


// adding new users into database
$sql = "INSERT INTO users (reg_date, username, password, email, profilePic, ducats, leaderboardPos) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssii", $reg_date, $username, $hashedPassword, $email, $profilePic, $ducats, $leaderboardPos);

if ($stmt->execute()) {
    $user_id = $stmt->insert_id;
    $sql_insert_record = "INSERT INTO record (id, wins, losses) VALUES (?, 0, 0)";
    $stmt_record = $conn->prepare($sql_insert_record);

    if (!$stmt_record) {
        echo json_encode(['error' => 'SQL prepare error for record: ' . $conn->error]);
        exit;
    }

    $stmt_record->bind_param("i", $user_id);

    if ($stmt_record->execute()) {
        echo json_encode(['success' => 'User registered successfully and record created']);
    } else {
        echo json_encode(['error' => 'Error inserting into record table: ' . $stmt_record->error]);
    }
} else {
    echo json_encode(['error' => 'Error inserting data into users table: ' . $stmt->error]);
}

$stmt->close();
$stmt_record->close();
$conn->close();

?>
