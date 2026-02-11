<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
http_response_code(200);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once('../database.php');

$connection_tracking = track_connection();
$connection_crm = crm_connection();

$arr = ["message" => "", "success" => false];

$type = $_POST['type'] ?? null;

if ($type) {
    switch ($type) {
        case 'view':
            view($connection_crm, $arr);
            break;
        case 'create':
            saveFleetSetting($connection_crm, $arr);
            break;
        default:
            $arr["message"] = "Invalid type specified.";
    }
} else {
    $arr["message"] = "Type parameter is required.";
}

// ============================= VIEW =============================
function view($connection_crm, &$arr) {
    $fleetid = $_POST['FleetId'] ?? null;

    if (!$fleetid) {
        $arr["message"] = "Fleet ID is required.";
        return;
    }

    $sql = "SELECT [settingid], [fleetid], [polygoncolor], [zonecolor], [kmlfile], 
            [profileurl], [defaultmap], [icon], [themeswitch], [zonealert],modeswitch
            FROM [ERP_Tracking].[dbo].[Fleetsetting]
            WHERE fleetid = ?";
    $stmt = sqlsrv_prepare($connection_crm, $sql, [$fleetid]);

    if (!$stmt || !sqlsrv_execute($stmt)) {
        $arr["message"] = "Query execution failed.";
        $arr["errors"] = sqlsrv_errors();
        return;
    }

    $data = [];
    while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $kmlFiles = !empty($result['kmlfile']) ? array_map('trim', explode(',', $result['kmlfile'])) : [];

        $data[] = [
            "settingid" => $result['settingid'],
            "fleetid" => $result['fleetid'],
            "polygoncolor" => $result['polygoncolor'],
            "zonecolor" => $result['zonecolor'],
            "kmlfile" => $kmlFiles,
            "profileurl"  => $result['profileurl'],
            "defaultmap" => $result['defaultmap'],
            "icon" => $result['icon'],
            "themeswitch" => $result['themeswitch'],
            "zonealert" => $result['zonealert'],
            "modeswitch" => $result['modeswitch'],
        ];
    }

    if (empty($data)) {

        $data[] = [
            "settingid" => 0,
            "fleetid" => $fleetid,
            "polygoncolor" => '#1b71a7',
            "zonecolor" => '#c30404',
            "kmlfile" => '',
            "profileurl"  => '',
            "defaultmap" => '',
            "icon" => 1,
            "themeswitch" => 1,
            "zonealert" => 0,
            "modeswitch" => 0,
        ];

        $arr["data"] = $data;
        $arr["message"] = "Data retrieved successfully.";
        $arr["success"] = true;

    } else {
        $arr["data"] = $data;
        $arr["message"] = "Data retrieved successfully.";
        $arr["success"] = true;
    }
}

// ============================= CREATE/UPDATE =============================

function saveFleetSetting($connection_crm, &$arr) {
    $fleetid      = $_POST['FleetId']      ?? null;
    $polygoncolor = $_POST['polygoncolor'] ?? null;
    $zonecolor    = $_POST['zonecolor']    ?? null;
    $kmlfile      = $_FILES['kmlfile']     ?? null;
    $profileurl   = $_FILES['profileurl']  ?? null;
    $defaultmap   = $_POST['defaultmap']   ?? null;
    $icon         = $_POST['icon']         ?? null;
    $themeswitch  = $_POST['themeswitch']  ?? null;
    $modeswitch  = $_POST['modeswitch']  ?? 0;
    // $zonealert    = 0;

    if (!$fleetid) {
        $arr["message"] = "fleetid is required.";
        return;
    }

    // Check if fleetid already exists
    $stmt = sqlsrv_prepare($connection_crm,
        "SELECT kmlfile, profileurl FROM [ERP_Tracking].[dbo].[Fleetsetting] WHERE fleetid = ?",
        [$fleetid]
    );
    sqlsrv_execute($stmt);
    $existing = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // --- Handle KML file(s) ---
    if (!empty($kmlfile['name'])) {
        $storedFilenames = handleKmlUploads($kmlfile, $fleetid, $arr);
        if (!$storedFilenames) return;
    } else {
        $storedFilenames = !empty($existing['kmlfile']) ? explode(',', $existing['kmlfile']) : [];
    }
    $filenamesCSV = implode(',', $storedFilenames);

    // --- Handle profile image ---
    if (!empty($profileurl['name'])) {
        $profilePath = handleProfileUpload($profileurl, $fleetid, $arr);
        if (!$profilePath) return;
    } else {
        $profilePath = $existing['profileurl'] ?? null;
    }

    // --- Insert or Update ---
    if ($existing) {
        // Update
        $sql = "UPDATE [ERP_Tracking].[dbo].[Fleetsetting] 
                SET [polygoncolor] = ?, [zonecolor] = ?, [kmlfile] = ?, [profileurl] = ?, [defaultmap] = ?, [icon] = ?, [themeswitch] = ?,modeswitch=?
                WHERE [fleetid] = ?";
        $params = [$polygoncolor, $zonecolor, $filenamesCSV, $profilePath, $defaultmap, $icon, $themeswitch,$modeswitch, $fleetid];
        $action = "updated";
    } else {
        // Insert
        // if (empty($kmlfile['name'])) {
        //     $arr["message"] = "kmlfile is required for new fleet.";
        //     return;
        // }
        // echo $filenamesCSV;
        // die;
        $sql = "INSERT INTO [ERP_Tracking].[dbo].[Fleetsetting] 
                ([fleetid], [polygoncolor], [zonecolor], [kmlfile], [profileurl], [defaultmap], [icon], [themeswitch],modeswitch) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?,?)";
        $params = [$fleetid, $polygoncolor, $zonecolor, $filenamesCSV, $profilePath, $defaultmap, $icon, $themeswitch,$modeswitch];
        $action = "created";
    }

    $stmt = sqlsrv_prepare($connection_crm, $sql, $params);

    if (sqlsrv_execute($stmt)) {
        $arr["message"] = "Setting {$action} successfully.";
        $arr["success"] = true;
    } else {
        $arr["message"] = "Failed to {$action} setting.";
        $arr["errors"] = sqlsrv_errors();
    }
}

// ============================= FILE UPLOAD HANDLER =============================
function handleKmlUploads($kmlfile, $fleetid, &$arr) {
    $uploadDir = 'kmlfilesupload/' . $fleetid . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $storedFilenames = [];
    $isMultiple = is_array($kmlfile['name']);
    $fileCount = $isMultiple ? count($kmlfile['name']) : 1;
    // var_dump($kmlfile);
    // die;
    for ($i = 0; $i < $fileCount; $i++) {
        $name = $isMultiple ? $kmlfile['name'][$i] : $kmlfile['name'];
        $tmpName = $isMultiple ? $kmlfile['tmp_name'][$i] : $kmlfile['tmp_name'];
        $error = $isMultiple ? $kmlfile['error'][$i] : $kmlfile['error'];

        if ($error !== UPLOAD_ERR_OK) {
            $arr["message"] = "Upload error for file: $name";
            return false;
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['kml', 'kmz'])) {
            $arr["message"] = "Invalid file extension for: $name";
            return false;
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_.-]/', '', basename($name));
        $uploadPath = $uploadDir . $safeName;

        if (!move_uploaded_file($tmpName, $uploadPath)) {
            $arr["message"] = "Failed to move file: $safeName";
            return false;
        }

        $storedFilenames[] = $safeName;
    }

    return $storedFilenames;
}

// ============================= FILE UPLOAD HANDLER FOR PROFILE =============================
function handleProfileUpload($profileurl, $fleetid, &$arr) {
    $uploadDir = 'fleetprofile/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $name = $profileurl['name'];
    $tmpName = $profileurl['tmp_name'];
    $error = $profileurl['error'];

    if ($error !== UPLOAD_ERR_OK) {
        $arr["message"] = "Upload error for profile image.";
        return false;
    }

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $arr["message"] = "Invalid profile image format. Only JPG and PNG allowed.";
        return false;
    }

    // Fleetid.ext (unique per fleet)
    $safeName = $fleetid . '.' . $ext;
    $uploadPath = $uploadDir . $safeName;

    if (!move_uploaded_file($tmpName, $uploadPath)) {
        $arr["message"] = "Failed to move profile image.";
        return false;
    }

    return $uploadPath; // Path for DB storage
}


echo json_encode($arr);
?>
