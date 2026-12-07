<?php
session_start(); // Always start session here

function redirect_to_role_dashboard() {
    if (!isset($_SESSION['role'])) {
        header("Location: " . rtrim(BASE_URL, '/') . "/login.php");
        exit();
    }

    $role = strtolower(trim($_SESSION['role']));
    $base = rtrim(BASE_URL, '/');

    switch ($role) {
        case 'admin':
            header("Location: " . $base . "/admin/dashboard.php");
            break;
        case 'trainer':
            header("Location: " . $base . "/trainer/dashboard.php");
            break;
        case 'member':
            header("Location: " . $base . "/member/dashboard.php");
            break;
        default:
            header("Location: " . $base . "/login.php");
            break;
    }
    exit();
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . rtrim(BASE_URL, '/') . "/login.php");
        exit();
    }
}

function check_role($required_role) {
    if (!isset($_SESSION['role'])) {
        return false;
    }
    return strtolower($_SESSION['role']) === strtolower($required_role);
}

function enforce_role($required_role) {
    if (!check_role($required_role)) {
        redirect_to_role_dashboard();
    }
}

function logout() {
    session_unset();
    session_destroy();
    header("Location: " . rtrim(BASE_URL, '/') . "/login.php");
    exit();
}
