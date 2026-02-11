<?php

session_start();
require_once('../database.php');
$dbhandle = crm_connection();
header('Access-Control-Allow-Origin: *');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);

if(!array_key_exists('FleetId',$_SESSION)){
    $response['status']=false;
    $response['messages']='Session Expired Please reload the pages.';
    header('Content-type: application/json');
    echo json_encode($response);
    die;
}

$Fleetid=$_SESSION['FleetId'];
$enable=$_GET['enable'];
$checkSql = "SELECT COUNT(*) AS cnt FROM [ERP_Tracking].[dbo].[FleetEnableAlert] WHERE [Fleetid] = ?";
$params = array($Fleetid);
$stmt = sqlsrv_query($dbhandle, $checkSql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($row['cnt'] > 0) {
    // Fleetid exists, perform an update
    $updateSql = "UPDATE [ERP_Tracking].[dbo].[FleetEnableAlert]
                  SET [enable] = ?
                  WHERE [Fleetid] = ?";
    // echo $updateSql;
    // die;
    $updateParams = array($enable, $Fleetid);

    $updateStmt = sqlsrv_query($dbhandle, $updateSql, $updateParams);

    if ($updateStmt === false) {
        $response['status']=false;
        $response['messages']=sqlsrv_errors();
    } else {
        if($enable=='1'){
            $response['status']=true;
            $response['messages']='Alert enable successfully.';
        }
        else{
            $response['status']=true;
            $response['messages']='Alert disable successfully.';
        }
       
    }
} else {
    $insertSql = "INSERT INTO [ERP_Tracking].[dbo].[FleetEnableAlert] ([Fleetid], [enable])
                  VALUES (?, ?)";
    $insertParams = array($Fleetid, $enable);

    $insertStmt = sqlsrv_query($dbhandle, $insertSql, $insertParams);

    if ($insertStmt === false) {
        $response['status']=false;
        $response['messages']=sqlsrv_errors();
    } else {

        if($enable=='1'){
            $response['status']=true;
            $response['messages']='Alert enable successfully.';
        }
        else{
            $response['status']=true;
            $response['messages']='Alert disable successfully.';
        }
    }
}
header('Content-type: application/json');
echo json_encode($response);




?>