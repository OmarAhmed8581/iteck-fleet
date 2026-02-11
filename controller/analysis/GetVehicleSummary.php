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
$FilterType = isset($_POST['FilterType']) ? $_POST['FilterType'] : '';
$FilterData = isset($_POST['FilterData']) ? $_POST['FilterData'] : '';

// Validate inputs
if (!empty($VehicleIds) && !empty($FilterType) && !empty($FilterData)) {


    if($FilterType == 'Y'){
        $st = date('Y-m-d 00:00:00', strtotime('-1 day'));
        $et = date('Y-m-d 23:59:59', strtotime('-1 day'));

        $stmt = sqlsrv_query($connection_tracking, "SELECT VehicleId, count(*) as TotalGeoFence
            FROM [Tracking].[dbo].[ConsoleWarning] where VehicleId in ($VehicleIds) 
            and GpsTime >='$st' and GpsTime <='$et' group by VehicleId order by TotalGeoFence desc");
        while ($row3 = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) {
            $GeoFence[$row3['VehicleId']] = $row3['TotalGeoFence'];
        }



        $stmt3 = sqlsrv_query($connection_tracking, "SELECT
            hc.VehicleId,
            ISNULL(SUM(hc.Distance), 0)   AS TotalDistance,
            ISNULL(SUM(hc.FuelBurned), 0) AS TotalFuelBurned,
            ISNULL(SUM(hc.FuelCost), 0)   AS TotalFuelCost
        FROM [Tracking].[dbo].[HourlyCalculation] hc WITH (NOLOCK)
        WHERE hc.Datekey = (
                SELECT TOP 1 Datekey
                FROM [Tracking].[dbo].[HourlyCalculation] WITH (NOLOCK)
            )
        AND hc.VehicleId IN ($VehicleIds)
        GROUP BY hc.VehicleId
        ORDER BY hc.VehicleId");

    

        while ($row3 = sqlsrv_fetch_array($stmt3, SQLSRV_FETCH_ASSOC)) {
            $vehicleId = (string)$row3['VehicleId'];

            $data[] = [
                'VehicleId'       => $vehicleId,
                'TotalDistance'   => isset($row3['TotalDistance']) ? round((float)$row3['TotalDistance'], 2) : 0,
                'TotalFuelBurned' => isset($row3['TotalFuelBurned']) ? round((float)$row3['TotalFuelBurned'], 2) : 0,
                'TotalFuelCost'   => isset($row3['TotalFuelCost']) ? round((float)$row3['TotalFuelCost'], 2) : 0,
                'TotalGeofence'   => isset($GeoFence[$vehicleId]) ? (int)$GeoFence[$vehicleId] : (
                                    isset($row3['TotalGeoFence']) ? (int)$row3['TotalGeoFence'] : (
                                    isset($row3['TotalGeofence']) ? (int)$row3['TotalGeofence'] : 0)),
            ];
        }

    }else{

    // Prepare parameters for stored procedure
        $params = array(
            array($VehicleIds, SQLSRV_PARAM_IN),
            array($FilterType, SQLSRV_PARAM_IN),
            array($FilterData, SQLSRV_PARAM_IN)
        );

        $sql = "EXEC dbo.usp_GetVehicleSummary ?, ?, ?";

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
