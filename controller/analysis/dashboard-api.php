<?php

include_once 'database.php';

header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$data=array();

$fleetid = $_POST['fleetid'];
$filter = $_POST['filter'] ?? '';
$veh_ids_str = $_POST['veh_ids'] ;
$top5VehiclesCost =[];


if ($veh_ids_str=='All'){


    $query  = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0  ORDER BY VEH_REG
        ";
        $vehicle_id = array();
        $params=array($fleetid);
        $stmt = sqlsrv_prepare($connection_crm, $query, $params);
        $data=array();
        if($stmt && sqlsrv_execute($stmt))
        { 
            while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
                array_push($vehicle_id,(string) $row["V_ID"]);
            }

        }

        $veh_ids_str = join(",",$vehicle_id);
}




$stmt = sqlsrv_query($connection_tracking, "EXEC sp_GetFleetVehicleStatusCounts ?", [$fleetid]);
$stmt2 = sqlsrv_query($connection_tracking, "exec GetTop5FleetVehiclesCost ?, ?", [$veh_ids_str,$filter]);

if (!$stmt2) {
    die(print_r(sqlsrv_errors(), true));
}

while ($row2 = sqlsrv_fetch_array( $stmt2, SQLSRV_FETCH_ASSOC)) {
    $top5VehiclesCost[] = $row2;
}

while ($row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) {
    
    $data = [
            "TotalVehicleCount" => $row['TotalVehicleCount'],
            "MoveCount" => $row['MoveCount'],
            "IdleCount" => $row['IdleCount'],
            "StopCount" => $row['StopCount'],
            "NRCount" => $row['NRCount'],
            "OverspeedCount" => $row['OverspeedCount'],
            "OverspeedThreshold" => $row['OverspeedThreshold'],
            "FleetUtilizationPercent" => $row['FleetUtilizationPercent'],
            "ReportingVehiclePercent" => $row['ReportingVehiclePercent'],
            "Top5VehiclesCost" => $top5VehiclesCost,
    ];

}


// Paymenoutstanding


$data['paymentoutstanding']['Within_30_Days']=0;
$data['paymentoutstanding']['More_Than_30_Days']=0;

$stmt3 = sqlsrv_query($connection_crm, "SELECT
    COUNT(CASE WHEN Days_Since_Installation <= 30 THEN 1 END) AS Within_30_Days,
    COUNT(CASE WHEN Days_Since_Installation > 30 THEN 1 END)  AS More_Than_30_Days
FROM ERP_Tracking.dbo.SalesGridVehicles
WHERE V_id IN ($veh_ids_str)");
if (!$stmt2) {
    die(print_r(sqlsrv_errors(), true));
}

while ($row3 = sqlsrv_fetch_array( $stmt3, SQLSRV_FETCH_ASSOC)) {
   $data['paymentoutstanding'] = $row3;
}




$stmt_month = sqlsrv_query($connection_tracking, "SELECT 
    CASE 
        WHEN DateKey >= DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()), 0)
            THEN '1'   -- Current Month
        ELSE '0'       -- Previous Month
    END AS MonthStatus,
    DateKey,
    ROUND(SUM(Distance), 0)   AS totaldistance,
    ROUND(SUM(FuelBurned), 0) AS totalfuelburned,
    ROUND(SUM(FuelCost), 0)   AS totalfuelcost
    FROM [Tracking].[dbo].[VehicleSummary]
    WHERE VehicleId IN ($veh_ids_str)
    AND DateKey >= DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()) - 1, 0)
    AND DateKey <  DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()) + 1, 0)
    GROUP BY 
        DateKey,
        CASE 
            WHEN DateKey >= DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()), 0)
                THEN '1'
            ELSE '0'
        END
    ORDER BY DateKey");


$todayDay = date('d'); // e.g., 22

$data['CurrentMonthTotalDistance'] = $data['CurrentMonthTotalFuelBurned'] = $data['CurrentMonthTotalFuelCost'] = 0;
$data['PreviousMonthTotalDistance'] = $data['PreviousMonthTotalFuelBurned'] = $data['PreviousMonthTotalFuelCost'] = 0;

while ($row_month = sqlsrv_fetch_array($stmt_month, SQLSRV_FETCH_ASSOC)) {
    $date = $row_month['DateKey']->format('Y-m-d');
    $dayOfMonth = (int)$row_month['DateKey']->format('d');

    if($row_month['MonthStatus'] == '1'){
        // Current month totals only up to yesterday
        if($dayOfMonth < $todayDay){
            $data['CurrentMonthTotalDistance'] += $row_month['totaldistance'];
            $data['CurrentMonthTotalFuelBurned'] += $row_month['totalfuelburned'];
            $data['CurrentMonthTotalFuelCost'] += $row_month['totalfuelcost'];
        }

        $data['current_month'][] = [
            "DateKey" => $date,
            "TotalDistance" => $row_month['totaldistance'],
            "TotalFuelBurned" => $row_month['totalfuelburned'],
            "TotalFuelCost" => $row_month['totalfuelcost'],
        ];

    } else {
        // Previous month totals up to same day as current month
        if($dayOfMonth < $todayDay){
            $data['PreviousMonthTotalDistance'] += $row_month['totaldistance'];
            $data['PreviousMonthTotalFuelBurned'] += $row_month['totalfuelburned'];
            $data['PreviousMonthTotalFuelCost'] += $row_month['totalfuelcost'];
        }

        $data['previous_month'][] = [
            "DateKey" => $date,
            "TotalDistance" => $row_month['totaldistance'],
            "TotalFuelBurned" => $row_month['totalfuelburned'],
            "TotalFuelCost" => $row_month['totalfuelcost'],
        ];
    }
}

if($row_month){
$data['CurrentMonthAvgDistance'] = round($data['CurrentMonthTotalDistance']/count($data['current_month']),2);
$data['PreviousMonthAvgDistance'] = round($data['PreviousMonthTotalDistance']/count($data['previous_month']),2);

}

$total_warning_count = 0;
$data['TotalDistance'] = 0;
$data['TotalFuelBurned'] = 0;
$data['TotalFuelCost'] = 0;
if($filter == 'Y'){
    $stmt_warning = sqlsrv_query($connection_tracking, "

        WITH Hours AS (
            SELECT 0 AS HourOfDay UNION ALL
            SELECT 1 UNION ALL
            SELECT 2 UNION ALL
            SELECT 3 UNION ALL
            SELECT 4 UNION ALL
            SELECT 5 UNION ALL
            SELECT 6 UNION ALL
            SELECT 7 UNION ALL
            SELECT 8 UNION ALL
            SELECT 9 UNION ALL
            SELECT 10 UNION ALL
            SELECT 11 UNION ALL
            SELECT 12 UNION ALL
            SELECT 13 UNION ALL
            SELECT 14 UNION ALL
            SELECT 15 UNION ALL
            SELECT 16 UNION ALL
            SELECT 17 UNION ALL
            SELECT 18 UNION ALL
            SELECT 19 UNION ALL
            SELECT 20 UNION ALL
            SELECT 21 UNION ALL
            SELECT 22 UNION ALL
            SELECT 23
        )
        SELECT 
            h.HourOfDay,
            ISNULL(COUNT(c.[WarningId]), 0) AS WarningCount
        FROM Hours h
        LEFT JOIN [Tracking].[dbo].[ConsoleWarning] c
            ON h.HourOfDay = DATEPART(HOUR, c.[CreationTime])
        AND c.[VehicleId] in ($veh_ids_str)
        AND CAST(c.[CreationTime] AS DATE) = CAST(DATEADD(DAY, -1, GETDATE()) AS DATE)
        GROUP BY h.HourOfDay
        ORDER BY h.HourOfDay");
    $warningsByHour = []; 

    while ($row_w = sqlsrv_fetch_array($stmt_warning, SQLSRV_FETCH_ASSOC)) {
        $hour = (int)$row_w['HourOfDay'];
        $warningsByHour[$hour] = (int)$row_w['WarningCount'];
    }


    $stmt3 = sqlsrv_query($connection_tracking, "WITH OneDate AS (
            SELECT TOP 1 Datekey
            FROM [Tracking].[dbo].[HourlyCalculation] WITH (NOLOCK)
        ),
        Hours AS (
            SELECT 0 AS [Hour]
            UNION ALL
            SELECT [Hour] + 1
            FROM Hours
            WHERE [Hour] < 23
        )
        SELECT
            d.Datekey,
            h.[Hour],
            ISNULL(SUM(hc.Distance), 0)   AS TotalDistance,
            ISNULL(SUM(hc.FuelBurned), 0) AS TotalFuelBurned,
            ISNULL(SUM(hc.FuelCost), 0)   AS TotalFuelCost
        FROM OneDate d
        CROSS JOIN Hours h
        LEFT JOIN [Tracking].[dbo].[HourlyCalculation] hc WITH (NOLOCK)
            ON hc.Datekey = d.Datekey
        AND hc.[Hour] = h.[Hour]
        AND hc.VehicleId IN ($veh_ids_str)  
        GROUP BY d.Datekey, h.[Hour]
        ORDER BY h.[Hour]
        OPTION (MAXRECURSION 24)");

    

    while ($row3 = sqlsrv_fetch_array( $stmt3, SQLSRV_FETCH_ASSOC)) {
        $hour = (int)$row3['Hour'];

        $warning_count = $warningsByHour[$hour] ?? 0;

        $data['TotalDistance'] += $row3['TotalDistance'];
        $data['TotalFuelBurned'] += $row3['TotalFuelBurned'];
        $data['TotalFuelCost'] += $row3['TotalFuelCost'];
        
        $data['hourly_data'][] = [
            "Hour" => $row3['Hour'],
            "Distance" => round($row3['TotalDistance'],2),
            "FuelBurned" => round($row3['TotalFuelBurned'],2),
            "FuelCost" => round($row3['TotalFuelCost'],2),
            "Warning count" => $warning_count
        ];
        $total_warning_count += $warning_count;
    }

}else if($filter == 'M'){
    $data['TotalDistance'] = $data['CurrentMonthTotalDistance'];
    $data['TotalFuelBurned'] = $data['CurrentMonthTotalFuelBurned'];
    $data['TotalFuelCost'] = $data['CurrentMonthTotalFuelCost'];
    $warningsByDate = warningCount($connection_tracking, -31, $veh_ids_str);
    $st = date('Y-m-d', strtotime('-31 days'));
    $et = date('Y-m-d', strtotime('-1 days'));
    foreach ($data['previous_month'] as $cm) {

        if ($cm['DateKey'] >= $st && $cm['DateKey'] <= $et) {
            $dateKey = $cm['DateKey'];
            $warning_count = $warningsByDate[$dateKey] ?? 0;

            $data['monthly_data'][] = [
                "DateKey" => $dateKey,
                "TotalDistance" => $cm['TotalDistance'],
                "TotalFuelBurned" => $cm['TotalFuelBurned'],
                "TotalFuelCost" => $cm['TotalFuelCost'],
                "Warning count" => $warning_count
            ];
            $total_warning_count += $warning_count;
        }
    }
    foreach ($data['current_month'] as $cm) {

        if ($cm['DateKey'] >= $st && $cm['DateKey'] <= $et) {
            $dateKey = $cm['DateKey'];
            $warning_count = $warningsByDate[$dateKey] ?? 0;

            $data['monthly_data'][] = [
                "DateKey" => $dateKey,
                "TotalDistance" => $cm['TotalDistance'],
                "TotalFuelBurned" => $cm['TotalFuelBurned'],
                "TotalFuelCost" => $cm['TotalFuelCost'],
                "Warning count" => $warning_count
            ];
            $total_warning_count += $warning_count;
        }
    }


}else if($filter == 'W'){
    $st = date('Y-m-d', strtotime('-7 days'));
    $et = date('Y-m-d', strtotime('-1 days'));
    
    $warningsByDate  = warningCount($connection_tracking, -7,$veh_ids_str); // Preload warnings for last 7 days
    foreach ($data['previous_month'] as $cm) {

        if ($cm['DateKey'] >= $st && $cm['DateKey'] <= $et) {
            
            $dateKey = $cm['DateKey'];
            $warning_count = $warningsByDate[$dateKey] ?? 0;

            $data['TotalDistance'] += $cm['TotalDistance'];
            $data['TotalFuelBurned'] += $cm['TotalFuelBurned'];
            $data['TotalFuelCost'] += $cm['TotalFuelCost'];

            $data['weekly_data'][] = [
                "DateKey" => $dateKey,
                "TotalDistance" => $cm['TotalDistance'],
                "TotalFuelBurned" => $cm['TotalFuelBurned'],
                "TotalFuelCost" => $cm['TotalFuelCost'],
                "Warning count" => $warning_count
            ];
            $total_warning_count += $warning_count;
        }
    }
    foreach ($data['current_month'] as $cm) {

        if ($cm['DateKey'] >= $st && $cm['DateKey'] <= $et) {

            $dateKey = $cm['DateKey'];
            $warning_count = $warningsByDate[$dateKey] ?? 0;

            $data['TotalDistance'] += $cm['TotalDistance'];
            $data['TotalFuelBurned'] += $cm['TotalFuelBurned'];
            $data['TotalFuelCost'] += $cm['TotalFuelCost'];

            $data['weekly_data'][] = [
                "DateKey" => $dateKey,
                "TotalDistance" => $cm['TotalDistance'],
                "TotalFuelBurned" => $cm['TotalFuelBurned'],
                "TotalFuelCost" => $cm['TotalFuelCost'],
                "Warning count" => $warning_count
            ];
            $total_warning_count += $warning_count;
        }
    }
    
}else{
    die("Invalid filter");
}


$data['TotalDistance'] = round($data['TotalDistance'], 2);
$data['TotalFuelBurned'] = round($data['TotalFuelBurned'], 2);
$data['TotalFuelCost'] = round($data['TotalFuelCost'], 2);
$data['TotalWarningCount'] = $total_warning_count;
echo json_encode($data);


function warningCount($connection_tracking,$day,$veh_ids_str){
    $stmt = sqlsrv_query($connection_tracking, "
        DECLARE @StartDate DATE = DATEADD(DAY, ?, CAST(GETDATE() AS DATE));  -- 30 days ago
        DECLARE @EndDate DATE = DATEADD(DAY, -1, CAST(GETDATE() AS DATE));    -- yesterday

        ;WITH DateKey AS (
            SELECT @StartDate AS FullDate
            UNION ALL
            SELECT DATEADD(DAY, 1, FullDate)
            FROM DateKey
            WHERE DATEADD(DAY, 1, FullDate) <= @EndDate
        )
        SELECT 
            dk.FullDate,
            ISNULL(COUNT(c.[WarningId]), 0) AS WarningCount
        FROM DateKey dk
        LEFT JOIN [Tracking].[dbo].[ConsoleWarning] c
            ON CAST(c.[CreationTime] AS DATE) = dk.FullDate
        AND c.[VehicleId] IN ($veh_ids_str)
        GROUP BY dk.FullDate
        ORDER BY dk.FullDate
        ", [$day]);

    $warnings = [];
    while ($row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) {
        $date = $row['FullDate']->format('Y-m-d');
        $warnings[$date] = (int)$row['WarningCount'];
    }

    return $warnings;
}
?>