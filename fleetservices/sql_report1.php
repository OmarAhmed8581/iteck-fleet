<?php  


include('database.php');
include('func1.php');
ini_set('max_execution_time', '3600');
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
require_once __DIR__ . '/vendor/autoload.php';
include './Classes/PHPExcel.php';
// echo "hello ";
// die;

// session_start();

// include('html2pdf.php');
// require_once 'dompdf/autoload.inc.php';
// var_dump($connection);
// phpinfo();
// print_r(get_loaded_extensions());
// die;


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
$type = $_GET['type'];
$st = filter($_GET['st']);
$et = filter($_GET['et']);


// echo $type;
// die;

// $objid = filter($_GET['objid']);

// $fuel_prices = get_fuel_prices($connection_crm);
// // echo "<br>";
// $fuel_avg = get_fuel_avg($connection_crm,$objid );
// // echo "<br>";
// $mileages = get_daywise_mileage($connection_tavl,$objid ,'2021-12-01 00:00:00','2021-12-31 23:59:59');
// foreach($mileages as $x => $x_value) {
//   echo "" . $x . "," . round($x_value,2)."Km,".round(($x_value/$fuel_avg['petrol']),2)."ltrs,Rs.".round(($x_value/$fuel_avg['petrol'])*$fuel_prices['petrol'],2);
//   echo "<br>";
// }


// getEventsReport($connection_tavl,'36658','2021-12-30 00:00:00','2021-12-30 23:59:59');
// getOverspeedingReport($connection_tavl,'36658','2021-12-30 00:00:00','2021-12-30 23:59:59','30');
// die;
if ($type == 'basic_mileage')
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $mileages = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);
             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);


             foreach ($obj_arr as $obj)
             {
                $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);
              $vehicle_id =get_vehicle_id($connection_crm,$obj);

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
              $body = get_daywise_mileage($connection_tracking,$vehicle_id ,$st,$et,$dates);
              
              $distance_total += $distance;
              $distance = round($distance,2);
              $fuel_burn = round(($distance/$fuel_avg),2);
              $fuel_burn_total += $fuel_burn;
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
              $report .= $body;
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
else if ($type == 'basic_mileage_ALLMED')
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

            if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
            {
              $obj_arr = [$_GET['objectids']];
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
                  WHERE A.[FleetId] = 264 AND B.OBJECTID <> 0 ORDER BY VEH_REG
                
                ");
                $obj_arr = array();
                $vehicle_id_arr = array();
                while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
                
                  array_push($obj_arr,(string) $row[0]);
                  array_push($vehicle_id_arr,(string) $row[11]);
                
                
                }
            }


             $report = '';
            //  $objectids = filter($_GET['objectids']);
            //  $obj_arr = explode(",", $objectids);
             $mileages = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);
             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);


             foreach ($obj_arr as $obj)
             {
                $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);
              $vehicle_id =get_vehicle_id($connection_crm,$obj);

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
              $body = get_daywise_mileage($connection_tracking,$vehicle_id ,$st,$et,$dates);
              
              $distance_total += $distance;
              $distance = round($distance,2);
              $fuel_burn = round(($distance/$fuel_avg),2);
              $fuel_burn_total += $fuel_burn;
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
              $report .= $body;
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
else if ($type == 'basic_mileage_ALLMED1')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
  {
    $obj_arr = [$_GET['objectids']];
    $vehicle_id_arr = [$_GET['vehicleid']];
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
        WHERE A.[FleetId] = 264 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='basic_mileage.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->createSheet();
  // $objPHPExcel->setActiveSheetIndex($count);
  
  $objPHPExcel->getActiveSheet()->setTitle("Report"); 
  $objPHPExcel->getActiveSheet()->getStyle("A4:AA4")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',"Report For");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',"Total Vehicle");
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',$s[0]);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',count($vehicle_id_arr));
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  '24 HRS Consumption');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('J3',  '12 HRS Consumption (08:00 AM - 08:00 PM)');
  $objPHPExcel->getActiveSheet()->getStyle('E3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle('J3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('E3:I3');
  
  $objPHPExcel->getActiveSheet()->mergeCells('J3:N3');
  $objPHPExcel->getActiveSheet()->getStyle('E3:I3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle('J3:N3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Vehicle No');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', 'Make');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Model');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  'User Name');

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'First Ignition ON');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4',  'Last Ignition OFF');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('G4',  'Mileage');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('H4',  'Fuel Burned');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('I4',  'Fuel Cost');



  $objPHPExcel->getActiveSheet()->setCellValueExplicit('J4',  'First Ignition ON');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('K4',  'Last Ignition OFF');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L4',  'Mileage');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('M4',  'Fuel Burned');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('N4',  'Fuel Cost');



  $objPHPExcel->getActiveSheet()->setCellValueExplicit('O4',  'Max Speed');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('P4',  'Avg Speed');

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q4',  'Idle Duration');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('R4',  'Driving Duration');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('S4',  'Engine Running Duration');




  $objPHPExcel->getActiveSheet()->setCellValueExplicit('T4',  'Harsh Brake');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('U4',  'Harsh Acceleration');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('V4',  'Seatbelt prompt');

  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



  $objPHPExcel->getActiveSheet()->getStyle("A4:V4")->applyFromArray($styleArray);
  $objPHPExcel->getActiveSheet()->getStyle("E3:I3")->applyFromArray($styleArray);
  $objPHPExcel->getActiveSheet()->getStyle("J3:N3")->applyFromArray($styleArray);
  $data_count=5;

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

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

    $body = get_Track_Master($connection_tracking,$vehicle_id ,$st,$et,$dates);
    if(count($body)>0){

      
      for($i=0;$i<count($body);$i++){

        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count,  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $details['FatherName']);

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $body[$i]["Startignition24hr"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  $body[$i]["Lastignition24hr"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  floatval($body[$i]["mileags24hrs"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  floatval($body[$i]["fuelburned24hrs"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$data_count,  floatval($body[$i]["fuelcost24hrs"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$data_count,  $body[$i]["Startignition12hr"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$data_count,  $body[$i]["Lastignition12hr"]);


        $mileageValue = is_numeric($body[$i]["mileags12hrs"]) ? floatval($body[$i]["mileags12hrs"]) : 0.0;
        $fuelBurnedValue = is_numeric($body[$i]["fuelburned12hrs"]) ? floatval($body[$i]["fuelburned12hrs"]) : 0.0;
        $fuelCostValue = is_numeric($body[$i]["fuelcost12hrs"]) ? floatval($body[$i]["fuelcost12hrs"]) : 0.0;
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$data_count, $mileageValue,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$data_count, $fuelBurnedValue,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$data_count, $fuelCostValue,PHPExcel_Cell_DataType::TYPE_NUMERIC);


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$data_count,  intval($body[$i]["maxspeed24hr"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('P'.$data_count,  intval($body[$i]["Avgspeeds24hrs"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$data_count,  $body[$i]["Totalidling24hrs"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$data_count,  $body[$i]["Movduration24hrs"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('S'.$data_count,  $body[$i]["Engineduration24hrs"]);



        $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$data_count,  intval($body[$i]["HarshBrake"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$data_count,  intval($body[$i]["HarshAccel"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$data_count,  intval($body[$i]["seatbelt"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);

        
        $data_count+=1;
      }
    }
    else{
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count,  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $details['FatherName']);

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('P'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('S'.$data_count,  0);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $data_count+=1;
    }

  }
  $objPHPExcel->removeSheetByIndex(1);
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  // $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Track Master Report.xlsx';

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'. $filename .'"');
  header('Cache-Control: max-age=0');

  // Save the Excel file directly to the browser
  $objWriter->save('php://output');
  // Terminate the script to prevent any additional output
  exit;
}

else if ($type == 'basic_mileage_ALLMED2')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
  {
    // $obj_arr = [$_GET['objectids']];
    $objectids = filter($_GET['objectids']);
    $obj_arr = explode(",", $objectids);

    $vehicleids = filter($_GET['vehicleid']);
    $vehicle_id_arr = explode(",", $vehicleids);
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
        WHERE A.[FleetId] = 264 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='basic_mileage.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->createSheet();
  // $objPHPExcel->setActiveSheetIndex($count);
  
  $objPHPExcel->getActiveSheet()->setTitle("Report"); 
  $objPHPExcel->getActiveSheet()->getStyle("A4:AA4")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',"Report For");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',"Total Vehicle");
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',$s[0]." to ".$e[0]);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',count($vehicle_id_arr));
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  '08:00 AM - 08:00 PM');
  $objPHPExcel->getActiveSheet()->getStyle('E3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('E3:G3');
  $objPHPExcel->getActiveSheet()->getStyle('E3:G3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);




  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Vehicle No');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  'Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4', 'Make');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  'Model');

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Mileage');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4',  'Fuel Burned');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('G4',  'Fuel Cost');




  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



  $objPHPExcel->getActiveSheet()->getStyle("A4:G4")->applyFromArray($styleArray);
  $objPHPExcel->getActiveSheet()->getStyle("E3:G3")->applyFromArray($styleArray);
  $data_count=5;

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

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

    $body = get_Track_Master_mileages($connection_tracking,$vehicle_id ,$st,$et,$dates);
    if(count($body)>0){

      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count,  str_replace("?","", utf8_decode($details['FatherName'])));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  floatval($body["distance"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  floatval($body["fuelburned"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  floatval($body["fuelcost"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      
      $data_count+=1;
      
    }
    else{
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count,  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      
      $data_count+=1;
    }

  }
  $objPHPExcel->removeSheetByIndex(1);
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  // $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Track Master Report.xlsx';

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'. $filename .'"');
  header('Cache-Control: max-age=0');

  // Save the Excel file directly to the browser
  $objWriter->save('php://output');
  // Terminate the script to prevent any additional output
  exit;
}

else if ($type == 'basic_mileage_ALLMED3')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
  {
    // $obj_arr = [$_GET['objectids']];
    // $vehicle_id_arr = [$_GET['vehicleid']];
    $objectids = filter($_GET['objectids']);
    $obj_arr = explode(",", $objectids);

    $vehicleids = filter($_GET['vehicleid']);
    $vehicle_id_arr = explode(",", $vehicleids);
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
        WHERE A.[FleetId] = 264 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='basic_mileage.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->createSheet();
  // $objPHPExcel->setActiveSheetIndex($count);
  
  $objPHPExcel->getActiveSheet()->setTitle("Report"); 
  $objPHPExcel->getActiveSheet()->getStyle("A4:AA4")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',"Report For");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',"Total Vehicle");
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',$s[0]." to ".$e[0]);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',count($vehicle_id_arr));
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  '08:00 AM - 08:00 PM');
  $objPHPExcel->getActiveSheet()->getStyle('E3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('E3:G3');
  $objPHPExcel->getActiveSheet()->getStyle('E3:G3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  '24 HRS Consumption');
  $objPHPExcel->getActiveSheet()->getStyle('H3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->mergeCells('H3:J3');
  $objPHPExcel->getActiveSheet()->getStyle('H3:J3')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

  
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Vehicle No');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  'Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4', 'Make');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  'Model');

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Mileage');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4',  'Fuel Burned');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('G4',  'Fuel Cost');

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('H4',  'Mileage');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('I4',  'Fuel Burned');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('J4',  'Fuel Cost');



  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



  $objPHPExcel->getActiveSheet()->getStyle("A4:J4")->applyFromArray($styleArray);
  $objPHPExcel->getActiveSheet()->getStyle("E3:G3")->applyFromArray($styleArray);
  $objPHPExcel->getActiveSheet()->getStyle("H3:J3")->applyFromArray($styleArray);
  $data_count=5;

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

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

    $body = get_Track_Master_mileages24hrs($connection_tracking,$vehicle_id ,$st,$et,$dates);
    if(count($body)>0){

      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count,  str_replace("?","", utf8_decode($details['FatherName'])));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  floatval($body["distance12"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  floatval($body["fuelburned12"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  floatval($body["fuelcost12"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  floatval($body["distance24"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$data_count,  floatval($body["fuelburned24"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$data_count,  floatval($body["fuelcost24"]),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $data_count+=1;
      
    }
    else{
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count,  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
      
      $data_count+=1;
    }

  }
  $objPHPExcel->removeSheetByIndex(1);
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  // $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Track Master Report.xlsx';

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'. $filename .'"');
  header('Cache-Control: max-age=0');

  // Save the Excel file directly to the browser
  $objWriter->save('php://output');
  // Terminate the script to prevent any additional output
  exit;
}

else if ($type == 'basic_mileage_Nuchem')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
  {
    $obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 615 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='basic_mileage.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
 

  
  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



 
  

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

    
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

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
    $body = getCustomReport_Excel($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  'REG #');
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',  $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2',  'Engine #');
    $objPHPExcel->getActiveSheet()->getStyle("C2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D2',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E2',  'Make & Model');
    $objPHPExcel->getActiveSheet()->getStyle("E2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F2',  $details['MAKE']." & ".$details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G2',  'DOI');
    $objPHPExcel->getActiveSheet()->getStyle("G2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H2',  $details['DOI']->format("d-m-Y"));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'User Name');
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $details['FatherName']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Day');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Location');  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Location');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    if ($body == null)
    {
      
    }
    else
    {
      foreach($body as $t => $t_val) {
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

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $t_val['date']->format('j'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $t_val['date']->format('l'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, $t_val['f_location']);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count, $t_val['l_location']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);






      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_Nuchem_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $consolidated = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);
             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);


             $distance_grand_total = 0.0;
             $distance_total = 0.0;
             // $fuel_prices = get_fuel_prices($connection_crm,$st);
             $totalvehiclecount=0;
             foreach ($obj_arr as $obj)
             {
              $distance_total = 0.0;
              $max_speeds = array();
              $avg_speeds = array();
              $details = getVehicleDetails($connection_crm,$obj);
              $vehicle_id =get_vehicle_id($connection_crm,$obj);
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

              if($distance_total <=0.0)
              {
                continue;
              }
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
      $objectIds = filter($_GET['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_GET['st']);
      $et = filter($_GET['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      $dur = filter($_GET['dur']);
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
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        Transporter Name # <strong>'.str_replace("?","", utf8_decode($details['CN'])).'</strong
        ><br/><br/><span class="model1">Color: <strong>'.$details['COLOR'].'</strong></span>
        </span>
      </div>
      </div>
      ';
        $body = get_continous_driving_report($connection_tracking,$obj,$st,$et,$dur,$vehicle_id,$dates);
        // $body = get_continous_driving_report($connection_tracking,"",$st,$et,0,276073,$dates);
        if($distance_total <=0.0)
        {
          continue;
        }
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
      $objectIds = filter($_GET['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_GET['st']);
      $et = filter($_GET['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_GET['dur']);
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
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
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
        Transporter Name # <strong>'.str_replace("?","", utf8_decode($details['CN'])).'</strong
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
      $objectIds = filter($_GET['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_GET['st']);
      $et = filter($_GET['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_GET['dur']);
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
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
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
        Transporter Name # <strong>'.str_replace("?","", utf8_decode($details['CN'])).'</strong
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
else if ($type == 'continuous_running_ign')
{
  try
  { $cont_driv = array();
    $distance_grand_total = 0.0;
      $objectIds = filter($_GET['objectids']);
      $obj_arr = explode(",", $objectIds);
       
      $st = filter($_GET['st']);
      $et = filter($_GET['et']);
      // $st = "2023-02-11 00:00:00";
      // $et = "2023-02-17 23:59:59";
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);

      // $dur = filter($_GET['dur']);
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
      foreach ($obj_arr as $obj)
      {
        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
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
        Transporter Name # <strong>'.str_replace("?","", utf8_decode($details['CN'])).'</strong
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
   $objectIds = filter($_GET['objectids']);
   $obj_arr = explode(",", $objectIds);

    $body =  getCurrentFleetReport($connection_tavl,$connection_crm,$obj_arr);

    $html = '<div class="container">
  <div class="report-container">
  
     <div class="row" style="margin-top:20px;">
        <div class="box">
          <span class="total">
            Total Vehicles<br/><span class="price">'.count($obj_arr).'</span>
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
 $objectIds = filter($_GET['objectids']);
 $obj_arr = explode(",", $objectids);
 
 $st = filter($_GET['st']);
 $et = filter($_GET['et']);
    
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $events = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);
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

              
              $body = getEventsReport($connection_tavl,$obj,$st,$et);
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
        // $objectids = filter($_POST['objectids']);
        // $obj_arr = explode(",", $objectids);

        $result = sqlsrv_query($connection_crm,"
          SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
          INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
          inner join INSTALLATION i on i.V_ID = B.V_ID 
          inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
          LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
          LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
          WHERE A.[FleetId] = 453 AND B.OBJECTID <> 0 ORDER BY VEH_REG");
        $obj_arr = array();
        $vehicle_id_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
          array_push($obj_arr,(string) $row[0]);
          array_push($vehicle_id_arr,(string) $row[11]);
        }
        $movements = array();
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
    
         $s = explode(" ",$st);               
         $e = explode(" ",$et);
   
   
         $dates = getBetweenDates($s[0], $e[0]);
   
         $dates = tablecheck($connection_tracking,$dates);
   
         $top = 5000 * count($dates);
        $grandtotalstop=0;
        //grand total of all cars
        $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
        $granddistance=0; $grandignition=0; $grandoverspeed=0; 
        $granddriving=0; $grandidle=0;
        $vehicle_count=0;
        // $vehicle_id = filter($_POST['vehicle_id']);
        // $vehicle_id_arr = explode(",", $vehicle_id);
   
        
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
        $objectids = filter($_GET['objectids']);
        $obj_arr = explode(",", $objectids);
        $movements = array();
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);
        $total_vehicles=0;
        $grand_total_fuelburned=0.0;
        $grand_total_fuelcost=0.0;
        $grand_total_engine_idle_time=0.0;
        $grand_total_engine_running_time=0.0;
        $grand_total_engine_stop_time=0.0;
        foreach ($obj_arr as $obj) 
        {
          $vehicle_id =get_vehicle_id($connection_crm,$obj);
          $car_records = getFleetSummaryReport($connection_tracking,$st,$et,$obj,$vehicle_id,$dates);


          $report=$car_records['report'];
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

        $objectIds = filter($_GET['objectids']);
        $obj_arr = explode(",", $objectIds);

        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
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
        $body = getGeofenceReport($connection_tavl,$obj,$st,$et);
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

      $objectIds = filter($_GET['objectids']);
      $obj_arr = explode(",", $objectIds);
 
      $st = filter($_GET['st']);
      $et = filter($_GET['et']);

      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);


      $grand_total_idle = 0;
      $grand_total_sev_low = 0;
      $grand_total_sev_med = 0;
      $grand_total_sev_high = 0;
      $vehiclecount_idle=0;
      foreach ($obj_arr as $obj)
      {

        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 270 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
		  $obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			  array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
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
  // echo count($obj_arr);
  // die;
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
    //  echo "test<br>";
    //  var_dump($test);
    //  die;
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
$mpdf->Output('Leader AG Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_FOREIGN_CROP')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 401 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
		  $obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			  array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> FOREIGN CROP </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>FOREIGN CROP Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
    //  echo "test<br>";
    //  var_dump($test);
    //  die;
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
$mpdf->Output('FOREIGN CROP Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_VTRACKINGFFP')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 724 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
		  $obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			  array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> VTRACKINGFFP </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>VTRACKINGFFP Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
    //  echo "test<br>";
    //  var_dump($test);
    //  die;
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
$mpdf->Output('VTRACKINGFFP Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_WAC_TRACK')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 760 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
		  $obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			  array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);


     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> WAC-TRACK </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>WAC-TRACK Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
    //  echo "test<br>";
    //  var_dump($test);
    //  die;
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
$mpdf->Output('WAC-TRACK Report.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}


else if ($type == 'custom_NUCHEM_MASTER')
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



    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 615 AND B.OBJECTID <> 0 ORDER BY VEH_REG

      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> NUCHEM MASTER </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>NUCHEM MASTER Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.$details['FatherName'].'</td>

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

    // echo $html."<br>";
    // die;
    //  $mpdf->WriteHTML($html);
     $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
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
  // echo $html;
  // die;
 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('Track Report NUCHEM MASTER.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_BM_TECHNOLOGY')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 623 AND B.OBJECTID <> 0 ORDER BY VEH_REG
  
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> BM TECHNOLOGY </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>BM TECHNOLOGY Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report BM TECHNOLOGY.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_TOPRAK')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
      WHERE A.[FleetId] = 686 AND B.OBJECTID <> 0 ORDER BY VEH_REG
  
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> TOPRAK</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>TOPRAK Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report TOPRAK.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_EMPIRE_VEHARI')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 657 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> EMPIRE-VEHARI</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>EMPIRE-VEHARI Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report EMPIRE_VEHARI.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}


else if ($type == 'custom_DPO_VEHARI')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 622 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> DPO VEHARI</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>DPO VEHARI Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report DPO VEHARI.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_DPO_RYK')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 788 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> DPO RYK</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>DPO RYK Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report DPO RYK.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}

else if ($type == 'custom_SAC')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 796 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> SAC</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>SAC Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('Track Report SAC.pdf', 'I');
ob_end_flush();

  }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}



else if ($type == 'custom_HSC_MASTER')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 619 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> HSC MASTER </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>HSC MASTER Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
      Driver Name
      </th>
    </tr>
  </thead>

  <tbody>
    <tr>
        <td class="th-1">'.$details['REG'].'</td>
        <td class="th-1">'.$details['ENG'].'</td>
        <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
        
        <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
        <td class="th-1">'.$details['FatherName'].'</td>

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
  // echo $html;
  // die;
 $mpdf->WriteHTML($html);
 ob_clean();
$mpdf->Output('Track Report HSC MASTER.pdf', 'I');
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 162 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
else if ($type == 'custom_elma_ac')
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 167 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
	//var_dump($obj_arr);die;
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
    </p></strong>
            <p class="report" style="padding: 0 0 0 30px;"><strong> ELMA AC </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    <title>ELMA AC Report</title>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
$mpdf->Output('ELMA.pdf', 'I');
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

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
	{
		$obj_arr = [$_GET['objectids']];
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
        WHERE A.[FleetId] = 498 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      ");
		$obj_arr = array();
		  while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
			
			array_push($obj_arr,(string) $row[0]);
			
			
		  }
	}
    
 
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
     $dates = getBetweenDates($s[0], $e[0]);
     $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
        <div class="flex-item-left">
            <img src="./assets/Images/download.png" alt="" width="150" />
        </div>
        <div class="flex-item-center">
    <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
        <td class="th-1">'.str_replace("?","", utf8_decode($details['CN'])).'</td>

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
  $objectids = filter($_GET['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);


  //grand total of all cars
  $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
  $granddistance=0; $grandignition=0; $grandoverspeed=0; 
  $granddriving=0; $grandidle=0;
  foreach ($obj_arr as $obj) 
  {

    $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $details = getVehicleDetails($connection_crm,$obj);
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
  $objectids = filter($_GET['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);

  $grand_total_mileage=0.0;
  $grand_total_fuelburned=0.0;
  $grand_total_fuelcost=0.0;
  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $car_records = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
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
   $objectids = filter($_GET['objectids']);
   $obj_arr = explode(",", $objectids);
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
   foreach ($obj_arr as $obj) 
   {
      
      $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
               Total Engine Running<br/><span class="price" >'.seconds2human($grand_total_engine_running_time).'</span>
               <img src="./assets/images/harsh.png" alt="" class="icon" />
               <div class="empty_space"></div>
             </span>
           </div>
           <div class="box">
             <span class="total">
               Total Engine Idle <br/><span class="price">'.seconds2human($grand_total_engine_idle_time).'</span>
               <img src="./assets/images/total idle.png" alt="" class="icon" />
               <div class="empty_space"></div>
             </span>
           </div>
           <div class="box">
             <span class="total">
               Total Engine Stop <br/><span class="price">'.seconds2human($grand_total_engine_stop_time).'</span>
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
         $mpdf->Output('Fleet Summary Report.pdf', 'I');          
         ob_end_flush();
             
 }
 //catch exception
 catch(Exception $e) 
 {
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);

             $s = explode(" ",$st);               
             $e = explode(" ",$et);
             $dates = getBetweenDates($s[0], $e[0]);
     


             $distance_total = 0.0;
             $fuel_burn_total = 0.0;
             $fuel_cost_total = 0.0;
             $fuel_prices = get_fuel_prices($connection_crm,$st);
             foreach ($obj_arr as $obj) {
              $distance = 0.0;
              $fuel_burn = 0.0;
              $fuel_cost = 0.0;
              $details = getVehicleDetails($connection_crm,$obj);
              $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
  $objectids = filter($_GET['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);



 $grand_total_duration=0.0;
 $grand_total_stops=0.0;
  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
    //  $objectids = filter($_POST['objectids']);
    //  $obj_arr = explode(",", $objectids);

    $result = sqlsrv_query($connection_crm,"
      SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
      INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
      inner join INSTALLATION i on i.V_ID = B.V_ID 
      inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
      LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
      LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
      WHERE A.[FleetId] = 453 AND B.OBJECTID <> 0 ORDER BY VEH_REG");
    $obj_arr = array();
    $vehicle_id_arr = array();
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      array_push($obj_arr,(string) $row[0]);
      array_push($vehicle_id_arr,(string) $row[11]);
    }
     $movements = array();
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);


     $dates = getBetweenDates($s[0], $e[0]);
     $dates = tablecheck($connection_tracking,$dates);

    //  var_dump($dates);
    //  die;


     $top = 5000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

      $vehicle_count=0;
      // $vehicle_id = filter($_POST['vehicle_id']);
      // $vehicle_id_arr = explode(",", $vehicle_id);
     foreach ($obj_arr as $obj) 
     {
        $details = getVehicleDetails($connection_crm,$obj);
        //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
          $vehicle_id = $vehicle_id_arr[$vehicle_count];

          // echo $obj;
          // die;

          // echo $vehicle_id;
          // die;
          $vehicle_count+=1;
        //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
          $cr = get_descon_driverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates);
      
          $report="
          <div class='dr-report' style='width:100%'>

          
         
            <div class='left-side' style='display: inline-block;'>
              
              <h2 style='font-size:25px;color:#0065b3;margin-bottom:10px;margin-top:10px;'>".$details['REG']."</h2>
              <div style='width: 30px;height: 5px;left: 165px;top: 100px;background: #bfbfbf;'></div>

              <div style='margin-top:20px'>
                <h3 class='detail-head'>Company</h3>
                <h4 class='detail-body'>Descon Engineering Ltd</h4>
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
     $objectids = filter($_GET['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_GET['st']);
     $et = filter($_GET['et']);
     $s = explode(" ",$st);               
      $e = explode(" ",$et);


      $dates = getBetweenDates($s[0], $e[0]);

      if(count($dates)>15){
        echo "At least less then 15 days data should be fetch";
        die;
      }

      $top = 1000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
       $cr = get_descon_driver_report($connection_tavl,$connection_crm,$obj,$st,$et,$top);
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

        $objectIds = filter($_GET['objectids']);
        $obj_arr = explode(",", $objectIds);

        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             
             // $distance_total = 0.0;
             // $fuel_burn_total = 0.0;
             // $fuel_cost_total = 0.0;
             // $fuel_prices = get_fuel_prices($connection_crm,$st);
             foreach ($obj_arr as $obj) {
              $vehicle_id =get_vehicle_id($connection_crm,$obj);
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
                <p class="transName">'.$details['FNAME'].'</p>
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

              if ($body != "")
              {
                $report .= $body;

                $report .= '</tbody>
                </table>';
  
                array_push($reports,$report);
              }
              else
              {
                continue;
              }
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
    $st = filter($_GET['st']);
             $et = filter($_GET['et']);
       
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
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
                  <p class="transName">'.$details['FNAME'].'</p>
                  <span class="regName">&nbsp;'.$details['REG'].'&nbsp;</span>
                </div>
                <div class="timeIcon"><img src="./assets/Images/timeIcon.png" alt="" /></div>
                  <div class="timePeriodContainer">
                    <div class="timeContainer">
                      <p class="timeFrom">'.date("d-F-Y H:i:s", strtotime($st)).'</p>
                      <p class="timeTo">'.date("d-F-Y H:i:s", strtotime($et)).'</p>
                    </div>
                  </div>
              </div>

           
             ' ;
               
              $body = get_harsh_violation($connection_tavl,$obj,$st,$et);
              $table = '';

              // var_dump($body);
              // die;
              if(count($body['harsh brake']) > 0 && count($body['harsh accel']) >0){
                
                
                if(count($body['harsh brake']) > 0){
                  $report .='
                  <div class="harshdetailsContainer">
                  <div class="harshDetails">
                    <p class="transNameHead">Total Harsh Brake </p>  
                    <p class="transName">'.count($body['harsh brake']).'</p>
                  </div>
                  <div class="harshAccelDetails">
                    <p class="transNameHead">Total Acceleration Brake </p>  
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
                  <p class="transNameHead">Total Acceleration Brake </p>  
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
    $st = filter($_GET['st']);
             $et = filter($_GET['et']);
       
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $movements = array();
             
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
                  <p class="transName">'.$details['FNAME'].'</p>
                  <span class="regName">&nbsp;'.$details['REG'].'&nbsp;</span>
                </div>
                <div class="timeIcon"><img src="./assets/Images/timeIcon.png" alt="" /></div>
                  <div class="timePeriodContainer">
                    <div class="timeContainer">
                      <p class="timeFrom">'.date("d-F-Y H:i:s", strtotime($st)).'</p>
                      <p class="timeTo">'.date("d-F-Y H:i:s", strtotime($et)).'</p>
                    </div>
                  </div>
              </div>

           
             ' ;
               
              $body = get_Seatbelt($connection_tavl,$obj,$st,$et);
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
                    $report .= '<tr><td>'.$seatbelt[$i]["starttime"].'</td><td>'.$seatbelt[$i]["endtime"].'</td><td>'.$seatbelt[$i]["location1"].' </td><td>'.$seatbelt[$i]["location2"].' </td><td>'.$seatbelt[$i]["duration"].' </td></tr>';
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
  $objectids = filter($_GET['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);


  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);


  foreach ($obj_arr as $obj) 
  {
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $details = getVehicleDetails($connection_crm,$obj);
    $car_records = get_stopoverviolation_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
    $report ='
    <div class="row">
      <div class="box2">
        <span class="model">
          Owner Name: '.str_replace("?","", utf8_decode($details['CN'])).' <br/>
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
// $serverName = "192.168.20.253"; 
// $uid = "developer";   
// $pwd = "tavldev123";  
// $databaseName = "tavl2"; 
// $vrn = $_GET['vrn'];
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