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
if (!isset($_POST['fleetid'])) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid input data", "status" => false]);
    exit();
}


// Report
$joinSql = "
   SELECT [reportid],[reportname]  FROM [ERP_Tracking].[dbo].[FleetReport]";

$joinStmt = sqlsrv_query($dbhandle, $joinSql);

// Fetch the results
$reportdetails = array();
while ($row = sqlsrv_fetch_array($joinStmt, SQLSRV_FETCH_ASSOC)) {
    $temp=array();
    $temp['reportid'] = $row['reportid'];
    $temp['reportname'] = $row['reportname'];
    
    array_push($reportdetails, $temp);
}
    


$fleetId = $_POST['fleetid'];
$fleetSql = "SELECT assignfleetid FROM FleetGroupAssigned WHERE fleetid = ?";
$fleetParams = [$fleetId];
$fleetStmt = sqlsrv_query($dbhandle, $fleetSql, $fleetParams);

$assignfleetid = array();

while ($row = sqlsrv_fetch_array($fleetStmt, SQLSRV_FETCH_ASSOC)) {
    // $vehicle_expenses[] = $row;
    array_push($assignfleetid,$row['assignfleetid']);
}


if (count($assignfleetid) == 0) {
    echo json_encode(["message" => "No assigned fleets found", "assignedFleetDetails" => [],"report"=>$reportdetails,"status" => true]);
    exit();
}


$assignedFleetIds = implode(",", $assignfleetid);


$joinSql = "
    SELECT  fleetid ,  WebTrackId , WebTrackPassword , IsEnabled ,  FleetTypeId ,  GroupLimit from  FleetLogin where  FleetId IN ($assignedFleetIds)
";




$joinParams = [$fleetId];
$joinStmt = sqlsrv_query($dbhandle, $joinSql, $joinParams);

// Fetch the results
$assignedFleetDetails = array();
while ($row = sqlsrv_fetch_array($joinStmt, SQLSRV_FETCH_ASSOC)) {
    array_push($assignedFleetDetails, $row);
}






// Check if we got any results
if (count($assignedFleetDetails) > 0) {
    echo json_encode(["message" => "Assigned fleet details found", "assignedFleetDetails" => $assignedFleetDetails,"report"=>$reportdetails ,"status" => true]);
} else {
    echo json_encode(["message" => "No fleet details found for assigned fleets", "assignedFleetDetails" => $assignedFleetDetails, "report"=>$reportdetails ,"status" => true]);
}

?>