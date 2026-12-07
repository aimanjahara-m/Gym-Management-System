<?php
// Database configuration
//Define Database Constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'gym_management');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base URL of my project
define('BASE_URL', 'http://localhost/gym-management-system/'); //Used for redirects and linking resources
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { //If the connection fails, the error will be caught
    die("Database connection failed: " . $e->getMessage());
}
?>
