<?php
require_once 'includes/functions.php';
session_start();

if (isset($_SESSION['user_id'])) {
    log_action('INFO', "User logged out.", $_SESSION['user_id']);
}

session_unset();
session_destroy();

header("location: /login.php");
exit;
?>