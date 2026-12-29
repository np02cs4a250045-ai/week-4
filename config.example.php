<?php
// Copy this file to config.php and enter your own server credentials.
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';
}
$db = 'your_username';
$user = 'your_username';
$pass = 'your_database_password';
