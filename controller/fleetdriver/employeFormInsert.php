<?php 
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');
require_once('send_email_reqform.php');

error_reporting(E_ALL);

$dbhandle = crm_connection();
$connection_tracking = track_connection();



$response = [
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
        }else if($_POST['type'] == 'reject'){
            reject($dbhandle,$arr);
        }else if($_POST['type'] == 'accept'){
            accept($dbhandle,$arr);
        }
        else if($_POST['type'] == 'delete'){
            delete($dbhandle,$arr);
        }else{
            $response['message'] = 'Invalid Type';
        }
    }else{
        $response['message'] = 'Type is required';
    }
}

function add($dbhandle,&$response){
    $emp_id = $_POST['emp_id'];
    $emp_name= $_POST['emp_name'];
    $time_period =  $_POST['time_period'];
    $phone= $_POST['phone'];
    $email= $_POST['email'];
    $message= $_POST['message'];
    $creationdate = date("Y/m/d");
    $insert = "INSERT INTO  [ERP_Tracking].[dbo].[employee_requests_form]
            ([empid]
        ,[empname]
        ,[messages]
        ,[is_active]
        ,[timeperiod]
        ,[phonenumber]
        ,[email]  ,[creationdate],[status])
        VALUES (?,?,?,0,?,?,?,GETDATE(),1)";

    $insert = sqlsrv_prepare($dbhandle, $insert, array(
        &$emp_id,
        &$emp_name, 
        &$message, 
        &$time_period, 
        &$phone, 
        &$email, 
        &$creationdate,
    ));

    if (sqlsrv_execute($insert)) {
    
        $response["success"] = true;
        $response["message"] = "Data Inserted successfully";

    }
    else{
        print_r(sqlsrv_errors());

        $response["success"] = false;
        $response["message"] = "Failed to Insert Data";

    }
    echo json_encode($response);
    exit;
}

function reject($dbhandle,&$response){
        $req_id = $_POST['req_id'];
        $reason = $_POST['reason'];
        $email = $_POST['email'];
        if(!$reason){
            echo "Reason not provided";
            exit;
        }
        $reject = "
        UPDATE [ERP_Tracking].[dbo].[employee_requests_form]
        SET [status] = 3, 
            [modificationdate] = GETDATE()
        WHERE [requestid] = ? AND [status] = 1;
    ";

    $reject = sqlsrv_prepare($dbhandle, $reject, array(
        $req_id, 
    ));
    if (sqlsrv_execute($reject)) {
        $response["success"] = true;
        $response["message"] = "Request Rejected";

        
    } else {
        $response["success"] = false;
        $response["message"] = "Could not Update Data";
        // echo $response;
        print_r(sqlsrv_errors());
        echo json_encode($response);
        exit;
    }
    echo json_encode($response);
    exit;
}


function accept($dbhandle,&$response){
    $req_id = $_POST['req_id'];
    $token = bin2hex(random_bytes(16));
    $accept = "
        UPDATE [ERP_Tracking].[dbo].[employee_requests_form]
        SET [Jobopeningtime] = DATEADD(DAY, 1, CAST(CONVERT(date, GETDATE()) AS datetime)) + 
                        CAST(LEFT([timeperiod], CHARINDEX('-', [timeperiod]) - 1) AS int) / 24.0,
        [Jobclosetime] = DATEADD(DAY, 1, CAST(CONVERT(date, GETDATE()) AS datetime)) + 
                        CAST(RIGHT([timeperiod], CHARINDEX('-', [timeperiod]) - 1) AS int) / 24.0,
        [expiretime] = CONVERT(VARCHAR, DATEADD(DAY, 2, GETDATE()), 120),
        status = 2,
        token = ?
        WHERE requestid = ? and status=1
    ";

    $accept = sqlsrv_prepare($dbhandle, $accept, array(
        $token, 
        $req_id,
    ));
    if (sqlsrv_execute($accept)) {
        $response["success"] = true;
        $response["message"] = "Request Accepted";
        
        $data = "SELECT [requestid]
                ,[empname]
                ,[phonenumber]
                ,[email]
                FROM [ERP_Tracking].[dbo].[employee_requests_form] where [requestid] = ?";
        $stmt = sqlsrv_prepare($dbhandle,$data,array($req_id,));
        if (sqlsrv_execute($stmt)) {
           
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $empname = $result['empname'];
                $phonenumber = $result['phonenumber'];
                $email = $result['email'];
            }
            send_email(
          
                ["omar.ahmed@itecknologi.com"],
                'vendor_email.html',
                $empname,
                $phonenumber
            );

        }      
    } else {
        $response["success"] = false;
        $response["message"] = "Could not Update Data";
        // echo $response;
        print_r(sqlsrv_errors());
        echo json_encode($response);
        exit;
    }
    echo json_encode($response);
    exit;
}

function view($dbhandle,&$response){
    $fleetid = $_POST['fleetid'] ?? '';
    $stmt = sqlsrv_prepare($dbhandle, "select * from ERP_Tracking.dbo.employee_requests_form WITH (NOLOCK)");
    if (sqlsrv_execute($stmt)) {
        $response["success"] = true;
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $response["data"][] = [
                "requestid"=> $result['requestid'],
                "empid"=> $result['empid'],
                "empname"=> $result['empname'],
                "phonenumber"=> $result['phonenumber'],
                "destination"=> $result['messages'],
                "email"=> $result['email'],
                "status" => $result['status'],
                "timeperiod" => $result['timeperiod'],
                "Jobopeningtime" => isset($result['Jobopeningtime']),
                "Jobclosetime" => isset($result['Jobclosetime']) ,
            ];
        }

        if (empty($response["data"])) {
            $response["message"] = "No Data";
            $response["success"] = false;
        }
    } else {
        $response["message"] = "Query execution failed";
        $response["errors"] = sqlsrv_errors();
        $response["success"] = false;
    }
    echo json_encode($response);
    exit;
}

?>



