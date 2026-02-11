<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbhandle = crm_connection();
$connection_tracking = track_connection();

$mileages = $_POST['mileages'];
$MaintenanceEnd= $_POST['MaintenanceEnd'];
$ServiceTypeId =  $_POST['ServiceTypeId'];
$FleetId= $_POST['FleetId'];
$veh_id= $_POST['veh_id'];
$veh_id = explode(",",$veh_id);
$vehicles = $_POST['vehicles_reg'];
$vehicle_list = explode(",",$vehicles);
$type = "web";
$Servicename = $_POST['service_name'] ?? null ;  

if ($ServiceTypeId == 3){
    $insert = "
    INSERT INTO [Tracking].[dbo].[ServicesType]
        ([ServicesName],[MinKm],[Maxkm],[status])
    VALUES (?,0,0,1);
    SELECT SCOPE_IDENTITY() as scope;
    ";
    $insert = sqlsrv_prepare($connection_tracking, $insert, array(
        &$Servicename, // ZoneGroupId
    ));
    if (sqlsrv_execute($insert)) {
        if (sqlsrv_next_result($insert)) {
            $row = sqlsrv_fetch_array($insert, SQLSRV_FETCH_ASSOC);
            if ($row && isset($row['scope'])) {
                $ServiceTypeId = $row['scope'];
            }
        }
    }
    
}
$query1 = "SELECT [Reg],[ServicesTypeId] FROM [Tracking].[dbo].[MaintenanceSchedule]";
$result = sqlsrv_query($connection_tracking, $query1);
$existing = array();
$response = array();
while($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)){

    $veh_reg = $row['Reg'];
    $service = $row['ServicesTypeId'];

    if (!isset($existing[$veh_reg])) {
        $existing[$veh_reg] = [];
    }
    $existing[$veh_reg] = [
        "service" => $service,
    ];
}

foreach ($veh_id as $index => $veh_id) {
    $Reg = $vehicle_list[$index];
    // Check if the vehicle already has the service type
    $check_sql = "
        SELECT V_id, ServicesTypeId 
        FROM [Tracking].[dbo].[MaintenanceSchedule] 
        WHERE V_id = ? AND ServicesTypeId = ?
    ";
    $check_stmt = sqlsrv_prepare($connection_tracking, $check_sql, array(&$veh_id, &$ServiceTypeId));
    sqlsrv_execute($check_stmt);
    
    if (sqlsrv_fetch($check_stmt)) {
        // If record exists, perform UPDATE

        if($MaintenanceEnd==''){
            $MaintenanceEnd = null;
        }
        $update_sql = "
            UPDATE [Tracking].[dbo].[MaintenanceSchedule] 
            SET MaintenaceEnd = ?, Mileages = ?, [Fleet/APP_id] = ?, type = ?, 
            ModifyDate = GETDATE(), ModifyBy = ? ,defaultSet = 0
            WHERE V_id = ? AND ServicesTypeId = ?
        ";
        $update_stmt = sqlsrv_prepare($connection_tracking, $update_sql, array(
            &$MaintenanceEnd, 
            &$mileages, 
            &$FleetId, 
            &$type, 
            &$FleetId, 
            &$veh_id, 
            &$ServiceTypeId
        ));
        if (sqlsrv_execute($update_stmt)) {


            if ($mileages==0){

                // It only occur when Mileages is 0
                $sql = "
                Delete [Tracking].[dbo].[VehicleMileageCalculate]
                    WHERE VehicleID = ? AND ServicesTypeId = ?
                ";
                $stmt = sqlsrv_prepare($connection_tracking, $sql, array(
                    $veh_id, 
                    $ServiceTypeId
                ));
            
                if (sqlsrv_execute($stmt)) {
                    $response["success"] = true;
                }
            }
            else{
                $response["success"] = true;
            }


        } else {
            $response["success"] = false;
            $response["message"] = "Could not update for vehicle `$Reg`";
            echo json_encode($response);
            print_r(sqlsrv_errors());
            exit;
        }
    } else {
        // If record does not exist, perform INSERT
        $insert_sql = "
            INSERT INTO [Tracking].[dbo].[MaintenanceSchedule] 
            (V_id, Reg, ServicesTypeId, MaintenaceStart, MaintenaceEnd, Mileages, 
            CreationDate, CreationBy, [Fleet/APP_id], type,attempt,defaultSet) 
            VALUES (?, ?, ?, GETDATE(), ?, ?, GETDATE(), ?, ?, ?,0,0)
        ";
        $insert_stmt = sqlsrv_prepare($connection_tracking, $insert_sql, array(
            &$veh_id, 
            &$Reg, 
            &$ServiceTypeId, 
            &$MaintenanceEnd, 
            &$mileages, 
            &$FleetId, 
            &$FleetId, 
            &$type,
        ));
        if (sqlsrv_execute($insert_stmt)) {
            $response["success"] = true;
        } else {
            $response["success"] = false;
            $response["message"] = "Could not insert for vehicle `$Reg`";
            echo json_encode($response);
            print_r(sqlsrv_errors());
            exit;
        }

        
        $insert_sql = "
            INSERT INTO [Tracking].[dbo].[VehicleMileageCalculate] 
            (VehicleID, Distance, Datekey , ServicesTypeId) 
            VALUES (?, 0, GETDATE(), ?)
        ";
        $insert_stmt = sqlsrv_prepare($connection_tracking, $insert_sql, array(
            &$veh_id,
            &$ServiceTypeId, 
        ));
        if (sqlsrv_execute($insert_stmt)) {
            $response["success"] = true;
        } else {
            $response["success"] = false;
            $response["message"] = "Could not insert for vehicle `$Reg`";
            echo json_encode($response);
            print_r(sqlsrv_errors());
            exit;
        }



    }
}
$response["message"] = "Vehicle Maintenance has been Schedule";
echo json_encode($response);

?>