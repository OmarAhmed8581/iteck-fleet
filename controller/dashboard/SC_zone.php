<?php 
require_once('../database.php');

// Allow access from any origin
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialize the response array
$response = array('data' => array(), 'success' => false);

// Check if FleetId is provided in the query parameters
if (isset($_POST['FleetId'])) {
    $FleetId = $_POST['FleetId'];

    // Establish database connection
    $dbhandle = crm_connection();
    // Get the current date in YYYY-MM-DD format
    $current_date = date('Y-m-d');
    // SQL query to fetch data
    $query = "
       SELECT [zoneid], [vehicleid], [vehiclenumber], [zonename], [datekey], [fleetid]
       FROM [ERP_Tracking].[dbo].[SC_zone] 
       WHERE fleetid = ? AND datekey = ?
    ";

    // Parameters for the query
    $params = array($FleetId,$current_date);

    // Execute the query
    $result = sqlsrv_query($dbhandle, $query, $params);

    // Check if the query was successful
    if ($result) {
        // Fetch the results
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Add the zone name to the response
            array_push($response['data'], $row['zonename']);
        }
        
        // Set success to true if data is found
        if (count($response['data']) > 0) {
            $response['success'] = true;
        } else {
            $response['error'] = 'No data found for the given FleetId.';
        }
    } else {
        // Query failed
        $response['error'] = 'Failed to execute query';
    }
} else {
    // If FleetId is not provided in the request
    $response['error'] = 'FleetId parameter is missing';
}

// Return the JSON response
echo json_encode($response);
?>
