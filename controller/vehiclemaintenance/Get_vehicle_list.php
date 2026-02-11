<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$vehicle_list = array();


$FleetId = $_POST['FleetId'];

$dbhandle = crm_connection();
$connection_tracking = track_connection();

$query = "
    SELECT B.OBJECTID, B.VEH_REG, B.V_ID  AS [VEHICLE #]
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B with (NOLOCK) ON A.VehicleId = B.V_ID 
    INNER JOIN INSTALLATION i with (NOLOCK) ON i.V_ID = B.V_ID 
    INNER JOIN CUSTOMER cust with (NOLOCK) ON i.CUST_ID = cust.CUST_ID  
    LEFT JOIN CORPORATES c with (NOLOCK) ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s with (NOLOCK) ON B.V_ID = s.VEH_ID 
    WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 
    ORDER BY VEH_REG
";

$params = array($FleetId);
$result = sqlsrv_query($dbhandle, $query, $params);



if ($result) {
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $vehicle_list[] = $row;
    }
    // echo json_encode($data);
} else {
    echo json_encode(array("error" => "Failed to execute query"));
}

// service type 
$query1 = "
SELECT TOP (1000) [ServicesTypeId]
,[ServicesName],[MinKm]
      ,[Maxkm]
FROM [Tracking].[dbo].[ServicesType] with (NOLOCK) where status = 0
";
$services_type = array();
$result1 = sqlsrv_query($connection_tracking, $query1);
if($result1){
    while($row = sqlsrv_fetch_array($result1, SQLSRV_FETCH_ASSOC)){
        $services_type[] = $row;
    }
} else {
    echo json_encode(array("error" => "Failed to execute query"));
}
$response=array(
    "Services_type" => $services_type,
    "Vehicle_list" => $vehicle_list
);

echo json_encode($response);

sqlsrv_close($dbhandle);
sqlsrv_close($connection_tracking);
?>
