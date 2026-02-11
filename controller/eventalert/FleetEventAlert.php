<?php  

require_once('../database.php');
ini_set('max_execution_time', '3600');

$type = $_POST['type'];
 
$arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

if($type == 'view') {
    view($connection_crm,$arr);
}else if($type == 'create'){
  create($connection_crm,$arr);
}else if($type == 'update'){
  update($connection_crm,$arr);
}else if($type == 'delete'){
    delete($connection_crm,$arr);
}else {
    $arr['message'] = 'Invalid Type';
}

function view($connection_crm,&$arr) {
    $data = array();
    $stmt = "select v.VEH_REG , v.V_ID , FEAT.fleeteventtype , FEA.creationdate , FEA.value  from ERP_Tracking.dbo.FleetEventAlert FEA 
    inner join ERP_Tracking.dbo.FleetEventAssgined FE on FE.fleeteventid = FEA.fleeteventid 
    inner join ERP_Tracking.dbo.FleetEventAlertType FEAT on FEAT.fleeteventtypeid = FEA.fleeteventtype
    inner join ERP_Tracking.dbo.Vehicles v on v.V_ID = FE.vehicleid";
    $query = sqlsrv_query($connection_crm, $stmt);
    if($query === false ) {
         die( print_r( sqlsrv_errors(), true));
    }
    while($row = sqlsrv_fetch_array($query, SQLSRV_FETCH_ASSOC)) {
        $data[] = $row;
    }
    $arr['success'] = true;
    $arr['data'] = $data;
    return $arr;
}

function create($conn, &$arr) {
    $fleeteventtype = $_POST['fleeteventtype'] ?? null;
    $value = $_POST['value'] ?? null;
    $fleetid = $_POST['fleetid'] ?? null;
    $vehicleids = $_POST['vehicleids'] ?? []; 
    $creationdate = date('Y-m-d H:i:s');

    if (empty($fleeteventtype) || empty($value) || empty($fleetid) || empty($vehicleids)) {
        $arr['message'] = 'All fields (fleeteventtype, value, fleetid, vehicleids) are required.';
        $arr['success'] = false;
        return;
    }

    if (!is_array($vehicleids)) {
        $vehicleids = array_map('trim', explode(',', $vehicleids));
    }

    if (!sqlsrv_begin_transaction($conn)) {
        $arr['message'] = 'Failed to start transaction.';
        $arr['success'] = false;
        return;
    }
    sqlsrv_begin_transaction($conn);

    $stmt = sqlsrv_prepare($conn, "INSERT INTO [ERP_Tracking].[dbo].[FleetEventAlert]
                ([fleeteventtype], [value], [fleetid], [creationdate])
                VALUES (?, ?, ?, ?)", [$fleeteventtype, $value, $fleetid, $creationdate]);
    if (sqlsrv_execute($stmt)) {
        $sql = "SELECT IDENT_CURRENT('ERP_Tracking.dbo.FleetEventAlert') AS LastInsertedID";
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
            $fleeteventid = $row['LastInsertedID'];
            foreach($vehicleids as $vehicleid){
                $vehiclestmt = sqlsrv_prepare($conn, "insert into [ERP_Tracking].[dbo].[FleetEventAssgined]
                    ([vehicleid], [fleeteventid]) VALUES (?, ?)", [$vehicleid, $fleeteventid]);
                if (sqlsrv_execute($vehiclestmt)) {   
                    sqlsrv_commit($conn);
                    $arr['message'] = "Data inserted successfully.";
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
}



function update($conn, &$arr) {
    $fleeteventid = $_POST['fleeteventid'] ?? null;
    $fleeteventtype = $_POST['fleeteventtype'] ?? null;
    $value = $_POST['value'] ?? null;
    $fleetid = $_POST['fleetid'] ?? null;
    $vehicleids = $_POST['vehicleids'] ?? [];
    $modificationdate = date('Y-m-d H:i:s');

    if (empty($fleeteventid)) {
        $arr['message'] = 'Fleet Event ID is required for update.';
        $arr['success'] = false;
        return;
    }

    if (!is_array($vehicleids)) {
        $vehicleids = array_map('trim', explode(',', $vehicleids));
    }

    sqlsrv_begin_transaction($conn);

    try {
        $fields = [];
        $params = [];

        if (!empty($fleeteventtype)) { $fields[] = "[fleeteventtype] = ?"; $params[] = $fleeteventtype; }
        if (!empty($value)) { $fields[] = "[value] = ?"; $params[] = $value; }
        if (!empty($fleetid)) { $fields[] = "[fleetid] = ?"; $params[] = $fleetid; }

        $fields[] = "[modificationdate] = ?";
        $params[] = $modificationdate;

        $setClause = implode(", ", $fields);
        $params[] = $fleeteventid;

        $stmt1 = "UPDATE [ERP_Tracking].[dbo].[FleetEventAlert] SET $setClause WHERE fleeteventid = ?";
        $query1 = sqlsrv_query($conn, $stmt1, $params);

        if ($query1 === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }

        $stmtDel = "DELETE FROM [ERP_Tracking].[dbo].[FleetEventAssgined] WHERE fleeteventid = ?";
        $delQuery = sqlsrv_query($conn, $stmtDel, [$fleeteventid]);

        if ($delQuery === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }

        foreach ($vehicleids as $vehicleid) {
            $stmtIns = "INSERT INTO [ERP_Tracking].[dbo].[FleetEventAssgined] ([vehicleid], [fleeteventid]) VALUES (?, ?)";
            $paramsIns = [$vehicleid, $fleeteventid];
            $insQuery = sqlsrv_query($conn, $stmtIns, $paramsIns);

            if ($insQuery === false) {
                throw new Exception(print_r(sqlsrv_errors(), true));
            }
        }

        sqlsrv_commit($conn);

        $arr['message'] = 'Fleet event and assignments updated successfully';
        $arr['success'] = true;
    } catch (Exception $e) {
        sqlsrv_rollback($conn);
        $arr['message'] = 'Transaction failed: ' . $e->getMessage();
        $arr['success'] = false;
    }
}


function delete($conn, &$arr) {
    $fleeteventid = $_POST['fleeteventid'] ?? null;

    if (empty($fleeteventid)) {
        $arr['message'] = 'Fleet Event ID is required for deletion.';
        $arr['success'] = false;
        return;
    }

    sqlsrv_begin_transaction($conn);

    try {
        $check = sqlsrv_query($conn, "SELECT fleeteventid FROM [ERP_Tracking].[dbo].[FleetEventAlert] WHERE fleeteventid = ?", [$fleeteventid]);
        if ($check === false || !sqlsrv_fetch_array($check, SQLSRV_FETCH_ASSOC)) {
            throw new Exception("Record not found for deletion.");
        }

        $stmt1 = "DELETE FROM [ERP_Tracking].[dbo].[FleetEventAssgined] WHERE fleeteventid = ?";
        $query1 = sqlsrv_query($conn, $stmt1, [$fleeteventid]);
        if ($query1 === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }

        $stmt2 = "DELETE FROM [ERP_Tracking].[dbo].[FleetEventAlert] WHERE fleeteventid = ?";
        $query2 = sqlsrv_query($conn, $stmt2, [$fleeteventid]);
        if ($query2 === false) {
            throw new Exception(print_r(sqlsrv_errors(), true));
        }

        sqlsrv_commit($conn);

        $arr['message'] = 'Fleet event and assignments deleted successfully';
        $arr['success'] = true;
    } catch (Exception $e) {
        sqlsrv_rollback($conn);
        $arr['message'] = 'Transaction failed: ' . $e->getMessage();
        $arr['success'] = false;
    }
}

echo json_encode($arr);
?>