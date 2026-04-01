<?php
session_start();
include("../config/db.php");

$income = $conn->query("SELECT SUM(amount) as total FROM records WHERE type='income'")->fetch_assoc()['total'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) as total FROM records WHERE type='expense'")->fetch_assoc()['total'] ?? 0;

echo json_encode([
    "income" => $income['total'],
    "expense" => $expense['total'],
    "balance" => $income['total'] - $expense['total']
]);
