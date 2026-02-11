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
if (empty($token)) {
    $response["success"] = false;
    $response["message"] = "Error: Missing required fields.";
    echo json_encode($response);
    exit();
}


$sql = "SELECT e.requestid,e.staffname,e.expiretime,e.reg,e.employeecode,d.driver_name,e.[is_feedback] FROM [ERP_Tracking].[dbo].[employee_requests_form] as e left join [ERP_Tracking].[dbo].[driver_details] as d on e.driver_id = d.driver_id WHERE token = ?";
$sql_stmt = sqlsrv_prepare($dbhandle, $sql, array(&$token));
if (sqlsrv_execute($sql_stmt)) {
    if ($row = sqlsrv_fetch_array($sql_stmt, SQLSRV_FETCH_ASSOC)) {
        $expireTime = $row['expiretime'];

        if ($expireTime instanceof DateTime) {
            $currentTime = new DateTime(); // Get current time
          
            if ($expireTime < $currentTime) {
               
                $response["success"] = false;
                $response["message"] = "Token has expired.";
                echo json_encode($response);
                exit();
            } else {
                $response["success"] = true;
                $response["message"] = "Token has valid.";
                $response["data"]["is_feedback"] = $row['is_feedback'];
                $response["data"]["staffname"] = $row['staffname'];
                $response["data"]["reg"] = $row['reg'];
                $response["data"]["employeecode"] = $row['employeecode'];
                $response["data"]["drivername"] = $row['driver_name'];

                echo json_encode($response);
                exit();
            }
        } else {
            $response["success"] = false;
            $response["message"] = "expiretime invalid.";
            echo json_encode($response);
            exit();
        }
    } else {
        $response["success"] = false;
        $response["message"] = "Token does not exists.";
        echo json_encode($response);
        exit();
    }
} else {
    echo "Query execution failed.";
    $response["success"] = false;
    $response["message"] = "Query execution failed.";
    echo json_encode($response);
    exit();
}
if ($sql_stmt === false) {
    $response["success"] = false;
    echo json_encode($response);
    exit();
}

?>