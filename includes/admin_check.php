<?php
session_start();

// If user is not logged in or is not an admin, redirect them
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== 'admin') {
    // You can redirect to login or an "access denied" page
    header("location: /login.php");
    exit;
}
?>