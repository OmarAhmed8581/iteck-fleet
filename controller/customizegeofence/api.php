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
    }else if($_POST['type'] == 'view'){
        view($conn,$arr);
    }else if($_POST['type'] == 'update'){
        update($conn,$arr);
    }else if($_POST['type'] == 'delete'){
        delete($conn,$arr);
    }
}

function delete($conn, &$arr) {
    
    $zoneid = $_POST['zoneid'] ?? 0;
    if ($zoneid == 0) {
        $arr['status'] = 'error';
        $arr['message'] = 'Invalid Zone ID.';
        return;
    }
    try {
        
        // First delete from FleetZoneAssigned
        $sql1 = "DELETE FROM [ERP_Tracking].[dbo].[FleetZoneAssigned] WHERE zone_assigned_id = ?";
        $params = [$zoneid];
        $stmt1 = sqlsrv_prepare($conn, $sql1, $params);
        if (!$stmt1 || !sqlsrv_execute($stmt1)) {
            throw new Exception('Failed to delete from FleetZoneAssigned');
        }
        // Then delete from Fleetzone
        $sql2 = "DELETE FROM [ERP_Tracking].[dbo].[Fleetzone] WHERE ZoneId = ?";
        $stmt2 = sqlsrv_prepare($conn, $sql2, $params);
        if (!$stmt2 || !sqlsrv_execute($stmt2)) {
            throw new Exception('Failed to delete from Fleetzone');
        }
        // Commit transaction if both succeed
        sqlsrv_commit($conn);
        $arr['success'] = true;
        $arr['message'] = 'Zone and assigned records deleted successfully.';
        

    } catch (Exception $e) {
        sqlsrv_rollback($conn);
        $arr['success'] = False;
        $arr['message'] = 'Zone and assigned records not deleted';
    }
}

function add($conn,&$arr){

    $name = $_POST['name'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';
    $vehicleList = $_POST['vehicleList'] ?? '';
    $pologonRaw = $_POST['pologon'] ?? '';
    $color = $_POST['color'] ?? '#FF0000';
    $pologonArray = json_decode($pologonRaw, true);
    $cordinates = $_POST['cordinates'] ?? '';
    $radius = $_POST['radius'] ?? '';
    // $DateCreated = date("Y-m-d H:i:s");
    $errors = [];
   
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
        $countSql = "SELECT COUNT(*) AS ZoneCount 
                     FROM [ERP_Tracking].[dbo].[Fleetzone] 
                     WHERE Fleetid = ?";
        $countStmt = sqlsrv_query($conn, $countSql, [$fleetid]);

        if ($countStmt && ($row = sqlsrv_fetch_array($countStmt, SQLSRV_FETCH_ASSOC))) {
            if ($row['ZoneCount'] >= 20) {
                $arr["success"] = false;
                $arr["message"] = "Zone Fence exceeded.";
                return;
            }
        } else {
            $arr["success"] = false;
            $arr["message"] = "Failed to check fleet zone count.";
            $arr["errors"]  = sqlsrv_errors();
            return;
        }

        $sql = "INSERT INTO [ERP_Tracking].[dbo].[Fleetzone] (Name, Fleetid, DateCreated ,ZoneColor, radius, cordinates , isActive ) OUTPUT INSERTED.ZoneId VALUES (?, ?, getDate(),?, ?, ?,?)";
        $params = [$name, $fleetid,$color, $radius, $cordinates,1];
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

function update($conn, &$arr) {
    $zoneId = $_POST['zoneId'] ?? 0;
    if ($zoneId == 0) {
        $arr['status'] = 'error';
        $arr['message'] = 'Invalid Zone ID.';
        return;
    }
    $name = $_POST['name'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';
    $vehicleList = $_POST['vehicleList'] ?? '';
    $pologonRaw = $_POST['pologon'] ?? '';
    $color = $_POST['color'] ?? '#FF0000';
    $pologonArray = json_decode($pologonRaw, true);
    $cordinates = $_POST['cordinates'] ?? '';
    $radius = $_POST['radius'] ?? '';

    $errors = [];

    if (empty($zoneId)) {
        $errors['zoneId'] = 'zoneId cannot be empty';
    }
    if (empty($fleetid)) {
        $errors['fleetid'] = 'fleetid cannot be empty';
    }
    if (empty($vehicleList)) {
        $errors['vehicleList'] = 'vehicleList cannot be empty';
    }
    if (empty($pologonArray)) {
        $errors['pologon'] = 'pologon cannot be empty';
    }

    if (!empty($errors)) {
        $errorMessages = "Error: ";
        foreach ($errors as $field => $error) {
            $errorMessages .= "$field: $error; ";
        }
        $arr["message"] = rtrim($errorMessages, "; ");
        $arr["success"] = false;
        return;
    }

    // Begin Transaction
    sqlsrv_begin_transaction($conn);

    try {
        // 1. Update Fleetzone
        $sql = "UPDATE [ERP_Tracking].[dbo].[Fleetzone] 
                SET Name = ?, Fleetid = ?, ZoneColor = ?, radius = ?, cordinates = ?
                WHERE ZoneId = ?";
        $params = [$name, $fleetid, $color, $radius, $cordinates, $zoneId];
        $stmt = sqlsrv_prepare($conn, $sql, $params);

        if (!$stmt || !sqlsrv_execute($stmt)) {
            throw new Exception("Failed to update Fleetzone: " . print_r(sqlsrv_errors(), true));
        }

        // 2. Update FleetZoneAssigned (delete + insert new)
        $delVehicleSql = "DELETE FROM [ERP_Tracking].[dbo].[FleetZoneAssigned] WHERE route_id = ?";
        $delStmt = sqlsrv_prepare($conn, $delVehicleSql, [$zoneId]);
        if (!$delStmt || !sqlsrv_execute($delStmt)) {
            throw new Exception("Failed to delete old vehicles: " . print_r(sqlsrv_errors(), true));
        }

        vehiclelist($conn, $arr, $zoneId, $vehicleList);

        if ($arr['success'] === false) {
            throw new Exception("Vehicle insert failed");
        }

        // 3. Update PolygonZone (delete + insert new)
        $delPolygonSql = "DELETE FROM [ERP_Tracking].[dbo].[PolygonZone] WHERE FleetZoneId = ?";
        $delPolyStmt = sqlsrv_prepare($conn, $delPolygonSql, [$zoneId]);
        if (!$delPolyStmt || !sqlsrv_execute($delPolyStmt)) {
            throw new Exception("Failed to delete old polygon data: " . print_r(sqlsrv_errors(), true));
        }

        pologon($conn, $arr, $zoneId, $pologonArray);

        if ($arr['success'] === false) {
            throw new Exception("Polygon insert failed");
        }

        // Commit transaction if everything is good
        sqlsrv_commit($conn);
        $arr["success"] = true;
        $arr["message"] = "Zone updated successfully with ID: $zoneId";

    } catch (Exception $e) {
        sqlsrv_rollback($conn);
        $arr["success"] = false;
        $arr["message"] = $e->getMessage();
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
    $arr['success'] = true;
    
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

function view($conn,&$arr){
    if(isset($_POST['fleetid'])){
        $fleetid = $_POST['fleetid'];
        $stmt = sqlsrv_prepare(
            $conn,
            "SELECT * 
             FROM [ERP_Tracking].[dbo].[Fleetzone] fz 
             LEFT JOIN [ERP_Tracking].[dbo].[FleetZoneAssigned] fza ON fz.ZoneId = fza.route_id
             LEFT JOIN [ERP_Tracking].[dbo].[PolygonZone] pz ON fz.ZoneId = pz.FleetZoneId
             WHERE fleetid = ? and isActive= 1 ",
            [$fleetid]
        );
        
        $arr = ["success" => false, "data" => []];
        
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            $zones = [];
        
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $zoneId = $result['ZoneId'];
        
                if (!isset($zones[$zoneId])) {
                    $zones[$zoneId] = [
                        "ZoneId"       => $result['ZoneId'],
                        "Name"         => $result['Name'],
                        "Fleetid"      => $result['Fleetid'],
                        "Route"        => $result['Route'] ?? null,
                        "DateCreated"  => isset($result['DateCreated']) ? $result['DateCreated']->format('Y-m-d H:i:s') : null,
                        "LastUpdated"  => isset($result['LastUpdated']) ? $result['LastUpdated']->format('Y-m-d H:i:s') : null,
                        "ZoneColor"    => $result['ZoneColor'],
                        "isActive"     => $result['isActive'],
                        "route_id"     => $result['route_id'] ?? null,
                        "radius"       => $result['radius'] ?? null,
                        "cordinates"   => $result['cordinates'] ?? null,
                        "vehicles"      => [],
                        "Polygon"      => [], 
                    ];
                }
        
                if (!empty($result['PolygonZoneId'])) {
                    $zones[$zoneId]["Polygon"][] = [
                        "polygonZoneId" => $result['PolygonZoneId'],
                        "Order"         => $result['Order'] ?? null,
                        "X"             => $result['X'] ?? null,
                        "Y"             => $result['Y'] ?? null,
                    ];
                }
                if (!empty($result['vehicle_id'])) {
                    $zones[$zoneId]["vehicles"][$result['vehicle_id']] = $result['vehicle_id'];
                }
            }
        
            foreach ($zones as &$zone) {
                $zone["vehicles"] = array_values($zone["vehicles"]);
            }
        
            $arr["data"] = array_values($zones);
        }else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
        if (empty($arr["data"])) {
            $arr["message"] = "No Data";
            $arr["success"] = false;
        }
    }else{
        $arr["message"] = "Fleet id is required!";
        $arr["success"] = false;
    }
}


echo json_encode($arr);
?>