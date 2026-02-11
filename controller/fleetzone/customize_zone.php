<?php

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = crm_connection();
 
$arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

if (empty($conn)) {
    die(json_encode(["message" => "Connection failed", "errors" => sqlsrv_errors()]));
}else{
    if($_POST['type'] == 'add'){
        add($conn,$arr);
    }
}

function add($conn,&$arr){

    $name = $_POST['name'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';
    $vehicleList = $_POST['vehicleList'] ?? '';
    $pologonRaw = $_POST['pologon'] ?? '';
    $color = $_POST['color'] ?? '#FF0000';
    $pologonArray = json_decode($pologonRaw, true);
    // $DateCreated = date("Y-m-d H:i:s");
    if(isset($_FILES['picture'])) {
        $picture = file_get_contents($_FILES['picture']['tmp_name']);
    }
    $errors = [];
    if(empty($name)){
        $errors['name'] = 'driver name cannot be empty'; 
    }
    if(empty($fleetid)){
        $errors['fleetid'] = 'fleetid cannot be empty'; 
    }
    if(empty($vehicleList)){
        $errors['vehicleList'] = 'vehicleList cannot be empty'; 
    }
    if(empty($pologonArray)){
        $errors['pologon'] = 'pologon cannot be empty'; 
    }
    if(empty($errors)){
        $sql = "INSERT INTO [ERP_Tracking].[dbo].[Fleetzone] (Name, Fleetid, DateCreated ,ZoneColor ) OUTPUT INSERTED.ZoneId VALUES (?, ?, getDate(),?)";
        $params = [$name, $fleetid,$color];
        $stmt = sqlsrv_prepare($conn, $sql, $params);

        if ($stmt && sqlsrv_execute($stmt)) {
            $Fleetzoneid = null;
            if (sqlsrv_fetch($stmt)) {
                $Fleetzoneid = sqlsrv_get_field($stmt, 0);
            }

            if ($Fleetzoneid !== null) {
                vehiclelist($conn, $arr, $Fleetzoneid,$vehicleList);
                pologon($conn, $arr, $Fleetzoneid,$pologonArray);

                $arr['message'] = "Data inserted successfully in fleetzone with ID: $Fleetzoneid";
                $arr['success'] = true;
            } else {
                $arr['message'] = "Failed to retrieve inserted ID.";
                $arr['success'] = false;
            }
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }else{
        $errorMessages = "Error: ";
        foreach ($errors as $field => $error) {
            $errorMessages .= "$field: $error; "; 
        }
        $errorMessages = rtrim($errorMessages, "; ");
        $arr["message"] = $errorMessages;    
    }
}
  
function vehiclelist($conn,&$arr,$Fleetzoneid,$vehicleList){
    $vehicles = explode(',', $vehicleList);
    foreach ($vehicles as $vehicleId) {
        $sql = "INSERT INTO [ERP_Tracking].[dbo].[FleetZoneAssigned] (route_id, vehicle_id) VALUES (?, ?)";
        $params = [$Fleetzoneid, $vehicleId];
        $stmt = sqlsrv_prepare($conn, $sql, $params);

        if (!$stmt || !sqlsrv_execute($stmt)) {
            $arr["message"] = "Failed to insert vehicle with ID $vehicleId";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
            return; 
        }
    }

    $arr['message'] = "All vehicles inserted successfully in FleetZoneAssigned";
}


function pologon($conn, &$arr, $Fleetzoneid, $pologon) {
    if (!is_array($pologon)) {
        $arr['message'] = "Invalid polygon data";
        $arr['success'] = false;
        return;
    }

    foreach ($pologon as $index => $coords) {
        if (!is_array($coords) || count($coords) < 2) {
            $arr['message'] = "Invalid coordinate at index $index";
            $arr['success'] = false;
            return;
        }

        $y = $coords[0];
        $x = $coords[1];
        $order = $index + 1; 

        $sql = "INSERT INTO [ERP_Tracking].[dbo].[PolygonZone] (FleetZoneId, [Order], X, Y) VALUES (?, ?, ?, ?)";
        $params = [$Fleetzoneid, $order, $x, $y];

        $stmt = sqlsrv_prepare($conn, $sql, $params);
        if (!$stmt || !sqlsrv_execute($stmt)) {
            $arr["message"] = "Failed to insert polygon point at order $order";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
            return;
        }
    }

    $arr['message'] = "Polygon data inserted successfully";
    $arr['success'] = true;
}


echo json_encode($arr);
?>