<?php
// =============================================
// FitZone - Database Configuration
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fitzone_db');

define('SITE_NAME', 'FitZone Fitness Center');
define('SITE_URL', 'http://localhost/fitzone-gym-website');
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/assets/images/');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");
?>
