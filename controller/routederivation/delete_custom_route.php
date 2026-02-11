<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');


$dbhandle = crm_connection();
$route_id = $_POST["route_id"];

$sql_query = "delete from [ERP_Tracking].[dbo].[FleetRoutes] where route_id = ?";
$params = [$route_id];
$sql_stmt = sqlsrv_query($dbhandle,$sql_query,$params);

if ($sql_stmt){
   
            $assigned_vehicle_query = "delete from [ERP_Tracking].[dbo].[FleetRoutesAssigned] where [route_id] = ?";
            $params = [$route_id];
            $vehicle_stmt = sqlsrv_query($dbhandle,$assigned_vehicle_query,$params);
    
            if($vehicle_stmt){
                $response = ["success" => true, "message" => "Route deleted successfully"];
            }
            else{
                $response = ["success" => false, "message" => "Could not remove vehicle from the route",  "error" => sqlsrv_errors()];
                echo json_encode($response);
                exit;
            }   
}
else{
    $response = ["success" => false, "message" => "Could not delete the route",  "error" => sqlsrv_errors()];
    echo json_encode($response);
    exit;
}

echo json_encode($response);
exit;

?>