<?php
session_start();

function checkLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit();
    }
}

function checkRole($roles = []) {
    checkLogin();

    if (!in_array($_SESSION['user']['role'], $roles)) {
        echo "Access Denied!";
        exit();
    }
}

function checkActive() {
    if ($_SESSION['user']['status'] !== 'active') {
        echo "User is inactive!";
        exit();
    }
}
?>
