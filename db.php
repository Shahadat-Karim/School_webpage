<?php
// db.php - Database connection file

$host = "localhost";      // usually "localhost"
$username = "root";       // your MySQL username
$password = "";       // your MySQL password
$dbname = "School_webpage";  // database name

// Create connection (use positional arguments, not named)
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set charset to avoid encoding issues
if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set utf8mb4: " . $conn->error);
}
?>