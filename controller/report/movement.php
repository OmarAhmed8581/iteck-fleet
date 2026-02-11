<?php

include('func_excel.php');

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);


$objectids = filter($_GET['objectids']);
$vehicle_id = filter($_GET['vehicle_id']);
$st = filter($_GET['st']);
$et = filter($_GET['et']);
$count=0;
$s = explode(" ",$st);               
$e = explode(" ",$et);
$dates = getBetweenDates($s[0], $e[0]);

$fastapi_url = "http://192.168.20.244:999/movement-track";
$params = http_build_query([
    'object_id' => $objectids,
    'start_time' => $st,
    'end_time' => $et,
    'vehicle_id' => $vehicle_id,
    'dates' => json_encode($dates)
]);
    
$response = file_get_contents($fastapi_url . '?' . $params);
$body = json_decode($response, true);

echo json_encode($body);
die;

?>