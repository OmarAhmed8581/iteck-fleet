<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$dbhandle = crm_connection();
$connection_tracking = track_connection();

$query1 = "
SELECT [ServicesTypeId],[ServicesName],[MinKm],[Maxkm]FROM [Tracking].[dbo].[ServicesType] where status = 0
";
$services_type = array();
$result1 = sqlsrv_query($connection_tracking, $query1);
$response=array();
if($result1){
    while($row = sqlsrv_fetch_array($result1, SQLSRV_FETCH_ASSOC)){
        $services_type[] = $row;
    }
} else {
    echo json_encode(array("error" => "Failed to execute query"));
}


$response=array(
    "Services_type" => $services_type,
);

echo json_encode($response);

?>