<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
require_once('../../database.php'); 
include('func.php');
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
// require_once __DIR__ . '/vendor/autoload.php';
require_once '../report/vendor/autoload.php';

$arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

    
    $st = $_POST['st'];
    $et = $_POST['et'];
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    
    if (empty($_POST['st']) || empty($_POST['et'])) {
        $arr["message"] = "start and end date is required";
        $arr["success"] = false;
        echo json_encode($arr);
        exit;
    }

    $vehicle_id = filter($_POST['vehicle_id']); // "303838,209175,..."
    $vehicle_id_arr = explode(",", $vehicle_id);

    $values = [];
    $order = 1;

    foreach ($vehicle_id_arr as $id) {
        $id = (int) trim($id);
        if ($id > 0) {
            $values[] = "($id, $order)";
            $order++;
        }
    }

    if (empty($values)) {
        die("No valid vehicle IDs");
    }

    $valuesSql = implode(',', $values);

    $sql = "
        SELECT v.V_ID, v.OBJECTIDINT
        FROM [ERP_Tracking].[dbo].[VEHICLES] v
        JOIN (VALUES
            $valuesSql
        ) AS x(V_ID, sort_order)
            ON v.V_ID = x.V_ID
        ORDER BY x.sort_order
    ";

    $objectids = "";

    $stmt = sqlsrv_prepare($connection_crm, $sql);
    sqlsrv_execute($stmt);
    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
        $objectids .= $row['OBJECTIDINT'].",";
    }


    // $objectids = filter($_POST['objectids']);
    $objectids = rtrim($objectids, ',');
    $obj_arr = explode(",", $objectids);


    $selectedItems = isset($_POST['selectedItems']) 
    ? array_map('strtolower', explode(',', $_POST['selectedItems'])) 
    : [];

    $reportName = isset($_POST['reportName']) ? $_POST['reportName'] : null;

    $report ='<table>
        <thead>
            <tr>
                <th>Sr#</th>';
    $report .='<th>Vehicle #</th>';

    if(in_array("make", $selectedItems))        $report .= '<th>Make</th>';
    if(in_array("model", $selectedItems))       $report .= '<th>Model</th>';
    if(in_array("year", $selectedItems))        $report .= '<th>Year</th>';
    if(in_array("doi", $selectedItems))         $report .= '<th>DOI</th>';
    if(in_array("username", $selectedItems))    $report .= '<th>Username</th>';
    if(in_array("overspeed", $selectedItems))   $report .= '<th>Total Overspeed Count</th>';
    if(in_array("idling", $selectedItems))      $report .= '<th>Total Idling Duration</th>';
    if(in_array("harshbrake", $selectedItems))  $report .= '<th>Total Harsh Brake Events</th>';
    if(in_array("max overspeed", $selectedItems)) $report .= '<th>Max Overspeed</th>';
    if(in_array("mileages", $selectedItems))    $report .= '<th>Total Mileage</th>';
    if(in_array("fuelburned", $selectedItems))  $report .= '<th>Total Fuel Burned</th>';
    if(in_array("fuelcost", $selectedItems))    $report .= '<th>Total Fuel Cost</th>';

    $report .= '</tr></thead><tbody>';
    
    $vehicle_count=0;


    
    ini_set('max_execution_time', '1200');
    try {
        $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
            'default_font' => 'serif',
                'tempDir' => __DIR__ . '/tmp',
                'format' => 'A4-L'
        ]);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>'.htmlspecialchars($reportName).'</h4>
            </div>
            <div class="flex-item-right">
                <img src="./assets/images/download 1.png" alt="" width="150" />
            </div>
        </div>
        ');
    
        $html = '
            <!DOCTYPE html>
            <html lang="en">
            <head>  
                <title>'.$reportName.'</title>
                <style>

                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }
                body {
                    font-size: 10px;
                    background-color: rgb(233, 233, 233);
                }
                .flex-container {
                    background-color: white;
                    border-bottom: 1px solid gray;
                    margin-top: 1000px;
                }
                .flex-item-left{
                margin-left:20px;
                }
                .flex-item-center {
                    padding: 10px;
                    flex: 20%;
                    border-left: 1px solid gray;
                    margin: -120px 0 0 220px;
                }
                .flex-item-center p {
                    border-bottom: 1px solid gray;
                    margin-left: -11px;
                    padding: 0 0 10px 30px;
                }
                .flex-item-center h4 {
                    margin: 20px 0 0px 30px;
                    color: red;
                    font-size: 20px;
                }
                .flex-item-right {
                    margin: -127px 0 0 960px;
                }
                .span {
                    display: block;
                    color: rgb(204, 198, 198);
                    font-size: 10px;
                }
                .report-container{
                    padding: 5px;
                }
                .report {
                    color: #1770b8;
                    margin-top:-10px;
                    font-size:12px; 
                }
                .report span {
                    font-weight: bold;
                    
                }
                .box {
                    width: 15%;
                    height:29px;
                    background-color: rgb(255, 255, 255);
                    border-radius: 10px;
                    color: #1770b8;
                    font-size: 13px;
                    padding: 7px 0 0 10px;
                    margin-left: 10px;
                    float:left;
                }
                .price {
                    display: block;
                    color: black;
                    font-weight: bold;
                    padding-top: 15px;
                }
                .icon {
                    margin:-23% 0 0 79%;
                    height:40px;
                    border-radius: 50%;
                }

                .link{
                    text-decoration : none;
                    color: #000;
                }
                .empty_space{
                    Background-color: #5596c9;
                    height: 49px;
                    margin:-26% 0 0 78%;
                    border-radius: 0 10px 10px 0;x`
                }
                .empty_space2{
                    Background-color: #76cb81;
                    height: 49px;
                    margin:-26% 0 0 78%;
                    border-radius: 0 10px 10px 0;x`
                }
                .box2 {
                    width: 14%;
                    color: #1770b8;
                    font-size: 10px;
                    padding: 10px;
                    margin-left: 5px;
                    float:left;
                }
                .model {
                    font-size: 10px;
                    color: #70c95f;
                    margin-top: 20px;
                    display:block;
                }
                .model1 {
                    display: block;
                    margin-top: 20px;
                }
                .total_blue{
                    color: #70c95f;
                }
                table {
                    border-collapse: collapse;
                    border-spacing: 0;
                    width: 100%;
                    background-color: #f2f2f2;
                    border: 1px solid #ddd;
                    margin:10px 2px 0 2px;
                }
                thead tr th{
                    background-color: #4188bd;
                    border: 1px solid white;
                    color: white;
                }
                th{
                    text-align: left;
                    padding: 10px;
                    font-size: 12px;
                }
                td {
                    text-align: left;
                    padding: 8px;
                    font-size: 10px;
                }
                tr:nth-child(even) {
                    background-color: white;
                }
                </style>
            </head>
            <body>
            <div class="container">
            <div class="report-container">
                <p class="report">
                Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
                </p>
                <div class="row">
            </div>';
        // $mpdf->WriteHTML($html);
    
        foreach ($obj_arr as $obj){
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
            $details = getVehicleDetails($connection_crm,$obj);
            $sl = 80;
            $rows = buildTrackDataQuery($connection_tracking, $vehicle_id, $st, $et, $dates);
            
            
            $report .='<tr>
                        <td>'.$vehicle_count.'</td>
                        <td>'.$details['REG'].'</td>';   
            
            if(in_array("make", $selectedItems))        $report .= '<td>'.$details['MAKE'].'</td>';
            if(in_array("model", $selectedItems))       $report .= '<td>'.$details['MODEL'].'</td>';
            if(in_array("year", $selectedItems))        $report .= '<td>'.$details['YEAR'].'</td>';
            if(in_array("doi", $selectedItems))         $report .= '<td>'.$details['DOI']->format("Y-m-d H:i:s").'</td>';
            if(in_array("username", $selectedItems))    $report .= '<td>'.$details['FatherName'].'</td>';
            if(in_array("overspeed", $selectedItems))   $report .= '<td>'.calculateOverspeedCount($rows, 80).'</td>';
            if(in_array("idling", $selectedItems))      $report .= '<td>'.gmdate("H:i:s", calculateIdlingDuration($rows)).'</td>';
            if(in_array("harshbrake", $selectedItems))  $report .= '<td>'.calculateHarshBrakeCount($rows).'</td>';
            if(in_array("max overspeed", $selectedItems)) $report .= '<td>'.calculateMaxOverspeed($rows).' Km/h</td>';
            
                $mileage = calculateMileage($rows);
                $fuel_burned= calculateFuelBurned($mileage, $fuel_avg);
                $fuel_avg   = get_fuel_average($connection_crm,$obj);
            if(in_array("mileages", $selectedItems)) {
                $report .= '<td>'.round($mileage,2).' Km</td>';
            }
            if(in_array("fuelburned", $selectedItems)) {
                $report .= '<td>'.$fuel_burned.' Litres</td>';
            }
            if(in_array("fuelcost", $selectedItems)) {
                $fuel_prices= get_fuel_prices($connection_crm,$st);
                $fuel_cost  = calculateFuelCost($fuel_burned, $fuel_prices);
                $report .= '<td>'.$fuel_cost.'</td>';
            }

           
        }
        $report .= '</tr></tbody></table>';
        $html .= $report;
        $html .= '</body></html>';
        
        $mpdf->WriteHTML($html);

        ob_clean();
        $mpdf->Output($reportName.'.pdf', 'I');
        ob_end_flush();

    }catch (Exception $e) {
        $arr["message"] = "Error generating PDF: " . $e->getMessage();
        $arr["success"] = false;
        echo json_encode($arr);
        exit;
    }



?>