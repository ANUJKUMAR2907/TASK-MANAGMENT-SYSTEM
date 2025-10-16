<?php 

// Load database configuration from config.php (copy from config.sample.php)
if(!file_exists(__DIR__ . '/config.php')){
	die("Missing configuration file. Copy 'config.sample.php' to 'config.php' and update database credentials.");
}
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
	die('Database connection failed: ' . $conn->connect_error);
}
