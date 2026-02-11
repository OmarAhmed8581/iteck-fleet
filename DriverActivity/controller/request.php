<?php 
require_once('database.php'); 

// Set headers for CORS and response format
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$response = array();

// Establish database connection
$dbhandle = crm_connection();

// Get input data from POST request
$staffname = isset($_POST['staffname']) ? $_POST['staffname'] : '';
$employeecode = isset($_POST['employeecode']) ? $_POST['employeecode'] : '';
$contact = isset($_POST['contact']) ? $_POST['contact'] : '';
$department = isset($_POST['department']) ? $_POST['department'] : '';
// $date = isset($_POST['date']) ? $_POST['date'] : '';  // Expected format: YYYY-MM-DD
$to = isset($_POST['to']) ? $_POST['to'] : '';  // Expected format: HH:MM:SS
$from = isset($_POST['from']) ? $_POST['from'] : '';  // Expected format: HH:MM:SS
$destination = isset($_POST['destination']) ? $_POST['destination'] : '';
$no_of_personal = isset($_POST['no_of_personal']) ? $_POST['no_of_personal'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$pickup_point = isset($_POST['pick']) ? $_POST['pick'] : '';
$fleetid = isset($_POST['fleetid']) ? $_POST['fleetid'] : '';
$city = isset($_POST['city']) ? $_POST['city'] : '';



// Ensure proper datetime formatting (YYYY-MM-DD HH:MM:SS)
try {
    // Combine date and time to create valid datetime string for start and end time
    // $starttime = new DateTime($date . ' ' . $to);
    // $endtime = new DateTime($date . ' ' . $from);
    
    // Format as YYYY-MM-DD HH:MM:SS
    // $starttimeFormatted = $to->format('Y-m-d H:i:s');
    // $endtimeFormatted = $from->format('Y-m-d H:i:s');
    
} catch (Exception $e) {
    $response["success"] = false;
    $response["message"] = "Invalid date or time format provided.";
    echo json_encode($response);
    exit;
}

// Prepare the SQL query
$insert_sql = "
INSERT INTO [ERP_Tracking].[dbo].[employee_requests_form]
(staffname, employeecode, contact, department, Jobopeningtime, Jobclosetime, 
destination, no_of_personal, email, status, creationdate,pickuppoint,fleetid,city) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, getDate(),?,?,?)
";

// Prepare the SQL statement with parameterized values
$insert_stmt = sqlsrv_prepare($dbhandle, $insert_sql, array(
    &$staffname, 
    &$employeecode, 
    &$contact, 
    &$department, 
    &$to, 
    &$from, 
    &$destination, 
    &$no_of_personal, 
    &$email,
    &$pickup_point,
    &$fleetid,
    &$city
));



// Execute the query
if (sqlsrv_execute($insert_stmt)) {
    $response["success"] = true;
    $response["message"] = "Employee request has been successfully submitted.";
} else {
    $response["success"] = false;
    $response["message"] = "Error: Employee request could not be submitted.";
    $response["error_details"] = sqlsrv_errors(); // Include error details for debugging
}

// Output the JSON response
echo json_encode($response);
?>
