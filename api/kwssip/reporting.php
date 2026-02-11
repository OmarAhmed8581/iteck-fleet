<?php


include('database.php');
include('func.php');
ini_set('max_execution_time', '3600');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
header("Access-Control-Allow-Headers: Authorization, Content-Type, Access-Control-Allow-Origin, Accept");
ini_set("pcre.backtrack_limit", "5000000");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000); 

$response=array();


function validate_bearer_token($token) {
    // Validate against the provided token
    $valid_token = '3d2c1982ca560fa70ab70ea571609ccf2f39f43b';
    return $token === $valid_token;
}

// Function to extract Bearer token from the Authorization header
function get_bearer_token() {
    $headers = apache_request_headers();
    if (isset($headers['Authorization'])) {
        $matches = [];
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}


$token = get_bearer_token();
if (!$token || !validate_bearer_token($token)) {
    
    $response['status']=false;
    $response['messages']='Authorization failed';
    $response['data']=array();

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response);
    exit;
}



if(isset($_GET['vehicle']) && isset($_GET['starttime']) && isset($_GET['endttime'])){


    $vehicle = $_GET['vehicle'];
    $starttime = $_GET['starttime'];
    $endtime = $_GET['endttime'];
    $s = explode(" ",$starttime);               
    $e = explode(" ",$endtime);
    $date = getBetweenDates($s[0],$e[0]);
    $connecton_crm = crm_connection();
    $connecton_tracking = track_connection();
    $fuel_prices = get_fuel_prices($connecton_crm,$starttime);

    if($vehicle!=''){
        $vehicle_arr = explode(',',$vehicle);    
        $response['status']=true;
        $response['messages']='Authorization success';
        $response['data']=array();
        foreach ($vehicle_arr as $vehicle) {
            $vehicle = str_ireplace (' ', '', $vehicle);
            $customerdetail = CustomerData($connecton_crm, $vehicle);
            if (isset($customerdetail['V_ID'])) {
                $fuel_avg_array = get_fuel_avg($connecton_crm,$customerdetail['ObjectId']);
                $report_track=report_tracking($connecton_tracking,$starttime,$endtime,$customerdetail['V_ID'],$date,$fuel_avg_array,$fuel_prices);
                $result = array(
                    'vehicle reg' => $vehicle,
                    'Driver name' => $customerdetail['Name'],
                    'Distance covered' => $report_track['Totaldistance'],
                    'Fuel consumed' => $report_track['Totalfuel_consumed'],
                    'Fuel price' => $report_track['Totalfuel_price'],
                    'Stop duration' => $report_track['stop_dur'],
                    'movement duration' => $report_track['mov_duration'],
                    'avg speed' => $report_track['avg_speed'],
                    'max speed' => $report_track['max_speed'],
                    'harsh brake' => $report_track['harsh_brake'],
                    'harsh accelertation' => $report_track['harsh_acc'],
                    'excess idling' => $report_track['excess_idling'],
                    'overspeedcount' => $report_track['overspeedcount'],
                );
                array_push($response['data'], $result);
            }
        }
    }
    else{

        $result = sqlsrv_query($connecton_crm,"
            SELECT B.V_ID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
            INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
            inner join INSTALLATION i on i.V_ID = B.V_ID 
            inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
            LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
            LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
            WHERE A.[FleetId] = 780 AND B.OBJECTID <> 0 ORDER BY VEH_REG
        ");
        $vehicle_arr = array();
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
            array_push($vehicle_arr,(string) $row[1]);   
        }
        $response['status']=true;
        $response['messages']='Authorization success';
        $response['data']=array();

        foreach ($vehicle_arr as $vehicle) {
            $max_speeds = array();
            $avg_speeds = array();
            $customerdetail = CustomerData($connecton_crm, $vehicle);
            if (isset($customerdetail['V_ID'])) {
                $fuel_avg_array = get_fuel_avg($connecton_crm,$customerdetail['ObjectId']);
                $report_track=report_tracking($connecton_tracking,$starttime,$endtime,$customerdetail['V_ID'],$date,$fuel_avg_array,$fuel_prices);
                $result = array(
                    'vehicle reg' => $vehicle,
                    'Driver name' => $customerdetail['Name'],
                    'Distance covered' => $report_track['Totaldistance'],
                    'Fuel consumed' => $report_track['Totalfuel_consumed'],
                    'Fuel price' => $report_track['Totalfuel_price'],
                    'Stop duration' => $report_track['stop_dur'],
                    'movement duration' => $report_track['mov_duration'],
                    'avg speed' => $report_track['avg_speed'],
                    'max speed' => $report_track['max_speed'],
                    'harsh brake' => $report_track['harsh_brake'],
                    'harsh accelertation' => $report_track['harsh_acc'],
                    'excess idling' => $report_track['excess_idling'],
                    'overspeedcount' => $report_track['overspeedcount'],
                );
                array_push($response['data'], $result);
            }
        }
    }
}
else{
    $response['status']=FALSE;
    $response['messages']='Authorization success';
    $response['data']=array();
}
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);

?>