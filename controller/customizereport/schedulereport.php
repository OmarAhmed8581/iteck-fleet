<?php
 header("Access-Control-Allow-Origin: *");
 header("Content-Type: application/json"); 
 require_once('../database.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$conn = crm_connection();
 
 $arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];


if(isset($_POST['type']) && $_POST['type'] == 'view'){
    view($conn,$arr);
}else if(isset($_POST['type']) && $_POST['type'] == 'add'){
    add($conn,$arr);
}else if(isset($_POST['type']) && $_POST['type'] == 'update'){
    update($conn,$arr);
}else if(isset($_POST['type']) && $_POST['type'] == 'delete'){
    delete($conn,$arr);
}else if(isset($_POST['type']) && $_POST['type'] == 'getById'){
    getById($conn,$arr);
}else{
    $arr["message"] = "Invalid type parameter";
    $arr["success"] = false;
}


function add($conn,&$arr){
    $reportName = $_POST['reportName'] ?? '';
    $schedule = $_POST['schedule'] ?? '';
    $format = $_POST['format'] ?? '';
    $email = $_POST['email'] ?? '';
    $vid = $_POST['vid'] ?? '';
    $fleetid = $_POST['fleetid'] ?? '';
    $scheduleTime = $_POST['scheduleTime'] ?? '';
    $selectedItems = $_POST['selectedItems'] ?? '';
    $creationdate = date("Y-m-d H:i:s");
    $lastsenddate = $nextsenddateDate = null;
    $idlingduration = $overspeed = 0;
    $selectedItemsArray = explode(",", $selectedItems);
    $vids = explode(",", $vid);
    $expiredate = date('Y-m-d', strtotime($scheduleTime . ' +30 day'));
    $isActive = 1;

    $limitExceed = getReportLimit($conn,$fleetid);

    if($limitExceed){
        $arr["message"] = "Report limit exceeded for FleetId: {$fleetid}";
        $arr["success"] = false;
        echo json_encode($arr);

        exit;
    }
    $errors = [];

    if($schedule == 'Daily' || $schedule == 'daily'){
        $nextsenddate = date('Y-m-d H:i:s', strtotime($scheduleTime . ' +1 day'));;
    }else if($schedule == 'weekly' || $schedule == 'Weekly'){
        $nextsenddate =date('Y-m-d H:i:s', strtotime($scheduleTime . ' +7 day'));;
    }else{
        $errors['nextsenddate'] = 'Invalid Schedule';
    }
    
    $nextsenddateDate = date('Y-m-d', strtotime($nextsenddate));

    // $start = $startTimeInput;
    // $end = $endTimeInput;
    

    foreach($selectedItemsArray as $item){
        if($item == 'overspeed'){
            if(empty($_POST['overspeed'])){
                $errors['overspeed'] = 'overspeed cannot be empty';
            }else{
                $overspeed = $_POST['overspeed'];
            }
        }
        if($item == 'idlingduration'){
            if(empty($_POST['idlingduration'])){
                $errors['idlingduration'] = 'idlingduration cannot be empty';
            }else{
                $idlingduration = $_POST['idlingduration'];
            }
        }
    }

    if(empty($reportName)){
        $errors['reportName'] = 'Report Name cannot be empty'; 
    }
    if(empty($schedule)){
        $errors['schedule'] = 'schedule cannot be empty'; 
    }
    if(empty($scheduleTime)){
        $errors['scheduleTime'] = 'Schedule Time cannot be empty'; 
    }
    if(empty($format)){
        $errors['format'] = 'format cannot be empty'; 
    }
    if(empty($fleetid)){
        $errors['fleetid'] = 'fleetid cannot be empty'; 
    }
    if(empty($email)){
        $errors['email'] = 'email cannot be empty'; 
    }
    if(empty($vid)){
        $errors['vid'] = 'vid cannot be empty'; 
    }
    if(empty($errors)){
        sqlsrv_begin_transaction($conn);

        $stmt = sqlsrv_prepare($conn, "insert into [ERP_Tracking].[dbo].[CustomizeReport] (reportname,schedule,format,lastsenddate,nextsenddate,email,selecteditems,overspeed,idlingduration,fleetid,creationdate,scheduletime,expiredate,isActive) values(?,?,?,?,?,?,?,?,?,?,?,?,?,?)", [$reportName,$schedule,$format,null,$nextsenddate,$email,$selectedItems,$overspeed,$idlingduration,$fleetid,$creationdate,$scheduleTime,$expiredate,$isActive]);
        if (sqlsrv_execute($stmt)) {
            $sql = "SELECT IDENT_CURRENT('ERP_Tracking.dbo.CustomizeReport') AS LastInsertedID";
            $stmtId = sqlsrv_query($conn, $sql);
            if ($stmtId === false) {
                sqlsrv_rollback($conn);
                $arr["message"] = "Failed to execute IDENT_CURRENT query";
                $arr["errors"] = sqlsrv_errors();
                $arr["success"] = false;
                echo json_encode($arr);
                exit;
            }
            $row = sqlsrv_fetch_array($stmtId, SQLSRV_FETCH_ASSOC);
            if ($row && isset($row['LastInsertedID'])) {
                $reportid = $row['LastInsertedID'];
                foreach($vids as $vid){
                    $vehiclestmt = sqlsrv_prepare($conn, "insert into [ERP_Tracking].[dbo].[CustomizeReportVehicleAssign] (customizereportid,vehicleid) values (?,?)",[$reportid,$vid]);
                    if (sqlsrv_execute($vehiclestmt)) {   
                        sqlsrv_commit($conn);
                        $arr['message'] = "Data inserted successfully. Report Id:{$reportid}";
                        $arr["success"] = true;
                    } else {
                        sqlsrv_rollback($conn);
                        $arr["message"] = "Vehicle Query execution failed";
                        $arr["errors"] = sqlsrv_errors();
                        $arr["success"] = false;
                    }
                }
            } else {
                sqlsrv_rollback($conn);

                $arr["message"] = "Failed to retrieve last inserted ID";
                $arr["errors"] = sqlsrv_errors();
                $arr["success"] = false;
            }
        } else {
            sqlsrv_rollback($conn);

            $arr["message"] = "Report Query execution failed";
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

function update($conn, &$arr) {
    if (empty($_POST['customizereportid'])) {
        $arr["message"] = "customizereportid is required!";
        $arr["success"] = false;
        return;
    }

    $customizereportid = $_POST['customizereportid'];
    $modificationdate = date("Y-m-d H:i:s");
    
    $map = [
        "reportName"     => "reportname",
        "schedule"       => "schedule",
        "format"         => "format",
        "email"          => "email",
        "selectedItems"  => "selecteditems",
        "fleetid"        => "fleetid",
        "scheduleTime"   => "scheduletime",
        "overspeed"      => "overspeed",
        "idlingduration" => "idlingduration"
    ];

    $fields = [];
    $params = [];

    $selectedItems = null;
    if (isset($_POST['selectedItems']) && $_POST['selectedItems'] !== '') {
        $selectedItems = array_map('trim', explode(',', $_POST['selectedItems']));
    }

    foreach ($map as $postKey => $dbCol) {
        if ($postKey === 'overspeed' || $postKey === 'idlingduration') {
            
            if ($selectedItems === null) {
                if (isset($_POST[$postKey]) && $_POST[$postKey] !== '') {
                    $fields[] = "$dbCol = ?";
                    $params[] = $_POST[$postKey];
                }
                continue;
            }

            if (in_array($postKey, $selectedItems)) {
                if (isset($_POST[$postKey]) && $_POST[$postKey] !== '') {
                    $fields[] = "$dbCol = ?";
                    $params[] = $_POST[$postKey];
                } 
            } else {
                $fields[] = "$dbCol = ?";
                $params[] = 0;
            }
        } 
        else {
            if (isset($_POST[$postKey]) && $_POST[$postKey] !== '') {
                $fields[] = "$dbCol = ?";
                $params[] = $_POST[$postKey];
            }
        }
    }


    if (empty($fields)) {
        $arr["message"] = "No fields provided to update.";
        $arr["success"] = false;
        return;
    }

    $sql = "UPDATE [ERP_Tracking].[dbo].[CustomizeReport] 
            SET " . implode(", ", $fields) . " , modificationdate = ?
            WHERE customizereportid = ?";

    $params[] = $modificationdate;
    $params[] = $customizereportid;

    $stmt = sqlsrv_prepare($conn, $sql, $params);

    if ($stmt && sqlsrv_execute($stmt)) {
        $arr['message'] = "Data Updated successfully";
        $arr["success"] = true;
    } else {
        $arr["message"] = "Query execution failed";
        $arr["errors"] = sqlsrv_errors();
        $arr["success"] = false;
    }
}


function delete($conn, &$arr) {
    if (empty($_POST['customizereportid'])) {
        $arr["message"] = "customizereportid is required!";
        $arr["success"] = false;
        return;
    }

    $customizereportid = $_POST['customizereportid'];
    $stmt = sqlsrv_prepare($conn, "DELETE FROM [ERP_Tracking].[dbo].[CustomizeReport] WHERE customizereportid = ?", [$customizereportid]);
    if ($stmt && sqlsrv_execute($stmt)) {
        $arr['message'] = "Data Deleted successfully";
        $arr["success"] = true;
    } else {
        $arr["message"] = "Query execution failed";
        $arr["errors"] = sqlsrv_errors();
        $arr["success"] = false;
    }
}


function view($conn,&$arr){
    if(isset($_POST['fleetid'])){
        $fleetid = $_POST['fleetid'];
        $stmt = sqlsrv_prepare($conn, "select cr.customizereportid, reportname, schedule, format, lastsenddate, nextsenddate, email, start, [end], selecteditems, 
        overspeed, idlingduration, fleetid, creationdate, modificationdate, scheduletime, vehicleid, expiredate,isActive from [ERP_Tracking].[dbo].[CustomizeReport] cr
        left join [ERP_Tracking].[dbo].[CustomizeReportVehicleAssign] v on cr.customizereportid = v.customizereportid 
        where fleetid = ? ORDER BY creationdate DESC",[$fleetid]);
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            $reports = [];
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $customizereportid = $result['customizereportid'];
                $expireDateRaw = $result['expiredate']; // DATE from SQL Server

                $now = new DateTime('today', new DateTimeZone('Asia/Karachi'));

                if ($expireDateRaw instanceof DateTime) {
                    $expireDate = (clone $expireDateRaw)->setTime(0, 0, 0);
                    $diff = $now->diff($expireDate);
                    $daysRemaining = (int)$diff->format('%r%a');

                    if ($daysRemaining < 0) {
                        $daysRemaining = 0;
                    }

                } else {
                    $daysRemaining = 0;
                }

                

                if(!isset($reports[$customizereportid])){
                    $reports[$customizereportid] = [
                        "customizereportid" => $result['customizereportid'],
                        "reportname" => $result['reportname'],
                        "schedule" => $result['schedule'],
                        "format" => $result['format'],
                        "lastsenddate" =>isset($result['lastsenddate']) ? $result['lastsenddate']->format('Y-m-d h:m:s') : '-',
                        "nextsenddate" => isset($result['nextsenddate']) ? $result['nextsenddate']->format('Y-m-d h:m:s') : '-',
                        "email" => $result['email'],
                        "start" => isset($result['start']) ? $result['start']->format('Y-m-d h:m:s') : null,
                        "end" => isset($result['end']) ? $result['end']->format('Y-m-d h:m:s') : null,
                        "selecteditems" => $result['selecteditems'],
                        "overspeed" => $result['overspeed'],
                        "idlingduration" => $result['idlingduration'],
                        "fleetid" => $result['fleetid'],
                        "creationdate" => isset($result['creationdate']) ? $result['creationdate']->format('Y-m-d h:m:s') : null,
                        "modificationdate" => isset($result['modificationdate']) ? $result['modificationdate']->format('Y-m-d h:m:s') : null,
                        "scheduletime" => isset($result['scheduletime']) ? $result['scheduletime']->format('Y-m-d h:m:s') : '-',
                        "ExpireDate" => ($daysRemaining > 0) ? $daysRemaining ." Days remaining" : "Report expired.", 
                        "isActive" => $result['isActive'],
                        "vehicles" => [],
                    ];
                }
                
                if (!empty($result['vehicleid'])) {
                    $reports[$customizereportid]["vehicles"][] = $result['vehicleid'];
                }
            }

            foreach ($reports as &$report) {
                $report["vehicles"] = array_values($report["vehicles"]);
            }
        
            $arr["data"] = array_values($reports);

            if (empty($arr["data"])) {
                $arr["message"] = "No Data";
                $arr["success"] = true;
            }
        } else {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            $arr["success"] = false;
        }
    }else{
        $arr["message"] = "Fleet id is required!";
        $arr["success"] = false;
    }
    
}


function getById($conn,&$arr){
    if(isset($_POST['customizereportid'])){
        $customizereportid = $_POST['customizereportid'];
        $stmt = sqlsrv_prepare($conn, "select * from [ERP_Tracking].[dbo].[CustomizeReport]  with (NOLOCK) where customizereportid = ?",[$customizereportid]);
        if (sqlsrv_execute($stmt)) {
            $arr["success"] = true;
            while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                $arr["data"][] = [
                    "customizereportid" => $result['customizereportid'],
                    "reportname" => $result['reportname'],
                    "schedule" => $result['schedule'],
                    "format" => $result['format'],
                    "lastsenddate" =>isset($result['lastsenddate']) ? $result['lastsenddate']->format('Y-m-d h:m:s') : null,
                    "nextsenddate" => $result['nextsenddate']->format('Y-m-d h:m:s'),
                    "email" => $result['email'],
                    "start" => $result['start']->format('Y-m-d h:m:s'),
                    "end" => $result['end']->format('Y-m-d h:m:s'),
                    "selecteditems" => $result['selecteditems'],
                    "overspeed" => $result['overspeed'],
                    "idlingduration" => $result['idlingduration'],
                    "fleetid" => $result['fleetid'],
                    "creationdate" => isset($result['creationdate']) ? $result['creationdate']->format('Y-m-d h:m:s') : null,
                    "modificationdate" => isset($result['modificationdate']) ? $result['modificationdate']->format('Y-m-d h:m:s') : null,
                    "scheduletime" => $result['scheduletime']->format('Y-m-d h:m:s')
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
    }else{
        $arr["message"] = "Fleet id is required!";
        $arr["success"] = false;
    }
    
}


function getReportLimit($conn,$fleetid){
    $limitExceed = false;
    $stmt = sqlsrv_prepare($conn, "select count(customizereportid) AS total from [ERP_Tracking].[dbo].[CustomizeReport] where fleetid = ? and isActive = 1", [$fleetid]);
    sqlsrv_execute($stmt);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $total = $row['total'];
    if($total >= 5){
        $limitExceed = true;
    }

    return $limitExceed;
}

echo json_encode($arr);

?>
