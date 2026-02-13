<?php
/**
 * Get One Employee API
 * Endpoint: /actions/get_an_employee.php
 * Method: GET
 * Parameters: empid (employee ID)
 * Response: JSON object with single employee data
 */

require_once '../config/db_config.php';

try {
    // Check if employee ID is provided
    $empid = isset($_GET['empid']) ? intval($_GET['empid']) : 0;
    
    if ($empid <= 0) {
        throw new Exception("Valid employee ID is required");
    }
    
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT employee_id as eid, 
                                   employee_name as ename, 
                                   employee_phone as ephone,
                                   employee_email as eemail,
                                   employee_department as edepartment
                            FROM employees 
                            WHERE employee_id = ?");
    
    if ($stmt === false) {
        throw new Exception("Prepare statement failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $empid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        http_response_code(200);
        echo json_encode($employee, JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);
        echo json_encode(array(
            "status" => "error",
            "message" => "Employee not found"
        ));
    }
    
    // Clean up
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    // Error response
    http_response_code(400);
    echo json_encode(array(
        "status" => "error",
        "message" => $e->getMessage()
    ));
}
?>