<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');
ob_start();
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');

$dbhandle = crm_connection();
$connection_tracking = track_connection();

$arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

if (empty($dbhandle)) {
    die(json_encode(["message" => "Connection failed", "errors" => sqlsrv_errors()]));
}else{
    if(isset($_POST['type'])){
        if($_POST['type'] == 'view'){
            view($dbhandle,$arr);
        }else if($_POST['type'] == 'add'){
            add($dbhandle,$arr);
        }else if($_POST['type'] == 'update'){
            update($dbhandle,$arr);
        }else if($_POST['type'] == 'delete'){
            delete($dbhandle,$arr);
        }else{
            $arr['message'] = 'Invalid Type';
        }
    }else{
        $arr['message'] = 'Type is required';
    }
}

function view($dbhandle,&$arr){
    $fleetid = $_POST['fleetid'];
    $stmt = sqlsrv_prepare($dbhandle, "SELECT [requestid]
                ,[staffname]
                ,[employeecode]
                ,e.[contact]
                ,[department]
                ,[Jobopeningtime]
                ,[Jobclosetime]
                ,[destination]
                ,[no_of_personal]
                ,e.[email]
                ,[token]
                ,e.[status]
                ,e.[city]
                ,[expiretime]
                ,e.[creationdate]
                ,e.[modificationdate]
                ,e.[driver_id]
                ,d.[driver_name]
                ,e.[vehicle_id]
                ,e.[reg]
                ,[pickuppoint]
            FROM [ERP_Tracking].[dbo].[employee_requests_form] as e with (NOLOCK) left join driver_details as d with (NOLOCK) on d.driver_id = e.driver_id where  e.fleetid= ".$fleetid."  order by  e.[creationdate] DESC,  e.[status] ASC; ");
    if (sqlsrv_execute($stmt)) {
        $arr["success"] = true;
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $arr["data"][] = [
                "requestid" => $result['requestid'],
                "staffname" => $result['staffname'],
                "employeecode" => $result['employeecode'],
                "city" => $result['city'],
                "contact" => $result['contact'],
                "department" => $result['department'],
                "Jobopeningtime" => isset($result['Jobopeningtime']) ? $result['Jobopeningtime']->format('Y-m-d H:i:s') : null, // Format the datetime correctly
                "Jobclosetime" => isset($result['Jobclosetime']) ? $result['Jobclosetime']->format('Y-m-d H:i:s') : null, // Format the datetime correctly
                "destination" => $result['destination'],
                "status" => $result['status'],
                "creationdate" => isset($result['creationdate']) ? $result['creationdate']->format('Y-m-d H:i:s') : null,
                "driver_name" => isset($result['driver_name']) && $result['driver_name'] !== null ? $result['driver_name'] : "No driver assigned",
                "vehicle_id" => $result['vehicle_id'],
                "no_of_person" => $result['no_of_personal'],
                "email" => $result['email'],
                "reg" => isset($result['reg']) && $result['reg'] !== null ? $result['reg'] : "No Vehicle assigned",
                "pickup" => $result['pickuppoint']
            ];
        }

        if (empty($arr["data"])) {
            $arr["message"] = "No Data";
            $arr["success"] = false;
        }
    } else {
        $arr["message"] = "Query execution failed";
        $arr["errors"] = sqlsrv_errors();
        $arr["success"] = false;
    }
}

function add($dbhandle,&$arr){
    $driver_id = $_POST['driver_id'] ?? '';
    $Vehicle_id = $_POST['Vehicle_id'] ?? '';
    $destination = $_POST['destination'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';
    $status = $_POST['status'] ?? '';
    $job_opening_time = date("Y-m-d");
    $errors = [];
    if(empty($driver_id)){
        $errors['driver_id'] = 'driver_id cannot be empty'; 
    }
    if(empty($Vehicle_id)){
        $errors['Vehicle_id'] = 'Vehicle_id cannot be empty'; 
    }
    if(empty($destination)){
        $errors['destination'] = 'destination cannot be empty'; 
    }
    if(empty($fleetid)){
        $errors['fleetid'] = 'fleetid cannot be empty'; 
    }
    if(empty($status)){
        $errors['status'] = 'status cannot be empty'; 
    }
    if(!in_array($status, ['progress','complete'])){
        $errors['status'] = 'invalid status'; 
    } 
    if(empty($errors)){
        $success = licenseCheck($dbhandle,$arr,$driver_id);
        if($success == false){
            $arr['message'] = "Driver's license expired, Cannot assign job!";
            $arr['success'] = false;
            return;
        }

        $statusCheck = statusCheck($dbhandle,$arr,$driver_id,$Vehicle_id);
        if($statusCheck == false){
            return;
        }

        $stmt = sqlsrv_prepare($dbhandle, "insert into JobAssigned (driver_id,destination,Vehicle_id,status,fleetid,job_opening_time) values(?,?,?,?,?,?)", [$driver_id,$destination,$Vehicle_id,$status,$fleetid,$job_opening_time]);
        if (sqlsrv_execute($stmt)) {
            $arr['message'] = "Data inserted successfully";
            $arr["success"] = true;
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }else{
        $errorMessages = "Error: ";
        foreach ($errors as $field => $error) {
            $errorMessages .= "$field: $error; "; 
        }
        $errorMessages = rtrim($errorMessages, "; ");
        $arr["message"] = $errorMessages;    
    }
}

function statusCheck($dbhandle,&$arr,$driver_id,$Vehicle_id){
    $success = true;
    $stmt = sqlsrv_prepare($dbhandle, "select status from JobAssigned where Driver_id = ? or Vehicle_id = ?", [$driver_id,$Vehicle_id] );
    if (sqlsrv_execute($stmt)) {
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $status = $result['status'];
            if($status == 'complete'){
                $success = true;
            }else{
                $arr['message'] = "Driver or Vehicle has pending jobs assigned, Can not assign new job!";
                $arr['success'] = false;
                $success = false;
            }
        }
    }
    return $success;
}

function licenseCheck($dbhandle, &$arr, $driver_id) {
    // Current date and time
    $job_opening_time = new DateTime();

    // Prepare SQL statement
    $stmt = sqlsrv_prepare($dbhandle, "select liencesexpiretime from driver_details where Driver_id = ?", [$driver_id]);
    
    if (sqlsrv_execute($stmt)) {
        // Initialize success to false in case no results are found
        $success = false;
        
        // Fetch the result
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // Get license expiry time
            $license_expiry_time = $result['liencesexpiretime'];
            
            // Convert license expiry time to DateTime object
            $license = new DateTime($license_expiry_time);
            
            // Compare the license expiration with the current date
            if ($license > $job_opening_time) {
                // License has not expired
                $arr['message'] = "Driver's license not expired";
                $arr['success'] = true;
                $success = true;
            } else {
                // License has expired
                $arr['message'] = "Driver's license expired, Cannot assign job!";
                $arr['success'] = false;
                $success = false;
            }
        }
    }
    
    return $success;
}
function update($dbhandle,&$arr){
    if(isset($_POST['job_assigned_id'])){
        $job_assigned_id= $_POST['job_assigned_id'];
        $driver_id = $_POST['driver_id'] ?? '';
        $Vehicle_id = $_POST['Vehicle_id'] ?? '';
        $destination = $_POST['destination'] ?? '';
        $fleetid = $_POST['fleetid'] ?? '';
        $status = $_POST['status'] ?? '';
        if($status == 'complete'){
            $job_end_time = date('Y-m-d');
        }else{
            $job_end_time = NULL;
        }
    
        $errors = [];
        if(empty($driver_id)){
            $errors['driver_id'] = 'driver_id cannot be empty'; 
        }
        if(empty($Vehicle_id)){
            $errors['Vehicle_id'] = 'Vehicle_id cannot be empty'; 
        }
        if(empty($destination)){
            $errors['destination'] = 'destination cannot be empty'; 
        }
        if(empty($fleetid)){
            $errors['fleetid'] = 'fleetid cannot be empty'; 
        }
        if(empty($status)){
            $errors['status'] = 'status cannot be empty'; 
        }
        if(!in_array($status, ['progress','complete'])){
            $errors['status'] = 'invalid status'; 
        } 
        if(empty($errors)){
            $stmt = sqlsrv_prepare($dbhandle, "Update JobAssigned set driver_id = ?,destination = ?,Vehicle_id = ?,status = ?,fleetid = ?,job_end_time = ? where job_assigned_id = ?", [$driver_id,$destination,$Vehicle_id,$status,$fleetid,$job_end_time,$job_assigned_id]);
            if ($stmt && sqlsrv_execute($stmt)) {
                $rowsAffected = sqlsrv_rows_affected($stmt);
                if ($rowsAffected > 0) {
                    $arr['message'] = "Data updated successfully";
                    $arr["success"] = true;
                } else {
                    $arr['message'] = "No record found with the provided Driver ID";
                    $arr["success"] = false;
                }
            } else {
                $arr["message"] = "Query execution failed";
                $arr["errors"] = sqlsrv_errors();
                $arr["success"] = false;
            }
        }else{
            $errorMessages = "Error: ";
            foreach ($errors as $field => $error) {
                $errorMessages .= "$field: $error; "; 
            }
            $errorMessages = rtrim($errorMessages, "; ");
            $arr["message"] = $errorMessages;    
        }
    }else{
        $arr['message'] = 'Job Assigned ID is required';
    }
}

function delete($dbhandle,&$arr){
    if(isset($_POST['job_assigned_id'])){
        $job_assigned_id = $_POST['job_assigned_id'];
        $stmt = sqlsrv_prepare($dbhandle, "delete from JobAssigned where job_assigned_id = ?", [$job_assigned_id]);
        if ($stmt && sqlsrv_execute($stmt)) {
            $rowsAffected = sqlsrv_rows_affected($stmt);
            if ($rowsAffected > 0) {
                $arr['message'] = "Data deleted successfully";
                $arr["success"] = true;
            } else {
                $arr['message'] = "No record found with the provided Job Assigned ID";
                $arr["success"] = false;
            }
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }else{
        $arr['message'] = 'Job Assigned ID is required';
    }
}

echo json_encode($arr);

?>
