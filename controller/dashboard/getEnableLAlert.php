<?php

session_start();

require_once('../database.php');
$dbhandle = crm_connection();
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');

// Enable detailed error reporting for development (optional)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$response = []; // Initialize the response array

// Check if FleetId exists in the session
if (!array_key_exists('FleetId', $_SESSION)) {
    $response['status'] = false;
    $response['message'] = 'Session Expired. Please reload the page.';
    echo json_encode($response);
    die();
}

$Fleetid = $_SESSION['FleetId'];

// Database query to check if Fleet is enabled
$checkSql = "SELECT [enable] FROM [ERP_Tracking].[dbo].[FleetEnableAlert] WHERE [Fleetid] = ?";
$params = array($Fleetid);
$stmt = sqlsrv_query($dbhandle, $checkSql, $params);

if ($stmt === false) {
    $response['status'] = false;
    $response['enabled'] = 0;
    // echo json_encode($response);
    // die();
}

// Fetch result from the query
if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $response['status'] = true;
    $response['enabled'] = $row['enable'];
} else {
    $response['status'] = false;
    $response['enabled'] = 0;
}

// Return the response in JSON format
echo json_encode($response);

?>
