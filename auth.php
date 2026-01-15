<?php
require_once 'includes/functions.php';

$error = '';
$success = '';

// Handle Registration
if (isset($_POST['register'])) {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];

    // Basic validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        // Check if email or username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->rowCount() > 0) {
            $error = "Email or Username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, username, password, gender, birthday) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$first_name, $last_name, $email, $username, $hashed_password, $gender, $birthday])) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email_username = sanitize($_POST['email_username']);
    $password = $_POST['password'];

    if (empty($email_username) || empty($password)) {
        $error = "Please enter both email/username and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email_username, $email_username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];
            redirect('index.php');
        } else {
            $error = "Invalid email/username or password.";
        }
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    redirect('login.php');
}
?>
