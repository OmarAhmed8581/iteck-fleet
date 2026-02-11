<?php

header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');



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


// function tablecheck($connection,$dates){
// 	$temp_dates=array();
// 	for($i=0;$i<count($dates);$i++){
// 		$d1 = explode("-",$dates[$i]);
// 		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 		$sql = "select 1 from [Tracking].[dbo].[".$tdate."]";
// 		$params=array();
// 		$stmt = sqlsrv_prepare($connection, $sql, $params);
// 		if($stmt && sqlsrv_execute($stmt))
// 		{   

// 			if($stmt !== FALSE)
// 			{
// 				array_push($temp_dates,$dates[$i]);
// 			}
// 		}
// 	}

// 	return $temp_dates;
// }


$vehicle_list = array();
$vehicle_id=$_POST['veh_id'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];


$s = explode(" ",$start_time);
                            
$e = explode(" ",$end_time);
$dates = getBetweenDates($s[0], $e[0]);





$fastapi_url = "http://192.168.20.244:999/triphistory";
$params = http_build_query([
    'start_time' => $start_time,
    'end_time' => $end_time,
    'vehicle_id' => $vehicle_id,
    'dates' => json_encode($dates)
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
