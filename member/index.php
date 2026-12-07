<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

check_login();

if (!check_role('member')) {
    header('Location: ../login.php');
    exit;
}

header('Location: dashboard.php');
exit;