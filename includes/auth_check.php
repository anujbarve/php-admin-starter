<?php
session_start();

// If user is not logged in, redirect them to the login page
if (!isset($_SESSION["user_id"])) {
    header("location: /login.php");
    exit;
}
?>