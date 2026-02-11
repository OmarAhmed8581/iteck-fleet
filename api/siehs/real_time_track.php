<?php

require_once 'db.php';
require_once 'auth.php';
require_once 'response.php';
require_once 'functions.php';

validat_api_key();

$vehicle_reg = $_GET['vehicle_reg'] ?? null;
$vehicle_regs = explode(',', $vehicle_reg);
if(!$vehicle_reg){ error('Provide Vehicle Registration', 400);}


$conn = db();

$data = [];
foreach($vehicle_regs as $vehicle){

    $veh_id = vehicle_details($conn, $vehicle)['VehicleId'];
    $row = get_vehicle_loc($conn, $veh_id);

    
    $data[$vehicle] = $row;
    // $data[$vehicle]['Vehicle Registration'] = $vehicle;
    $data[$vehicle]['GpsTime'] = $row['GpsTime']->format('Y-m-d H:i:s');
    $data[$vehicle]['Location'] = str_replace("\u{200E}", '', getGeocodedLocation($row['Y'], $row['X'])) ?? '-';


}
if($data === []) error("NO_DATA_FOUND", 404);
success($data);
