<?php 
include('database.php');
// include('func.php');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000);

$sub_query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,
    B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = 979  AND B.OBJECTID <> 0 ORDER BY VEH_REG";
$params=array();
$vehicle_list=array();
$stmt = sqlsrv_prepare($connection_crm, $sub_query, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
        $temp=array();
        array_push($vehicle_list,(string) $row['V_ID']);
    }
    $response=array();
    for ($i=0;$i<count($vehicle_list);$i++){
        $temp=array();
        $sub_query = "select Vehicle_RegistrationNo  , Vehicle_Make,Vehicle_Model , Vehicle_Device , Vehicle_DeviceSerial from ERP_Tracking.dbo.VehiclesDetails where Vehicle_Id  = ?";
        $params=array($vehicle_list[$i]);
        $stmt = sqlsrv_prepare($connection_crm, $sub_query, $params);
        if ($stmt && sqlsrv_execute($stmt)) {
            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            if ($row) {
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Make'] = $row['Vehicle_Make'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Model'] = $row['Vehicle_Model'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Device'] = $row['Vehicle_Device'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_DeviceSerial'] = $row['Vehicle_DeviceSerial'];

                $sub_query = "SELECT [GpsTime] , [Y] , [X]   FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id = ?";
                $params=array($vehicle_list[$i]);
                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if ($stmt && sqlsrv_execute($stmt)) {
                    $row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                    if ($row1) {
                        $response[$row['Vehicle_RegistrationNo']]['Date_time'] =$row1['GpsTime']->format('Y-m-d H:i:s');
                        $response[$row['Vehicle_RegistrationNo']]['Latitude'] = $row1['Y'];
                        $response[$row['Vehicle_RegistrationNo']]['Longitude'] = $row1['X'];
                        $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row1["Y"]."&lng=".$row1["X"]."");
                        $xml = json_decode($xml);
                        $response[$row['Vehicle_RegistrationNo']]['Address'] = $xml->location;


                    }
                }

            }
        } else {
            // Handle error
            die(print_r(sqlsrv_errors(), true));
        }
    }
    header('Content-type: application/json');
    echo json_encode($response);
    die;
}
    



?>