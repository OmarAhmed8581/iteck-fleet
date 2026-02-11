<?php  
session_start();


include('database.php');
include('func.php');
ini_set('max_execution_time', '3600');
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
require_once __DIR__ . '/vendor/autoload.php';

// echo "hello ";
// die;

// session_start();

include('html2pdf.php');
require_once 'dompdf/autoload.inc.php';

if(!array_key_exists('FleetId',$_SESSION)){
  echo "Session timeout please login again";
  die;
}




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

// var_dump($_POST);
// die;

if(!array_key_exists('type',$_POST)){
  $_POST = $_SESSION['post_data'];
}
else{
  $_SESSION['post_data'] = $_POST;
}

$type = $_POST['type'];
if($type == 'customize_geofence')
{
    ini_set('max_execution_time', '20000');
    $grand_total_distance = 0;
    $grand_total_driving = 0;
    $grand_total_idle = 0;
    $grand_total_os = 0;
    $grand_total_eng = 0;
    $grand_total_fence = 0;
    $fence_rows =array();
    try
    {
        $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
                'tempDir' => __DIR__ . '/tmp',
                'format' => 'A4-L'
            ]);
        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
      
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
    
        $objectids = filter($_POST['objectids']);        
        $obj_arr = explode(',',$objectids);

        $vehicle_id = filter($_POST['vehicle_id']);
        $veh_id_arr = explode(',',$vehicle_id);

        // var_dump($)


        
        $dates = getBetweenDates($s[0], $e[0]);
        // var_dump($e);
        // die;
        $dates=tablecheck($connection_tracking,$dates);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
          <div class="flex-item-left">
              <img src="./assets/Images/download.png" alt="" width="150" />
          </div>
          <div class="flex-item-center">
              <p>Report Genenrated On '.date("l, d-F-Y").'</p>
              <h4>Customized Geo Fence <span style="font-weight: normal"> Report</span></h4>
          </div>
          <div class="flex-item-right">
              <img src="./assets/Images/download 1.png" alt="" width="150" />
          </div>
      </div>');
      $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Customized Geo Fence Report</title>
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
        color: #e35614;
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
        padding: 2px 0 2px 10px;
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
      }
      .icon {
         margin-top:25%;
        padding:8%;
        height:40px;
        border-radius: 50%;
      }
      .empty_space{
        Background-color: #5596c9;
          height: 48px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .empty_space2{
       Background-color: #76cb81;
        height: 50px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .box2 {
        width: 13.5%;
        color: #1770b8;
        font-size: 12px;
        padding: 15px;
        margin-left: 5px;
        float:left;
      }
      .model {
        font-size: 12px;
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
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 4px;
        font-size: 9px;
      }
      tr:nth-child(even) {
        background-color: white;
      }
      .link{
        color:black;
        text-decoration: none;
      }
    </style>
  </head>
  <body>';
  $vehiclecount_geofence=0;
  foreach ($veh_id_arr as $index => $veh_id) {
    $obj = $obj_arr[$index];
    $total_distance = 0;
    $total_driving = 0;
    $total_idle = 0;
    $total_os = 0;
    $total_eng = 0;
    $total_fence = 0;
    $details = getVehicleDetails($connection_crm,$obj);
    if (sizeof($details) == 0)
      continue;
    // var_dump($details);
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


        $res = '<table>
        <thead>
          <tr>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Location 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Geo Fence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Distance<br/><span class="span">Km</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Engine Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
             Driving Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
              Stop Idle Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence-In Duration<br/><span class="span">hh:mm:ss</span>
            </th>
           
            
          </tr>
        </thead>
          <tbody id="data">';
          $entered_count = 0;
        $exit_count = 0;
        
        // Query per vehicle
        $data_query = "SELECT 
                          [MessageText],
                          [ZoneName],
                          [GpsTime],
                          [Speed],
                          [Number],[X],[Y]
                       FROM [Tracking].[dbo].[CustomizeZoneAlert] 
                       WHERE [VehicleId] = ?  and  [GpsTime] >= ? and [GpsTime] <= ?";
        $data_params = array($veh_id,$st,$et);


        $data = sqlsrv_query($connection_tracking, $data_query, $data_params);
$pending = null;   // holds one active entry at a time

while ($data && $data_row = sqlsrv_fetch_array($data, SQLSRV_FETCH_ASSOC)) {

    $MessageText = $data_row['MessageText'];
    $GpsTime     = $data_row['GpsTime'];
    $zone        = $data_row['ZoneName'];

    if (stripos($MessageText, 'entered') !== false) {
        // start a new pending entry EACH time we see 'entered'
        $pending = [
            'time'      => $GpsTime,
            'zone'      => $zone,
            'location'  => getGeocodedLocation($data_row['Y'],$data_row['X'])
        ];

    } elseif (stripos($MessageText, 'left') !== false && $pending) {
        // we have a matching exit -> output ONE row for THIS pair
        $result = getCompiledDataBwTimestrack(
            $connection_tracking,
            $pending['time']->format('Y-m-d H:i:s'),
            $GpsTime->format('Y-m-d H:i:s'),
            $veh_id
        );
        $total_distance += $result['dis'];
        $total_eng += $result['eng_dur'];
        $total_driving += $result['mov_dur'];
        $total_idle += $result['idle_dur'];
        $total_os += $result['os_dur'];
        $total_fence += getDatetimeDifference($pending['time'],$GpsTime); 


        $res .= '<tr>'
              . '<td>'.$pending['time']->format('Y-m-d H:i:s').'</td>'
              . '<td>'.$GpsTime->format('Y-m-d H:i:s').'</td>'
              . '<td>'.$pending['location'].'</td>'
              . '<td>'.getGeocodedLocation($data_row['Y'],$data_row['X']).'</td>'
              . '<td>'.$pending['zone'].'</td>'
              . '<td>'.round($result['dis'],2).'</td>'
              . '<td>'.seconds2human($result['eng_dur']).'</td>'
              . '<td>'.seconds2human($result['mov_dur']).'</td>'
              . '<td>'.seconds2human($result['idle_dur']).'</td>'
              . '<td>'.seconds2human(getDatetimeDifference($pending['time'],$GpsTime)).'</td>'
              . '</tr>';

        // clear so the NEXT entry starts a fresh pair
        $pending = null;
    }
}


// After the loop, if the last entry never exited
if ($pending) {
    $res .= '<tr>'
          . '<td>'.$pending['time']->format('Y-m-d H:i:s').'</td>'
          . '<td>-</td>'
          . '<td>'.$pending['location'].'</td>'
          . '<td>-</td>'
          . '<td>'.$pending['zone'].'</td>'
          . '<td>-</td><td>-</td><td>-</td><td>-</td><td>-</td>'
          . '</tr>';
}

        $report .= '<div class="row"><div class="box box-3">
        <span class="total total-green">
        Distance<br/>Km<br/><span class="price">'.round($total_distance,2).'</span>
        <div class="empty_space2"><img
        src="./assets/images/mileage.png"
        alt=""
        class="icon"
        /></div>
        </span>
        </div>

        <div class="box box-3">
        <span class="total total-green">
        Driving<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_driving).'</span>
        <div class="empty_space2"><img
        src="./assets/images/wheel.png"
        alt=""
        class="icon"
        /></div>
        </span>
        </div>

        <div class="box box-3">
        <span class="total total-green">
        Stop Idle<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_idle).'</span>
        <div class="empty_space2"><img
        src="./assets/images/idle.png"
        alt=""
        class="icon"
        /></div>
        </span>
        </div>


        <div class="box box-3">
        <span class="total total-green">
        Engine<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_eng).'</span>
        <div class="empty_space2"><img
        src="./assets/images/maxspeed.png"
        alt=""
        class="icon"
        /></div>
        </span>
        </div>

        <div class="box box-3">
        <span class="total total-green">
        Fence-In<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_fence).'</span>
        <div class="empty_space2"><img
        src="./assets/images/fence.png"
        alt=""
        class="icon"
        /></div>
        </span>
        </div>

        </div>

        <div class="row" style="margin-top:10px">
        </div>';

        
        $res .= '</tbody></table>';
        $grand_total_distance += $total_distance;
        $grand_total_driving += $total_driving;
        $grand_total_idle += $total_idle;

        $grand_total_eng += $total_eng;
        $grand_total_fence += $total_fence;
        $report .= $res;

        
    array_push($fence_rows,$report);
    $vehiclecount_geofence++;

  }

   $html .= '<div class="container">
  <div class="report-container">
  <p class="report">
  Report For:
  <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
</p>';
$html .= '<div class="row" style="margin-top:10px">
            <div class="box">
              <span class="total">
                Total Vehicles<br/><br/><span class="price">'.$vehiclecount_geofence.'</span>       
                <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
              </span>
            </div>
            

            <div class="box">
              <span class="total">
                Total Distance<br/>Km <br/><span class="price">'.round($grand_total_distance,2).'</span>          
                <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
              </span>
            </div>

            <div class="box">
              Total Driving<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_driving).'</span>
                
                <div class="empty_space"><img src="./assets/images/wheel.png" alt="" class="icon" /></div>
              </span>
            </div>
          <div class="box">
          <span class="total">
            Total Stop Idle<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($grand_total_idle).'</span>       
            <div class="empty_space"><img src="./assets/images/idle.png" alt="" class="icon" /></div>
          </span>
        </div>

                <div class="box">
          <span class="total">
            Total Engine<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_eng).'</span>           
            <div class="empty_space"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Fence<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_fence).'</span>          
            <div class="empty_space"><img src="./assets/images/fence.png" alt="" class="icon" /></div>
          </span>
        </div>
          
    </div>
    <div class="row" style="margin-top:10px">
        



        
      </div>';


$html.= '</div>
</div></body>

</html>';
// $mpdf->AddPage('L');
$mpdf->WriteHTML($html);
 for($x = 0; $x < sizeof($fence_rows); $x++) 
      {
        $mpdf->WriteHTML($fence_rows[$x]);
        if ($x+1 <sizeof($fence_rows)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
$mpdf->Output('Customized Geo Fence Report.pdf', 'I');
ob_end_flush();
    }
    //catch exception
    catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
    } 
    
}
else if ($type=='calibrateFuelReading'){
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
          <h4>Trip Report with Fuel</h4>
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
        <title>Trip Report with Fuel</title>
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
      <body>';
    $mpdf->WriteHTML($html);
   
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $mileages = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $distance_total = 0.0;
    $driving_total = 0.0;
    $idle_total = 0.0;
    $stop_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    $fuel_consumption = 0.0;
    $fuel_filling = 0.0;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);

    

    $dates=tablecheck($connection_tracking,$dates);
    $total_grand=array();
   //  for($i=0;$i<count($dates);$i++){
   //   $total_grand[$dates[$i]]=0;
   //  }

    $vehicle_count=0;

     $vehicle_id = filter($_POST['vehicle_id']);
     $vehicle_id_arr = explode(",", $vehicle_id);

    foreach ($obj_arr as $obj)
    {
      $distance = 0.0;
      $fuel_burn = 0.0;
      $fuel_cost = 0.0;
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;

      $report ='
      <div class="row">
        <div class="box2">
          <span class="model" style="font-weight: bold;">
            
            Vehicle # '.$details['REG'].' <br/><span class="model1">Engine # '.$details['ENG'].'</span>
          </span>
        </div>
        <div class="box2">
        <span class="model" style="font-weight: bold;">
          Make: '.$details['MAKE'].' <br/><span class="model1">Chassis # '.$details['CHS'].'</span>
        </span>
        </div>
        <div class="box2">
        <span class="model" style="font-weight: bold;">
          Model: '.$details['MODEL'].' <br/><span class="model1">Year: '.$details['YEAR'].'</span>
        </span>
        </div>
        <div class="box2">
          <span class="model" style="font-weight: bold;">
          Color: '.$details['COLOR'].' <br/> 
          </span>
          <span class="model" style="font-weight: bold;">
          UserName: '.$details['FatherName'].'
          </span>
          
        </div>
      </div>';

      $calibrationData = get_vehicle_sensor($connection_crm,$vehicle_id);
      
    
    
      $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
        $fuel_avg=1;
        $fuel_type='';
        if($fuel_avg_array["petrol"] != 0)
        {
          $fuel_avg = $fuel_avg_array["petrol"];
          $fuel_type='petrol';
        }
        else if($fuel_avg_array["cng"]!=0)
        {
          $fuel_avg=$fuel_avg_array["cng"];
          $fuel_type='cng';
        }
        else
        {
          $fuel_avg = $fuel_avg_array["diesel"];
          $fuel_type='diesel';
        }
        $fuel_prices = get_fuel_prices($connection_crm,$st);
        // $body = get_trips($connection_tracking,$vehicle_id ,$st,$et,$dates);
        $body = get_calibrateFuelReading($connection_tracking,$vehicle_id ,$st,$et,$dates,$calibrationData);
        // var_dump($body);
        // die;
        $distance_total += round($body['total distance'],1);
        $idle_total += round($body['total idle'],1);
        $stop_total += round($body['total stop'],1);
        $driving_total += round($body['total driving'],1);


        foreach ($body['total trips date'] as $key => $value) {
          if (isset($total_grand[$key])) {
            $total_grand[$key] += $value;
          } else {
            $total_grand[$key] = $value;
          }
        }

        $distance = round($distance,2);
        $fuel_burn = round(($distance/$fuel_avg),2);
        $fuel_consumption += round($body['total fuel consumed'],2);
        $fuel_filling += round($body['total fuel filling'],2);
        $fuel_burn_total += $fuel_burn;
        $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
        $fuel_cost_total += $fuelcost;
        $report .= '

        <div class="row">
          <div class="box">
            <span class="total">
              Distance<br/><span class="price">'.round($body['total distance'],1).' km</span>
              <img
                src="./assets/images/Greenlocation.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
          
          <div class="box">
            <span class="total">
              Driving Time<br/><span class="price">'.seconds2DHMS(round($body['total driving'],0)).'</span>
              <img src="./assets/images/wheel.png" alt="" class="icon" />
              <div class="empty_space2"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Idle Time<br/><span class="price">'.seconds2DHMS(round($body['total idle'],0)).'</span>
              <img
                src="./assets/images/idle.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Stop Time<br/><span class="price">'.seconds2DHMS(round($body['total stop'],0)).'</span>
              <img
                src="./assets/images/stop.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>

          <div class="box">
            <span class="total">
              Total Trips<br/><span class="price">'.$body['total trips'].'</span>
              <img
                src="./assets/images/Greenlocation.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
            Consumption/Filling<br/><span class="price">'.round($body['total fuel consumed'],2).' ltr/'.round($body['total fuel filling'],2).' ltr</span>
              <img
                src="./assets/images/Greenfuel.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
        </div>';
        $report .= $body['res'];
        $report .= $body['res1'];
        array_push($mileages, $report);
      


      // echo $body;
      // die;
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
          Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
          <img src="./assets/images/loaction.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Driving Time <br/><span class="price">'.seconds2DHMS(round($driving_total,0)).'</span>
          <img src="./assets/images/wheel.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Idle Time <br/><span class="price">'.seconds2DHMS(round($idle_total,0)).'</span>
          <img src="./assets/images/idle.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Stop Time <br/><span class="price">'.seconds2DHMS(round($stop_total,0)).'</span>
          <img src="./assets/images/stop.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
          <img src="./assets/images/car.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>

      <div class="box">
      <span class="total">
      Consumption/Filling<br/><span class="price">'.round($fuel_consumption,2).' ltr/'.round($fuel_filling,2).' ltr</span>
        <img src="./assets/images/fuel.png" alt="" class="icon" />
        <div class="empty_space"></div>
      </span>
    </div>  
    </div>';
    $mpdf->WriteHTML($html);
    // var_dump($mileages);
    // die;
    for($x = 0; $x < sizeof($mileages); $x++) 
    {
      $mpdf->WriteHTML($mileages[$x]);
      if ($x+1 <sizeof($mileages)) 
      $mpdf->AddPage('L');
    }


    


    // $mpdf->AddPage('L');
    //$mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Trips Report Fuel.pdf', 'I');
    ob_end_flush();

  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}
else if ($type == 'monthlyJourney') {
  // Set extended timeout
  ini_set('max_execution_time', '5000');
  try {
      $reports = array();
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
          <h4>Monthly Journey Report</h4>
      </div>
      <div class="flex-item-right">
          <img src="./assets/images/download 1.png" alt="" width="150" />
      </div>
      </div>
      ');
    $html = '<!DOCTYPE html>
          <html lang="en">
          <head>  
            <title>Journey Report</title>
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
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $s = explode(" ", $st);
    $e = explode(" ", $et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $vehicle_count = 0;

    $dates = tablecheck($connection_tracking, $dates);
    $details = getVehicleDetails_list($connection_crm, $objectids);
    $granddistance = $grandfuelburned = 0 ;
    $rowNum = 1;
    foreach ($obj_arr as $obj) {
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count += 1;

        $cr = get_summary_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);

        $username = "";
        $total_distance = $cr['total_distance'];
        $avg = $cr['avg'];
        $fuel_burned = $cr['fuel_burned'];
        // $fuel_cost = $cr['fuel_cost'];
        
        // $sub_query1 = "SELECT dbo.[GetVehiclesUserName](?)";
        // $stmt1 = sqlsrv_prepare($connection_crm, $sub_query1, array($vehicle_id));

        // if (!sqlsrv_execute($stmt1)) {
        //     echo "Error executing GetVehiclesUserName: " . print_r(sqlsrv_errors(), true);
        //     continue;
        // }

        // $row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_NUMERIC);

        // $username = 'No Name Found';

        // if ($row1[0] != '-' && isset($row1[0]) && !empty($row1[0])) {
        //     $username = $row1[0];
        // } else {
        //     $stmt2 = sqlsrv_prepare($connection_crm, "SELECT TOP 1 
        //     [CustomerName]
        //     FROM [ERP_Tracking].[dbo].[VehiclesDetails] where Vehicle_Id = ?", [$vehicle_id]);
        //     if (sqlsrv_execute($stmt2)) {
        //         $row2 = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_NUMERIC);
        //         if ($row2 !== null && isset($row2[0])) {
        //             $username = strtoupper($row2[0]);
        //         }
        //     }
        // }
        $report .= " <tr>
            <td>{$rowNum}</td>
            <td>{$details[$obj]['REG']}</td>
            <td>{$details[$obj]['username']}</td>
            <td>{$cr['total_distance']}</td>
            <td>{$cr['avg']}</td>
            <td>{$cr['fuel_burned']}</td>
        </tr>";
                $rowNum++;

        array_push($reports, $report);

        $granddistance += $total_distance;
        $grandfuelburned += $fuel_burned;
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
            <img src="./assets/images/car1.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
          </div>
          <div class="box">
            <span class="total">
              Total Fuel Burned <br/><span class="price">'.(int)$grandfuelburned.' ltrs</span>
              <img src="./assets/images/Fuel.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Distance<br/><span class="price" >'.round($granddistance,2).' Km</span>
              <img src="./assets/images/loaction.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
        </div>
    </div>
  </div>';
    $html .= '<table>
        <thead>
        <tr>
        <th scope="col">S#</th>
        <th scope="col">Vehicle #</th>
        <th scope="col">User Name / Under Use</th>
        <th scope="col">Distance Covered</th>
        <th scope="col">AVG.</th>
        <th scope="col">Fuel Burned In Ltrs</th>
    </tr>
        </thead>
        <tbody id="data">';
    $html .= $report;
$html .= '</table></body></html>';
$mpdf->WriteHTML($html);
  
    ob_clean();
    $mpdf->Output('Journey Report.pdf', 'I');          
    ob_end_flush();
            
  } catch (Exception $e) {
      echo 'Message: ' . $e->getMessage();
  }
}
else if($type=='trip'){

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
              <h4>Trip Report</h4>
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
          <title>Trip Report</title>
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
        <body>';
        $mpdf->WriteHTML($html);


           $report = '';
           $objectids = filter($_POST['objectids']);
           $obj_arr = explode(",", $objectids);
           $mileages = array();
           $st = filter($_POST['st']);
           $et = filter($_POST['et']);
           $distance_total = 0.0;
           $driving_total = 0.0;
           $idle_total = 0.0;
           $stop_total = 0.0;
           $fuel_burn_total = 0.0;
           $fuel_cost_total = 0.0;
           $fuel_prices = get_fuel_prices($connection_crm,$st);
           $s = explode(" ",$st);               
           $e = explode(" ",$et);
           $dates = getBetweenDates($s[0], $e[0]);

           

           $dates=tablecheck($connection_tracking,$dates);
           $total_grand=array();
          //  for($i=0;$i<count($dates);$i++){
          //   $total_grand[$dates[$i]]=0;
          //  }

           $vehicle_count=0;

            $vehicle_id = filter($_POST['vehicle_id']);
            $vehicle_id_arr = explode(",", $vehicle_id);
           foreach ($obj_arr as $obj)
           {
              $distance = 0.0;
            $fuel_burn = 0.0;
            $fuel_cost = 0.0;
            $details = getVehicleDetails($connection_crm,$obj);
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
            
            // $vehicle_id =get_vehicle_id($connection_crm,$obj);
           
            $report ='
            <div class="row">
              <div class="box2">
                <span class="model" style="font-weight: bold;">
                  
                  Vehicle # '.$details['REG'].' <br/><span class="model1">Engine # '.$details['ENG'].'</span>
                </span>
              </div>
              <div class="box2">
              <span class="model" style="font-weight: bold;">
                Make: '.$details['MAKE'].' <br/><span class="model1">Chassis # '.$details['CHS'].'</span>
              </span>
              </div>
              <div class="box2">
              <span class="model" style="font-weight: bold;">
                Model: '.$details['MODEL'].' <br/><span class="model1">Year: '.$details['YEAR'].'</span>
              </span>
              </div>
              <div class="box2">
                <span class="model" style="font-weight: bold;">
                Color: '.$details['COLOR'].' <br/> 
                </span>
                <span class="model" style="font-weight: bold;">
                UserName: '.$details['FatherName'].'
                </span>
                
              </div>
            </div>';
            //var_dump($details);
            $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
            $fuel_avg=1;
            $fuel_type='';
            if($fuel_avg_array["petrol"] != 0)
            {
              $fuel_avg = $fuel_avg_array["petrol"];
              $fuel_type='petrol';
            }
            else if($fuel_avg_array["cng"]!=0)
            {
              $fuel_avg=$fuel_avg_array["cng"];
              $fuel_type='cng';
            }
            else
            {
              $fuel_avg = $fuel_avg_array["diesel"];
              $fuel_type='diesel';
            }
            $fuel_prices = get_fuel_prices($connection_crm,$st);
            // $objectid,$st,$et,$vehicle_id,$dates
            $body = get_tripsAPI($obj ,$st,$et  , $vehicle_id,$dates);
            // var_dump($body);
            // die;
            $distance_total += round($body['total distance'],1);
            $idle_total += round($body['total idle'],1);
            $stop_total += round($body['total stop'],1);
            $driving_total += round($body['total driving'],1);

            // if (isset($body['total trips date']) && is_array($body['total trips date'])) {
            //   foreach ($body['total trips date'] as $key => $value) {
            //       if (isset($total_grand[$key])) {
            //           $total_grand[$key] += $value;
            //       } else {
            //           $total_grand[$key] = $value;
            //       }
            //   }
            // } else {
            //     // Handle the case when 'total trips date' is not found or is not an array
            //     // Example: initialize $total_grand to an empty array or handle the error
            //     $total_grand = [];
            // }

            $distance = round($distance,2);
            $fuel_burn = round(($distance/$fuel_avg),2);
            $fuel_burn_total += $fuel_burn;
            $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
            $fuel_cost_total += $fuelcost;
            $report .= '

            <div class="row">
              <div class="box">
                <span class="total">
                  Distance<br/><span class="price">'.round($body['total distance'],1).' km</span>
                  <img
                    src="./assets/images/Greenlocation.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              
              <div class="box">
                <span class="total">
                  Driving Time<br/><span class="price">'.seconds2DHMS(round($body['total driving'],0)).'</span>
                  <img src="./assets/images/wheel.png" alt="" class="icon" />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Idle Time<br/><span class="price">'.seconds2DHMS(round($body['total idle'],0)).'</span>
                  <img
                    src="./assets/images/idle.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Stop Time<br/><span class="price">'.seconds2DHMS(round($body['total stop'],0)).'</span>
                  <img
                    src="./assets/images/stop.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>

              <div class="box">
                <span class="total">
                  Total Trips<br/><span class="price">'.$body['total trips'].'</span>
                  <img
                    src="./assets/images/Greenlocation.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
            </div>';
            $report .= $body['res'];
            // $report .= $body['res1'];
            array_push($mileages, $report);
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
          Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
          <img src="./assets/images/loaction.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Driving Time <br/><span class="price">'.seconds2DHMS(round($driving_total,0)).'</span>
          <img src="./assets/images/wheel.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Idle Time <br/><span class="price">'.seconds2DHMS(round($idle_total,0)).'</span>
          <img src="./assets/images/idle.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Stop Time <br/><span class="price">'.seconds2DHMS(round($stop_total,0)).'</span>
          <img src="./assets/images/stop.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
          <img src="./assets/images/car.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      
    </div>';
    $mpdf->WriteHTML($html);
    for($x = 0; $x < sizeof($mileages); $x++) 
    {
      $mpdf->WriteHTML($mileages[$x]);
      if ($x+1 <sizeof($mileages)) 
      $mpdf->AddPage('L');
    }


    


    // $mpdf->WriteHTML($html);

    // $mpdf->AddPage('L');
    //$mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Trips Report.pdf', 'I');
    ob_end_flush();
      }

  //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }



  
}
else if($type=='trip_indus'){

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
              <h4>Trip Report</h4>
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
          <title>Trip Report</title>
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
        <body>';
        $mpdf->WriteHTML($html);


           $report = '';
           $objectids = filter($_POST['objectids']);
           $obj_arr = explode(",", $objectids);
           $mileages = array();
           $st = filter($_POST['st']);
           $et = filter($_POST['et']);
           $distance_total = 0.0;
           $driving_total = 0.0;
           $idle_total = 0.0;
           $stop_total = 0.0;
           $fuel_burn_total = 0.0;
           $fuel_cost_total = 0.0;
           $fuel_prices = get_fuel_prices($connection_crm,$st);
           $s = explode(" ",$st);               
           $e = explode(" ",$et);
           $dates = getBetweenDates($s[0], $e[0]);

           

           $dates=tablecheck($connection_tracking,$dates);
           $total_grand=array();
           $vehicle_count=0;

            $vehicle_id = filter($_POST['vehicle_id']);
            $vehicle_id_arr = explode(",", $vehicle_id);

            $report = '
              <table>
            <thead>
              <tr>
              <th scope="col">
                Dealership
              </th>
              <th scope="col">
                Chassis

              </th>
              <th scope="col">
                Tracking Number
              </th>
              <th scope="col">
                Start Time
              </th>
              <th scope="col">
                End Time
              </th>
              <th scope="col">
                Start Location 
              </th>
              <th scope="col">
                End Location
              </th>
              <th scope="col">
                Drive Time
              </th>
              <th scope="col">
                Idle Time
              </th>
              <th scope="col">
                Stop Time
              </th>
              <th scope="col">
                Distance Travelled
              </th>
              </tr>
            </thead>
              <tbody id="data">';
           foreach ($obj_arr as $obj)
           {
              $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;
            
            $dealership = get_dealership($connection_crm,$vehicle_id);
            $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
            $fuel_avg=1;
            $fuel_type='';
            if($fuel_avg_array["petrol"] != 0)
            {
              $fuel_avg = $fuel_avg_array["petrol"];
              $fuel_type='petrol';
            }
            else if($fuel_avg_array["cng"]!=0)
            {
              $fuel_avg=$fuel_avg_array["cng"];
              $fuel_type='cng';
            }
            else
            {
              $fuel_avg = $fuel_avg_array["diesel"];
              $fuel_type='diesel';
            }
            $fuel_prices = get_fuel_prices($connection_crm,$st);
            $body = get_trips_indus($connection_tracking,$vehicle_id ,$st,$et,$dates,$dealership  , $details['CHS'],$details['REG']);
            // $report.=$body['res'];
            $distance_total += round($body['total distance'],1);
            $idle_total += round($body['total idle'],1);
            $stop_total += round($body['total stop'],1);
            $driving_total += round($body['total driving'],1);


            foreach ($body['total trips date'] as $key => $value) {
              if (isset($total_grand[$key])) {
                $total_grand[$key] += $value;
              } else {
                $total_grand[$key] = $value;
              }
            }

            $distance = round($distance,2);
            $fuel_burn = round(($distance/$fuel_avg),2);
            $fuel_burn_total += $fuel_burn;
            $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
            $fuel_cost_total += $fuelcost;
           
            $report .= $body['res'];
            // $report .= $body['res1'];
            
           }
           $report .= "</tbody></table>";
           array_push($mileages, $report);
$html = '
<div class="container">
<div class="report-container">
    <p class="report">
      Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p>
    <div class="row">
      <div class="box">
        <span class="total">
          Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
          <img src="./assets/images/loaction.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Driving Time <br/><span class="price">'.seconds2DHMS(round($driving_total,0)).'</span>
          <img src="./assets/images/wheel.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Idle Time <br/><span class="price">'.seconds2DHMS(round($idle_total,0)).'</span>
          <img src="./assets/images/idle.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Stop Time <br/><span class="price">'.seconds2DHMS(round($stop_total,0)).'</span>
          <img src="./assets/images/stop.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      <div class="box">
        <span class="total">
          Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
          <img src="./assets/images/car.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
      
    </div>';
    $mpdf->WriteHTML($html);
    for($x = 0; $x < sizeof($mileages); $x++) 
    {
      $mpdf->WriteHTML($mileages[$x]);
      if ($x+1 <sizeof($mileages)) 
      $mpdf->AddPage('L');
    }


    // $mpdf->AddPage('L');
    //$mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Trips Report.pdf', 'I');
    ob_end_flush();
      }

  //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }

  
}
else if ($type == 'Alert')
{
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
            <h4>Alert Report</h4>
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
          <title>Alert Report</title>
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
        $mileages=array();
        $report = '';
        $objectids = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectids);
        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
        $total_battery= 0;
        $total_nogo = 0.0;
        $vehicle_count=0;
        $vehicle_id = filter($_POST['vehicle_id']);
        $details=getAlarmAert($connection_tracking , $vehicle_id,$st,$et);
        $html = '
    <div class="container">
      <div class="report-container">
          <p class="report">
            Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
          </p>
          <div class="row">
            <div class="box">
              <span class="total">
                Total GeoFence<br/><span class="price" >'.$details['total_nogo'].'</span>
                <img src="./assets/images/loaction.png" alt="" class="icon" />
                <div class="empty_space"></div>
              </span>
            </div>
            <div class="box">
              <span class="total">
                Total Battery <br/><span class="price">'.$details['total_battery'].'</span>
                <img src="./assets/images/Fuel.png" alt="" class="icon" />
                <div class="empty_space"></div>
              </span>
            </div>
            
          </div>';
          $mpdf->WriteHTML($html);

        
          $mpdf->WriteHTML($details['data']);
          ob_clean();
          $mpdf->Output('Alarm Alert Report.pdf', 'I');
          ob_end_flush();



  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'notification')
{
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
            <h4>Notification Report</h4>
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
          <title>Notification Report</title>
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
        $mileages=array();
        $report = '';
        $objectids = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectids);
        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
        $total_battery= 0;
        $total_nogo = 0.0;
        $vehicle_count=0;
        $vehicle_id = filter($_POST['vehicle_id']);
        $details=getNotifications($connection_tracking , $vehicle_id,$st,$et,$connection_crm);
        // echo $details;
        // die;
        
        $html = '
        <div class="container">
          <div class="report-container">
              <p class="report">
                Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
              </p>
              </div>';
              $mpdf->WriteHTML($html);



          $mpdf->WriteHTML($details);
          ob_clean();
          $mpdf->Output('Notification Report.pdf', 'I');
          ob_end_flush();



  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}
else if ($type == 'container_report')
{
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
            <h4>Container Lift Report</h4>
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
            <title>Basic Mileage Report</title>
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
    
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      $dates=tablecheck($connection_tracking,$dates);
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);

      $res = '<table>
        <thead>
        <tr>
          <th scope="col" class="border-left bg-primary text-white">
            S#
          </th>
          
          <th scope="col" class="border-left bg-primary text-white">
          Vehicle #

          </th>
          <th scope="col" class="border-left bg-primary text-white">
          Zone Name
 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
          Lat and Long
 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
            Alert Date and Time
          </th>
        </tr>
        </thead>
        <tbody id="data">';
        $count = 1;
      foreach ($obj_arr as $obj)
      {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        $body = get_container_report1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'],$details['REG']);
        for($i=0;$i<count($body);$i++){
          $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>'.$body[$i][0].'</td><td>'.$body[$i][2].'</td><td>'.$body[$i][1].'</td></tr>';		
          $rowNum++; // Move to the next row
          $count++;
        }
      }
      


      $res .= '</tbody></table>';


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
            </div>';
      $mpdf->WriteHTML($html);
      $mpdf->WriteHTML($res);
      ob_clean();
      $mpdf->Output('Container Lift Report.pdf', 'I');
      ob_end_flush();

  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }

}
else if ($type == 'OTC_report')
{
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
            <h4>OTC Report</h4>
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
            <title>OTC Report</title>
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
    
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      $dates=tablecheck($connection_tracking,$dates);
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);

      $res = '<table>
        <thead>
        <tr>
          <th scope="col" class="border-left bg-primary text-white">
            S#
          </th>
          
          <th scope="col" class="border-left bg-primary text-white">
          Vehicle #

          </th>
          <th scope="col" class="border-left bg-primary text-white">
          Zone Name
 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
          Lat and Long
 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
            Alert Date and Time
          </th>
        </tr>
        </thead>
        <tbody id="data">';
        $count = 1;
      foreach ($obj_arr as $obj)
      {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        // $body = get_container_report1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'],$details['REG']);
        // for($i=0;$i<count($body);$i++){
        //   $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>'.$body[$i][0].'</td><td>'.$body[$i][2].'</td><td>'.$body[$i][1].'</td></tr>';		
        //   $rowNum++; // Move to the next row
        //   $count++;
        // }

        if($_SESSION['FleetId']  == 1233){
          $including = ["SAW-RD20-01","SAW-RD20-02","SAW-RD20-03","SAW-REXC-01"];
        }else if($_SESSION['FleetId']  == 1292){
          $including = ['OKR-CP-01', 'OKR-CP-02', 'OKR-CP-03', 'OKR-CP-04', 'OKR-CP-05', 'OKR-CP-06',
          'OKR-AR-01', 'OKR-AR-02', 'OKR-AR-03', 'OKR-AR-04', 'OKR-AR-05', 'OKR-AR-06'];
        }
        else{
          $including = ["ARAAT-77","ARMCT-108"];
        }

        if (in_array($details['REG'], $including)) {
        $body = get_otc_report2($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'], $details['REG']);
        // var_dump($body);
        // die;
        for($i=0;$i<count($body);$i++){
          $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>'.$body[$i][0].'</td><td>'.$body[$i][2].'</td><td>'.$body[$i][1].'</td></tr>';		
    
          $rowNum++; // Move to the next row
          $count++;
        }
        
      
        if(count($body) == 0){
          $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>-</td><td>-</td><td>-</td></tr>';		
    
  
          $rowNum++; // Move to the next row
          $count++;
        }
      }
    
  
      }
      


      $res .= '</tbody></table>';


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
            </div>';
      $mpdf->WriteHTML($html);
      $mpdf->WriteHTML($res);
      ob_clean();
      $mpdf->Output('OTC Report.pdf', 'I');
      ob_end_flush();

  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }

}
// else if ($type == 'trip_SC')
// {
//   ini_set('max_execution_time', '1200');
//   try {
//     $mpdf = new \Mpdf\Mpdf([
//         'margin_top' => 45,
//         'margin_left' => 1,
//         'margin_right' => 1,
//         'default_font' => 'sans-serif',
//         'margin_header' => 0,
//         'default_font' => 'serif',
//             'tempDir' => __DIR__ . '/tmp',
//             'format' => 'A4-L'
//         ]);
//     date_default_timezone_set("Asia/Karachi");
//     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
//         <div class="flex-item-left">
//             <img src="./assets/images/download.png" alt="" width="150" />
//         </div>
//         <div class="flex-item-center">
//             <p>Report Genenrated On '.date("l, d-F-Y").'</p>
//             <h4>Distance Report</h4>
//         </div>
//         <div class="flex-item-right">
//             <img src="./assets/images/download 1.png" alt="" width="150" />
//         </div>
//     </div>
//     ');


//       $html = '
//         <!DOCTYPE html>
//         <html lang="en">
//           <head>  
//             <title>Distance Report</title>
//     <style>
      
//       * {
//         margin: 0;
//         padding: 0;
//         box-sizing: border-box;
//       }
//       body {
//         font-size: 10px;
//         background-color: rgb(233, 233, 233);
//       }
//       .flex-container {
//         background-color: white;
//         border-bottom: 1px solid gray;
//         margin-top: 1000px;
//       }
//       .flex-item-left{
//       margin-left:20px;
//       }
//       .flex-item-center {
//         padding: 10px;
//         flex: 20%;
//         border-left: 1px solid gray;
//         margin: -120px 0 0 220px;
//       }
//       .flex-item-center p {
//         border-bottom: 1px solid gray;
//         margin-left: -11px;
//         padding: 0 0 10px 30px;
//       }
//       .flex-item-center h4 {
//         margin: 20px 0 0px 30px;
//         color: red;
//         font-size: 20px;
//       }
//       .flex-item-right {
//         margin: -127px 0 0 960px;
//       }
//       .span {
//         display: block;
//         color: rgb(204, 198, 198);
//         font-size: 10px;
//       }
//       .report-container{
//         padding: 5px;
//       }
//       .report {
//         color: #1770b8;
//         margin-top:-10px;
//         font-size:12px; 
//       }
//       .report span {
//         font-weight: bold;
        
//       }
//       .box {
//         width: 15%;
//         height:29px;
//         background-color: rgb(255, 255, 255);
//         border-radius: 10px;
//         color: #1770b8;
//         font-size: 13px;
//         padding: 7px 0 0 10px;
//         margin-left: 10px;
//         float:left;
//       }
//       .price {
//         display: block;
//         color: black;
//         font-weight: bold;
//         padding-top: 15px;
//       }
//       .icon {
//         margin:-23% 0 0 79%;
//         height:40px;
//         border-radius: 50%;
//       }
//       .empty_space{
//         Background-color: #5596c9;
//         height: 49px;
//         margin:-26% 0 0 78%;
//         border-radius: 0 10px 10px 0;x`
//       }
//       .empty_space2{
//         Background-color: #76cb81;
//         height: 49px;
//         margin:-26% 0 0 78%;
//         border-radius: 0 10px 10px 0;x`
//       }
//       .box2 {
//         width: 14%;
//         color: #1770b8;
//         font-size: 10px;
//         padding: 10px;
//         margin-left: 5px;
//         float:left;
//       }
//       .model {
//         font-size: 10px;
//         color: #70c95f;
//         margin-top: 20px;
//         display:block;
//       }
//       .model1 {
//         display: block;
//         margin-top: 20px;
//       }
//       .total_blue{
//         color: #70c95f;
//       }
//       table {
//         border-collapse: collapse;
//         border-spacing: 0;
//         width: 100%;
//         background-color: #f2f2f2;
//         border: 1px solid #ddd;
//         margin:20px 2px 0 2px;
//       }
//       thead tr th{
//         background-color: #4188bd;
//         border: 1px solid white;
//         color: white;
//       }
//       th{
//         text-align: left;
//         padding: 10px;
//         font-size: 12px;
//       }
//       td {
//         text-align: left;
//         padding: 8px;
//         font-size: 10px;
//       }
//       tr:nth-child(even) {
//         background-color: white;
//       }
//     </style>
//           </head>
//           <body>';
//       $mpdf->WriteHTML($html);
    
//       $report = '';
//       $objectids = filter($_POST['objectids']);
//       $details = getVehicleDetails_list($connection_crm,$objectids);
  
//       $obj_arr = explode(",", $objectids);
      
//       $st = filter($_POST['st']);
//       $et = filter($_POST['et']);
//       $s = explode(" ",$st);               
//       $e = explode(" ",$et);
//       $dates = getBetweenDates($s[0], $e[0]);
//       $dates=tablecheck($connection_tracking,$dates);
//       $vehicle_count=0;
//       $vehicle_id = filter($_POST['vehicle_id']);
//       $vehicle_id_arr = explode(",", $vehicle_id);

//       $res = '<table>
//         <thead>
//         <tr>
//           <th scope="col" class="border-left bg-primary text-white">
//             S#
//           </th>         
//           <th scope="col" class="border-left bg-primary text-white">
//             Vehicle Reg Number
//           </th>
//           <th scope="col" class="border-left bg-primary text-white">
//          Town

 
//           </th>
//           <th scope="col" class="border-left bg-primary text-white">
//           Mileage

 
//           </th>
//           <th scope="col" class="border-left bg-primary text-white">
//             FuelAllocated
//           </th>
//         </tr>
//         </thead>
//         <tbody id="data">';
//       $count = 1;
//       $company  ='';
//       $town = '';
//       if($_SESSION['FleetId']  == 1233){
//         $company = 'Salem and company Pvt Ltd-RYK';
//         $town = 'RYK';
//       }
//       else if($_SESSION['FleetId']  == 1237){
//         $company = 'M/s Arshad & Co.-Khanpur';
//         $town = 'Khanpur';
//       }
//       else{
//         $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT) LTD.(SARCO)';
//         $town = 'okara';
//       }
//       foreach ($obj_arr as $obj)
//       {
//         $vehicle_id = $vehicle_id_arr[$vehicle_count];
//         $vehicle_count+=1;
//         // $body = get_container_report1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'],$details['REG']);
//         // for($i=0;$i<count($body);$i++){
//         //   $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>'.$body[$i][0].'</td><td>'.$body[$i][2].'</td><td>'.$body[$i][1].'</td></tr>';		
//         //   $rowNum++; // Move to the next row
//         //   $count++;
//         // }
//         $body = get_daywise_mileage_trip($connection_tracking,$vehicle_id ,$st,$et,$dates,$details[$obj]['REG']);
    
//         if($details[$obj]["PETROL_AVG"] != 0)
//         {
//           $fuel_avg = $details[$obj]["PETROL_AVG"];
//           $fuel_type='petrol';
//           $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//         }
//         else if($details[$obj]["CNG_AVG"]!=0)
//         {
//           $fuel_avg=$details[$obj]["CNG_AVG"];
//           $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//           $fuel_type='cng';
//         }
//         else
//         {
//           $fuel_avg = $details[$obj]["DIESAL_AVG"];
//           $fuel_type='diesel';
//           $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//         }
//         $res .= '<tr><td>'.$count.'</td><td>'.$details[$obj]['REG'].'</td><td>'.$town.'</td><td>'.$body[0][0].'</td><td>'.$fuel_accol.'</td></tr>';		
//         $count+1;
  
//       }
      


//       $res .= '</tbody></table>';


//       $html = '
//        <div class="container">
//         <div class="report-container">
//             <p class="report">
//              company: <span>'.$company.'</span>
//             </p>
//             <p class="report">
//               Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
//             </p>
           
//             <div class="row">
             
//               <div class="box">
//                 <span class="total">
//                   Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
//                   <img src="./assets/images/car.png" alt="" class="icon" />
//                   <div class="empty_space"></div>
//                 </span>
//               </div>
//             </div>';
//       $mpdf->WriteHTML($html);
//       $mpdf->WriteHTML($res);
//       ob_clean();
//       $mpdf->Output('Distance Report.pdf', 'I');
//       ob_end_flush();

//   }
//   catch(Exception $e) {
//     echo 'Message: ' .$e->getMessage();
//   }

// }

else if ($type == 'trip_SC')
{
  ini_set('max_execution_time', '1200');
  try {
    $okr_list = [
			"OKR-FL-01",
			"OKR-FL-04",
			"OKR-FL-05",
			"OKR-FL-06",
			"OKR-FL-11",
			"OKR-FL-10",
			"OKR-FL-03",
			"OKR-FL-02",
			"OKR-FL-12",
			"OKR-FL-13",
			"OKR-TL-02",
			"OKR-TL-01",
			"OKR-TL-06",
			"OKR-TL-05",
			"OKR-TL-08",
			"OKR-TL-04",
			"OKR-TL-03",
			"OKR-TL-07",
			"OKR-DC-01",
			"OKR-DC-02"
		];
    $mpdf = new \Mpdf\Mpdf([
      'margin_top' => 45,
      'margin_left' => 1,
      'margin_right' => 1,
      'default_font' => 'sans-serif',
      'margin_header' => 0,
      'default_font' => 'serif',
      'tempDir' => __DIR__ . '/tmp', // Corrected magic constant
      'format' => 'A4-L'
  ]);
    date_default_timezone_set("Asia/Karachi");
    $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
            <p>Report Genenrated On '.date("l, d-F-Y").'</p>
            <h4>Distance Report</h4>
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
              <title>Distance Report</title>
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
    
      $report = '';
      $objectids = filter($_POST['objectids']);
      $details = getVehicleDetails_list($connection_crm,$objectids);
  
      $obj_arr = explode(",", $objectids);
      
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      // $dates=tablecheck($connection_tracking,$dates);
      // var_dump($dates);
      // die;
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);

      $count = 1;

      
    foreach ($dates as $i => $date) {
 
      $dayTime = DateTime::createFromFormat('Y-m-d', $date);



    if ($dayTime === false) {
        // handle parse failure
    }

    $dayTimestamp = $dayTime->getTimestamp();
    // $cutoff = strtotime('-45 days');

    // if ($dayTimestamp < $cutoff) {
    //     $year       = date('Y', strtotime($date));
    //     $archiveDB  = "Tracking_Archive{$year}";
    
    //     $connectionInfo = array(
    //         "Database" => $archiveDB,
    //         "UID"      => $myUser,
    //         "PWD"      => $myPass
    //     );
    
    //     $conn = sqlsrv_connect($myServer, $connectionInfo);
    //     if (!$conn) {
    //         die(print_r(sqlsrv_errors(), true));
    //     }
    // } else {
    //     $conn = $connection_tracking;  // current DB
    // }
      $res = '<table>
        <thead>
        <tr>
          <th scope="col" class="border-left bg-primary text-white">
            S#
          </th>         
          <th scope="col" class="border-left bg-primary text-white">
            Vehicle Reg Number
          </th>
          <th scope="col" class="border-left bg-primary text-white">
         Town

 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
          Mileage

 
          </th>
          <th scope="col" class="border-left bg-primary text-white">
           IgOnTime
          </th>
          <th scope="col" class="border-left bg-primary text-white">
            FuelAllocated
          </th>
        </tr>
        </thead>
        <tbody id="data">';
      $count = 1;
      $company  ='';
      $town = '';
      if($_SESSION['FleetId']  == 1233){
        $company = 'Salem and company Pvt Ltd-RYK';
        $town = 'RYK';
      }
      else if($_SESSION['FleetId']  == 1237){
        $company = 'M/s Arshad & Co.-Khanpur';
        $town = 'Khanpur';
      }
      else if($_SESSION['FleetId']  == 1659){
        $company = 'SB ENGINEERING JV';
        $town = 'Liaqatpur';
      }
      else{
        $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT) LTD.(SARCO)';
        $town = 'okara';
      }

      if ($date == $s[0]) {
        $dayStart = $st;
        $dayEnd   = $date . " 23:59:59";
      } elseif ($date == $e[0]) {
          $dayStart = $date . " 00:00:00";
          $dayEnd   = $et;
      } else {
          $dayStart = $date . " 00:00:00";
          $dayEnd   = $date . " 23:59:59";
      }

      $vehicle_count=0;

      foreach ($obj_arr as $obj)
      {
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count++;
        // $body = get_container_report1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'],$details['REG']);
        // for($i=0;$i<count($body);$i++){
        //   $res .= '<tr><td>'.$count.'</td><td>'.$details['REG'].'</td><td>'.$body[$i][0].'</td><td>'.$body[$i][2].'</td><td>'.$body[$i][1].'</td></tr>';		
        //   $rowNum++; // Move to the next row
        //   $count++;
        // }
        $current = date("Y-m-d");
        if ($date == $current) {   
          $body = get_daywise_mileage_trip($connection_tracking,$vehicle_id ,$dayStart, $dayEnd, [$date],$details[$obj]['REG']);
    
        }
        else{    
          $body = get_daywise_mileage_trip_archive($connection_tracking,$vehicle_id ,$dayStart, $dayEnd, [$date],$details[$obj]['REG']);
        }
       
        // print_r($body);
    
        // echo (in_array($details[$obj]['REG'], $okr_list));
        // echo  $vehicleData[0][0] != 0 ;
        // exit;
        $vehicleData = $body[$vehicle_id] ?? [0,0];
        $working_hours = $body[$vehicle_id][1]  ?? 0;
        
        if($details[$obj]["PETROL_AVG"] != 0)
        {
          $fuel_avg = $details[$obj]["PETROL_AVG"];
          $fuel_type='petrol';
          $fuel_accol =  round(($vehicleData[0]/$fuel_avg),2);
        }
        else if($details[$obj]["CNG_AVG"]!=0)
        {
          $fuel_avg=$details[$obj]["CNG_AVG"];
          $fuel_accol =  round(($vehicleData[0]/$fuel_avg),2);
          $fuel_type='cng';
        }
        else
        {
          $fuel_avg = $details[$obj]["DIESAL_AVG"];
          $fuel_type='diesel';
          $fuel_accol =  round(($vehicleData[0]/$fuel_avg),2);
        }
        $res .= '<tr><td>'.$count.'</td><td>'.$details[$obj]['REG'].'</td><td>'.$town.'</td><td>'.$vehicleData[0].'</td><td>'.$working_hours.'</td><td>'.$fuel_accol.'</td></tr>';		
        $count++;
  
      }
      


      $res .= '</tbody></table>';


      $html = '
       <div class="container">
        <div class="report-container">
            <p class="report">
             company: <span>'.$company.'</span>
            </p>
            <p class="report">
              Report For: <span>'.date("d-F-Y H:i:s", strtotime($dayStart)).' to '.date("d-F-Y H:i:s", strtotime($dayEnd)).'</span>
            </p>
           
            <div class="row">
             
              <div class="box">
                <span class="total">
                  Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
                  <img src="./assets/images/car.png" alt="" class="icon" />
                  <div class="empty_space"></div>
                </span>
              </div>
            </div>';
      $mpdf->WriteHTML($html);
      $mpdf->WriteHTML($res);
      if ($i < count($dates) - 1) {
        $mpdf->WriteHTML('<pagebreak />');
    }
  }
      ob_clean();
      $mpdf->Output('Distance Report.pdf', 'I');
      ob_end_flush();

  }
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }

}
else if($type == 'procon_summary_report'){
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
              <h4>Daily Trip Report</h4>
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
          <title>Daily Trip Report</title>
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
        <body>';
      $mpdf->WriteHTML($html);
      $fleetid = $_POST['fleetid'];
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      
      

      $dates=tablecheck($connection_tracking,$dates);
      // if(isset($objectids) && $objectids != null){
      if(isset($_POST['objectids']) && $_POST['objectids'] !=null){
          $objectids = $_POST['objectids'];
          $obj_arr = explode(",", $objectids);
          
          $vehicle_id = filter($_POST['vehicle_id']);
          $vehicle_id_arr = explode(",", $vehicle_id);
          
          // echo json_encode($obj_arr);
          // die;
      }else{
          $result = sqlsrv_query($connection_crm,"
          SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
          INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
          inner join INSTALLATION i on i.V_ID = B.V_ID 
          inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
          LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
          LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
          WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0 ORDER BY VEH_REG
          ",[$fleetid]);
          $obj_arr = array();
          $vehicle_id_arr = array();
          while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
              array_push($obj_arr,(string) $row[0]);
              array_push($vehicle_id_arr,(string) $row[11]);
          }
      }

      $vehicle_count=0;
      $details = getVehicleDetails_list($connection_crm,implode(",", $obj_arr));
      
      $lastDate = end($dates);
      reset($dates);
      foreach ($dates as $date) {
          $mpdf->WriteHTML("<h3 style='margin-top:20px;'>Date: $date</h3>");
          if ($date == $s[0]) {
              $dayStart = $st;
              $dayEnd   = $date . " 23:59:59";
          } elseif ($date == $e[0]) {
              $dayStart = $date . " 00:00:00";
              $dayEnd   = $et;
          } else {
              $dayStart = $date . " 00:00:00";
              $dayEnd   = $date . " 23:59:59";
          }
          $mpdf->WriteHTML("
              <table>
              <thead>
                  <tr>
                  <th>Vehicle #</th>
                  <th>Source Zone</th>
                  <th>Destination Zone</th>
                  <th>Count</th>
                  <th>Distance (km)</th>
                  <th>Moving Duration</th>
                  <th>Idle Duration</th>
                  </tr>
              </thead>
              <tbody>
          ");
          foreach ($obj_arr as $idx => $obj) {
              $vehicle_id = $vehicle_id_arr[$idx];
              $vehicleReg = $details[$obj]['REG'];
              $body = polygonEnterCount($connection_tracking,$connection_crm,$fleetid,$vehicle_id,$dayStart,$dayEnd,[$date]);
              // echo json_encode($body);
              // die;
              if (isset($body) && is_array($body)) {
                  foreach ($body as $polygonData) {
                      
// echo json_encode($body);
                      $polygonName = $polygonData['polygon_name'];
                      $count = $polygonData['count'];
                      $distance = $polygonData['distance'];
                      $mov_dur = $polygonData['mov_duration'];
                      $idle_dur = $polygonData['idle_duration'];

                      $mpdf->WriteHTML("
                          <tr>
                          <td>{$vehicleReg}</td>
                          <td>Procon engineering</td>
                          <td>{$polygonName}</td>
                          <td>{$count}</td>
                          <td>{$distance}</td>
                          <td>{$mov_dur}</td>
                          <td>{$idle_dur}</td>
                          </tr>
                      ");
                  }
              } 
          }
          $mpdf->WriteHTML("</tbody></table><br>");
          if ($date !== $lastDate) {
              $mpdf->AddPage();
          }
      }
// die;

      ob_clean(); 
      $mpdf->Output('Daily Trip Report.pdf', 'I');
      exit;
  }catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
  }
  
}
else if($type == 'PROCON_ENGINEERING'){
    
  ini_set('max_execution_time', '20000');
  try
  {
      $mpdf = new \Mpdf\Mpdf([
      'margin_top' => 45,
      'margin_left' => 5,
      'margin_right' => 5,
      'default_font' => 'sans-serif',
      'margin_header' => 0,
      ]);

      if (isset($_POST['objectids']) && $_POST['objectids'] != '' )
      {
          // $obj_arr = [$_GET['objectids']];
          $obj_arr = explode(',', $_POST['objectids']);

          // var_dump($obj_arr);
          // die;
      }
      else
      {


              $result = sqlsrv_query($connection_crm,"
          
          SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
          INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
          inner join INSTALLATION i on i.V_ID = B.V_ID 
          inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
          LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
          LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
          WHERE A.[FleetId] = 1527 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
          $obj_arr = array();
          while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
              
              array_push($obj_arr,(string) $row[0]);
              
              
          }
      }
      
  
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      $dates=tablecheck($connection_tracking,$dates);

      date_default_timezone_set("Asia/Karachi");
      $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
          <div class="flex-item-left">
              <img src="./assets/images/download.png" alt="" width="150" />
          </div>
          <div class="flex-item-center">
              <p>Report Genenrated On '.date("l, d-F-Y").'</p>
              <h4>PROCON ENGINEERING</h4>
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
              <title>PROCON ENGINEERING Report</title>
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

        $res = '<table>
          <thead>
          <tr>
              <th>S#</th>
              <th>Vehicle #</th>
              <th>Geofence Zone</th>
              <th>Entry Time</th>
              <th>Exit Time</th>
              <th>Duration (min)</th>
              <th>Distance (km)</th>
          </tr>
          </thead>
          <tbody id="data">';

          $count = 1;
          foreach ($obj_arr as $obj)
          {
              $details = getVehicleDetails($connection_crm,$obj);
              // if($details['REG']  !='JE-0760'){
              //     continue;
              // }
              $vehicle_id = get_vehicle_id($connection_crm,$obj);
              // echo $vehicle_id;
              // die;
              $body = geofence_report_with_duration($connection_tracking, $connection_crm, $connection_tavl,$obj,$st,$et,$vehicle_id,$dates,1527, $details['REG']);
              // var_dump($body);
              // die;
              $rowNum = 0;
              foreach ($body as $trip) {
                  $res .= '<tr>
                              <td>' . $count . '</td>
                              <td>' . $details['REG'] . '</td>
                              <td>' . $trip['zone'] . '</td>
                              <td>' . $trip['entry_time'] . '</td>
                              <td>' . $trip['exit_time'] . '</td>
                              <td>' . round($trip['duration_min'], 2) . ' min</td>
                              <td>' . round($trip['distance_km'], 2) . ' km</td>
                           </tr>';
                  $count++;
              }
          }

 

      $res .= '</tbody></table>';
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
          </div>';
      $mpdf->WriteHTML($html);
      $mpdf->WriteHTML($res);
      ob_clean();
      $mpdf->Output('Daily Activity Report.pdf', 'I');
      ob_end_flush();
  }
  catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
  }
}
else if ($type == 'basic_mileage')
{
     ini_set('max_execution_time', '1200');
    try {
        $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
            'default_font' => 'serif',
                'tempDir' => _DIR_ . '/tmp',
                'format' => 'A4-L'
            ]);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Basic Mileage Report</h4>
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
            <title>Basic Mileage Report</title>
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


             $report = '';
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $mileages = array();
             $st = filter($_POST['st']);
             $et = filter($_POST['et']);
             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);

             $dates=tablecheck($connection_tracking,$dates);
             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);
           
             foreach ($obj_arr as $obj)
             {
                $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);
              // $vehicle_id =get_vehicle_id($connection_crm,$obj);
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;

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
              //var_dump($details);
              
              $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
              $fuel_avg=1;
              $fuel_type='';
              if($fuel_avg_array["petrol"] != 0)
              {
                $fuel_avg = $fuel_avg_array["petrol"];
                $fuel_type='petrol';
              }
              else if($fuel_avg_array["cng"]!=0)
              {
                $fuel_avg=$fuel_avg_array["cng"];
                $fuel_type='cng';
              }
              else
              {
                $fuel_avg = $fuel_avg_array["diesel"];
                $fuel_type='diesel';
              }
              $fuel_prices = get_fuel_prices($connection_crm,$st);
              $body = get_daywise_mileage($connection_tracking,$connection_crm,$vehicle_id ,$st,$et,$dates);
              
              $fuel_burn = 0;

              if (isset($body['fuel_burn']) && is_array($body['fuel_burn']) && count($body['fuel_burn']) > 0) {
                  // Sum all per-day fuel burns
                  $fuel_burn = round(array_sum($body['fuel_burn']), 2);
                  $fuel_burn_total += $fuel_burn;
              } else {
                  // Fallback: estimate from distance and fuel avg
                  $fuel_burn = round(($distance / $fuel_avg), 2);
                  $fuel_burn_total += $fuel_burn;
              }


              $distance_total += $distance;
              $distance = round($distance,2);
              
              $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
              $fuel_cost_total += $fuelcost;
              $report .= '

              <div class="row">
                <div class="box">
                  <span class="total">
                    Distance<br/><span class="price">'.$distance.' Km</span>
                    <img
                      src="./assets/images/Greenlocation.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                
                <div class="box">
                  <span class="total">
                    Fuel Burned<br/><span class="price">'.$fuel_burn.' ltrs</span>
                    <img src="./assets/images/Greenfuel.png" alt="" class="icon" />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Fuel Cost<br/><span class="price">Rs.'.$fuelcost.'</span>
                    <img
                      src="./assets/images/fuelcostgreen.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
              </div>';
              $report .= $body['res'];
              array_push($mileages, $report);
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
            Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
            <img src="./assets/images/loaction.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Burned <br/><span class="price">'.$fuel_burn_total.' ltrs</span>
            <img src="./assets/images/Fuel.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Cost <br/><span class="price">Rs.'.ceil($fuel_cost_total).'</span>
            <img src="./assets/images/fuelcost.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
            <img src="./assets/images/car.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
      </div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($mileages); $x++) 
      {
        $mpdf->WriteHTML($mileages[$x]);
        if ($x+1 <sizeof($mileages)) 
        $mpdf->AddPage('L');
      }
      // $mpdf->AddPage('L');
      //$mpdf->WriteHTML($html);
      ob_clean();
      $mpdf->Output('Basic Mileage Report.pdf', 'I');
      ob_end_flush();
        }

    //catch exception
    catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
 
    
}

else if ($type == 'consolidated')
{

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
                <p style="border-bottom: 1px solid gray; margin-left: -11px; padding: 0 0 10px 30px;">Report Genenrated On '.date("l, d-F-Y").'</p>
                <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Consolidated</strong> Report</p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/images/download 1.png" alt="" width="150" />
            </div>
        </div>');
                
        $html = '
            <!DOCTYPE html>
            <html lang="en">
              <head>  
                <title>Consolidated Report</title>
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
                  padding: 2px 0 2px 10px;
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
                }
               .icon {
                   margin-top:25%;
                  padding:8%;
                  height:40px;
                  border-radius: 50%;
                 
                }
                .empty_space{
                  Background-color: #5596c9;
                  height: 50px;
                  margin:-33% 0 -1% 75%;
                  padding-bottom:8%;
                  border-radius: 0 10px 10px 0;
                }
                .empty_space2{
                  Background-color: #76cb81;
                  height: 50px;
                  margin:-33% 0 -1% 75%;
                  padding-bottom:8%;
                  border-radius: 0 10px 10px 0;

                }
                .box2 {
                  width: 14%;
                  color: #1770b8;
                  font-size: 14px;
                  padding: 10px;
                  margin-left: 5px;
                  float:left;
                }
                .model {
                  font-size: 12px;
                  color: #70c95f;
                  margin-top: 20px;
                  display:block;
                }
                .model1 {
                  display: block;
                  margin-top: 20px;
                }
                .total_blue{
                  color: #1770b8;
                }
                .total-green{
                  color: #70c95f;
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
                  font-size: 12px;
                }
                td {
                  text-align: left;
                  padding: 8px;
                  font-size: 11px;
                }
                tr:nth-child(even) {
                  background-color: white;
                }
                .link{
                  color:black;
                  text-decoration: none;
                }
                </style>
              </head>
              <body>';
            $mpdf->WriteHTML($html);


             $report = '';
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $consolidated = array();
             $st = filter($_POST['st']);
             $et = filter($_POST['et']);
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);


             $distance_grand_total = 0.0;
             $distance_total = 0.0;
             // $fuel_prices = get_fuel_prices($connection_crm,$st);
             $totalvehiclecount=0;
             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);


             $dates=tablecheck($connection_tracking,$dates);
             foreach ($obj_arr as $obj)
             {
              $distance_total = 0.0;
              $max_speeds = array();
              $avg_speeds = array();
             
              // $vehicle_id =get_vehicle_id($connection_crm,$obj);
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;

              $details = getVehicleDetails2($connection_crm,$vehicle_id);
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
              //var_dump($details);
              // $fuel_avg = get_fuel_avg($connection_crm,$obj);
              $body = get_consolidated_report($connection_tracking,$obj ,$st,$et,$vehicle_id,$dates);

              // if($distance_total <=0.0)
              // {
              //   continue;
              // }
              $totalvehiclecount++;
              $distance_grand_total += $distance_total;
              
              // $body = get_daywise_mileage($connection_tavl,$obj ,$st,$et);
              // $distance_total += $distance;
              // $distance = round($distance,2);
              // $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
              // $fuel_burn_total += $fuel_burn;
              // $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
              // $fuel_cost_total += $fuel_cost;
          
              $report .= '<div class="row">
               <div class="box box-3">
                <span class="total total-green">
                Distance<br/> KM<br/><span class="price">'.round($distance_total,2).'</span>         
                  <div class="empty_space2"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
                </span>
              </div>
              <div class="box box-3">
                <span class="total total-green">
                Max Speed <br/> Km/Hr<br/><span class="price">'.max($max_speeds).'</span>         
              <div class="empty_space2"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
                </span>
              </div>
              <div class="box box-3">
                <span class="total total-green">
                Average Speed <br/> Km/Hr<br/><span class="price">'.round(array_sum($avg_speeds)/count($avg_speeds),2).'</span>         
                  <div class="empty_space2"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
                </span>
              </div>
            </div>';
              $report .= $body;
              array_push($consolidated, $report);
             }
        $html = '
      <div class="container">
        <div class="report-container">
            <p class="report">
              Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
            </p>
            <div class="row">
              <div class="box">
                <span class="total total_blue">
                  Total Vehicles<br/><br/><span class="price">'.$totalvehiclecount.'</span>
                  <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
                </span>
              </div>
              <div class="box">
                <span class="total total_blue">
                  Total Distance <br/>KM<br/><span class="price">'.round($distance_grand_total,2).'</span>          
                  <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
                </span>
              </div>
            
            </div>
            
            </div></div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($consolidated); $x++) 
      {
        $mpdf->WriteHTML($consolidated[$x]);
        if ($x+1 <sizeof($consolidated)) 
        $mpdf->AddPage('L');
      }
        // $mpdf->AddPage('L');
//$mpdf->WriteHTML($html);
ob_clean();
$mpdf->Output('Consolidated Report.pdf', 'I');
ob_end_flush();
        }

    //catch exception
    catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
 
    
}
else if ($type == 'continuous_driving')
{
  try
  { $cont_driv = array();
    $distance_grand_total = 0.0;
      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // if 
      // $dur = filter($_POST['dur']);
      if (isset($_POST['dur'])) {
        $dur = filter($_POST['dur']);
        // Further processing of $dur
      } else {
        $dur=0;
          // Handle the case where 'dur' is not set
      }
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
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);

      $dates=tablecheck($connection_tracking,$dates);
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        // echo $obj;
        // die;

        $speedlimit = 0;
        if($_SESSION['FleetId'] == '163' ){
          $details = getVehicleDetails_SINOTRANS($connection_crm,$obj);
        }
        else{
          $details = getVehicleDetails($connection_crm,$obj);
        }

      //  $details = getVehicleDetails($connection_crm,$obj);
        // var_dump($details);
        // die;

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

else if ($type == 'continuous_running')
{
  try
  { $cont_driv = array();
    $distance_grand_total = 0.0;
      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_POST['dur']);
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
                <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Continous Running</strong> Report</p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/images/download 1.png" alt="" width="150" />
            </div>
        </div>');
        $html = '
    <!DOCTYPE html>
    <html lang="en">
      <head>  
        <title>Continuous Running Report</title>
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
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);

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
        $body = get_generate_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates,$connection_crm);
        // echo $body;

        // $body = get_generate_report($connection_tracking,"",$st,$et,0,276073,$dates);
        // if($distance_total <=0.0)
        // {
        //   continue;
        // }
        $vehiclecount_continousdriving++;
        // $distance_grand_total += $distance_total;
        $report .= $body;
        
        array_push($cont_driv, $report);
        // var_dump($cont_driv);
        // die;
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
$mpdf->Output('Continuous Running Report.pdf', 'I');
ob_end_flush();
  }
  catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
  
    
}
else if ($type == 'generator_running')
{
  try
  { $cont_driv = array();
    $distance_grand_total = 0.0;
      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_POST['dur']);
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
                <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Generator Running</strong> Report</p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/images/download 1.png" alt="" width="150" />
            </div>
        </div>');
        $html = '
    <!DOCTYPE html>
    <html lang="en">
      <head>  
        <title>Continuous Running Report</title>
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
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);


      $dates=tablecheck($connection_tracking,$dates);
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);

        
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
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
        $body = get_generate_ign_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates,$connection_crm);
        // echo $body;

        // $body = get_generate_report($connection_tracking,"",$st,$et,0,276073,$dates);
        // if($distance_total <=0.0)
        // {
        //   continue;
        // }
        $vehiclecount_continousdriving++;
        // $distance_grand_total += $distance_total;
        $report .= $body;
        
        array_push($cont_driv, $report);
        // var_dump($cont_driv);
        // die;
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
$mpdf->Output('Generator Running Report.pdf', 'I');
ob_end_flush();
  }
  catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
  
    
}
else if ($type == 'continuous_running_ign')
{
  try
  { $cont_driv = array();
    $distance_grand_total = 0.0;
      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_POST['dur']);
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
                <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Continous Running</strong> Report</p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/images/download 1.png" alt="" width="150" />
            </div>
        </div>');
        $html = '
    <!DOCTYPE html>
    <html lang="en">
      <head>  
        <title>Continuous Running Report</title>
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
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);


      $dates=tablecheck($connection_tracking,$dates);
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        $body = get_generate_ign_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates,$connection_crm);
        // echo $body;

        // $body = get_generate_report($connection_tracking,"",$st,$et,0,276073,$dates);
        // if($distance_total <=0.0)
        // {
        //   continue;
        // }
        $vehiclecount_continousdriving++;
        // $distance_grand_total += $distance_total;
        $report .= $body;
        
        array_push($cont_driv, $report);
        // var_dump($cont_driv);
        // die;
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
$mpdf->Output('Continuous Running Report.pdf', 'I');
ob_end_flush();
  }
  catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
  
    
}
else if ($type == 'current_fleet')
{
  try
  {
    $idle = 0;
    $moving = 0;
    $stop = 0;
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
                <img src="./assets/Images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
        <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-size:12px;"> Report Generated On '.date("l, d-F-Y").'
        </p></strong>
                <p class="report-1" style="padding: 0 0 0 30px;"><strong>Current Fleet </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/Images/download 2.png" alt="" width="150" />
            </div>
        </div>');
        $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Current Fleet Report</title>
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
        margin-top:10px;
        font-size:12px; 
      }
      .report span {
        font-weight: bold;
        
      }
      .report-1 {
        color: #e35614;
        font-size:19px; 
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
          margin:-25% 0 0 78%;
          border-radius: 0 10px 10px 0;
        }
        .empty_space2{
          Background-color: #76cb81;
          height: 49px;
          margin:-30% 0 0 78%;
          border-radius: 0 10px 10px 0;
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
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_arr = explode(",", $vehicle_id);
    $body =  getCurrentFleetReport($connection_tracking,$connection_crm,$vehicle_arr);

    $html = '<div class="container">
  <div class="report-container">
  
     <div class="row" style="margin-top:20px;">
        <div class="box">
          <span class="total">
            Total Vehicles<br/><span class="price">'.count($vehicle_arr).'</span>
            <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Idling <br/><span class="price">'.$idle.'</span>
            <div class="empty_space"><img src="./assets/images/wheel.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Moving <br/><span class="price">'.$moving.'</span>
            <div class="empty_space"><img src="./assets/images/right.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Stopped <br/><span class="price">'.$stop.'</span>
            <div class="empty_space"><img src="./assets/images/cross.png" alt="" class="icon" /></div>
          </span>
        </div>
      
      </div>';
        $mpdf->WriteHTML($html);
        $mpdf->WriteHTML($body);
        $mpdf->WriteHTML('</div>
</div>

</body>

</html>');
        ob_clean();
        $mpdf->Output('Current Fleet Report.pdf', 'I');
        ob_end_flush();
    }
  catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    } 
}
else if ($type == 'e_trip')
{
 $objectIds = filter($_POST['objectids']);
 $obj_arr = explode(",", $objectids);
 
 $st = filter($_POST['st']);
 $et = filter($_POST['et']);
    
}
else if ($type == 'events')
{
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
            <h4>Events Report</h4>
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
            <title>Events Report</title>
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
                margin:-22.5% 0 0 82%;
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
                color: #70c95f;
                margin-top: 20px;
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


             $report = '';
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $events = array();
             $st = filter($_POST['st']);
             $et = filter($_POST['et']);
             $battery_total = 0;
             $ignition_total = 0;
             $overspeed_total = 0;
             $vehiclecount_eventreport=0;
             // $fuel_prices = get_fuel_prices($connection_crm,$st);
             foreach ($obj_arr as $obj) {
              
              $battery = 0;
              $ignition = 0;
              $overspeed = 0;
              $details = getVehicleDetails($connection_crm,$obj);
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

              
              $body = getEventsReport($connection_tracking,$obj,$st,$et);
              if($battery <=0 && $ignition<=0 && $overspeed<=0)
              {
                continue;
              }
              $vehiclecount_eventreport++;
              $battery_total += $battery;
              $ignition_total += $ignition;
              $overspeed_total += $overspeed;
              // $distance_total += $distance;
              // $distance = round($distance,2);
              // $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
              // $fuel_burn_total += $fuel_burn;
              // $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
              // $fuel_cost_total += $fuel_cost;

              $report .= '

              <div class="row">
                <div class="box">
                    <span class="total total_blue">
                        Battery<br /><span class="price">'.$battery.'</span>
                        <img src="./assets/images/GreenBattery.png" alt="" class="icon" />
                        <div class="empty_space2"></div>
                    </span>
                </div>
                <div class="box">
                    <span class="total total_blue">
                        Ignition <br /><span class="price">'.$ignition.'</span>
                        <img src="./assets/images/GreenCheck.png" alt="" class="icon" />
                        <div class="empty_space2"></div>
                    </span>
                </div>
                <div class="box">
                    <span class="total total_blue">
                        Over Speed <br /><span class="price">'.$overspeed.'</span>
                        <img src="./assets/images/GreenSpeed.png" alt="" class="icon" />
                        <div class="empty_space2"></div>
                    </span>
                </div>
            </div>';
              $report .= $body;
              array_push($events, $report);
              // echo "<br>Distance:".$distance."<br>";
              // echo "<br>Fuel:".$fuel_burn."<br>";
              // echo "<br>Cost:".$fuel_cost."<br>";

              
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
            Total Battery<br/><span class="price">'.$battery_total.'</span>
            <img src="./assets/images/Battery.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
          </div>
          <div class="box">
          <span class="total">
            Total Ignition<br/><span class="price">'.$ignition_total.'</span>
            <img src="./assets/images/Check.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
          </div>
          <div class="box">
          <span class="total">
            <span class="total">
            Total Over Speed<br/><span class="price">'.$overspeed_total.'</span>
            <img src="./assets/images/speed.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
          </div>
          <div class="box">
          <span class="total">
            Total Vehicles<br/><span class="price">'.$vehiclecount_eventreport.'</span>
            <img src="./assets/images/car1.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
      </div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($events); $x++) 
      {
        $mpdf->WriteHTML($events[$x]);
        if ($x+1 <sizeof($events)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
      $mpdf->Output('Events Report.pdf', 'I');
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

else if ($type == 'daily_report')
{
  try
  { 
    $mpdf = new \Mpdf\Mpdf([
      'margin_top' => 30,
      'margin_left' => 3,
      'margin_right' => 3,
      'default_font' => 'sans-serif',
      'margin_header' => 0,
    //   'format' => 'A4-L',
      ]);
      date_default_timezone_set("Asia/Karachi");

      $mpdf->SetHTMLHeader('<div class="header">
              <h3>Daily Report summary</h3>
              <div class="logo-container">
                <div class="logo">
                  <img src="./assets/images/logo-1.png" alt="logo" />
                </div>
                <div class="company-name">
                  <h4>iTecknologi</h4>
                  <h6>Group of Companies</h6>
                </div>
              </div>
            </div>
      ');
      
    
    $html = '<!DOCTYPE html>
    <html lang="en">
      <head>  
        <title>Daily report summary</title>
        <style>
          body {
            font-family: Arial, sans-serif;
            background-color: #eee;
          }
          #element-to-print {
            background-color: #eee;
            height: 100vh;
            margin: 0 !important;
            padding: 20px;
          }
          div.header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 20px;
          }

          div.header h3 {
            margin: 0;
            font-size: 25px;
          }

          div.logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left:600px;
            margin-top:-40px;
          }
          div.logo-container .logo {
            background-color: #fff;
            padding: 10px;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            position: absolute;
            margin-left:-80px;
          }
          div.logo-container .logo img {
            width: 100%;
          }

          div.logo-container div.company-name h4 {
            margin: 0;
            font-size: 22px;
            font-weight: 500;
            margin-top:-55px;
          }
          div.logo-container div.company-name h6 {
            margin: 0;
            font-size: 12px;
            margin-top: 1px;
            font-weight: 400;
          }

          div.table-container {
            margin: 30px 0;
          }
          div.pagnation-container {
            display: flex;
            justify-content: end;
            margin-right: 12px;
            margin: 8px 10px;
          }
          div.pagnation-container .pages {
            font-size: 14px;
            font-weight: 600;
          }

          table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
          }
          tr {
            border: 1px solid black;
          }
          tr.thead-row {
            color: #fff;
          }
          tr.thead-row th {
            font-weight: 600;
            font-size: 14px;
          }
          td,
          th {
            text-align: center;
            padding: 8px 5px;
            font-size: 13px;
          }
          table.second-table {
            margin-top: -4px;
          }
          table.second-table tbody tr td,
          table.second-table thead tr th {
            text-align: center;
            padding: 8px 5px;
            font-size: 12px;
            border: 1px solid black;
          }
          a.track-here{
            text-decoration: none;
            color: #fff;
            background: #0080c0;
            padding: 6px 15px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
          }
          .track-here-btn{
            margin-left: 600px;
            background: #0080c0;
            width: 90px;
            padding:5px;
            border-radius: 4px;
            text-align:center;
            margin-bottom:10px;
          }
          .thead-row-blue th{
            background: #0080c0;
            color: #fff;
          }
          .thead-row-grey th{
            background: #636363;
            color: #fff;
          }

          .createPDF {
            font-size: 14px;
          }
        </style>
      </head>
      <body class="container" id="element-to-print">';    
          
    $mpdf->WriteHTML($html);


    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $mileages = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $distance_total = 0.0;
    $driving_total = 0.0;
    $idle_total = 0.0;
    $stop_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);



    $dates=tablecheck($connection_tracking,$dates);
    $total_grand=array();
      
    $vehicle_count=0;

    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    foreach ($obj_arr as $obj){
        $distance_total = 0.0;

        $fuel_burn_total = 0.0;
        $fuel_cost_total = 0.0;
      $distance = 0.0;
      $fuel_burn = 0.0;
      $fuel_cost = 0.0;
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
    
      $report ='</div>
       <div class="table-container">
        
        <table>
          <thead>
            <tr class="thead-row-blue">
              <th>NAME</th>
              <th>USERNAME</th>
              <th>ENGINE</th>
              <th>CHASIS</th>
              <th>MAKE</th>
              <th>MODEL</th>
              <th>YEAR</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>'.$details['CN'].'</td>
              <td>'.(!empty($details['FatherName']) ? $details['FatherName'] : '-').'</td>
              <td>'.$details['ENG'].'</td>
              <td>'.$details['CHS'].'</td>
              <td>'.$details['MAKE'].'</td>
              <td>'.$details['MODEL'].'</td>
              <td>'.$details['YEAR'].'</td>
            </tr>
          </tbody>
        </table>
      ';
      $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
      $fuel_avg=1;
      $fuel_type='';
      if($fuel_avg_array["petrol"] != 0)
      {
        $fuel_avg = $fuel_avg_array["petrol"];
        $fuel_type='petrol';
      }
      else if($fuel_avg_array["cng"]!=0)
      {
        $fuel_avg=$fuel_avg_array["cng"];
        $fuel_type='cng';
      }
      else
      {
        $fuel_avg = $fuel_avg_array["diesel"];
        $fuel_type='diesel';
      }

      $count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}
	}
      $fuel_prices = get_fuel_prices($connection_crm,$st);
      $body = get_trips($connection_tracking,$vehicle_id ,$st,$et,$dates);
      $daywise_mileage = get_daywise_mileage($connection_tracking,$connection_crm,$vehicle_id ,$st,$et,$dates);
      
   
      
      
      
      
      
      
      $distance_total += $distance;
      $distance = round($distance,2);
      $fuel_burn = round(($distance/$fuel_avg),2);
      $fuel_burn_total += $fuel_burn;
      $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
      $fuel_cost_total += $fuelcost;

      $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
	$maxSpeed = 0; 
    $ignition = 0;
    $speed = 0;
    $coordinates = []; 
    $lastIgnitionState = 1;


    $lastState = null;
    $lastTimestamp = null;
    
    $durations = [
        'running' => 0,
        'idle' => 0,
        'stop' => 0
    ];

  while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    
    $ign = $row['Ignition'];
    
    if ($row['Speed'] > $maxSpeed) {
        $maxSpeed = $row['Speed'];
        $speed = $row['Speed'];
    }

    if ($ign == 1 && $speed > 0) {
        $currentState = 'running';
    } elseif ($ign == 1 && $speed == 0) {
        $currentState = 'idle';
    } else {
        $currentState = 'stop';
    }

    if ($lastTimestamp !== null) {
        $duration = $timestamp - $lastTimestamp;
        $durations[$lastState] += $duration;
    }


    if ($ign === 0 && $lastIgnitionState === 1) {
    $location = getGeocodedLocation($row['Y'],$row['X']);
    $cleanedLocation = preg_replace('/^\s*\d+(\.\d+)?\s*km\s*(away\s*)?from\s*/i', '', $location);

    $cleanedLocation = preg_replace('/,\s*\d{5,6},\s*Pakistan[\p{C}\s]*$/u', '', $cleanedLocation);
    $coordinates[] = [
        'lat' => $row['Y'], 
        'lon' => $row['X'],
        'location' => $cleanedLocation
    ];
    }

    if($lastIgnitionState == 0 && $ign == 1){
        $ignition ++;
    }

    $lastIgnitionState = $ign;
}

  }
      $report .= '
        <table class="second-table">
            <thead style="background-color: #636363">
              <tr class="thead-row-grey">
                <th colspan="5" style="width: 50%; max-width: 50%">'.$details['REG'].'</th>
                <th colspan="3" style="width: 50%; max-width: 50%">
                  Engine Report
                </th>
              </tr>
            </thead>
            <tbody class="">
              <tr>
                <td>Driven</td>
                <td>Max Speed</td>
                <td>Ignition</td>
                <td>Fuel</td>
                <td>Fuel Cost</td>
                <td>Stopped</td>
                <td>Running</td>
                <td>idle</td>
              </tr>
              <tr>
                <td>'.$distance_total.' km</td>
                <td>'.$speed.' km/hr</td>
                <td>'.$ignition.'</td>
                <td>'.$fuel_burn_total.' Ltrs</td>
                <td>'.$fuel_cost_total.' PKR</td>
                <td>'.seconds2DHMS(round($body['total stop'],0)).'</td>
                <td>'.seconds2DHMS(round($body['total driving'],0)).'</td>
                <td>'.seconds2DHMS(round($body['total idle'],0)).'</td>
              </tr>
              <tr class="thead-row-grey">
                <th colspan="8">Visited Places</th>
              </tr>
              <tr>
                <td colspan="8">';
                if (!empty($coordinates)) {
                    $printedLocations = []; 
                    foreach ($coordinates as $coord) {
                        if (!in_array($coord['location'], $printedLocations)) {
                            $report .= '<div><a href="https://www.google.com/maps?q=' . $coord['lat'] . ',' . $coord['lon'] . '" target="_blank">' . $coord['location'] . '</a></div>';
                            $printedLocations[] = $coord['location']; 
                        }
                    }
                }
               $report .= ' </td>
                </tr>
            </tbody>
          </table>
          </div>
        </div>';    
    
                // $report .= $daywise_mileage;
                // $report .= $body['res1'];
        array_push($mileages, $report);
      }
      $html = '
      <div class="container">
        <div class="report-container">
            <p class="report">
              Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
            </p>
        </div>
      </div>';

    $mpdf->WriteHTML($html);
    for($x = 0; $x < sizeof($mileages); $x++) 
    {
      $mpdf->WriteHTML($mileages[$x]);
      if ($x+1 <sizeof($mileages)) 
      $mpdf->AddPage();
    }


    ob_clean();
    $mpdf->Output('Daily report summary.pdf', 'I');
    ob_end_flush();
      }
  //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}
else if($type == 'descon_report')
{

   //setting timeout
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
       <h4>Descon Report</h4>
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
       <title>Descon Report</title>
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
          tr.hide_all > td, td.hide_all{
              border: 0;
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
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
 
      $s = explode(" ",$st);               
      $e = explode(" ",$et);


      $dates = getBetweenDates($s[0], $e[0]);

      if(count($dates)>15){
        echo "Time duration should not be more than 15 days";
        die;
      }
      $dates = tablecheck($connection_tracking,$dates);
      $top = 5000 * count($dates);
     $grandtotalstop=0;
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;
     $vehicle_count=0;
     $vehicle_id = filter($_POST['vehicle_id']);
     $vehicle_id_arr = explode(",", $vehicle_id);

     
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
       $cr = get_descon_report($connection_tavl,$connection_crm,$obj,$st,$et,$details['FatherName'],$vehicle_id,$connection_tracking,$dates);
       //These are Total of Each car all dates mileages,fuelburn and fuelcost
       $fuelburned=round($cr['gt_fuelburn'],2);
       $fuelcost=round($cr['gt_fuelcost'],2);
       $distance=round($cr['gt_distance'],2);
       $ignition=$cr['gt_ignition'];
       $overspeed=$cr['gt_overspeed'];
       $driving=round($cr['gt_driving'],2);
       $idle=seconds2human(round($cr['gt_idle'],0));
       $stop=seconds2human(round($cr['gt_eng_running'],0));
       
    
             // New Table

             
            $report='<table style="min-width: 100vw;text-align: center;border: 1px solid black;border-collapse: collapse;font-size:12px;padding-left:5px;padding-right:5px;" border="1">
                      <tbody>
                        <tr style="background-color: #2E74B5;color:#fff;border:none; !important" class="hide_all">
                            <!-- This is the first row -->
                            <td colspan="2" style="color:#fff; border:none !important;">Company Name</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Engine #</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Chasis #</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Make</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Model</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Year</td>
                        </tr>
                        <tr class="hide_all" style="border:none !important;">
                            <!-- This is the second row -->
                            <td colspan="2" style="border:none !important;">Descon Engineering Limited</td>
                            <td colspan="2" style="border:none !important;">' . $details['ENG'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['CHS'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['MAKE'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['MODEL'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['YEAR'] . '</td>
                        </tr>';
                    
            $report.= ' <tr style="background-color: #BFBFBF;">
                            <td colspan="4">'.$details['REG'].' ('.$details['CORP_BRANCH'].')</td>
                            <td colspan="3">Engine Report</td>
                            <td colspan="6">Drivers Report</td>
                        </tr>
                        <tr>
                            <!-- This is the second row -->
                            <td>Driven</td>
                            <td>Ignition</td>
                            <td>Fuel</td>
                            <td>Fuel Cost</td>

                            <td>Stopped</td>
                            <td>Running</td>
                            <td>Idle</td>

                            <td>Driver Name</td>
                            <td>Over Speeding</td>
                            <td>Max Speed</td>
                            <td>Harsh Brake</td>
                            <td>Harsh Acceleration</td>
                            <td>Seat Belt Unfastened</td>
                        </tr>';



           $report.=$cr['report'];
           array_push($reports,$report);
       
               
     }
     #while loop end

  
           for($x = 0; $x < sizeof($reports); $x++) 
           {

            $html = '
            <div class="container">
              <div class="report-container">
                  <p class="report">
                    Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
                  </p>
               </div>
             </div>';
              $mpdf->WriteHTML($html);

             $mpdf->WriteHTML($reports[$x]);
             if ($x+1 <sizeof($reports)) 
             $mpdf->AddPage('L');
           }
           // $mpdf->AddPage('L');
           //$mpdf->WriteHTML($html);
           ob_clean();
           $mpdf->Output('Descon Report.pdf', 'I');      
           ob_end_flush();    
               
   }
   //catch exception
   catch(Exception $e) 
   {
       echo 'Message: ' .$e->getMessage();
   }
          

}
else if ($type == 'fleet_summary')
{
      ob_clean();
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
          <h4>Fleet Summary Report</h4>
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
          <title>Fleet Summary Report</title>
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
        $objectids = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectids);
        $movements = array();
        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);
        $total_vehicles=0;
        $grand_total_fuelburned=0.0;
        $grand_total_fuelcost=0.0;
        $grand_total_engine_idle_time=0.0;
        $grand_total_engine_running_time=0.0;
        $grand_total_engine_stop_time=0.0;
        $vehicle_count=0;
        $vehicle_id = filter($_POST['vehicle_id']);
        $vehicle_id_arr = explode(",", $vehicle_id);
        $dates=tablecheck($connection_tracking,$dates);
        foreach ($obj_arr as $obj) 
        {
          // $vehicle_id =get_vehicle_id($connection_crm,$obj);
          $vehicle_id = $vehicle_id_arr[$vehicle_count];
          $vehicle_count+=1;
          $car_records = getFleetSummaryReport($connection_tracking,$st,$et,$obj,$vehicle_id,$dates);


          $report=$car_records['report'];
          $grand_total_fuelburned+=$car_records['total_fuelburned'];
          $grand_total_fuelcost+=$car_records['total_fuelcost'];
          $grand_total_distance+=$car_records['total_mileage'];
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
                <img src="./assets/icon/car.png" alt="" class="icon" />
                <div class="empty_space"></div>
                </span>
                </div>
                <div class="box">
                  <span class="total">
                    Total Engine On<br/><span class="price" >'.seconds2DHMS($grand_total_engine_running_time + $grand_total_engine_idle_time).'</span>
                    <img src="./assets/icon/right.png" alt="" class="icon" />
                    <div class="empty_space"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Total Engine Off <br/><span class="price">'.seconds2DHMS($grand_total_engine_stop_time).'</span>
                    <img src="./assets/icon/cross.png" alt="" class="icon" />
                    <div class="empty_space"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Total Driving <br/><span class="price">'.seconds2DHMS($grand_total_engine_running_time).'</span>
                    <img src="./assets/icon/wheel.png" alt="" class="icon" />
                    <div class="empty_space"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Total Idle <br/><span class="price">'.seconds2DHMS($grand_total_engine_idle_time).'</span>
                    <img src="./assets/icon/total idle.png" alt="" class="icon" />
                    <div class="empty_space"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Total Fuel Burned <br/><span class="price">'.$grand_total_fuelburned.' Ltrs</span>
                    <img src="./assets/icon/harsh.png" alt="" class="icon" />
                    <div class="empty_space"></div>
                  </span>
                </div>
                </br>
                <div class="box" style="margin-top:10px;">
                <span class="total">
                  Total Fuel Cost <br/><span class="price">'.$grand_total_fuelcost.' Rs.</span>
                  <img src="./assets/icon/cost.png" alt="" class="icon" />
                  <div class="empty_space"></div>
                </span>
              </div>
                <div class="box" style="margin-top:10px;">
                <span class="total">
                  Total Distance (kms) <br/><span class="price">'.$grand_total_distance.' Rs.</span>
                  <img src="./assets/icon/cost.png" alt="" class="icon" />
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
                Active Days 
                </th>
                <th scope="col">
                Engine On Duration <br/><span class="span">hh:mm:ss</span>
                </th>
                <th scope="col">
                Engine Off Duration <br/><span class="span">hh:mm:ss</span>
                </th>
                <th scope="col">
                Driving Duration <br/><span class="span">hh:mm:ss</span>
                </th>
                <th scope="col">
                Engine Idle Duration <br/><span class="span">hh:mm:ss</span>
                </th>
                <th scope="col">
                Max. Speed <br/><span class="span">Km/h</span>
                </th>
                <th scope="col">
                Total Stops <br/><span class="span"></span>
                </th>
                <th scope="col">
                Fuel Burned <br/><span class="span">Ltr(s)</span>
                </th>
                <th scope="col">
                Fuel Cost <br/><span class="span">Rs. </span>
                </th>
                <th scope="col">
                Distance <br/><span class="span">Kms </span>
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
              $mpdf->Output('Fleet Summary Report.pdf', 'I');          
              ob_end_flush();
                  
      }
      //catch exception
      catch(Exception $e) 
      {
          echo 'Message: ' .$e->getMessage();
  }
}
else if ($type == 'geofence')
{
  ini_set('max_execution_time', '1200');
  $grand_total_distance = 0;
  $grand_total_driving = 0;
  $grand_total_idle = 0;
  $grand_total_os = 0;
  $grand_total_eng = 0;
  $grand_total_fence = 0;
  $fence_rows =array();
    try
    {

        $objectIds = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectIds);

        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
       $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
                'tempDir' => __DIR__ . '/tmp',
                'format' => 'A4-L'
            ]);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
          <div class="flex-item-left">
              <img src="./assets/Images/download.png" alt="" width="150" />
          </div>
          <div class="flex-item-center">
              <p>Report Genenrated On '.date("l, d-F-Y").'</p>
              <h4>Geo Fence <span style="font-weight: normal"> Report</span></h4>
          </div>
          <div class="flex-item-right">
              <img src="./assets/Images/download 1.png" alt="" width="150" />
          </div>
      </div>');

    $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Geo Fence Report</title>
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
        color: #e35614;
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
        padding: 2px 0 2px 10px;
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
      }
      .icon {
         margin-top:25%;
        padding:8%;
        height:40px;
        border-radius: 50%;
      }
      .empty_space{
        Background-color: #5596c9;
          height: 48px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .empty_space2{
       Background-color: #76cb81;
        height: 50px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .box2 {
        width: 13.5%;
        color: #1770b8;
        font-size: 12px;
        padding: 15px;
        margin-left: 5px;
        float:left;
      }
      .model {
        font-size: 12px;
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
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 4px;
        font-size: 9px;
      }
      tr:nth-child(even) {
        background-color: white;
      }
      .link{
        color:black;
        text-decoration: none;
      }
    </style>
  </head>
  <body>';
    $vehiclecount_geofence=0;
    foreach ($obj_arr as $obj)
    {   
        $total_distance = 0;
        $total_driving = 0;
        $total_idle = 0;
        $total_os = 0;
        $total_eng = 0;
        $total_fence = 0;
        $details = getVehicleDetails($connection_crm,$obj);
        if (sizeof($details) == 0)
          continue;
        // var_dump($details);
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
        $vehiclecount_geofence++;
        $body = getGeofenceReport($connection_tracking,$obj,$st,$et);
        //  if($total_distance <=0)
        //  {
        //    continue;
        //  }
        
        $grand_total_distance += $total_distance;
        $grand_total_driving += $total_driving;
        $grand_total_idle += $total_idle;
        $grand_total_os += $total_os;
        $grand_total_eng += $total_eng;
        $grand_total_fence += $total_fence;
        $report .= '<div class="row"><div class="box box-3">
          <span class="total total-green">
          Distance<br/>Km<br/><span class="price">'.round($total_distance,2).'</span>
            <div class="empty_space2"><img
            src="./assets/images/mileage.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

        <div class="box box-3">
          <span class="total total-green">
          Driving<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_driving).'</span>
            <div class="empty_space2"><img
            src="./assets/images/wheel.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

         <div class="box box-3">
          <span class="total total-green">
          Stop Idle<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_idle).'</span>
            <div class="empty_space2"><img
            src="./assets/images/idle.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>
        <div class="box box-3">
          <span class="total total-green">
          Fence Overspeed<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_os).'</span>
            <div class="empty_space2"><img
            src="./assets/images/maxspeed.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

         <div class="box box-3">
          <span class="total total-green">
          Engine<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_eng).'</span>
            <div class="empty_space2"><img
            src="./assets/images/maxspeed.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>
      
      </div>

      <div class="row" style="margin-top:10px">
         

         <div class="box box-3">
          <span class="total total-green">
          Fence<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_fence).'</span>
            <div class="empty_space2"><img
            src="./assets/images/fence.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

        
        </div>';
        $report .= $body['res'];

        $report.='<table >
          <thead>
            <tr>
              <th scope="col" class="border-left bg-primary text-white" style="max-width:200px !important">
                Geo fence </span>
              </th>
              <th scope="col" class="border-left bg-primary text-white" style="max-width:200px !important">
               count</span>
              </th> 
            </tr>
          </thead>
            <tbody id="data">';

          
          foreach($body['fence_key'] as $x => $val) {
            // echo "$x = $val<br>";
            $report.='<tr><td>'.$x.'</td><td>'.$val.'</td></tr>';

          }
          $report.='</tbody></table>';

        array_push($fence_rows,$report);
    }

    $html .= '<div class="container">
  <div class="report-container">
  <p class="report">
  Report For:
  <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
</p>';
$html .= '<div class="row" style="margin-top:10px">
            <div class="box">
              <span class="total">
                Total Vehicles<br/><br/><span class="price">'.$vehiclecount_geofence.'</span>       
                <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
              </span>
            </div>
            

            <div class="box">
              <span class="total">
                Total Distance<br/>Km <br/><span class="price">'.round($grand_total_distance,2).'</span>          
                <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
              </span>
            </div>

            <div class="box">
              <span class="total">
                Total Driving<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_driving).'</span>
                
                <div class="empty_space"><img src="./assets/images/wheel.png" alt="" class="icon" /></div>
              </span>
            </div>
          <div class="box">
          <span class="total">
            Total Stop Idle<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($grand_total_idle).'</span>       
            <div class="empty_space"><img src="./assets/images/idle.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Over Speed <br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_os).'</span>        
            <div class="empty_space"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
          </span>
        </div>
          
    </div>
    <div class="row" style="margin-top:10px">
        

        <div class="box">
          <span class="total">
            Total Engine<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_eng).'</span>           
            <div class="empty_space"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Fence<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_fence).'</span>          
            <div class="empty_space"><img src="./assets/images/fence.png" alt="" class="icon" /></div>
          </span>
        </div>

        
      </div>';


$html.= '</div>
</div></body>

</html>';
// $mpdf->AddPage('L');
$mpdf->WriteHTML($html);
 for($x = 0; $x < sizeof($fence_rows); $x++) 
      {
        $mpdf->WriteHTML($fence_rows[$x]);
        if ($x+1 <sizeof($fence_rows)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
$mpdf->Output('Geo Fence Report.pdf', 'I');
ob_end_flush();
    }
    //catch exception
    catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
    } 
}

else if ($type == 'geofencedetail')
{
  ini_set('max_execution_time', '1200');
  $grand_total_distance = 0;
  $grand_total_driving = 0;
  $grand_total_idle = 0;
  $grand_total_os = 0;
  $grand_total_eng = 0;
  $grand_total_fence = 0;
  $fence_rows =array();
    try
    {

        $objectIds = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectIds);

        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
       $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
                'tempDir' => __DIR__ . '/tmp',
                'format' => 'A4-L'
            ]);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
          <div class="flex-item-left">
              <img src="./assets/Images/download.png" alt="" width="150" />
          </div>
          <div class="flex-item-center">
              <p>Report Genenrated On '.date("l, d-F-Y").'</p>
              <h4>Geo Fence Detail<span style="font-weight: normal"> Report</span></h4>
          </div>
          <div class="flex-item-right">
              <img src="./assets/Images/download 1.png" alt="" width="150" />
          </div>
      </div>');

    $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Geo Fence Detail Report</title>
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
        color: #e35614;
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
        padding: 2px 0 2px 10px;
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
      }
      .icon {
         margin-top:25%;
        padding:8%;
        height:40px;
        border-radius: 50%;
      }
      .empty_space{
        Background-color: #5596c9;
          height: 48px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .empty_space2{
       Background-color: #76cb81;
        height: 50px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .box2 {
        width: 13.5%;
        color: #1770b8;
        font-size: 12px;
        padding: 15px;
        margin-left: 5px;
        float:left;
      }
      .model {
        font-size: 12px;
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
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 4px;
        font-size: 9px;
      }
      tr:nth-child(even) {
        background-color: white;
      }
      .link{
        color:black;
        text-decoration: none;
      }
    </style>
  </head>
  <body>';
    $vehiclecount_geofence=0;
    foreach ($obj_arr as $obj)
    {   
        $total_distance = 0;
        $total_driving = 0;
        $total_idle = 0;
        $total_os = 0;
        $total_eng = 0;
        $total_fence = 0;
        $details = getVehicleDetails($connection_crm,$obj);
        if (sizeof($details) == 0)
          continue;
        // var_dump($details);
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
        $vehiclecount_geofence++;
        $body = getGeofenceReportsummary($connection_tracking,$obj,$st,$et);
        //  if($total_distance <=0)
        //  {
        //    continue;
        //  }
        
        $grand_total_distance += $total_distance;
        $grand_total_driving += $total_driving;
        $grand_total_idle += $total_idle;
        $grand_total_os += $total_os;
        $grand_total_eng += $total_eng;
        $grand_total_fence += $total_fence;
        $report .= '
        <div class="row" style="margin-top:10px">
          <div class="box box-3">
            <span class="total total-green">
            Transitions<br/><br/><span class="price">'.$total_fence.'</span>
              <div class="empty_space2"><img
              src="./assets/images/fence.png"
              alt=""
              class="icon"
            /></div>
            </span>
          </div>
        </div>';
        $report .= $body['res'];

        array_push($fence_rows,$report);
    }

    $html .= '<div class="container">
  <div class="report-container">
  <p class="report">
  Report For:
  <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
</p>';
$html .= '<div class="row" style="margin-top:10px">
            <div class="box">
              <span class="total">
                Total Vehicles<br/><br/><span class="price">'.$vehiclecount_geofence.'</span>       
                <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
              </span>
            </div>
            <div class="box">
            <span class="total">
              Total Transitions<br/><br/><span class="price">'.$grand_total_fence.'</span>          
              <div class="empty_space"><img src="./assets/images/fence.png" alt="" class="icon" /></div>
            </span>
          </div>
    </div>
    ';


$html.= '</div>
</div></body>

</html>';
// $mpdf->AddPage('L');
$mpdf->WriteHTML($html);
 for($x = 0; $x < sizeof($fence_rows); $x++) 
      {
        $mpdf->WriteHTML($fence_rows[$x]);
        if ($x+1 <sizeof($fence_rows)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
$mpdf->Output('Geo Fence Detail Report.pdf', 'I');
ob_end_flush();
    }
    //catch exception
    catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
    } 
}
else if ($type == 'idling')
{
  try
  {
    $idlings = array();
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
                <img src="./assets/Images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Idling Report</h4>
            </div>
            <div class="flex-item-right">
                <img src="./assets/Images/download 1.png" alt="" width="150" />
            </div>
        </div>
        ');
        $html = '
    <!DOCTYPE html>
    <html lang="en">
      <head>  
        <title>Idling Report</title>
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
            padding: 2px 0 2px 10px;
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
          }
          .icon {
             margin-top:25%;
            padding:8%;
            height:40px;
            border-radius: 50%;
          }
          .empty_space{
            Background-color: #5596c9;
              height: 48px;
            margin:-33% 0 -1% 76%;
            padding-bottom:8%;
            border-radius: 0 10px 10px 0;
          }
          .empty_space2{
           Background-color: #76cb81;
            height: 50px;
            margin:-33% 0 -1% 76%;
            padding-bottom:8%;
            border-radius: 0 10px 10px 0;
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
          .total-green{
            color: #70c95f;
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
            font-size: 12px;
          }
          td {
            text-align: left;
            padding: 8px;
            font-size: 11px;
          }
          tr:nth-child(even) {
            background-color: white;
          }
          .link{
            color:black;
            text-decoration: none;
          }
        </style>
      </head>
      <body>';

      $mpdf->WriteHTML($html);

      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
 
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);

      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);


      $grand_total_idle = 0;
      $grand_total_sev_low = 0;
      $grand_total_sev_med = 0;
      $grand_total_sev_high = 0;
      $vehiclecount_idle=0;
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);
      $dates=tablecheck($connection_tracking,$dates);
      foreach ($obj_arr as $obj)
      {

        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
       
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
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

        $total_idle = 0;
        $total_sev_low = 0;
        $total_sev_med = 0;
        $total_sev_high = 0;


        
        $body = getIdlingReport($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        if($total_idle <=0)
        {
          continue;
        }
      $vehiclecount_idle++;
       
        $report .= '<div class="row">
        <div class="box box-3">
          <span class="total total-green">
          Total Major<br/> Severity<br/><span class="price">'.$total_sev_high.'</span>
            <div class="empty_space2"><img
            src="./assets/images/fuel.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>
        <div class="box box-3">
          <span class="total total-green">
          Total Medium <br/> Severity <br/><span class="price">'.$total_sev_med.'</span>         
        <div class="empty_space2"> <img src="./assets/images/cost.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box box-3">
          <span class="total total-green">
          Total Low <br/>Severity <br/><span class="price">'.$total_sev_low.'</span>
          
            <div class="empty_space2"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box box-3">
        <span class="total total-green">
        Total Idling <br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($total_idle).'</span>       
          <div class="empty_space2"><img src="./assets/images/idle.png" alt="" class="icon" /></div>
        </span>
      </div>
      </div>';
      $report .= $body;
      array_push($idlings, $report);
      
      $grand_total_idle += $total_idle;
      $grand_total_sev_high += $total_sev_high;
      $grand_total_sev_med += $total_sev_med;
      $grand_total_sev_low += $total_sev_low;
         
   
      }
      $html = '<div class="container">
  <div class="report-container">
  <p class="report">
  Report For:
  <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
</p>
      <div class="row">
        <div class="box">
          <span class="total">
            Total Vehicles<br/><br/><span class="price">'.$vehiclecount_idle.'</span>       
            <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Major<br/> Severity <br/><span class="price">'.$grand_total_sev_high.'</span>        
            <div class="empty_space"><img src="./assets/images/fuel.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Medium<br/> Severity <br/><span class="price">'.$grand_total_sev_med.'</span>           
            <div class="empty_space"><img src="./assets/images/cost.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Low<br/>Severity <br/><span class="price">'.$grand_total_sev_low.'</span>          
            <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Idling<br/> dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_idle).'</span>
            
            <div class="empty_space"><img src="./assets/images/idle.png" alt="" class="icon" /></div>
          </span>
        </div>
      
      </div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($idlings); $x++) 
      { 
        $mpdf->WriteHTML($idlings[$x]);
        if ($x+1 <sizeof($idlings)) 
        $mpdf->AddPage('L');
      }
        // $mpdf->AddPage('L');
//$mpdf->WriteHTML($html);
ob_clean();
$mpdf->Output('Idling Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_leader_ag')
{
  ini_set('max_execution_time', '20000');
  try
  {
    $mpdf = new \Mpdf\Mpdf([
    'margin_top' => 45,
    'margin_left' => 5,
    'margin_right' => 5,
    'default_font' => 'sans-serif',
    'margin_header' => 0,
    ]);

    if (isset($_POST['objectids']) && $_POST['objectids'] != '' )
	{
		$obj_arr = [$_POST['objectids']];
	}
	else
	{
			$result = sqlsrv_query($connection_crm,"exec GET_VEHICLE_LIST 1268");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> Leader A.G </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
        </div>
        <div class="flex-item-right">
            <img src="./assets/Images/download 2.png" alt="" width="150" />
        </div>
    </div>
    ');
     $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Leader A.G Report</title>
    <style>
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        font-size: 10px;
        background-color: rgb(233, 233, 233);
        margin-left:20px;
        margin-right:20px;
      }
      .flex-container {
        background-color: white;
        margin-top: 1000px;
      }
      .flex-item-left{
      margin-left:20px;
      }
      .flex-item-center {
        padding: 10px;
        flex: 20%;
        border-left: 1px solid gray;
        margin: -130px 0 0 220px;
      }
      
      .flex-item-right {
        margin: -127px 0 0 620px;
        background-color: rgba(221, 221, 221, 0.5);
      }
      .span {
        display: block;
        color: rgb(204, 198, 198);
        font-size: 10px;
      }
      .report-container{
        padding: 2px;
      }
      .report-date {
        color: #1770b8;
        font-size:12px; 
      }
      .report {
        color: #e35614;
        font-size:19px; 
      }
      .report span {
        color: #1770b8;
        font-size:19px; 
      }
     
      table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        background-color: #f2f2f2;
        border: 1px solid #ddd;
        margin:20px 2px 0 2px;
      }
     
      th{
        text-align: left;
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 1px;
        font-size: 10px;
        border: 1px solid #e0e0e0;
        padding-left:1%;

      }
      tr:nth-child(even) {
        background-color: white;
      }
      .th-1{
        background-color: #999999;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .th-2{
        background-color: #696969;
        border: 3px solid white;
        color: white;
      }
      .th-3{
        background-color: #4188bd;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .user-detail{
        margin-left:350px;
        margin-top: 5px;
      }
      .separator{
        height: 100px;
      }
      tfoot tr td{
        font-weight: bold;
        background-color: #4188bd;
        color:white;
        border: 3px solid white;

      }
 
    </style>
  </head>
  <body>';

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);
  foreach ($obj_arr as $obj)
  {


    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $html .= '<div class="container">
  <div class="report-container">
  

<table style="margin-top:0px;">
  <thead>
    <tr>
     <th scope="col" class="th-1">
        Reg #
      </th>
       <th scope="col" class="th-1">
        Engine #
      </th>
      <th scope="col" class="th-1">
        Make & Model
      </th>
      
     
      <th scope="col" class="th-1">
        D.O.I
      </th>
      <th scope="col" class="th-1">
        User Name
      </th>
    </tr>
  </thead>

  <tbody>
    <tr>
        <td class="th-1">'.$details['REG'].'</td>
        <td class="th-1">'.$details['ENG'].'</td>
        <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
        
        <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
        <td class="th-1">'.$details['CN'].'</td>

    </tr>
  </tbody>
</table>
<table style="margin-top:5px;">
  <thead>
    <tr>
      <th scope="col" class="th-3">
        Date <br> ('.date("M-Y", strtotime($st)).')
      </th>
      <th scope="col" class="th-3">
        Day
      </th>
      <th scope="col" class="th-3">
        1st Ignition <br> On
      </th>
      <th scope="col" class="th-3">
        Mileage
      </th>
      <th scope="col" class="th-3">
        Last Ignition <br> Off
      </th>
      <th scope="col" class="th-3">
        Major Areas
      </th>
    </tr>
  </thead>
    <tbody>';
     // $mpdf->WriteHTML($html);

     $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
     //var_dump($test);
     $total_distance = 0;
      foreach($test as $t => $t_val) {
        if ($t_val['f_ign'] == '')
        {
          $f_ign = '';
        }
        else {
          $f_ign = $t_val['f_ign']->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = $t_val['l_ign']->format('h:i A');
        }
        $html .= '<tr>
          <td>'.$t_val['date']->format('j').'</td>
          <td>'.$t_val['date']->format('l').'</td>
          <td>'.$f_ign.'</td>
          <td>'.$t_val['dis'].'</td>
          <td>'.$l_ign.'</td>
          <td>'.join(", ",$t_val['area']).'</td>
        </tr>';
        $total_distance += $t_val['dis'];
      }
     
     $html .=  '</tbody>
                <tfoot>
                 <tr>
                      <td  colspan="2">Total Mileage</td>
                      <td></td>
                      <td>'.$total_distance.'</td>
                      <td></td>
                      <td></td>
                    </tr>  
                </tfoot>
                
            </table>
            </div>
            </div>
            <pagebreak/>';


  }
  
           $html .= '</body></html>';

 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('Leader AG Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_al_MURTAZA')
{
  ini_set('max_execution_time', '20000');
  try
  {
    $mpdf = new \Mpdf\Mpdf([
    'margin_top' => 45,
    'margin_left' => 5,
    'margin_right' => 5,
    'default_font' => 'sans-serif',
    'margin_header' => 0,
    ]);

    if (isset($_POST['objectids']) && $_POST['objectids'] != '' )
	{
		$obj_arr = [$_POST['objectids']];
	}
	else
	{
			$result = sqlsrv_query($connection_crm,"exec GET_VEHICLE_LIST 1268");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> AL-MURTAZA-MACHINERY </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
        </div>
        <div class="flex-item-right">
            <img src="./assets/Images/download 2.png" alt="" width="150" />
        </div>
    </div>
    ');
     $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>AL-MURTAZA-MACHINERY Report</title>
    <style>
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        font-size: 10px;
        background-color: rgb(233, 233, 233);
        margin-left:20px;
        margin-right:20px;
      }
      .flex-container {
        background-color: white;
        margin-top: 1000px;
      }
      .flex-item-left{
      margin-left:20px;
      }
      .flex-item-center {
        padding: 10px;
        flex: 20%;
        border-left: 1px solid gray;
        margin: -130px 0 0 220px;
      }
      
      .flex-item-right {
        margin: -127px 0 0 620px;
        background-color: rgba(221, 221, 221, 0.5);
      }
      .span {
        display: block;
        color: rgb(204, 198, 198);
        font-size: 10px;
      }
      .report-container{
        padding: 2px;
      }
      .report-date {
        color: #1770b8;
        font-size:12px; 
      }
      .report {
        color: #e35614;
        font-size:19px; 
      }
      .report span {
        color: #1770b8;
        font-size:19px; 
      }
     
      table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        background-color: #f2f2f2;
        border: 1px solid #ddd;
        margin:20px 2px 0 2px;
      }
     
      th{
        text-align: left;
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 1px;
        font-size: 10px;
        border: 1px solid #e0e0e0;
        padding-left:1%;

      }
      tr:nth-child(even) {
        background-color: white;
      }
      .th-1{
        background-color: #999999;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .th-2{
        background-color: #696969;
        border: 3px solid white;
        color: white;
      }
      .th-3{
        background-color: #4188bd;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .user-detail{
        margin-left:350px;
        margin-top: 5px;
      }
      .separator{
        height: 100px;
      }
      tfoot tr td{
        font-weight: bold;
        background-color: #4188bd;
        color:white;
        border: 3px solid white;

      }
 
    </style>
  </head>
  <body>';

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);
  foreach ($obj_arr as $obj)
  {


    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $html .= '<div class="container">
  <div class="report-container">
  

<table style="margin-top:0px;">
  <thead>
    <tr>
     <th scope="col" class="th-1">
        Reg #
      </th>
       <th scope="col" class="th-1">
        Engine #
      </th>
      <th scope="col" class="th-1">
        Make & Model
      </th>
      
     
      <th scope="col" class="th-1">
        D.O.I
      </th>
      <th scope="col" class="th-1">
        User Name
      </th>
    </tr>
  </thead>

  <tbody>
    <tr>
        <td class="th-1">'.$details['REG'].'</td>
        <td class="th-1">'.$details['ENG'].'</td>
        <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
        
        <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
        <td class="th-1">'.$details['CN'].'</td>

    </tr>
  </tbody>
</table>
<table style="margin-top:5px;">
  <thead>
    <tr>
      <th scope="col" class="th-3">
        Date <br> ('.date("M-Y", strtotime($st)).')
      </th>
      <th scope="col" class="th-3">
        Day
      </th>
      <th scope="col" class="th-3">
        1st Ignition <br> On
      </th>
      <th scope="col" class="th-3">
        Mileage
      </th>
      <th scope="col" class="th-3">
        Last Ignition <br> Off
      </th>
      <th scope="col" class="th-3">
        Major Areas
      </th>
    </tr>
  </thead>
    <tbody>';
     // $mpdf->WriteHTML($html);

     $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
     //var_dump($test);
     $total_distance = 0;
      foreach($test as $t => $t_val) {
        if ($t_val['f_ign'] == '')
        {
          $f_ign = '';
        }
        else {
          $f_ign = $t_val['f_ign']->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = $t_val['l_ign']->format('h:i A');
        }
        $html .= '<tr>
          <td>'.$t_val['date']->format('j').'</td>
          <td>'.$t_val['date']->format('l').'</td>
          <td>'.$f_ign.'</td>
          <td>'.$t_val['dis'].'</td>
          <td>'.$l_ign.'</td>
          <td>'.join(", ",$t_val['area']).'</td>
        </tr>';
        $total_distance += $t_val['dis'];
      }
     
     $html .=  '</tbody>
                <tfoot>
                 <tr>
                      <td  colspan="2">Total Mileage</td>
                      <td></td>
                      <td>'.$total_distance.'</td>
                      <td></td>
                      <td></td>
                    </tr>  
                </tfoot>
                
            </table>
            </div>
            </div>
            <pagebreak/>';


  }
  
           $html .= '</body></html>';

 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('AL-MURTAZA-MACHINERY Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_agro_chemical')
{
  ini_set('max_execution_time', '50000');
  try
  {
    $mpdf = new \Mpdf\Mpdf([
    'margin_top' => 45,
    'margin_left' => 5,
    'margin_right' => 5,
    'default_font' => 'sans-serif',
    'margin_header' => 0,
    ]);

    if (isset($_POST['objectids']) && $_POST['objectids'] != '' )
	{
		$obj_arr = [$_POST['objectids']];
	}
	else
	{
			$result = sqlsrv_query($connection_crm,"exec GET_VEHICLE_LIST 1139");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> Agro Chemicals </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
        </div>
        <div class="flex-item-right">
            <img src="./assets/Images/download 2.png" alt="" width="150" />
        </div>
    </div>
    ');
     $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Leader A.G Report</title>
    <style>
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        font-size: 10px;
        background-color: rgb(233, 233, 233);
        margin-left:20px;
        margin-right:20px;
      }
      .flex-container {
        background-color: white;
        margin-top: 1000px;
      }
      .flex-item-left{
      margin-left:20px;
      }
      .flex-item-center {
        padding: 10px;
        flex: 20%;
        border-left: 1px solid gray;
        margin: -130px 0 0 220px;
      }
      
      .flex-item-right {
        margin: -127px 0 0 620px;
        background-color: rgba(221, 221, 221, 0.5);
      }
      .span {
        display: block;
        color: rgb(204, 198, 198);
        font-size: 10px;
      }
      .report-container{
        padding: 2px;
      }
      .report-date {
        color: #1770b8;
        font-size:12px; 
      }
      .report {
        color: #e35614;
        font-size:19px; 
      }
      .report span {
        color: #1770b8;
        font-size:19px; 
      }
     
      table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        background-color: #f2f2f2;
        border: 1px solid #ddd;
        margin:20px 2px 0 2px;
      }
     
      th{
        text-align: left;
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 1px;
        font-size: 10px;
        border: 1px solid #e0e0e0;
        padding-left:1%;

      }
      tr:nth-child(even) {
        background-color: white;
      }
      .th-1{
        background-color: #999999;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .th-2{
        background-color: #696969;
        border: 3px solid white;
        color: white;
      }
      .th-3{
        background-color: #4188bd;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .user-detail{
        margin-left:350px;
        margin-top: 5px;
      }
      .separator{
        height: 100px;
      }
      tfoot tr td{
        font-weight: bold;
        background-color: #4188bd;
        color:white;
        border: 3px solid white;

      }
 
    </style>
  </head>
  <body>';
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
	//var_dump($details);continue;
    $html .= '<div class="container">
  <div class="report-container">
  

<table style="margin-top:0px;">
  <thead>
    <tr>
     <th scope="col" class="th-1">
        Reg #
      </th>
       <th scope="col" class="th-1">
        Engine #
      </th>
      <th scope="col" class="th-1">
        Make & Model
      </th>
      
     
      <th scope="col" class="th-1">
        D.O.I
      </th>
      <th scope="col" class="th-1">
        User Name
      </th>
    </tr>
  </thead>

  <tbody>
    <tr>
        <td class="th-1">'.$details['REG'].'</td>
        <td class="th-1">'.$details['ENG'].'</td>
        <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
        
        <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
        <td class="th-1">'.$details['CN'].'</td>

    </tr>
  </tbody>
</table>
<table style="margin-top:5px;">
  <thead>
    <tr>
      <th scope="col" class="th-3">
        Date <br> ('.date("M-Y", strtotime($st)).')
      </th>
      <th scope="col" class="th-3">
        Day
      </th>
      <th scope="col" class="th-3">
        1st Ignition <br> On
      </th>
      <th scope="col" class="th-3">
        Mileage
      </th>
      <th scope="col" class="th-3">
        Last Ignition <br> Off
      </th>
      <th scope="col" class="th-3">
        Major Areas
      </th>
    </tr>
  </thead>
    <tbody>';
     // $mpdf->WriteHTML($html);
     $test = getCustomReport_LeaderAG($connection_tavl,$obj,$st,$et);
     //var_dump($obj);continue;
     $total_distance = 0;
	 if ($test == null)
	 {
		 
	 }
	 else
	 {
      foreach($test as $t => $t_val) {
        if ($t_val['f_ign'] == '')
        {
          $f_ign = '';
        }
        else {
          $f_ign = $t_val['f_ign']->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = $t_val['l_ign']->format('h:i A');
        }
        $html .= '<tr>
          <td>'.$t_val['date']->format('j').'</td>
          <td>'.$t_val['date']->format('l').'</td>
          <td>'.$f_ign.'</td>
          <td>'.$t_val['dis'].'</td>
          <td>'.$l_ign.'</td>
          <td>'.join(", ",$t_val['area']).'</td>
        </tr>';
        $total_distance += $t_val['dis'];
      }
     }
     $html .=  '</tbody>
                <tfoot>
                 <tr>
                      <td  colspan="2">Total Mileage</td>
                      <td></td>
                      <td>'.$total_distance.'</td>
                      <td></td>
                      <td></td>
                    </tr>  
                </tfoot>
                
            </table>
            </div>
            </div>
            <pagebreak/>';


  }
  
           $html .= '</body></html>';

 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('Track Report Agro Chemical.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_prim_feeds')
{
  ini_set('max_execution_time', '20000');
  try
  {
    $mpdf = new \Mpdf\Mpdf([
    'margin_top' => 45,
    'margin_left' => 5,
    'margin_right' => 5,
    'default_font' => 'sans-serif',
    'margin_header' => 0,
    ]);

    if (isset($_POST['objectids']) && $_POST['objectids'] != '' )
	{
		$obj_arr = [$_POST['objectids']];
	}
	else
	{
			$result = sqlsrv_query($connection_crm,"exec GET_VEHICLE_LIST 1511");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> Prim Feeds </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
        </div>
        <div class="flex-item-right">
            <img src="./assets/Images/download 2.png" alt="" width="150" />
        </div>
    </div>
    ');
     $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Leader A.G Report</title>
    <style>
      
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }
      body {
        font-size: 10px;
        background-color: rgb(233, 233, 233);
        margin-left:20px;
        margin-right:20px;
      }
      .flex-container {
        background-color: white;
        margin-top: 1000px;
      }
      .flex-item-left{
      margin-left:20px;
      }
      .flex-item-center {
        padding: 10px;
        flex: 20%;
        border-left: 1px solid gray;
        margin: -130px 0 0 220px;
      }
      
      .flex-item-right {
        margin: -127px 0 0 620px;
        background-color: rgba(221, 221, 221, 0.5);
      }
      .span {
        display: block;
        color: rgb(204, 198, 198);
        font-size: 10px;
      }
      .report-container{
        padding: 2px;
      }
      .report-date {
        color: #1770b8;
        font-size:12px; 
      }
      .report {
        color: #e35614;
        font-size:19px; 
      }
      .report span {
        color: #1770b8;
        font-size:19px; 
      }
     
      table {
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
        background-color: #f2f2f2;
        border: 1px solid #ddd;
        margin:20px 2px 0 2px;
      }
     
      th{
        text-align: left;
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 1px;
        font-size: 10px;
        border: 1px solid #e0e0e0;
        padding-left:1%;

      }
      tr:nth-child(even) {
        background-color: white;
      }
      .th-1{
        background-color: #999999;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .th-2{
        background-color: #696969;
        border: 3px solid white;
        color: white;
      }
      .th-3{
        background-color: #4188bd;
        border: 3px solid white;
        color: white;
        font-size:10px;
        padding:5px;
      }
      .user-detail{
        margin-left:350px;
        margin-top: 5px;
      }
      .separator{
        height: 100px;
      }
      tfoot tr td{
        font-weight: bold;
        background-color: #4188bd;
        color:white;
        border: 3px solid white;

      }
 
    </style>
  </head>
  <body>';
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $html .= '<div class="container">
  <div class="report-container">
  

<table style="margin-top:0px;">
  <thead>
    <tr>
     <th scope="col" class="th-1">
        Reg #
      </th>
       <th scope="col" class="th-1">
        Engine #
      </th>
      <th scope="col" class="th-1">
        Make & Model
      </th>
      
     
      <th scope="col" class="th-1">
        D.O.I
      </th>
      <th scope="col" class="th-1">
        User Name
      </th>
    </tr>
  </thead>

  <tbody>
    <tr>
        <td class="th-1">'.$details['REG'].'</td>
        <td class="th-1">'.$details['ENG'].'</td>
        <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
        
        <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
        <td class="th-1">'.$details['CN'].'</td>

    </tr>
  </tbody>
</table>
<table style="margin-top:5px;">
  <thead>
    <tr>
      <th scope="col" class="th-3">
        Date <br> ('.date("M-Y", strtotime($st)).')
      </th>
      <th scope="col" class="th-3">
        Day
      </th>
      <th scope="col" class="th-3">
        1st Ignition <br> On
      </th>
      <th scope="col" class="th-3">
        Mileage
      </th>
      <th scope="col" class="th-3">
        Last Ignition <br> Off
      </th>
      <th scope="col" class="th-3">
        Major Areas
      </th>
    </tr>
  </thead>
    <tbody>';
     // $mpdf->WriteHTML($html);
     $test = getCustomReport_LeaderAG($connection_tavl,$obj,$st,$et);
     //var_dump($test);
     $total_distance = 0;
	 if ($test == null)
	 {
		 
	 }
	 else
	 {
      foreach($test as $t => $t_val) {
        if ($t_val['f_ign'] == '')
        {
          $f_ign = '';
        }
        else {
          $f_ign = $t_val['f_ign']->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = $t_val['l_ign']->format('h:i A');
        }
        $html .= '<tr>
          <td>'.$t_val['date']->format('j').'</td>
          <td>'.$t_val['date']->format('l').'</td>
          <td>'.$f_ign.'</td>
          <td>'.$t_val['dis'].'</td>
          <td>'.$l_ign.'</td>
          <td>'.join(", ",$t_val['area']).'</td>
        </tr>';
        $total_distance += $t_val['dis'];
      }
     }
     $html .=  '</tbody>
                <tfoot>
                 <tr>
                      <td  colspan="2">Total Mileage</td>
                      <td></td>
                      <td>'.$total_distance.'</td>
                      <td></td>
                      <td></td>
                    </tr>  
                </tfoot>
                
            </table>
            </div>
            </div>
            <pagebreak/>';


  }
  
           $html .= '</body></html>';

 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('Track Report Prim Feeds.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}


else if ($type == 'journey')
{
//setting timeout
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
    <h4>Journey Report</h4>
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
    <title>Journey Report</title>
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
  $objectids = filter($_POST['objectids']);
  $details = getVehicleDetails_list($connection_crm,$objectids);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);


  //grand total of all cars
  $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
  $granddistance=0; $grandignition=0; $grandoverspeed=0; 
  $granddriving=0; $grandidle=0;

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  $dates=tablecheck($connection_tracking,$dates);
  foreach ($obj_arr as $obj) 
  {

    // $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    // $details = getVehicleDetails($connection_crm,$obj);
    $cr = get_journey_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
    //These are Total of Each car all dates mileages,fuelburn and fuelcost
    $Totalrunning=$cr['gt_eng_running'];
    $fuelburned=$cr['gt_fuelburn'];
    $fuelcost=$cr['gt_fuelcost'];
    $distance=$cr['gt_distance'];
    $ignition=$cr['gt_ignition'];
    $overspeed=$cr['gt_overspeed'];
    $driving=$cr['gt_driving'];
    $idle=$cr['gt_idle'];
    
    $report ='
    <div class="row">
      <div class="box2">
        <span class="model">
          Vehicle # '.$details[$obj]['REG'].' <br/><span class="model1">Engine # '.$details[$obj]['ENG'].'</span>
        </span>
      </div>
      <div class="box2">
      <span class="model">
        Make: '.$details[$obj]['MAKE'].' <br/><span class="model1">Chassis # '.$details[$obj]['CHS'].'</span>
      </span>
      </div>
      <div class="box2">
      <span class="model">
        Model: '.$details[$obj]['MODEL'].' <br/><span class="model1">Year: '.$details[$obj]['YEAR'].'</span>
      </span>
      </div>
      <div class="box2">
        <span class="model">
        Color: '.$details[$obj]['COLOR'].' <br/> 
        </span>
      </div>
    </div>';

              $report.= '<div class="row">
              <div class="box">
                <span class="total">
                 Total Engine Running<br><span class="price">'.seconds2DHMS($Totalrunning).'</span>
                  <img src="./assets/images/duration.png" alt="" class="icon"/>
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Fuel Burned<br/><span class="price">'.$fuelburned.' ltrs</span>
                  <img src="./assets/images/Greenfuel.png" alt="" class="icon" />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Fuel Cost<br/><span class="price">'.$fuelcost.' Rs.</span>
                  <img
                    src="./assets/images/fuelcostgreen.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Distance<br/><span class="price">'.round($distance,2).' Km</span>
                  <img
                    src="./assets/images/Greenlocation.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Ignition<br/><span class="price">'.$ignition.'</span>
                  <img
                    src="./assets/images/GreenCheck.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Overspeed<br/><span class="price">'.$overspeed.'</span>
                  <img
                    src="./assets/images/max.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <br>
              <div class="box">
                <span class="total">
                  Total Driving<br/><span class="price">'.seconds2DHMS($driving).'</span>
                  <img
                    src="./assets/images/wheel.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Total Idle<br/><span class="price">'.seconds2DHMS($idle).'</span>
                  <img
                    src="./assets/images/total idle.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
            </div>
            <table>
        <thead>
        <tr>
        <th scope="col">
          Date
          </th>
          <th scope="col">
          Distance <br/><span class="span">Km</span>
          </th>
          <th scope="col">
          Max. Speed <br/><span class="span">Km/Hr</span>
          </th>
          <th scope="col">
          Avg. Speed <br/><span class="span">Km/Hr</span>
          </th>
          <th scope="col">
          Overspeed <br/><span class="span"></span>
          </th>
          <th scope="col">
          Ignition <br/><span class="span"></span>
          </th>
          <th scope="col">
          Idle Duration <br/><span class="span">dd:hh:mm:ss</span>
          </th>
          <th scope="col">
          Driving Duration <br/><span class="span">dd:hh:mm:ss</span>
          </th>
          <th scope="col">
          Engine Running duration <br/><span class="span">dd:hh:mm:ss</span>
          </th>
          <th scope="col">
          Fuel Burned <br/><span class="span">Litre(s)</span>
          </th>
          <th scope="col">
          Fuel Cost <br/><span class="span">Rs.</span>
          </th>
        </tr>
        </thead>
        <tbody id="data">';
        $report.=$cr['report'];
        array_push($reports,$report);
        $grandTotalrunning+=$Totalrunning; $grandfuelburned+=$fuelburned; $grandfuelcost+=$fuelcost; 
        $granddistance+=$distance; $grandignition+=$ignition; $grandoverspeed+=$overspeed; 
        $granddriving+=$driving; $grandidle+=$idle;
            
  }
  #while loop end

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
          <img src="./assets/images/car1.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
        </div>
          <div class="box">
            <span class="total">
              Total Fuel Burned <br/><span class="price">'.(int)$grandfuelburned.' ltrs</span>
              <img src="./assets/images/Fuel.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Fuel Cost <br/><span class="price">Rs.'.(int)$grandfuelcost.' Rs.</span>
              <img src="./assets/images/fuelcost.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
          <span class="total">
            Total Distance<br/><span class="price" >'.round($granddistance,2).' Km</span>
            <img src="./assets/images/loaction.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
        <span class="total">
          Total Ignition<br/><span class="price" >'.$grandignition.'</span>
          <img src="./assets/images/Check.png" alt="" class="icon" />
          <div class="empty_space"></div>
        </span>
      </div>
        <div class="box">
        <span class="total">
        Total Overspeed<br/><span class="price" >'.$grandoverspeed.'</span>
        <img src="./assets/images/speed.png" alt="" class="icon" />
        <div class="empty_space"></div>
        </span>
        </div>
        <br>
      <div class="box">
      <span class="total">
        Total Driving<br/><span class="price" >'.seconds2DHMS($granddriving).'</span>
        <img src="./assets/images/wheel.png" alt="" class="icon" />
        <div class="empty_space"></div>
      </span>
    </div>
    <div class="box">
    <span class="total">
      Total Idle<br/><span class="price" >'.seconds2DHMS($grandidle).'</span>
      <img src="./assets/images/total idle.png" alt="" class="icon" />
      <div class="empty_space"></div>
    </span>
  </div>
  <div class="box">
  <span class="total">
    Total Engine Running<br/><span class="price" >'.seconds2DHMS($grandTotalrunning).'</span>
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
        $mpdf->Output('Journey Report.pdf', 'I');          
        ob_end_flush();
            
}
//catch exception
catch(Exception $e) 
{
    echo 'Message: ' .$e->getMessage();
}
    
}
//jouney report ends here
else if ($type == 'mileage')
{ 
  
//setting timeout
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
    <h4>Mileage Report</h4>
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
    <title>Mileage Report</title>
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
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);

  $grand_total_mileage=0.0;
  $grand_total_fuelburned=0.0;
  $grand_total_fuelcost=0.0;

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  $FLEET_IDS = [1505, 1447, 786, 788, 622];

  if (!in_array($_SESSION['FleetId'], $FLEET_IDS)){
    $dates=tablecheck($connection_tracking,$dates);
  } 

  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);


    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    // $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $car_records = get_mileage_report_API($obj,$st,$et,$vehicle_id,$dates);
    //These are Total of Each car all dates mileages,fuelburn and fuelcost

  
    $total_mileage=$car_records['total_mileage'];
    $total_fuelburned=$car_records['total_fuelburned'];
    $total_fuelcost=$car_records['total_fuelcost'];
    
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
                  Mileage<br/><span class="price">'.round($total_mileage,2).' Km</span>
                  <img
                    src="./assets/images/Greenlocation.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Fuel Burned<br/><span class="price">'.round($total_fuelburned,2).' ltrs</span>
                  <img src="./assets/images/Greenfuel.png" alt="" class="icon" />
                  <div class="empty_space2"></div>
                </span>
              </div>
              <div class="box">
                <span class="total">
                  Fuel Cost<br/><span class="price">Rs.'.round($total_fuelcost,2).'</span>
                  <img
                    src="./assets/images/fuelcostgreen.png"
                    alt=""
                    class="icon"
                  />
                  <div class="empty_space2"></div>
                </span>
              </div>
            </div>';
            $report.=$car_records['report'];
            array_push($reports,$report);
            $grand_total_mileage+=$total_mileage;
            $grand_total_fuelburned+=$total_fuelburned;
            $grand_total_fuelcost+=$total_fuelcost;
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
              Total Mileage<br/><span class="price" >'.round($grand_total_mileage,2).' Km</span>
              <img src="./assets/images/loaction.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Fuel Burned <br/><span class="price">'.(int)$grand_total_fuelburned.' ltrs</span>
              <img src="./assets/images/Fuel.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Fuel Cost <br/><span class="price">Rs.'.(int)$grand_total_fuelcost.'</span>
              <img src="./assets/images/fuelcost.png" alt="" class="icon" />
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
        $mpdf->Output('Mileage Report.pdf', 'I');         
        ob_end_flush(); 
            
}
//catch exception
catch(Exception $e) 
{
    echo 'Message: ' .$e->getMessage();
}
   
 

    
}
else if ($type == 'mileage_summary')
{
 #setting timeout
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
   $objectids = filter($_POST['objectids']);
   $obj_arr = explode(",", $objectids);
   $movements = array();
   $st = filter($_POST['st']);
   $et = filter($_POST['et']);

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
   $vehicle_id = filter($_POST['vehicle_id']);
   $vehicle_id_arr = explode(",", $vehicle_id);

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
else if ($type == 'movement1')
{
  ini_set('max_execution_time', '5000');
  /*the below line was added after this error */
  /*Fatal error: Allowed memory size of 134217728 bytes exhausted (tried to allocate 20480 bytes) in /var/www/html/fleet/vendor/mpdf/mpdf/src/Mpdf.php on line 21630 */
  ini_set('memory_limit', '-1');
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
        <p>Report Generated On '.date("l, d-F-Y").'</p>
        <h4>Movement Report</h4>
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
    <title>Movement Report</title>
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
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             $st = filter($_POST['st']);
             $et = filter($_POST['et']);

             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);
     


             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);


             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);
             $details = getVehicleDetails_list($connection_crm,$objectids);

              $dates=tablecheck($connection_tracking,$dates);
             foreach ($obj_arr as $obj) {
              $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
             

              // $vehicle_id =get_vehicle_id($connection_crm,$obj);
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;
              $report ='
              <div class="row">
                <div class="box2">
                  <span class="model">
                    Vehicle # '.$details[$obj]['REG'].' <br/><span class="model1">Engine # '.$details[$obj]['ENG'].'</span>
                  </span>
                </div>
                <div class="box2">
                <span class="model">
                  Make: '.$details[$obj]['MAKE'].' <br/><span class="model1">Chassis # '.$details[$obj]['CHS'].'</span>
                </span>
                </div>
                <div class="box2">
                <span class="model">
                  Model: '.$details[$obj]['MODEL'].' <br/><span class="model1">Year: '.$details[$obj]['YEAR'].'</span>
                </span>
                </div>
                <div class="box2">
                  <span class="model">
                  Color: '.$details[$obj]['COLOR'].' <br/> 
                  </span>
                </div>
              </div>';
              //var_dump($details);
              $fuel_avg = get_fuel_avg($connection_crm,$obj);
              $body = get_movement_track($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
              // echo $body."<br>";
              $distance_total += $distance;
              $distance = round($distance,2);
              if($fuel_avg['petrol']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
                $fuel_cost_total += $fuel_cost;
              }
              if($fuel_avg['diesel']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['diesel']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
                $fuel_cost_total += $fuel_cost;
              }
              if($fuel_avg['cng']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['cng']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
                $fuel_cost_total += $fuel_cost;
              }
             

              $report .= '

              <div class="row">
                <div class="box">
                  <span class="total">
                    Distance<br/><span class="price">'.$distance.' Km</span>
                    <img
                      src="./assets/images/Greenlocation.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Fuel Burned<br/><span class="price">'.$fuel_burn.' ltrs</span>
                    <img src="./assets/images/Greenfuel.png" alt="" class="icon" />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Fuel Cost<br/><span class="price">Rs.'.$fuel_cost .'</span>
                    <img
                      src="./assets/images/fuelcostgreen.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
              </div>';
              $report .= $body;
              array_push($movements, $report);
              // echo "<br>Distance:".$distance."<br>";
              // echo "<br>Fuel:".$fuel_burn."<br>";
              // echo "<br>Cost:".$fuel_cost."<br>";

              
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
            Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
            <img src="./assets/images/loaction.png" alt="" class="icon" />
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Burned <br/><span class="price">'.$fuel_burn_total.' ltrs</span>
            <img src="./assets/images/Fuel.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Cost <br/><span class="price">Rs.'.$fuel_cost_total.'</span>
            <img src="./assets/images/fuelcost.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
            <img src="./assets/images/car.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
      </div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($movements); $x++) 
      {
        $mpdf->WriteHTML($movements[$x]);
        if ($x+1 <sizeof($movements)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
      $mpdf->Output('Movement Report.pdf', 'I');
        ob_end_flush();
        }

    //catch exception
    catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
 

    
}


else if ($type == 'movement')
{
  ini_set('max_execution_time', '5000');
  /*the below line was added after this error */
  /*Fatal error: Allowed memory size of 134217728 bytes exhausted (tried to allocate 20480 bytes) in /var/www/html/fleet/vendor/mpdf/mpdf/src/Mpdf.php on line 21630 */
  ini_set('memory_limit', '-1');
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
          <p>Report Generated On '.date("l, d-F-Y").'</p>
          <h4>Movement Report</h4>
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
    <title>Movement Report</title>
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
             $mrtime = $_POST['mrTime'];
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             $st = filter($_POST['st']);
             $et = filter($_POST['et']);

             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);
     


             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);


             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);


              $dates=tablecheck($connection_tracking,$dates);
             foreach ($obj_arr as $obj) {
              $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);

              // $vehicle_id =get_vehicle_id($connection_crm,$obj);
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;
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
              //var_dump($details);
              $fuel_avg = get_fuel_avg($connection_crm,$obj);

              $body = get_movement_track_API($obj,$st,$et,$vehicle_id,$dates,$mrtime);
              // var_dump($body);
              // die;
              $distance_total += $distance;
              $distance = round($distance,2);
              if($fuel_avg['petrol']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
                $fuel_cost_total += $fuel_cost;
              }
              if($fuel_avg['diesel']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['diesel']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
                $fuel_cost_total += $fuel_cost;
              }
              if($fuel_avg['cng']!=0)
              {
                $fuel_burn = round(($distance/$fuel_avg['cng']),2);
                $fuel_burn_total += $fuel_burn;
                $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
                $fuel_cost_total += $fuel_cost;
              }
             

              $report .= '

              <div class="row">
                <div class="box">
                  <span class="total">
                    Distance<br/><span class="price">'.$distance.' Km</span>
                    <img
                      src="./assets/images/Greenlocation.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Fuel Burned<br/><span class="price">'.$fuel_burn.' ltrs</span>
                    <img src="./assets/images/Greenfuel.png" alt="" class="icon" />
                    <div class="empty_space2"></div>
                  </span>
                </div>
                <div class="box">
                  <span class="total">
                    Fuel Cost<br/><span class="price">Rs.'.$fuel_cost .'</span>
                    <img
                      src="./assets/images/fuelcostgreen.png"
                      alt=""
                      class="icon"
                    />
                    <div class="empty_space2"></div>
                  </span>
                </div>
              </div>';
              $report .= $body;
              array_push($movements, $report);
              // echo "<br>Distance:".$distance."<br>";
              // echo "<br>Fuel:".$fuel_burn."<br>";
              // echo "<br>Cost:".$fuel_cost."<br>";

              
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
            Total Distance<br/><span class="price" >'.round($distance_total,2).' Km</span>
            <img src="./assets/images/loaction.png" alt="" class="icon" />
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Burned <br/><span class="price">'.$fuel_burn_total.' ltrs</span>
            <img src="./assets/images/Fuel.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Fuel Cost <br/><span class="price">Rs.'.$fuel_cost_total.'</span>
            <img src="./assets/images/fuelcost.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
            <img src="./assets/images/car.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
        </div>
      </div>';
      $mpdf->WriteHTML($html);
      for($x = 0; $x < sizeof($movements); $x++) 
      {
        $mpdf->WriteHTML($movements[$x]);
        if ($x+1 <sizeof($movements)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
      $mpdf->Output('Movement Report.pdf', 'I');
        ob_end_flush();
        }

    //catch exception
    catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
 

    
}

else if ($type == 'stop_over')
{

  //setting timeout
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
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);

  $dates=tablecheck($connection_tracking,$dates);

 $grand_total_duration=0.0;
 $grand_total_stops=0.0;

 $vehicle_count=0;
 $vehicle_id = filter($_POST['vehicle_id']);
 $vehicle_id_arr = explode(",", $vehicle_id);

  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);
    // $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $car_records = get_stopover_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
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
else if($type == 'driverscored_report')
{

  
   //setting timeout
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
       <h4>Driver Score Report</h4>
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
       <title>Driver Score Report</title>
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
           background-color: #fff;
           font-family: "Arial";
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
          tr.hide_all > td, td.hide_all{
              border: 0;
          }
         .link{
           text-decoration:none;
           color:black;
         }
        .dr-report{
          width:100%;
        }
         .left-side{
            width:25%;
            padding-left:20px;
            border-right: 2px solid #F0F0F0;
          }

         .detail-head{
          font-style: normal;
          font-weight: bold;
          font-size: 14px;
          text-transform: uppercase;
          color: #0065b3;
          margin-bottom:0px;
          line-height:1;
          margin-top:8px;
          }
          .detail-body{
            font-style: normal;
            font-weight: 400;
            font-size: 18px;
            line-height: 25px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

          .right-side{
            margin-left:30%;
            margin-top: -460px;

          }

          .driverReportHead{
            font-style: normal;
            font-weight: 200;
            font-size: 22px;
            line-height: 27px;
            text-transform: uppercase;
            color: #0764b7;
          }
          .rectBoxRed{
            width: 80px;
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #720208 0%, #a90010 100%);
            background: linear-gradient(82deg, #720208 0%, #a90010 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }

          .rectBoxBlue{
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #254197 0%, #01acea 100%);
            background: linear-gradient(82deg, #254197 0%, #01acea 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }


          .score{
            font-style: normal;
            font-weight: bold;
            font-size: 25px;
            text-transform: uppercase;
            color: #fff;
            margin:0;
            text-align: right;
          }
          .scoreDetail{
            font-style: normal;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            color: #fff;
            padding-bottom:0px;
            margin:0;
            margin-top:20px;
          }
          .report-date{
            font-style: normal;
            font-weight: bold;
            font-size: 12px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

         
       </style>
     </head>
     <body>';
     $mpdf->WriteHTML($html);
     $report = '';
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);


     $dates = getBetweenDates($s[0], $e[0]);



    //  if(count($dates)>15){
    //    echo "Time duration should not be more than 15 days";
    //    die;
    //  }

     $dates = tablecheck($connection_tracking,$dates);
     $top = 5000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

     $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
     $vehicle_count+=1;
     
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);

      $speedlimit = 0;
      if($_SESSION['FleetId'] == '780' ){
        $speedlimit = 50;
      }
      else if($_SESSION['FleetId'] == '700' ){
        $speedlimit = 75;
      }

       $cr = driverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates,$speedlimit);
       //These are Total of Each car all dates mileages,fuelburn and fuelcost
      //  $fuelburned=round($cr['gt_fuelburn'],2);
      //  $fuelcost=round($cr['gt_fuelcost'],2);
      //  $distance=round($cr['gt_distance'],2);
      //  $ignition=$cr['gt_ignition'];
      //  $overspeed=$cr['gt_overspeed'];
      //  $driving=round($cr['gt_driving'],2);
      //  $idle=seconds2human(round($cr['gt_idle'],0));
      //  $stop=seconds2human(round($cr['gt_eng_running'],0));

          $report="
          <div class='dr-report' style='width:100%'>

          
         
            <div class='left-side' style='display: inline-block;'>
              
              <h2 style='font-size:25px;color:#0065b3;margin-bottom:10px;margin-top:10px;'>".$details['REG']."</h2>
              <div style='width: 30px;height: 5px;left: 165px;top: 100px;background: #bfbfbf;'></div>

              <div style='margin-top:20px'>
                <h3 class='detail-head'>Company</h3>
                <h4 class='detail-body'>".$details['CN']."</h4>
              </div>
              <div>
                <h3 class='detail-head'>Engine</h3>
                <h4 class='detail-body'>" . $details['ENG'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Chasis</h3>
                <h4 class='detail-body'>" . $details['CHS'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Make</h3>
                <h4 class='detail-body'>" . $details['MAKE'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Model</h3>
                <h4 class='detail-body'>" . $details['MODEL'] . "</h4>
              </div>

              <div>
                <h3 class='detail-head'>Year</h3>
                <h4 class='detail-body'>" . $details['YEAR'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Report For</h3>
                <h4 class='report-date'>".date("d-F-Y", strtotime($st)).' - '.date("d-F-Y", strtotime($et))."</h4>
              </div>

            </div>

            <div class='right-side' style='display: inline-block'>
              <div class='driverReportSection'>
                <div><img src='./assets/Images/report.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#ba1f27;font-weight: 900;' class='driverReportHead'>Driver Report</span></div>

                <div class='rectBoxRed' >
                    <h6 class='score'>".$cr["harsh_acc"]."</h6>
                    <span class='scoreDetail'>Harsh <br> Acceleration</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:130px;'>
                  <h6 class='score'>".$cr["harsh_brake"]."</h6>
                  <span class='scoreDetail'>Harsh <br> Braking</span>
                </div>
              
                <div class='rectBoxRed' style='margin-top:-130px;margin-left:260px;'>
                  <h6 class='score'>".$cr["overspeedcount"]."</h6>
                  <span class='scoreDetail'>Over <br>speeding</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:390px;'>
                  <h6 class='score'>".$cr["excess_idling"]."</h6>
                  <span class='scoreDetail'>Excessive <br> Idling</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:520px;'>
                  <h6 class='score'>".$cr["seat_belt"]."</h6>
                  <span class='scoreDetail'>SeatBelt <br> Violation</span>
                </div>

                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:650px;width: 90px;'>
                  <h6 class='score'>".$cr["total_distance"]."</h6>
                  <span class='scoreDetail'>Total <br> Distance</span>
                </div>

                
              </div>

              <div class='driverScoreSection' style='margin-top:50px'>
                <div><img src='./assets/Images/sc.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#2d388c;font-weight: 900;' class='driverReportHead'>Driver Score</span></div>

             

                <div class='rectBoxBlue' style='width: 300px;'>
                  <h6 class='score'>".$cr["score"]."</h6>
                  <span class='scoreDetail'>Total <br> Score</span>
                </div>
              
                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:350px;width:300px;'>
                  <h6 class='score'>".$cr["grade"]."</h6>
                  <span class='scoreDetail'>Total <br> Grade</span>
                </div>

              
              </div>

            </div>

            
            
          </div>
          ";

          
       

             
            // $report.='<table style="width: 100%;text-align: center;border: 1px solid black;border-collapse: collapse;font-size:12px;padding-left:5px;padding-right:5px;" border="1">
            //           <tbody>
            //             <tr style="background-color: #2E74B5;color:#fff;border:none; !important" class="hide_all">
            //                 <!-- This is the first row -->
            //                 <td colspan="2" style="color:#fff; border:none !important;">Company Name</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Engine #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Chasis #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Make</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Model</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Year</td>
            //             </tr>
            //             <tr class="hide_all" style="border:none !important;">
            //                 <!-- This is the second row -->
            //                 <td colspan="2" style="border:none !important;">Descon Engineering Limited</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['ENG'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['CHS'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MAKE'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MODEL'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['YEAR'] . '</td>
            //             </tr>';
                    
            // $report.= ' <tr style="background-color: #BFBFBF;">
            //                 <td colspan="5">Driven Report</td>
            //                 <td colspan="7">Driver Score</td>
            //             </tr>
            //             <tr>
            //               <td colspan="1">Harsh acceleration</td>
            //               <td colspan="2">Harsh braking</td>
            //               <td>Overspeeding</td>
            //               <td>Excessive Idling</td>
            //               <td colspan="2">Distance</td>
            //               <td colspan="2">Score</td>
            //               <td colspan="3">Grade</td>
                          
            //             </tr>';







          //  $report.=$cr['report'];
           array_push($reports,$report);
           //$grandTotalrunning+=$Totalrunning; 
          //  $grandtotalstop+=$stop;
          //  $grandfuelburned+=$fuelburned; $grandfuelcost+=$fuelcost; 
          //  $granddistance+=$distance; $grandignition+=$ignition; $grandoverspeed+=$overspeed; 
          //  $granddriving+=$driving; $grandidle+=$idle;
               
     }

     #while loop end

   

    //  $html = '
    //  <div class="container">
    //    <div class="report-container">
    //        <p class="report">
    //          Report For: <span></span>
    //        </p>
    //     </div>
    //   </div>';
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
           $mpdf->Output('DriverScored Report.pdf', 'I');      
           ob_end_flush();    
               
   }
   //catch exception
   catch(Exception $e) 
   {
       echo 'Message: ' .$e->getMessage();
   }
}
else if($type == 'alldriverscored_report')
{

  
   //setting timeout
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
       <h4>Driver Score Report</h4>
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
       <title>Driver Score Report</title>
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
           background-color: #fff;
           font-family: "Arial";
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
          tr.hide_all > td, td.hide_all{
              border: 0;
          }
         .link{
           text-decoration:none;
           color:black;
         }
        .dr-report{
          width:100%;
        }
         .left-side{
            width:25%;
            padding-left:20px;
            border-right: 2px solid #F0F0F0;
          }

         .detail-head{
          font-style: normal;
          font-weight: bold;
          font-size: 14px;
          text-transform: uppercase;
          color: #0065b3;
          margin-bottom:0px;
          line-height:1;
          margin-top:8px;
          }
          .detail-body{
            font-style: normal;
            font-weight: 400;
            font-size: 18px;
            line-height: 25px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

          .right-side{
            margin-left:30%;
            margin-top: -460px;

          }

          .driverReportHead{
            font-style: normal;
            font-weight: 200;
            font-size: 22px;
            line-height: 27px;
            text-transform: uppercase;
            color: #0764b7;
          }
          .rectBoxRed{
            width: 80px;
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #720208 0%, #a90010 100%);
            background: linear-gradient(82deg, #720208 0%, #a90010 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }

          .rectBoxBlue{
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #254197 0%, #01acea 100%);
            background: linear-gradient(82deg, #254197 0%, #01acea 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }


          .score{
            font-style: normal;
            font-weight: bold;
            font-size: 25px;
            text-transform: uppercase;
            color: #fff;
            margin:0;
            text-align: right;
          }
          .scoreDetail{
            font-style: normal;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            color: #fff;
            padding-bottom:0px;
            margin:0;
            margin-top:20px;
          }
          .report-date{
            font-style: normal;
            font-weight: bold;
            font-size: 12px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

         
       </style>
     </head>
     <body>';
     $mpdf->WriteHTML($html);
     $report = '';
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);


     $dates = getBetweenDates($s[0], $e[0]);



     if(count($dates)>15){
       echo "Time duration should not be more than 15 days";
       die;
     }

     $dates = tablecheck($connection_tracking,$dates);
     $top = 5000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

     $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      

      $vehicle_count+=1;
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);

      $speedlimit = 100;
      
      // echo $details['CN'];
       $cr = alldriverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates,$speedlimit);
       //These are Total of Each car all dates mileages,fuelburn and fuelcost
      //  $fuelburned=round($cr['gt_fuelburn'],2);
      //  $fuelcost=round($cr['gt_fuelcost'],2);
      //  $distance=round($cr['gt_distance'],2);
      //  $ignition=$cr['gt_ignition'];
      //  $overspeed=$cr['gt_overspeed'];
      //  $driving=round($cr['gt_driving'],2);
      //  $idle=seconds2human(round($cr['gt_idle'],0));
      //  $stop=seconds2human(round($cr['gt_eng_running'],0));

          $report="
          <div class='dr-report' style='width:100%'>

          
         
            <div class='left-side' style='display: inline-block;'>
              
              <h2 style='font-size:25px;color:#0065b3;margin-bottom:10px;margin-top:10px;'>".$details['REG']."</h2>
              <div style='width: 30px;height: 5px;left: 165px;top: 100px;background: #bfbfbf;'></div>

              <div style='margin-top:20px'>
                <h3 class='detail-head'>Company</h3>
                <h4 class='detail-body'>".$details['CN']."</h4>
              </div>
              <div>
                <h3 class='detail-head'>Engine</h3>
                <h4 class='detail-body'>" . $details['ENG'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Chasis</h3>
                <h4 class='detail-body'>" . $details['CHS'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Make</h3>
                <h4 class='detail-body'>" . $details['MAKE'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Model</h3>
                <h4 class='detail-body'>" . $details['MODEL'] . "</h4>
              </div>

              <div>
                <h3 class='detail-head'>Year</h3>
                <h4 class='detail-body'>" . $details['YEAR'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Report For</h3>
                <h4 class='report-date'>".date("d-F-Y", strtotime($st)).' - '.date("d-F-Y", strtotime($et))."</h4>
              </div>

            </div>

            <div class='right-side' style='display: inline-block'>
              <div class='driverReportSection'>
                <div><img src='./assets/Images/report.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#ba1f27;font-weight: 900;' class='driverReportHead'>Driver Report</span></div>

                <div class='rectBoxRed' >
                    <h6 class='score'>".$cr["harsh_acc"]."</h6>
                    <span class='scoreDetail'>Harsh <br> Acceleration</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:130px;'>
                  <h6 class='score'>".$cr["harsh_brake"]."</h6>
                  <span class='scoreDetail'>Harsh <br> Braking</span>
                </div>
              
                <div class='rectBoxRed' style='margin-top:-130px;margin-left:260px;'>
                  <h6 class='score'>".$cr["overspeedcount"]."</h6>
                  <span class='scoreDetail'>Over <br>speeding</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:390px;'>
                  <h6 class='score'>".$cr["excess_idling"]."</h6>
                  <span class='scoreDetail'>Excessive <br> Idling</span>
                </div>

            
                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:520px;width: 90px;'>
                  <h6 class='score'>".$cr["total_distance"]."</h6>
                  <span class='scoreDetail'>Total <br> Distance</span>
                </div>

                
              </div>

              <div class='driverScoreSection' style='margin-top:50px'>
                <div><img src='./assets/Images/sc.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#2d388c;font-weight: 900;' class='driverReportHead'>Driver Score</span></div>

             

                <div class='rectBoxBlue' style='width: 300px;'>
                  <h6 class='score'>".$cr["score"]."</h6>
                  <span class='scoreDetail'>Total <br> Score</span>
                </div>
              
                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:350px;width:300px;'>
                  <h6 class='score'>".$cr["grade"]."</h6>
                  <span class='scoreDetail'>Total <br> Grade</span>
                </div>

              
              </div>

            </div>

            
            
          </div>
          ";

          
       

             
            // $report.='<table style="width: 100%;text-align: center;border: 1px solid black;border-collapse: collapse;font-size:12px;padding-left:5px;padding-right:5px;" border="1">
            //           <tbody>
            //             <tr style="background-color: #2E74B5;color:#fff;border:none; !important" class="hide_all">
            //                 <!-- This is the first row -->
            //                 <td colspan="2" style="color:#fff; border:none !important;">Company Name</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Engine #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Chasis #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Make</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Model</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Year</td>
            //             </tr>
            //             <tr class="hide_all" style="border:none !important;">
            //                 <!-- This is the second row -->
            //                 <td colspan="2" style="border:none !important;">Descon Engineering Limited</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['ENG'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['CHS'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MAKE'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MODEL'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['YEAR'] . '</td>
            //             </tr>';
                    
            // $report.= ' <tr style="background-color: #BFBFBF;">
            //                 <td colspan="5">Driven Report</td>
            //                 <td colspan="7">Driver Score</td>
            //             </tr>
            //             <tr>
            //               <td colspan="1">Harsh acceleration</td>
            //               <td colspan="2">Harsh braking</td>
            //               <td>Overspeeding</td>
            //               <td>Excessive Idling</td>
            //               <td colspan="2">Distance</td>
            //               <td colspan="2">Score</td>
            //               <td colspan="3">Grade</td>
                          
            //             </tr>';







          //  $report.=$cr['report'];
           array_push($reports,$report);
           //$grandTotalrunning+=$Totalrunning; 
          //  $grandtotalstop+=$stop;
          //  $grandfuelburned+=$fuelburned; $grandfuelcost+=$fuelcost; 
          //  $granddistance+=$distance; $grandignition+=$ignition; $grandoverspeed+=$overspeed; 
          //  $granddriving+=$driving; $grandidle+=$idle;
               
     }

     #while loop end

   

    //  $html = '
    //  <div class="container">
    //    <div class="report-container">
    //        <p class="report">
    //          Report For: <span></span>
    //        </p>
    //     </div>
    //   </div>';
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
           $mpdf->Output('DriverScored Report.pdf', 'I');      
           ob_end_flush();    
               
   }
   //catch exception
   catch(Exception $e) 
   {
       echo 'Message: ' .$e->getMessage();
   }
}
else if($type == 'descon_report_scorecard')
{

  
   //setting timeout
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
       <h4>Driver Score Report</h4>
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
       <title>Driver Score Report</title>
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
           background-color: #fff;
           font-family: "Arial";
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
          tr.hide_all > td, td.hide_all{
              border: 0;
          }
         .link{
           text-decoration:none;
           color:black;
         }
        .dr-report{
          width:100%;
        }
         .left-side{
            width:25%;
            padding-left:20px;
            border-right: 2px solid #F0F0F0;
          }

         .detail-head{
          font-style: normal;
          font-weight: bold;
          font-size: 14px;
          text-transform: uppercase;
          color: #0065b3;
          margin-bottom:0px;
          line-height:1;
          margin-top:8px;
          }
          .detail-body{
            font-style: normal;
            font-weight: 400;
            font-size: 18px;
            line-height: 25px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

          .right-side{
            margin-left:30%;
            margin-top: -460px;

          }

          .driverReportHead{
            font-style: normal;
            font-weight: 200;
            font-size: 22px;
            line-height: 27px;
            text-transform: uppercase;
            color: #0764b7;
          }
          .rectBoxRed{
            width: 80px;
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #720208 0%, #a90010 100%);
            background: linear-gradient(82deg, #720208 0%, #a90010 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }

          .rectBoxBlue{
            height: 110px;
            margin-top: 20px;
            background: -webkit-linear-gradient(82deg, #254197 0%, #01acea 100%);
            background: linear-gradient(82deg, #254197 0%, #01acea 100%);
            border-radius: 20px;
            padding:20px;
            padding-bottom: 0;
            displat:inline-block;
          }


          .score{
            font-style: normal;
            font-weight: bold;
            font-size: 25px;
            text-transform: uppercase;
            color: #fff;
            margin:0;
            text-align: right;
          }
          .scoreDetail{
            font-style: normal;
            font-weight: 700;
            font-size: 11px;
            text-transform: uppercase;
            color: #fff;
            padding-bottom:0px;
            margin:0;
            margin-top:20px;
          }
          .report-date{
            font-style: normal;
            font-weight: bold;
            font-size: 12px;
            color: #0764b7;
            margin-bottom:12px;
            margin-top:0px;
          }

         
       </style>
     </head>
     <body>';
     $mpdf->WriteHTML($html);
     $report = '';
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);


     $dates = getBetweenDates($s[0], $e[0]);



     if(count($dates)>15){
       echo "Time duration should not be more than 15 days";
       die;
     }

     $dates = tablecheck($connection_tracking,$dates);
     $top = 5000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

     $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
     $vehicle_count+=1;
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
       $cr = get_descon_driverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates);
       //These are Total of Each car all dates mileages,fuelburn and fuelcost
      //  $fuelburned=round($cr['gt_fuelburn'],2);
      //  $fuelcost=round($cr['gt_fuelcost'],2);
      //  $distance=round($cr['gt_distance'],2);
      //  $ignition=$cr['gt_ignition'];
      //  $overspeed=$cr['gt_overspeed'];
      //  $driving=round($cr['gt_driving'],2);
      //  $idle=seconds2human(round($cr['gt_idle'],0));
      //  $stop=seconds2human(round($cr['gt_eng_running'],0));

          $report="
          <div class='dr-report' style='width:100%'>

          
         
            <div class='left-side' style='display: inline-block;'>
              
              <h2 style='font-size:25px;color:#0065b3;margin-bottom:10px;margin-top:10px;'>".$details['REG']."</h2>
              <div style='width: 30px;height: 5px;left: 165px;top: 100px;background: #bfbfbf;'></div>

              <div style='margin-top:20px'>
                <h3 class='detail-head'>Company</h3>
                <h4 class='detail-body'>".$details['CN']."</h4>
              </div>
              <div>
                <h3 class='detail-head'>Engine</h3>
                <h4 class='detail-body'>" . $details['ENG'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Chasis</h3>
                <h4 class='detail-body'>" . $details['CHS'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Make</h3>
                <h4 class='detail-body'>" . $details['MAKE'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Model</h3>
                <h4 class='detail-body'>" . $details['MODEL'] . "</h4>
              </div>

              <div>
                <h3 class='detail-head'>Year</h3>
                <h4 class='detail-body'>" . $details['YEAR'] . "</h4>
              </div>
              <div>
                <h3 class='detail-head'>Report For</h3>
                <h4 class='report-date'>".date("d-F-Y", strtotime($st)).' - '.date("d-F-Y", strtotime($et))."</h4>
              </div>

            </div>

            <div class='right-side' style='display: inline-block'>
              <div class='driverReportSection'>
                <div><img src='./assets/Images/report.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#ba1f27;font-weight: 900;' class='driverReportHead'>Driver Report</span></div>

                <div class='rectBoxRed' >
                    <h6 class='score'>".$cr["harsh_acc"]."</h6>
                    <span class='scoreDetail'>Harsh <br> Acceleration</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:130px;'>
                  <h6 class='score'>".$cr["harsh_brake"]."</h6>
                  <span class='scoreDetail'>Harsh <br> Braking</span>
                </div>
              
                <div class='rectBoxRed' style='margin-top:-130px;margin-left:260px;'>
                  <h6 class='score'>".$cr["overspeedcount"]."</h6>
                  <span class='scoreDetail'>Over <br>speeding</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:390px;'>
                  <h6 class='score'>".$cr["excess_idling"]."</h6>
                  <span class='scoreDetail'>Excessive <br> Idling</span>
                </div>

                <div class='rectBoxRed' style='margin-top:-130px;margin-left:520px;'>
                  <h6 class='score'>".$cr["seat_belt"]."</h6>
                  <span class='scoreDetail'>SeatBelt <br> Violation</span>
                </div>

                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:650px;width: 90px;'>
                  <h6 class='score'>".$cr["total_distance"]."</h6>
                  <span class='scoreDetail'>Total <br> Distance</span>
                </div>

                
              </div>

              <div class='driverScoreSection' style='margin-top:50px'>
                <div><img src='./assets/Images/sc.png' alt='' style='width:20px;padding:0px 5px' /><span style='font-size:20px;padding:0px 5px;color:#2d388c;font-weight: 900;' class='driverReportHead'>Driver Score</span></div>

             

                <div class='rectBoxBlue' style='width: 300px;'>
                  <h6 class='score'>".$cr["score"]."</h6>
                  <span class='scoreDetail'>Total <br> Score</span>
                </div>
              
                <div class='rectBoxBlue' style='margin-top:-130px;margin-left:350px;width:300px;'>
                  <h6 class='score'>".$cr["grade"]."</h6>
                  <span class='scoreDetail'>Total <br> Grade</span>
                </div>

              
              </div>

            </div>

            
            
          </div>

          
          ";
       

             
            // $report.='<table style="width: 100%;text-align: center;border: 1px solid black;border-collapse: collapse;font-size:12px;padding-left:5px;padding-right:5px;" border="1">
            //           <tbody>
            //             <tr style="background-color: #2E74B5;color:#fff;border:none; !important" class="hide_all">
            //                 <!-- This is the first row -->
            //                 <td colspan="2" style="color:#fff; border:none !important;">Company Name</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Engine #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Chasis #</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Make</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Model</td>
            //                 <td colspan="2" style="color:#fff; border:none !important;">Year</td>
            //             </tr>
            //             <tr class="hide_all" style="border:none !important;">
            //                 <!-- This is the second row -->
            //                 <td colspan="2" style="border:none !important;">Descon Engineering Limited</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['ENG'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['CHS'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MAKE'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['MODEL'] . '</td>
            //                 <td colspan="2" style="border:none !important;">' . $details['YEAR'] . '</td>
            //             </tr>';
                    
            // $report.= ' <tr style="background-color: #BFBFBF;">
            //                 <td colspan="5">Driven Report</td>
            //                 <td colspan="7">Driver Score</td>
            //             </tr>
            //             <tr>
            //               <td colspan="1">Harsh acceleration</td>
            //               <td colspan="2">Harsh braking</td>
            //               <td>Overspeeding</td>
            //               <td>Excessive Idling</td>
            //               <td colspan="2">Distance</td>
            //               <td colspan="2">Score</td>
            //               <td colspan="3">Grade</td>
                          
            //             </tr>';







          //  $report.=$cr['report'];
           array_push($reports,$report);
           //$grandTotalrunning+=$Totalrunning; 
          //  $grandtotalstop+=$stop;
          //  $grandfuelburned+=$fuelburned; $grandfuelcost+=$fuelcost; 
          //  $granddistance+=$distance; $grandignition+=$ignition; $grandoverspeed+=$overspeed; 
          //  $granddriving+=$driving; $grandidle+=$idle;
               
     }

     #while loop end

   

    //  $html = '
    //  <div class="container">
    //    <div class="report-container">
    //        <p class="report">
    //          Report For: <span></span>
    //        </p>
    //     </div>
    //   </div>';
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
           $mpdf->Output('Descon DriverScored Report.pdf', 'I');      
           ob_end_flush();    
               
   }
   //catch exception
   catch(Exception $e) 
   {
       echo 'Message: ' .$e->getMessage();
   }
          

}
else if($type == 'descon_driver_report')
{

   //setting timeout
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
       <h4>Descon Driver Report</h4>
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
       <title>Descon Driver Report</title>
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
          tr.hide_all > td, td.hide_all{
              border: 0;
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
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);


     $dates = getBetweenDates($s[0], $e[0]);

     if(count($dates)>15){
       echo "Time duration should not be more than 15 days";
       die;
     }
     $dates = tablecheck($connection_tracking,$dates);
     $top = 5000 * count($dates);

     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

     $vehicle_count=0;
     $vehicle_id = filter($_POST['vehicle_id']);
     $vehicle_id_arr = explode(",", $vehicle_id);

     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
       $cr = get_descon_driver_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking);
       //These are Total of Each car all dates mileages,fuelburn and fuelcost
       $fuelburned=round($cr['gt_fuelburn'],2);
       $fuelcost=round($cr['gt_fuelcost'],2);
       $distance=round($cr['gt_distance'],2);
       $ignition=$cr['gt_ignition'];
       $overspeed=$cr['gt_overspeed'];
       $driving=round($cr['gt_driving'],2);
       $idle=seconds2human(round($cr['gt_idle'],0));
       $stop=seconds2human(round($cr['gt_eng_running'],0));
       

             
            $report='<table style="width: 100%;text-align: center;border: 1px solid black;border-collapse: collapse;font-size:12px;padding-left:5px;padding-right:5px;" border="1">
                      <tbody>
                        <tr style="background-color: #2E74B5;color:#fff;border:none; !important" class="hide_all">
                            <!-- This is the first row -->
                            <td colspan="2" style="color:#fff; border:none !important;">Company Name</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Engine #</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Chasis #</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Make</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Model</td>
                            <td colspan="2" style="color:#fff; border:none !important;">Year</td>
                        </tr>
                        <tr class="hide_all" style="border:none !important;">
                            <!-- This is the second row -->
                            <td colspan="2" style="border:none !important;">Descon Engineering Limited</td>
                            <td colspan="2" style="border:none !important;">' . $details['ENG'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['CHS'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['MAKE'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['MODEL'] . '</td>
                            <td colspan="2" style="border:none !important;">' . $details['YEAR'] . '</td>
                        </tr>';
                    
            $report.= ' <tr style="background-color: #BFBFBF;">
                            <td colspan="5">'.$details['REG'].' ('.$details['CORP_BRANCH'].')</td>
                            <td colspan="5">DRIVER REPORT</td>
                            <td colspan="2">DRIVER SCORE</td>
                        </tr>
                        <tr>
                            <!-- This is the second row -->
                            <td>Date</td>
                            <td>Driven</td>
                            <td>Ignition</td>
                            <td>Fuel</td>
                            <td>Fuel Cost</td>

                            <td>Harsh Acceleration</td>
                            <td>Harsh Brake</td>
                            <td>Over Speeding</td>
                            <td>Seat Belt Unfastened</td>
                            <td>Excess Idling</td>

                            <td>Total Score</td>
                            <td>Total Grade</td>
                          
                        </tr>';



           $report.=$cr['report'];
           array_push($reports,$report);
           //$grandTotalrunning+=$Totalrunning; 
          //  $grandtotalstop+=$stop;
          //  $grandfuelburned+=$fuelburned; $grandfuelcost+=$fuelcost; 
          //  $granddistance+=$distance; $grandignition+=$ignition; $grandoverspeed+=$overspeed; 
          //  $granddriving+=$driving; $grandidle+=$idle;
               
     }
     #while loop end

     $html = '
     <div class="container">
       <div class="report-container">
           <p class="report">
             Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
           </p>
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
           $mpdf->Output('Descon Driver Report.pdf', 'I');      
           ob_end_flush();    
               
   }
   //catch exception
   catch(Exception $e) 
   {
       echo 'Message: ' .$e->getMessage();
   }
          

}
else if ($type == 'geofence2')
{
  ini_set('max_execution_time', '1200');
  $grand_total_distance = 0;
  $grand_total_driving = 0;
  $grand_total_idle = 0;
  $grand_total_os = 0;
  $grand_total_eng = 0;
  $grand_total_fence = 0;
  $fence_rows =array();
    try
    {

        $objectIds = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectIds);

        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
       $mpdf = new \Mpdf\Mpdf([
            'margin_top' => 45,
            'margin_left' => 1,
            'margin_right' => 1,
            'default_font' => 'sans-serif',
            'margin_header' => 0,
                'tempDir' => __DIR__ . '/tmp',
                'format' => 'A4-L'
            ]);
        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
          <div class="flex-item-left">
              <img src="./assets/Images/download.png" alt="" width="150" />
          </div>
          <div class="flex-item-center">
              <p>Report Genenrated On '.date("l, d-F-Y").'</p>
              <h4>Geo Fence <span style="font-weight: normal"> Report</span></h4>
          </div>
          <div class="flex-item-right">
              <img src="./assets/Images/download 1.png" alt="" width="150" />
          </div>
      </div>');

    $html = '
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Geo Fence Report</title>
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
        color: #e35614;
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
        padding: 2px 0 2px 10px;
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
      }
      .icon {
         margin-top:25%;
        padding:8%;
        height:40px;
        border-radius: 50%;
      }
      .empty_space{
        Background-color: #5596c9;
          height: 48px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .empty_space2{
       Background-color: #76cb81;
        height: 50px;
        margin:-33% 0 -1% 76%;
        padding-bottom:8%;
        border-radius: 0 10px 10px 0;
      }
      .box2 {
        width: 13.5%;
        color: #1770b8;
        font-size: 12px;
        padding: 15px;
        margin-left: 5px;
        float:left;
      }
      .model {
        font-size: 12px;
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
        padding: 5px;
        font-size: 10px;
      }
      td {
        text-align: left;
        padding: 4px;
        font-size: 9px;
      }
      tr:nth-child(even) {
        background-color: white;
      }
      .link{
        color:black;
        text-decoration: none;
      }
    </style>
  </head>
  <body>';
    $vehiclecount_geofence=0;
    $zone = getzone($connection_tavl);
    // $route = getroute($connection_tavl);
    $objectzone = getobjectzone($connection_tavl);
    foreach ($obj_arr as $obj)
    {   
        $total_distance = 0;
        $total_driving = 0;
        $total_idle = 0;
        $total_os = 0;
        $total_eng = 0;
        $total_fence = 0;
        $details = getVehicleDetails($connection_crm,$obj);
        // var_dump($details);
        // die;
        if (sizeof($details) == 0)
          continue;
        // var_dump($details);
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
          $vehiclecount_geofence++;
          $body = getGeofenceReport2($connection_tavl,$details['REG'],$st,$et,$zone,"",$objectzone,$obj);
         if($total_distance <=0)
         {
           continue;
         }
        
        $grand_total_distance += $total_distance;
        $grand_total_driving += $total_driving;
        $grand_total_idle += $total_idle;
        $grand_total_os += $total_os;
        $grand_total_eng += $total_eng;
        $grand_total_fence += $total_fence;
        $report .= '<div class="row"><div class="box box-3">
          <span class="total total-green">
          Distance<br/>Km<br/><span class="price">'.round($total_distance,2).'</span>
            <div class="empty_space2"><img
            src="./assets/images/mileage.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

        <div class="box box-3">
          <span class="total total-green">
          Driving<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_driving).'</span>
            <div class="empty_space2"><img
            src="./assets/images/wheel.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

         <div class="box box-3">
          <span class="total total-green">
          Stop Idlesss<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_idle).'</span>
            <div class="empty_space2"><img
            src="./assets/Images/idle.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>
        <div class="box box-3">
          <span class="total total-green">
          Fence Overspeed<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_os).'</span>
            <div class="empty_space2"><img
            src="./assets/images/maxspeed.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

         <div class="box box-3">
          <span class="total total-green">
          Engine<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_eng).'</span>
            <div class="empty_space2"><img
            src="./assets/images/maxspeed.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>
      
      </div>

      <div class="row" style="margin-top:10px">
         

         <div class="box box-3">
          <span class="total total-green">
          Fence<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($total_fence).'</span>
            <div class="empty_space2"><img
            src="./assets/images/fence.png"
            alt=""
            class="icon"
          /></div>
          </span>
        </div>

        
        </div>';
        $report .= $body;
        array_push($fence_rows,$report);
    }

    $html .= '<div class="container">
  <div class="report-container">
  <p class="report">
  Report For:
  <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
</p>';
$html .= '<div class="row" style="margin-top:10px">
            <div class="box">
              <span class="total">
                Total Vehicles<br/><br/><span class="price">'.$vehiclecount_geofence.'</span>       
                <div class="empty_space"><img src="./assets/images/car.png" alt="" class="icon" /></div>
              </span>
            </div>
            

            <div class="box">
              <span class="total">
                Total Distance<br/>Km <br/><span class="price">'.round($grand_total_distance,2).'</span>          
                <div class="empty_space"><img src="./assets/images/mileage.png" alt="" class="icon" /></div>
              </span>
            </div>

            <div class="box">
              <span class="total">
                Total Driving<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_driving).'</span>
                
                <div class="empty_space"><img src="./assets/images/wheel.png" alt="" class="icon" /></div>
              </span>
            </div>
          <div class="box">
          <span class="total">
            Total Stop Idle<br/>dd:hh:mm:ss<br/><span class="price">'.seconds2DHMS($grand_total_idle).'</span>       
            <div class="empty_space"><img src="./assets/images/idle.png" alt="" class="icon" /></div>
          </span>
        </div>
        <div class="box">
          <span class="total">
            Total Over Speed <br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_os).'</span>        
            <div class="empty_space"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
          </span>
        </div>
          
    </div>
    <div class="row" style="margin-top:10px">
        

        <div class="box">
          <span class="total">
            Total Engine<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_eng).'</span>           
            <div class="empty_space"><img src="./assets/images/maxspeed.png" alt="" class="icon" /></div>
          </span>
        </div>

        <div class="box">
          <span class="total">
            Total Fence<br/>dd:hh:mm:ss <br/><span class="price">'.seconds2DHMS($grand_total_fence).'</span>          
            <div class="empty_space"><img src="./assets/images/fence.png" alt="" class="icon" /></div>
          </span>
        </div>

        
      </div>';


$html.= '</div>
</div></body>

</html>';
// $mpdf->AddPage('L');
$mpdf->WriteHTML($html);
 for($x = 0; $x < sizeof($fence_rows); $x++) 
      {
        $mpdf->WriteHTML($fence_rows[$x]);
        if ($x+1 <sizeof($fence_rows)) 
        $mpdf->AddPage('L');
      }
      ob_clean();
$mpdf->Output('Geo Fence Report.pdf', 'I');
ob_end_flush();
    }
    //catch exception
    catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
    } 
}
else if ($type == 'overspeeding')
{

ini_set('max_execution_time', '5000');
 try {
  $reports = array();
    $st = filter($_POST['st']);
             $et = filter($_POST['et']);
             $sl = filter($_POST['sl']); // speed limit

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
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             
             // $distance_total = 0.0;
             // $fuel_burn_total = 0.0;
             // $fuel_cost_total = 0.0;
             // $fuel_prices = get_fuel_prices($connection_crm,$st);
             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);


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
else if ($type == 'harsh_violation')
{

ini_set('max_execution_time', '5000');
 try {
  $reports = array();
    $st = filter($_POST['st']);
             $et = filter($_POST['et']);

      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
  
      $s = explode(" ",$st);               
      $e = explode(" ",$et);


      $dates = getBetweenDates($s[0], $e[0]);

      // if(count($dates)>15){
      //   echo "Time duration should not be more than 15 days";
      //   die;
      // }

      $top = 5000 * count($dates);
       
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
    <title>Harsh Violation Report</title>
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
        margin: 10px 10px 10px 10px;
        padding:15px 30px;
        
        padding-bottom: 15px;
        width: 1328px;
        height: 60px;
        border-radius: 20px;
       }
       .harshDetails
       {
        background-color: #EAEAEA;
        width:100px;
        padding: 10px;
        border-radius:10px;
       }
       .harshDetails
       {
        background-color: #EAEAEA;
        width:100px;
        padding: 10px;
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
          margin: -60px 0 0 695px;
          
        }
        .timePeriodContainer{
          margin: -50px 0 0 750px;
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

        .harshAccelDetails{
          margin: -65px 0 0 150px;
          position: absolute;
          width: 418px;
          left: 1168px;
          top: 253px;
          font-family: "Poppins";
          font-style: normal;
          font-weight: 400;
          font-size: 18px;
          line-height: 25px;
          letter-spacing: -0.04em;
          color: #9B9B9B;
          background-color: #EAEAEA;
          width:140px;
          padding: 10px;
          border-radius:10px;
        }



        .timeFrom{
          margin:0;
        }
        .timeTo{
          margin:0;
        }

        .totalHarshDetails{
          position: absolute;
          margin: 0px 0px 0 200px;
          width:180px;
          background-color: #e6e6e6;
          margin: 10px;
          display: inline-block;
          padding: 5px 20px;
          text-align:center;
          border-radius:10px;
        }
        .totalAccelDetails{
          margin-top: -100px;
          margin-left:240px;
          width:170px;
          background-color: #e6e6e6;
          display: inline-block;
          padding: 5px 20px;
          text-align:center;
          border-radius:10px;
        }

        .totalDetailsHead{
          font-size: 20px;
          color: #9B9B9B;
        }
        .totalDetailsTotal{
          color: #9B9B9B;
          font-size: 30px;
        }

        .harshHead{
          padding-left: 30px;
          font-size:18px;
          color: #848484;
          margin:0;
          text-align:center;
          margin-bottom:5px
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
        text-align: center;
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
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
       
       
             $dates = getBetweenDates($s[0], $e[0]);
       
            //  if(count($dates)>15){
            //    echo "Time duration should not be more than 15 days";
            //    die;
            //  }

             $vehicle_count=0;
             $vehicle_id = filter($_POST['vehicle_id']);
             $vehicle_id_arr = explode(",", $vehicle_id);
       
             foreach ($obj_arr as $obj) {

              $details = getCustomerDetails($connection_crm,$obj);
              $report ='   
              <div class="flex-container">
              <div class="flex-item-left">
                <img src="./assets/images/logo-itecknologi.png" alt="" width="150" />
              </div>
              <div class="flex-item-center">
              <h6>Harsh Violation Report</h6>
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
                      <p class="timeFrom">'.date("d-F-Y h:i:s", strtotime($st)).'</p>
                      <p class="timeTo">'.date("d-F-Y h:i:s", strtotime($et)).'</p>
                    </div>
                  </div>
              </div>

           
             ' ;
               
              $vehicle_id = $vehicle_id_arr[$vehicle_count];
              $vehicle_count+=1;

              $body = get_harsh_violation($connection_tracking,$obj,$st,$et,$top,$dates,$vehicle_id);
              $table = '';

              // var_dump($body);
              // die;
              if(count($body['harsh brake']) > 0 || count($body['harsh accel']) >0){
                
                
                if(count($body['harsh brake']) > 0){
                  $report .='
                  <div class="harshdetailsContainer">
                  <div class="harshDetails">
                    <p class="transNameHead">Total Harsh Brake </p>  
                    <p class="transName">'.count($body['harsh brake']).'</p>
                  </div>
                  <div class="harshAccelDetails">
                    <p class="transNameHead">Total Harsh Acceleration </p>  
                    <p class="transName">'.count($body['harsh accel']).'</p>
                  </div>
                  </div>
                 
                  <h4 class="harshHead">Harsh Brake</h4>
                  <table>
                    <thead>
                      <tr>      
                        <th scope="col" style="width:90px">
                          Time
                        </th>
                        <th scope="col" style="width:90px">
                          Location
                        </th>
                        <th scope="col" style="width:90px">
                        Coordinates
                        </th>
                      </tr>
                    </thead>
                    <tbody id="harsh_data">
                  ';
                  $harshDetails = $body["harsh brake"];
                  for ($i = 0; $i < count($harshDetails); $i++) {
                    $report .= '<tr><td>'.$harshDetails[$i][3].'</td><td>'.$harshDetails[$i][0].'</td><td>'.$harshDetails[$i][1].'-'.$harshDetails[$i][2].' </td></tr>';
                  }

                  $report .= '</tbody>
                  </table>';
                }

                if(count($body['harsh accel']) >0){
                  $report .='
                    <h4 class="harshHead">Harsh Acceleration</h4>
                    
                      <table>
                        <thead>
                          <tr>      
                            <th scope="col" style="width:90px">
                              Time
                            </th>
                            <th scope="col" style="width:90px">
                              Location
                            </th>
                            <th scope="col" style="width:90px">
                            Coordinates
                            </th>
                          </tr>
                        </thead>
                        <tbody id="harsh_data">

                      ';
                  $harshAccel = $body["harsh accel"];
                  for ($i = 0; $i < count($harshAccel); $i++) {
                    $report .= '<tr><td>'.$harshAccel[$i][3].'</td><td>'.$harshAccel[$i][0].'</td><td>'.$harshAccel[$i][1].'-'.$harshAccel[$i][2].' </td></tr>';
                  }
                  $report .= '</tbody>
                  </table>';
                  // die;
                }     
                 array_push($reports,$report);
              }
              else{
                $report .='
                <div class="harshdetailsContainer">
                <div class="harshDetails">
                  <p class="transNameHead">Total Harsh Brake </p>  
                  <p class="transName">0</p>
                </div>
                <div class="harshAccelDetails">
                  <p class="transNameHead">Total Harsh Acceleration </p>  
                  <p class="transName">0</p>
                </div>
                </div>
                ';
                array_push($reports,$report);
              }
              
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
      $mpdf->Output('Harsh Violation Report.pdf', 'I');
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
else if ($type == 'seat_Belt')
{

ini_set('max_execution_time', '5000');
 try {
  $reports = array();
    $st = filter($_POST['st']);
             $et = filter($_POST['et']);

         
              $s = explode(" ",$st);               
              $e = explode(" ",$et);
        
        
              $dates = getBetweenDates($s[0], $e[0]);
        
              if(count($dates)>15){
                echo "Time duration should not be more than 15 days";
                die;
              }
        
              $top = 5000 * count($dates);
       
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
    <title>Seat Belt Violation Report</title>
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
        margin: 10px 10px 10px 10px;
        padding:15px 30px;
        
        padding-bottom: 15px;
        width: 1328px;
        height: 60px;
        border-radius: 20px;
       }
       .harshDetails
       {
        background-color: #EAEAEA;
        width:100px;
        padding: 10px;
        border-radius:10px;
       }
       .harshDetails
       {
        background-color: #EAEAEA;
        width:100px;
        padding: 10px;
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
          margin: -60px 0 0 695px;
          
        }
        .timePeriodContainer{
          margin: -50px 0 0 750px;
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

        .harshAccelDetails{
          margin: -65px 0 0 150px;
          position: absolute;
          width: 418px;
          left: 1168px;
          top: 253px;
          font-family: "Poppins";
          font-style: normal;
          font-weight: 400;
          font-size: 18px;
          line-height: 25px;
          letter-spacing: -0.04em;
          color: #9B9B9B;
          background-color: #EAEAEA;
          width:140px;
          padding: 10px;
          border-radius:10px;
        }



        .timeFrom{
          margin:0;
        }
        .timeTo{
          margin:0;
        }

        .totalHarshDetails{
          position: absolute;
          margin: 0px 0px 0 200px;
          width:180px;
          background-color: #e6e6e6;
          margin: 10px;
          display: inline-block;
          padding: 5px 20px;
          text-align:center;
          border-radius:10px;
        }
        .totalAccelDetails{
          margin-top: -100px;
          margin-left:240px;
          width:170px;
          background-color: #e6e6e6;
          display: inline-block;
          padding: 5px 20px;
          text-align:center;
          border-radius:10px;
        }

        .totalDetailsHead{
          font-size: 20px;
          color: #9B9B9B;
        }
        .totalDetailsTotal{
          color: #9B9B9B;
          font-size: 30px;
        }

        .harshHead{
          padding-left: 30px;
          font-size:18px;
          color: #848484;
          margin:0;
          text-align:center;
          margin-bottom:5px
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
        text-align: center;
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
             $objectids = filter($_POST['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();

             $vehicle_count=0;
            $vehicle_id = filter($_POST['vehicle_id']);
            $vehicle_id_arr = explode(",", $vehicle_id);
             
          foreach ($obj_arr as $obj) {
            
              $details = getCustomerDetails($connection_crm,$obj);
              $report ='   
              <div class="flex-container">
              <div class="flex-item-left">
                <img src="./assets/images/logo-itecknologi.png" alt="" width="150" />
              </div>
              <div class="flex-item-center">
              <h6>Seat Belt Violation Report</h6>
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
                      <p class="timeFrom">'.date("d-F-Y h:i:s", strtotime($st)).'</p>
                      <p class="timeTo">'.date("d-F-Y h:i:s", strtotime($et)).'</p>
                    </div>
                  </div>
              </div>

           
             ' ;
            //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
            //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);

           
              $body = get_Seatbelt($connection_tracking,$obj,$st,$et,$top,$dates,$vehicle_id);
              $table = '';

             
              if(count($body)  >0){
                
                
                if(count($body)> 0){
                  $report .='
                  <div class="harshdetailsContainer">
                  <div class="harshDetails">
                    <p class="transNameHead">Total Seatbelt </p>  
                    <p class="transName">'.count($body).'</p>
                  </div>
                  </div>
                  <table>
                    <thead>
                      <tr>      
                        <th scope="col" style="width:90px">
                          Start Time
                        </th>
                        <th scope="col" style="width:90px">
                          End Time
                        </th>
                        <th scope="col" style="width:90px">
                          Start Location
                        </th>
                        <th scope="col" style="width:90px">
                          End Location
                        </th>
                        <th scope="col" style="width:90px">
                          Duration
                        </th>
                      </tr>
                    </thead>
                    <tbody id="harsh_data">
                  ';
                  $seatbelt = $body;
                  for ($i = 0; $i < count($seatbelt); $i++) {
                    $report .= '<tr><td>'.$seatbelt[$i]["starttime"].'</td><td>'.$seatbelt[$i]["endtime"].'</td><td>'.$seatbelt[$i]["location1"].' </td><td>'.$seatbelt[$i]["location2"].' </td><td>'.seconds2DHMS(round($seatbelt[$i]["duration"],0)).' </td></tr>';
                  }

                  $report .= '</tbody>
                  </table>';
                }

              
                 array_push($reports,$report);
              }
              else{
                $report .='
                <div class="harshdetailsContainer">
                <div class="harshDetails">
                  <p class="transNameHead">Total Seatbelt </p>  
                  <p class="transName">0</p>
                </div>
                </div>
                ';
                array_push($reports,$report);
              }
              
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
      $mpdf->Output('Seat Belt Violation Report.pdf', 'I');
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

else if ($type == 'stop_time_violation')
{
 //setting timeout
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
    <h4>Stop Time Violation Report</h4>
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
    <title>Stop Time VIolation Report</title>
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
        font-size: 15px;
        color: green;
        font-weight:bold;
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
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);


  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  $dates = tablecheck($connection_tracking,$dates);

  foreach ($obj_arr as $obj) 
  {
    // $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $details = getVehicleDetails($connection_crm,$obj);
    $car_records = get_stopoverviolation_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
    $report ='
    <div class="row">
      <div class="box2">
        <span class="model">
          Owner Name: '.$details['CN'].' <br/>
          <span class="model1">Engine # '.$details['ENG'].'</span>
        </span>
      </div>
      <div class="box2">
      <span class="model">
        Vehicle # '.$details['REG'].' <br/><span class="model1">Chassis # '.$details['CHS'].'</span>
      </span>
      </div>
    </div>';
    $report.=$car_records;
    array_push($reports,$report);
           
  }

  $html = '
  <div class="container">
    <div class="report-container">
        <p class="report">
          Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
        </p>
    </div>
  </div>';
        $mpdf->WriteHTML($html);
        for($x = 0; $x < sizeof($reports); $x++) 
        {
          //echo $reports[$x];
          $mpdf->WriteHTML($reports[$x]);
          if ($x+1 <sizeof($reports)) 
          $mpdf->AddPage('L');
        }
        // $mpdf->AddPage('L');
        //$mpdf->WriteHTML($html);
        ob_clean();
        $mpdf->Output('Stop Time Violation Report.pdf', 'I');         
        ob_end_flush(); 
            
}
//catch exception
catch(Exception $e) 
{
    echo 'Message: ' .$e->getMessage();
}
}


else if ($type == 'sanitation') {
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
             <h4>Sanitation Report</h4>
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
         <title>Sanitation Report</title>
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


          $report = '';
          $objectids = filter($_POST['objectids']);
          $obj_arr = explode(",", $objectids);
          $mileages = array();
          $st = filter($_POST['st']);
          $et = filter($_POST['et']);
          $vehicle_count=0;
          $vehicle_id = filter($_POST['vehicle_id']);
          $vehicle_id_arr = explode(",", $vehicle_id);
          $details = getVehicleDetails_list($connection_crm,$objectids);

          foreach ($obj_arr as $obj)
          {

           $vehicle_id = $vehicle_id_arr[$vehicle_count];
           $vehicle_count+=1;

           $report ='
           <div class="row">
             <div class="box2">
               <span class="model">
                 Vehicle # '.$details[$obj]['REG'].' <br/><span class="model1">Engine # '.$details[$obj]['ENG'].'</span>
               </span>
             </div>
             <div class="box2">
             <span class="model">
               Make: '.$details[$obj]['MAKE'].' <br/><span class="model1">Chassis # '.$details[$obj]['CHS'].'</span>
             </span>
             </div>
             <div class="box2">
             <span class="model">
               Model: '.$details[$obj]['MODEL'].' <br/><span class="model1">Year: '.$details[$obj]['YEAR'].'</span>
             </span>
             </div>
             <div class="box2">
               <span class="model">
               Color: '.$details[$obj]['COLOR'].' <br/> 
               </span>
             </div>
           </div>';
           
           $body = get_sanitation_summary($connection_crm,$vehicle_id ,$st,$et);
           
           $cemented = $body['zone']['Cemented'];
           $ironbin = $body['zone']['Iron Bin'];
           $openpoint = $body['zone']['Open Point'];


           $total_cemented += $cemented;
           $total_ironbin += $ironbin;
           $total_openpoint += $openpoint;


           $report .= '

           <div class="row">
             <div class="box">
               <span class="total">
                 Cemented<br/><span class="price">'.$cemented.'</span>
                 <img
                   src="./assets/images/trash.png"
                   alt=""
                   class="icon"
                 />
                 <div class="empty_space2"></div>
               </span>
             </div>
             
             <div class="box">
               <span class="total">
                 Iron Bin<br/><span class="price">'.$ironbin.' </span>
                 <img src="./assets/images/trash.png" alt="" class="icon" />
                 <div class="empty_space2"></div>
               </span>
             </div>
             <div class="box">
               <span class="total">
                 Open Point<br/><span class="price">'.$openpoint.'</span>
                 <img
                   src="./assets/images/trash.png"
                   alt=""
                   class="icon"
                 />
                 <div class="empty_space2"></div>
               </span>
             </div>
           </div>';
           $report .= $body['table'];
           array_push($mileages, $report);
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
         Total Cemeneted<br/><span class="price" >'.$total_cemented.' </span>
         <img src="./assets/images/trash.png" alt="" class="icon" />
         <div class="empty_space"></div>
       </span>
     </div>
     <div class="box">
       <span class="total">
         Total Iron Bin <br/><span class="price">'.$total_ironbin.' </span>
         <img src="./assets/images/trash.png" alt="" class="icon" />
         <div class="empty_space"></div>
       </span>
     </div>
     <div class="box">
       <span class="total">
         Total Open Point <br/><span class="price">'.$total_openpoint.'</span>
         <img src="./assets/images/trash.png" alt="" class="icon" />
         <div class="empty_space"></div>
       </span>
     </div>
     <div class="box">
       <span class="total">
         Total Vehicles <br/><span class="price">'.count($obj_arr).'</span>
         <img src="./assets/images/car.png" alt="" class="icon" />
         <div class="empty_space"></div>
       </span>
     </div>
   </div>';
   $mpdf->WriteHTML($html);
   for($x = 0; $x < sizeof($mileages); $x++) 
   {
     $mpdf->WriteHTML($mileages[$x]);
     if ($x+1 <sizeof($mileages)) 
     $mpdf->AddPage('L');
   }
   // $mpdf->AddPage('L');
   //$mpdf->WriteHTML($html);
   ob_clean();
   $mpdf->Output('Sanitation Report.pdf', 'I');
   ob_end_flush();
     }

 //catch exception
 catch(Exception $e) {
   echo 'Message: ' .$e->getMessage();
 }

 
}


else if ($type == 'driverFeedback') {
  // Set extended timeout
  ini_set('max_execution_time', '5000');
  try {
      $reports = array();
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
          <h4>Driver Feedback report</h4>
      </div>
      <div class="flex-item-right">
          <img src="./assets/images/download 1.png" alt="" width="150" />
      </div>
      </div>
      ');
    $html = '<!DOCTYPE html>
          <html lang="en">
          <head>  
            <title>Driver Feedback Report</title>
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
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $vehicle_count = 0;

    $details = getVehicleDetails_list($connection_crm, $objectids);
    $granddistance = $grandidle = 0;
    $rowNum = 1;

    foreach ($obj_arr as $obj) {
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count += 1;
      
      $cr = get_employee_requests_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id);
      
      $temp = '';
      foreach($cr as $cr){
        $total_distance = $cr['total_distance'];
        $driver_name = $cr['driver_name'];
        $start = $cr['start'];
        $end = $cr['end'];
        $avg = $cr['avg'];
        $avg_speed = $cr['avg_speed'];
        $running_duration = $cr['running_duration'];
      
        $idletime = seconds2human($cr['idle_duration']);
        $runningtime = seconds2human($cr['running_duration']);
        $total_idle = $cr['idle_duration'];
        $total_running = $cr['running_duration'];
        $temp .= " <tr>
            <td>{$rowNum}</td>
            <td>{$details[$obj]['REG']}</td>
            <td>{$cr['driver_name']}</td>
            <td>{$cr['total_distance']}</td>
            <td>{$cr['avg_speed']}</td>
            <td>{$idletime}</td>
            <td>{$runningtime}</td>
            <td>{$cr['start']}</td>
            <td>{$cr['end']}</td>
            </tr>";
            $rowNum++;


        $granddistance += $total_distance;
        $grandidle += $total_idle;
        $grandrunning += $total_running;
        $idle += $total_idle;
        $running += $total_running;
      }
      $report .='
          <div class="row">
            <div class="box2">
              <span class="model">
                Vehicle # '.$details[$obj]['REG'].' <br/><span class="model1">Engine # '.$details[$obj]['ENG'].'</span>
              </span>
            </div>
            <div class="box2">
            <span class="model">
              Make: '.$details[$obj]['MAKE'].' <br/><span class="model1">Chassis # '.$details[$obj]['CHS'].'</span>
            </span>
            </div>
            <div class="box2">
            <span class="model">
              Model: '.$details[$obj]['MODEL'].' <br/><span class="model1">Year: '.$details[$obj]['YEAR'].'</span>
            </span>
            </div>
            <div class="box2">
              <span class="model">
              Color: '.$details[$obj]['COLOR'].' <br/> 
              </span>
            </div>
          </div>';
      $report.= '<div class="row">
          <div class="box">
            <span class="total">
              Total Distance<br/><span class="price">'.$granddistance.' Km</span>
              <img
                src="./assets/images/Greenlocation.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Idle<br/><span class="price">'.seconds2DHMS($idle).'</span>
              <img
                src="./assets/images/total idle.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Running<br/><span class="price">'.seconds2DHMS($running).'</span>
              <img
                src="./assets/images/total idle.png"
                alt=""
                class="icon"
              />
              <div class="empty_space2"></div>
            </span>
          </div>
        </div>';
      $report .= '<table>
        <thead>
        <tr>
        <th scope="col">S#</th>
        <th scope="col">Vehicle #</th>
        <th scope="col">Driver Name</th>
        <th scope="col">Distance Covered</th>
        <th scope="col">AVG. Speed</th>
        <th scope="col">Idle Duration</th>
        <th scope="col">Running Duration</th>
        <th scope="col">Start Time</th>
        <th scope="col">End Time</th>
        </tr>
        </thead>
        <tbody id="data">';
      $report .= $temp;
      $report .= '</table></body></html>';
      array_push($reports, $report);
      $report = '';
      $idle = 0;
      $running = 0;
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
            <img src="./assets/images/car1.png" alt="" class="icon" />
            <div class="empty_space"></div>
          </span>
          </div>
          <div class="box">
            <span class="total">
              Total Distance<br/><span class="price" >'.$granddistance.' Km</span>
              <img src="./assets/images/loaction.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
         <div class="box">
            <span class="total">
              Total Idle<br/><span class="price" >'. seconds2DHMS($grandidle).'</span>
              <img src="./assets/images/loaction.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Total Running<br/><span class="price" >'. seconds2DHMS($grandrunning).'</span>
              <img src="./assets/images/loaction.png" alt="" class="icon" />
              <div class="empty_space"></div>
            </span>
          </div>
        </div>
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
      $mpdf->Output('Driver Feedback Report.pdf', 'I');
      ob_end_flush();
        
            
  } catch (Exception $e) {
      echo 'Message: ' . $e->getMessage();
  }
}
else if ($type == 'custom_one_page_report')
{
    ini_set('max_execution_time', '20000');
    try
    {
        $mpdf = new \Mpdf\Mpdf([
        'margin_top' => 45,
        'margin_left' => 5,
        'margin_right' => 5,
        'default_font' => 'sans-serif',
        'margin_header' => 0,
        ]);        
    
        $st = filter($_POST['st']);
        $et = filter($_POST['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $objectids = filter($_POST['objectids']);
        $obj_arr = explode(",", $objectids);
        $vehicle_id = filter($_POST['vehicle_id']);
        $vehicle_id_arr = explode(",", $vehicle_id);
        $vehicle_count = 0;


        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/Images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
          <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
          </p></strong>
                <p class="report" style="padding: 0 0 0 30px;"><strong> One Page </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
            </div>
            <div class="flex-item-right">
                <img src="./assets/Images/download 2.png" alt="" width="150" />
            </div>
        </div>
        ');
        $html = '
          <!DOCTYPE html>
          <html lang="en">
          <head>  
              <title>One Page Report</title>
              <style>
              
              * {
                  margin: 0;
                  padding: 0;
                  box-sizing: border-box;
              }
              body {
                  font-size: 10px;
                  background-color: rgb(233, 233, 233);
                  margin-left:20px;
                  margin-right:20px;
              }
              .flex-container {
                  background-color: white;
                  margin-top: 1000px;
              }
              .flex-item-left{
              margin-left:20px;
              }
              .flex-item-center {
                  padding: 10px;
                  flex: 20%;
                  border-left: 1px solid gray;
                  margin: -130px 0 0 220px;
              }
              
              .flex-item-right {
                  margin: -127px 0 0 620px;
                  background-color: rgba(221, 221, 221, 0.5);
              }
              .span {
                  display: block;
                  color: rgb(204, 198, 198);
                  font-size: 10px;
              }
              .report-container{
                  padding: 2px;
              }
              .report-date {
                  color: #1770b8;
                  font-size:12px; 
              }
              .report {
                  color: #e35614;
                  font-size:19px; 
              }
              .report span {
                  color: #1770b8;
                  font-size:19px; 
              }
              
              table {
                  border-collapse: collapse;
                  border-spacing: 0;
                  width: 100%;
                  background-color: #f2f2f2;
                  border: 1px solid #ddd;
                  margin:20px 2px 0 2px;
              }
              
              th{
                  text-align: left;
                  padding: 5px;
                  font-size: 10px;
              }
              td {
                  text-align: left;
                  padding: 1px;
                  font-size: 10px;
                  border: 1px solid #e0e0e0;
                  padding-left:1%;

              }
              tr:nth-child(even) {
                  background-color: white;
              }
              .th-1{
                  background-color: #999999;
                  border: 3px solid white;
                  color: white;
                  font-size:10px;
                  padding:5px;
              }
              .th-2{
                  background-color: #696969;
                  border: 3px solid white;
                  color: white;
              }
              .th-3{
                  background-color: #4188bd;
                  border: 3px solid white;
                  color: white;
                  font-size:10px;
                  padding:5px;
              }
              .user-detail{
                  margin-left:350px;
                  margin-top: 5px;
              }
              .separator{
                  height: 100px;
              }
              tfoot tr td{
                  font-weight: bold;
                  background-color: #4188bd;
                  color:white;
                  border: 3px solid white;

              }
          
              </style>
          </head>
          <body>';
    // echo count($obj_arr);
    // die;
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count += 1;
        
        $html .= '<div class="container">
          <div class="report-container">
          

          <table style="margin-top:0px;">
          <thead>
              <tr>
              <th scope="col" class="th-1">
                  Reg #
              </th>
              <th scope="col" class="th-1">
                  Engine #
              </th>
              <th scope="col" class="th-1">
                  Make & Model
              </th>
              
              
              <th scope="col" class="th-1">
                  D.O.I
              </th>
              <th scope="col" class="th-1">
                  User Name
              </th>
              <th scope="col" class="th-1">
                  Total Mileage 
              </th>
              <th scope="col" class="th-1">
                Total Fuel burned
              </th>
              <th scope="col" class="th-1">
                Total Fuel Cost
              </th>
              </tr>
          </thead>

          <tbody>
              <tr>
                  <td class="th-1">'.$details['REG'].'</td>
                  <td class="th-1">'.$details['ENG'].'</td>
                  <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                  
                  <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                  <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>
                  <td class="th-1">00</td>
                  <td class="th-1">00</td>
                  <td class="th-1">00</td>

              </tr>
          </tbody>
          </table>
          <table style="margin-top:5px;">
          <thead>
              <tr>
              <th scope="col" class="th-3">
                  Date <br> ('.date("M-Y", strtotime($st)).')
              </th>
              <th scope="col" class="th-3">
                  Day
              </th>
              <th scope="col" class="th-3">
                  1st Ignition <br> On
              </th>
              <th scope="col" class="th-3">
                Location
              </th>
              <th scope="col" class="th-3">
                  Last Ignition <br> Off
              </th>
              <th scope="col" class="th-3">
                Location
              </th>
              <th scope="col" class="th-3">
                  Mileage
              </th>
              <th scope="col" class="th-3">
                  Major Areas
              </th>
              </tr>
          </thead>
        <tbody>';
        // $mpdf->WriteHTML($html);
        // $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        
        //  echo "test<br>";
        //  var_dump($test);
        //  die;

        $start = (date("Y-m-d", strtotime($st)));
        $end = (date("Y-m-d", strtotime($et)));
        $ch = curl_init('http://192.168.20.244:999/one_pages_report?vehicle_id='.$vehicle_id.'&start='.$start.'&end='.$end);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $apiResponse = curl_exec($ch);
        curl_close($ch);

        $test = json_decode($apiResponse, true);
        // echo json_encode($test);
        // exit;
        $total_distance = 0;
        if ($test == null)
        {
        
        }
        else
        {
            foreach($test as $t => $t_val) {
            if ($t_val['f_ign'] == '' || $t_val['f_ign'] == null)
            {
                $f_ign = '';
            }
            else {
                $f_ign = date('h:i A', strtotime($t_val['f_ign']));
            }
            if ($t_val['l_ign'] == '' || $t_val['l_ign'] == null)
            {
                $l_ign = '';
            }
            else {
                $l_ign = date('h:i A', strtotime($t_val['l_ign']));
            }
            $area = is_array($t_val['area'] ?? null)
              ? implode(', ', $t_val['area'])
              : ($t_val['area'] ?? '');

            $html .= '<tr>
                <td>'.date('j', strtotime($t_val['date'])).'</td>
                <td>'.date('l', strtotime($t_val['date'])).'</td>
                <td>'.$f_ign.'</td>
                <td>'.$t_val['f_location'].'</td>
                <td>'.$l_ign.'</td>
                <td>'.$t_val['l_location'].'</td>
                <td>'.$t_val['dis'].'</td>
                <td>'.$area.'</td>
            </tr>';
            $total_distance += $t_val['dis'];
            }
        }
        
        
        $html .=  '</tbody>
                    <tfoot>
                    <tr>
                        <td  colspan="2">Total Mileage</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>'.$total_distance.'</td>
                        <td></td>
                        </tr>  
                    </tfoot>
                    
                </table>
                </div>
                </div>';

        if ($vehicle_count < count($obj_arr)) {
            $html .= '<pagebreak />';
        }
            


    }
    
    $html .= '</body></html>';

    $mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('One Page Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}


if ($type=='alertReport'){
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
          <h4>Plot Assigned Alert Report</h4>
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
        <title>Plot Assigned Alert Report</title>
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
      <body>';
    $mpdf->WriteHTML($html);
   
    $report = '';
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $vehicle_id = filter($_POST['vehicle_id']);
    $rows = '';
    $body = get_alert_report($connection_crm,$vehicle_id,$st,$et);
    // echo json_encode($body);
    // die;
    $sno = 1;
    if (count($body) > 0) {
        foreach ($body as $row) {
              $rows .= '
                <tr>
                    <td>' . $sno . '</td>
                    <td>' . $row['vehiclenumber'] . '</td>
                    <td>' . $row['zonename'] . '</td>
                    <td>' . $row['alertentrytime'] . '</td>
                </tr>';
                $sno++;
        }
    } 
    $mpdf->WriteHTML($report);
        $html = '
        <div class="container">
        <div class="report-container">
            <p class="report">
            Report For: <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
            </p>';
    $mpdf->WriteHTML($html);

    $html = '
    <table>
    <thead>
      <tr>
      <th scope="col">
        S.no
      </th>
      <th scope="col">
        Vehicle Number
      </th>
      <th scope="col">
        Plot Name
      </th>
      <th scope="col">
        Alert Entry Time
      </tr>
    </thead>
      <tbody id="data">
        ' . $rows .'
    ';
  
    $html .= "</tbody></table>";


    $mpdf->WriteHTML($html);

    ob_clean();
    $mpdf->Output('Alert Report.pdf', 'I');
    ob_end_flush();

    }  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

// $serverName = "192.168.20.253"; 
// $uid = "developer";   
// $pwd = "tavldev123";  
// $databaseName = "tavl2"; 
// $vrn = $_POST['vrn'];
// $connectionInfo = array( "UID"=>$uid,                            
//                          "PWD"=>$pwd,                            
//                          "Database"=>$databaseName); 

// /* Connect using SQL Server Authentication. */  
// $conn = sqlsrv_connect( $serverName, $connectionInfo);  
// // echo "OK";die;
// $tsql = "SELECT top (1) * FROM tavl2.tavl.Object O inner join 
// 		tavl2.tavl.ObjectLastMessage OLM ON O.ObjectId=OLM.ObjectId
// 		inner join tavl2.tavl.Message M ON OLM.MessageId=M.MessageId WHERE O.Number = '$vrn'";  

// /* Execute the query. */  

// $stmt = sqlsrv_query( $conn, $tsql);  

// if ( $stmt )  
// {  
//      // echo "Statement executed.<br>\n";  
// }   
// else   
// {  
//      echo "Error in statement execution.\n";  
//      die( print_r( sqlsrv_errors(), true));  
// }  

// /* Iterate through the result set printing a row of data upon each iteration.*/  
// $response = array();
// $msg_id = 0;
// while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
// {  
// 	// print_r($row);
// 	$response['VRN'] = $row['Number'];
// 	$response['Customer'] = $row['Comment'];
// 	$response['Lat'] = $row['Y'];
// 	$response['Lon'] = $row['X'];
// 	$response['GPS_time'] = $row['GpsTime'];
// 	$msg_id = $row['MessageId'];
//      // echo "Col1: ".$row[0]."\n";  
//      // echo "Col2: ".$row[1]."\n";  
//      // echo "Col3: ".$row[2]."<br>\n";  
//      // echo "-----------------<br>\n";  
// }  

// /* Free statement and connection resources. */  
// sqlsrv_free_stmt( $stmt);  

// $tsql = "
//   Select * from tavl2.tavl.MessageData MD
//   inner join tavl2.tavl.DataSource DS on MD.DataSourceId=DS.DataSourceId where MD.MessageId = $msg_id ";  

// /* Execute the query. */  

// $stmt = sqlsrv_query( $conn, $tsql);  

// if ( $stmt )  
// {  
//      // echo "Statement executed.<br>\n";  
// }   
// else   
// {  
//      echo "Error in statement execution.\n";  
//      die( print_r( sqlsrv_errors(), true));  
// }  

// /* Iterate through the result set printing a row of data upon each iteration.*/  
// // $response = array();
// while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
// {  
// 	// print_r($row);
// 	$response[$row['Name']] = $row['Value'];
// 	// $response['Customer'] = $row['Comment'];
// 	// $response['Lat'] = $row['Y'];
// 	// $response['Lon'] = $row['X'];
// 	// $response['GPS_time'] = $row['GpsTime'];

//      // echo "Col1: ".$row[0]."\n";  
//      // echo "Col2: ".$row[1]."\n";  
//      // echo "Col3: ".$row[2]."<br>\n";  
//      // echo "-----------------<br>\n";  
// }  

// sqlsrv_close( $conn);  
// header('Content-type: application/json');
// echo json_encode($response);

 //sqlsrv_close( $connection);  
?>  