<?php
/**
 * Get All Employees API
 * Endpoint: /actions/get_all_employees.php
 * Method: GET
 * Parameters: None
 * Response: JSON list of all employees
 */

require_once '../config/db_config.php';

try {
    // Get database connection
    $conn = getDBConnection();
    
    if ($conn === null) {
        throw new Exception("Database connection failed");
    }
    
    // Prepare SQL query
    $sql = "SELECT employee_id as eid, 
                   employee_name as ename, 
                   employee_phone as ephone,
                   employee_email as eemail,
                   employee_department as edepartment
            FROM employees 
            ORDER BY employee_name ASC";
    
    $result = $conn->query($sql);
    
    if ($result === false) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    // Fetch all results
    $employees = array();
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
    
    // Return JSON response
    http_response_code(200);
    echo json_encode($employees, JSON_PRETTY_PRINT);
    
    // Clean up
    $result->free();
    $conn->close();
    
} catch (Exception $e) {
    // Error response
    http_response_code(500);
    echo json_encode(array(
        "status" => "error",
        "message" => $e->getMessage()
    ));
}
?>