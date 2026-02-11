<?php
 header("Access-Control-Allow-Origin: *");
 header("Content-Type: application/json"); 
require_once('../database.php');


 $appdbhandle1 = track_connection();
 
 $appdbhandle2 = crm_connection();
 
 $arr = [
    "message" => "", 
    "success" => true,  
    "data" => []  
];
if ($appdbhandle1 === false) {
    die(json_encode(["message" => "Connection failed","success"=> false, "errors" => sqlsrv_errors()]));
}
if (isset($_POST['fleetId'])) {
    $fleetId = $_POST['fleetId'];
    
    if (empty($fleetId)) {
        $arr['message'] = "A valid Fleet id is required";
        $arr['success'] = false;
    }else{
        $date =  date('Y-m-d H:i:s');
        $currentDate = new DateTime($date); 

        $stmt = sqlsrv_prepare($appdbhandle2, "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,B.BANK_ID,B.ENGINE ,B.CHASIS,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0 ORDER BY VEH_REG", [$fleetId]);
        if (sqlsrv_execute($stmt)) {
            $vehicle_arr=array();
            $vehicle_id = array();
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                array_push($vehicle_arr,$row['V_ID']);
                $vehicle_id[$row['V_ID']]  = $row['VEHICLE #'];
            }
            $vehicle_string = implode(',', $vehicle_arr);

            $vehiclestmt = sqlsrv_prepare($appdbhandle1, "SELECT [preinformationid]
            ,[vehicleid]
            ,[alertid]
            ,[alertname]
            ,[start]
            ,[end]
            ,[location]
            ,[comments]
            ,[is_active]
            ,[statusname]
            ,[status]
            ,[creationdate]
            FROM [Tracking].[dbo].[PreInformation]  with (NOLOCK)
            left join  Alert A  with (NOLOCK) on alerttype = A.alertid  
            left join PreInformationStatus  with (NOLOCK) on statusid = status
            where vehicleid in ($vehicle_string) order by creationdate desc");
            if (sqlsrv_execute($vehiclestmt)) {
                if (sqlsrv_has_rows($vehiclestmt)) {
                    $arr["success"] = true;
                    while ($vehiclerow = sqlsrv_fetch_array($vehiclestmt, SQLSRV_FETCH_ASSOC)) {
                        $statusname = isset($vehiclerow['statusname']) ? $vehiclerow['statusname'] : 'No Status';  
                        $statusname = trim($statusname); 
                        $statusname = preg_replace('/[^(\x20-\x7F)]*/', '', $statusname); 
                        $arr["data"][] = [
                            "preinformationid" => $vehiclerow['preinformationid'] ?? null,
                            "vehicleid" => $vehiclerow['vehicleid'] ?? null,
                            "alertname" => $vehiclerow['alertname'] ?? null,
                            "start" => isset($vehiclerow['start']) ? $vehiclerow['start']->format('Y-m-d g:i a') : null,
                            "end" => isset($vehiclerow['end']) ? $vehiclerow['end']->format('Y-m-d g:i a') : null,
                            "location" => $vehiclerow['location'] ?? null,
                            "comments" => $vehiclerow['comments'] ?? null,
                            "is_active" => $vehiclerow['is_active'] ?? null,
                            "statusname" => $statusname,
                            "creationdate" => isset($vehiclerow['creationdate']) ? $vehiclerow['creationdate']->format('Y-m-d') : null,
                            "VEH_REG" => $vehicle_id[$vehiclerow['vehicleid']],
                        ];    
                        
                        if ($currentDate > $vehiclerow['end'] && $vehiclerow['status'] != 2 && $vehiclerow['status'] != 3) {
                            $idsToUpdate[] = $vehiclerow['preinformationid'];
                        }

                    }
            
                    if (!empty($idsToUpdate)) {
                        $placeholders = implode(',', array_fill(0, count($idsToUpdate), '?'));
                        $updateQuery = "UPDATE [Tracking].[dbo].[PreInformation] SET status = 3, is_active = 0 WHERE preinformationid IN ($placeholders)";
                        $updateStmt = sqlsrv_prepare($appdbhandle1, $updateQuery, $idsToUpdate);
            
                        if ($updateStmt && sqlsrv_execute($updateStmt)) {
                            $arr['message'] = 'Updated ' . count($idsToUpdate) . ' records to completed.';
                        } else {
                            $arr['message'] = 'Failed to update records.';
                            $arr['errors'] = sqlsrv_errors();
                        }
                    }            
                }
            
            }


    } else {
        $arr["message"] = "Query execution failed";
        $arr["errors"] = sqlsrv_errors();
        $arr["success"] = false;
    }
    }
}else {
    $arr["message"] = "fleetId is required";
    $arr["success"] = false;
}

usort($arr["data"], function ($a, $b) {
    $startA = strtotime($a['start']) ?: 0;
    $startB = strtotime($b['start']) ?: 0;
    return $startB <=> $startA;
});


echo json_encode($arr);

?>
