<?php


header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');

$conn = crm_connection();
 
 $arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

if (empty($conn)) {
    die(json_encode(["message" => "Connection failed", "errors" => sqlsrv_errors()]));
}else{
    if($_POST['type'] == 'view'){
        view($conn,$arr);
    }else if($_POST['type'] == 'add'){
        add($conn,$arr);
    }else if($_POST['type'] == 'update'){
        update($conn,$arr);
    }else if($_POST['type'] == 'delete'){
        delete($conn,$arr);
    }
}


function add($conn, &$arr) {
    $driver_name = $_POST['driver_name'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $city = $_POST['city'] ?? '';
    $cnic = $_POST['cnic'] ?? '';
    $email = $_POST['email'] ?? ''; 
    $liencesexpiretime = $_POST['liencesexpiretime'] ?? '';
    $liencesno = $_POST['liencesno'] ?? '';
    $reg = $_POST['reg'] ?? '';
    $vehicle_id = $_POST['vehicle_id'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';

    $errors = [];

    if (empty($driver_name)) {
        $errors['driver_name'] = 'Driver name cannot be empty';
    }
    if (empty($contact)) {
        $errors['contact'] = 'Contact cannot be empty';
    }
    if (empty($cnic)) {
        $errors['cnic'] = 'CNIC cannot be empty';
    }
    if (empty($fleetid)) {
        $errors['fleetid'] = 'Fleet ID cannot be empty';
    }
    if (empty($email)) {
        $errors['email'] = 'Email cannot be empty';
    }
    if (empty($liencesexpiretime)) {
        $errors['liencesexpiretime'] = 'Licenses expiration time cannot be empty';
    }
    if (empty($liencesno)) {
        $errors['liencesno'] = 'Licenses number cannot be empty';
    }
    $picture_path  = '';
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
        // Generate a unique filename based on the driver name and timestamp
        $picture_name = $driver_name . '_' . time() . '.' . pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
        $upload_directory = 'Driver/';  // Set your desired folder path (ensure it's writable)

        // Ensure the directory exists or create it
        if (!is_dir($upload_directory)) {
            mkdir($upload_directory, 0777, true);  // Create the directory with proper permissions
        }

        // Move the uploaded file to the desired folder
        $picture_path = $upload_directory . $picture_name;
        if (!move_uploaded_file($_FILES['picture']['tmp_name'], $picture_path)) {
            $errors['picture'] = 'Failed to upload picture';
        }
    } 

    if (empty($errors)) {
        // Store the picture path in the database instead of binary data
        $stmt = sqlsrv_prepare($conn, "INSERT INTO [ERP_Tracking].[dbo].[driver_details] (driver_name, contact, cnic, email, liencesexpiretime, picture, fleetid, creationdate, liencesno,city,[status],vehicleid,reg) VALUES (?, ?, ?, ?, ?, ?, ?, GETDATE(), ?,?,1,?,?)", 
        [$driver_name, $contact, $cnic, $email, $liencesexpiretime, $picture_path, $fleetid, $liencesno,$city,$vehicle_id,$reg]);

        if (sqlsrv_execute($stmt)) {
            $arr['message'] = "Data inserted successfully";
            $arr["success"] = true;
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    } else {
        $errorMessages = "Error: ";
        foreach ($errors as $field => $error) {
            $errorMessages .= "$field: $error; ";
        }
        $errorMessages = rtrim($errorMessages, "; ");
        $arr["message"] = $errorMessages;
    }
}


function update($conn,&$arr){
    if(isset($_POST['driver_id'])){
        $driver_id = $_POST['driver_id']; 
        $driver_name = $_POST['driver_name'] ?? '';
        $contact = $_POST['contact'] ?? '';
        $cnic = $_POST['cnic'] ?? '';
        $email = $_POST['email'] ?? '';
        $city = $_POST['city'] ?? '';
        $status = $_POST['status'] ?? '';
        $reg = $_POST['reg'] ?? '';
        $vehicle_id = $_POST['vehicle_id'] ?? '';
        // $address = $_POST['address'] ?? '';
        $liencesexpiretime = $_POST['liencesexpiretime'] ?? '';
        $liencesno = $_POST['liencesno'] ?? '';
        $fleetid =  $_POST['fleetid'] ?? '';
        
        $picture_path  = '';
        if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
            // Generate a unique filename based on the driver name and timestamp
            $picture_name = $driver_name . '_' . time() . '.' . pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION);
            $upload_directory = 'Driver/';  // Set your desired folder path (ensure it's writable)
    
            // Ensure the directory exists or create it
            if (!is_dir($upload_directory)) {
                mkdir($upload_directory, 0777, true);  // Create the directory with proper permissions
            }
    
            // Move the uploaded file to the desired folder
            $picture_path = $upload_directory . $picture_name;
            if (!move_uploaded_file($_FILES['picture']['tmp_name'], $picture_path)) {
                $errors['picture'] = 'Failed to upload picture';
            }
        } 
    
    
        $errors = [];
    
        if(empty($driver_name)){
            $errors['driver_name'] = 'driver name cannot be empty'; 
        }
        if(empty($contact)){
            $errors['contact'] = 'contact cannot be empty'; 
        }
        if(empty($cnic)){
            $errors['cnic'] = 'cnic cannot be empty'; 
        }
        if(empty($fleetid)){
            $errors['fleetid'] = 'fleetid cannot be empty'; 
        }
        
        if(empty($liencesexpiretime)){
            $errors['liencesexpiretime'] = 'liencesexpiretime cannot be empty'; 
        }
        // if(empty($address)){
        //     $errors['address'] = 'address cannot be empty'; 
        // }
        if(empty($liencesno)){
            $errors['liencesno'] = 'liencesno cannot be empty'; 
        }
        if(empty($errors)){
            $stmt = sqlsrv_prepare($conn, "update [ERP_Tracking].[dbo].[driver_details] set driver_name = ?,contact = ?,cnic = ?,email = ?,liencesexpiretime = ?,picture = ?,modificationdate = getDate(), liencesno = ?  , city = ? , status = ? , vehicleid = ? , reg = ? where driver_id = ?", [$driver_name,$contact,$cnic,$email,$liencesexpiretime,$picture_path,$liencesno,$city,$status,$vehicle_id,$reg,$driver_id]);
            if (sqlsrv_execute($stmt)) {
        
                $arr['message'] = "Data updated successfully";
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
    }else{
        $arr['message'] = "Driver id is required";
    }
}


function view($conn,&$arr){
    if(isset($_POST['fleetid'])){
        $fleetid = $_POST['fleetid'];
        $stmt = sqlsrv_prepare($conn, "select * from [ERP_Tracking].[dbo].[driver_details] with (NOLOCK) where fleetid = ?  order by creationdate desc",[$fleetid]);
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $arr["data"][] = [
                    "Driver_id" => $result['driver_id'],
                    "driver_name" => $result['driver_name'],
                    "reg" => $result['reg'],
                    "vehicleid" => $result['vehicleid'],
                    "contact" => $result['contact'],
                    "cnic" => $result['cnic'],
                    "city" => $result['city'],
                    "status" => $result['status'],
                    "email" => $result['email'],
                    "liencesexpiretime" => $result['liencesexpiretime']->format('Y-m-d'),
                    "liencesno" => $result['liencesno'],
                    "fleetid" => $result['fleetid'],
                    "picture" => $result['picture'],
                    "creationdate" => isset($result['creationdate']) ? $result['creationdate']->format('Y-m-d h:m:s') : null,
                    "modificationdate" => isset($result['modificationdate']) ? $result['modificationdate']->format('Y-m-d h:m:s') : null,
                ];
            }
            // var_dump($arr);
            // die;
            if (empty($arr["data"])) {
                $arr["message"] = "No Data";
                $arr["success"] = false;
            }
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }else{
        $arr["message"] = "Driver id is required!";
        $arr["success"] = false;
    }
    
}

function delete($conn,&$arr){
    if (isset($_POST['driver_id'])) {
        $driver_id = $_POST['driver_id'];
    
        // First, fetch the picture path from the database
        $stmt = sqlsrv_prepare($conn, "SELECT picture FROM [ERP_Tracking].[dbo].[driver_details] WHERE driver_id = ?", [$driver_id]);
    
        if (sqlsrv_execute($stmt)) {
            $result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            $picture_path = $result['picture'] ?? null;
    
            // Proceed to delete the driver details
            $deleteStmt = sqlsrv_prepare($conn, "DELETE FROM [ERP_Tracking].[dbo].[driver_details] WHERE driver_id = ?", [$driver_id]);
    
            if (sqlsrv_execute($deleteStmt)) {
                // If a picture exists, delete it from the server
                if ($picture_path && file_exists($picture_path)) {
                    if (unlink($picture_path)) {
                        $arr['message'] = "Data and image deleted successfully";
                    } else {
                        $arr['message'] = "Data deleted, but image could not be deleted";
                    }
                } else {
                    $arr['message'] = "Data deleted successfully, but no image found";
                }
                $arr["success"] = true;
            } else {
                $arr["message"] = "Query execution failed";
                $arr["errors"] = sqlsrv_errors();
                $arr["success"] = false;
            }
        } else {
            $arr['message'] = "Error fetching driver details";
            $arr["success"] = false;
        }
    } else {
        $arr['message'] = "Driver id is required";
        $arr["success"] = false;
    }
    
}

echo json_encode($arr);
?>
