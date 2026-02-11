<?php  
require_once('database_func.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('func.php');

$dbhandle = crm_connection();
$connection_tracking = track_connection();
// $st = date("Y-m-d 00:00:00", strtotime("-1 day"));
// $et = date("Y-m-d 23:59:59", strtotime("-1 day"));

$st = $_GET['st'];
$et = $_GET['et'];
$s = explode(" ",$st);               
$e = explode(" ",$et);
$dates = getBetweenDates($s[0],$e[0]);


$query = "
    SELECT Distinct(B.V_ID )  ,B.OBJECTID, B.VEH_REG, B.V_ID AS [VEHICLE #]
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B with (NOLOCK) ON A.VehicleId = B.V_ID 
    INNER JOIN INSTALLATION i with (NOLOCK) ON i.V_ID = B.V_ID 
    INNER JOIN CUSTOMER cust with (NOLOCK) ON i.CUST_ID = cust.CUST_ID  
    LEFT JOIN CORPORATES c with (NOLOCK) ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s with (NOLOCK) ON B.V_ID = s.VEH_ID 
    WHERE A.[FleetId] = 789 AND B.OBJECTID <> 0 
    ORDER BY VEH_REG
";
$currentdate = date('Y-m-d');
$response=array();
$result = sqlsrv_query($dbhandle, $query);
if ($result) {
    while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
        $V_id = $row['VEHICLE #'];
        $obj_id = $row['OBJECTID'];
        $reg = $row['VEH_REG'];

        $fuel_avg = get_fuel_avg($dbhandle,$obj_id);
       
        $fuel_prices = get_fuel_prices($dbhandle,$currentdate);
        
        $mileage = report_tracking($connection_tracking,$st,$et,$V_id,$dates,$fuel_avg,$fuel_prices);
        $response[$reg] = round($mileage,2);
        
    }
}
else{
    echo "Errror fetching mileage";
}

echo json_encode($response);



?> 