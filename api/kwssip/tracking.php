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
// Function to validate Bearer token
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
if(isset($_GET['vehicle'])){


    // Comman separated vehicle
    $vehicle = $_GET['vehicle'];

    $connecton_crm = crm_connection();
    $connecton_tracking = track_connection();


    if($vehicle!=''){

        $vehicle_arr = explode(',',$vehicle);  
        $response['status']=true;
        $response['messages']='Authorization success';
        $response['data']=array();
        foreach ($vehicle_arr as $vehicle) {
            $vehicle = str_ireplace (' ', '', $vehicle);
           
            $customerdetail = CustomerData($connecton_crm, $vehicle);
            if (isset($customerdetail['V_ID'])) {
                $exp_time = date("Y-m-d H:i:s", strtotime('+24 hours'));
                get_live_track_link($vehicle,$exp_time);
                $current_location = current_location($connecton_tracking, $customerdetail['V_ID']);
                $Track_Tokens = Track_Tokens($connecton_tracking, $customerdetail['ObjectId']);
            
                // Check if $Track_Tokens['Token'] is defined
                if (isset($Track_Tokens['Token'])) {
                    $live_link = 'https://iot.itecknologi.com/fleet/track_by_token.php?q='. $Track_Tokens['Token'];
                } else {
                    $live_link = ''; // or any default value you want to assign
                }
                
                $result = array(
                    'vehicle reg' => $vehicle,
                    'speed' => $current_location['Speed'],
                    'ignition status' => $current_location['Ignition'],
                    'driver name' => $customerdetail['Name'],
                    'current longitude and latitude' => $current_location['Y'] . ',' . $current_location['X'],
                    'current location' => getGeocodedLocation($current_location['Y'], $current_location['X']),
                    'live link' => $live_link // Use the conditional value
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
            $customerdetail = CustomerData($connecton_crm, $vehicle);
            if (isset($customerdetail['V_ID'])) {
                $exp_time = date("Y-m-d H:i:s", strtotime('+24 hours'));
                get_live_track_link($vehicle,$exp_time);
                $current_location = current_location($connecton_tracking, $customerdetail['V_ID']);
                $Track_Tokens = Track_Tokens($connecton_tracking, $customerdetail['ObjectId']);
            
                // Check if $Track_Tokens['Token'] is defined
                if (isset($Track_Tokens['Token'])) {
                    $live_link = 'https://iot.itecknologi.com/fleet/track_by_token.php?q='. $Track_Tokens['Token'];
                } else {
                    $live_link = ''; // or any default value you want to assign
                }
                
                $result = array(
                    'vehicle reg' => $vehicle,
                    'speed' => $current_location['Speed'],
                    'ignition status' => $current_location['Ignition'],
                    'driver name' => $customerdetail['Name'],
                    'current longitude and latitude' => $current_location['Y'] . ',' . $current_location['X'],
                    'current location' => getGeocodedLocation($current_location['Y'], $current_location['X']),
                    'live link' => $live_link // Use the conditional value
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