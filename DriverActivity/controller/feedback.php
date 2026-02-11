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
$token = isset($_POST['token']) ? $_POST['token'] : '';
$rating = isset($_POST['rating']) ? $_POST['rating'] : '';
$q1 = isset($_POST['q1']) ? $_POST['q1'] : '';
$q2 = isset($_POST['q2']) ? $_POST['q2'] : '';
$q3 = isset($_POST['q3']) ? $_POST['q3'] : '';
$q4 = isset($_POST['q4']) ? $_POST['q4'] : '';

// Ensure required fields are present
if (empty($token) || empty($rating) || empty($q1) || empty($q2) || empty($q3) ) {
    $response["success"] = false;
    $response["message"] = "Error: Missing required fields.";
    echo json_encode($response);
    exit();
}

$sql = "SELECT requestid FROM [ERP_Tracking].[dbo].[employee_requests_form] WHERE token = ?";
$sql_stmt = sqlsrv_prepare($dbhandle, $sql, array(&$token));

if ($sql_stmt === false) {
    $response["success"] = false;
    $response["message"] = "Error: Could not prepare the SQL query.";
    $response["error_details"] = sqlsrv_errors();
    echo json_encode($response);
    exit();
}

if (sqlsrv_execute($sql_stmt)) {
    $row = sqlsrv_fetch_array($sql_stmt, SQLSRV_FETCH_ASSOC);
    
    if ($row) {
        $requestid = $row['requestid'];
        $insert_sql = "
            INSERT INTO [ERP_Tracking].[dbo].[employee_feedback]
            ([requestid], [rating], [q1], [q2], [q3], [q4], entrytime) 
            VALUES (?, ?, ?, ?, ?, ?, getDate())
        ";
        $insert_stmt = sqlsrv_prepare($dbhandle, $insert_sql, array(
            &$requestid, 
            &$rating, 
            &$q1, 
            &$q2, 
            &$q3, 
            &$q4
        ));
        if (sqlsrv_execute($insert_stmt)) {


            $update_sql = "
                UPDATE [ERP_Tracking].[dbo].[employee_requests_form] 
                SET is_feedback = 1 WHERE token = ?
            ";
            $insert_stmt = sqlsrv_prepare($dbhandle, $update_sql, array(
                &$token,
            ));
            if (sqlsrv_execute($insert_stmt)) {
                $response["success"] = true;
                $response["message"] = "Feedback has been successfully submitted.";
            } else {
                $response["success"] = false;
                $response["message"] = "Error: Feedback could not be submitted.";
                $response["error_details"] = sqlsrv_errors(); 
            }
            // $response["success"] = true;
            // $response["message"] = "Feedback has been successfully submitted.";
        } else {
            $response["success"] = false;
            $response["message"] = "Error: Feedback could not be submitted.";
            $response["error_details"] = sqlsrv_errors(); 
        }
    } else {
       
        $response["success"] = false;
        $response["message"] = "Error: Invalid token or request not found.";
    }
} else {
   
    $response["success"] = false;
    $response["message"] = "Error: Could not execute the query.";
    $response["error_details"] = sqlsrv_errors();
}

echo json_encode($response);
?>
