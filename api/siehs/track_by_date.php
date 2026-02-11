<?php

require_once 'db.php';
require_once 'auth.php';
require_once 'response.php';
require_once 'functions.php';
date_default_timezone_set('Asia/Karachi');

validat_api_key();

$vehicle_reg = $_GET['vehicle_reg'] ?? null;
$start = $_GET['start'] ?? null;
$end = $_GET['end'] ?? null;
if(!$vehicle_reg || !$start || !$end){ error('Provide Vehicle Registration, Start Date and End Date', 400);}
$vehicle_regs = explode(',', $vehicle_reg);



$conn = db();

$data = [];
foreach($vehicle_regs as $vehicle){

    $veh_id = vehicle_details($conn, $vehicle)['VehicleId'];
    $row = get_dates_report($conn, $start, $end, $veh_id, $vehicle);
    $data[$vehicle] = $row;



}
success($data);
