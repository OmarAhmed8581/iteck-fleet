<?php

include('database.php');
include('func2.php');
ini_set('max_execution_time', '3600');
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
require_once __DIR__ . '/vendor/autoload.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set("pcre.backtrack_limit", "5000000");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000); 
include './Classes/PHPExcel.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// use PHPExcel_Cell;


$type = $_GET['type'];
$fleetid = $_GET['fleetid'];
$st = filter($_GET['st']);
$et = filter($_GET['et']);
if($type =='Mileage'){

        $result = sqlsrv_query($connection_crm,"        
            SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
            INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
            inner join INSTALLATION i on i.V_ID = B.V_ID 
            inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
            LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
            LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
            WHERE A.[FleetId] = ".$fleetid." AND B.OBJECTID <> 0 ORDER BY VEH_REG

        ");
        $obj_arr = array();
        $vehicle_id_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            array_push($obj_arr,(string) $row[0]);
            array_push($vehicle_id_arr,(string) $row[11]);
        }

        ini_set('max_execution_time', '5000');
    try
    {
        $reports=array();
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
        <h4>Mileage Summary Report</h4>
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
        <title>Mileage Summary Report</title>
        <style>
        
        * {
            text-decoration:none;
            outline:none;
            list-style-type:none;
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
            font-size: 8px;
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
            padding: 7px 0 0 5px;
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
            margin:-22.5% 0 0 79%;
            height:40px;
        }
        .empty_space{
            Background-color: #5596c9;
            height: 49px;
            margin:-27% 0 0 78%;
            border-radius: 0 10px 10px 0;x`
        }
        .empty_space2{
            Background-color: #76cb81;
            height: 49px;
            margin:-27% 0 0 78%;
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
            color: green;
            margin-top: 20px;
            display:block;
        }
        .model1 {
            display: block;
            margin-top: 20px;
        }
        table {
            border-collapse: collapse;
            border-spacing: 0;
            width: 100%;
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            margin:20px 2px 0 2px;
        }
        thead tr th{
            background-color: #4188bd;
            border: 1px solid white;
            color: white;
        }
        th{
            text-align: left;
            padding: 10px;
            font-size: 10px;
        }
        td {
            text-align: left;
            padding: 8px;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: white;
        }
        .link{
            text-decoration:none;
            color:black;
        }
        </style>
    </head>
    <body>';
    
    $mpdf->WriteHTML($html);
    $report = '';
    //    $objectids = filter($_POST['objectids']);
    //    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_GET['st']);
    $et = filter($_GET['et']);

    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);





    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;


    $vehicle_count=0;
    // $vehicle_id = filter($_POST['vehicle_id']);
    // $vehicle_id_arr = explode(",", $vehicle_id);

        $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) 
    {

        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        $car_records = get_mileage_summary_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
        $report=$car_records['report'];
        $grand_total_mileage+=$car_records['total_mileage'];
        $grand_total_fuelburned+=$car_records['total_fuelburned'];
        $grand_total_fuelcost+=$car_records['total_fuelcost'];
        $grand_total_engine_running_time+=$car_records['total_engine_runtime'];
        $grand_total_engine_idle_time+=$car_records['total_engine_idletime'];
        $grand_total_engine_stop_time+=$car_records['total_engine_stoptime'];
        array_push($reports,$report);
    }
    
    $html = '
    <div class="container">
        <div class="report-container">
            <p class="report">
            Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
            </p>
            <div class="row">
            <div class="box">
            <span class="total">
            Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
            <img src="./assets/images/car.png" alt="" class="icon" />
            <div class="empty_space"></div>
            </span>
            </div>
            <div class="box">
            <span class="total">
                Total Distance <br/><span class="price">'.round($grand_total_mileage,2).' Km</span>
                <img src="./assets/images/mileage.png" alt="" class="icon" />
                <div class="empty_space"></div>
            </span>
            </div>
            <div class="box">
                <span class="total">
                Total Engine Running<br/><span class="price" >'.seconds2DHMS($grand_total_engine_running_time).'</span>
                <img src="./assets/images/harsh.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
            </div>
            <div class="box">
                <span class="total">
                Total Engine Idle <br/><span class="price">'.seconds2DHMS($grand_total_engine_idle_time).'</span>
                <img src="./assets/images/total idle.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
            </div>
            <div class="box">
                <span class="total">
                Total Engine Stop <br/><span class="price">'.seconds2DHMS($grand_total_engine_stop_time).'</span>
                <img src="./assets/images/cross.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
            </div>
            <div class="box">
                <span class="total">
                Total Fuel Burned <br/><span class="price">'.$grand_total_fuelburned.' Ltrs</span>
                <img src="./assets/images/fuel.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
            </div>
            </br>
            <div class="box">
            <span class="total">
                Total Fuel Cost <br/><span class="price">'.$grand_total_fuelcost.' Rs.</span>
                <img src="./assets/images/fuelcost.png" alt="" class="icon" />
                <div class="empty_space"></div>
            </span>
            </div>
            </div>
            <table>
            <thead>
            <tr>
            <th scope="col">
            Vehicle # 
            </th>
            <th scope="col">
            Engine # 
            </th>
            <th scope="col">
            Chassis # 
            </th>
            <th scope="col">
            Distance <br/><span class="span">Km</span>
            </th>
            <th scope="col">
            Total Engine Running <br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col">
            Total Engine Idle <br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col">
            Total Engine Stop <br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col">
            Max. Speed <br/><span class="span">Km/h</span>
            </th>
            <th scope="col">
            Fuel Burned <br/><span class="span">Ltr</span>
            </th>
            <th scope="col">
            Fuel Cost <br/><span class="span">Rs.</span>
            </th>
            </tr>
            </thead>
            <tbody id="data">';
            
            
            $mpdf->WriteHTML($html);
            foreach($reports as $report)
            {
            //echo $report.'<br><br>';
            $mpdf->WriteHTML($report);
            }
            $mpdf->WriteHTML('</tbody></table>');
            // $mpdf->AddPage('L');
            //$mpdf->WriteHTML($html);
            ob_clean();
            $mpdf->Output('Mileage Summary Report.pdf', 'I');          
            ob_end_flush();
                
    }
    //catch exception
    catch(Exception $e) 
    {
        echo 'Message: ' .$e->getMessage();
    }


}
else if($type == 'OverSpeeding'){
    
    $result = sqlsrv_query($connection_crm,"        
        SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = ".$fleetid." AND B.OBJECTID <> 0 ORDER BY VEH_REG

    ");
    $obj_arr = array();
    $vehicle_id_arr = array();
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
    }

        ini_set('max_execution_time', '5000');
    try {
        $reports = array();
        $st = filter($_GET['st']);
                $et = filter($_GET['et']);
                $sl = filter($_GET['sl']); // speed limit

                $s = explode(" ",$st);               
                $e = explode(" ",$et);
                $dates = getBetweenDates($s[0], $e[0]);
        
            
                $mpdf = new \Mpdf\Mpdf([
                'margin_top' => 2,
                'margin_left' => 1,
                'margin_right' => 1,
                'default_font' => 'sans-serif',
                'margin_header' => 0,
                'default_font' => 'serif',
                    'tempDir' => __DIR__ . '/tmp',
                    'format' => 'A4-L'
                ]);
                date_default_timezone_set("Asia/Karachi");
                // $mpdf->SetHTMLHeader('');



                $html = '
    <!DOCTYPE html>
    <html lang="en">
    <head>  
        <title>Over Speeding Report</title>
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-size: 10px;
            background-color: white;
            font-family: "Arial"
        }
        .flex-item-left{
        margin-left:20px;

        }
        .flex-item-center {
            padding: 8px;
            margin-top: -130px;
            flex: 20%;
            font-size: 30px;
            text-align: center;
            color: grey;
        }
        
        .flex-item-right {
            margin: -100px 0 0 860px;
        }
        .p-right{
            margin-left:50px;
        }
        .p-left{
            margin-left:50px;
        }
        .Owner-Detail{
            color: #5c5c5c;
            margin-top:2%;
        }
        .Owner{
            background-color: #e6e6e6;
            margin: 10px 10px 0 10px;
            padding:10px 0 10px 0;
            border: 1px solid black;
            border-bottom: 0;
        }
        .Start{
            background-color: #e6e6e6;
            margin: -0px 10px 0 10px;
            padding:10px 0 10px 0;
            border: 1px solid black;
            width:48.5%;
        }
        .End{
            background-color: #e6e6e6;
            margin: -35.5px 10px 0 50%;
            padding:10px 0 10px 0;
            border: 1px solid black;
            width:48.9%;
        }
        .detailsContainer{
            background-color: #EAEAEA;
            color: #9B9B9B;
            margin: 45px 10px 10px 10px;
            padding:15px 30px;
            padding-bottom: 15px;
            width: 1328px;
            height: 60px;
            background: #EAEAEA;
            border-radius: 20px;
        }

        .harshdetailsContainer{
            color: #9B9B9B;
            margin: 45px 10px 10px 10px;
            padding:15px 30px;
            padding-bottom: 15px;
            width: 1328px;
            height: 60px;
            background: #EAEAEA;
            border-radius: 20px;
        }
        .userDetail{
            width :700px;
        }
        .transName{
            width: 700px;
            margin: 0;
            font-family: "Poppins";
            font-weight: 900;
            font-size: 30px;
            letter-spacing: -0.04em;
            color: #9B9B9B;
            line-height: 35px;
            
        }
        strong{
            color:grey;
        }
        .transNameHead{
            width: 700px;
            font-style: normal;
            font-weight: 400;
            font-size: 13px;
            margin: 0;
            line-height: 10px;
            letter-spacing: -0.04em;
            color: #848484;
            }
            
            .regName{
            font-weight: 400;
            font-size: 15px;
            line-height: 10px;
            letter-spacing: 0.205em;
            color: #FFFFFF;
            margin:0;
            background-color: #9B9B9B;
            }
            .timeIcon{
            margin: -60px 0 0 815px;
            
            }
            .timePeriodContainer{
            margin: -50px 0 0 875px;
            position: absolute;
            width: 418px;
            height: 51px;
            left: 1168px;
            top: 253px;
            font-family: "Poppins";
            font-style: normal;
            font-weight: 400;
            font-size: 18px;
            line-height: 25px;
            letter-spacing: -0.04em;
            color: #9B9B9B;
            }

            .timeFrom{
            margin:0;
            }
            .timeTo{
            margin:0;
            }
        
        table {
            border-spacing: 0;
            width: 100%;
            background-color: #fff;
            margin:0px 10px 0 10px;
            border-radius: 1em;
        }
        
        
        thead tr th{
            border-radius: 100px;
            background-color: #e6e6e6;
            line-height: 30px;
            letter-spacing: -0.04em;
            border-bottom: 10px solid white;
            font-family: "Arial";
            font-style: bold;
            font-weight: 900;
            line-height: 23px;
            letter-spacing: -0.04em;

            color: #5F5959;
            font-size: 15px;
            letter-spacing: -0.04em;
            font-weight: 900;

        }


        
        thead > tr>th:nth-child(1) {
            border-radius: 20px  0 0 20px;  
            background-color: red;
        }
        thead > tr>th:last-child {
            border-radius: 0 20px 20px 0;  
            background-color: red;
        }

        tbody tr td{
            background-color: #EAEAEA;
            border-radius: 20px;
            border-bottom: 2px solid white;
            text-align: left;
            padding: 8px;
            font-style: normal;
            font-weight: 400;
            font-size: 11px;
            line-height: 15px;
            letter-spacing: -0.04em;

            color: #848484;
            
        }

        tr{
            border: 1px solid #7f7f7f;
        }
        .Td_Model{
            border-right: 3px solid #e6e6e6;
            border-top: 1px solid #9d4f00;
            background-color: #9d4f00;
            border-bottom:0;
            color: white;
            font-size:12px;
        }
        .Td_Transport{
            background-color: #9d4f00;
            border-bottom:0;
            color: white;
            font-size:12px;
            width:28%;
        }
        .Total{
            color: #366CA7;
            padding: 30px 0 30px 0;
        }
        .border-bottom{
            border-bottom: 2px dashed black;
        }

        .total{
            color: red;

        }
        </style>
    </head>
    <body>
        <div class="container">
        

        
        
    ';


                $report = '';
                $movements = array();
                
              
                $vehicle_count=0;
              
                $dates=tablecheck($connection_tracking,$dates);
                foreach ($obj_arr as $obj) {
                // $vehicle_id =get_vehicle_id($connection_crm,$obj);
                $vehicle_id = $vehicle_id_arr[$vehicle_count];
                $vehicle_count+=1;
                $details = getCustomerDetails($connection_crm,$obj);

                $report ='   
                <div class="flex-container">
                <div class="flex-item-left">
                    <img src="./assets/images/logo-itecknologi.png" alt="" width="150" />
                </div>
                <div class="flex-item-center">
                <h6>Over Speeding Report</h6>
                </div>
                <div class="flex-item-right">
                    <!--<p class="p-right">page {PAGENO} of 19</p>-->
                    <p class="p-left"><strong>Report Genertation Date / Time </strong></p>
                    <p class="p-right"> '.date("l, d-F-Y").' / '.date("h:i a").'</p>
                </div>
                </div>
                <div class="detailsContainer">
                <div class="userDetail">
                    <p class="transNameHead">Transporter Name</p>  
                    <p class="transName">'.str_replace("?","", utf8_decode($details['FNAME'])).'</p>
                    <span class="regName">&nbsp;'.$details['REG'].'&nbsp;</span>
                </div>
                <div class="timeIcon"><img src="./assets/Images/timeIcon.png" alt="" /></div>
                <div class="timePeriodContainer">
                    <div class="timeContainer">
                    <p class="timeFrom">'.date("d-F-Y", strtotime($st)).'</p>
                    <p class="timeTo">'.date("d-F-Y", strtotime($et)).'</p>
                    </div>
                </div>
                </div>
                <table>
                <thead>
                    <tr>
                    <th scope="col" style="width:110px">
                    StartAt
                    </th>
                    <th scope="col" style="width:110px">
                    EndAt
                    </th>
                    <th scope="col" style="width:330px">
                    Start Location
                    </th>
                    <th scope="col" style="width:330px">
                    End Location
                    </th>
                    <th scope="col" style="width:100px">
                    Duration
                    </th>
                    <th scope="col" style="width:100px">
                    Maximum Speed 
                    </th>
                    </tr>
                </thead>
                <tbody id="data">
                ' ;
                
                // $distance = 0.0;
                // $fuel_burn = 0.0;
                // $fuel_cost = 0.0;
        
                //var_dump($details);
                // $fuel_avg = get_fuel_avg($connection_crm,$obj);
                $body = getOverspeedingReport($connection_tracking,$obj,$st,$et,$sl,$vehicle_id,$dates);
                // echo $body."<br>";
                // die;
        
                
                
                // $distance_total += $distance;
                // $distance = round($distance,2);
                // $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
                // $fuel_burn_total += $fuel_burn;
                // $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
                // $fuel_cost_total += $fuel_cost;

                
                $report .= $body;

                $report .= '</tbody>
                </table>';

                array_push($reports,$report);
                
                // array_push($overspeeds, $report);
                // echo "<br>Distance:".$distance."<br>";
                // echo "<br>Fuel:".$fuel_burn."<br>";
                // echo "<br>Cost:".$fuel_cost."<br>";

                    // $mpdf->WriteHTML($report);    
                    // echo $report;    
                }
    
        $mpdf->WriteHTML($html);
        for($x = 0; $x < sizeof($reports); $x++) 
        {
            $mpdf->WriteHTML($reports[$x]);
            if ($x+1 <sizeof($reports)) 
            $mpdf->AddPage('L');
        }             $html1 = '

    </div>
    </body>

    </html>';
        $mpdf->WriteHTML($html1);
        // for($x = 0; $x < sizeof($movements); $x++) 
        // {
        //   $mpdf->WriteHTML($movements[$x]);
        //   if ($x+1 <sizeof($movements)) 
        //   $mpdf->AddPage('L');
        // }
        ob_clean();
        $mpdf->Output('Overspeeding Report.pdf', 'I');
        ob_end_flush();
                // echo "<br>TDistance:".$distance_total."<br>";
                //   echo "<br>TFuel:".$fuel_burn_total."<br>";
                //   echo "<br>TCost:".$fuel_cost_total."<br>";
            }

        //catch exception
        catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
        }

}
else if($type == 'ContinuousDriving'){

    $result = sqlsrv_query($connection_crm,"        
        SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = ".$fleetid." AND B.OBJECTID <> 0 ORDER BY VEH_REG

    ");
    $obj_arr = array();
    $vehicle_id_arr = array();
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
    }

    try
    {   
        
        $cont_driv = array();
        $distance_grand_total = 0.0;
           
            $st = filter($_GET['st']);
            $et = filter($_GET['et']);
            // $st = "2023-02-11 00:00:00";
            // $et = "2023-02-17 23:59:59";
            $s = explode(" ",$st);               
            $e = explode(" ",$et);
            $dates = getBetweenDates($s[0], $e[0]);
    
            $dur = 0;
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
                    <p style="border-bottom: 1px solid gray; margin-left: -11px; padding: 0 0 10px 30px; font-size:12px;">Report Genenrated On '.date("l, d-F-Y").'</p>
                    <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Continous Driving</strong> Report</p>
                </div>
                <div class="flex-item-right">
                    <img src="./assets/images/download 1.png" alt="" width="150" />
                </div>
            </div>');
            $html = '
        <!DOCTYPE html>
        <html lang="en">
            <head>  
            <title>Continuous Driving Report</title>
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
            width: 16%;
            height:29px;
            background-color: rgb(255, 255, 255);
            border-radius: 10px;
            color: #1770b8;
            font-size: 13px;
            padding: 7px 0 0 10px;
            margin-left: 10px;
            float:left;
            }
            .box-3{
            padding: 2px 0 0 10px;
            }
            .price {
            display: block;
            color: black;
            font-weight: bold;
            padding-top: 15px;
            }.icon {
            margin-top:15%;
            padding:10%;
            height:40px;
            border-radius: 50%;
            }
            .empty_space{
                Background-color: #5596c9;
                height: 49px;
                margin:-24% 0 0 78%;
                border-radius: 0 10px 10px 0;
            }
            .empty_space2{
                Background-color: #76cb81;
                height: 49px;
                margin:-22% 0 0 78%;
                border-radius: 0 10px 10px 0;
            }
            .box2 {
            width: 16%;
            color: #1770b8;
            font-size: 11px;
            padding: 10px;
            margin-left: 5px;
            float:left;
            }
    
            .box4{
            width:20%
            }
            .model {
            font-size: 11px;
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
            .total-green{
            color: #70c95f;
            font-size: 12px;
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
            <body>';
            $mpdf->WriteHTML($html);
            $vehiclecount_continousdriving=0;
            $vehicle_count=0;
            
    
            $dates=tablecheck($connection_tracking,$dates);
            foreach ($obj_arr as $obj)
            {
            $distance_total = 0.0;
            $details = getVehicleDetails($connection_crm,$obj);
    
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
    
    
            $report ='<div class="row">
            <div class="box2">
                <span class="model">
                Vehicle # <strong>'.$details['REG'].'</strong><br/><br/>
                <span class="model1">Make: <strong>'.$details['MAKE'].'</strong></span>
                </span>
            </div>
            <div class="box2">
                <span class="model">
                Engine # <strong>'.$details['ENG'].'</strong
                ><br/><br/><span class="model1">Model: <strong>'.$details['MODEL'].'</strong></span>
                </span>
            </div>
            <div class="box2">
                <span class="model">
                Chassis # <strong>'.$details['CHS'].'</strong
                ><br/><br/><span class="model1">Year <strong>'.$details['YEAR'].'</strong></span>
                </span>
            </div>
            <div class="box2 box4">
            <span class="model ">
            Transporter Name # <strong>'.$details['CN'].'</strong
            ><br/><br/><span class="model1">Color: <strong>'.$details['COLOR'].'</strong></span>
            </span>
            </div>
            </div>
            ';
            $body = get_continous_driving_report($connection_tracking,$obj,$st,$et,$dur,$vehicle_id,$dates);
            // $body = get_continous_driving_report($connection_tracking,"",$st,$et,0,276073,$dates);
            // if($distance_total <=0.0)
            // {
            //   continue;
            // }
            $vehiclecount_continousdriving++;
            $distance_grand_total += $distance_total;
    
            $report .= ' <div class="row">
            <div class="box">
                <span class="total total-green">
                Total Distance Km<br/><span class="price">'.round($distance_total,2).'</span>
                <div class="empty_space2"><img
                src="./assets/images/mileage.png"
                alt=""
                class="icon"
                /></div>
                </span>
            </div>
            </div>';
            $report .= $body;
            array_push($cont_driv, $report);
            }
            $html = '
            <div class="container">
            <div class="report-container">
                <p class="report">
                    Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
                </p>
                <div class="row">
                    <div class="box">
                    <span class="total">
                        Total Vehicles<br/><span class="price">'.$vehiclecount_continousdriving.'</span>
                        <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
                    </span>
                    </div>
                    <div class="box">
                    <span class="total">
                        Total Distance KM<br/><span class="price">'.round($distance_grand_total,2).'</span>          
                        <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
                    </span>
                    </div>
                
                </div>
                
                </div></div>';
            $mpdf->WriteHTML($html);
    
            for($x = 0; $x < sizeof($cont_driv); $x++) 
            {
            $mpdf->WriteHTML($cont_driv[$x]);
            if ($x+1 <sizeof($cont_driv)) 
            $mpdf->AddPage('L');
            }
            // $mpdf->AddPage('L');
            $html = '
                </body>
    
                </html>';
    $mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Continuous Driving Report.pdf', 'I');
    ob_end_flush();
        }
        catch(Exception $e) {
            echo 'Message: ' .$e->getMessage();
        }
}
else if ($type =='stop_violation_report'){

try
{   

    $result = sqlsrv_query($connection_crm,"        
    SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ".$fleetid."  and  B.OBJECTID <> 0 ORDER BY VEH_REG

    ");
    $obj_arr = array();
    $vehicle_id_arr = array();
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
    }

  

    $reports=array();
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
            <h4>Stop Over Report</h4>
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
            <title>Stop Over Report</title>
            <style>
            
            * {
                text-decoration:none;
                outline:none;
                list-style-type:none;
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
                font-size: 8px;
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
                padding: 7px 0 0 5px;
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
                margin:-22.5% 0 0 79%;
                height:40px;
            }
            .empty_space{
                Background-color: #5596c9;
                height: 49px;
                margin:-27% 0 0 78%;
                border-radius: 0 10px 10px 0;x`
            }
            .empty_space2{
                Background-color: #76cb81;
                height: 49px;
                margin:-27% 0 0 78%;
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
                color: green;
                margin-top: 20px;
                display:block;
            }
            .model1 {
                display: block;
                margin-top: 20px;
            }
            table {
                border-collapse: collapse;
                border-spacing: 0;
                width: 100%;
                background-color: #f2f2f2;
                border: 1px solid #ddd;
                margin:20px 2px 0 2px;
            }
            thead tr th{
                background-color: #4188bd;
                border: 1px solid white;
                color: white;
            }
            th{
                text-align: left;
                padding: 10px;
                font-size: 10px;
            }
            td {
                text-align: left;
                padding: 8px;
                font-size: 10px;
            }
            tr:nth-child(even) {
                background-color: white;
            }
            .link{
                text-decoration:none;
                color:black;
            }
            </style>
        </head>
        <body>';
        $mpdf->WriteHTML($html);
        $report = '';
      
        $movements = array();
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);

        $dates=tablecheck($connection_tracking,$dates);

        $grand_total_duration=0.0;
        $grand_total_stops=0.0;

        $vehicle_count=0;
        $vehicle_count1=0;
      

        foreach ($obj_arr as $obj) 
        {
            $details = getVehicleDetails($connection_crm,$obj);
            // $vehicle_id =get_vehicle_id($connection_crm,$obj);
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
            $car_records = get_stopover_report_dha($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);

            if($car_records['total_stop']!=0){
                $vehicle_count1+=1;
                
                //These are Total of Each car all dates mileages,fuelburn and fuelcost
            $total_stops=$car_records['total_stop'];
            $total_duration=$car_records['total_duration'];
                
                $report ='
                <div class="row">
                <div class="box2">
                    <span class="model">
                    Vehicle # '.$details['REG'].' <br/><span class="model1">Engine # '.$details['ENG'].'</span>
                    </span>
                </div>
                <div class="box2">
                <span class="model">
                    Make: '.$details['MAKE'].' <br/><span class="model1">Chassis # '.$details['CHS'].'</span>
                </span>
                </div>
                <div class="box2">
                <span class="model">
                    Model: '.$details['MODEL'].' <br/><span class="model1">Year: '.$details['YEAR'].'</span>
                </span>
                </div>
                <div class="box2">
                    <span class="model">
                    Color: '.$details['COLOR'].' <br/> 
                    </span>
                </div>
                </div>';

                        $report.= '<div class="row">
                        <div class="box">
                            <span class="total">
                            Total Stops<br/><span class="price">'.$total_stops.'</span>
                            <img
                                src="./assets/images/cross.png"
                                alt=""
                                class="icon"
                            />
                            <div class="empty_space2"></div>
                            </span>
                        </div>
                        <div class="box">
                            <span class="total">
                            Total Duration<br/><span class="price">'.seconds2DHMS($total_duration).' </span>
                            <img src="./assets/images/duration.png" alt="" class="icon" />
                            <div class="empty_space2"></div>
                            </span>
                        </div>
                        </div>';
                        $report.=$car_records['report'];
                        array_push($reports,$report);
                        $grand_total_duration+=$total_duration;
                        $grand_total_stops+=$total_stops;
            }        
        }

        $html = '
        <div class="container">
            <div class="report-container">
                <p class="report">
                Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
                </p>
                <div class="row">
                <div class="box">
                <span class="total">
                Total Vehicles <br/><span class="price">'.$vehicle_count1.'</span>
                <img src="./assets/images/car.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
                </div>
                <div class="box">
                <span class="total">
                Total Stops <br/><span class="price">'.$grand_total_stops.'</span>
                <img src="./assets/images/cross.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
                </div>
                <div class="box">
                <span class="total">
                Total Duration <br/><span class="price">'.seconds2DHMS($grand_total_duration).'</span>
                <img src="./assets/images/duration.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
                </div>
            
                </div>';
                $mpdf->WriteHTML($html);
                for($x = 0; $x < sizeof($reports); $x++) 
                {
                $mpdf->WriteHTML($reports[$x]);
                if ($x+1 <sizeof($reports)) 
                $mpdf->AddPage('L');
                }
                // $mpdf->AddPage('L');
                //$mpdf->WriteHTML($html);
                ob_clean();
                $mpdf->Output('Stop Over Report.pdf', 'I');          
                ob_end_flush();
                    
        }
        //catch exception
        catch(Exception $e) 
        {
            echo 'Message: ' .$e->getMessage();
        }
        
}

else if($type == 'monthly_track_summary'){
    $st = $_GET['st'];
    $et = $_GET['et'];
    $s = explode(" ", $st);
    $e = explode(" ", $et);
    $dates = getBetweenDates($s[0], $e[0]);

    $st_obj = new DateTime($st);
    $et_obj = new DateTime($et);
    $st_obj->setTime(0, 0, 0);
    $et_obj->setTime(23, 59, 59);
    $vehicle_ids = isset($_GET['vehicle_ids']) ? explode(',', $_GET['vehicle_ids']) : [];
    if (empty($vehicle_ids)) {
        die('No vehicle IDs provehicle_ided.');
    }

    require_once 'Classes/PHPExcel.php';
    $objPHPExcel = new PHPExcel();
    $sheet = $objPHPExcel->getActiveSheet();

    // --- Styling Definitions ---
    $darkRedColor = '800000';
    $lightGrayColor = 'D3D3D3';
    $whiteColor = 'FFFFFF';
    $blackColor = '000000';
    

    $thickRedBorder = [
        'borders' => [
            'outline' => [
                'style' => PHPExcel_Style_Border::BORDER_THICK,
                'color' => ['rgb' => $darkRedColor],
            ],
        ],
    ];

    $thinBlackBorder = [
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $headerStyleArray = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => ['rgb' => $darkRedColor],
        ],
        'font' => [
            'bold' => true,
            'color' => ['rgb' => $whiteColor],
            'size' => 12,
        ],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            'wrap' => true,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $grandTotalStyleArray = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => ['rgb' => $lightGrayColor],
        ],
        'font' => ['bold' => true],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $dataCellStyleArray = [
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    // Report Title
    $mergeTo = PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids));
    $sheet->mergeCells('A1:' . $mergeTo . '1');
    $sheet->setCellValue('A1', 'Date Wise Monthly Travel Summary Report');
    $sheet->getStyle('A1')->applyFromArray([
        'font' => ['size' => 16, 'bold' => true, 'color' => ['rgb' => $darkRedColor]],
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    ]);

    // Report Period
    $formatted_st = $st_obj->format('j-F-Y H:i:s');
    $formatted_et = $et_obj->format('j-F-Y H:i:s');
    $reportPeriod = "Report Period $formatted_st to $formatted_et";
    $sheet->setCellValue('A2', $reportPeriod);
    $sheet->mergeCells('A2:' . $mergeTo . '2');
    $sheet->getStyle('A2')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => $darkRedColor]],
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    ]);

    $headerRow = 4;

    // Date Header
    $sheet->mergeCells("A{$headerRow}:A" . ($headerRow + 2));
    $sheet->setCellValue("A{$headerRow}", "Date");
    $sheet->getStyle("A{$headerRow}")->applyFromArray($headerStyleArray);

    $colIndex = 1;
    $vehicleInfo = [];
    foreach ($vehicle_ids as $vehicle_id) {
       $cust = getCustomerDetails2($connection_crm, $vehicle_id);
     
        $sub_query1 = "SELECT dbo.[GetVehiclesUserName](?)";
    $stmt1 = sqlsrv_prepare($connection_crm, $sub_query1, array($vehicle_id));

    if (!sqlsrv_execute($stmt1)) {
        echo "Error executing GetVehiclesUserName: " . print_r(sqlsrv_errors(), true);
        continue;
    }

    $row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_NUMERIC);

    // 3. Prepare your result data
    $username = 'No Name Found';

    if ($row1[0] != '-' && isset($row1[0]) && !empty($row1[0])) {
        $name = $row1[0];
    } else {
        $name = ($cust['FNAME'] ?? '') . ' ' . ($cust['LNAME'] ?? '');

    }
            $regNum = $cust['REG'] ?? '';
        $city = $cust['CITY'] ?? '';

        $columnLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        $sheet->mergeCells("{$columnLetter}{$headerRow}:{$columnLetter}" . ($headerRow + 2));
        $sheet->setCellValue("{$columnLetter}{$headerRow}", $regNum . "\n" . $name . "\n" . $city);
        $sheet->getStyle("{$columnLetter}{$headerRow}")->applyFromArray($headerStyleArray);

        $vehicleInfo[$vehicle_id] = $columnLetter;
        $colIndex++;
    }

    $rowIndex = $headerRow + 3;
    $vehicleTotals = array_fill_keys($vehicle_ids, 0);
    $grandTotal = 0;
    $rowCounter = 0;

    for ($date = clone $st_obj; $date <= $et_obj; $date->modify('+1 day')) {
        $formattedDate = $date->format('Y-m-d');
        $sheet->setCellValue("A{$rowIndex}", $formattedDate);
        $sheet->getStyle("A{$rowIndex}")->applyFromArray($dataCellStyleArray);
        $sheet->getStyle("A{$rowIndex}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        // Apply alternating row colors
        if ($rowCounter % 2 != 0) {
            $sheet->getStyle("A{$rowIndex}:" . PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids) + 1) . "{$rowIndex}")
                ->getFill()
                ->getStartColor()->setRGB('F0F0F0'); // Light gray for odd rows
        }

        $tableName = 'TrackData' . $date->format('Ymd');

        foreach ($vehicle_ids as $vehicle_id) {
            $sql_all_points = "
                SELECT [Y], [X]
                FROM [Tracking].[dbo].[$tableName]
                WHERE [V_Id] = ?
                ORDER BY [GpsTime] ASC
            ";

            $query = sqlsrv_prepare($connection_tracking, $sql_all_points, [$vehicle_id]);
            $totalDistance = 0;

            if ($query && sqlsrv_execute($query)) {
                $prevLat = null;
                $prevLon = null;

                while ($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
                    $currLat = $row['Y'];
                    $currLon = $row['X'];

                    if (($currLat == 0 || $currLat == -1) && ($currLon == 0 || $currLon == -1)) {
                        continue;
                    }

                    if (!is_null($prevLat) && !is_null($prevLon)) {
                        $segmentDistance = getDistance($prevLat, $prevLon, $currLat, $currLon);
                        $totalDistance += $segmentDistance;
                    }

                    $prevLat = $currLat;
                    $prevLon = $currLon;
                }
            }

            $roundedDistance = round($totalDistance, 2);
            $colLetter = $vehicleInfo[$vehicle_id];
            $sheet->setCellValue("{$colLetter}{$rowIndex}", $roundedDistance);
            $sheet->getStyle("{$colLetter}{$rowIndex}")->applyFromArray($dataCellStyleArray);
            // $sheet->getStyle("{$colLetter}{$rowIndex}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

            $vehicleTotals[$vehicle_id] += $roundedDistance;
            $grandTotal += $roundedDistance;
        }
        $rowIndex++;
        $rowCounter++;
    }

    // Grand Total Row
    $sheet->setCellValue("A{$rowIndex}", "Grand Total");
    $sheet->getStyle("A{$rowIndex}")->applyFromArray($grandTotalStyleArray);

    foreach ($vehicle_ids as $vehicle_id) {
        $colLetter = $vehicleInfo[$vehicle_id];
        $sheet->setCellValue("{$colLetter}{$rowIndex}", round($vehicleTotals[$vehicle_id], 2));
        $sheet->getStyle("{$colLetter}{$rowIndex}")->applyFromArray($grandTotalStyleArray);
    }

    // Thin black border over all data
    $sheet->getStyle("A{$headerRow}:" . PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids)) . "{$rowIndex}")
        ->applyFromArray($thinBlackBorder);

    // Thick red outer border
    $lastColumnLetter = PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids));
    $sheet->getStyle("A1:{$lastColumnLetter}{$rowIndex}")->applyFromArray($thickRedBorder);
    $highestColumn = $sheet->getHighestColumn(); // e.g. 'F'

    // // Auto-size columns
    // foreach (range('A', $highestColumn) as $column) {
    //     $sheet->getColumnDimension($column)->setAutoSize(true);
    // }

    $sheet->getColumnDimension('A')->setWidth(15);

    // Set widths for vehicle columns based on name length
    $colIndex = 1;
    foreach ($vehicle_ids as $vehicle_id) {
        $cust = getCustomerDetails2($connection_crm, $vehicle_id);
        $name = trim(($cust['FNAME'] ?? '') . ' ' . ($cust['LNAME'] ?? ''));

        $columnLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        
        $width = max(20, strlen($name) * 0.9); // Adjust scaling factor as needed
        $sheet->getColumnDimension($columnLetter)->setWidth($width);

        $colIndex++;
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Monthly_Travel_Summary.xlsx"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    exit;

}

else if ($type == 'daily_track_summary') {
    $st = $_GET['st'];
    $et = $_GET['et'];
    $s = explode(" ", $st);
    $e = explode(" ", $et);
    $dates = getBetweenDates($s[0], $e[0]);

    $st_obj = new DateTime($st);
    $et_obj = new DateTime($et);
    $st_obj->setTime(0, 0, 0);
    $et_obj->setTime(23, 59, 59);
    $vehicle_ids = isset($_GET['vehicle_ids']) ? explode(',', $_GET['vehicle_ids']) : [];
    if (empty($vehicle_ids)) {
        die('No vehicle IDs provehicle_ided.');
    }

    // Load PHPExcel
    require_once 'Classes/PHPExcel.php';
    $objPHPExcel = new PHPExcel();
    $sheet = $objPHPExcel->getActiveSheet();

    // --- Styling Definitions ---
    $darkRedColor = '800000';
    $lightGrayColor = 'D3D3D3';
    $whiteColor = 'FFFFFF';
    $blackColor = '000000';

    $thickRedBorder = [
        'borders' => [
            'outline' => [
                'style' => PHPExcel_Style_Border::BORDER_THICK,
                'color' => ['rgb' => $darkRedColor],
            ],
        ],
    ];

    $thinBlackBorder = [
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $headerStyleArray = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => ['rgb' => $darkRedColor],
        ],
        'font' => [
            'bold' => true,
            'color' => ['rgb' => $whiteColor],
            'size' => 12,
        ],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
            'wrap' => true,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $grandTotalStyleArray = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => ['rgb' => $lightGrayColor],
        ],
        'font' => ['bold' => true],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    $dataCellStyleArray = [
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => ['rgb' => $blackColor],
            ],
        ],
    ];

    // Report Title
    $mergeTo = PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids));
    $sheet->mergeCells('A1:' . $mergeTo . '1');
    $sheet->setCellValue('A1', 'Date Wise Daily Travel Summary Report');
    $sheet->getStyle('A1')->applyFromArray([
        'font' => ['size' => 16, 'bold' => true, 'color' => ['rgb' => $darkRedColor]],
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    ]);

    // Report Period
    $formatted_st = $st_obj->format('j-F-Y H:i:s');
    $formatted_et = $et_obj->format('j-F-Y H:i:s');
    $reportPeriod = "Report Period $formatted_st to $formatted_et";
    $sheet->setCellValue('A2', $reportPeriod);
    $sheet->mergeCells('A2:' . $mergeTo . '2');
    $sheet->getStyle('A2')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => $darkRedColor]],
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    ]);

    $headerRow = 4;

    // Date Header
    $sheet->mergeCells("A{$headerRow}:A" . ($headerRow + 2));
    $sheet->setCellValue("A{$headerRow}", "Date");
    $sheet->getStyle("A{$headerRow}")->applyFromArray($headerStyleArray);

    $colIndex = 1;
    $vehicleInfo = [];
    foreach ($vehicle_ids as $vehicle_id) {
       $cust = getCustomerDetails2($connection_crm, $vehicle_id);
     
        $sub_query1 = "SELECT dbo.[GetVehiclesUserName](?)";
    $stmt1 = sqlsrv_prepare($connection_crm, $sub_query1, array($vehicle_id));

    if (!sqlsrv_execute($stmt1)) {
        echo "Error executing GetVehiclesUserName: " . print_r(sqlsrv_errors(), true);
        continue;
    }

    $row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_NUMERIC);

    // 3. Prepare your result data
    $username = 'No Name Found';

    if ($row1[0] != '-' && isset($row1[0]) && !empty($row1[0])) {
        $name = $row1[0];
    } else {
        $name = ($cust['FNAME'] ?? '') . ' ' . ($cust['LNAME'] ?? '');

    }        $regNum = $cust['REG'] ?? '';
        $city = $cust['CITY'] ?? '';

        $columnLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        $sheet->mergeCells("{$columnLetter}{$headerRow}:{$columnLetter}" . ($headerRow + 2));
        $sheet->setCellValue("{$columnLetter}{$headerRow}", "$regNum\n$name\n$city");
        $sheet->getStyle("{$columnLetter}{$headerRow}")->applyFromArray($headerStyleArray);

        $vehicleInfo[$vehicle_id] = $columnLetter;
        $colIndex++;
    }

    $rowIndex = $headerRow + 3;
    $vehicleTotals = array_fill_keys($vehicle_ids, 0);
    $grandTotal = 0;

    $date = clone $st_obj;
    $formattedDate = $date->format('Y-m-d');
    $sheet->setCellValue("A{$rowIndex}", $formattedDate);
    $sheet->getStyle("A{$rowIndex}")->applyFromArray($dataCellStyleArray);

    $tableName = 'TrackData' . $date->format('Ymd');

    foreach ($vehicle_ids as $vehicle_id) {
        $sql_all_points = "
            SELECT [Y], [X]
            FROM [Tracking].[dbo].[$tableName]
            WHERE [V_Id] = ?
            ORDER BY [GpsTime] ASC
        ";

        $query = sqlsrv_prepare($connection_tracking, $sql_all_points, [$vehicle_id]);
        $totalDistance = 0;

        if ($query && sqlsrv_execute($query)) {
            $prevLat = null;
            $prevLon = null;

            while ($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
                $currLat = $row['Y'];
                $currLon = $row['X'];

                if (($currLat == 0 || $currLat == -1) && ($currLon == 0 || $currLon == -1)) {
                    continue;
                }

                if (!is_null($prevLat) && !is_null($prevLon)) {
                    $segmentDistance = getDistance($prevLat, $prevLon, $currLat, $currLon);
                    $totalDistance += $segmentDistance;
                }

                $prevLat = $currLat;
                $prevLon = $currLon;
            }
        }

        $roundedDistance = round($totalDistance, 2);
        $colLetter = $vehicleInfo[$vehicle_id];
        $sheet->setCellValue("{$colLetter}{$rowIndex}", $roundedDistance);
        $sheet->getStyle("{$colLetter}{$rowIndex}")->applyFromArray($dataCellStyleArray);

        $vehicleTotals[$vehicle_id] += $roundedDistance;
        $grandTotal += $roundedDistance;
    }
    $rowIndex++;

    // Grand Total Row
    $sheet->setCellValue("A{$rowIndex}", "Grand Total");
    $sheet->getStyle("A{$rowIndex}")->applyFromArray($grandTotalStyleArray);

    foreach ($vehicle_ids as $vehicle_id) {
        $colLetter = $vehicleInfo[$vehicle_id];
        $sheet->setCellValue("{$colLetter}{$rowIndex}", round($vehicleTotals[$vehicle_id], 2));
        $sheet->getStyle("{$colLetter}{$rowIndex}")->applyFromArray($grandTotalStyleArray);
    }

    // Thin black border over all data
    $sheet->getStyle("A{$headerRow}:" . PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids)) . "{$rowIndex}")
        ->applyFromArray($thinBlackBorder);

    // Thick red outer border
    $lastColumnLetter = PHPExcel_Cell::stringFromColumnIndex(count($vehicle_ids));
    $sheet->getStyle("A1:{$lastColumnLetter}{$rowIndex}")->applyFromArray($thickRedBorder);

    // // Auto-size columns
    // foreach (range('A', $lastColumnLetter) as $column) {
    //     $sheet->getColumnDimension($column)->setAutoSize(true);
    // }

    $sheet->getColumnDimension('A')->setWidth(15);

    // Set widths for vehicle columns based on name length
    $colIndex = 1;
    foreach ($vehicle_ids as $vehicle_id) {
        $cust = getCustomerDetails2($connection_crm, $vehicle_id);
        $name = trim(($cust['FNAME'] ?? '') . ' ' . ($cust['LNAME'] ?? ''));

        $columnLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        
        $width = max(20, strlen($name) * 0.9); // Adjust scaling factor as needed
        $sheet->getColumnDimension($columnLetter)->setWidth($width);

        $colIndex++;
    }
    
    // Output file
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Daily_Travel_Summary.xlsx"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    exit;
}

function getCustomerDetails2($connection, $v_id)
{
    $cust_detail = array();
    $tsql = "
        SELECT C.FNAME, A.VEH_REG, C.LNAME, city.C_NAME
        FROM dbo.VEHICLES AS A
        INNER JOIN dbo.INSTALLATION AS B ON A.V_ID = B.V_ID
        INNER JOIN dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID
        INNER JOIN dbo.CITY ON city.C_ID = C.C_ID
        WHERE A.V_ID = ?
    ";
    $params = array($v_id);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
    if ($stmt && sqlsrv_execute($stmt)) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
            $cust_detail['LNAME'] = $row['LNAME'];
            $cust_detail['CITY'] = $row['C_NAME'];
        }
        return $cust_detail;
    } else {
        echo "Error in statement execution.\n";
        die(print_r(sqlsrv_errors(), true));
    }
}





?>