# Employee Management System - API Documentation

## Overview
This is a RESTful API for managing employee records. It provides endpoints to create, read, update, and delete employee information.

## Database Setup

### 1. Import the Database
Run the `database.sql` file in your MySQL database:
```bash
mysql -u your_username -p < database.sql
```

Or use phpMyAdmin:
- Open phpMyAdmin
- Create a new database named `employee_management`
- Import the `database.sql` file

### 2. Configure Database Connection
Edit `config/db_config.php` and update these lines with your credentials:
```php
define('DB_HOST', 'localhost');          // Your database host
define('DB_USER', 'your_username');      // Your database username
define('DB_PASS', 'your_password');      // Your database password
define('DB_NAME', 'employee_management'); // Database name
```

## Project Structure
```
employee-management/
├── config/
│   └── db_config.php           # Database configuration
├── actions/
│   ├── get_all_employees.php   # Get all employees
│   ├── get_an_employee.php     # Get single employee
│   ├── add_employee.php        # Add new employee
│   ├── update_employee.php     # Update employee
│   └── delete_employee.php     # Delete employee
├── database.sql                # Database schema
└── README.md                   # This file
```

## API Endpoints

### 1. Get All Employees
**Endpoint:** `/actions/get_all_employees.php`  
**Method:** GET  
**Parameters:** None  
**Response:**
```json
[
  {
    "eid": "1",
    "ename": "John Doe",
    "ephone": "+233501234567",
    "eemail": "john.doe@company.com",
    "edepartment": "IT"
  },
  {
    "eid": "2",
    "ename": "Jane Smith",
    "ephone": "+233502345678",
    "eemail": "jane.smith@company.com",
    "edepartment": "HR"
  }
]
```

### 2. Get One Employee
**Endpoint:** `/actions/get_an_employee.php`  
**Method:** GET  
**Parameters:** 
- `empid` (integer) - Employee ID

**Example Request:**
```
GET /actions/get_an_employee.php?empid=1
```

**Response:**
```json
{
  "eid": "1",
  "ename": "John Doe",
  "ephone": "+233501234567",
  "eemail": "john.doe@company.com",
  "edepartment": "IT"
}
```

### 3. Add New Employee
**Endpoint:** `/actions/add_employee.php`  
**Method:** POST  
**Parameters:**
- `ename` (string, required) - Employee name
- `ephone` (string, required) - Employee phone
- `eemail` (string, optional) - Employee email
- `edept` (string, optional) - Employee department

**Example Request:**
```
POST /actions/add_employee.php
Content-Type: application/x-www-form-urlencoded

ename=Alice Johnson&ephone=+233506789012&eemail=alice@company.com&edept=Marketing
```

**Response:**
```json
"success"
```

### 4. Update Employee
**Endpoint:** `/actions/update_employee.php`  
**Method:** POST  
**Parameters:**
- `eid` (integer, required) - Employee ID
- `ename` (string, required) - Employee name
- `ephone` (string, required) - Employee phone
- `eemail` (string, optional) - Employee email
- `edept` (string, optional) - Employee department

**Example Request:**
```
POST /actions/update_employee.php
Content-Type: application/x-www-form-urlencoded

eid=1&ename=John Doe Updated&ephone=+233501234567&eemail=john.new@company.com&edept=IT
```

**Response:**
```json
"success"
```

### 5. Delete Employee
**Endpoint:** `/actions/delete_employee.php`  
**Method:** POST  
**Parameters:**
- `eid` (integer, required) - Employee ID

**Example Request:**
```
POST /actions/delete_employee.php
Content-Type: application/x-www-form-urlencoded

eid=1
```

**Response:**
```json
true
```

## Testing the APIs

### Using cURL (Command Line)

#### Get All Employees
```bash
curl -X GET http://yourdomain.com/actions/get_all_employees.php
```

#### Get One Employee
```bash
curl -X GET "http://yourdomain.com/actions/get_an_employee.php?empid=1"
```

#### Add New Employee
```bash
curl -X POST http://yourdomain.com/actions/add_employee.php \
  -d "ename=Test Employee" \
  -d "ephone=+233501111111" \
  -d "eemail=test@company.com" \
  -d "edept=Testing"
```

#### Update Employee
```bash
curl -X POST http://yourdomain.com/actions/update_employee.php \
  -d "eid=1" \
  -d "ename=Updated Name" \
  -d "ephone=+233502222222" \
  -d "eemail=updated@company.com" \
  -d "edept=IT"
```

#### Delete Employee
```bash
curl -X POST http://yourdomain.com/actions/delete_employee.php \
  -d "eid=1"
```

### Using Postman

1. **Get All Employees**
   - Method: GET
   - URL: `http://yourdomain.com/actions/get_all_employees.php`

2. **Get One Employee**
   - Method: GET
   - URL: `http://yourdomain.com/actions/get_an_employee.php?empid=1`

3. **Add Employee**
   - Method: POST
   - URL: `http://yourdomain.com/actions/add_employee.php`
   - Body (x-www-form-urlencoded):
     - ename: John Doe
     - ephone: +233501234567
     - eemail: john@company.com
     - edept: IT

4. **Update Employee**
   - Method: POST
   - URL: `http://yourdomain.com/actions/update_employee.php`
   - Body (x-www-form-urlencoded):
     - eid: 1
     - ename: John Doe Updated
     - ephone: +233501234567
     - eemail: john.updated@company.com
     - edept: IT

5. **Delete Employee**
   - Method: POST
   - URL: `http://yourdomain.com/actions/delete_employee.php`
   - Body (x-www-form-urlencoded):
     - eid: 1

## Deployment Instructions

### 1. Upload to Server
Upload all files to your web server, maintaining the directory structure:
```
your-domain.com/
├── config/
│   └── db_config.php
└── actions/
    ├── get_all_employees.php
    ├── get_an_employee.php
    ├── add_employee.php
    ├── update_employee.php
    └── delete_employee.php
```

### 2. Set Permissions
Ensure PHP has proper permissions to read the files:
```bash
chmod 644 config/db_config.php
chmod 644 actions/*.php
```

### 3. Test the APIs
Use the base URL of your server:
```
http://yourdomain.com/actions/get_all_employees.php
```

## Security Considerations

1. **Use HTTPS** - Always use HTTPS in production
2. **Input Validation** - All inputs are validated and sanitized
3. **Prepared Statements** - SQL injection prevention using prepared statements
4. **Error Handling** - Proper error handling without exposing sensitive information
5. **Authentication** - Consider adding API key authentication for production use

## Error Responses

All APIs return appropriate HTTP status codes:
- `200` - Success
- `201` - Created (for add operations)
- `400` - Bad Request
- `404` - Not Found
- `500` - Server Error

## Notes for Mobile App Integration

When calling these APIs from your mobile app:

1. **Base URL**: Replace with your actual server URL
   ```
   https://yourdomain.com/actions/
   ```

2. **Headers**: Set proper content type
   ```
   Content-Type: application/x-www-form-urlencoded
   ```

3. **Error Handling**: Always check response status and handle errors gracefully

4. **Network Permissions**: Ensure your mobile app has internet permission

## Support

For issues or questions, refer to the API documentation or test the endpoints using Postman or cURL.