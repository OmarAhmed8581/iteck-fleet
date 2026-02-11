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
$username = $_POST['username'];



// Prepare the SQL query
$sql = "
SELECT [FleetId]
      ,[WebTrackId]  
  FROM [ERP_Tracking].[dbo].[FleetLogin] where [WebTrackId] = ?
";

// Prepare the SQL statement with parameterized values
$sql_stmt = sqlsrv_prepare($dbhandle, $sql, array(
    &$username,
));

if (sqlsrv_execute($sql_stmt)) {
    if ($row = sqlsrv_fetch_array($sql_stmt, SQLSRV_FETCH_ASSOC)) {
        $response["fleetid"] = $row['FleetId'];

    } else {
        $response["success"] = false;
        $response["message"] = "Fleetid not exists.";
        echo json_encode($response);
        exit();
    }
}else {
    echo "Query execution failed.";
    $response["success"] = false;
    $response["message"] = "Query execution failed.";
    echo json_encode($response);
    exit();
}

// Output the JSON response
echo json_encode($response);
?>
