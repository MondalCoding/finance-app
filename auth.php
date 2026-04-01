<?php
session_start();
include("config/db.php");

// ================= REGISTER =================
if ($_POST['action'] == "register") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if (!$name || !$email || !$password) {
        die("All fields are required!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format!");
    }

    if (strlen($password) < 5) {
        die("Password must be at least 5 characters!");
    }

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        die("Email already registered!");
    }

    // Default role = viewer, status = active
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, 'viewer', 'active')");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt->execute()) {
        header("Location: login.php");
    } else {
        echo "Error registering user!";
    }
}


// ================= LOGIN =================
if ($_POST['action'] == "login") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validation
    if (!$email || !$password) {
        die("All fields are required!");
    }

    // Fetch user securely
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        die("User not found!");
    }

    // Check password
    if (!password_verify($password, $user['password'])) {
        die("Invalid password!");
    }

    // Check status
    if ($user['status'] !== 'active') {
        die("Your account is inactive. Contact admin.");
    }

    // Store session (IMPORTANT UPDATE)
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'status' => $user['status']
    ];

    header("Location: dashboard.php");
}
?>