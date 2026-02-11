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
if (isset($_POST['V_id']) && isset($_POST['batteryduration']) &&  isset($_POST['batteryenable']) && isset($_POST['batteryalerttype']) &&  isset($_POST['fenceenable']) && isset($_POST['fenceduration']) && isset($_POST['fencealerttype'])) {
    if(!empty($_POST['V_id']) && $_POST['batteryenable']!=""  && !empty($_POST['batteryalerttype'])&& $_POST['fenceenable'] !="" && !empty($_POST['fencealerttype'])){
        $V_id = $_POST['V_id'];
        
        // Battery Processing
        $batteryduration = $_POST['batteryduration'];
        $starttime = date('Y-m-d H:i:s');
        if($batteryduration == '12 hrs'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+12 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($batteryduration == '1 day'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+24 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($batteryduration == '2 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+48 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($batteryduration == '3 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+72 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($batteryduration == '4 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+96 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($batteryduration == '5 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+120 hours');
            // Get the new end time
            $batteryendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }

        $batteryactive= 1;
        if($_POST['batteryenable']==0 && empty($_POST['batteryduration'])){
            $batteryactive=0;
        }
        else if (empty($_POST['batteryduration'])){
            $arr["message"] = "Please select Battery duration";
            $arr["success"]=false;
            echo json_encode($arr);
            die;

        }

        $batteryalerttype = $_POST['batteryalerttype'];
        $batterycomments = $_POST['batterycomments'];

        $stmt = sqlsrv_prepare($appdbhandle1, "select vehicle_id, start, [end], is_active from [Tracking].[dbo].[PreInformtion] where vehicle_id=? and alerttype = ?", [$V_id,$batteryalerttype]);
        sqlsrv_execute($stmt);
        $contactData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        if ($contactData) {
            //update 
            $stmt = sqlsrv_prepare($appdbhandle1, "update [Tracking].[dbo].[PreInformtion] set start = ?, [end] = ?,comment = ? ,is_active =? , duration = ? where vehicle_id = ? and alerttype = ? ", [$starttime,$batteryendtime, $batterycomments,   $batteryactive, $batteryduration,  $V_id,$batteryalerttype]);
            $update = sqlsrv_execute($stmt);
            if ($stmt === false) {
                die(json_encode(["message" => "Error preparing update SQL statement", "errors" => sqlsrv_errors()]));
            }
            
        }else{
            //insert
            $stmt = sqlsrv_prepare($appdbhandle1, "insert into [Tracking].[dbo].[PreInformtion] (start , [end] ,alerttype, is_active , vehicle_id,Creationtime,comment,duration) values (?,?,?,?,?,Getdate(),?,?) ", [$starttime,$batteryendtime,$batteryalerttype,1, $V_id,$batterycomments,$batteryduration]);
            if ($stmt === false) {
                die(json_encode(["message" => "Error preparing insert SQL statement", "errors" => sqlsrv_errors()]));
            }
            $insert = sqlsrv_execute($stmt);
            
        }



        // Fence Processing
        $fenceduration = $_POST['fenceduration'];
        $starttime = date('Y-m-d H:i:s');
        if($fenceduration == '12 hrs'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+12 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($fenceduration == '1 day'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+24 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($fenceduration == '2 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+48 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($fenceduration == '3 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+72 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($fenceduration == '4 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+96 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }
        else  if($fenceduration == '5 days'){
            $startDateTime = new DateTime($starttime);
            // Add 12 hours to the start time
            $startDateTime->modify('+120 hours');
            // Get the new end time
            $fenceendtime = $startDateTime->format('Y-m-d H:i:s'); // Format as needed
        }

        $fenceactive= 0;
        if($_POST['fenceenable']==1){
            $fenceactive=1;
            
        }

        if($_POST['fenceenable']==0 && empty($_POST['fenceduration'])){
            $fenceactive=0;
            $fenceendtime="";
        }
        else if (empty($_POST['fenceduration'])){
            $arr["message"] = "Please select City exit duration";
            $arr["success"]=false;
            echo json_encode($arr);
            die;

        }


        $fencealerttype = $_POST['fencealerttype'];
        $fencecomments = $_POST['fencecomments'];

        $stmt = sqlsrv_prepare($appdbhandle1, "select vehicle_id, start, [end], is_active from [Tracking].[dbo].[PreInformtion] where vehicle_id=? and alerttype=?", [$V_id,$fencealerttype]);
        sqlsrv_execute($stmt);
        $contactData = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        if ($contactData) {
            //update 
            $stmt = sqlsrv_prepare($appdbhandle1, "update [Tracking].[dbo].[PreInformtion] set start = ?, [end] = ?,comment = ? ,is_active =? , duration = ? where vehicle_id = ? and alerttype = ? ", [$starttime,$fenceendtime, $fencecomments,   $fenceactive, $fenceduration,  $V_id,$fencealerttype]);
            $update = sqlsrv_execute($stmt);
            if ($stmt === false) {
                die(json_encode(["message" => "Error preparing update SQL statement", "errors" => sqlsrv_errors()]));
            }

            if($update){
                $arr["message"] = "Services successfully Updated";
                $arr["success"]=true;
            }else{
                $arr["message"] = "Error updating record";
                $arr["success"]=false;
                $arr["errors"] = sqlsrv_errors();
            } 
            
        }else{
            //insert
            $stmt = sqlsrv_prepare($appdbhandle1, "insert into [Tracking].[dbo].[PreInformtion] (start , [end] ,alerttype, is_active , vehicle_id,Creationtime,comment,duration) values (?,?,?,?,?,Getdate(),?,?) ", [$starttime,$fenceendtime,$fencealerttype,1, $V_id,$fencecomments,$fenceduration]);
            if ($stmt === false) {
                die(json_encode(["message" => "Error preparing insert SQL statement", "errors" => sqlsrv_errors()]));
            }
            $insert = sqlsrv_execute($stmt);

            if ($insert) {
                $arr["message"] = "Services successfully Updated";
                $arr["success"] = true;
            } else {
                $arr["message"] = "Error inserting record";
                $arr["success"] = false;
                $arr["errors"] = sqlsrv_errors();
            }
            
        }
    


    }
    else{
        $arr["message"] = "Field should not be empty";
        $arr["success"] = false;
    }
    
}
else{
    $arr["message"] = "Missing required parameters";
    $arr["success"] = false;
}
echo json_encode($arr);

?>