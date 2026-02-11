<?php
include_once 'database.php';

$data=array();

$fleetid = $_GET['fleetid'];

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'REPORTING';
$stmt = sqlsrv_query($connection_tracking, "EXEC sp_FleetReportingSummary ?, ?", [$fleetid,$filter]);

while ($row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) {
    
    $status = '';
    if($filter != 'REPORTING'){
        $vid = $row['VehicleId'];
        $stmt_status = sqlsrv_query($connection_crm, "SELECT  [ComplainId]
            ,[V_Id]
            ,[CategoryId]
            ,[DeptId]
            ,[Status]
            ,[Description]
            ,[Resolution]
            ,[CreatedBy]
            ,[CreatedAt]
            ,[ModifiedBy]
            ,[ModifiedAt]
            ,[CallStatus]
            ,[ComplainNo]
        FROM [ERP_Tracking].[dbo].[ComplainDetail]
        where V_Id = ? and Status  = 1 and CategoryId = 3", [$vid]);
        $row_status = sqlsrv_fetch_array( $stmt_status, SQLSRV_FETCH_ASSOC);
        // query has rows then set status
        if($row_status){
            $status = 'Complain Log set';
        }else{
            $status = 'Complain log not set';
        }
    }

    $data[] = [
            "VehicleId" => $row['VehicleId'],
            "VEH_REG" => $row['VEH_REG'],
            "GpsTime" => isset($row['GpsTime']) ? $row['GpsTime']->format('Y-m-d H:i:s') : null,
            "Y" => $row['Y'],
            "X" => $row['X'],
            "Speed" => $row['Speed'],
            "Ignition" => $row['Ignition'],
            "Status" => $status
    ];

}

echo json_encode($data);
?>