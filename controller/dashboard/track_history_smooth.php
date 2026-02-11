<?php

require_once('../database.php');

header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function getBetweenDates($startDate, $endDate)
{
    $rangArray = [];
    $startDate = strtotime($startDate);
    $endDate = strtotime($endDate);

    for ($currentDate = $startDate; $currentDate <= $endDate; $currentDate += 86400) {
        $date = date('Y-m-d', $currentDate);
        $rangArray[] = $date;
    }

    return $rangArray;
}

function distance($latitude1, $longitude1, $latitude2, $longitude2, $unit)
{
    if (($latitude1 == $latitude2) && ($longitude1 == $longitude2)) {
        return 0;
    }
    $theta = $longitude1 - $longitude2;
    $distance = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) +
        (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
    $distance = acos($distance);
    $distance = rad2deg($distance);
    $distance = $distance * 60 * 1.1515;
    if ($unit == 'kilometers') {
        $distance *= 1.609344;
    }
    return $distance;
}

function getGeocodedLocation($lat, $long)
{
    try {
        $curl = curl_init();
        $point_string = $long . ',' . $lat . ';';
        $url = "http://192.168.20.251/mapmatch.php?route=" . $point_string;

        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPGET, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($curl);
        if ($response === false) {
            throw new Exception(curl_error($curl));
        } else {
            $data = json_decode($response, true);
            return $data['location'] ?? 'No address found';
        }

        curl_close($curl);
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
}

// ===== MAIN CODE =====

$connection_tracking = track_connection();
$connection_crm = crm_connection();
$vehicle_list = array();

$vehicle_id = $_POST['veh_id'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];

$source = 0;
$destination = 0;
$source_address = "";
$source_time = "";
$destination_address = "";
$destination_time = "";
$count_card = 0;
$lat_lng_list = array();
$lat1 = 0.0;
$lon1 = 0.0;
$lat2 = 0.0;
$lon2 = 0.0;
$distance1 = 0;

$s = explode(" ", $start_time);
$e = explode(" ", $end_time);
$dates = getBetweenDates($s[0], $e[0]);

$count = count($dates);
$sub_query = "";

for ($i = 0; $i < $count; $i++) {
    $d1 = explode("-", $dates[$i]);
    $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

    if ($i == 0) {
        if ($count == 1) {
            $sub_query = "SELECT X,Y,Ignition,GpsTime,Angle,ServerTime,Speed,Valid FROM 
                [Tracking].[dbo].[$tdate] WITH(NOLOCK) 
                WHERE V_Id = $vehicle_id AND GpsTime >= '$start_time' AND GpsTime <= '$end_time' 
                ORDER BY GpsTime ASC";
        } else {
            $sub_query = "SELECT X,Y,Ignition,GpsTime,Angle,ServerTime,Speed,Valid FROM 
                [Tracking].[dbo].[$tdate] WITH(NOLOCK) 
                WHERE V_Id = $vehicle_id AND GpsTime >= '$start_time' AND GpsTime <= '{$s[0]} 23:59:59' 
                UNION ";
        }
    } elseif ($i == $count - 1) {
        $sub_query .= "SELECT X,Y,Ignition,GpsTime,Angle,ServerTime,Speed,Valid FROM 
            [Tracking].[dbo].[$tdate] WITH(NOLOCK) 
            WHERE V_Id = $vehicle_id AND GpsTime >= '{$e[0]} 00:00:00' AND GpsTime <= '$end_time' 
            ORDER BY GpsTime ASC";
    } else {
        $sub_query .= "SELECT X,Y,Ignition,GpsTime,Angle,ServerTime,Speed,Valid FROM 
            [Tracking].[dbo].[$tdate] WITH(NOLOCK) 
            WHERE V_Id = $vehicle_id AND GpsTime >= '{$dates[$i]} 00:00:00' AND GpsTime <= '{$dates[$i]} 23:59:59' 
            UNION ";
    }
}

$result = sqlsrv_query($connection_tracking, $sub_query);
$stats = array();
$stops = array();  // ← for Ignition OFF data
$temp = array(
    "source gps time" => "", "source address" => "",
    "distination gps time" => "", "distination address" => "",
    "distance" => 0.0, "points" => array()
);

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    $gps_time = date_format($row["GpsTime"], 'Y-m-d H:i:s');
    $time_stamp = date_format($row["ServerTime"], 'Y-m-d H:i:s');
    $lat = (float)$row["Y"];
    $lng = (float)$row["X"];
    $ignition = $row["Ignition"];

    // Add point to trip only if ignition is ON and coordinates are valid
    if ($ignition == 1 && $lat != 0 && $lng != 0) {
        $temp["points"][] = array(
            "lat" => $lat,
            "lng" => $lng,
            "gps time" => $gps_time,
            "angle" => (int)$row["Angle"],
            "time stamp" => $time_stamp,
            "speed" => (int)$row["Speed"]
        );
    }

    // Detect source
    if ($source == 0 && $ignition == 1 && $lat != 0 && $lng != 0) {
        $source_time = $gps_time;
        $lat1 = $lat;
        $lon1 = $lng;
        $source_address = getGeocodedLocation($lat, $lng);
        $temp["source gps time"] = $source_time;
        $temp["source address"] = $source_address;
        $source = 1;
    }

    // Detect destination
    elseif ($source == 1 && $destination == 0 && $ignition == 0 && $lat != 0 && $lng != 0) {
        $destination_time = $gps_time;
        $lat2 = $lat;
        $lon2 = $lng;
        $destination_address = getGeocodedLocation($lat, $lng);
        $distance = number_format(distance($lat1, $lon1, $lat2, $lon2, "kilometers"), 2, '.', '');
        if ($distance >= 0.5) {
            $temp["distination gps time"] = $destination_time;
            $temp["distination address"] = $destination_address;
            $temp["distance"] = $distance;
            $stats[] = $temp;
        }

        // Reset trip temp
        $temp = array(
            "source gps time" => "", "source address" => "",
            "distination gps time" => "", "distination address" => "",
            "distance" => 0.0, "points" => array()
        );
        $source = 0;
        $destination = 0;
    }

    // Collect stop (Ignition OFF)
    if ($ignition == 0 && $lat != 0 && $lng != 0) {
        $stops[] = array(
            "gps_time" => $gps_time,
            "coordinates" => array("lat" => $lat, "lng" => $lng),
            "address" => getGeocodedLocation($lat, $lng)
        );
    }
}

// Final response
$response = array(
    "trips" => $stats,
    "stops" => $stops
);

ob_start();
echo json_encode($response);
header("Connection: close");
header("Content-length: " . ob_get_length());
ob_end_flush();
die;

?>
