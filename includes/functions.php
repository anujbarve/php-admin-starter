<?php
function log_action($level, $message, $user_id = null) {
    $log_file = __DIR__ . '/../logs/app.log'; // Use absolute path
    $user_id_log = $user_id ?? ($_SESSION['user_id'] ?? 'GUEST');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'CLI';
    $timestamp = date('Y-m-d H:i:s');

    $log_entry = "[$timestamp] [$ip] [user:$user_id_log] [$level]: $message" . PHP_EOL;

    // Use FILE_APPEND to add to the file without overwriting
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}
?>