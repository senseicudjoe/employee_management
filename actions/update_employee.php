<?php
/**
 * Update Employee API
 * Endpoint: /actions/update_employee.php
 * Method: POST
 * Parameters: eid (employee ID), ename (name), ephone (phone), eemail (email), edept (department)
 * Response: success/failed (string)
 */

require_once '../config/db_config.php';

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Use POST.");
    }
    
    // Get POST data
    $empid = isset($_POST['eid']) ? intval($_POST['eid']) : 0;
    $name = isset($_POST['ename']) ? trim($_POST['ename']) : '';
    $phone = isset($_POST['ephone']) ? trim($_POST['ephone']) : '';
    $email = isset($_POST['eemail']) ? trim($_POST['eemail']) : '';
    $department = isset($_POST['edept']) ? trim($_POST['edept']) : '';
    
    // Validate required fields
    if ($empid <= 0) {
        throw new Exception("Valid employee ID is required");
    }
    
    if (empty($name) || empty($phone)) {
        throw new Exception("Name and phone number are required");
    }
    
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    // Prepare SQL statement
    $stmt = $conn->prepare("UPDATE employees 
                           SET employee_name = ?, 
                               employee_phone = ?, 
                               employee_email = ?,
                               employee_department = ?
                           WHERE employee_id = ?");
    
    if ($stmt === false) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }
    
    $stmt->bind_param("ssssi", $name, $phone, $email, $department, $empid);
    
    // Execute statement
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0 || $stmt->affected_rows === 0) {
            // Success - even if no changes were made (data was the same)
            http_response_code(200);
            echo json_encode("success");
        } else {
            throw new Exception("Employee not found");
        }
    } else {
        throw new Exception("Failed to update employee: " . $stmt->error);
    }
    
    // Clean up
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    // Error response
    http_response_code(400);
    echo json_encode("failed: " . $e->getMessage());
}
?>