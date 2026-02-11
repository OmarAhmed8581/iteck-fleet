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


// Function to generate a unique 32-character token
function generateUniqueToken() {
    return bin2hex(random_bytes(4)); // 16 bytes * 2 hex characters per byte = 32 characters
}

$response = array();

// Establish database connection
$dbhandle = crm_connection();
$requestid = isset($_POST['requestid']) ? $_POST['requestid'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$staffname = isset($_POST['staffname']) ? $_POST['staffname'] : '';
$driver_id = isset($_POST['driver_id']) ? $_POST['driver_id'] : '';
$vehicle_id = isset($_POST['vehicle_id']) ? $_POST['vehicle_id'] : '';
$reg = isset($_POST['reg']) ? $_POST['reg'] : '';
$contact = isset($_POST['contact']) ? $_POST['contact'] : '';
$open = isset($_POST['open']) ? new DateTime($_POST['open']) : null;
$close = isset($_POST['close']) ? new DateTime($_POST['close']) : null;
// Ensure requestid is not empty before proceeding
if (empty($requestid)) {
    $response["success"] = false;
    $response["message"] = "Error: requestid is required.";
    echo json_encode($response);
    exit();
}

    $query = "SELECT [Jobopeningtime], [Jobclosetime] 
            FROM [ERP_Tracking].[dbo].[employee_requests_form] WITH (NOLOCK)
            WHERE driver_id = ?";
    $params = [$driver_id];

    $stmt = sqlsrv_query($dbhandle, $query, $params);
    if ($stmt) {
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            if ($result['Jobopeningtime'] instanceof DateTime && $result['Jobclosetime'] instanceof DateTime) {
                $jobOpeningDate = $result['Jobopeningtime']->format('Y-m-d');
                $jobCloseDate = $result['Jobclosetime']->format('Y-m-d');
            } else {
                continue; // Skip NULL values
            }

            // Check if the given date ($open) is between or equal to opening and closing times
            if ($open->format('Y-m-d') >= $jobOpeningDate && $open->format('Y-m-d') <= $jobCloseDate) {
                $response["success"] = false;
                $response["message"] = "Driver occupied for the assigned time";
                echo json_encode($response);
                exit();
            }
            if ($close->format('Y-m-d') >= $jobOpeningDate && $close->format('Y-m-d') <= $jobCloseDate) {
                $response["success"] = false;
                $response["message"] = "Driver occupied for the assigned time";
                echo json_encode($response);
                exit();
            }
        }
    }
    else{
        echo "error";
        exit();
    }     
// Generate the unique token
$token = generateUniqueToken();  // Generate a new token
$feedback_link = "https://iot.itecknologi.com/DriverActivity/feedback.html?q=".$token;
// SQL Query for updating the record
$update_sql = "
UPDATE [ERP_Tracking].[dbo].[employee_requests_form] 
SET status = 2, driver_id = ?, vehicle_id = ?, reg = ?, token = ? ,modificationdate=getDate()
WHERE requestid = ?
";

// Prepare the SQL statement
$update_stmt = sqlsrv_prepare($dbhandle, $update_sql, array(
    &$driver_id,
    &$vehicle_id,
    &$reg,
    &$token,  // Use the generated token here
    &$requestid
));

// Execute the query
if (sqlsrv_execute($update_stmt)) {
    $response["success"] = true;
    $response["message"] = "Employee request has been accepted successfully.";
    $data = "SELECT [driver_name],[contact]
  FROM [ERP_Tracking].[dbo].[driver_details] WITH (NOLOCK) where [driver_id] = ?";
    $stmt = sqlsrv_prepare($dbhandle,$data,array($driver_id,));
    if (sqlsrv_execute($stmt)) {

        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $drivername = $result['driver_name'];
            $phonenumber = $result['contact'];
        }
        // send_email_accept(

        //     [$email],
        //     'Accepted.html',
        //     $drivername,
        //     $phonenumber,
        //     $staffname,$reg
        // );

        $data = "select Vehicle_Make,Vehicle_Color , Vehicle_Year from ERP_Tracking.dbo.VehiclesDetails where Vehicle_RegistrationNo = ?";
        $stmt = sqlsrv_prepare($dbhandle,$data,array($reg,));
        if (sqlsrv_execute($stmt)) {
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $Vehicle_Make = $result['Vehicle_Make'];
                $Vehicle_Color = $result['Vehicle_Color'];
                $Vehicle_Year = $result['Vehicle_Year'];
            }
 
            // Staff SMS
            SendMsg("Dear User,\nYour carpool request has been accepted. Driver Name: {$drivername}, Contact: {$phonenumber}, REG: {$reg} {$Vehicle_Make} {$Vehicle_Color} {$Vehicle_Year}", $contact);
        
        }

        // Driver SMS
        SendMsg("Carpool Job Assigned. Staff Name: {$staffname}, Contact: {$contact}", $phonenumber);
    }
} else {
    $response["success"] = false;
    $response["message"] = "Error: Employee request could not be updated.";
}
header('Content-Type: application/json');
// Output the JSON response
echo json_encode($response);

?>
