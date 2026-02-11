<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$dbhandle = crm_connection();
$connection_tracking = track_connection();

$mileages = $_POST['mileages'];
$MaintenanceEnd= $_POST['MaintenanceEnd'];
$ServiceTypeId =  $_POST['ServiceTypeId'];
$FleetId= $_POST['FleetId'];
$veh_id= $_POST['veh_id'];
$type = "web";

// expense stuff



// $fleetid =  $_POST['fleetid'];
$cost= $_POST['cost'];
$description= $_POST['description'];
$veh_id= $_POST['veh_id'];
$veh_id = explode(",",$veh_id);
$vehicles = $_POST['vehicles_reg'];
$vehicle_list = explode(",",$vehicles);


// maintenance stuff
$query1 = "SELECT [Reg],[ServicesTypeId] FROM [Tracking].[dbo].[MaintenanceSchedule]";
$result = sqlsrv_query($connection_tracking, $query1);
$existing = array();
$response = array();
while($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)){

    $veh_reg = $row['Reg'];
    $service = $row['ServicesTypeId'];

    if (!isset($existing[$veh_reg])) {
        $existing[$veh_reg] = [];
    }
    $existing[$veh_reg] = [
        "service" => $service,
    ];
}


if($MaintenanceEnd==''){
    $MaintenanceEnd = null;
}


$sql = "
    UPDATE [Tracking].[dbo].[MaintenanceSchedule]
    SET MaintenaceEnd = ?, 
        Mileages = ?, ModifyDate = GETDATE(), ModifyBy = ?, [Fleet/APP_id] = ?, type = ?, defaultSet = 0
    WHERE V_id = ? AND ServicesTypeId = ?
";
$stmt = sqlsrv_prepare($connection_tracking, $sql, array(
    $MaintenanceEnd, 
    $mileages, 
    $FleetId, 
    $FleetId, 
    $type,
    $veh_id, 
    $ServiceTypeId
));
if (sqlsrv_execute($stmt)) {
    $response["success"] = true;
    
} else {
    $response["success"] = false;
    $response["message"] = "Could not insert for vehicle `$Reg`";
    echo $response;
    print_r(sqlsrv_errors());
    exit;
}

if ($cost!=''){
// expense stuff
if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
    $file_tmp = $_FILES['document']['tmp_name'];
    $file_name = basename($_FILES['document']['name']);
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Allowed extensions check
    $allowed_extensions = ['pdf', 'doc', 'docx','jpg','jpeg','png'];

    if (in_array($file_ext, $allowed_extensions)) {
        // Create unique name for the file using timestamp
        $new_filename = time() . '_' . $file_name;
        $target_directory = 'invoice/';
        $file_path = $target_directory . $new_filename;

        // Move file to the directory
        if (move_uploaded_file($file_tmp, $file_path)) {

            $file_url = $file_path;  // Set file URL for saving to database
            foreach ($veh_id as $index => $veh_id) {
                $Reg = $vehicle_list[$index];
                $sql = "INSERT INTO [Tracking].[dbo].[VehicleExpense] (
                    servicetypeid, invoiceamount, vehicle_id, invoicedocument, description, creation_time ,creation_by, vehicle_reg
                ) VALUES (?, ?, ?, ?, ?, GETDATE(), ?,?)";


                $stmt = sqlsrv_prepare($connection_tracking, $sql, [
                    &$ServiceTypeId,
            
                    &$cost,
                    &$veh_id,         
                    &$file_url,     
                    &$description,
                    $FleetId,
                    $Reg
                ]);
                sqlsrv_execute($stmt);
                if (sqlsrv_execute($stmt)) {
                    $response["success"] = true;
                }
                else {
                    echo json_encode(['status' => FALSE, 'message' => 'Failed to move uploaded file']);
                    exit;
                }
                
            }
           
            // echo json_encode(['status' => TRUE, 'message' => 'Data inserted successfully']);
            sqlsrv_close($connection_tracking);
            // exit;
        } else {
            echo json_encode(['status' => FALSE, 'message' => 'Failed to move uploaded file']);
            exit;
        }
    } else {
        echo json_encode(['status' => FALSE, 'message' => 'Invalid file type']);
        exit;
    }
    
}
else {
    echo json_encode(['status' => FALSE, 'message' => 'No file uploaded or file upload error']);
    exit;
}
}



$response["message"] = "Vehicle Maintenance has been Updated";
echo json_encode($response);

?>