<?php
/**
 * Add New Employee API
 * Endpoint: /actions/add_employee.php
 * Method: POST
 * Parameters: ename (name), ephone (phone), eemail (email), edept (department)
 * Response: success/failed (string)
 */

require_once '../config/db_config.php';

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method. Use POST.");
    }
    
    // Get POST data
    $name = isset($_POST['ename']) ? trim($_POST['ename']) : '';
    $phone = isset($_POST['ephone']) ? trim($_POST['ephone']) : '';
    $email = isset($_POST['eemail']) ? trim($_POST['eemail']) : '';
    $department = isset($_POST['edept']) ? trim($_POST['edept']) : '';
    
    // Validate required fields
    if (empty($name) || empty($phone)) {
        throw new Exception("Name and phone number are required");
    }
    
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO employees (employee_name, employee_phone, employee_email, employee_department) VALUES (?, ?, ?, ?)");
    
    if ($stmt === false) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }
    
    $stmt->bind_param("ssss", $name, $phone, $email, $department);
    
    // Execute statement
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode("success");
    } else {
        throw new Exception("Failed to add employee: " . $stmt->error);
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