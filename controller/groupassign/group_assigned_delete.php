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

        $sql_delete = "delete from ERP_Tracking.dbo.FleetGroupAssigned where assignfleetid=?";
        $deleteStmt = sqlsrv_query($dbhandle, $sql_delete, [$fleetId]);
        
        if ($deleteStmt === false) {
            echo json_encode(["message" => "Error Delete FleetGroupAssigned data", "error" => sqlsrv_errors(), "status" => false]);
            exit();
        }


        $sql_delete = "update  ERP_Tracking.dbo.FleetLogin set IsEnabled = 0  where FleetId=?";
        $updateStmt = sqlsrv_query($dbhandle, $sql_delete, [$fleetId]);
        
        if ($updateStmt === false) {
            echo json_encode(["message" => "Error Update FleetLogin data", "error" => sqlsrv_errors(), "status" => false]);
            exit();
        }

        $arr['message'] = "Fleet User remove";
        $arr["success"] = true;
    }


}else {
    $arr["message"] = "fleetId is required";
    $arr["success"] = false;
}
echo json_encode($arr);