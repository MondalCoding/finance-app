<?php
session_start();
include("includes/auth_check.php");
include("config/db.php");
checkLogin();
checkActive();
checkRole(['admin']);

if ($_POST['action'] == 'add') {

    $amount = trim($_POST['amount']);
    $type = trim($_POST['type']);
    $category = trim($_POST['category']);
    $date = trim($_POST['date']);
    $notes = trim($_POST['notes']);

    if (!$amount || !$type || !$category || !$date || !$notes) {
        die("All fields are required");
    }

    $stmt = $conn->prepare("INSERT INTO records (user_id, amount, type, category, date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idssss", $_SESSION['user']['id'], $amount, $type, $category, $date, $notes);
    if ($stmt->execute()) {
        header("Location: records.php");
    } else {
        echo "Error saving record";
    }
}