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

$expenseid = $_POST['expenseid'];
$invoiceamount= $_POST['invoiceamount'];
$description =  $_POST['description'];
$FleetId= $_POST['FleetId'];
// $veh_id= $_POST['veh_id'];
$type = "web";


$existing = array();
$response = array();

if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['document']['tmp_name'];
        $file_name = basename($_FILES['document']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['pdf', 'doc', 'docx','jpg','jpeg','png'];


    if (in_array($file_ext, $allowed_extensions)) {

        $new_filename = time() . '_' . $file_name;
        $target_directory = 'invoice/';
        $file_path = $target_directory . $new_filename;

        // Move file to the directory
        if (move_uploaded_file($file_tmp, $file_path)) {
            $file_url = $file_path;  // Set file URL for saving to database
            $sql = "
                UPDATE [Tracking].[dbo].[VehicleExpense]
                SET invoiceamount = ?, 
                invoicedocument = ?, description = ? ,modification_time = GETDATE()
                ,modification_by = ?
                WHERE expenseid = ?
            ";
            $stmt = sqlsrv_prepare($connection_tracking, $sql, array(
                $invoiceamount, 
                $file_url, 
                $description,
                $FleetId, 
                $expenseid
            ));
            if (sqlsrv_execute($stmt)) {
                $response["success"] = true;
                $response["message"] = "Vehicle expense has been Updated";
                
            } else {
                $response["success"] = false;
                $response["message"] = "Could not insert for vehicle `$Reg`";
                echo $response;
                print_r(sqlsrv_errors());
                exit;
            }
        } else {
            echo json_encode(['status' => FALSE, 'message' => 'Failed to move uploaded file']);
            exit;}
    } else {
            echo json_encode(['status' => FALSE, 'message' => 'Invalid file type']);
            exit;
        }

}


echo json_encode($response);

?>