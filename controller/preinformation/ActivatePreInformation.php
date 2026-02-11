<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');
require_once('send_email_preinfo.php');
date_default_timezone_set('Asia/Karachi');


 $arr = [
    "message" => "", 
    "success" => false,  
];
$appdbhandle1 = track_connection();
$crm = crm_connection();
if ($appdbhandle1 === false) {
    die(json_encode(["message" => "Connection failed", "errors" => sqlsrv_errors()]));
}


if(isset($_POST['V_id'])){
    $vid = $_POST['V_id'];
    $alerttype = $_POST['alerttype'] ?? '';
    // $start = date('Y-m-d H:i:s');
    $end = $_POST['end'] ?? '';
    $comments = $_POST['comments'] ?? '';
    $is_active = 1;
    $status = 1;
    $creationdate =  date('Y-m-d H:i:s');
    $date = date("Y-m-d H:i:s");
    $currentDate = new DateTime($date);


  
    $currentDate = new DateTime($date);
    $endDate = new DateTime($end);


    if ($currentDate > $endDate) {
        $arr["message"] = "The completion time must be greater than current datetime";
        $arr["success"] = false;
        echo json_encode($arr);
        die;
    }

    // Calculate the difference between the dates
    $interval = $currentDate->diff($endDate);
    $hoursDifference = ($interval->days * 24) + $interval->h + ($interval->i / 60);
    // echo date("Y-m-d H:i:s")."-";
    // // echo $end."-";
    // // echo $hoursDifference;
    // die;
    if ($hoursDifference < 1) {
        $arr["message"] = "The completion time must be greater than 24 hours";
        $arr["success"] = false;
        echo json_encode($arr);
        die;

    } 

    // vehicle details
    $get_vehicle_details = sqlsrv_prepare($crm, "select CustomerName,Vehicle_Model, Vehicle_Make, Vehicle_Color,Vehicle_Year,Vehicle_RegistrationNo,EMAIL  from ERP_Tracking.dbo.VehiclesDetails where vehid = ?", [$vid]);
    if (sqlsrv_execute($get_vehicle_details)) {
        if(sqlsrv_has_rows($get_vehicle_details)){
        while($row =  sqlsrv_fetch_array($get_vehicle_details, SQLSRV_FETCH_ASSOC)){
            $name  = $row['CustomerName'];
            $model = $row['Vehicle_Model']  . ' ' . $row['Vehicle_Make'] ;
            // $make =  $row['Vehicle_Make'];
            $color = $row['Vehicle_Color'] . ' ' . $row['Vehicle_Year'] ;
            // $year = $row['Vehicle_Year'];
            $reg = $row['Vehicle_RegistrationNo'];
            $EMAIL = $row['EMAIL'];
            $EMAIL = explode(',',$EMAIL);
        }

       
     }
    }

    // alertype name
    $get_alert_name = sqlsrv_prepare($appdbhandle1, "SELECT [alertname]
  FROM [Tracking].[dbo].[Alert] where [alertid] = ?", [$alerttype]);
    if (sqlsrv_execute($get_alert_name)) {
        if(sqlsrv_has_rows($get_alert_name)){
        while($row =  sqlsrv_fetch_array($get_alert_name, SQLSRV_FETCH_ASSOC)){
           $alert = $row['alertname'];
        }
     }
    }
    
    if (empty($alerttype)) $errors['alerttype'] = "A valid alert type is required.";
    if (empty($end)) $errors['end'] = "A valid end date is required.";
   
    if (empty($errors)) {
        $params = [$vid,$alerttype,$end,$comments,$is_active,$status,$creationdate];

        $stmt = sqlsrv_prepare($appdbhandle1, "select  top 1 vehicleid, alerttype, [end], is_active from [Tracking].[dbo].[PreInformation] where vehicleid=? and alerttype = ? order by creationdate desc", [$vid, $alerttype]);      
        if (sqlsrv_execute($stmt)) {
            if(sqlsrv_has_rows($stmt)){
                while($row =  sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
                    if($row['is_active'] == 1){
                        $arr['message'] = 'Vehicle Number services  already activate.';
                        $arr["success"] = false;        
                    }else if($row['is_active'] == 0){

                        $check = insert($appdbhandle1,$params,$arr);
                        if($check){
                            send_email(
                                $EMAIL,
                                'emailbody.html',
                                $name,
                                $reg,
                                $model,
                                $color,
                               $alert,
                               $alerttype
                            );
                        }

                    }
                }
            }else{

                $check = insert($appdbhandle1,$params,$arr);
                if($check){
                    send_email(
                        $EMAIL,
                        'emailbody.html',
                        $name,
                        $reg,
                        $model,
                        $color,
                       $alert,
                       $alerttype
                    );
                }
            }
        }else {
                    $arr["message"] = "Error viewing record";
                    $arr["success"] = false;
                    $arr["errors"] = sqlsrv_errors();
                }
    }else {
        $arr["message"] = "Validation error";
        $arr["errors"] = $errors;
    }
}else{
    $arr['message'] = 'Vehicle id cannot be empty';
}

function insert($appdbhandle1,$params,&$arr){
    $stmt = sqlsrv_prepare($appdbhandle1, "insert into [Tracking].[dbo].[PreInformation] (vehicleid,alerttype,start,[end],comments,is_active,status,creationdate) values (?,?,getDate(),?,?,?,?,?) ", $params);
    $flag = false;
    if ($stmt === false) {

        die(json_encode(["message" => "Error preparing insert SQL statement", "errors" => sqlsrv_errors()]));
    }
    $insert = sqlsrv_execute($stmt);
    if ($insert) {


    $flag = true;

        $arr["message"] = "Record inserted successfully";
        $arr["success"] = true;    
    } else {
        $arr["message"] = "Error inserting record";
        $arr["success"] = false;
        $arr["errors"] = sqlsrv_errors();
    } 
    return $flag; 
}

echo json_encode($arr);
?>