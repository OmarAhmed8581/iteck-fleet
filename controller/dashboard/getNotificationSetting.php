<?php
include('../database.php');
$connection_crm = crm_connection();

$fleetid = $_GET['fleetid'];

$response = [
    "status" => "success"
];

// Fetch ALL notification types (get TYPE CODE, not name)
$allTypes = [];
$typesStmt = sqlsrv_query(
    $connection_crm,
    "SELECT NotificationType FROM ERP_Tracking.dbo.NotificationType"
);

while ($row = sqlsrv_fetch_array($typesStmt, SQLSRV_FETCH_ASSOC)) {
    $allTypes[$row['NotificationType']] = 1; // default = 1
}

// Fetch fleet-specific settings
$fleetTypes = [];
$stmt = sqlsrv_query(
    $connection_crm,
    "SELECT Fleetid, ns.IsActive, ns.NotificationType
     FROM ERP_Tracking.dbo.FleetNotificationSetting ns
     WHERE Fleetid = ?",
    [$fleetid]
);

$fleetIdValue = null;

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $fleetIdValue = $row['Fleetid'];
    $fleetTypes[$row['NotificationType']] = $row['IsActive'];
}

// Add FleetId
$response["FleetId"] = $fleetIdValue;

// Build result: only TYPE CODE, no name
foreach ($allTypes as $typeCode => $defaultValue) {
    $response[$typeCode] = isset($fleetTypes[$typeCode])
        ? $fleetTypes[$typeCode]
        : 1; // default
}

echo json_encode($response);
?>
