<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function getUserName() {
    return $_SESSION['name'] ?? 'Guest';
}

function requireRole($allowedRoles) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    $role = getUserRole();
    if (!in_array($role, $allowedRoles)) {
        header('Location: index.php?error=unauthorized');
        exit;
    }
}

function logout() {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
