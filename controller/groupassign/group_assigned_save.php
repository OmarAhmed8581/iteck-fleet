<?php 
require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbhandle = crm_connection();

// Validate required POST data
if (!isset($_POST['WebTrackId'], $_POST['WebTrackPassword'], $_POST['IsEnabled'], $_POST['FleetTypeId'], $_POST['GroupLimit'], $_POST['fleetid'], $_POST['veh_id'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid input data", "status" => false]);
    exit();
}

// Prepare data for insertion
$webTrackId = $_POST['WebTrackId'];
$webTrackPassword = $_POST['WebTrackPassword'];
$isEnabled = $_POST['IsEnabled'];
$fleetTypeId = $_POST['FleetTypeId'];
$groupLimit = $_POST['GroupLimit'];
$fleetId = $_POST['fleetid'];
$veh_id = $_POST['veh_id'];
$reports = $_POST['reports'];

$veh_id = explode(",", $veh_id); // Convert comma-separated string to an array

// Get the FleetGroupLimit for the provided FleetId
$fleetSql = "SELECT GroupLimit FROM FleetLogin WHERE FleetId = ?";
$fleetParams = [$fleetId];
$fleetStmt = sqlsrv_query($dbhandle, $fleetSql, $fleetParams);


if ($fleetStmt === false) {
    echo json_encode(["message" => "Error fetching GroupLimit", "error" => sqlsrv_errors(), "status" => false]);
    exit();
}

$fleetRow = sqlsrv_fetch_array($fleetStmt, SQLSRV_FETCH_ASSOC);
$fleetGroupLimit = $fleetRow['GroupLimit'] ?? 0;

// Check if WebTrackId already exists
$checkSql = "SELECT COUNT(*) AS Count FROM FleetLogin WHERE WebTrackId = ?";
$checkParams = [$webTrackId];
$checkStmt = sqlsrv_query($dbhandle, $checkSql, $checkParams);

if ($checkStmt === false) {
    echo json_encode(["message" => "Error checking WebTrackId", "error" => sqlsrv_errors(), "status" => false]);
    exit();
}

$row = sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC);
if ($row['Count'] > 0) {
    echo json_encode(["message" => "Username already exists", "status" => false]);
    exit();
}

// Check GroupLimit against FleetGroupAssigned
$groupCheckSql = "SELECT COUNT(AssignFleetId) AS AssignedCount FROM FleetGroupAssigned WHERE FleetId = ?";
$groupCheckParams = [$fleetId];
$groupCheckStmt = sqlsrv_query($dbhandle, $groupCheckSql, $groupCheckParams);

if ($groupCheckStmt === false) {
    echo json_encode(["message" => "Error checking assigned groups", "error" => sqlsrv_errors(), "status" => false]);
    exit();
}

$groupRow = sqlsrv_fetch_array($groupCheckStmt, SQLSRV_FETCH_ASSOC);
$assignedCount = $groupRow['AssignedCount'] ?? 0;

if ($assignedCount >= $fleetGroupLimit) {
    echo json_encode(["message" => "GroupLimit exceeded. Cannot assign more fleets.", "status" => false]);
    exit();
}

// Insert into FleetLogin
$insertSql = "INSERT INTO FleetLogin (WebTrackId, WebTrackPassword, IsEnabled, FleetTypeId, GroupLimit, Report, CreationDate, CreatedBy) 
              VALUES (?, ?, ?, ?, ?, ?,GETDATE(), ?);
              SELECT SCOPE_IDENTITY() AS NewFleetId;";
$insertParams = [$webTrackId, $webTrackPassword, $isEnabled, $fleetTypeId, $groupLimit, $reports, $fleetId];
$insertStmt = sqlsrv_query($dbhandle, $insertSql, $insertParams);

if ($insertStmt === false) {
    echo json_encode(["message" => "Error inserting FleetLogin data", "error" => sqlsrv_errors(), "status" => false]);
    exit();
}

// Fetch the new FleetId
$newFleetId = null;
if (sqlsrv_next_result($insertStmt) && $row = sqlsrv_fetch_array($insertStmt, SQLSRV_FETCH_ASSOC)) {
    $newFleetId = $row['NewFleetId'];
}

if ($newFleetId) {
    // Insert into FleetGroupAssigned
    $assignSql = "INSERT INTO FleetGroupAssigned (FleetId, AssignFleetId, CreationDate) VALUES (?, ?, GETDATE())";
    $assignParams = [$fleetId, $newFleetId];
    $assignStmt = sqlsrv_query($dbhandle, $assignSql, $assignParams);

    if ($assignStmt === false) {
        echo json_encode(["message" => "Error assigning group", "error" => sqlsrv_errors(), "status" => false]);
    } else {
        // Insert vehicle ids into FleetVehicles table
        foreach ($veh_id as $vehicle) {
            $vehicleSql = "INSERT INTO FleetVehicles (VehicleId, FleetId, CreationDate, CreatedBy) VALUES (?, ?, GETDATE(), ?)";
            $vehicleParams = [$vehicle, $newFleetId, $fleetId];
            $vehicleStmt = sqlsrv_query($dbhandle, $vehicleSql, $vehicleParams);

            if ($vehicleStmt === false) {
                echo json_encode(["message" => "Error inserting vehicle into FleetVehicles", "error" => sqlsrv_errors(), "status" => false]);
                exit();
            }
        }

        echo json_encode(["message" => "Group assigned successfully", "NewFleetId" => $newFleetId, "status" => true]);
    }
} else {
    echo json_encode(["message" => "Data inserted but could not fetch new FleetId", "status" => false]);
}

?>
