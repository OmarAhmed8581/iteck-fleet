<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);





$FleetId = $_POST['FleetId'];

$dbhandle = crm_connection();
$connection_tracking = track_connection();



$query = "
    SELECT Distinct(B.V_ID )  ,B.OBJECTID, B.VEH_REG, B.V_ID AS [VEHICLE #]
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B with (NOLOCK) ON A.VehicleId = B.V_ID 
    INNER JOIN INSTALLATION i with (NOLOCK) ON i.V_ID = B.V_ID 
    INNER JOIN CUSTOMER cust with (NOLOCK) ON i.CUST_ID = cust.CUST_ID  
    LEFT JOIN CORPORATES c with (NOLOCK) ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s with (NOLOCK) ON B.V_ID = s.VEH_ID 
    WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 
    ORDER BY VEH_REG
";

$params = array($FleetId);
$result = sqlsrv_query($dbhandle, $query, $params);

$vehicle_list = array();
$response=array('Assigned'=>array(),'Unassigned'=>array());
if ($result) {
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $V_id = $row['VEHICLE #'];
 
         // Query to check for existing maintenance records for this vehicle
        $maintenanceQuery = "
          SELECT  distinct(s.ServicesTypeId) , [MaintenanceID]
                ,[V_id]
                ,[Reg]
				,s.ServicesName
                ,s.ServicesTypeId
                ,[MaintenaceEnd],
                ms.Mileages AS set_kilometer

            FROM [Tracking].[dbo].[MaintenanceSchedule] ms with (NOLOCK) join [Tracking].[dbo].ServicesType s  with (NOLOCK)
			on s.ServicesTypeId = ms.ServicesTypeId 
            WHERE V_id = ?
        ";

        $maintenanceParams = array($V_id);
        $maintenanceResult = sqlsrv_query($connection_tracking, $maintenanceQuery, $maintenanceParams);
        if ($maintenanceResult && sqlsrv_has_rows($maintenanceResult)) {
            // If maintenance records exist for this vehicle
            while ($maintenanceRow = sqlsrv_fetch_array($maintenanceResult, SQLSRV_FETCH_ASSOC)) {
               
                $VehicleMileageCalculateID = sqlsrv_prepare($connection_tracking, "SELECT  [VehicleMileageCalculateID],[VehicleID],ROUND(Distance, 0) AS running_kilometer ,[Datekey],[ServicesTypeId]FROM [Tracking].[dbo].[VehicleMileageCalculate] where VehicleID = ? and ServicesTypeId = ? ", [$V_id,$maintenanceRow['ServicesTypeId']]);
                if (sqlsrv_execute($VehicleMileageCalculateID)) {
                    if(sqlsrv_has_rows($VehicleMileageCalculateID)){
                        $VehicleMileageCalculateID =  sqlsrv_fetch_array($VehicleMileageCalculateID, SQLSRV_FETCH_ASSOC);
                     
                    }
                }
                $percentage =0;
                $min =0;
                $max =0;
                if($maintenanceRow['set_kilometer']>0){
                    if ($VehicleMileageCalculateID['running_kilometer'] > 0) {
                        $percentage = ($VehicleMileageCalculateID['running_kilometer'] / $maintenanceRow['set_kilometer']) * 100;
                    } else {
                        $percentage = 0;
                    }
                    $min = $VehicleMileageCalculateID['running_kilometer'];
                    $max =  $maintenanceRow['set_kilometer'];
                }
                else{
                    if($maintenanceRow['MaintenaceEnd']!=null){
                        $MaintenaceEnd = $maintenanceRow['MaintenaceEnd']->format('Y-m-d'); // The maintenance end date
                        $yesterdayDate = date('Y-m-d', strtotime('-1 day')); // Yesterday's date
                        $maintenanceEndTimestamp = strtotime($MaintenaceEnd); 
                        $yesterdayTimestamp = strtotime($yesterdayDate);

                        if ($maintenanceEndTimestamp > 0) {
                            $percentage = ($yesterdayTimestamp / $maintenanceEndTimestamp) * 100;
                        } else {
                            $percentage = 0;
                        }
                        $min = $yesterdayTimestamp;
                        $max =  $maintenanceEndTimestamp;
                    }
                    

                }

                if($maintenanceRow['MaintenaceEnd']!=null){
                    $maintenanceDatetime = $maintenanceRow['MaintenaceEnd'] ?? null;
                    $formattedDatetime = $maintenanceDatetime->format('Y-m-d');
                    $maintenanceRow['MaintenaceEnd'] = $formattedDatetime;
                }else{
                    $formattedDatetime = 'Duration not selected';
                    $maintenanceRow['MaintenaceEnd']  = $formattedDatetime;
                }
               

                $maintenanceRow['percentage']= round($percentage,2);
                $maintenanceRow['running_kilometer']= $VehicleMileageCalculateID['running_kilometer'];
                $maintenanceRow['min']= $min;
                $maintenanceRow['max']= $max;

               

            // Merge maintenanceRow with the existing $row and assign MaintenaceDatetime
                $response['Assigned'][$formattedDatetime][] = array_merge(
                    $row,
                    $maintenanceRow
                );

             
            }

        } 

        // No maintenance records found for this vehicle
        $response['Unassigned'][] = $row;
     
    }
    ksort($response['Assigned']);
    // echo json_encode($data);
} else {
    echo json_encode(array("error" => "Failed to execute query"));
}

echo json_encode($response);