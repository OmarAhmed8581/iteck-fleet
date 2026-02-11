<?php

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$connection_crm = crm_connection();

$data = array();
function getAlertTypes($connection_crm) {
    $data = array();
    $stmt = "SELECT  [fleeteventtypeid]
    ,[fleeteventtype] FROM [ERP_Tracking].[dbo].[FleetEventAlertType]";
    $query = sqlsrv_query($connection_crm, $stmt);
    if($query === false ) {
         die( print_r( sqlsrv_errors(), true));
    }
    while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
        $data[] = $row;
    }
    return $data;
}

echo json_encode(getAlertTypes($connection_crm));

?>