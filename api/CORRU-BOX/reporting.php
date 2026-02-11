<?php 
include('database.php');
// include('func.php');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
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

$query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.BANK_ID,B.V_ID 
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    WHERE A.[FleetId] = 1665   AND B.OBJECTID <> 0 ORDER BY VEH_REG";
$params=array();
$vehicle_list=array();
$stmt = sqlsrv_prepare($connection_crm, $query, $params);
if($stmt && sqlsrv_execute($stmt))
{    $response=array();
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
        $temp=array();
        array_push($vehicle_list,(string) $row['V_ID']);
        $sub_query = "SELECT [GpsTime] , [Y] , [X] , [Speed] ,[Ignition],Angle     FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id = ?";
        $params=array($row['V_ID']);
        $stmt1 = sqlsrv_prepare($connection_tracking, $sub_query, $params);
        if ($stmt1 && sqlsrv_execute($stmt1)) {
            $row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC);
            if ($row1) {
                $veh_reg = $row["VEHICLE #"];

                $response[$veh_reg] = [
                    'vehicle_number' => $row['VEHICLE #'],  // Keep vehicle number as a property
                    'lat' => $row1['Y'],
                    'long' => $row1['X'],
                    'speed' => $row1['Speed'],
                    'timestamp' => $row1['GpsTime']->format('Y-m-d H:i:s'),
                    'engine_status' => ($row1['Ignition'] == 1) ? 'on' : 'off',
                    'vehicle_status' => 'N/A'
                ];

                if ($row1['Ignition'] == 1 && $row1['Speed'] >= 5) {
                    $response[$veh_reg]['vehicle_status'] = 'moving';
                } elseif ($row1['Ignition'] == 1 && $row1['Speed'] < 5) {
                    $response[$veh_reg]['vehicle_status'] = 'idle';
                } elseif ($row1['Ignition'] == 0) {
                    $response[$veh_reg]['vehicle_status'] = 'waiting';
                }
            }
        }
       
    }

    
}

header('Content-type: application/json');
echo json_encode($response);
die;


?>