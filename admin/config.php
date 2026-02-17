<?php

// === DATABASE CONFIGURATION ===
// --- Localhost Development Settings ---
$host = 'localhost';
$user = 'pratis_user';
$password = 'l6vKyEdX)ntd~.pk';
$db = 'pratis_production';

$conn = mysqli_connect($host, $user, $password, $db);

// Check the connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Base URL for Localhost
$baseurl = "http://localhost/";

// Define a constant for the base URL if not already defined
if (!defined('MAINURL')) {
    define('MAINURL', $baseurl);
}


?>
