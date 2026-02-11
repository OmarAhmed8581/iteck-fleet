<?php

require_once('../database.php');
header('Access-Control-Allow-Origin: *'); 
header('Content-Type: application/json');


function GetFuelValue($connection, $V_id)
{
    $query = "
        IF NOT EXISTS (
            SELECT 1 
            FROM [ERP_Tracking].[dbo].[commandschedule]
            WHERE v_id = ? AND status = 1
        )
        BEGIN
            INSERT INTO [ERP_Tracking].[dbo].[commandschedule]
            (v_id, expiretime, creationtime, status)
            VALUES (
                ?, 
                DATEADD(MINUTE, 3, GETDATE()), 
                GETDATE(), 
                1
            )
        END
    ";

    $params = array($V_id, $V_id);

    $stmt = sqlsrv_query($connection, $query, $params);

    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    return true;
}


// =======================
// OSRM ROUTE FUNCTION
// =======================
function getOsrmRoute($lon1, $lat1, $lon2, $lat2) {

    $url = "http://192.168.20.186:5000/route/v1/driving/"
         . "{$lon1},{$lat1};{$lon2},{$lat2}"
         . "?overview=simplified&geometries=geojson";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Important for some servers
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "User-Agent: PHP-Tracker/1.0"
    ]);

    // Debugging mode
    curl_setopt($ch, CURLOPT_VERBOSE, true);

    $response = curl_exec($ch);

    // On CURL Failure
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        curl_close($ch);

        return [
            "status" => false,
            "error" => $error_msg
        ];
    }

    $http_info = curl_getinfo($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    // Validate OSRM response
    if (!isset($data['routes'][0])) {
        echo json_encode(["error" => "No route found"]);
        exit;
    }

    $route = $data['routes'][0];

    // return [
    //     "status" => true,
    //     "http" => $http_info,
    //     "result" => json_decode($response, true)
    // ];
    return $route["geometry"]['coordinates'];
}


// =======================
// INPUTS
// =======================
$connection_tracking = track_connection();
$connection_crm = crm_connection();
$vehicle_id   = $_POST['vehicle_id'];
$prev_lat     = $_POST['lat'];
$prev_lon     = $_POST['lon'];


// =======================
// FETCH CURRENT POSITION
// =======================
$query = "SELECT TOP 1 * FROM [Tracking].[dbo].[VehicleLastLocation] WHERE V_Id = ?";
// echo $query;
// die;

$params = array($vehicle_id);
$stmt = sqlsrv_prepare($connection_tracking, $query, $params);

$lat = $lng = $message = $gps = $speed = $angle = $ign_value = "";
$seat_belt = "NA";
$Satelites = 0;

if ($stmt && sqlsrv_execute($stmt)) {
    if ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

        // Current
        $lat       = $row["Y"];
        $lng       = $row["X"];
        $message   = date_format($row["GpsTime"], 'Y-m-d H:i:s');
        $gps       = $message;
        $speed     = $row["Speed"];
        $angle     = $row["Angle"];
        $ign_value = $row["Ignition"];
        $Satelites = $row["Satelites"];
        $seat_belt = ($row["SeatBelt"] === null ? 'NA' : $row["SeatBelt"]);
    }
}


GetFuelValue($connection_crm,$vehicle_id);
// =======================
// CASE 1: First request
// =======================
if ($prev_lat == 0 && $prev_lon == 0) {

    echo json_encode([
        "lat"       => $lat,
        "lng"       => $lng,
        "message"   => $message,
        "gps"       => $gps,
        "speed"     => $speed,
        "angle"     => $angle,
        "ign_value" => $ign_value,
        "seat_belt" => $seat_belt,
        "satelites" => $Satelites,
        "osrm"      => null
    ]);

    exit;
}


// ===============================
// CASE 2: Previous → Current OSRM
// ===============================

// Correct order: lon, lat

if ($Satelites>=10){


    $osrm = getOsrmRoute($prev_lon, $prev_lat, $lng, $lat);

}
else{
    $osrm = null;
}
echo json_encode([
    "lat"       => $lat,
    "lng"       => $lng,
    "message"   => $message,
    "gps"       => $gps,
    "speed"     => $speed,
    "angle"     => $angle,
    "ign_value" => $ign_value,
    "seat_belt" => $seat_belt,
    "satelites" => $Satelites,
    "osrm"      => $osrm
]);

exit;

?>
