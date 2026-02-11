<?php
include_once 'database.php';

// Set response header
header('Content-Type: application/json');

// Get raw POST data
// $input = json_decode(file_get_contents('php://input'), true);

// Initialize response array
$data = array();

// Extract input parameters
$FleetId = isset($_POST['FleetId']) ? $_POST['FleetId'] : '';
$Status = isset($_POST['Status']) ? $_POST['Status'] : '';

// Validate inputs
if (!empty($FleetId) && !empty($Status)) {

    // Prepare parameters for stored procedure
    $params = array(
        array($FleetId, SQLSRV_PARAM_IN),
        array($Status, SQLSRV_PARAM_IN)
    );

    $sql = "EXEC dbo.sp_GetFleetVehiclesByStatus ?, ?";

    $stmt = sqlsrv_query($connection_tracking, $sql, $params);

    if ($stmt === false) {
        // Error handling
        http_response_code(500);
        echo json_encode(array('error' => sqlsrv_errors()));
        exit;
    }

    // Fetch results
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $data[] = $row;
    }

    sqlsrv_free_stmt($stmt);

    // Return success response
    echo json_encode(array('status' => 'success', 'data' => $data));

} else {
    // Missing parameters
    http_response_code(400);
    echo json_encode(array('error' => 'Missing required parameters: VehicleIds, FilterType, FilterData'));
}

?>
