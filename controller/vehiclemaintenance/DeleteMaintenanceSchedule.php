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
$veh_id= $_POST['veh_id'];
$ServiceTypeId= $_POST['ServiceTypeId'];
$sql = "
    Delete [Tracking].[dbo].[MaintenanceSchedule]
    WHERE V_id = ? AND ServicesTypeId = ?
";
$stmt = sqlsrv_prepare($connection_tracking, $sql, array(
    $veh_id, 
    $ServiceTypeId
));
if (sqlsrv_execute($stmt)) {
    $response["success"] = true;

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

    
} else {
    $response["success"] = false;
    $response["message"] = "Could not insert for vehicle `$Reg`";
    echo $response;
    print_r(sqlsrv_errors());
    exit;
}

$response["message"] = "Vehicle Maintenance has been Deleted";
echo json_encode($response);

?>