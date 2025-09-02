<?php
$host = "localhost";
$username = "xuanrenc";
$password = "50467552";
$db = "cse442_2024_fall_team_ag_db";

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'];

if ($action === 'confirm_code') {
    confirm_code($data);
} elseif ($action === 'resend_code') {
    send_resend_code($data);
}

function confirm_code($data) {
    global $host, $username, $password, $db;

    $connection = mysqli_connect($host, $username, $password, $db);
    $email = mysqli_real_escape_string($connection, $data['email']);
    $code = $data['code'];

    $query = "SELECT verification_code FROM users WHERE email = '$email' AND verification_code_expiry > NOW() AND verification_status = 0 LIMIT 1";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if ($row['verification_code'] == $code) {
            echo json_encode(['status' => true, 'message' => 'Email confirmed, account created successfully!']);
            $query = "UPDATE users SET verification_code = NULL, verification_code_expiry = NULL, verification_status = 1 WHERE email = '$email'";
            mysqli_query($connection, $query);
        } else {
            echo json_encode(['status' => false, 'message' => 'Incorrect code. Please try again.']);
        }
    } else {
        echo json_encode(['status' => false, 'message' => 'Code expired.']);
    }
    mysqli_close($connection);
}

function send_resend_code($data) {
    global $host, $username, $password, $db;
    $connection = mysqli_connect($host, $username, $password, $db);

    $email = mysqli_real_escape_string($connection, $data['email']);

    $new_code = rand(100000, 999999);
    $expire = date('Y-m-d H:i:s', time() + 15*60);

    mail($email,"BlackJackers","Your verification code is: " . $new_code . "\r\nIt will expire in 15 minutes.");
    
    $query = "UPDATE users SET verification_code = '$new_code', verification_code_expiry = '$expire' WHERE email = '$email'";
    mysqli_query($connection, $query);

    echo json_encode(['status' => true, 'message' => 'Code resent.']);

    mysqli_close($connection);
}


?>
