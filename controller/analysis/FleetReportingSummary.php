<?php
include_once 'database.php';
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
$data=array();

$fleetid = $_POST['fleetid'];

$filter = isset($_POST['filter']) ? $_POST['filter'] : 'REPORTING';
$stmt = sqlsrv_query($connection_tracking, "EXEC sp_FleetReportingSummary ?, ?", [$fleetid,$filter]);

while ($row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) {
    
    $status = '';
    if($filter != 'REPORTING'){
        $vid = $row['VehicleId'];
        $stmt_status = sqlsrv_query($connection_crm, "SELECT  *
        FROM [ERP_Tracking].[dbo].[ComplainDetail]
        where V_Id = ? and Status  = 1 and CategoryId = 3", [$vid]);
        $row_status = sqlsrv_fetch_array( $stmt_status, SQLSRV_FETCH_ASSOC);
        // query has rows then set status
        if($row_status){
            $status = 1;
        }else{
            $status = 0;
        }
    }

    if (isset($row['GpsTime']) && $row['GpsTime'] instanceof DateTime) {
        $row['GpsTime'] = $row['GpsTime']->format('Y-m-d H:i:s');
    } else {
        $row['GpsTime'] = null;
    }

    $row['Status'] = $status;

    $data[] = $row;
}

echo json_encode($data);
?>