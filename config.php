<?php
// Server-only settings. This file is excluded from Git by .gitignore.
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';
}
$db = 'np02cs4a250045';
$user = 'np02cs4a250045';
$pass = 'wzfdkGUf22uwm4';
