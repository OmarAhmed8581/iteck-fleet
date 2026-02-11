<?php 
include('database.php');
// include('func.php');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000);

function isPointInPolygon($point, $polygon) {
    $x = $point[0];
    $y = $point[1];
    $inside = false;
    $numPoints = count($polygon);

    for ($i = 0, $j = $numPoints - 1; $i < $numPoints; $j = $i++) {
        $xi = $polygon[$i][0];
        $yi = $polygon[$i][1];
        $xj = $polygon[$j][0];
        $yj = $polygon[$j][1];

        $intersect = (($yi > $y) != ($yj > $y)) &&
                     ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
        if ($intersect) {
            $inside = !$inside;
        }
    }
    return $inside;
}


$FleetId = $_GET['FleetId'];
$zoneQuery = "SELECT 
                z.Name, 
                '[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
            FROM 
                [tavl2].[tavl].[Zone] z
            JOIN 
                [tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
            WHERE 
                z.Name LIKE '%SWK%'
            GROUP BY 
                z.Name";

$stmt = sqlsrv_query($connection_tavl, $zoneQuery);
$zones = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $zoneName = $row['Name'];
    $polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
    $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
}


$query = "SELECT B.OBJECTID, B.VEH_REG AS [VEHICLE #], B.BANK_ID, B.V_ID 
          FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
          INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
          WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 
          ORDER BY VEH_REG";

$params = [$FleetId];
$stmt = sqlsrv_query($connection_crm, $query, $params);
$response = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $vehicleId = $row['V_ID'];
    $vehicleReg = $row['VEHICLE #'];
    // Fetch vehicle location
    $sub_query = "SELECT Y, X FROM Tracking.dbo.VehicleLastLocation WHERE V_Id = ? AND Speed = ?";
    $params = [$vehicleId, 0];
    $stmt1 = sqlsrv_prepare($connection_tracking, $sub_query, $params);
    sqlsrv_execute($stmt1);
    $vehicleLocation = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC);

    if (!$vehicleLocation) {
        continue; // Skip if no location found
    }

    $vehicleCoords = [(float)$vehicleLocation['X'], (float)$vehicleLocation['Y']];
    
    $foundZone = false;

    // Step 3: Check if vehicle is inside any zone
    foreach ($zones as $zone) {
        if (isPointInPolygon($vehicleCoords, $zone['polygon'])) {
            $zoneName = $zone['name'];
            if (!isset($response[$zoneName])) {
                $response[$zoneName] = [];
            }
         
            $response[$zoneName][] = ['lat' => $vehicleCoords[1], 'long' => $vehicleCoords[0], 'reg' => $vehicleReg];

            $foundZone = true;
            break; // Stop checking after finding the first matching zone
        }
    }

    // If the vehicle is not in any zone, optionally track it under "Outside all zones"
    // if (!$foundZone) {
    //     if (!isset($response['Outside all zones'])) {
    //         $response['Outside all zones'] = [];
    //     }
    //     $response['Outside all zones'][] = $vehicleReg;
    // }
}

// Return JSON response

echo json_encode($response);
die;
?>