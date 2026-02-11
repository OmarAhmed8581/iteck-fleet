<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');


$arr=array();
$appdbhandle1 = track_connection();
if (isset($_POST['V_id'], $_POST['duration'], $_POST['alerttype'])) {
    if(!empty($_POST['V_id']) && !empty($_POST['duration']) && !empty($_POST['alerttype'])){

    
        $V_id = $_POST['V_id'];
        $duration = $_POST['duration'];
        $starttime = date('Y-m-d H:i:s');
        if($duration == '12 hrs'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+12 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($duration == '1 day'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+24 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($duration == '2 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+48 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($duration == '3 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+72 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($duration == '4 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+96 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($duration == '5 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+120 hours');
            // Get the new end time
            $endtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        $alerttype = $_POST['alerttype'];
        $comments = $_POST['comments'];

        if (!isset($alerttype) || !in_array((int)$alerttype, [0, 1], true)) {
            $errors['alerttype'] = "A valid Status (0 or 1) is required.";
        }
    
    
        if (empty($errors)) {

        $stmt = sqlsrv_prepare($appdbhandle1, "select vehicle_id, start, [end], is_active from [Tracking].[dbo].[PreInformtion] where vehicle_id=?", [$V_id]);
        sqlsrv_execute($stmt);
        $contactData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if ($contactData) {
                //update 
                $stmt = sqlsrv_prepare($appdbhandle1, "update [Tracking].[dbo].[PreInformtion] set start = ?, [end] = ?,comment = ? ,is_active =? , duration = ? where vehicle_id = ? and alerttype = ? ", [$starttime,$endtime, $comments,  1, $duration,  $V_id,$alerttype]);
                $update = sqlsrv_execute($stmt);
                if ($stmt === false) {
                    die(json_encode(["message" => "Error preparing update SQL statement", "errors" => sqlsrv_errors()]));
                }
                if($update){
                    $arr["message"] = "Services Deactivated successfully";
                    $arr["success"]=true;
                }else{
                    $arr["message"] = "Error updating record";
                    $arr["success"]=false;
                    $arr["errors"] = sqlsrv_errors();
                } 
            }else{
                //insert
                $stmt = sqlsrv_prepare($appdbhandle1, "insert into [Tracking].[dbo].[PreInformtion] (start , [end] ,alerttype, is_active , vehicle_id,Creationtime,comment,duration) values (?,?,?,?,?,Getdate(),?,?) ", [$starttime,$endtime,$alerttype,1, $V_id,$comments,$duration]);
                if ($stmt === false) {
                    die(json_encode(["message" => "Error preparing insert SQL statement", "errors" => sqlsrv_errors()]));
                }
                $insert = sqlsrv_execute($stmt);
                if ($insert) {
                    $arr["message"] = "Services Deactivated successfully";
                    $arr["success"] = true;
                } else {
                    $arr["message"] = "Error inserting record";
                    $arr["success"] = false;
                    $arr["errors"] = sqlsrv_errors();
                }
            }
        }else {
            $arr["message"] = "Validation error";
            $arr["errors"] = $errors;
            $arr["success"] = false;
        }
    }
    else{
        $arr["message"] = "Field should not be empty";
        $arr["success"] = false;
    }
}else {
    $arr["message"] = "Missing required parameters";
    $arr["success"] = false;
}
echo json_encode($arr);

?>
