<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'register') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        $response = array('status' => 'error', 'message' => 'Please fill in all fields');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = "SELECT * FROM users WHERE username = ? OR email = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ss', $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $response = array('status' => 'error', 'message' => 'Username or email already taken');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the user into the database
    $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sss', $username, $email, $hashed_password);
    $stmt->execute();

    // Return a JSON response with the user's details
    $user_id = $mysqli->insert_id;
    $response = array('status' => 'registered', 'user_id' => $user_id, 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'login') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $response = array('status' => 'error', 'message' => 'Please fill in all fields');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize and validate user input
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username exists in the database
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        $response = array('status' => 'error', 'message' => 'Invalid username or password');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Get the user's details from the database
    $user = $result->fetch_assoc();

    // Verify the password
    if (!password_verify($password, $user['password'])) {
        $response = array('status' => 'error', 'message' => 'Invalid username or password');
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Log the user in
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $username;

    // Return a JSON response with the user's details
    $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to logout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'logout') {
    // Destroy the session
    session_destroy();

    // Return a JSON response with the logout status
    $response = array('status' => 'logged_out');
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}


Note: This code assumes that you have a `db.php` file that contains the database connection settings and a `mysqli` object. You should replace the `db.php` file with your actual database connection file.