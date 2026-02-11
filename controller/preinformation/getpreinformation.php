<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');

 $arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];
$appdbhandle1 = track_connection();

if (isset($_POST['V_id'])) {
    $V_id = $_POST['V_id'];
    
    if (empty($V_id)) {
        $arr['message'] = "A V_id field much required";
    }else{

       
        $stmt = sqlsrv_prepare($appdbhandle1, "select vehicleid, start, [end], alerttype,is_active,comments from [Tracking].[dbo].[PreInformation]   where vehicleid=?", [$V_id]);      
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            $arr["data"] = array('fence'=>array("isenable"=>false,"duration"=>"","comments"=>""),'battery'=>array("isenable"=>false,"duration"=>"","comments"=>""),);
            $arr["message"] = "Services found";
            $currentTime = new DateTime();
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $alert = ($row['alerttype'] == 1) ? "fence" : "battery";
                $endTime = $row['end'];
                if ($endTime instanceof DateTime) {
                } else {
                    $endTime = DateTime::createFromFormat('Y-m-d H:i:s', $endTime);
                }
                if ($endTime < $currentTime) {
                 
                    $row['duration'] = "";
                    $row['isenable'] = false;
                    $row['comments'] = "";
                    $update_stmt = sqlsrv_prepare($appdbhandle1, "UPDATE [Tracking].[dbo].[PreInformation]  SET is_active = 0,duration='' , comments='' WHERE vehicle_id = ? AND alerttype = ?", [$V_id, $row['alerttype']]);
                    sqlsrv_execute($update_stmt);
                }
                $isActive = 'false';
                if($row['is_active']==0){
                    $row['isenable'] = false;
                    $row['duration'] = "";
                    $row['comments'] = "";
                }else{
                    $row['isenable'] = true;
                }
                

              
                // Populate the result array
                $arr["data"][$alert] = [
                    "isenable" => $row['isenable'],
                    "duration" => $row['duration'],
                    "comments"  => $row['comments'],
                   
                ];
            }

            if (empty($arr["data"])) {
                $arr["message"] = "Contact does not exist";
                $arr["success"] = false;
            }
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }
}else {
    $arr["message"] = "Contact is required";
    $arr["success"] = false;
}
echo json_encode($arr);

?>
