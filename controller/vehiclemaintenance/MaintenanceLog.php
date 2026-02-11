<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);





$FleetId = $_POST['FleetId'];

$dbhandle = crm_connection();
$connection_tracking = track_connection();



$query = "
    SELECT B.OBJECTID, B.VEH_REG, B.V_ID AS [VEHICLE #]
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B with (NOLOCK) ON A.VehicleId = B.V_ID 
    INNER JOIN INSTALLATION i with (NOLOCK) ON i.V_ID = B.V_ID 
    INNER JOIN CUSTOMER cust with (NOLOCK) ON i.CUST_ID = cust.CUST_ID  
    LEFT JOIN CORPORATES c with (NOLOCK) ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s with (NOLOCK) ON B.V_ID = s.VEH_ID 
    WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 
    ORDER BY VEH_REG
";
$params=array($FleetId);
$stmt = sqlsrv_prepare($dbhandle, $query, $params);
$response=array();
$vehicle_id = array();
if($stmt && sqlsrv_execute($stmt))
{ 
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
        array_push($vehicle_id,$row['VEHICLE #']);
        // array_push($response,$temp);
    }
}

$vehicle_id = join(",",$vehicle_id);

$query = "
   SELECT 
      M.[MaintenaceStart]
      ,M.[MaintenaceEnd]
      ,M.[Mileages],M.[Reg],
	  S.[ServicesName]
  FROM [Tracking].[dbo].[MaintenanceSchedule] AS M 
  inner JOIN [Tracking].[dbo].[ServicesType] as S on
   M.[ServicesTypeId] = S.[ServicesTypeId] where M.V_id in  ($vehicle_id) order by M.[Reg] Asc
";

$params = array();
$result = sqlsrv_query($connection_tracking, $query, $params);

$vehicle_list = array();
$response=array();
if ($result) {
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $temp=array();
        $temp['MaintenaceStart'] = $row['MaintenaceStart'] ? $row['MaintenaceStart']->format('Y-m-d H:i:s') : 'Duration Not Selected'; 
        $temp['MaintenaceEnd'] = $row['MaintenaceEnd'] ? $row['MaintenaceEnd']->format('Y-m-d H:i:s') : 'Duration Not Selected'; 
        $temp['Mileages'] = $row['Mileages'];
        $temp['Reg'] = $row['Reg'];
        $temp['ServicesName'] = $row['ServicesName'];
        array_push($response,$temp);
    }
   
    // echo json_encode($data);
} else {
    echo json_encode(array("error" => "Failed to execute query"));
}

echo json_encode($response);