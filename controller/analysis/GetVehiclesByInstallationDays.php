<?php
include_once 'database.php';

// Set response header
header('Content-Type: application/json');

// Get raw POST data
// $input = json_decode(file_get_contents('php://input'), true);

// Initialize response array
$data = array();

// Extract input parameters
$VehicleIds = isset($_POST['VehicleIds']) ? $_POST['VehicleIds'] : '';
$FilterData = isset($_POST['FilterData']) ? $_POST['FilterData'] : '';

// Validate inputs
if (!empty($VehicleIds) && !empty($FilterData)) {

    // Prepare parameters for stored procedure
    $params = array(
        array($VehicleIds, SQLSRV_PARAM_IN),
        array($FilterData, SQLSRV_PARAM_IN)
    );

    $sql = "EXEC dbo.usp_GetVehiclesByInstallationDays ?, ?";

    $stmt = sqlsrv_query($connection_crm, $sql, $params);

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
