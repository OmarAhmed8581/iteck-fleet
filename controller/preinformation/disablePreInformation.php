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
if (isset($_POST['preinformationid'])){
    $preinformationid = $_POST['preinformationid'];
    
    $stmt = sqlsrv_prepare($appdbhandle1, "update [Tracking].[dbo].[PreInformation] set is_active =?, status=? where preinformationid = ? ", [0,2, $preinformationid]);
    $update = sqlsrv_execute($stmt);
    if ($stmt === false) {
        die(json_encode(["message" => "Error preparing update SQL statement", "errors" => sqlsrv_errors()]));
    }
    if($update){
        $arr["message"] = "Services disabled successfully";
        $arr["success"]=true;
    }else{
        $arr["message"] = "Error updating record";
        $arr["success"]=false;
        $arr["errors"] = sqlsrv_errors();
    } 
}else {
    $arr["message"] = "Missing required parameters";
    $arr["success"] = false;
}
echo json_encode($arr);

?>