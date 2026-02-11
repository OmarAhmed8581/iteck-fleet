<?php

require_once('../database.php');

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$data = array();
$connection_crm = crm_connection();

/* Validate input */
if (!isset($_POST['vehicleid']) || empty($_POST['vehicleid'])) {
    echo json_encode([
        'status' => false,
        'message' => 'vehicleid is required'
    ]);
    exit;
}

/* Support single or multiple vehicle IDs */
$vehicleIds = explode(',', $_POST['vehicleid']);
$placeholders = implode(',', array_fill(0, count($vehicleIds), '?'));

$sql = "
    SELECT 
        cd.ComplainNo,
        v.VEH_REG,
        cd.Description,
        cr.Reason_Name,
        cd.Status,
        cd.CreatedAt AS complainlogdate,
        cd.ModifiedAt AS resolutiondate
    FROM ERP_Tracking.dbo.ComplainDetail cd
    INNER JOIN VEHICLES v 
        ON v.V_ID = cd.V_Id
    INNER JOIN Complain_Reason cr 
        ON cr.ReasonId = cd.CategoryId
    WHERE 
        cd.Status IN (1, 4)
        AND cr.ReasonId = 3
        AND v.V_Id IN ($placeholders) order by cd.CreatedAt desc
";

/* Prepare & execute */
$stmt = sqlsrv_prepare($connection_crm, $sql, $vehicleIds);

if (!$stmt || !sqlsrv_execute($stmt)) {
    echo json_encode([
        'status' => false,
        'message' => 'Query execution failed',
        'error' => sqlsrv_errors()
    ]);
    exit;
}

/* Fetch data */
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

    // Format complainlogdate
    $row['complainlogdate'] = (!empty($row['complainlogdate']) && $row['complainlogdate'] instanceof DateTime)
        ? $row['complainlogdate']->format('Y-m-d H:i:s')
        : null;

    // Format resolutiondate
    $row['resolutiondate'] = (!empty($row['resolutiondate']) && $row['resolutiondate'] instanceof DateTime)
        ? $row['resolutiondate']->format('Y-m-d H:i:s')
        : null;

    $data[] = $row;
}

echo json_encode([
    'status' => true,
    'count'  => count($data),
    'data'   => $data
]);


?>