<?php
/**
 * Delete Employee API
 * Endpoint: /actions/delete_employee.php
 * Method: POST
 * Parameters: eid (employee ID)
 * Response: true/false (boolean)
 */

require_once '../config/db_config.php';

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Use POST.");
    }
    
    // Get POST data
    $empid = isset($_POST['eid']) ? intval($_POST['eid']) : 0;
    
    if ($empid <= 0) {
        throw new Exception("Valid employee ID is required");
    }
    
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    // Prepare SQL statement
    $stmt = $conn->prepare("DELETE FROM employees WHERE employee_id = ?");
    
    if ($stmt === false) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $empid);
    
    // Execute statement
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            http_response_code(200);
            echo json_encode(true);
        } else {
            // No rows affected - employee not found
            http_response_code(404);
            echo json_encode(false);
        }
    } else {
        throw new Exception("Failed to delete employee: " . $stmt->error);
    }
    
    // Clean up
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    // Error response
    http_response_code(400);
    echo json_encode(false);
}
?>