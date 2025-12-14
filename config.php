<?php
// config.php
$host = "localhost";
$user = "root";      // change if you have a different user
$pass = "";          // change if you set a password
$db   = "rms_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set timezone for date_submitted
date_default_timezone_set('Asia/Manila');
