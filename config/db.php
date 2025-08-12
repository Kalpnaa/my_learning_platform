<?php

// Database credentials for XAMPP (default settings)
define('DB_SERVER', 'localhost'); // Your database server (usually localhost for XAMPP)
define('DB_USERNAME', 'root');    // Your MySQL username (default for XAMPP)
define('DB_PASSWORD', '');        // Your MySQL password (default for XAMPP is empty)
define('DB_NAME', 'learnify_db'); // The name of the database you just created

// Attempt to connect to MySQL database
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set character set to utf8mb4 for full emoji and character support
$conn->set_charset("utf8mb4");

// No closing PHP tag (?>) is preferred in config files to prevent accidental whitespace issues