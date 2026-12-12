<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    date_default_timezone_set('Asia/Taipei');
    $exit_time = $_POST['exit_time'] ?? '';
    if (!is_string($exit_time) || strlen($exit_time) > 64 || strtotime($exit_time) === false) {
        http_response_code(400);
        exit;
    }
    $visitor_file = __DIR__ . '/visitors.txt';
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $exit_time_formatted = date('Y-m-d H:i:s', strtotime($exit_time));
    $visitor_data = "$exit_time_formatted $ip_address out\n";
    if (filesize($visitor_file) < 5 * 1024 * 1024) {
        file_put_contents($visitor_file, $visitor_data, FILE_APPEND | LOCK_EX);
    }
}
?>