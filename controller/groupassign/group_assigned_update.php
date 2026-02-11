<?php 
require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbhandle = crm_connection();


// Validate required POST data
if (!isset($_POST['WebTrackId'], $_POST['WebTrackPassword'], $_POST['IsEnabled'], $_POST['FleetTypeId'], $_POST['GroupLimit'], $_POST['fleetid'], $_POST['veh_id'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid input data", "status" => false]);
    exit();
}

// Prepare data for insertion
$webTrackId = $_POST['WebTrackId'];
$webTrackPassword = $_POST['WebTrackPassword'];
$isEnabled = $_POST['IsEnabled'];
$fleetTypeId = $_POST['FleetTypeId'];
$groupLimit = $_POST['GroupLimit'];
$fleetId = $_POST['fleetid'];
$veh_id = $_POST['veh_id'];
$reports = $_POST['reports'];
$veh_id = explode(",", $veh_id); // Convert comma-separated string to an array



if(count($veh_id)>0){

    $sql_delete = "delete from FleetVehicles where FleetId=?";
    $deleteStmt = sqlsrv_query($dbhandle, $sql_delete, [$fleetId]);
    if ($deleteStmt === false) {
        echo json_encode(["message" => "Error Delete FleetVehicles data", "error" => sqlsrv_errors(), "status" => false]);
        exit();
    }    
}
else{
    echo json_encode(["message" => "Please select vehicle list", "error" => sqlsrv_errors(), "status" => false]);
    exit();   
}


$update_sql   = "UPDATE FleetLogin 
        SET 
            WebTrackId = ?, 
            WebTrackPassword = ?, 
            IsEnabled = ?, 
            FleetTypeId = ?, 
            GroupLimit = ?,
            Report = ?
        WHERE FleetId = ?";

$updateParams = [$webTrackId, $webTrackPassword, $isEnabled, $fleetTypeId, $groupLimit,$reports ,  $fleetId];
$updateStmt = sqlsrv_query($dbhandle, $update_sql, $updateParams);

if ($updateStmt === false) {
    echo json_encode(["message" => "Error updating FleetLogin data", "error" => sqlsrv_errors(), "status" => false]);
    exit();
}





foreach ($veh_id as $vehicleId) {
    $vehicleSql = "INSERT INTO FleetVehicles (VehicleId, FleetId, CreationDate) VALUES (?, ?, GETDATE())";
    $vehicleParams = [$vehicleId, $fleetId];
    $vehicleStmt = sqlsrv_query($dbhandle, $vehicleSql, $vehicleParams);

    if ($vehicleStmt === false) {
        echo json_encode(["message" => "Error inserting vehicle into FleetVehicles", "error" => sqlsrv_errors(), "status" => false]);
        exit();
    }
}

echo json_encode(["message" => "FleetLogin and vehicle assignments updated successfully", "status" => true]);



?>