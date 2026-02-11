<?php
session_start();
require_once('../database.php');

// Allow CORS and show errors
header('Access-Control-Allow-Origin: *');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

// Check session FleetId
if (!isset($_SESSION['FleetId'])) {
    echo json_encode(['CLId' => "0", 'details' => []]);
    exit;
}

$dbhandle = crm_connection();
$connection_mobile = mobile_connection();
$connection_crm = crm_connection();

$Fleetid = $_SESSION['FleetId'];
$vehicle_reg = [];

// Get vehicle registrations
$sub_query = "
    SELECT B.VEH_REG
    FROM [ERP_Tracking].[dbo].[FleetVehicles] A WITH (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    INNER JOIN INSTALLATION i ON i.V_ID = B.V_ID 
    INNER JOIN CUSTOMER cust ON i.CUST_ID = cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID = s.VEH_ID 
    WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 
    ORDER BY B.VEH_REG
";

$params = array($Fleetid);
$stmt = sqlsrv_prepare($dbhandle, $sub_query, $params);
if ($stmt && sqlsrv_execute($stmt)) {
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        if (!empty($row['VEH_REG'])) {
            $vehicle_reg[] = "'" . str_replace("'", "''", $row['VEH_REG']) . "'";
        }
    }
}

// If no vehicles found, return early
if (empty($vehicle_reg)) {
    echo json_encode(['NotificationId' => 0, 'details' => [], 'check' => '0']);
    exit;
}

$veh_search_string = implode(',', $vehicle_reg);
$max_notification_id = isset($_GET['max_notification_id']) ? intval($_GET['max_notification_id']) : 0;

if ($max_notification_id === 0) {
    $query = "
        SELECT TOP 50 [NotificationId], [EntryDate], [SentDate], [AppLoginId], 
               [NotificationText], [NotificationTypeId], [NotificationTitle], 
               [Response], [VehicleRegistration], [RecvDate]
        FROM [MobileApp].[dbo].[Notifications] WITH (NOLOCK) 
        WHERE VehicleRegistration IN ($veh_search_string) 
              AND EntryDate >= DATEADD(HOUR, -6, GETDATE())  
        ORDER BY NotificationId DESC
    ";
    $check = '0';
} else {
    $query = "
        SELECT [NotificationId], [EntryDate], [SentDate], [AppLoginId], 
               [NotificationText], [NotificationTypeId], [NotificationTitle], 
               [Response], [VehicleRegistration], [RecvDate]
        FROM [MobileApp].[dbo].[Notifications] WITH (NOLOCK) 
        WHERE VehicleRegistration IN ($veh_search_string) 
              AND NotificationId > $max_notification_id 
        ORDER BY NotificationId ASC
    ";
    $check = '1';
}

// Run query and collect results
$result = sqlsrv_query($connection_mobile, $query);
if ($result === false) {
    echo json_encode(['error' => 'Query failed', 'details' => sqlsrv_errors()]);
    exit;
}

$activeTypes = [];

$q = sqlsrv_query($connection_crm,
    "SELECT NotificationName, isActive FROM ERP_Tracking.dbo.FleetNotificationSetting ns 
    join ERP_Tracking.dbo.NotificationType nt on ns.NotificationType = nt.NotificationType  
    WHERE Fleetid = ?",[$Fleetid]
);

while ($r = sqlsrv_fetch_array($q, SQLSRV_FETCH_ASSOC)) {
    $activeTypes[strtolower($r['NotificationName'])] = $r['isActive'];
}

// echo json_encode($activeTypes);

$detail = [];
$notificationTexts = [];
$firstId = $max_notification_id;

while ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
    
    $firstId = $row['NotificationId'];
    
    $title = $row['NotificationTitle'];
    if($activeTypes ==[]){
        $text = $row['NotificationText'];
        if (!in_array($text, $notificationTexts)) {
    
            $detail[] = [
                'VehicleRegistration' => $row['VehicleRegistration'],
                'NotificationText' => $row['NotificationText'],
                'NotificationTitle' => $row['NotificationTitle'],
            ];
            $notificationTexts[] = $text;
        }
    }
    else{
        // $category = findCategory($title, $activeTypes);


        // if (!in_array($category, $activeTypes)) {
        //     // var_dump($activeTypes);
        //     // echo 'a';
        //     // die;
        //     continue; 
        // }

        $category = trim(strtolower(findCategory($title, $activeTypes)));
        if (!isset($activeTypes[$category]) || $activeTypes[$category] != 1) {
            continue;
        }


        $text = $row['NotificationText'];
        if (!in_array($text, $notificationTexts)) {
    
            $detail[] = [
                'VehicleRegistration' => $row['VehicleRegistration'],
                'NotificationText' => $row['NotificationText'],
                'NotificationTitle' => $row['NotificationTitle'],
                // 'category' => $category
            ];
            $notificationTexts[] = $text;
        }


    }
    

    
}

echo json_encode(['NotificationId' => $firstId, 'details' => $detail, 'check' => $check]);

function findCategory($title, $activeTypes)
{

    
    $titleNorm = strtolower(trim($title));

    // Keyword map with all known variations
    $keywordMap = [
        "igntion on/off" => ["Ignition", "igntion"],  // Ignition ON/OFF
        "battery terminal removal" => ["battery terminal", "battery"],
        "overspeeding alert" => ["overspeed"],
        "city/fence exit" => ["city/fence", "fence exit", "city exit"],
        "customize geofence" => ["customize geofence", "cutomize geofence", "geofence"],
        "vehicles maintenance" => [
            "maintenance", "services", "service", 
            "tyre", "oil", "tune", "vehicles services"
        ]
    ];

    // match only active types
    foreach ($activeTypes as $type => $status) {
        $typeKey = strtolower(trim($type));

        if (!isset($keywordMap[$typeKey])) {
            continue;
        }

        foreach ($keywordMap[$typeKey] as $keyword) {
            if (stripos($titleNorm, trim($keyword)) !== false) {
                return $type;
            }
        }
    }

    return "others";
}


?>