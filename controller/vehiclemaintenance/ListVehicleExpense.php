<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


$fleetid = $_POST['fleetid'];
$dbhandle = crm_connection();
$connection_tracking = track_connection();
$sql = "SELECT 
            [expenseid]
            ,[vehicle_reg]
            ,[invoiceamount]
            ,[invoicedocument]
            ,[description],t.[ServicesName],
            creation_time as date
        FROM 
            [Tracking].[dbo].[VehicleExpense] left join  [Tracking].[dbo].[ServicesType] as t on [servicetypeid] = t.ServicesTypeId where creation_by=? order by creation_time desc ";

$params = [];
$params = [$fleetid];
$stmt = sqlsrv_query($connection_tracking, $sql, $params);

if ($stmt === false) {
    echo json_encode(['status' => FALSE, 'data' => []]);
    die;
}

$vehicle_expenses = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $date = $row['date']->format('Y-m-d h:m:s');
    $row['date'] = $date;
    $vehicle_expenses[] = $row;
}

echo json_encode(['status' => TRUE, 'data' => $vehicle_expenses]);
sqlsrv_free_stmt($stmt);
sqlsrv_close($connection_tracking);

?>
