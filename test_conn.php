<?php
/**
 * Get All Employees API
 * Endpoint: /actions/get_all_employees.php
 * Method: GET
 * Parameters: None
 * Response: JSON list of all employees
 */

require_once './config/db_config.php';

try {
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    echo json_encode(['success' => 'Database connection was successful!']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>