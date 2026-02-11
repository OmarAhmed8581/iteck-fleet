<?php
require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbhandle = crm_connection();

if (isset($_POST['fleetId'])) {
    $fleetId = $_POST['fleetId'];
    
    if (empty($fleetId)) {
        $arr['message'] = "A valid Fleet id is required";
        $arr["success"] = false;
    }else{
        $stmt = sqlsrv_prepare($dbhandle, "select * from ERP_Tracking.dbo.FleetLogin where FleetId = ?", [$fleetId]);
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $arr["data"] = [
                    "FleetId" => $result['FleetId'],
                    "WebTrackId"=> $result['WebTrackId'],
                    "WebTrackPassword"=> $result['WebTrackPassword'],
                    "IsEnabled"=> $result['IsEnabled'],
                    "GroupLimit"=> $result['GroupLimit'],
                    "FleetTypeId"=> $result['FleetTypeId'],
                ];

                $report = $result['Report'];
                $arr['data']['report'] = explode(',',$report);
                
            
                $vehiclestmt = sqlsrv_prepare($dbhandle,"select V_ID,VEH_REG from VEHICLES where V_ID in (select VehicleId from FleetVehicles where FleetId = ?)", [$fleetId]);
                if (sqlsrv_execute($vehiclestmt)) {
                    while ($row = sqlsrv_fetch_array($vehiclestmt, SQLSRV_FETCH_ASSOC)) {
                        $arr["data"]['vehicles'][] = $row;
                    }
                }
            }
        }
        else {
           $arr["message"] = "Query execution failed";
           $arr["errors"] = sqlsrv_errors();
           $arr["success"] = false;
        }
    }
}else {
    $arr["message"] = "fleetId is required";
    $arr["success"] = false;
}
echo json_encode($arr);

?>