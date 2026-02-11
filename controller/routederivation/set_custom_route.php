<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');


$dbhandle = crm_connection();

$route_name = $_POST["route_name"];
$route_point = $_POST["route_point"];
$route_deviation = $_POST["route_derviation"];

$fleet_id = $_POST["fleetid"];
$vehicle_ids_str = $_POST["vehicle_id"];
$vehicle_ids = explode(",",$vehicle_ids_str);


$sql_query = "insert into [ERP_Tracking].[dbo].[FleetRoutes]   ([route_name]
      ,[route_point]
      ,[route_derviation]
      ,[fleetid]
      ,[creationdate]
     )
        OUTPUT INSERTED.route_id
      Values (?,?,?,?,GETDATE())";
$params = [$route_name,$route_point,$route_deviation,$fleet_id];
$sql_stmt = sqlsrv_query($dbhandle,$sql_query,$params);

if ($sql_stmt){
    $insertedData = sqlsrv_fetch_array($sql_stmt, SQLSRV_FETCH_ASSOC);
    foreach($vehicle_ids as $vehicle_id){
            $assigned_vehicle_query = "insert into [ERP_Tracking].[dbo].[FleetRoutesAssigned] ([route_id]
            ,[vehicle_id]
            )
            Values (?,?)";
            $params = [$insertedData["route_id"],$vehicle_id];
            $vehicle_stmt = sqlsrv_query($dbhandle,$assigned_vehicle_query,$params);
    
            if($vehicle_stmt){
                $response = ["success" => true, "message" => "Route added successfully"];
            }
            else{
                $response = ["success" => false, "message" => "Could not assign vehicle to the route",  "error" => sqlsrv_errors()];
                echo json_encode($response);
                exit;
            }
    }
    
}
else{
    $response = ["success" => false, "message" => "Could not save the route",  "error" => sqlsrv_errors()];
    echo json_encode($response);
    exit;
}

echo json_encode($response);
exit;
  


?>