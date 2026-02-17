<?php
// Start or resume the PHP session
session_start();

// Points data sent from JavaScript
$points = $_POST['points'];

// Store the points in the session
$_SESSION['points'] = $points;

// You can send a response back to JavaScript if needed
echo "Points stored in session: " . $_SESSION['points'];
?>
