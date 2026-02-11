<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');

require_once('send_email_reqform.php');
require_once('func.php');


$response = array();

// Establish database connection
$dbhandle = crm_connection();
$requestid = isset($_POST['requestid']) ? $_POST['requestid'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$staffname = isset($_POST['staffname']) ? $_POST['staffname'] : '';
$contact = isset($_POST['contact']) ? $_POST['contact'] : '';
// echo $contact;
// die;
$remark = isset($_POST['remark']) ? $_POST['remark'] : '';

// Ensure requestid is not empty before proceeding
if (empty($requestid)) {
    $response["success"] = false;
    $response["message"] = "Error: requestid is required.";
    echo json_encode($response);
    exit();
}

// SQL Query for updating the record
$update_sql = "
UPDATE [ERP_Tracking].[dbo].[employee_requests_form] 
SET status = 3 
WHERE requestid = ?
";

// Prepare the SQL statement
$update_stmt = sqlsrv_prepare($dbhandle, $update_sql, array(&$requestid));

// Execute the query
if (sqlsrv_execute($update_stmt)) {
    
    // send_email_reject(
          
    //     [$email],
    //     'rejected.html',
    //     $staffname,
    //     $remark
    // );
    // SendMsg("Dear User,\nYour carpool request has been rejected.\nAdmin Comments: {$remark}",$contact);

    $response["success"] = true;
    $response["message"] = "Employee request has been rejected successfully updated.";

} else {
    $response["success"] = false;
    $response["message"] = "Error: Employee request could not be updated.";
    $response["error_details"] = sqlsrv_errors(); // Include error details for debugging
}
header('Content-Type: application/json');
// Output the JSON response
echo json_encode($response);

?>
