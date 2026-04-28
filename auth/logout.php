<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/config/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/fitzone-gym-website/includes/session.php';

session_destroy();
setcookie(session_name(), '', time() - 3600, '/');

header("Location: " . SITE_URL . "/auth/login.php");
exit();
?>
