<?php
// Save as create_db.php

$host = 'localhost';
$user = 'root';       // Default MySQL username
$pass = '';           // Default password (leave empty if no password)
$dbName = 'image_upload_db';  // Database name

// Step 1: Connect to MySQL server
$conn = new mysqli($host, $user, $pass);

// Step 2: Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 3: Create Database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbName";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully!<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Step 4: Select the Database
$conn->select_db($dbName);

// Step 5: Create the Images Table
$tableSql = "CREATE TABLE IF NOT EXISTS images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_name VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($tableSql) === TRUE) {
    echo "Table created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
