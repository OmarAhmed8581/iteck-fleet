<?php 
include('database.php'); 

// Allow access from any origin
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialize the response array
$response = [];

// Check if FleetId is provided in the query parameters
if (isset($_POST['FleetId'])) {
    $FleetId = $_POST['FleetId'];

    // Establish database connection
 
    // Get the current date in YYYY-MM-DD format
    $current_date = date('Y-m-d');
    // SQL query to fetch data
    $query = "
       SELECT [zoneid], [vehicleid], [vehiclenumber], [zonename], [datekey], [fleetid] ,alertentrytime
       FROM [ERP_Tracking].[dbo].[SC_zone] 
       WHERE fleetid = ? AND datekey = ?  order by alertentrytime desc
    ";

    // Parameters for the query
    $params = array($FleetId,$current_date);

    // Execute the query
    $result = sqlsrv_query($connection_crm, $query, $params);

    // Check if the query was successful
    if ($result) {
        // Fetch the results
        while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
            // Add the zone name to the response
            // array_push($response['data'], $row['zonename']);

            if ($row['alertentrytime'] !== null) {
                // Convert alertentrytime to a DateTime object and format it
                // $dateTime = new DateTime($row['alertentrytime']);
                $alertTime = $row['alertentrytime']->format('Y-m-d H:i:s');  // Change format as needed (e.g., 'Y-m-d H:i:s')
            } else {
                // If alerttime is null, use a dash
                $alertTime = '-';
            }


            $response[$row['zonename']][] = ['reg' => $row['vehiclenumber'],'alerttime' => $alertTime];

        }
        
        // Set success to true if data is found
        
    } 
} 
// Return the JSON response
echo json_encode($response);
?>
