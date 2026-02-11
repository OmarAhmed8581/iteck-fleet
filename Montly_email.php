<?php  


include('database.php');
include('func1.php');
ini_set('max_execution_time', '3600');
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
require_once __DIR__ . '/vendor/autoload.php';
include './Classes/PHPExcel.php';
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set("pcre.backtrack_limit", "5000000");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '36000');
ini_set('memory_limit', 2048000000); 
$type = $_GET['type'];
$st = filter($_GET['st']);
$et = filter($_GET['et']);


if ($type == 'custom_leader_ag')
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
else if ($type == 'custom_cls')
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
            WHERE A.[FleetId] = 1210 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> CRYSTAL LIFE SCIENCES </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>CRYSTAL LIFE SCIENCES Report</title>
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
    $mpdf->Output('CRYSTAL LIFE SCIENCES Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_ASC')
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
            WHERE A.[FleetId] = 1222 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Azmuda Seeds Corporation </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Azmuda Seeds Corporation Report</title>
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
    $mpdf->Output('Azmuda Seeds Corporation Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_agri_force')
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
            WHERE A.[FleetId] = 1239 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> AGRI FORCE CHEMICALS </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>AGRI FORCE CHEMICALS Report</title>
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
            <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>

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
    $mpdf->Output('AGRI FORCE CHEMICALS Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_pc_master')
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
            WHERE A.[FleetId] = 1211 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> PC Master </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>PC Master</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        // var_dump($test);
        // die;
        $total_distance = 0;
        $data='';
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
            $f_ign = (new DateTime($t_val['f_ign']))->format('h:i A');
            }
            if ($t_val['l_ign'] == '')
            {
            $l_ign = '';
            }
            else {
            $l_ign = (new DateTime($t_val['l_ign']))->format('h:i A');
            }
            $data .= '<tr>
            <td>'.(new DateTime($t_val['date']))->format('j').'</td>
            <td>'.(new DateTime($t_val['date']))->format('l').'</td>
            <td>'.$f_ign.'</td>
            <td>'.explode(',', $t_val['f_location'])[0].'</td>
            <td>'.$l_ign.'</td>
            <td>'.explode(',', $t_val['l_location'])[0].'</td>
            <td>'.$t_val['dis'].'</td>
           
            <td>'.$t_val['area'].'</td>
            </tr>';
            $total_distance += $t_val['dis'];
        }
        }

        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherName'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        $html .= $data;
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
                </div>
                <pagebreak/>';


    }
    
            $html .= '</body></html>';

    $mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Track Report PC Master.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_lucky')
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
            WHERE A.[FleetId] = 1493 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> LUCKY TEXTILE MILLS LIMITED </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>LUCKY TEXTILE MILLS LIMITED Report</title>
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
            <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>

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
    $mpdf->Output('LUCKY TEXTILE MILLS LIMITED Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_Yaqoob_Group')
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
            WHERE A.[FleetId] = 984 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Yaqoob Group </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Yaqoob Group Report</title>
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
    $mpdf->Output('Yaqoob Group Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_Crop_li')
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
            WHERE A.[FleetId] = 1263 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Crop Li </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title> Crop Li Report</title>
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
    $mpdf->Output('Crop Li Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_sm_group')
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
            WHERE A.[FleetId] = 493 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> SM Group </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>SM Group Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $data1 = getCustomerDetails1($connection_crm,$vehicle_id);
        $username = '';
        if($data1['LNAME']!='-'){
            $username =$data1['LNAME'];
        }
        else{
            $username =$data1['FNAME'];
        }
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

 
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

         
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
            Estimate Fuel burned
        </th>
        <th scope="col" class="th-1">
            Estimate Fuel Cost
        </th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td class="th-1">'.$details['REG'].'</td>
            <td class="th-1">'.$details['ENG'].'</td>
            <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
            
            <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
            <td class="th-1">'.str_replace("?","", utf8_decode($username)).'</td>
            <td class="th-1">'.$total_distance.'</td>
            <td class="th-1">'.round($fuel_burn_total,2).'</td>
            <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
    $mpdf->Output('SM Group Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_abcd')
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
            WHERE A.[FleetId] = 54 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> ABCD </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>ABCD Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $data1 = getCustomerDetails1($connection_crm,$vehicle_id);
        $username = '';
        if($data1['LNAME']!='-'){
            $username =$data1['LNAME'];
        }
        else{
            $username =$data1['FNAME'];
        }
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

 
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

         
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
            Estimate Fuel burned
        </th>
        <th scope="col" class="th-1">
            Estimate Fuel Cost
        </th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td class="th-1">'.$details['REG'].'</td>
            <td class="th-1">'.$details['ENG'].'</td>
            <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
            
            <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
            <td class="th-1">'.str_replace("?","", utf8_decode($username)).'</td>
            <td class="th-1">'.$total_distance.'</td>
            <td class="th-1">'.round($fuel_burn_total,2).'</td>
            <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
    $mpdf->Output('ABCD Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_python')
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
            WHERE A.[FleetId] = 720 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Python  </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Python Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $data1 = getCustomerDetails1($connection_crm,$vehicle_id);
        $username = '';
        if($data1['LNAME']!='-'){
            $username =$data1['LNAME'];
        }
        else{
            $username =$data1['FNAME'];
        }
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

 
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

         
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
            Estimate Fuel burned
        </th>
        <th scope="col" class="th-1">
            Estimate Fuel Cost
        </th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td class="th-1">'.$details['REG'].'</td>
            <td class="th-1">'.$details['ENG'].'</td>
            <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
            
            <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
            <td class="th-1">'.str_replace("?","", utf8_decode($username)).'</td>
            <td class="th-1">'.$total_distance.'</td>
            <td class="th-1">'.round($fuel_burn_total,2).'</td>
            <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
    $mpdf->Output('Python Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_ALKHIDMAT')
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
            WHERE A.[FleetId] = 754 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> ALKHIDMAT </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>ALKHIDMAT Report</title>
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
    $mpdf->Output('ALKHIDMAT Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_Colgate')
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
            WHERE A.[FleetId] = 789 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Colgate </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Colgate Report</title>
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
    $mpdf->Output('Colgate Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_DC')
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
            WHERE A.[FleetId] = 939 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Diamond Crops </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Diamond Crops Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('DC Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_SUNGRO')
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
            WHERE A.[FleetId] = 1006 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Suncrop Group </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Suncrop Group Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('Suncrop Group Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'basic_mileage_Nuchem_short')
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
            WHERE A.[FleetId] = 615 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Nuchem </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Nuchem Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('Nuchem Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_Nishat')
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
            WHERE A.[FleetId] = 950 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Nishat Hotels </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Nishat Hotels Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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


          
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }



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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('Nishat Hotels Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_AL_MURTAZA_MACHINERY')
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
            WHERE A.[FleetId] = 769 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
    // echo count($obj_arr);
    // die;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
    
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

           
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
else if ($type == 'custom_UDPL')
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
            // $obj_arr = [$_GET['objectids']];
            $objectids = filter($_GET['objectids']);
            $obj_arr = explode(",", $objectids);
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
            WHERE A.[FleetId] = 201 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
        // $details = getVehicleDetails($connection_crm,$_GET['objectids']);
        $dates = getBetweenDates($s[0], $e[0]);


        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/Images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
        <p class="report-date" style=" border-bottom: 1px solid gray;margin-left: -11px;padding: 0 0 10px 30px; font-weight:bold;"> Report For :   <span>'.date("d-F-Y H:i:s", strtotime($st)).' - '.date("d-F-Y H:i:s", strtotime($et)).'</span>
        </p></strong>
                <p class="report" style="padding: 0 0 0 30px;"><strong> UDPL </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>UDPL Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
                // $f_ign = $t_val['f_ign']->format('h:i A');
                $f_ign = date('h:i A', strtotime($t_val['f_ign']));

            }
            if ($t_val['l_ign'] == '')
            {
                $l_ign = '';
            }
            else {
                // $l_ign = $t_val['l_ign']->format('h:i A');
                $l_ign = date('h:i A', strtotime($t_val['l_ign']));

            }
            $data .= '<tr>
<td>'.date('d-M', strtotime($t_val['date'])).'</td>
<td>'.date('l', strtotime($t_val['date'])).'</td>
                <td>'.$f_ign.'</td>
                <td>'.$t_val['dis'].'</td>
                <td>'.$l_ign.'</td>
<td>'.$t_val['area'].'</td>            </tr>';
            $total_distance += $t_val['dis'];
            }
        }

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }
        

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
            </tr>
        </tbody>
        </table>
        <table style="margin-top:5px;">
        <thead>
            <tr>
            <th scope="col" class="th-3">
                Date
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
        $html .= $data;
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
    $mpdf->Output('UDPL Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_WSF')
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
            WHERE A.[FleetId] = 1001 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> WSF </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>WSF Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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
        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('WSF Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_CHANGAN_MASTER')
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
            WHERE A.[FleetId] = 564 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> CHANGAN-MASTER </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>CHANGAN-MASTER Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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
        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;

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
    $mpdf->Output('CHANGAN-MASTER Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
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
    $body = getCustomReport_Excelbulk($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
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
else if ($type == 'custom_UDPL_punjab')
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
        WHERE A.[FleetId] = 1000 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
else if ($type == 'custom_UDPL_sindh')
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
        WHERE A.[FleetId] = 999 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
else if ($type == 'custom_UDPL1')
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
        WHERE B.VEH_REG in ('bpj-875')  ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }
  print_r($vehicle_id_arr);
  die;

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
else if ($type == 'custom_UDPL2')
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
        WHERE A.[FleetId] = 999 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
else if ($type == 'ALLMED_SOLUTIONS_excel')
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
    $objectids = filter($_GET['objectids']);
    $obj_arr = explode(",", $objectids);

    $V_id = filter($_GET['V_id']);
    $vehicle_id_arr = explode(",", $V_id);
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
  $filename = 'Track_Master_ALLMED_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'basic_mileage_Nuchem_pdf'){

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
            WHERE A.[FleetId] = 615 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Nuchem </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Nuchem Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        // var_dump($test);
        // die;
        $total_distance = 0;
        $data='';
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
            $f_ign = (new DateTime($t_val['f_ign']))->format('h:i A');
            }
            if ($t_val['l_ign'] == '')
            {
            $l_ign = '';
            }
            else {
            $l_ign = (new DateTime($t_val['l_ign']))->format('h:i A');
            }
            $data .= '<tr>
            <td>'.(new DateTime($t_val['date']))->format('j').'</td>
            <td>'.(new DateTime($t_val['date']))->format('l').'</td>
            <td>'.$f_ign.'</td>
            <td>'.explode(',', $t_val['f_location'])[0].'</td>
            <td>'.$l_ign.'</td>
            <td>'.explode(',', $t_val['l_location'])[0].'</td>
            <td>'.$t_val['dis'].'</td>
           
            <td>'.$t_val['area'].'</td>
            </tr>';
            $total_distance += $t_val['dis'];
        }
        }

        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherName'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        $html .= $data;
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
                </div>
                <pagebreak/>';


    }
    
            $html .= '</body></html>';

    $mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Track Report Nuchem.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }

}

else if ($type == 'basic_allied'){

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
            WHERE A.[FleetId] = 1609 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Allied International </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Allied International Report</title>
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
        $test = getCustomReport_LeaderAG1($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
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
    $mpdf->Output('Allied International Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }

}
else if ($type == 'UDPL1')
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
    $obj_arr = $_GET['objectids'];
    $obj_arr = explode(",", $obj_arr);
    $vehicle_id_arr = $_GET['vehicle_id']; 
    $vehicle_id_arr = explode(",", $vehicle_id_arr);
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
        WHERE A.[FleetId] = 201 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='UDPL.xls';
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



  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  'REG #');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',  'Mileage');
  $objPHPExcel->getActiveSheet()->getStyle("A2:B2")->getFont()->setBold(true);
  
  $data_count=3;
  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    // $body = getCustomReport_Excel($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    $dis =  get_daywise_mileage1($connection_tracking,$vehicle_id,$st,$et,$dates);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, round($dis,2));
    $data_count+=1;
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_UDPL1_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'United_super_crops')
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
    $obj_arr = $_GET['objectids'];
    $obj_arr = explode(",", $obj_arr);
    $vehicle_id_arr = $_GET['vehicle_id']; 
    $vehicle_id_arr = explode(",", $vehicle_id_arr);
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
        WHERE A.[FleetId] = 863 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='United_super_crops.xls';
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
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $details = getVehicleDetails_V_ID($connection_crm,$vehicle_id);

    
    // var_dump($details);
    // die;
  
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg_VID($connection_crm,$vehicle_id);

    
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
    // var_dump($dates);
    // die;
   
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
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    
    
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_super_crops_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'United_super_crops_short')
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
    $obj_arr = $_GET['objectids'];
    $obj_arr = explode(",", $obj_arr);
    $vehicle_id_arr = $_GET['vehicle_id']; 
    $vehicle_id_arr = explode(",", $vehicle_id_arr);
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
        WHERE A.[FleetId] = 863 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='United_super_crops.xls';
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
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $details = getVehicleDetails_V_ID($connection_crm,$vehicle_id);

    
    // var_dump($details);
    // die;
  
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg_VID($connection_crm,$vehicle_id);

    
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
    // var_dump($dates);
    // die;
    $body = getCustomReport_Excel1($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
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
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_super_crops_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'dib_carpool')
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
    $obj_arr = $_GET['objectids'];
    $obj_arr = explode(",", $obj_arr);
    $vehicle_id_arr = $_GET['vehicle_id']; 
    $vehicle_id_arr = explode(",", $vehicle_id_arr);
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
        WHERE A.[FleetId] = 1234 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='dib_carpool.xls';
  $header1 = [ 'S.No' => 'string',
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


   
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

    // Set vertical alignment to middle for merged cells
    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Consolidated Report");
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'S.No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Vehicle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Fuel consumed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Fuel cost');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Average Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G5',  'Top Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Driver score');
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->applyFromArray($styleArray);

    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);

    $objPHPExcel->getActiveSheet()->getStyle('A5:H5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(20);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

  
    // $columns = range('A', 'H');
    // foreach ($columns as $col) {
    //     $objPHPExcel->getActiveSheet()->getStyle(5)
    //         ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    // }
  $count=1;
  $data_count = 6;

  foreach ($obj_arr as $obj)
  {
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $details = getVehicleDetails_V_ID($connection_crm,$vehicle_id);

    
    // var_dump($details);
    // die;
  
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg_VID($connection_crm,$vehicle_id);

    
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
    // var_dump($fuel_prices);
    // die;
    $body = dib_carpool($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $count,PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $body['distance'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, $body['fuel_consumed'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $body['fuel_amount'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  $body['avg_speed'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $body['topSpeed'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  $body['driverscored'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
   
    $columns = range('A', 'H');
    foreach ($columns as $col) {
        $objPHPExcel->getActiveSheet()->getStyle($col.$data_count)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    }
    $objPHPExcel->getActiveSheet()->getStyle("A".$data_count.":H".$data_count."")->applyFromArray($styleArray);
    $data_count+=1;
    $count+=1;
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'DIB Carpool.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'custom_dpo_bwn')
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
            WHERE A.[FleetId] = 1447 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> District Police Officer - Bhawalnagar </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>District Police Officer - Bhawalnagar Report</title>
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
    $mpdf->Output('District Police Officer - Bhawalnagar Report.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_dpo_bwn_excel')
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
            WHERE A.[FleetId] = 1447 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
        ");
            $obj_arr = array();
            while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
                
                array_push($obj_arr,(string) $row[0]);
                
                
            }
        }
  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='District Police Officer - Bhawalnagar Report.xls';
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
    $vehicle_id =get_vehicle_id($connection_crm,$obj);
        
    
    // var_dump($details);
    // die;
  
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg_VID($connection_crm,$vehicle_id);

    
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
    // var_dump($dates);
    // die;
   
    // $body = getCustomReport_Excel($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    // $start = (date("Y-m-d", strtotime($st)));
    // $end = (date("Y-m-d", strtotime($et)));
    // $ch = curl_init('http://192.168.20.244:999/one_pages_report?vehicle_id='.$vehicle_id.'&start='.$start.'&end='.$end);
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    // $apiResponse = curl_exec($ch);
    // curl_close($ch);

    // $body = json_decode($apiResponse, true);
    $body = getCustomReport_Excel($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);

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
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Last Ignition On (Time)');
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
    }
    else
    {

      foreach($body as $t => $t_val) {
        if ($t_val['f_ign'] == '' || $t_val['f_ign'] == null)
          {
              $f_ign = '';
          }
          else {
              $f_ign = $t_val['f_ign']->format('h:i A');
          }
          if ($t_val['l_ign'] == '' || $t_val['l_ign'] == null)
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count, $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  $t_val['l_location']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'District Police Officer - Bhawalnagar Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'United_DISTRIBUTORS')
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
    $obj_arr = $_GET['objectids'];
    $obj_arr = explode(",", $obj_arr);
    $vehicle_id_arr = $_GET['vehicle_id']; 
    $vehicle_id_arr = explode(",", $vehicle_id_arr);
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
        WHERE B.OBJECTID <> 0 and B.VEH_REG in ('BVV-599', 'BYX-479', 'BPE-558', 'BVV-621', 'BRX-542', 
        'BJX-813', 'BNA-670', 'BXE-867', 'BXE-865', 'LEF-19-2604', 
        'BZH-835', 'BPE-583', 'BBM-042', 'CAC-851', 'CAC-857', 
        'CAC-844', 'BYZ-373', 'BHH-268', 'BHH-279', 'BVV-608', 
        'BZH-836', 'BVT-291', 'BVV-611', 'BXE-871', 'BPE-538', 
        'BPE-607', 'BPE-532', 'BYX-480', 'BNF-057', 'BZH-830', 
        'BHA-505', 'BZH-834', 'BYR-349', 'BXE-890', 'BVV-586', 
        'BZH-819', 'BPE-574', 'BZG-989', 'BHC-223', 'BXE-872', 
        'BVV-596', 'BZN-674', 'BZJ-358', 'BZH-824') ORDER BY VEH_REG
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
  $fname='UNITED DISTRIBUTORS.xls';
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
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_DISTRIBUTORS_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'United_super_crops_arch')
{

    $myServer = "192.168.21.34\SQLSERVER2019";
    $myUser = "dev";
    $myPass = "tavldev123";
    $connectionInfo = array( "UID"=>$myUser, "PWD"=>$myPass);
    $dbhandle = sqlsrv_connect($myServer, $connectionInfo);
    if( $dbhandle ) {
    // echo "Connection established.<br />";
    }else{
        echo "Connection could not be established CRM.<br />";
        die( print_r( sqlsrv_errors(), true));
    }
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
    $vehicle_id_arr = [$_GET['vehicle_id']];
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
        WHERE A.[FleetId] = 863  AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
//   $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='United_super_crops.xls';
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
    $body = getCustomReport_Excel_arch($dbhandle, $obj , $st,$et,$vehicle_id , $dates);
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
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_super_crops_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'colgate_daily')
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
    $vehicle_id_arr = [$_GET['vehicle_id_arr']];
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
        WHERE A.[FleetId] = 789 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='United_super_crops.xls';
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



    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->setTitle(date("d-M", strtotime($s[0]))); 
    $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Colgate");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  "TM DAILY ROUTE REPORT $s[0] ". date("l", strtotime($s[0])));
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(20);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Vehicle No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $data_count=6;
    $total_distance=0;
  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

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
    
    $count+=1;
  
  
    if ($body == '')
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
      }
    
   
      
    }
    $data_count+=1;
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
    $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);

  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_Colgate_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'United_super_crops_daily')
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
        WHERE A.[FleetId] = 863 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='United_super_crops.xls';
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



    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->setTitle(date("d-M", strtotime($s[0]))); 
    $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "UNITED SUPER CROPS");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  "TM DAILY ROUTE REPORT $s[0] ". date("l", strtotime($s[0])));
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(20);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Vehicle No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $data_count=6;
    $total_distance=0;
  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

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
    
    $count+=1;
  
  
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
      }
      $data_count+=1;
   
      
    }
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
    $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);

  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_super_crops_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}

else if ($type == 'UNITED_AGRO_FERT_daily')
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
        WHERE A.[FleetId] = 1466 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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
  $fname='UNITED_AGRO_FERT_daily.xls';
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



    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->setTitle(date("d-M", strtotime($s[0]))); 
    $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "UNITED AGRO FERT");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  "TM DAILY ROUTE REPORT $s[0] ". date("l", strtotime($s[0])));
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setSize(20);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Vehicle No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $data_count=6;
    $total_distance=0;

    // var_dump($obj_arr);
    // die;
  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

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
    
    $count+=1;
  
  
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['FatherNameuser']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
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

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['FatherNameuser']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
      }
      $data_count+=1;
   
      
    }
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
    $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);

  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_UNITED_AGRO_FERT_daily_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}

else if ($type == 'UNITED_AGRO_FERT_monthly')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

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
        WHERE A.[FleetId] = 1466 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  $dates = getBetweenDates($s[0], $e[0]);
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  $fname='UNITED_AGRO_FERT_monthly.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];
 
  $vehicle_count=0;
  $count=0;
  $objPHPExcel = new PHPExcel();
 
  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );
$sheetIndex = 0;

foreach ($dates as $date) {
    $dayStart = $date . " 00:00:00";
    $dayEnd   = $date . " 23:59:59";

    if ($sheetIndex > 0) {
        $objPHPExcel->createSheet(); // only after first sheet
    }
    
    $objPHPExcel->setActiveSheetIndex($sheetIndex);
    $sheet = $objPHPExcel->getActiveSheet();
    $sheet->setTitle(date("d-M-y", strtotime($date)));

    $sheet->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $sheet->setCellValueExplicit('A1',  "UNITED AGRO FERT");
    $sheet->getStyle("A1")->getFont()->setSize(24);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("A1")->getFont()->setBold(true);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle("A1")->getFont()->setBold(true);


    $sheet->setCellValueExplicit('A2',  "TM DAILY ROUTE REPORT $s[0] ". date("l", strtotime($s[0])));
    $sheet->getStyle("A2")->getFont()->setSize(20);
    $sheet->setCellValueExplicit('A5',  'Name');
    $sheet->setCellValueExplicit('B5', 'Vehicle No');
    $sheet->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $sheet->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $sheet->setCellValueExplicit('E5',  'Mileage');
    $sheet->setCellValueExplicit('F5',  'Major Area');
    $sheet->getStyle("A5:F5")->getFont()->setBold(true);
    $sheet->getStyle("A5:F5")->applyFromArray($styleArray);
    $sheet->mergeCells('A1:F1');
    $sheet->mergeCells('A2:F2');

    $data_count=6;
    $total_distance = 0;
    $vehicle_count = 0;

  foreach ($obj_arr as $obj) {
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count++;

        $details = getVehicleDetails($connection_crm, $obj);
        $body = getCustomReport_Excel($connection_tracking, $obj, $dayStart, $dayEnd, $vehicle_id, [$date]);

        if ($body == null) {
            $sheet->setCellValueExplicit("A{$data_count}", $details['FatherNameuser']);
            $sheet->setCellValueExplicit("B{$data_count}", $details['REG']);
            $sheet->setCellValueExplicit("C{$data_count}", '-');
            $sheet->setCellValueExplicit("D{$data_count}", '-');
            $sheet->setCellValueExplicit("E{$data_count}", 0, PHPExcel_Cell_DataType::TYPE_NUMERIC);
            $sheet->setCellValueExplicit("F{$data_count}", '-');
        } else {
            foreach ($body as $t_val) {
                $f_ign = $t_val['f_ign'] ? $t_val['f_ign']->format('h:i A') : '';
                $l_ign = $t_val['l_ign'] ? $t_val['l_ign']->format('h:i A') : '';
                $location = $t_val['f_location'] ?? $t_val['l_location'];

                $sheet->setCellValueExplicit("A{$data_count}", $details['FatherName']);
                $sheet->setCellValueExplicit("B{$data_count}", $details['REG']);
                $sheet->setCellValueExplicit("C{$data_count}", $f_ign);
                $sheet->setCellValueExplicit("D{$data_count}", $l_ign);
                $sheet->setCellValueExplicit("E{$data_count}", $t_val['dis'], PHPExcel_Cell_DataType::TYPE_NUMERIC);
                // $sheet->setCellValueExplicit("F{$data_count}", join(", ", $t_val['area']));
                $sheet->setCellValueExplicit("F{$data_count}", $location);
                $total_distance += $t_val['dis'];
            }
        }
        $data_count++;
    }
    // Totals row
    $sheet->setCellValueExplicit("D{$data_count}", 'Total Distance');
    $sheet->getStyle("D{$data_count}")->getFont()->setBold(true);
    $sheet->setCellValueExplicit("E{$data_count}", $total_distance, PHPExcel_Cell_DataType::TYPE_NUMERIC);

    $sheetIndex++;
}

// Set first sheet active by default
$objPHPExcel->setActiveSheetIndex(0);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$filename = 'Track_Master_UNITED_AGRO_FERT_monthly_Report.xlsx';

ob_end_clean();
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$objWriter->save('php://output');
exit();
}
else if($type == 'customize_geofence_pdf')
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
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
      
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
    
    
        $obj_arr = explode(',', $_GET['objectids']);
        $veh_id_arr = explode(',', $_GET['veh_ids']);
        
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

else if($type == 'customize_geofence'){

    $objPHPExcel = new PHPExcel();
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    $st = filter($_GET['st']);
    $et = filter($_GET['et']);

    $s = explode(" ",$st);               
    $e = explode(" ",$et);

    $obj_arr = explode(',', $_GET['object_ids']);
    $veh_id_arr = explode(',', $_GET['veh_ids']);
    
    $dates = getBetweenDates($s[0], $e[0]);
    $dates = tablecheck($connection_tracking,$dates);
  
    $fname = 'Customized_Geofence.xlsx';
  
    $styleArray = array(
        'borders' => array(
            'outline' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
    );

    foreach ($veh_id_arr as $index => $veh_id) {
        // Create new sheet for each vehicle
        if ($index == 0) {
            $sheet = $objPHPExcel->getActiveSheet();
        } else {
            $sheet = $objPHPExcel->createSheet();
        }
        $obj = $obj_arr[$index];
        // Give sheet a name (vehicle ID or registration number)
        $details = getVehicleDetails($connection_crm,$obj);

        // Report title
        $sheet->mergeCells('A1:K1');
        $sheet->mergeCells('A2:K2');
        $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $sheet->setCellValueExplicit('A1', "Customized Geofence Report");
        $sheet->getStyle("A1")->getFont()->setSize(24)->setBold(true);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getRowDimension('1')->setRowHeight(100);
        $gdImage = ImageCreateFromPng('assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($sheet);

        $sheet->setCellValueExplicit('A3',  'Vehicle');
        $sheet->setCellValueExplicit('C3', 'Make');
        $sheet->setCellValueExplicit('E3',  'Model');
        $sheet->setCellValueExplicit('A4',  'Color');
        $sheet->setCellValueExplicit('C4',  'Engine');
        $sheet->setCellValueExplicit('E4',  'Chassis');
        $sheet->setCellValueExplicit('A5',  'Year');
        $sheet->setCellValueExplicit('C5',  'Report For');
        $sheet->setCellValueExplicit('C5',  'Report For');
        $sheet->getStyle("A3:A10")->getFont()->setBold(true);
        $sheet->getStyle("C3:C10")->getFont()->setBold(true);
        $sheet->getStyle("E3:E10")->getFont()->setBold(true);
        $sheet->getStyle("A10:K10")->getFont()->setBold(true);

        $sheet->setCellValueExplicit('B3',  $details['REG']);
        $sheet->setCellValueExplicit('D3',  $details['MAKE']);
        $sheet->setCellValueExplicit('F3',  $details['MODEL']);
        $sheet->setCellValueExplicit('B4',  $details['COLOR']);
        $sheet->setCellValueExplicit('D4',$details['ENG']);
        $sheet->setCellValueExplicit('F4', $details['CHS']);
        $sheet->setCellValueExplicit('B5',  $details['YEAR']);
        $sheet->setCellValueExplicit('D5',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
        $sheet->mergeCells('A6:F6');


        $sheet->setCellValueExplicit('A10', 'Zone Name');
        $sheet->setCellValueExplicit('B10', 'Entry Time');
        $sheet->setCellValueExplicit('C10', 'Entry Location');
        $sheet->setCellValueExplicit('D10', 'Exit Time');
        $sheet->setCellValueExplicit('E10', 'Exit Location');
        $sheet->setCellValueExplicit('F10', 'Fence-In Duration');
        $sheet->setCellValueExplicit('G10', 'Idle Duration');
        $sheet->setCellValueExplicit('H10', 'Driving Duration');
        $sheet->setCellValueExplicit('I10', 'Engine Duration');
        $sheet->setCellValueExplicit('J10', 'Distance');

        $sheet->getStyle("A10:J10")->getFont()->setBold(true);
        $sheet->getStyle("A10:J10")->applyFromArray($styleArray);

        $entered_count = 0;
        $exit_count = 0;
        $data_count = 11; // start after header

        // Query per vehicle
        $data_query = "SELECT 
                          [MessageText],
                          [ZoneName],
                          [GpsTime],
                          [Speed],
                          [Number],[X],[Y]
                       FROM [Tracking].[dbo].[CustomizeZoneAlert] 
                       WHERE [VehicleId] = ? and  [GpsTime] >= ? and [GpsTime] <= ?";
        $data_params = array($veh_id,$st,$et);
        $data = sqlsrv_query($connection_tracking, $data_query, $data_params);

        while ($data && $data_row = sqlsrv_fetch_array($data, SQLSRV_FETCH_ASSOC)) {
           
            $MessageText = $data_row['MessageText'];
            $ZoneName    = $data_row['ZoneName'];
            $GpsTime     = $data_row['GpsTime']->format('Y-m-d H:i:s');
            $Speed       = $data_row['Speed'];
            $Reg         = $data_row['Number'];

            if (strpos($MessageText, 'entered') !== false) {
                $entered_count++;
                $entry_time = $GpsTime;
                $entry_time_object =  $data_row['GpsTime'];

                // Add row
                $sheet->setCellValueExplicit("A{$data_count}", $ZoneName);
                $sheet->setCellValueExplicit("B{$data_count}", $GpsTime);
                $sheet->setCellValueExplicit("C{$data_count}", getGeocodedLocation($data_row['Y'],$data_row['X']));
                $sheet->setCellValueExplicit("D{$data_count}", '-');
                $sheet->setCellValueExplicit("E{$data_count}", '-');
                $sheet->setCellValueExplicit("F{$data_count}", '-');
                $sheet->setCellValueExplicit("G{$data_count}", '-');
                $sheet->setCellValueExplicit("H{$data_count}", '-');
                $sheet->setCellValueExplicit("I{$data_count}", '-');
                $sheet->setCellValueExplicit("J{$data_count}", '-');
              
            

            

            
            } else {
                $exit_count++;
             
                $result = getCompiledDataBwTimestrack($connection_tracking,$entry_time,$GpsTime,$veh_id);

                $sheet->setCellValueExplicit("D{$data_count}", $GpsTime);
                $sheet->setCellValueExplicit("E{$data_count}", getGeocodedLocation($data_row['Y'],$data_row['X']));
                $sheet->setCellValueExplicit("F{$data_count}", seconds2human(getDatetimeDifference($entry_time_object,$data_row['GpsTime'])));
                $sheet->setCellValueExplicit("G{$data_count}", seconds2human($result['idle_dur']));
                $sheet->setCellValueExplicit("H{$data_count}", seconds2human($result['mov_dur']));
                $sheet->setCellValueExplicit("I{$data_count}", seconds2human($result['eng_dur']));
                $sheet->setCellValueExplicit("J{$data_count}", round($result['dis'],2));
                $data_count++;
            }

            $sheet->getStyle("A{$data_count}:J{$data_count}")->applyFromArray($styleArray);
        }
        
        // Summary row
        $sheet->setCellValueExplicit('A7',  'Total Entered');
        $sheet->setCellValueExplicit('C7',  'Total Exited');
        $sheet->mergeCells('A9:F9');

        $sheet->setCellValueExplicit('B7',  $entered_count);
        $sheet->setCellValueExplicit('D7', $exit_count);
      

        // Auto-size columns
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->setTitle($Reg);
    }

    // Set first sheet active
    $objPHPExcel->setActiveSheetIndex(0);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $filename = 'Customized_Geofence.xlsx';

    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $objWriter->save('php://output');
    exit();
}

else if ($type == 'RYK_mileage_24')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';

  $mileages = array();
  $st = filter($_GET['st']);
  $et = filter($_GET['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
  {
    $obj_arr = [$_GET['objectids']];
  }
  else
  {
      $result = sqlsrv_query($connection_crm,"
        
        SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,
        B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,
        cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] in( 1233 ,1237 ,1292 )AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
      ");
      $obj_arr = array();
      $vehicle_id_arr = array();
      while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
      
        array_push($obj_arr,(string) $row[0]);
        array_push($vehicle_id_arr,(string) $row[11]);
      
      
      }
  }

  // Calculate 24 hours ago from current time
//   $current_time = new DateTime();
//   $twenty_four_hours_ago = $current_time->sub(new DateInterval('P1D'));
//   $dayStart = $twenty_four_hours_ago->format('Y-m-d H:i:s');
//   $dayEnd = $current_time->format('Y-m-d H:i:s');

$dates = getBetweenDates($s[0], $e[0]);
// var_dump($e);
// die;
$dates=tablecheck($connection_tracking,$dates);
  
  $fname='RYK_24HR_Zero_Mileage_Report.xlsx';
  
  $vehicle_count=0;
  $objPHPExcel = new PHPExcel();
 
  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );

  // Create single sheet
  $objPHPExcel->setActiveSheetIndex(0);
  $sheet = $objPHPExcel->getActiveSheet();
  $sheet->setTitle("Zero Mileage Report");

  // Header styling
  $sheet->mergeCells('A1:K1');
  $sheet->mergeCells('A2:K2');
  $sheet->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
  $sheet->setCellValueExplicit('A1',  "Suthra Punjab Portfolio");
  $sheet->getStyle("A1")->getFont()->setSize(24);
  $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $sheet->getStyle("A1")->getFont()->setBold(true);
  $sheet->getColumnDimension('A')->setWidth(20);
  $sheet->getRowDimension('1')->setRowHeight(100);
  $sheet->setCellValueExplicit('A2',  "VEHICLES WITH ZERO MILEAGE - LAST 24 HOURS");
  $sheet->getStyle("A2")->getFont()->setSize(16);
  $sheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $sheet->getStyle("A2")->getFont()->setBold(true);

    $gdImage = ImageCreateFromPng('assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);

    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($sheet);
  // Column headers
  $sheet->setCellValueExplicit('A4',  'Vehicle Number');
  $sheet->setCellValueExplicit('B4', 'Device ID');
  $sheet->setCellValueExplicit('C4',  'Device Name');
  $sheet->setCellValueExplicit('D4',  'Last Reporting Time');
  $sheet->setCellValueExplicit('E4',  'Total Engine Runtime');
  $sheet->setCellValueExplicit('F4',  'Insured By');
  $sheet->setCellValueExplicit('G4',  'Max Speed');
  $sheet->setCellValueExplicit('H4',  'Unit SIMs');

  $sheet->getStyle("A4:H4")->getFont()->setBold(true);
  $sheet->getStyle("A4:H4")->applyFromArray($styleArray);
  
//   // Merge header cells
//   $sheet->mergeCells('A1:H1');
//   $sheet->mergeCells('A2:H2');

  $data_count = 5;
  $zero_mileage_count = 0;

  foreach ($obj_arr as $index => $obj) {
      $vehicle_id = $vehicle_id_arr[$index];
      
      // Check mileage for last 24 hours
      $body = getCustomReport_Excel_for_RYK($connection_tracking, $obj, $st, $et, $vehicle_id,$dates);
      
      $total_mileage = $body['dis'];
      $runtime_formatted = $body['engine_time'];
      $max_speed = $body['max_speed'];
      $totalruntime = $body['engine_seconds'];




      $last_report_query = "SELECT TOP 1 V_ID, Y, X, GpsTime FROM [Tracking].[dbo].[VehicleLastLocation] WITH (NOLOCK) WHERE V_Id = ? ORDER BY GpsTime DESC";
      $last_report_params = array($vehicle_id);
      $last_report_result = sqlsrv_query($connection_tracking, $last_report_query, $last_report_params);
      $last_reporting_time = '-'; // Default value
      if ($last_report_result && $last_report_row = sqlsrv_fetch_array($last_report_result, SQLSRV_FETCH_ASSOC)) {
          if ($last_report_row['GpsTime']) {
              $last_reporting_time = $last_report_row['GpsTime']->format('Y-m-d H:i:s');
          }
      }
      // Create DateTime objects
    $lastTime = new DateTime($last_reporting_time);
    $now = new DateTime();

    $hoursDiff = ($now->getTimestamp() - $lastTime->getTimestamp()) / 3600;
    if ($hoursDiff < 24) {


      // If mileage is 0, get vehicle details and add to report
      if ($total_mileage < 100  && $totalruntime > 0) {
       
          // Get vehicle details using the new query
          $vehicle_details_query = "select Vehicle_id, Vehicle_RegistrationNo, Vehicle_DeviceSerial, Vehicle_Device ,InsuredBy,Vehicle_SIM from ERP_Tracking.dbo.CRMVehiclesDetails_V where Vehicle_id = ?";
          $params = array($vehicle_id);
          $vehicle_result = sqlsrv_query($connection_crm, $vehicle_details_query, $params);
          

          
          if ($vehicle_result && $vehicle_row = sqlsrv_fetch_array($vehicle_result, SQLSRV_FETCH_ASSOC)) {
              $vehicle_number = $vehicle_row['Vehicle_RegistrationNo'];
              $device_id = $vehicle_row['Vehicle_DeviceSerial'];
              $device_name = $vehicle_row['Vehicle_Device'];
              $insured_by = $vehicle_row['InsuredBy'];
              $vehicle_SIM = $vehicle_row['Vehicle_SIM'];
              
              // Try to get last reporting time from tracking data
              // You might need to adjust this query based on your tracking table structure
                // Get last reporting time from vehicle last location

              
              // Add row to Excel
              $sheet->setCellValueExplicit("A{$data_count}", $vehicle_number);
              $sheet->setCellValueExplicit("B{$data_count}", $device_id);
              $sheet->setCellValueExplicit("C{$data_count}", $device_name);
              $sheet->setCellValueExplicit("D{$data_count}", $last_reporting_time);
              $sheet->setCellValueExplicit("E{$data_count}", $runtime_formatted);
              $sheet->setCellValueExplicit("F{$data_count}", $insured_by);
              $sheet->setCellValueExplicit("G{$data_count}", $max_speed);
              $sheet->setCellValueExplicit("H{$data_count}", $vehicle_SIM);              
              // Apply border style to data rows
              $sheet->getStyle("A{$data_count}:H{$data_count}")->applyFromArray($styleArray);
              
              $data_count++;
              $zero_mileage_count++;
          }
      }

    }
  }

  // Add summary row
  $sheet->setCellValueExplicit("A{$data_count}", "Total Vehicles with Zero Mileage: {$zero_mileage_count}");
  $sheet->getStyle("A{$data_count}")->getFont()->setBold(true);
  $sheet->mergeCells("A{$data_count}:H{$data_count}");

  // Auto-size columns
  foreach (range('A', 'H') as $column) {
      $sheet->getColumnDimension($column)->setAutoSize(true);
  }

  // Set first sheet active
  $objPHPExcel->setActiveSheetIndex(0);

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'RYK_Zero_Mileage_Report.xlsx';

  ob_end_clean();
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header("Content-Disposition: attachment;filename=\"$filename\"");
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

           
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
        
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


else if ($type == 'custom_KHALID_INTERNATIONAL')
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> KHALID INTERNATIONAL </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>KHALID INTERNATIONAL Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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


        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
    $mpdf->Output('KHALID INTERNATIONAL Report.pdf', 'I');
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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


        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
        $html .= $data;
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
else if($type == 'International_Waste_Management'){
    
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
            // $obj_arr = [$_GET['objectids']];
            $obj_arr = explode(',', $_GET['objectids']);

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
            WHERE A.[FleetId] = 1533 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
        $dates=tablecheck($connection_tracking,$dates);

        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Daily Activity Report</h4>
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
                <title>Daily Activity Report</title>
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
            <th scope="col" class="border-left bg-primary text-white">
                S#
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
            Vehicle #

            </th>
             <th scope="col" class="border-left bg-primary text-white">
                Geo Fence
    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Entry Date    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Exit Date
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Duration
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Status
            </th>
            </tr>
            </thead>
            <tbody id="data">';

            $count = 1;
            foreach ($obj_arr as $obj)
            {
                $details = getVehicleDetails($connection_crm,$obj);
                $vehicle_id = get_vehicle_id($connection_crm,$obj);
                // echo $vehicle_id;
                // die;
                $body = geofence_report_test($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,1533, $details['REG']);
                // var_dump($body);
                // die;
                $rowNum = 0;
                for($i = 0; $i < count($body); $i++) {

                    // Check if status is not '-'
                    $rowStyle = ($body[$i]['status'] !== '-') ? 'style="background-color: #e0f0ff;"' : '';
                
                    $res .= '<tr ' . $rowStyle . '>
                                <td>' . $count . '</td>
                                <td>' . $details['REG'] . '</td>
                                <td>' . $body[$i]['zone'] . '</td>
                                <td>' . $body[$i]['entry_time'] . '</td>
                                <td>' . $body[$i]['exit_time'] . '</td>
                                <td>' . $body[$i]['duration'] . '</td>
                                <td>' . $body[$i]['status'] . '</td>
                             </tr>';
                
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
        $mpdf->Output('Daily Activity Report.pdf', 'I');
        ob_end_flush();
    }
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if($type == 'polygonEnterCount'){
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
        $fleetid = $_GET['fleetid'];
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);

        

        $dates=tablecheck($connection_tracking,$dates);
        if(isset($objectids) && $objectids != null){
            $objectids = $_GET['objectids'];
            $obj_arr = explode(",", $objectids);
            
            $vehicle_id = filter($_GET['vehicle_id']);
            $vehicle_id_arr = explode(",", $vehicle_id);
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

else if($type == 'procon_summary_report_weekly'){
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
                <h4>Weekly Trip Report</h4>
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
            <title>Weekly Trip Report</title>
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
        $fleetid = $_GET['fleetid'];
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);
        
        
  
        $dates=tablecheck($connection_tracking,$dates);
        // if(isset($objectids) && $objectids != null){
        if(isset($_GET['objectids']) && $_GET['objectids'] !=null){
            $objectids = $_GET['objectids'];
            $obj_arr = explode(",", $objectids);
            
            $vehicle_id = filter($_GET['vehicle_id']);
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
        
        // echo json_encode($vehicle_id_arr);
        $lastDate = end($dates);
        reset($dates);
        $polygonCount = [];
  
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
                    <th>Overtime Distance (km)</th>
                    <th>Overtime Moving Duration</th>
                    <th>Overtime Idle Duration</th>
                    <th>Total Distance (km)</th>
                    <th>Total Moving Duration</th>
                    <th>Total Idle Duration</th>
                    </tr>
                </thead>
                <tbody>
            ");
            foreach ($obj_arr as $idx => $obj) {
                $vehicle_id = $vehicle_id_arr[$idx];
                $vehicleReg = $details[$obj]['REG'];
                $body = polygonEnterCountWeekly($connection_tracking,$connection_crm,$fleetid,$vehicle_id,$dayStart,$dayEnd,[$date]);
                if (isset($body) && is_array($body)) {
                    foreach ($body as $polygonData) {
                        
                        $polygonName = $polygonData['polygon_name'];
                        $count = $polygonData['count'];
                        $distance = $polygonData['distance'];
                        $mov_dur = $polygonData['mov_duration'];
                        $idle_dur = $polygonData['idle_duration'];
                        $overtime_distance = $polygonData['overtime_distance'];
                        $overtime_mov_dur = $polygonData['overtime_mov_dur'];
                        $overtime_idle_dur = $polygonData['overtime_idle_dur'];
                        $total_distance = $distance + $overtime_distance;
                        $total_seconds = hmsToSeconds($mov_dur) + hmsToSeconds($overtime_mov_dur);
                        $total_mov_dur = secondsToHMS($total_seconds);
  
                        $total_seconds_idle = hmsToSeconds($idle_dur) + hmsToSeconds($overtime_idle_dur);
                        $total_idle_dur = secondsToHMS($total_seconds_idle);
  
                        $mpdf->WriteHTML("
                            <tr>
                            <td>{$vehicleReg}</td>
                            <td>Procon engineering</td>
                            <td>{$polygonName}</td>
                            <td>{$count}</td>
                            <td>{$distance}</td>
                            <td>{$mov_dur}</td>
                            <td>{$idle_dur}</td>
                            <td>{$overtime_distance}</td>
                            <td>{$overtime_mov_dur}</td>
                            <td>{$overtime_idle_dur}</td>
                            <td>{$total_distance}</td>
                            <td>{$total_mov_dur}</td>
                            <td>{$total_idle_dur}</td>
                            </tr>
                        ");
                $polygonCount[$polygonName] += $count;
                    }
                } 
            }
            $mpdf->WriteHTML("</tbody></table><br>");
            if ($date !== $lastDate) {
                $mpdf->AddPage();
            }
         
        }
           arsort($polygonCount);
            $summary_report = '
              <table>
                <thead>
                    <tr>
                    <th>Zone Name</th>
                    <th>Total counts</th>
                    </tr>
                </thead>
                <tbody>';
                foreach ($polygonCount as $polygonName => $count) {
                    $summary_report .= '
                    <tr>
                      <td>' . $polygonName . '</td>
                      <td>' . $count . '</td>
                    </tr>';
                }
                $summary_report .= '
                </tbody>
              </table>
            ';
            $mpdf->AddPage();
            $mpdf->WriteHTML("<h3 style='margin-top:20px;'>Summary Trip</h3>");
            $mpdf->WriteHTML($summary_report);
  
        ob_clean(); 
        $mpdf->Output('Weekly Trip Report.pdf', 'I');
        exit;
    }catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
    
  }

else if($type == 'geofencereport_luckytextile'){
    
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
            // $obj_arr = [$_GET['objectids']];
            $obj_arr = explode(',', $_GET['objectids']);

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
            WHERE A.[FleetId] = 1393 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
        $dates=tablecheck($connection_tracking,$dates);

        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Daily Activity Report</h4>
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
                <title>Daily Activity Report</title>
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
            <th scope="col" class="border-left bg-primary text-white">
                S#
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
            Vehicle #

            </th>
             <th scope="col" class="border-left bg-primary text-white">
                Geo Fence
    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Entry Date    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Exit Date
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Duration
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Status
            </th>
            </tr>
            </thead>
            <tbody id="data">';

            $count = 1;
            foreach ($obj_arr as $obj)
            {
                $details = getVehicleDetails($connection_crm,$obj);
                $vehicle_id = get_vehicle_id($connection_crm,$obj);
                // echo $vehicle_id;
                // die;
                $body = geofence_report_test($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,1393, $details['REG']);
                // var_dump($body);
                // die;
                $rowNum = 0;
                for($i = 0; $i < count($body); $i++) {

                    // Check if status is not '-'
                    $rowStyle = ($body[$i]['status'] !== '-') ? 'style="background-color: #e0f0ff;"' : '';
                
                    $res .= '<tr ' . $rowStyle . '>
                                <td>' . $count . '</td>
                                <td>' . $details['REG'] . '</td>
                                <td>' . $body[$i]['zone'] . '</td>
                                <td>' . $body[$i]['entry_time'] . '</td>
                                <td>' . $body[$i]['exit_time'] . '</td>
                                <td>' . $body[$i]['duration'] . '</td>
                                <td>' . $body[$i]['status'] . '</td>
                             </tr>';
                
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
        $mpdf->Output('Daily Activity Report.pdf', 'I');
        ob_end_flush();
    }
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if($type == 'geofencereport_luckytextile1'){
    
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
            // $obj_arr = [$_GET['objectids']];
            $obj_arr = explode(',', $_GET['objectids']);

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
            WHERE A.[FleetId] = 1493 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        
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
        $dates=tablecheck($connection_tracking,$dates);

        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Daily Activity Report</h4>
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
                <title>Daily Activity Report</title>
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
            <th scope="col" class="border-left bg-primary text-white">
                S#
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
            Vehicle #

            </th>
             <th scope="col" class="border-left bg-primary text-white">
               Source Geofence
    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Source Gpstime 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Destiation Geofence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Destiation Gpstime
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Kilometers
            </th>
              <th scope="col" class="border-left bg-primary text-white">
               Source Geofence
    
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Source Gpstime 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Destiation Geofence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Destiation Gpstime
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Kilometers
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Grand Total
            </th>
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
                
             
                $body = geofence_report_test1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,1493, $details['REG']);
                // var_dump($body);
                // die;
                $rowNum = 0;
                for($i = 0; $i < count($body); $i++) {

                    // Check if status is not '-'
                    // $rowStyle = ($body[$i]['status'] !== '-') ? 'style="background-color: #e0f0ff;"' : '';
                
                    $res .= '<tr>
                                <td>' . $count . '</td>
                                <td>' . $details['REG'] . '</td>
                                <td>' . $body[$i]['source_zone_1'] . '</td>
                                <td>' . $body[$i]['source_time_1'] . '</td>
                                <td>' . $body[$i]['dest_zone_1'] . '</td>
                                <td>' . $body[$i]['dest_time_1'] . '</td>
                                <td>' . $body[$i]['km_1'] . '</td>
                                <td>' . $body[$i]['source_zone_2'] . '</td>
                                <td>' . $body[$i]['source_time_2'] . '</td>
                                <td>' . $body[$i]['dest_zone_2'] . '</td>
                                <td>' . $body[$i]['dest_time_2'] . '</td>
                                <td>' . $body[$i]['km_2'] . '</td>
                                <td>' . $body[$i]['total_km'] . '</td>
                             </tr>';
                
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
        $mpdf->Output('Daily Activity Report.pdf', 'I');
        ob_end_flush();
    }
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if($type == 'Lucky_textile_mills_limited'){
    
    ini_set('max_execution_time', '20000');
    try
    {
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

        if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
        {
            // $obj_arr = [$_GET['objectids']];
            $obj_arr = explode(',', $_GET['objectids']);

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
            WHERE  B.OBJECTID <> 0 and B.V_ID = 344863 ORDER BY VEH_REG
        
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
        $dates=tablecheck($connection_tracking,$dates);

        date_default_timezone_set("Asia/Karachi");
        $mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
            <div class="flex-item-left">
                <img src="./assets/images/download.png" alt="" width="150" />
            </div>
            <div class="flex-item-center">
                <p>Report Genenrated On '.date("l, d-F-Y").'</p>
                <h4>Daily Activity Trip Report</h4>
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
                <title>Daily Activity Trip Report</title>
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

            <th scope="col" class="border-left bg-primary text-white">
            Vehicle #

            </th>
             <th scope="col" class="border-left bg-primary text-white">
              Pick up Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
             pick up Time 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Drop Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Drop time
            </th>
           
            <th scope="col" class="border-left bg-primary text-white">
               Distance
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Pickup Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
               Pickup Time
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Drop Location
            </th>
                        <th scope="col" class="border-left bg-primary text-white">
               Drop time
            </th>
             
            <th scope="col" class="border-left bg-primary text-white">
              Distance
            </th>
            <th scope="col" class="border-left bg-primary text-white">
                Grand Total
            </th>
            </tr>
            </thead>
            <tbody id="data">';

            // CHANGE ACCORDING TO NEW LOGIC

            // $count = 1;
            foreach ($obj_arr as $obj)
            {
                
                $details = getVehicleDetails($connection_crm,$obj);
                $vehicle_id = get_vehicle_id($connection_crm,$obj);
            //     // echo $vehicle_id;
            //     // die;
                
             
                $body = lucktextile_Geofence($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,1493, $details['REG']);
                // var_dump($body);
            //     // die;
                $rowNum = 0;
                for($i = 0; $i < count($body); $i++) {

                    // Check if status is not '-'
                    // $rowStyle = ($body[$i]['status'] !== '-') ? 'style="background-color: #e0f0ff;"' : '';
                
                    $res .= '<tr>
                                <td>' . $count . '</td>
                                <td>' . $details['REG'] . '</td>
                                <td>' . $body[$i]['source_zone_1'] . '</td>
                                <td>' . $body[$i]['source_time_1'] . '</td>
                                <td>' . $body[$i]['dest_zone_1'] . '</td>
                                <td>' . $body[$i]['dest_time_1'] . '</td>
                                <td>' . $body[$i]['km_1'] . '</td>
                                <td>' . $body[$i]['source_zone_2'] . '</td>
                                <td>' . $body[$i]['source_time_2'] . '</td>
                                <td>' . $body[$i]['dest_zone_2'] . '</td>
                                <td>' . $body[$i]['dest_time_2'] . '</td>
                                <td>' . $body[$i]['km_2'] . '</td>
                                <td>' . $body[$i]['total_km'] . '</td>
                             </tr>';
                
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
                Total Vehicles <br/><span class="price">N/A</span>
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
else if($type == 'PROCON_ENGINEERING'){
    
    ini_set('max_execution_time', '20000');
    try
    {
        $mpdf = new \Mpdf\Mpdf([
        'format' => 'A3-L',
        'margin_top' => 45,
        'margin_left' => 5,
        'margin_right' => 5,
        'default_font' => 'sans-serif',
        'margin_header' => 0,
        ]);

        if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
        {
            // $obj_arr = [$_GET['objectids']];
            $obj_arr = explode(',', $_GET['objectids']);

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
        
    
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //  echo "test<br>";
        //  var_dump($test);
        //  die;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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




        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }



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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        
          
        $html .= $data;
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
else if ($type == 'rural_daily_report') {
    $objPHPExcel = new PHPExcel();

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
    {
        $obj_arr = [$_GET['objectids']];
    }
    else
    {


            $result = sqlsrv_query($connection_crm,"
        
        SELECT B.OBJECTID,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = 1369 AND B.OBJECTID <> 0 ORDER BY VEH_REG
    
    ");
        $obj_arr = array();
        $vehicle_id_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            
            array_push($obj_arr,(string) $row[0]);
            array_push($vehicle_id_arr,(string) $row[1]);
            
            
        }
    }

    // $objectids = filter($_GET['objectids']);
    // $obj_arr = explode(",", $objectids);

   
    // $vehicle_id_arr = explode(",", $vehicle_id);

    $st = filter($_GET['st']);
    $et = filter($_GET['et']);

    $s = explode(" ", $st);
    $date = $s[0]; // Only one date
    $d1 = explode("-", $date);
    $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

    $final_data = [];

    foreach ($obj_arr as $index => $obj) {
        $vehicle_id = $vehicle_id_arr[$index];
        $details = getVehicleDetails($connection_crm, $obj);
        $vehicle_details[$vehicle_id] = $details;
        $params = [];
        $sub_query = "SELECT [V_Id], [ServerTime], [GpsTime], [Y], [X], [Ignition], [Speed]
                    FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK)
                    WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ?
                    ORDER BY GpsTime ASC";

        $startOfDay = $date . " 00:00:00";
        $endOfDay = $date . " 23:59:59";

        array_push($params, $vehicle_id, $startOfDay, $endOfDay);

        $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
        $first_ignition_found = false;
        $data = [];
        $last_location = null;
        $distance = 0.0;
        $start_lat = 0.0;
        $start_lon = 0.0;
        $end_lat = 0.0;
        $end_lon = 0.0;
        if ($stmt && sqlsrv_execute($stmt)) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $gpsTime = $row['GpsTime'];
               
                // $timeOnly = date('H:i:s', strtotime($gpsTime));
                $timeOnly = is_object($gpsTime) ? $gpsTime->format('H:i:s') : date('H:i:s', strtotime($gpsTime));

                $coordKey = $row['Y'] . ',' . $row['X'];
                $coordinatesToResolve[$coordKey] = ['lat' => $row['Y'], 'lon' => $row['X']];

                if($row['Ignition'] == 1){
                    if($row['Speed']>0){
                        $end_lat = $row['Y'];
                        $end_lon = $row['X'];
                        $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
                        
                        $start_lat = $end_lat;
                        $start_lon = $end_lon;
                    }
                }
                

                // First ignition
                if (!$first_ignition_found && $row['Ignition'] == 1) {
                    $data['first'] = [
                        'time' => $gpsTime,
                        'lat' => $row['Y'],
                        'lon' => $row['X'],
                        'location' => ' '
                    ];
                    $first_ignition_found = true;
                }

                // Time-based slots
                // if ($row['Ignition'] == 1) {
                    if (!isset($data['at9']) && $timeOnly >= "09:00:00" && $timeOnly < "11:00:00") {
                        $data['at9'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at11']) && $timeOnly >= "11:00:00" && $timeOnly < "14:00:00") {
                        $data['at11'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at14']) && $timeOnly >= "14:00:00" && $timeOnly < "17:00:00") {
                        $data['at14'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at17']) && $timeOnly >= "17:00:00") {
                        $data['at17'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                // }

                // Keep updating last
                $last_location = [
                    'time' => $gpsTime,
                    'lat' => $row['Y'],
                    'lon' => $row['X'],
                    'location' => ' '
                    // 'location' => getGeocodedLocation($row['Y'], $row['X']),
                ];
            }
        }
        if ($last_location) {
            $data['last'] = $last_location;
        }

        // Store per vehicle
        $final_data[$vehicle_id] = ['data' => $data, 'distance'=>$distance];
        // print_r($final_data);
        // exit;
    }


    $objPHPExcel->createSheet();

    // Total value

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  'Sr. No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',  'Veicle No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C1',  'Type');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D1',  'Name Of Staff');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E1',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F1',  'Time of Start');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G1',  'Place of Start');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H1',  'Lat/Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I1',  'Interval');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J1',  'PolTime');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K1',  'Location at 09:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L1',  'LatLong at 09:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M1',  'Interval');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1',  'PolTime');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O1',  'Location at 11:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('P1',  'LatLong at 11:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1',  'Interval');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('R1',  'PolTime');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('S1',  'Location at 14:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T1',  'LatLong at 14:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('U1',  'Interval');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V1',  'PolTime');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W1',  'Location at 17:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X1',  'LatLong at 17:00:00');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y1',  'Time of Stop');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z1',  'Location of Stop');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA1',  'Lat/Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB1',  'Total Distance');
    $objPHPExcel->getActiveSheet()->getStyle("A1:AB1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
    $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(40);
    $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(40);
    $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(40);
    $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(40);

    $row = 2;
    $sr = 1;

   $bulkCoordinates = [];

    foreach ($final_data as $vehicle_id =>$vehicle) {
        $points = $vehicle['data']; 
        foreach (['first', 'at9', 'at11', 'at14', 'at17', 'last'] as $key) {
            if (isset($points[$key])) {
                $lat = $points[$key]['lat'];
                $lon = $points[$key]['lon'];

                // Use a unique identifier to map back if needed
                $bulkCoordinates[] = [
                    'lat' => $lat,
                    'lng' => $lon,
                    'vehicle_id' => $vehicle_id,
                    'key' => $key
                ];
            }
        }
    }

    $apiPayload = ['coordinates' => array_map(function ($item) {
        return ['lat' => $item['lat'], 'lng' => $item['lng']];
    }, $bulkCoordinates)];

    $ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiPayload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $apiResponse = curl_exec($ch);
    curl_close($ch);

    $decoded = json_decode($apiResponse, true);

    if (!empty($decoded['locations'])) {
        $locations = $decoded['locations']; // array of location strings in same order

        // Inject locations back into $final_data
        foreach ($bulkCoordinates as $info) {
            // Match exact float format as keys returned by API
            $lat = rtrim(rtrim(number_format($info['lat'], 7, '.', ''), '0'), '.'); 
            $lng = rtrim(rtrim(number_format($info['lng'], 7, '.', ''), '0'), '.');
            $latLonKey = $lat . ',' . $lng;

            if (isset($locations[$latLonKey])) {
                $final_data[$info['vehicle_id']]['data'][$info['key']]['location'] = $locations[$latLonKey];
            } else {
                $final_data[$info['vehicle_id']]['data'][$info['key']]['location'] = 'Not found';
            }
        }


    }

    foreach ($final_data as $vehicle_id => $d) {
        $details = $vehicle_details[$vehicle_id];
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $row, $sr); // Sr No
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $details['REG']); // Vehicle No
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $details['MAKE']); // Type
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $details['FatherNameuser']); // Staff Name
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, date('d-m-y', strtotime($st))); // Date

        // === Start Location ===
        if (isset($d['data']['first'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $row, $d['data']['first']['time']->format('H:i:s')); // Time of Start
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $row, $d['data']['first']['location']); // Place of Start
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $row, $d['data']['first']['lat'] . ',' . $d['data']['first']['lon']); // Lat/Long
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $row, "09:00 AM");
        // === 09:00 ===
        if (isset($d['data']['at9'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('J' . $row, $d['data']['at9']['time']->format('H:i:s'));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('K' . $row, $d['data']['at9']['location']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('L' . $row, $d['data']['at9']['lat'] . ',' . $d['data']['at9']['lon']);
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M' . $row, "11:00 AM");

        // === 11:00 ===
        if (isset($d['data']['at11'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $row, $d['data']['at11']['time']->format('H:i:s'));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('O' . $row, $d['data']['at11']['location']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('P' . $row, $d['data']['at11']['lat'] . ',' . $d['data']['at11']['lon']);
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q' . $row, "02:00 PM");

        // === 14:00 ===
        if (isset($d['data']['at14'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('R' . $row, $d['data']['at14']['time']->format('H:i:s'));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('S' . $row, $d['data']['at14']['location']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('T' . $row, $d['data']['at14']['lat'] . ',' . $d['data']['at14']['lon']);
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('U' . $row, "05:00 PM");

        // === 17:00 ===
        if (isset($d['data']['at17'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('V' . $row, $d['data']['at17']['time']->format('H:i:s'));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('W' . $row, $d['data']['at17']['location']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('X' . $row, $d['data']['at17']['lat'] . ',' . $d['data']['at17']['lon']);
        }

        // === Stop ===
        if (isset($d['data']['last'])) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y' . $row, $d['data']['last']['time']->format('H:i:s')); // Stop time
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z' . $row, $d['data']['last']['location']); // Stop location
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA' . $row, $d['data']['last']['lat'] . ',' . $d['data']['last']['lon']); // Lat/Long
        }

        // AB = Total Distance — optional (leave blank or calculate if available)
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB' . $row, round($d['distance'],2));

        $row++;
        $sr++;
    }
    $locCols = ['G', 'K', 'O', 'S', 'W', 'Z']; 
    $columns = range('A', 'Z');
    foreach ($columns as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(25);
    }
    foreach ($locCols as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(40);
    }
    // For AA and AB
    $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(25);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Daily Report.xlsx';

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
// else if($type == 'rural_monthly_report'){
//     // $objectids = filter($_GET['objectids']);
//     // $obj_arr = explode(",", $objectids);
//     $objPHPExcel = new PHPExcel();

//     if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
//     {
//         $obj_arr = [$_GET['objectids']];
//     }
//     else
//     {


//             $result = sqlsrv_query($connection_crm,"
        
//         SELECT B.OBJECTID,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
//         INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
//         inner join INSTALLATION i on i.V_ID = B.V_ID 
//         inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
//         LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
//         LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
//         WHERE A.[FleetId] = 1369 AND B.OBJECTID <> 0 ORDER BY VEH_REG
    
//     ");
//         $obj_arr = array();
//         $vehicle_id_arr = array();
//         while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            
//             array_push($obj_arr,(string) $row[0]);
//             array_push($vehicle_id_arr,(string) $row[1]);
            
            
//         }
//     }

//     // $vehicle_id = filter($_GET['vehicle_id']);
//     // $vehicle_id_arr = explode(",", $vehicle_id);

//     $st = filter($_GET['st']);
//     $et = filter($_GET['et']);
//     $s = explode(" ",$st);                         
// 	$e = explode(" ",$et);
// 	$dates = getBetweenDates($s[0], $e[0]);

//     $final_data = [];
//     $vehicle_details = [];

//     $bulkCoordinates = [];

//     foreach ($dates as $date) {
//     $d1 = explode("-", $date);
//     $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
//         $st = $date . " 00:00:00";
//         $et = $date . " 23:59:59";
    
//         foreach ($obj_arr as $index => $obj) {
//         $vehicle_id = $vehicle_id_arr[$index];
//         $details = getVehicleDetails($connection_crm, $obj);
//         $vehicle_details[$vehicle_id] = $details;
//         $final_data[$vehicle_id] = getVehicleData($connection_tracking,$vehicle_id,$st);

//     }

//     $objPHPExcel->createSheet();
//     $sheetIndex = $objPHPExcel->getSheetCount() - 1;
//     $objPHPExcel->setActiveSheetIndex($sheetIndex);
//     $objPHPExcel->getActiveSheet()->setTitle($date);


//     // Total value

//     $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  'Sr. No');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',  'Veicle No');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C1',  'Type');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D1',  'Name Of Staff');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('E1',  'Date');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('F1',  'Time of Start');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('G1',  'Place of Start');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('H1',  'Lat/Long');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('I1',  'Interval');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('J1',  'PolTime');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('K1',  'Location at 09:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('L1',  'LatLong at 09:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('M1',  'Interval');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1',  'PolTime');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('O1',  'Location at 11:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('P1',  'LatLong at 11:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1',  'Interval');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('R1',  'PolTime');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('S1',  'Location at 14:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('T1',  'LatLong at 14:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('U1',  'Interval');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('V1',  'PolTime');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('W1',  'Location at 17:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('X1',  'LatLong at 17:00:00');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y1',  'Time of Stop');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z1',  'Location of Stop');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA1',  'Lat/Long');
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB1',  'Total Distance');
//         $objPHPExcel->getActiveSheet()->getStyle("A1:AB1")->getFont()->setBold(true);
//         $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
//         $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(40);
//         $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(40);
//         $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(40);
//         $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(40);

//     $row = 2;
//     $sr = 1;

//    $bulkCoordinates = [];

//     foreach ($final_data as $vehicle_id =>$vehicle) {
//         $points = $vehicle['data']; 
//         foreach (['first', 'at9', 'at11', 'at14', 'at17', 'last'] as $key) {
//             if (isset($points[$key])) {
//                 $lat = $points[$key]['lat'];
//                 $lon = $points[$key]['lon'];

//                 // Use a unique identifier to map back if needed
//                 $bulkCoordinates[] = [
//                     'lat' => $lat,
//                     'lng' => $lon,
//                     'vehicle_id' => $vehicle_id,
//                     'key' => $key
//                 ];
//             }
//         }
//     }

//     $apiPayload = ['coordinates' => array_map(function ($item) {
//         return ['lat' => $item['lat'], 'lng' => $item['lng']];
//     }, $bulkCoordinates)];

//     $ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiPayload));
//     curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
//     $apiResponse = curl_exec($ch);
//     curl_close($ch);

//     $decoded = json_decode($apiResponse, true);

//     if (!empty($decoded['locations'])) {
//         $locations = $decoded['locations']; // array of location strings in same order

//         // Inject locations back into $final_data
//         foreach ($bulkCoordinates as $info) {
//             // Match exact float format as keys returned by API
//             $lat = rtrim(rtrim(number_format($info['lat'], 7, '.', ''), '0'), '.'); 
//             $lng = rtrim(rtrim(number_format($info['lng'], 7, '.', ''), '0'), '.');
//             $latLonKey = $lat . ',' . $lng;

//             if (isset($locations[$latLonKey])) {
//                 $final_data[$info['vehicle_id']]['data'][$info['key']]['location'] = $locations[$latLonKey];
//             } else {
//                 $final_data[$info['vehicle_id']]['data'][$info['key']]['location'] = 'Not found';
//             }
//         }
//     }

//     foreach ($final_data as $vehicle_id => $d) {
//         $details = $vehicle_details[$vehicle_id];
        
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $row, $sr); // Sr No
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $details['REG']); // Vehicle No
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $details['MAKE']); // Type
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $details['CN']); // Staff Name
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, date('d-m-y', strtotime($st))); // Date

//         // === Start Location ===
//         if (isset($d['data']['first'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $row, $d['data']['first']['time']->format('H:i:s')); // Time of Start
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $row, $d['data']['first']['location']); // Place of Start
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $row, $d['data']['first']['lat'] . ',' . $d['data']['first']['lon']); // Lat/Long
//         }

//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $row, "09:00 AM");
//         // === 09:00 ===
//         if (isset($d['data']['at9'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('J' . $row, $d['data']['at9']['time']->format('H:i:s'));
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('K' . $row, $d['data']['at9']['location']);
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('L' . $row, $d['data']['at9']['lat'] . ',' . $d['data']['at9']['lon']);
//         }

//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('M' . $row, "11:00 AM");

//         // === 11:00 ===
//         if (isset($d['data']['at11'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $row, $d['data']['at11']['time']->format('H:i:s'));
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('O' . $row, $d['data']['at11']['location']);
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('P' . $row, $d['data']['at11']['lat'] . ',' . $d['data']['at11']['lon']);
//         }

//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q' . $row, "02:00 PM");

//         // === 14:00 ===
//         if (isset($d['data']['at14'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('R' . $row, $d['data']['at14']['time']->format('H:i:s'));
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('S' . $row, $d['data']['at14']['location']);
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('T' . $row, $d['data']['at14']['lat'] . ',' . $d['data']['at14']['lon']);
//         }

//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('U' . $row, "05:00 PM");

//         // === 17:00 ===
//         if (isset($d['data']['at17'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('V' . $row, $d['data']['at17']['time']->format('H:i:s'));
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('W' . $row, $d['data']['at17']['location']);
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('X' . $row, $d['data']['at17']['lat'] . ',' . $d['data']['at17']['lon']);
//         }

//         // === Stop ===
//         if (isset($d['data']['last'])) {
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y' . $row, $d['data']['last']['time']->format('H:i:s')); // Stop time
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z' . $row, $d['data']['last']['location']); // Stop location
//             $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA' . $row, $d['data']['last']['lat'] . ',' . $d['data']['last']['lon']); // Lat/Long
//         }

//         // AB = Total Distance — optional (leave blank or calculate if available)
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB' . $row, round($d['distance'],2));

//         $row++;
//         $sr++;
//     }
//     $locCols = ['G', 'K', 'O', 'S', 'W', 'Z']; 
//     $columns = range('A', 'Z');
//     foreach ($columns as $col) {
//         $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(25);
//     }
//     foreach ($locCols as $col) {
//         $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(40);
//     }
//     // For AA and AB
//     $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(25);
//     $objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(25);

//     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//     $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//     }
//     $objPHPExcel->removeSheetByIndex(0);

//     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//     ob_end_clean();
//     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//     header('Content-Disposition: attachment;filename="Monthly Rural Report.xlsx"');
//     header('Cache-Control: max-age=0');
//     $objWriter->save('php://output');
//     exit;
// }

if($type == 'rural_monthly_report'){
    $objPHPExcel = new PHPExcel();

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
    {
        $obj_arr = [$_GET['objectids']];
    }
    else
    {
        $result = sqlsrv_query($connection_crm,"        
        SELECT B.OBJECTID,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = 1369 AND B.OBJECTID <> 0 ORDER BY VEH_REG");
        $obj_arr = array();
        $vehicle_id_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            array_push($obj_arr,(string) $row[0]);
            array_push($vehicle_id_arr,(string) $row[1]);
        }
    }

    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $s = explode(" ",$st);                         
	$e = explode(" ",$et);
	$dates = getBetweenDates($s[0], $e[0]);

    $final_data = [];
    $vehicle_details = [];
    $bulkCoordinates = [];

    foreach ($obj_arr as $index => $obj) {
        $vehicle_id = $vehicle_id_arr[$index];
        $details = getVehicleDetails($connection_crm, $obj);
        $vehicle_details[$vehicle_id] = $details;
        foreach ($dates as $date) {
            $d1 = explode("-", $date);
            $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
            $st = $date . " 00:00:00";
            $et = $date . " 23:59:59";
            $final_data[$vehicle_id][$date] = getVehicleData($connection_tracking,$vehicle_id,$st);
        }
    }

    // Collect coordinates for all vehicles
    foreach ($final_data as $vehicle_id =>$vehicle) {
        foreach ($vehicle as $date => $data) {
            $points = $data['data']; 
            foreach (['first', 'at9', 'at11', 'at14', 'at17', 'last'] as $key) {
                if (isset($points[$key])) {
                    if(isset($points[$key]['lat']) && isset($points[$key]['lon'])){
                        $lat = $points[$key]['lat'];
                        $lon = $points[$key]['lon'];

                        // Use a unique identifier to map back if needed
                        $bulkCoordinates[] = [
                            'lat' => $lat,
                            'lng' => $lon,
                            'vehicle_id' => $vehicle_id,
                            'date' => $date,
                            'key' => $key
                        ];
                    }
                }
            }
        }
    }

    $apiPayload = ['coordinates' => array_map(function ($item) {
        return ['lat' => $item['lat'], 'lng' => $item['lng']];
    }, $bulkCoordinates)];

    $ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiPayload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $apiResponse = curl_exec($ch);
    curl_close($ch);

    $decoded = json_decode($apiResponse, true);

    if (!empty($decoded['locations'])) {
        $locations = $decoded['locations']; // array of location strings in same order

        // Inject locations back into $final_data
        foreach ($bulkCoordinates as $info) {
            // Match exact float format as keys returned by API
            $lat = rtrim(rtrim(number_format($info['lat'], 7, '.', ''), '0'), '.'); 
            $lng = rtrim(rtrim(number_format($info['lng'], 7, '.', ''), '0'), '.');
            $latLonKey = $lat . ',' . $lng;

            if (isset($locations[$latLonKey])) {
                $final_data[$info['vehicle_id']][$info['date']]['data'][$info['key']]['location'] = $locations[$latLonKey];
            } else {
                $final_data[$info['vehicle_id']][$info['date']]['data'][$info['key']]['location'] = 'Not found';
            }
        }
    }

    foreach ($final_data as $vehicle_id => $vehicle_data) {
        // Create a new sheet for each vehicle
        $objPHPExcel->createSheet();
        $sheetIndex = $objPHPExcel->getSheetCount() - 1;
        $objPHPExcel->setActiveSheetIndex($sheetIndex);
        
        $details = $vehicle_details[$vehicle_id];
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']);
        
        // Write headers for this vehicle's sheet
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  'Sr. No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',  'Veicle No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C1',  'Type');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D1',  'Name Of Staff');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E1',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F1',  'Time of Start');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G1',  'Place of Start');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H1',  'Lat/Long');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K1',  'Location at 09:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L1',  'LatLong at 09:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O1',  'Location at 11:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('P1',  'LatLong at 11:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('S1',  'Location at 14:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('T1',  'LatLong at 14:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('U1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('V1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('W1',  'Location at 17:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('X1',  'LatLong at 17:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y1',  'Time of Stop');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z1',  'Location of Stop');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA1',  'Lat/Long');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB1',  'Total Distance');
        $objPHPExcel->getActiveSheet()->getStyle("A1:AB1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(40);
        
        // Reset row and sr for each vehicle
        $row = 2;
        $sr = 1;
        
        // Write data for this specific vehicle only
        foreach($vehicle_data as $date => $d){
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $row, $sr); // Sr No
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $details['REG']); // Vehicle No
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $details['MAKE']); // Type
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $details['CN']); // Staff Name
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, $date); // Date

            // === Start Location ===
            if (isset($d['data']['first'])) {
                if(isset($d['data']['first']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $row, $d['data']['first']['time']->format('H:i:s')); // Time of Start
                }
                if(isset($d['data']['first']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $row, $d['data']['first']['location']); // Place of Start
                }
                if(isset($d['data']['first']['lat']) && isset($d['data']['first']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $row, $d['data']['first']['lat'] . ',' . $d['data']['first']['lon']); // Lat/Long
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $row, "09:00 AM");
            // === 09:00 ===
            if (isset($d['data']['at9'])) {
                if(isset($d['data']['at9']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J' . $row, $d['data']['at9']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at9']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K' . $row, $d['data']['at9']['location']);
                }
                if(isset($d['data']['at9']['lat']) && isset($d['data']['at9']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L' . $row, $d['data']['at9']['lat'] . ',' . $d['data']['at9']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('M' . $row, "11:00 AM");

            // === 11:00 ===
            if (isset($d['data']['at11'])) {
                if(isset($d['data']['at11']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $row, $d['data']['at11']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at11']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O' . $row, $d['data']['at11']['location']);
                }
                if(isset($d['data']['at11']['lat']) && isset($d['data']['at11']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('P' . $row, $d['data']['at11']['lat'] . ',' . $d['data']['at11']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q' . $row, "02:00 PM");

            // === 14:00 ===
            if (isset($d['data']['at14'])) {
                if(isset($d['data']['at14']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('R' . $row, $d['data']['at14']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at14']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('S' . $row, $d['data']['at14']['location']);
                }
                if(isset($d['data']['at14']['lat']) && isset($d['data']['at14']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T' . $row, $d['data']['at14']['lat'] . ',' . $d['data']['at14']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('U' . $row, "05:00 PM");

            // === 17:00 ===
            if (isset($d['data']['at17'])) {
                if(isset($d['data']['at17']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V' . $row, $d['data']['at17']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at17']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W' . $row, $d['data']['at17']['location']);
                }
                if(isset($d['data']['at17']['lat']) && isset($d['data']['at17']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X' . $row, $d['data']['at17']['lat'] . ',' . $d['data']['at17']['lon']);
                }
            }

            // === Stop ===
            if (isset($d['data']['last'])) {
                if(isset($d['data']['last']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y' . $row, $d['data']['last']['time']->format('H:i:s')); // Stop time
                }
                if(isset($d['data']['last']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z' . $row, $d['data']['last']['location']); // Stop location
                }
                if(isset($d['data']['last']['lat']) && isset($d['data']['last']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA' . $row, $d['data']['last']['lat'] . ',' . $d['data']['last']['lon']); // Lat/Long
                }
            }

            // AB = Total Distance — optional (leave blank or calculate if available)
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB' . $row, round($d['distance'],2));

            $row++;
            $sr++;
        }
    }

    $locCols = ['G', 'K', 'O', 'S', 'W', 'Z']; 
    $columns = range('A', 'Z');
    foreach ($columns as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(25);
    }
    foreach ($locCols as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(40);
    }
    // For AA and AB
    $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(25);

    
    $objPHPExcel->removeSheetByIndex(0);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Monthly Rural Report.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
    exit;
}

else if ($type == 'KWSC-Fleet') {

    $objPHPExcel = new PHPExcel();

  
    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $s = explode(" ", $st);
    $e = explode(" ", $et);
    $dates = getBetweenDates($s[0], $e[0]);

    for($i=0;$i<count($dates);$i++)
    {
        // var_dump($datas)
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($i);
        $objPHPExcel->getActiveSheet()->setTitle($dates[$i]);
        $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);    
        $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "KWSC-Fleet Management System");
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3','Report for');
        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
        
        
        $objPHPExcel->getActiveSheet()->setCellValue('A6', 'Object');
        $objPHPExcel->getActiveSheet()->setCellValue('B6', 'Period');
        $objPHPExcel->getActiveSheet()->setCellValue('C6', 'Route length');
        $objPHPExcel->getActiveSheet()->setCellValue('D6', 'Move duration');
      
        $objPHPExcel->getActiveSheet()->setCellValue('E6', 'Filled');
        $objPHPExcel->getActiveSheet()->getStyle("A6:E6")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("A6:E6")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    
    
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(20);    
        $objDrawing->setOffsetY(0);
    
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    
    

        $start = urlencode($dates[$i]." 00:00:00");
        $end = urlencode($dates[$i]." 23:59:59"); 
    
    
        $url = "http://137.59.222.107/demo/report_api_test.php?st=$start&et=$end";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $apiResponse = curl_exec($ch);
        if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
        }
        curl_close($ch);
    
        $data = json_decode($apiResponse, true);
       
        $row = 7;
        $distance = $moving = $stolen = $filled = $fuel = 0;
        foreach ($data['data'] as $imei => $summaryList) {
            foreach ($summaryList as $summary) {
                $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $summary['name']); // Object ID
                $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, "$st - $et"); // Period
                $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $summary['distance']); // Route length
                $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $summary['moving time']); // Move duration
                $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $summary['filled']); // Filled
                $objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
                $objPHPExcel->getActiveSheet()->getStyle('B' . $row)->getAlignment()->setWrapText(true);
                $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $distance += $summary['distance']; 
                $moving += durationToSeconds($summary['moving time']);
                $stolen += $summary['stolen'];
                $filled += $summary['filled'];
                $fuel += $summary['Fuel Consumption'];
                $row++;
            }
        }
    
    
        $totalMovingTimeFormatted = secondsToDuration($moving);
    
        $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, "Total"); 
        $objPHPExcel->getActiveSheet()->mergeCells('A' . $row . ':B' . $row);
    
        $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $distance); 
        $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $totalMovingTimeFormatted); 
        $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $filled); 
        $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    
        $objPHPExcel->getActiveSheet()->getStyle("A6:E$row")->applyFromArray([
            'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
        ]);
    
        $columns = range('A', 'E');
        foreach ($columns as $col) {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(20);
    
           
        }
        
    }  
   

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'KWSC-Fleet Management System.xlsx';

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
else if ($type == 'KWSC-Fleet-pumpwise') {

    $pumpColumnMap = [
        'Nazimabad Pump 1.' => 'E',
        'Noor Pump.'     => 'F',
        'PSO petrol pump (Madina)'   => 'G',
        'Roshan Pump.'   => 'H',
    ];


    $objPHPExcel = new PHPExcel();

    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
  
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);


    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "KWSC-Fleet Management System");
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3','Report for');
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
    
    
    $objPHPExcel->getActiveSheet()->setCellValue('A6', 'Object');
    $objPHPExcel->getActiveSheet()->setCellValue('B6', 'Period');
    $objPHPExcel->getActiveSheet()->setCellValue('C6', 'Route length');
    $objPHPExcel->getActiveSheet()->setCellValue('D6', 'Move duration');
    $objPHPExcel->getActiveSheet()->setCellValue('E6', 'NAZMIABAD PUMP 1');
    $objPHPExcel->getActiveSheet()->setCellValue('F6', 'NOOR PUMP');
    $objPHPExcel->getActiveSheet()->setCellValue('G6', 'MADINA PUMP');
    $objPHPExcel->getActiveSheet()->setCellValue('H6', 'ROSHAN PUMP');
    $objPHPExcel->getActiveSheet()->setCellValue('I6', 'TOTAL FILLED');



    // $objPHPExcel->getActiveSheet()->setCellValue('F6', 'Pump Name');
    // $objPHPExcel->getActiveSheet()->setCellValue('G6', 'Pump Filling');


    $objPHPExcel->getActiveSheet()->getStyle("A6:I6")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A6:I6")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(20);    
    $objDrawing->setOffsetY(0);

    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $start = urlencode($st);
    $end = urlencode($et);    

    $url = "http://fms.kwsc.gos.pk/demo/station_fill_report.php?st=$start&et=$end";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $apiResponse = curl_exec($ch);
    if (curl_errno($ch)) {
        echo 'cURL error: ' . curl_error($ch);
    }
    curl_close($ch);

    $data = json_decode($apiResponse, true);

    $pumpTotals = [];

    // initialize all pumps with 0
    foreach ($pumpColumnMap as $pumpName => $col) {
        $pumpTotals[$pumpName] = 0;
    }

   
    $row = 7;
    $distance = $moving = $stolen = $filled = $fuel = 0;
    foreach ($data['data'] as $imei => $summaryList) {
        foreach ($summaryList as $summary) {
            // 1️⃣ Default all pump columns to 0
            foreach ($pumpColumnMap as $col) {
                $objPHPExcel->getActiveSheet()->setCellValue($col . $row, 0);
            }

            if (!empty($summary['pumpFillings']) && is_array($summary['pumpFillings'])) {

                foreach ($summary['pumpFillings'] as $pumpName => $pumpData) {

                    if (isset($pumpColumnMap[$pumpName])) {
                        $col = $pumpColumnMap[$pumpName];

                        $value = round($pumpData['totalFuel'], 2);

                        // write per vehicle
                        $objPHPExcel->getActiveSheet()->setCellValue($col . $row, $value);

                        // ✅ ADD THIS LINE
                        $pumpTotals[$pumpName] += $value;
                    }
                }
            }


            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $summary['name']); // Object ID
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, "$st - $et"); // Period
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $summary['distance']); // Route length
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $summary['moving time']); // Move duration
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $summary['filled']); // Filled
            $objPHPExcel->getActiveSheet()->getRowDimension($row)->setRowHeight(30);
            $objPHPExcel->getActiveSheet()->getStyle('B' . $row)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':E' . $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            $objPHPExcel->getActiveSheet()->getStyle('F' . $row . ':I' . $row)
            ->getAlignment()->setWrapText(true);

            $distance += $summary['distance']; 
            $moving += durationToSeconds($summary['moving time']);
            $stolen += $summary['stolen'];
            $filled += $summary['filled'];
            $fuel += $summary['Fuel Consumption'];
            $row++;
        }
    }


    $totalMovingTimeFormatted = secondsToDuration($moving);

    $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, "Total"); 
    $objPHPExcel->getActiveSheet()->mergeCells('A' . $row . ':B' . $row);

    $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $distance); 
    $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $totalMovingTimeFormatted); 
    $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $filled); 
    // Pump column totals
    foreach ($pumpColumnMap as $pumpName => $col) {
        $objPHPExcel->getActiveSheet()->setCellValue(
            $col . $row,
            round($pumpTotals[$pumpName], 2)
        );
    }
    $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':I' . $row)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':I' . $row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle('A' . $row . ':I' . $row)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->getStyle("A6:I$row")->applyFromArray([
        'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
    ]);

    
    $objPHPExcel->getActiveSheet()->getStyle("A6:I$row")->applyFromArray([
        'borders' => [
            'allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]
        ],
    ]);

    foreach (range('A', 'I') as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(22);
    }

    

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'KWSC-Fleet Management System.xlsx';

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
else if ($type == 'custom_pharmedic')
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
            WHERE A.[FleetId] = 457 AND B.OBJECTID <> 0 ORDER BY VEH_REG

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
                <p class="report" style="padding: 0 0 0 30px;"><strong> PHARMEDIC LABORATORIES </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>PHARMEDIC LABORATORIES Report</title>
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
    $mpdf->Output('Track Report PHARMEDIC LABORATORIES.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_crop_li')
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
            WHERE A.[FleetId] = 1263 AND B.OBJECTID <> 0 ORDER BY VEH_REG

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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Crop-li </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Crop-li Report</title>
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
    $mpdf->Output('Track Report Crop-li.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}
else if ($type == 'custom_Agrica_Chemicals')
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
            WHERE A.[FleetId] = 1298 AND B.OBJECTID <> 0 ORDER BY VEH_REG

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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Agrica Chemicals </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Agrica Chemicals Report</title>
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
    $mpdf->Output('Track Report Agrica Chemicals.pdf', 'I');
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        $html .= $data;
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
        
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

          
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
            Estimate Fuel burned
        </th>
        <th scope="col" class="th-1">
            Estimate Fuel Cost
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
            <td class="th-1">'.$total_distance.'</td>
            <td class="th-1">'.round($fuel_burn_total,2).'</td>
            <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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
        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }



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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;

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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
       
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
                // echo  $t_val['f_ign'];
                // die;
            $f_ign = (new DateTime($t_val['f_ign']))->format('h:i A');
            }
            if ($t_val['l_ign'] == '')
            {
            $l_ign = '';
            }
            else {
            $l_ign =  (new DateTime($t_val['l_ign']))->format('h:i A');
            }
            $data .= '<tr>
            <td>'.(new DateTime($t_val['date']))->format('j').'</td>
            <td>'.(new DateTime($t_val['date']))->format('l').'</td>
            <td>'.$f_ign.'</td>
            <td>'.$t_val['dis'].'</td>
            <td>'.$l_ign.'</td>
            <td>'.$t_val['area'].'</td>
            </tr>';
            $total_distance += $t_val['dis'];
        }
        }

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;    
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
else if ($type == 'custom_DPO_RYK_excel'){

    // echo 'a';
    // die;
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
        WHERE A.[FleetId] = 788 AND B.OBJECTID <> 0 ORDER BY VEH_REG
      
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



 
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

    
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    // $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
    // $fuel_avg=1;
    // $fuel_type='';
    // if($fuel_avg_array["petrol"] != 0)
    // {
    //   $fuel_avg = $fuel_avg_array["petrol"];
    //   $fuel_type='petrol';
    // }
    // else if($fuel_avg_array["cng"]!=0)
    // {
    //   $fuel_avg=$fuel_avg_array["cng"];
    //   $fuel_type='cng';
    // }
    // else
    // {
    //   $fuel_avg = $fuel_avg_array["diesel"];
    //   $fuel_type='diesel';
    // }
    
    $body = getCustomReport_LeaderAG($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);

    // var_dump($body);
    // die;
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
          $f_ign =  (new DateTime($t_val['f_ign']))->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = (new DateTime($t_val['l_ign']))->format('h:i A');
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count,(new DateTime($t_val['date']))->format('j'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, (new DateTime($t_val['date']))->format('l'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, $t_val['f_location']);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count, $t_val['l_location']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  $t_val['area']);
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
  $filename = 'Track_Master_DPO_RYK_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if ($type == 'custom_ALLMED_SOLUTIONS')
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
            $objectids = filter($_GET['objectids']);
            $obj_arr = explode(",", $objectids);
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> ALLMED-SOLUTIONS</strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>ALLMED-SOLUTIONS Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
      
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;    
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
    $mpdf->Output('Track Report ALLMED-SOLUTIONS.pdf', 'I');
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
        
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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


        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
            Estimate Fuel burned
        </th>
        <th scope="col" class="th-1">
            Estimate Fuel Cost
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
            <td class="th-1">'.$total_distance.'</td>
            <td class="th-1">'.round($fuel_burn_total,2).'</td>
            <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        $html .= $data;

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
            WHERE A.[FleetId] = 619 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> HSC Master </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>HSC Master</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        // var_dump($test);
        // die;
        $total_distance = 0;
        $data='';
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
            $f_ign = (new DateTime($t_val['f_ign']))->format('h:i A');
            }
            if ($t_val['l_ign'] == '')
            {
            $l_ign = '';
            }
            else {
            $l_ign = (new DateTime($t_val['l_ign']))->format('h:i A');
            }
            $data .= '<tr>
            <td>'.(new DateTime($t_val['date']))->format('j').'</td>
            <td>'.(new DateTime($t_val['date']))->format('l').'</td>
            <td>'.$f_ign.'</td>
            <td>'.explode(',', $t_val['f_location'])[0].'</td>
            <td>'.$l_ign.'</td>
            <td>'.explode(',', $t_val['l_location'])[0].'</td>
            <td>'.$t_val['dis'].'</td>
           
            <td>'.$t_val['area'].'</td>
            </tr>';
            $total_distance += $t_val['dis'];
        }
        }

        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherName'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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
        $html .= $data;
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
                </div>
                <pagebreak/>';


    }
    
            $html .= '</body></html>';

    $mpdf->WriteHTML($html);
    ob_clean();
    $mpdf->Output('Track Report HSC Master.pdf', 'I');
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
        
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
    <td class="th-1">'.$total_distance.'</td>
                    <td class="th-1">'.round($fuel_burn_total,2).'</td>
                    <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

            $html .= $data; 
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

else if ($type == 'custom_pmu')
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
            WHERE A.[FleetId] = 914 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> PMU </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
        
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
    <td class="th-1">'.$total_distance.'</td>
                    <td class="th-1">'.round($fuel_burn_total,2).'</td>
                    <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

            $html .= $data; 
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
    $mpdf->Output('Track Report PMU.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_hls')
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
            WHERE A.[FleetId] = 1174 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> HERCULES LIFE SCIENCES </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>HERCULES LIFE SCIENCES Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
        
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
    <td class="th-1">'.$total_distance.'</td>
                    <td class="th-1">'.round($fuel_burn_total,2).'</td>
                    <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

            $html .= $data; 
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
    $mpdf->Output('Track Report HERCULES LIFE SCIENCES.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_TCPL')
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
            WHERE A.[FleetId] = 932 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> Time Ceramics Private Limited </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>Time Ceramics Private Limited</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
                $data .= '<tr>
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


        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
        
    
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

            $html .= $data;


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
    $mpdf->Output('Time Ceramics Private Limited.pdf', 'I');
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        //var_dump($details);continue;
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($obj);continue;
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;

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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherNameuser'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;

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
else if ($type == 'custom_zt_track')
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
            WHERE A.[FleetId] = 781 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> ZT-Track </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>ZT-Track Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
            </th>
            </tr>
        </thead>
    
        <tbody>
            <tr>
                <td class="th-1">'.$details['REG'].'</td>
                <td class="th-1">'.$details['ENG'].'</td>
                <td class="th-1">'.$details['MAKE'].'/'.$details['MODEL'].'</td>
                
                <td class="th-1">'.$details['DOI']->format("d-m-Y").'</td>
                <td class="th-1">'.str_replace("?","", utf8_decode($details['FatherName'])).'</td>
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;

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
    $mpdf->Output('Track Report ZT Track.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}


else if ($type == 'custom_DPO_DGK')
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
            WHERE A.[FleetId] = 786 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> DPO-DGK </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>DPO-DGK Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;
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
    $mpdf->Output('Track Report DPO DGK.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_DHA_RYK')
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
            WHERE A.[FleetId] = 800 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> DHA-RYK </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>DHA-RYK Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
     
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
                $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

        // echo $fuel_burn_total;
        // die;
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
                        Estimate Fuel burned
                    </th>
                    <th scope="col" class="th-1">
                        Estimate Fuel Cost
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
                    <td class="th-1">'.$total_distance.'</td>
                    <td class="th-1">'.round($fuel_burn_total,2).'</td>
                    <td class="th-1">'.round($fuel_cost_total,2).'</td>
        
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

        $html .= $data;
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
    $mpdf->Output('Track Report DHA RYK.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}


else if ($type == 'custom_MHN')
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
            WHERE A.[FleetId] = 809 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> MHN </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>MHN Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;   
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
    $mpdf->Output('Track Report MHN.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_MGT')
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
            WHERE A.[FleetId] = 845 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> MGT </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>MGT Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

         
        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                 <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;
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
    $mpdf->Output('Track Report MGT.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_BEAUTYEXPERTS')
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
            WHERE A.[FleetId] = 398 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> BEAUTYEXPERTS </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>BEAUTYEXPERTS Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }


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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;    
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
    $mpdf->Output('Track Report BEAUTYEXPERTS.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_FB_Multan')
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
            WHERE A.[FleetId] = 847 AND B.OBJECTID <> 0 ORDER BY VEH_REG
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
                <p class="report" style="padding: 0 0 0 30px;"><strong> FB Multan </strong><span style="color: #e35614;font-size:19px; "> Report</span></p>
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
        <title>FB Multan Report</title>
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
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
       
        // $mpdf->WriteHTML($html);
        $test = getCustomReport_LeaderAG($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        //var_dump($test);
        $total_distance = 0;
        $data='';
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
            $data .= '<tr>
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

        $fuel_avg = get_fuel_avg($connection_crm,$obj);
        $fuel_burn_total = 0;
        $fuel_cost_total = 0;

        
        if($fuel_avg['petrol']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['petrol']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['diesel']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['diesel']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
            $fuel_cost_total += $fuel_cost;
        }
        if($fuel_avg['cng']!=0)
        {
            $fuel_burn = round(($total_distance/$fuel_avg['cng']),2);
            $fuel_burn_total += $fuel_burn;
            $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
            $fuel_cost_total += $fuel_cost;
        }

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
                Estimate Fuel burned
            </th>
            <th scope="col" class="th-1">
                Estimate Fuel Cost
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
                <td class="th-1">'.$total_distance.'</td>
                <td class="th-1">'.round($fuel_burn_total,2).'</td>
                <td class="th-1">'.round($fuel_cost_total,2).'</td>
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

        $html .= $data;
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
    $mpdf->Output('Track Report FB_Multan.pdf', 'I');
    ob_end_flush();

    }
    //catch exception
    catch(Exception $e) {
        echo 'Message: ' .$e->getMessage();
    }
}

else if ($type == 'custom_kwssip')
{
    $obj_arr = array();
        $result = sqlsrv_query($connection_crm,"
        SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = 780 AND B.OBJECTID <> 0 ORDER BY VEH_REG
    ");
    
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        array_push($obj_arr,(string) $row[0]);  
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
            <p style="border-bottom: 1px solid gray; margin-left: -11px; padding: 0 0 10px 30px;">Report Genenrated On '.date("l, d-F-Y").'</p>
            <p style="margin: 20px 0 0px 25px;color: #f55d42;font-size: 20px;"><strong>Kwssip</strong> Report</p>
        </div>
        <div class="flex-item-right">
            <img src="./assets/images/download 1.png" alt="" width="150" />
        </div>
    </div>');
            
    $html = '
        <!DOCTYPE html>
        <html lang="en">
          <head>  
            <title>Kwssip Report</title>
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

        // $obj_arr = explode(",", $obj_arr);
        $movements = array();
        $st = filter($_GET['st']);
        $et = filter($_GET['et']);
     
        $s = explode(" ",$st);               
        $e = explode(" ",$et);
        $dates = getBetweenDates($s[0], $e[0]);
        $total_vehicles=0;
        $grand_total_mileage=0.0;
        $grand_total_fuelburned=0.0;
        $grand_total_fuelfilling=0.0;
        $grand_total_engine_idle_time=0.0;
        $grand_total_engine_running_time=0.0;
        $grand_total_engine_stop_time=0.0;
        $reports=array();
        foreach ($obj_arr as $obj) 
        {
            $details = getVehicleDetails($connection_crm,$obj);
            $vehicle_id =get_vehicle_id($connection_crm,$obj);
            $calibrationData = get_vehicle_sensor($connection_crm,$vehicle_id);
            $car_records = get_calibrateFuelReading($connection_tracking,$vehicle_id ,$st,$et,$dates,$calibrationData);
            $grand_total_mileage+=$car_records['total distance'];
            $grand_total_fuelburned+=$car_records['total fuel consumed'];
            $grand_total_fuelfilling+=$car_records['total fuel filling'];
            $grand_total_engine_running_time+=$car_records['total driving'];
            $grand_total_engine_idle_time+=$car_records['total idle'];
            $grand_total_engine_stop_time+=$car_records['total stop'];
            $res = '';
            $res .= '<tr><td>'.$details['REG'].'</td><td>'. $details['ENG'].'</td><td>'. $details['CHS'].'</td><td>'.round($car_records['total distance'],2).
            '</td><td>'.seconds2DHMS(round($car_records['total driving'],0)).'</td><td>'.seconds2DHMS(round($car_records['total idle'],0)).'</td><td>'.seconds2DHMS(round($car_records['total stop'],0)).'</td><td>'.round($car_records['total fuel consumed'],2).' ltr</td><td>'.round($car_records['total fuel filling'],2).' ltr</td></tr>';
			
            array_push($reports,$res);
        }

        $html = '
   <div class="container" style="background:red">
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
           </br>
           <div class="box">
             <span class="total">
               Total Fuel Consumed <br/><span class="price">'.round($grand_total_fuelburned,2).' Ltrs</span>
               <img src="./assets/images/fuel.png" alt="" class="icon" />
               <div class="empty_space"></div>
             </span>
           </div>
           
           <div class="box">
           <span class="total">
             Total Fuel Filling <br/><span class="price">'.round($grand_total_fuelfilling,2).' Rs.</span>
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
           Fuel Consumed
          </th>
          <th scope="col">
            Fuel Filling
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
        $mpdf->Output('Kwssip Report.pdf', 'I');          
        ob_end_flush();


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


                $vehicle_count=0;
                $vehicle_id = filter($_GET['vehicle_id']);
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
                        Fuel Cost<br/><span class="price">Rs.'.$fuel_cost_total.'</span>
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
             $objectids = filter($_GET['objectids']);
             $obj_arr = explode(",", $objectids);
             $mileages = array();
             $st = filter($_GET['st']);
             $et = filter($_GET['et']);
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
  
              $vehicle_id = filter($_GET['vehicle_id']);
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
              $body = get_trips($connection_tracking,$vehicle_id ,$st,$et,$dates);
              
              $distance_total += round($body['total distance'],1);
              $idle_total += round($body['total idle'],1);
              $stop_total += round($body['total stop'],1);
              $driving_total += round($body['total driving'],1);
  
              if (isset($body['total trips date']) && is_array($body['total trips date'])) {
                foreach ($body['total trips date'] as $key => $value) {
                    if (isset($total_grand[$key])) {
                        $total_grand[$key] += $value;
                    } else {
                        $total_grand[$key] = $value;
                    }
                }
              } else {
                  // Handle the case when 'total trips date' is not found or is not an array
                  // Example: initialize $total_grand to an empty array or handle the error
                  $total_grand = [];
              }
  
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
              $report .= $body['res1'];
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
  
  
      $html = '
      <p style="font-size:15px;font-weight:bold;margin-top:10px;margin-bottom:10px">
        Trips Grands Summary (All Vehicle)
          </p>
    
      <table>
      <thead>
        <tr>
        <th scope="col">
          Date
        </th>
        <th scope="col">
          Trips Count
        </th>
        
        </tr>
      </thead>
        <tbody id="data">
      ';
      
      foreach ($total_grand as $key => $value) {
       if($value>0){
        $html .= '<tr><td>'.$key.'</td><td>'. $value.'</td></tr>';	
       }
      }
  
      $html .= "</tbody></table>";
  
  
  
  
      $mpdf->WriteHTML($html);
  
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

  else if($type == 'rural_monthly_report_archieved'){
    $objPHPExcel = new PHPExcel();

    if (isset($_GET['objectids']) && $_GET['objectids'] != '' )
    {
        $obj_arr = [$_GET['objectids']];
    }
    else
    {
        $result = sqlsrv_query($connection_crm,"        
        SELECT B.OBJECTID,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = 1369 AND B.OBJECTID <> 0 ORDER BY VEH_REG");
        $obj_arr = array();
        $vehicle_id_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            array_push($obj_arr,(string) $row[0]);
            array_push($vehicle_id_arr,(string) $row[1]);
        }
    }

    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $s = explode(" ",$st);                         
	$e = explode(" ",$et);
	$dates = getBetweenDates($s[0], $e[0]);

    $final_data = [];
    $vehicle_details = [];
    $bulkCoordinates = [];

    foreach ($obj_arr as $index => $obj) {
        $vehicle_id = $vehicle_id_arr[$index];
        $details = getVehicleDetails($connection_crm, $obj);
        $vehicle_details[$vehicle_id] = $details;
        foreach ($dates as $date) {
            $d1 = explode("-", $date);
            $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
            $st = $date . " 00:00:00";
            $et = $date . " 23:59:59";
            $final_data[$vehicle_id][$date] = getVehicleDataarch($connection_archive,$vehicle_id,$st);
        }
    }

    // Collect coordinates for all vehicles
    foreach ($final_data as $vehicle_id =>$vehicle) {
        foreach ($vehicle as $date => $data) {
            $points = $data['data']; 
            foreach (['first', 'at9', 'at11', 'at14', 'at17', 'last'] as $key) {
                if (isset($points[$key])) {
                    if(isset($points[$key]['lat']) && isset($points[$key]['lon'])){
                        $lat = $points[$key]['lat'];
                        $lon = $points[$key]['lon'];

                        // Use a unique identifier to map back if needed
                        $bulkCoordinates[] = [
                            'lat' => $lat,
                            'lng' => $lon,
                            'vehicle_id' => $vehicle_id,
                            'date' => $date,
                            'key' => $key
                        ];
                    }
                }
            }
        }
    }

    $apiPayload = ['coordinates' => array_map(function ($item) {
        return ['lat' => $item['lat'], 'lng' => $item['lng']];
    }, $bulkCoordinates)];

    $ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($apiPayload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $apiResponse = curl_exec($ch);
    curl_close($ch);

    $decoded = json_decode($apiResponse, true);

    if (!empty($decoded['locations'])) {
        $locations = $decoded['locations']; // array of location strings in same order

        // Inject locations back into $final_data
        foreach ($bulkCoordinates as $info) {
            // Match exact float format as keys returned by API
            $lat = rtrim(rtrim(number_format($info['lat'], 7, '.', ''), '0'), '.'); 
            $lng = rtrim(rtrim(number_format($info['lng'], 7, '.', ''), '0'), '.');
            $latLonKey = $lat . ',' . $lng;

            if (isset($locations[$latLonKey])) {
                $final_data[$info['vehicle_id']][$info['date']]['data'][$info['key']]['location'] = $locations[$latLonKey];
            } else {
                $final_data[$info['vehicle_id']][$info['date']]['data'][$info['key']]['location'] = 'Not found';
            }
        }
    }

    foreach ($final_data as $vehicle_id => $vehicle_data) {
        // Create a new sheet for each vehicle
        $objPHPExcel->createSheet();
        $sheetIndex = $objPHPExcel->getSheetCount() - 1;
        $objPHPExcel->setActiveSheetIndex($sheetIndex);
        
        $details = $vehicle_details[$vehicle_id];
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']);
        
        // Write headers for this vehicle's sheet
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  'Sr. No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1',  'Veicle No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C1',  'Type');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D1',  'Name Of Staff');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E1',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F1',  'Time of Start');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G1',  'Place of Start');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H1',  'Lat/Long');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K1',  'Location at 09:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L1',  'LatLong at 09:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O1',  'Location at 11:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('P1',  'LatLong at 11:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('S1',  'Location at 14:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('T1',  'LatLong at 14:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('U1',  'Interval');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('V1',  'PolTime');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('W1',  'Location at 17:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('X1',  'LatLong at 17:00:00');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y1',  'Time of Stop');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z1',  'Location of Stop');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA1',  'Lat/Long');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB1',  'Total Distance');
        $objPHPExcel->getActiveSheet()->getStyle("A1:AB1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(40);
        
        // Reset row and sr for each vehicle
        $row = 2;
        $sr = 1;
        
        // Write data for this specific vehicle only
        foreach($vehicle_data as $date => $d){
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $row, $sr); // Sr No
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $details['REG']); // Vehicle No
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $details['MAKE']); // Type
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $details['CN']); // Staff Name
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, $date); // Date

            // === Start Location ===
            if (isset($d['data']['first'])) {
                if(isset($d['data']['first']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $row, $d['data']['first']['time']->format('H:i:s')); // Time of Start
                }
                if(isset($d['data']['first']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $row, $d['data']['first']['location']); // Place of Start
                }
                if(isset($d['data']['first']['lat']) && isset($d['data']['first']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $row, $d['data']['first']['lat'] . ',' . $d['data']['first']['lon']); // Lat/Long
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $row, "09:00 AM");
            // === 09:00 ===
            if (isset($d['data']['at9'])) {
                if(isset($d['data']['at9']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J' . $row, $d['data']['at9']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at9']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K' . $row, $d['data']['at9']['location']);
                }
                if(isset($d['data']['at9']['lat']) && isset($d['data']['at9']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L' . $row, $d['data']['at9']['lat'] . ',' . $d['data']['at9']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('M' . $row, "11:00 AM");

            // === 11:00 ===
            if (isset($d['data']['at11'])) {
                if(isset($d['data']['at11']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $row, $d['data']['at11']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at11']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O' . $row, $d['data']['at11']['location']);
                }
                if(isset($d['data']['at11']['lat']) && isset($d['data']['at11']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('P' . $row, $d['data']['at11']['lat'] . ',' . $d['data']['at11']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q' . $row, "02:00 PM");

            // === 14:00 ===
            if (isset($d['data']['at14'])) {
                if(isset($d['data']['at14']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('R' . $row, $d['data']['at14']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at14']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('S' . $row, $d['data']['at14']['location']);
                }
                if(isset($d['data']['at14']['lat']) && isset($d['data']['at14']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T' . $row, $d['data']['at14']['lat'] . ',' . $d['data']['at14']['lon']);
                }
            }

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('U' . $row, "05:00 PM");

            // === 17:00 ===
            if (isset($d['data']['at17'])) {
                if(isset($d['data']['at17']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V' . $row, $d['data']['at17']['time']->format('H:i:s'));
                }
                if(isset($d['data']['at17']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W' . $row, $d['data']['at17']['location']);
                }
                if(isset($d['data']['at17']['lat']) && isset($d['data']['at17']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X' . $row, $d['data']['at17']['lat'] . ',' . $d['data']['at17']['lon']);
                }
            }

            // === Stop ===
            if (isset($d['data']['last'])) {
                if(isset($d['data']['last']['time'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Y' . $row, $d['data']['last']['time']->format('H:i:s')); // Stop time
                }
                if(isset($d['data']['last']['location'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z' . $row, $d['data']['last']['location']); // Stop location
                }
                if(isset($d['data']['last']['lat']) && isset($d['data']['last']['lon'])){
                    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA' . $row, $d['data']['last']['lat'] . ',' . $d['data']['last']['lon']); // Lat/Long
                }
            }

            // AB = Total Distance — optional (leave blank or calculate if available)
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB' . $row, round($d['distance'],2));

            $row++;
            $sr++;
        }
    }

    $locCols = ['G', 'K', 'O', 'S', 'W', 'Z']; 
    $columns = range('A', 'Z');
    foreach ($columns as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(25);
    }
    foreach ($locCols as $col) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth(40);
    }
    // For AA and AB
    $objPHPExcel->getActiveSheet()->getColumnDimension('AA')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AB')->setWidth(25);

    
    $objPHPExcel->removeSheetByIndex(0);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Monthly Rural Report.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
    exit;
}

else if($type == 'SummaryAndMovement'){
    
    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);

    $odometersData = [
        "BG-8606"=>97239,
        "BH-3949"=>163616,
        // "BNY-021"=>163616,
        "BNY-021"=>235942,
        "BP-5975"=>14,
        "BP-5979"=>14,
        "BTR-392"=>80043,
        "BTR-523"=>114971,
    ];

    $deptData = [
        "CU-9779"=> "EPC Division",
        "AWK-020"=> "Machinery Sales",
        "SA-7721"=> "Administration",
        "CZ-0179"=> "Rental Gas services - Pool",
        "CW-3219"	=> "Operation and Maintenance",
        "BUQ-090"	=> "Wind Energy EPC",
        "CAR-121"	=> "Rental Diesel-Pool",
        "CW-8590"	=> "Rental Diesel-Pool",
        "CU-1791"	=> "Machinery Sales",
        "ATD-486"	=> "Wind Energy EPC",
        "CZ-1239"	=> "Rental Diesel Ops & Logistics",
        "CW-7546"	=> "Pumps",
        "BTR-523"	=> "Shared Expenses - Admin",
        "CY-7455"	=> "Finance",
        "BNY-021"	=> "Engineering I",
        "CX-6554"	=> "Special Projects",
        "SA-7723"	=> "Special Projects",
        "SB-2959"	=> "EPC Division",
        "CAT-366"	=> "Shared Expenses of OES",
        "CV-3035"	=> "Purchase",
        "CZ-2921"	=> "Sales Administration",
        "BH-3949"	=> "EPC Division",
        "BF-8819"	=> "Nasim sb's Personal Vehicle",
        "JZ-8557"	=> "Lubricants",
        "BG-8606"	=> "Shared Expenses of OES",
        "BNF-340"	=> "Engineering I",
        "CV-1221"	=> "Machinery Sales",
        "CY-7554"	=> "Operation and Maintenance",
        "BPC-717"	=> "Engineering I",
        "CY-7325"	=> "Fire And Security",
        "CAP-507"	=> "Machinery Sales",
        "CAV-577"	=> "Rental Gas services - Pool",
        "CW-3215"	=> "Administration",
        "CU-9801"	=> "Shared Expenses of OES",
        "AQA-985"	=> "BESS",
        "BJQ-716"	=> "Engineering I",
        "CAP-509"	=> "Alternate Energy Division",
        "BTR-522"	=> "Shared Expenses of OES",
        "BNW-810"	=> "Purchase",
        "CBM-836"	=> "Rental Diesel",
        "KY-7566"	=> "Wind Energy EPC",
        "BHL-405"	=> "Operation & Mantanince - Pool",
        "CAQ-670"	=> "Rental Diesel-Pool",
        "CU-5956"	=> "Rental Diesel-Pool",
        "BYU-572"	=> "Wind Energy EPC",
        "CY-9853"	=> "Wind Energy EPC",
        "ATM-490"	=> "Wind Energy EPC",
        "BYG-689"	=> "Wind Energy O&M",
        "CX-2970"	=> "Special Projects",
        "BKD-539"	=> "Rental Gas services -Pool",
        "ACT-766"	=> "Special Projects",
        "AUK-920"	=> "Shared Expenses of OES",
        "CT-5916"	=> "Admin - Pool" ,
        "SA-6347"	=> "Wind Energy EPC",
        "BFK-376"	=> "Rental Diesel-Pool",
        "CBM-834"	=> "Rental Diesel",
        "CU-4279"	=> "Rental Diesel-Pool",
        "SA-7716"	=> "Special Projects",
        "AXQ-920"	=> "Shared Expenses of OES",
        "CBL-611"	=> "Engineering I",

    ];
  
    PHPExcel_Settings::setCacheStorageMethod(
        PHPExcel_CachedObjectStorageFactory::cache_to_discISAM
    );

    $objPHPExcel = new PHPExcel();

    $objPHPExcel->setActiveSheetIndex(0);
    $sheet = $objPHPExcel->getActiveSheet();
    $sheet->setTitle('Summary');

    $result = sqlsrv_query($connection_crm,"
    
    SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = 1613 AND B.OBJECTID <> 0 ORDER BY VEH_REG");

    $obj_arr = array();
    while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        array_push($obj_arr,(string) $row[0]);
    }

    $startTime = date('Y-m-d h:i:s A', strtotime($st));
    $endTime   = date('Y-m-d h:i:s A', strtotime($et));
    $final = $startTime . ' — ' . $endTime;
    $now = date('Y-m-d h:i:s A');

     $styleArray = array(
        'borders' => array(
            'outline' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
    );

    $headerStyle = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => ['rgb' => 'D9D9D9'] // light grey
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN
            ]
        ],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ],
        'font' => [
            'bold' => true
        ]
    ];
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2', 'Date:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2',  $final, PHPExcel_Cell_DataType::TYPE_STRING);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', 'Report:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Movement'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', 'Generated At:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4', $now); 
    

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7', 'Make'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B7', 'Model'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C7', 'Number Plate'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D7', 'Start KM'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E7', 'Total Distance (KM)'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7', 'Current KM'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G7', 'Max. Speed (KPH)'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H7', 'Department'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I7', 'Location'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J7', 'User'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K7', 'Coordinator'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L7', 'HOD'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7', 'Avg. Speed (KPH)'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('G7', 'Moving Duration'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('H7', 'Parked Duration'); 


    $objPHPExcel->getActiveSheet()->getStyle("A7:L7")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:L7")->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->mergeCells('C2:E2');
    $objPHPExcel->getActiveSheet()->getStyle('A7:L7')->applyFromArray($headerStyle);

    $rowCount = 8;
    $summarySheet = $objPHPExcel->getActiveSheet();

    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $customerdetails = get_load_customer_data($connection_crm,$vehicle_id);


        $body = get_vehicle_summary($connection_tracking,$vehicle_id ,$st,$et,$dates);

        // $summarySheet = $objPHPExcel->getSheetByName('Summary');

        $startKms = $odometersData[$details['REG']] ?? 0 ;
        $currentKms = $startKms + $body['total_distance'];

        $summarySheet->setCellValue('A'.$rowCount, $details['MAKE']); 
        $summarySheet->setCellValue('B'.$rowCount, $details['MODEL']); 
        $summarySheet->setCellValue('C'.$rowCount, $details['REG']); 
        $summarySheet->setCellValue('D'.$rowCount, $startKms); 
        $summarySheet->setCellValue('E'.$rowCount, $body['total_distance']); 
        $summarySheet->setCellValue('F'.$rowCount, $currentKms);  
        $summarySheet->setCellValue('G'.$rowCount, $body['max_speed']); 
        $summarySheet->setCellValue('H'.$rowCount, $deptData[$details['REG']] ?? '-'); 
        $summarySheet->setCellValue('I'.$rowCount, $details['City']); 
        $summarySheet->setCellValue('J'.$rowCount, $details['FatherNameuser']); 
        $summarySheet->setCellValue('K'.$rowCount, $customerdetails['CONT4']); 
        // $summarySheet->setCellValue('L'.$rowCount, $body['hod']); 



        // $summarySheet->setCellValue('G'.$rowCount, $body['moving_duration']); 
        // $summarySheet->setCellValue('H'.$rowCount, $body['parked_duration']); 

        $sheetName = preg_replace('/[^A-Za-z0-9]/', '_', $details['REG']);
        $vehicleSheet = new PHPExcel_Worksheet($objPHPExcel, $sheetName);
        $objPHPExcel->addSheet($vehicleSheet);

        // Get the Summary sheet by title

        // Add hyperlink from summary to vehicle sheet
        $summarySheet->getCell('C'.$rowCount)
                    ->getHyperlink()
                    ->setUrl("sheet://'{$sheetName}'!A1");

        // Fill vehicle sheet
        $vehicleSheet->setCellValue('B2', 'Vehicle:');
        $vehicleSheet->setCellValue('C2', $details['REG']);

        $vehicleSheet->setCellValue('B3', 'Date:'); 
        $vehicleSheet->setCellValue('C3',  $final, PHPExcel_Cell_DataType::TYPE_STRING);
        $vehicleSheet->setCellValue('B4', 'Report:'); 
        $vehicleSheet->setCellValue('C4', 'Movement'); 
        $vehicleSheet->setCellValue('B5', 'Generated At:'); 
        $vehicleSheet->setCellValue('C5', $now); 

        $vehicleSheet->setCellValue('B7', 'Total Distance (KM)'); 
        $vehicleSheet->setCellValue('B8', 'Max. Speed (KPH)'); 
        $vehicleSheet->setCellValue('B9', 'Avg. Speed (KPH)'); 
        $vehicleSheet->setCellValue('B10', 'Moving Duration'); 
        $vehicleSheet->setCellValue('B11', 'Parked Duration'); 
        
        $vehicleSheet->setCellValue('C7', $body['total_distance']); 
        $vehicleSheet->setCellValue('C8', $body['max_speed']); 
        $vehicleSheet->setCellValue('C9', $body['avg_speed']); 
        $vehicleSheet->setCellValue('C10', $body['moving_duration']); 
        $vehicleSheet->setCellValue('C11', $body['parked_duration']); 
        
        // First row: main headers
        $vehicleSheet->setCellValue('A13', 'Status');
        $vehicleSheet->setCellValue('B13', 'Start');
        $vehicleSheet->setCellValue('D13', 'End');
        $vehicleSheet->setCellValue('F13', 'Duration');

        // Merge for main headers
        $vehicleSheet->mergeCells('B13:C13'); // Start spans B4:C4
        $vehicleSheet->mergeCells('D13:E13'); // End spans D4:E4

        // Second row: sub-headers
        $vehicleSheet->setCellValue('B14', 'Time');
        $vehicleSheet->setCellValue('C14', 'Address');
        $vehicleSheet->setCellValue('D14', 'Time');
        $vehicleSheet->setCellValue('E14', 'Address');

        // Optionally, center everything
        $vehicleSheet->getStyle('A13:F14')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $vehicleSheet->getStyle('A13:F14')->getFont()->setBold(true);
        $vehicleSheet->getStyle('A13:F14')->applyFromArray($headerStyle);

        $vRow = 15;
        
        $timeline = get_vehicle_timeline($connection_tracking, $vehicle_id, $st, $et, $dates);

        foreach ($timeline as $t) {
            $vehicleSheet->setCellValue('A'.$vRow, $t['status']);      // Status
            $vehicleSheet->setCellValue('B'.$vRow, $t['start_time']);  // Start Time
            $vehicleSheet->setCellValue('C'.$vRow, $t['start_address']); // Start Address
            $vehicleSheet->setCellValue('D'.$vRow, $t['end_time']);    // End Time
            $vehicleSheet->setCellValue('E'.$vRow, $t['end_address']); // End Address
            $vehicleSheet->setCellValue('F'.$vRow, $t['duration']);    // Duration

            $vRow++;
        }

        $rowCount++;
    
        $vehicleSheet->getStyle('A15:F'.$vRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        foreach (range('A','F') as $col) {
            $vehicleSheet->getColumnDimension($col)->setWidth(20);
        }
    }

    $summarySheet->getStyle('A7:H'.$rowCount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    // foreach (range('A','H') as $col) {
    //     $summarySheet->getColumnDimension($col)->setAutoSize(true);
    // }


    $widths = [
        'A' => 18,
        'B' => 18,
        'C' => 18,
        'D' => 15,
        'E' => 20,
        'F' => 15,
        'G' => 18,
        'H' => 25
    ];

    foreach ($widths as $col => $width) {
        $summarySheet->getColumnDimension($col)->setWidth($width);
    }


    


    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->setPreCalculateFormulas(false);
    $filename = 'VehicleReport.xlsx'; 

    // Clear any previously buffered output
    ob_end_clean();

    // Set headers for file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $objWriter->save('php://output');
    exit();
}

else if($type == 'SummaryOes'){
    
    $st = filter($_GET['st']);
    $et = filter($_GET['et']);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);

    $odometersData = [
        "BG-8606"=>97239,
        "BH-3949"=>163616,
        // "BNY-021"=>163616,
        "BNY-021"=>235942,
        "BP-5975"=>14,
        "BP-5979"=>14,
        "BTR-392"=>80043,
        "BTR-523"=>114971,
    ];

    $deptData = [
        "CU-9779"=> "EPC Division",
        "AWK-020"=> "Machinery Sales",
        "SA-7721"=> "Administration",
        "CZ-0179"=> "Rental Gas services - Pool",
        "CW-3219"	=> "Operation and Maintenance",
        "BUQ-090"	=> "Wind Energy EPC",
        "CAR-121"	=> "Rental Diesel-Pool",
        "CW-8590"	=> "Rental Diesel-Pool",
        "CU-1791"	=> "Machinery Sales",
        "ATD-486"	=> "Wind Energy EPC",
        "CZ-1239"	=> "Rental Diesel Ops & Logistics",
        "CW-7546"	=> "Pumps",
        "BTR-523"	=> "Shared Expenses - Admin",
        "CY-7455"	=> "Finance",
        "BNY-021"	=> "Engineering I",
        "CX-6554"	=> "Special Projects",
        "SA-7723"	=> "Special Projects",
        "SB-2959"	=> "EPC Division",
        "CAT-366"	=> "Shared Expenses of OES",
        "CV-3035"	=> "Purchase",
        "CZ-2921"	=> "Sales Administration",
        "BH-3949"	=> "EPC Division",
        "BF-8819"	=> "Nasim sb's Personal Vehicle",
        "JZ-8557"	=> "Lubricants",
        "BG-8606"	=> "Shared Expenses of OES",
        "BNF-340"	=> "Engineering I",
        "CV-1221"	=> "Machinery Sales",
        "CY-7554"	=> "Operation and Maintenance",
        "BPC-717"	=> "Engineering I",
        "CY-7325"	=> "Fire And Security",
        "CAP-507"	=> "Machinery Sales",
        "CAV-577"	=> "Rental Gas services - Pool",
        "CW-3215"	=> "Administration",
        "CU-9801"	=> "Shared Expenses of OES",
        "AQA-985"	=> "BESS",
        "BJQ-716"	=> "Engineering I",
        "CAP-509"	=> "Alternate Energy Division",
        "BTR-522"	=> "Shared Expenses of OES",
        "BNW-810"	=> "Purchase",
        "CBM-836"	=> "Rental Diesel",
        "KY-7566"	=> "Wind Energy EPC",
        "BHL-405"	=> "Operation & Mantanince - Pool",
        "CAQ-670"	=> "Rental Diesel-Pool",
        "CU-5956"	=> "Rental Diesel-Pool",
        "BYU-572"	=> "Wind Energy EPC",
        "CY-9853"	=> "Wind Energy EPC",
        "ATM-490"	=> "Wind Energy EPC",
        "BYG-689"	=> "Wind Energy O&M",
        "CX-2970"	=> "Special Projects",
        "BKD-539"	=> "Rental Gas services -Pool",
        "ACT-766"	=> "Special Projects",
        "AUK-920"	=> "Shared Expenses of OES",
        "CT-5916"	=> "Admin - Pool" ,
        "SA-6347"	=> "Wind Energy EPC",
        "BFK-376"	=> "Rental Diesel-Pool",
        "CBM-834"	=> "Rental Diesel",
        "CU-4279"	=> "Rental Diesel-Pool",
        "SA-7716"	=> "Special Projects",
        "AXQ-920"	=> "Shared Expenses of OES",
        "CBL-611"	=> "Engineering I",

    ];

    $objPHPExcel = new PHPExcel();

    $objPHPExcel->setActiveSheetIndex(0);
    $sheet = $objPHPExcel->getActiveSheet();
    $sheet->setTitle('Summary');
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
        WHERE A.[FleetId] = 1613 AND B.OBJECTID <> 0 ORDER BY VEH_REG");

        $obj_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            array_push($obj_arr,(string) $row[0]);
        }
    }

    $startTime = date('Y-m-d h:i:s A', strtotime($st));
    $endTime   = date('Y-m-d h:i:s A', strtotime($et));
    $final = $startTime . ' — ' . $endTime;
    $now = date('Y-m-d h:i:s A');

     $styleArray = array(
        'borders' => array(
            'outline' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
    );

    $headerStyle = [
        'fill' => [
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => ['rgb' => 'D9D9D9'] // light grey
        ],
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN
            ]
        ],
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ],
        'font' => [
            'bold' => true
        ]
    ];
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2', 'Date:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2',  $final, PHPExcel_Cell_DataType::TYPE_STRING);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', 'Report:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Movement'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', 'Generated At:'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4', $now); 
    

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7', 'Make'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B7', 'Model'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C7', 'Number Plate'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D7', 'Start KM'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E7', 'Total Distance (KM)'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7', 'Current KM'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G7', 'Max. Speed (KPH)'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H7', 'Department'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I7', 'Location'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J7', 'User'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K7', 'Coordinator'); 
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L7', 'HOD'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7', 'Avg. Speed (KPH)'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('G7', 'Moving Duration'); 
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('H7', 'Parked Duration'); 


    $objPHPExcel->getActiveSheet()->getStyle("A7:L7")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:L7")->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->mergeCells('C2:E2');
    $objPHPExcel->getActiveSheet()->getStyle('A7:L7')->applyFromArray($headerStyle);

    $rowCount = 8;
    foreach ($obj_arr as $obj)
    {
        $details = getVehicleDetails($connection_crm,$obj);
        
        $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $customerdetails = get_load_customer_data($connection_crm,$vehicle_id);
        // var_dump($customerdetails);

        $body = get_vehicle_summary($connection_tracking,$vehicle_id ,$st,$et,$dates);

        $summarySheet = $objPHPExcel->getSheetByName('Summary');

        $startKms = $odometersData[$details['REG']] ?? 0 ;
        $currentKms = $startKms + $body['total_distance'];

        $summarySheet->setCellValue('A'.$rowCount, $details['MAKE']); 
        $summarySheet->setCellValue('B'.$rowCount, $details['MODEL']); 
        $summarySheet->setCellValue('C'.$rowCount, $details['REG']); 
        $summarySheet->setCellValue('D'.$rowCount, $startKms); 
        $summarySheet->setCellValue('E'.$rowCount, $body['total_distance']); 
        $summarySheet->setCellValue('F'.$rowCount, $currentKms); 
        $summarySheet->setCellValue('G'.$rowCount, $body['max_speed']); 
        $summarySheet->setCellValue('H'.$rowCount, $deptData[$details['REG']] ?? '-'); 
        $summarySheet->setCellValue('I'.$rowCount, $details['City']); 
        $summarySheet->setCellValue('J'.$rowCount, $details['FatherNameuser']); 
        $summarySheet->setCellValue('K'.$rowCount, $customerdetails['CONT4']); 
        // $summarySheet->setCellValue('L'.$rowCount, $body['hod']); 


        
        // $summarySheet->setCellValue('G'.$rowCount, $body['moving_duration']); 
        // $summarySheet->setCellValue('H'.$rowCount, $body['parked_duration']); 

        // $sheetName = preg_replace('/[^A-Za-z0-9]/', '_', $details['REG']);
        // $vehicleSheet = new PHPExcel_Worksheet($objPHPExcel, $sheetName);
        // $objPHPExcel->addSheet($vehicleSheet);

        // // Get the Summary sheet by title

        // // Add hyperlink from summary to vehicle sheet
        // $summarySheet->getCell('C'.$rowCount)
        //             ->getHyperlink()
        //             ->setUrl("sheet://'{$sheetName}'!A1");

        // // Fill vehicle sheet
        // $vehicleSheet->setCellValue('B2', 'Vehicle:');
        // $vehicleSheet->setCellValue('C2', $details['REG']);

        // $vehicleSheet->setCellValue('B3', 'Date:'); 
        // $vehicleSheet->setCellValue('C3',  $final, PHPExcel_Cell_DataType::TYPE_STRING);
        // $vehicleSheet->setCellValue('B4', 'Report:'); 
        // $vehicleSheet->setCellValue('C4', 'Movement'); 
        // $vehicleSheet->setCellValue('B5', 'Generated At:'); 
        // $vehicleSheet->setCellValue('C5', $now); 

        // $vehicleSheet->setCellValue('B7', 'Total Distance (KM)'); 
        // $vehicleSheet->setCellValue('B8', 'Max. Speed (KPH)'); 
        // $vehicleSheet->setCellValue('B9', 'Avg. Speed (KPH)'); 
        // $vehicleSheet->setCellValue('B10', 'Moving Duration'); 
        // $vehicleSheet->setCellValue('B11', 'Parked Duration'); 
        
        // $vehicleSheet->setCellValue('C7', $body['total_distance']); 
        // $vehicleSheet->setCellValue('C8', $body['max_speed']); 
        // $vehicleSheet->setCellValue('C9', $body['avg_speed']); 
        // $vehicleSheet->setCellValue('C10', $body['moving_duration']); 
        // $vehicleSheet->setCellValue('C11', $body['parked_duration']); 
        
        // // First row: main headers
        // $vehicleSheet->setCellValue('A13', 'Status');
        // $vehicleSheet->setCellValue('B13', 'Start');
        // $vehicleSheet->setCellValue('D13', 'End');
        // $vehicleSheet->setCellValue('F13', 'Duration');

        // // Merge for main headers
        // $vehicleSheet->mergeCells('B13:C13'); // Start spans B4:C4
        // $vehicleSheet->mergeCells('D13:E13'); // End spans D4:E4

        // // Second row: sub-headers
        // $vehicleSheet->setCellValue('B14', 'Time');
        // $vehicleSheet->setCellValue('C14', 'Address');
        // $vehicleSheet->setCellValue('D14', 'Time');
        // $vehicleSheet->setCellValue('E14', 'Address');

        // // Optionally, center everything
        // $vehicleSheet->getStyle('A13:F14')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $vehicleSheet->getStyle('A13:F14')->getFont()->setBold(true);
        // $vehicleSheet->getStyle('A13:F14')->applyFromArray($headerStyle);

        // $vRow = 15;
        
        // $timeline = get_vehicle_timeline($connection_tracking, $vehicle_id, $st, $et, $dates);

        // foreach ($timeline as $t) {
        //     $vehicleSheet->setCellValue('A'.$vRow, $t['status']);      // Status
        //     $vehicleSheet->setCellValue('B'.$vRow, $t['start_time']);  // Start Time
        //     $vehicleSheet->setCellValue('C'.$vRow, $t['start_address']); // Start Address
        //     $vehicleSheet->setCellValue('D'.$vRow, $t['end_time']);    // End Time
        //     $vehicleSheet->setCellValue('E'.$vRow, $t['end_address']); // End Address
        //     $vehicleSheet->setCellValue('F'.$vRow, $t['duration']);    // Duration

        //     $vRow++;
        // }

        $rowCount++;
    
        // $vehicleSheet->getStyle('A15:F'.$vRow)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // foreach (range('A','F') as $col) {
        //     $vehicleSheet->getColumnDimension($col)->setWidth(20);
        // }
    }

    // $summarySheet->getStyle('A7:H'.$rowCount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    // foreach (range('A','H') as $col) {
    //     $summarySheet->getColumnDimension($col)->setAutoSize(true);
    // }

    


    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $filename = 'VehicleReportSummary.xlsx'; 

    // Clear any previously buffered output
    ob_end_clean();

    // Set headers for file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $objWriter->save('php://output');
    exit();
}


function durationToSeconds($timeString) {
    $days = $hours = $minutes = $seconds = 0;

    if (preg_match('/(\d+)d/', $timeString, $dMatch)) {
        $days = (int)$dMatch[1];
    }
    if (preg_match('/(\d+)h/', $timeString, $hMatch)) {
        $hours = (int)$hMatch[1];
    }
    if (preg_match('/(\d+)m/', $timeString, $mMatch)) {
        $minutes = (int)$mMatch[1];
    }
    if (preg_match('/(\d+)s/', $timeString, $sMatch)) {
        $seconds = (int)$sMatch[1];
    }

    return $days * 86400 + $hours * 3600 + $minutes * 60 + $seconds;
}




function secondsToDuration($totalSeconds) {
    $days = floor($totalSeconds / 86400);
    $totalSeconds %= 86400;

    $hours = floor($totalSeconds / 3600);
    $totalSeconds %= 3600;

    $minutes = floor($totalSeconds / 60);
    $seconds = $totalSeconds % 60;

    return "{$days}d {$hours}h {$minutes}m {$seconds}s";
}


function getVehicleDataarch($connection_tracking,$vehicle_id,$st){
    $s = explode(" ", $st);
    $date = $s[0]; // Only one date
    $d1 = explode("-", $date);
    $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

    $params = [];
        $sub_query = "SELECT [V_Id], [ServerTime], [GpsTime], [Y], [X], [Ignition], [Speed]
                    FROM [Tracking_Archive2025].[dbo].[$tdate] WITH(NOLOCK)
                    WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ?
                    ORDER BY GpsTime ASC";

        $startOfDay = $date . " 00:00:00";
        $endOfDay = $date . " 23:59:59";

        array_push($params, $vehicle_id, $startOfDay, $endOfDay);

        $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
        $first_ignition_found = false;
        $data = [];
        $last_location = null;
        $distance = 0.0;
        $start_lat = 0.0;
        $start_lon = 0.0;
        $end_lat = 0.0;
        $end_lon = 0.0;
        if ($stmt && sqlsrv_execute($stmt)) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $gpsTime = $row['GpsTime'];
               
                // $timeOnly = date('H:i:s', strtotime($gpsTime));
                $timeOnly = is_object($gpsTime) ? $gpsTime->format('H:i:s') : date('H:i:s', strtotime($gpsTime));

                $coordKey = $row['Y'] . ',' . $row['X'];
                $coordinatesToResolve[$coordKey] = ['lat' => $row['Y'], 'lon' => $row['X']];

                if($row['Ignition'] == 1){
                    if($row['Speed']>0){
                        $end_lat = $row['Y'];
                        $end_lon = $row['X'];
                        $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
                        
                        $start_lat = $end_lat;
                        $start_lon = $end_lon;
                    }
                }
                

                // First ignition
                if (!$first_ignition_found && $row['Ignition'] == 1) {
                    $data['first'] = [
                        'time' => $gpsTime,
                        'lat' => $row['Y'],
                        'lon' => $row['X'],
                        'location' => ' '
                    ];
                    $first_ignition_found = true;
                }

                // Time-based slots
                // if ($row['Ignition'] == 1) {
                    if (!isset($data['at9']) && $timeOnly >= "09:00:00" && $timeOnly < "11:00:00") {
                        $data['at9'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at11']) && $timeOnly >= "11:00:00" && $timeOnly < "14:00:00") {
                        $data['at11'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at14']) && $timeOnly >= "14:00:00" && $timeOnly < "17:00:00") {
                        $data['at14'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at17']) && $timeOnly >= "17:00:00") {
                        $data['at17'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                // }

                // Keep updating last
                $last_location = [
                    'time' => $gpsTime,
                    'lat' => $row['Y'],
                    'lon' => $row['X'],
                    'location' => ' '
                    // 'location' => getGeocodedLocation($row['Y'], $row['X']),
                ];
            }
        }
        if ($last_location) {
            $data['last'] = $last_location;
        }

        // Store per vehicle
        $final_data = ['data' => $data, 'distance'=>$distance];
        return $final_data;
}

function getVehicleData($connection_tracking,$vehicle_id,$st){
    $s = explode(" ", $st);
    $date = $s[0]; // Only one date
    $d1 = explode("-", $date);
    $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

    $params = [];
        $sub_query = "SELECT [V_Id], [ServerTime], [GpsTime], [Y], [X], [Ignition], [Speed]
                    FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK)
                    WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ?
                    ORDER BY GpsTime ASC";

        $startOfDay = $date . " 00:00:00";
        $endOfDay = $date . " 23:59:59";

        array_push($params, $vehicle_id, $startOfDay, $endOfDay);

        $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
        $first_ignition_found = false;
        $data = [];
        $last_location = null;
        $distance = 0.0;
        $start_lat = 0.0;
        $start_lon = 0.0;
        $end_lat = 0.0;
        $end_lon = 0.0;
        if ($stmt && sqlsrv_execute($stmt)) {
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $gpsTime = $row['GpsTime'];
               
                // $timeOnly = date('H:i:s', strtotime($gpsTime));
                $timeOnly = is_object($gpsTime) ? $gpsTime->format('H:i:s') : date('H:i:s', strtotime($gpsTime));

                $coordKey = $row['Y'] . ',' . $row['X'];
                $coordinatesToResolve[$coordKey] = ['lat' => $row['Y'], 'lon' => $row['X']];

                if($row['Ignition'] == 1){
                    if($row['Speed']>0){
                        $end_lat = $row['Y'];
                        $end_lon = $row['X'];
                        $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
                        
                        $start_lat = $end_lat;
                        $start_lon = $end_lon;
                    }
                }
                

                // First ignition
                if (!$first_ignition_found && $row['Ignition'] == 1) {
                    $data['first'] = [
                        'time' => $gpsTime,
                        'lat' => $row['Y'],
                        'lon' => $row['X'],
                        'location' => ' '
                    ];
                    $first_ignition_found = true;
                }

                // Time-based slots
                // if ($row['Ignition'] == 1) {
                    if (!isset($data['at9']) && $timeOnly >= "09:00:00" && $timeOnly < "11:00:00") {
                        $data['at9'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at11']) && $timeOnly >= "11:00:00" && $timeOnly < "14:00:00") {
                        $data['at11'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at14']) && $timeOnly >= "14:00:00" && $timeOnly < "17:00:00") {
                        $data['at14'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                    if (!isset($data['at17']) && $timeOnly >= "17:00:00") {
                        $data['at17'] = [
                            'time' => $gpsTime,
                            'lat' => $row['Y'],
                            'lon' => $row['X'],
                            'location' => ' '
                        ];
                    }
                // }

                // Keep updating last
                $last_location = [
                    'time' => $gpsTime,
                    'lat' => $row['Y'],
                    'lon' => $row['X'],
                    'location' => ' '
                    // 'location' => getGeocodedLocation($row['Y'], $row['X']),
                ];
            }
        }
        if ($last_location) {
            $data['last'] = $last_location;
        }

        // Store per vehicle
        $final_data = ['data' => $data, 'distance'=>$distance];
        return $final_data;
}





?>