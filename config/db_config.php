<?php
/**
 * Database Configuration File
 * Update these settings with your database credentials
 */

// Database configuration
define('DB_HOST', 'localhost');          // Your database host
define('DB_USER', 'root');      // Your database username
define('DB_PASS', '');      // Your database password
define('DB_NAME', 'employee_management'); // Database name

// Create database connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Set charset to utf8mb4 for proper character encoding
        $conn->set_charset("utf8mb4");
        
        return $conn;
    } catch (Exception $e) {
        // Log error (in production, use proper logging)
        error_log($e->getMessage());
        return null;
    }
}

?>