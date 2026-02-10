<?php
// Get variables from Railway environment, or use defaults for XAMPP
$serverName = getenv('DB_HOST') ?: "localhost";
$userName   = getenv('DB_USER') ?: "root";
$password   = getenv('DB_PASSWORD') ?: "";
$dbName     = getenv('DB_NAME') ?: "agroculture";
$port       = getenv('DB_PORT') ?: "3306";

// Create connection
$conn = mysqli_connect($serverName, $userName, $password, $dbName, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>