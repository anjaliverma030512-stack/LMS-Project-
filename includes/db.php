<?php
// Database Connection File
// This file handles the connection to MySQL database

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'library_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
