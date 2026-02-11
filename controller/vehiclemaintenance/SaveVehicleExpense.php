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

$expense_name = $_POST['expense_name'];
$date= $_POST['date'];
$quantity =  $_POST['quantity'];
$fleetid =  $_POST['fleetid'];
$cost= $_POST['cost'];
$description= $_POST['description'];
$veh_id= $_POST['veh_id'];
$veh_id = explode(",",$veh_id);
$vehicles = $_POST['vehicles_reg'];
$vehicle_list = explode(",",$vehicles);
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
                    expense_name, date, quantity, cost, vehicle_id, invoice, description, creation_time, creation_by , vehicle_reg
                ) VALUES (?, ?, ?, ?, ?, ?, ?, GETDATE(), ?,?)";


                $stmt = sqlsrv_prepare($connection_tracking, $sql, [
                    &$expense_name,
                    &$date,
                    &$quantity,
                    &$cost,
                    &$veh_id,         
                    &$file_url,     
                    &$description,
                    $fleetid,
                    $Reg
                ]);
                sqlsrv_execute($stmt);
                
            }
           
            echo json_encode(['status' => TRUE, 'message' => 'Data inserted successfully']);
            sqlsrv_close($connection_tracking);
            exit;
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


?>