<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include('database.php');

$arr = ["message" => "", "success" => false];

view($connection_tracking, $connection_crm, $arr);

function view($conn, $connection_crm, &$arr) {

    $st = $_GET['startTime'] ?? null;
    $et = $_GET['endTime'] ?? null;
    // $speedLimit = $_GET['speedLimit'] ?? null;
    $speedLimit = 40;
    // $reg = $_GET['reg'] ?? null;

    // Validate inputs
    if (empty($st) || empty($et)) {
        $arr["message"] = "Start and end time are required.";
        echo json_encode($arr);
        return;
    }
    if (empty($speedLimit) ) {
        $arr["message"] = "Speed limit is required.";
        echo json_encode($arr);
        return;
    }

    if ($speedLimit==0 ) {
        $arr["message"] = "Speed much be more than 0.";
        echo json_encode($arr);
        return;
    }
    // if (empty($reg)) {
    //     $arr["message"] = "Registration number is required.";
    //     echo json_encode($arr);
    //     return;
    // }

    // Fetch vehicle details
    $vehicleDetails= getVehicleDetails($connection_crm);
    $data1 = $vehicleDetails['data'];
    // echo json_encode($data1);
    // die;
    $vehicle_ids = $vehicleDetails['vehicle_ids'];
    $data = [];
    // for($i=0;$i<count($data1);$i++){

        // $vehicleDetails = $data1[$i];

        // var_dump($vehicleDetails);
        // die;
        
        // MODEL FIX (case-insensitive + flexible)
        // $model = strtoupper(trim($vehicleDetails['MODEL'] ?? ''));

    
        

        // $vid = $vehicleDetails['V_id'] ?? null;

        // if (empty($vid)) {
        //     $arr["message"] = "Vehicle ID not found.";
        //     echo json_encode($arr);
        //     return;
        // }

        // Split datetime
        $s = explode(" ", $st);
        $e = explode(" ", $et);

        // Generate date list
        $dates = getBetweenDates($s[0], $e[0]);
        $count = count($dates);

        $sub_query = "";

        for ($i = 0; $i < $count; $i++) {

            $d1 = explode("-", $dates[$i]);
            $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

            // Start date
            if ($i == 0) {
                if ($count == 1) {
                    $sub_query = "SELECT [V_Id],[GpsTime],[Y],[X],[Speed] 
                                FROM [Tracking].[dbo].[$tdate]
                                WHERE Speed > ? and Ignition = 1 AND V_Id in ($vehicle_ids) 
                                AND GpsTime >= ? AND GpsTime <= ? 
                                ORDER BY V_Id,GpsTime ASC";
                } else {
                    $sub_query = "SELECT [V_Id],[GpsTime],[Y],[X],[Speed] 
                                FROM [Tracking].[dbo].[$tdate]
                                WHERE Speed > ? and Ignition = 1 AND V_Id in ($vehicle_ids) 
                                AND GpsTime >= ?
                                UNION ";
                }
            }
            // Last date
            else if ($i == $count - 1) {
                $sub_query .= "SELECT [V_Id],[GpsTime],[Y],[X],[Speed] 
                                FROM [Tracking].[dbo].[$tdate]
                                WHERE Speed > ? and Ignition = 1 AND V_Id in ($vehicle_ids) 
                                AND GpsTime <= ?
                                ORDER BY V_Id,GpsTime ASC ";
            }
            // Middle dates
            else {
                $sub_query .= "SELECT [V_Id],[GpsTime],[Y],[X],[Speed] 
                                FROM [Tracking].[dbo].[$tdate]
                                WHERE Speed > ? and Ignition = 1 AND V_Id in ($vehicle_ids)
                                UNION ";
            }
        }

        // Bind parameters properly
        $params = [];

        if ($count == 1) {
            $params = [$speedLimit, $st, $et];
        } else {
            foreach ($dates as $i => $d) {
                if ($i == 0) {
                    $params[] = $speedLimit;
                    $params[] = $st;
                } elseif ($i == $count - 1) {
                    $params[] = $speedLimit;
                    $params[] = $et;
                } else {
                    $params[] = $speedLimit;
                }
            }
        }

        $stmt = sqlsrv_prepare($conn, $sub_query, $params);

        if (!$stmt || !sqlsrv_execute($stmt)) {
            $arr["message"] = "Query execution failed";
            $arr["errors"] = sqlsrv_errors();
            echo json_encode($arr);
            return;
        }

        

        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $vid = $result['V_Id'];
            if($result['Speed']>40){
                $result['Speed'] = 40;
            }


            $data[] = [
                "Lat"    => $result['Y'],
                "Long"   => $result['X'],
                "Speed"       => $result['Speed'],
                "Timestamp"   => $result['GpsTime']->format('Y-m-d H:i:s'),
                "VehicleNumber" => $data1[$vid]['REG'],
                "TrackerCompanyName" => 'iTecknologi',
                "Make"        => $data1[$vid]['MAKE'],
                "Model"       => $data1[$vid]['MODEL'],
                "OwnerName"   => $data1[$vid]['CN'],
                "OwnerAddress"=> $data1[$vid]['ADDRESS'],
                "OwnerCnic"   => $data1[$vid]['CNIC'],
                "OwnerNumber" => $data1[$vid]['CELL'],
                "VehicleRegistrationRegion"=>NULL,
                "VehicleType"=>NULL,
            ];
        }
    
    // }
    // echo json_encode($data);

    if (empty($data)) {
        $arr["message"] = "No speed violations found.";
        $arr["success"] = false;
    } else {
        $arr["data"] = $data;
        $arr["message"] = "Data loaded successfully.";
        $arr["success"] = true;
    }

    echo json_encode($arr);
}

function getVehicleDetails($connection) {

    $detail = [
        'V_id' => null,
        'REG' => '-',
        'MAKE' => '-',
        'MODEL' => '-',
        'CN' => '-',
        'CELL' => '-',
        'ADDRESS' => '-'
    ];

    $tsql = "SELECT top(50) Vehicle_Id, Vehicle_RegistrationNo, CustomerName, Vehicle_Make, Vehicle_Model, CellNo, Address1,CNIC
             FROM ERP_Tracking.dbo.CRMVehiclesDetails_V crm
			 
			 join  ERP_Tracking.dbo.FleetVehicles fv on fv.VehicleId = crm.Vehicle_Id and  FleetId = 1616  and OBJECTID <> 0
            ";

    // $params = [$reg];
    $stmt = sqlsrv_prepare($connection, $tsql);

    if ($stmt && sqlsrv_execute($stmt)) {
        // $data=array();
        $vehicle_ids="";
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            // $detail['V_id'] = $row['Vehicle_Id'];
            // $detail['REG'] = $row['Vehicle_RegistrationNo'];
            // $detail['MAKE'] = $row['Vehicle_Make'];
            // $detail['MODEL'] = $row['Vehicle_Model'];
            // $detail['CN'] = $row['CustomerName'];
            // $detail['CELL'] = $row['CellNo'];
            // $detail['ADDRESS'] = $row['Address1'];
            // $detail['CNIC'] = $row['CNIC'];
            $vehicle_ids .= $row['Vehicle_Id'] . ",";

            $data[$row['Vehicle_Id']]['V_id'] = $row['Vehicle_Id'] ?? null;
            $data[$row['Vehicle_Id']]['REG'] = $row['Vehicle_RegistrationNo'] ?? '-';
            $data[$row['Vehicle_Id']]['MAKE'] = $row['Vehicle_Make'] ?? '-';
            $data[$row['Vehicle_Id']]['MODEL'] = $row['Vehicle_Model'] ?? '-';
            $data[$row['Vehicle_Id']]['CN'] = $row['CustomerName'] ?? '-';
            $data[$row['Vehicle_Id']]['CELL'] = $row['CellNo'] ?? '-';
            $data[$row['Vehicle_Id']]['ADDRESS'] = $row['Address1'] ?? '-';
            $data[$row['Vehicle_Id']]['CNIC'] = $row['CNIC'] ?? '-';
            // array_push($data,$detail);
        }
        // var_dump($data);
        $vehicle_ids = rtrim($vehicle_ids, ",");
        return [
            "data" => $data,
            "vehicle_ids" => $vehicle_ids
        ];
    } else {
        die(json_encode(["error" => sqlsrv_errors()]));
    }
}

function getBetweenDates($startDate, $endDate)
{
    $rangArray = [];
    $startDate = strtotime($startDate);
    $endDate = strtotime($endDate);

    for ($currentDate = $startDate; $currentDate <= $endDate; $currentDate += 86400) {
        $rangArray[] = date('Y-m-d', $currentDate);
    }
    return $rangArray;
}

?>
