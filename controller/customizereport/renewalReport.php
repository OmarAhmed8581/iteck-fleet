<?php
 header("Access-Control-Allow-Origin: *");
 header("Content-Type: application/json"); 
 require_once('../database.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$conn = crm_connection();

$arr = [
    "message" => "",
    "status" => false
];
$reportid = $_POST['reportid'] ?? null;

if (!$reportid) {
    $arr['message'] = "Report ID is required!";
} else {
    // Fetch the report
    $stmt = sqlsrv_prepare($conn, 
        "SELECT * FROM [ERP_Tracking].[dbo].[CustomizeReport] WITH (NOLOCK) WHERE customizereportid = ?", 
        [$reportid]
    );
    sqlsrv_execute($stmt);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    if (!$row) {
        // No record found
        $arr['message'] = "No report found by id: $reportid";
    } else {
        // Record exists, continue logic
        $limitExceed = getReportLimit($conn, $row['fleetid']);

        $now = new DateTime('today', new DateTimeZone('Asia/Karachi'));

        $expiredate = (clone $now)->modify('+30 days')->format('Y-m-d');

        $isActive = 1;

        $nextsenddate = '';
        $schedule = strtolower(trim($row['schedule']));

        if ($schedule === 'daily') {
            $nextsenddate = (clone $now)
                ->modify('+1 day')
                ->format('Y-m-d H:i:s');

        } elseif ($schedule === 'weekly') {
            $nextsenddate = (clone $now)
                ->modify('+7 days')
                ->format('Y-m-d H:i:s');

        } else {
            $arr['message'] = 'Invalid Schedule';
            echo json_encode($arr);
            exit;
        }

                
        if($limitExceed){
            $arr['message'] = "Report limit exceeded for customer";
        }else{
            $stmt = sqlsrv_prepare($conn, "UPDATE [ERP_Tracking].[dbo].[CustomizeReport] 
                    SET isActive = ?, expiredate = ?, nextsenddate = ?
                    WHERE customizereportid = ?",[$isActive,$expiredate,$nextsenddate,$reportid]);

            if ($stmt && sqlsrv_execute($stmt)) {
                $arr['message'] = "Renewal Reported created successfully";
                $arr['status'] = true;
            } else {
                $arr['message'] = "Query execution failed";
            }
        }
    }
}


function getReportLimit($conn,$fleetid){
    $limitExceed = false;
    $stmt = sqlsrv_prepare($conn, "select count(customizereportid) AS total from [ERP_Tracking].[dbo].[CustomizeReport] where fleetid = ? and isActive = 1", [$fleetid]);
    sqlsrv_execute($stmt);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $total = $row['total'];
    if($total >= 5){
        $limitExceed = true;
    }

    return $limitExceed;
}
echo json_encode($arr);
?>