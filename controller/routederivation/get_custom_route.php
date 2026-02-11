<?php




header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');


$dbhandle = crm_connection();
$fleet_id = $_POST['fleet_id'];



$sql_query = "SELECT  fr.[route_id]
                ,fr.[route_name]
                ,fr.[route_point]
                ,fr.[route_derviation]
                ,fr.[fleetid]
                ,fr.[creationdate]
                ,fr.[modificationdate]
                ,fra.[vehicle_id]
            FROM [ERP_Tracking].[dbo].[FleetRoutes] as fr left join [ERP_Tracking].[dbo].[FleetRoutesAssigned] as fra on fr.route_id = fra.route_id where fr.[fleetid] = ?";

$params = [$fleet_id];
$sql_stmt = sqlsrv_query($dbhandle,$sql_query,$params);
$routes = [];

while ($row = sqlsrv_fetch_array($sql_stmt, SQLSRV_FETCH_ASSOC)) {
    $route_id = $row['route_id'];

    // Format dates
    $row['creationdate'] = ($row['creationdate'] instanceof DateTime) ? $row['creationdate']->format('Y-m-d H:i:s') : null;
    $row['modificationdate'] = ($row['modificationdate'] instanceof DateTime) ? $row['modificationdate']->format('Y-m-d H:i:s') : null;

    if (!isset($routes[$route_id])) {
        // Initialize route entry
        $routes[$route_id] = [
            'route_id' => $route_id,
            'route_name' => $row['route_name'],
            'route_point' => $row['route_point'],
            'route_derviation' => $row['route_derviation'],
            'fleetid' => $row['fleetid'],
            'creationdate' => $row['creationdate'],
            'modificationdate' => $row['modificationdate'],
            'vehicles' => [],
        ];
    }

    if (!empty($row['vehicle_id'])) {
        $routes[$route_id]['vehicles'][] = $row['vehicle_id'];
    }
}

// Convert associative array to indexed array if needed
$routes = array_values($routes);

echo json_encode($routes);
exit;
















?>