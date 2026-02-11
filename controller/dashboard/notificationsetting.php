<?php

require_once('../database.php');
$connection_crm = crm_connection();

// Read JSON body
$raw = file_get_contents("php://input");
$input = json_decode($raw, true);

$fleetid = $input['fleetid'];
$settings = $input['settings'];   

$responseSettings = [];

foreach ($settings as $notificationType => $isActive) {

    $check_stmt = sqlsrv_query(
        $connection_crm,
        "SELECT 1 FROM ERP_Tracking.dbo.FleetNotificationSetting 
         WHERE Fleetid = ? AND NotificationType = ?",
        [$fleetid, $notificationType]
    );

    if (sqlsrv_has_rows($check_stmt)) {
        // UPDATE
        $stmt = sqlsrv_query(
            $connection_crm,
            "UPDATE ERP_Tracking.dbo.FleetNotificationSetting 
             SET IsActive = ? 
             WHERE Fleetid = ? AND NotificationType = ?",
            [$isActive, $fleetid, $notificationType]
        );
    } else {
        // INSERT
        $stmt = sqlsrv_query(
            $connection_crm,
            "INSERT INTO ERP_Tracking.dbo.FleetNotificationSetting 
             (Fleetid, NotificationType, IsActive)
             VALUES (?, ?, ?)",
            [$fleetid, $notificationType, $isActive]
        );
    }

    if ($stmt === false) {
        echo json_encode([
            "status" => "error",
            "message" => sqlsrv_errors()
        ]);
        exit();
    }

}

echo json_encode([
    "status" => "success",
    "message" => "Settings updated successfully"
]);
?>
