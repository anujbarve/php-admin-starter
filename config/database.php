<?php
// Use the Docker service name 'db' as the host
define('DB_HOST', 'db');
define('DB_USER', 'dvc_user'); // From docker-compose.yml
define('DB_PASS', 'user_password_changeme'); // From docker-compose.yml
define('DB_NAME', 'digital_card_db'); // From docker-compose.yml

// Establish a persistent connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // For a real app, you would log this error and show a generic message
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}
?>