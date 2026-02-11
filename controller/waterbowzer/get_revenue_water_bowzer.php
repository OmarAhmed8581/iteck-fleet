<?php
require_once('../database.php');
header('Access-Control-Allow-Origin: *');


$dbhandle = crm_connection();

$date = $_GET['date'] ?? '';


$sql = "SELECT [plotassignid]
                ,[datekey]
                ,[revenueid]
            FROM [ERP_Tracking].[dbo].[plot_assigned] where datekey = ? ";

$params = [$date];


$stmt = sqlsrv_query($dbhandle, $sql, $params);
$results = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $results[] = $row;
}

header('Content-Type: application/json');
echo json_encode([
    "results" => $results,

]);
?>