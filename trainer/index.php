<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Check if user is logged in and has 'trainer' role
check_login();

if (!check_role('trainer')) {
    // If not a trainer, redirect to login 
    header('Location: ../login.php');
    exit;
}

// Redirect to trainer dashboard
header('Location: dashboard.php');
exit;