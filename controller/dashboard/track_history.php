<?php

// require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// $connection_tracking = track_connection();

function getBetweenDates($startDate, $endDate)
{
    $rangArray = [];
        
    $startDate = strtotime($startDate);
    $endDate = strtotime($endDate);
         
    for ($currentDate = $startDate; $currentDate <= $endDate; 
                                    $currentDate += (86400)) {
                                            
        $date = date('Y-m-d', $currentDate);
        $rangArray[] = $date;
    }

    return $rangArray;
}


$vehicle_list = array();
$vehicle_id=$_POST['veh_id'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$fleetid = $_POST['fleetid'];

$s = explode(" ",$start_time);
                            
$e = explode(" ",$end_time);
$dates = getBetweenDates($s[0], $e[0]);


// $dates=tablecheck($connection_tracking,$dates);



$fastapi_url = "http://192.168.20.244:999/triphistorysmooth";
$params = http_build_query([
    'start_time' => $start_time,
    'end_time' => $end_time,
    'vehicle_id' => $vehicle_id,
    'dates' => json_encode($dates),
    'fleetid' => $fleetid,
]);

$response = file_get_contents($fastapi_url . '?' . $params);
$body = json_decode($response, true);




$response=array();
$response['trip']  = $body['data']['trip'];
$response['polyline']  = $body['data']['polyline'];
$response['stops']  = $body['data']['stops'];
ob_start();
    header('Content-type: application/json');
    echo json_encode($response);
    header("Connection: close");
    header("Content-length: " . (string)ob_get_length());
    ob_end_flush();
    die;



?>
