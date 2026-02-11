<?php 
include('database.php');
// include('func.php');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000);


function get_current_track_data() {
    // Get the current date
    $current_date = date("Ymd");  // Formats date as "YYYYMMDD"
    $track_data = "TrackData" . $current_date;
    return $track_data;
}

function getDirection($angle) {
    // List of directions
    $directions = ['North', 'North East', 'East', 'South East', 'South', 'South West', 'West', 'North West'];

    // Convert the angle into the index of the direction array
    $degrees = ($angle * 8) / 360;

    // Round the value
    $degrees = round($degrees);

    // Adjust the index to wrap around the array (ensure the value stays within 0-7 range)
    $degrees = ($degrees + 8) % 8;

    // Return the corresponding direction
    return $directions[$degrees];
}

function getDatetimeDifference($dt1,$dt2)
{
    $datetime1 = new DateTime($dt1);
    $datetime2 = new DateTime($dt2);
    $interval = $datetime1->diff($datetime2);
    return $interval->d;
}

function get_fuel_prices($connection,$date)
{
    $fuel =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 * FROM FUEL_PRICES fp WHERE CREATION_DATE < ? ORDER BY CREATION_DATE DESC";  

    /* Execute the query. */  

    $params = array($date);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);

        // print_r($row);
        $fuel['petrol'] = $row['PERTOL'];
        $fuel['diesel'] = $row['DIESEL'];
        $fuel['cng'] = $row['CNG'];
        sqlsrv_free_stmt( $stmt);
        return $fuel;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

}

function get_fuel_avg($connection,$V_id)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE V_ID = ".$V_id;  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);

        // print_r($row);
        $fuel_avg['petrol'] = $row['PETROL_AVG'];
        $fuel_avg['diesel'] = $row['DIESAL_AVG'];
        $fuel_avg['cng'] = $row['CNG_AVG'];
        sqlsrv_free_stmt( $stmt);
        return $fuel_avg;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

// $VEH_REG = $_POST['VEH_REG'];
// $vehicle_arr = explode(',',$VEH_REG);
// $veh_search_string='';
// foreach ($vehicle_arr as $veh)
// {	$veh_search_string.="'".$veh."',";
// }
// $veh_search_string = substr($veh_search_string, 0, -1);
$login_time = date("Y-m-d H:i:s");
$get_current_track_data = get_current_track_data();
$sub_query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,
    B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = 1180   AND B.OBJECTID <> 0 ORDER BY VEH_REG";
$params=array();
$vehicle_list=array();
$stmt = sqlsrv_prepare($connection_crm, $sub_query, $params);
$fuel_prices  = get_fuel_prices($connection_crm,date('Y-m-d'));
if($stmt && sqlsrv_execute($stmt))
{ 
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
        $temp=array();
        array_push($vehicle_list,(string) $row['V_ID']);
    }
    $response=array();
    for ($i=0;$i<count($vehicle_list);$i++){
        $temp=array();
        $fuel_avg = get_fuel_avg($connection_crm,$vehicle_list[$i]);
        $sub_query = "select Vehicle_RegistrationNo  , Vehicle_Make,Vehicle_Model , Vehicle_Device , Vehicle_DeviceSerial from ERP_Tracking.dbo.VehiclesDetails where Vehicle_Id  = ?";
        $params=array($vehicle_list[$i]);
        $stmt = sqlsrv_prepare($connection_crm, $sub_query, $params);
        if ($stmt && sqlsrv_execute($stmt)) {
            $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
            if ($row) {
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Make'] = $row['Vehicle_Make'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Model'] = $row['Vehicle_Model'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_Device'] = $row['Vehicle_Device'];
                $response[$row['Vehicle_RegistrationNo']]['Vehicle_DeviceSerial'] = $row['Vehicle_DeviceSerial'];
                $response[$row['Vehicle_RegistrationNo']]['Distance traveled'] = 0;
                $response[$row['Vehicle_RegistrationNo']]['Fuel burned'] = 0;
                $response[$row['Vehicle_RegistrationNo']]['Engine value'] = 'NR';
                $response[$row['Vehicle_RegistrationNo']]['Geofence values'] = 0;


                $fuel_consumed=0;
                $fuel_price=0;
        


                $response[$row['Vehicle_RegistrationNo']]['coordnaties list'] = array();
                $sub_query  = "SELECT [VehicleId],[DateKey],[Distance],[FuelConsumed],[FuelCost] FROM [Tracking].[dbo].[CurrentDayVehicleSummary] where VehicleId=?";
                $params=array($vehicle_list[$i]);
                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if ($stmt && sqlsrv_execute($stmt)) {
                    $row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                    if ($row1) {
                        $response[$row['Vehicle_RegistrationNo']]['Distance traveled'] = round($row1['Distance'],2);
                        
                        $fuel_consumed=0;
                       
                        if ($fuel_avg['petrol'] != 0)
                        {
                            $fuel_consumed = round(($row1['Distance']/$fuel_avg['petrol']),2);
                            $fuel_price = round(($row1['Distance']/$fuel_avg['petrol'])*$fuel_prices['petrol'],2);
                        }
                        else if ($fuel_avg['diesel'] != 0)
                        {
                            $fuel_consumed = round(($row1['Distance']/$fuel_avg['diesel']),2);
                            $fuel_price = round(($row1['Distance']/$fuel_avg['diesel'])*$fuel_prices['petrol'],2);
                        }
                        else if ($fuel_avg['cng'] != 0)
                        {
                            $fuel_consumed = round(($row1['Distance']/$fuel_avg['cng']),2);
                            $fuel_price = round(($row1['Distance']/$fuel_avg['cng'])*$fuel_prices['cng'],2);
                        }

                        $response[$row['Vehicle_RegistrationNo']]['Fuel burned'] = $fuel_consumed;
                    }
                }


                $sub_query  = "SELECT count(*) as total_geofence FROM [Tracking].[dbo].[ConsoleWarning] where VehicleId =? AND CAST(GpsTime AS DATE) = CAST(GETUTCDATE() AS DATE)";
                $params=array($vehicle_list[$i]);
                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if ($stmt && sqlsrv_execute($stmt)) {
                    $row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                    if ($row1) {
                        $response[$row['Vehicle_RegistrationNo']]['Geofence values'] = $row1['total_geofence'];
                    }
                }

                $sub_query = "SELECT [GpsTime] , [Y] , [X] , [Speed] ,[Ignition],Angle     FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id = ?";
                $params=array($vehicle_list[$i]);
                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if ($stmt && sqlsrv_execute($stmt)) {
                    $row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
                    if ($row1) {
                        $response[$row['Vehicle_RegistrationNo']]['Date_time'] =$row1['GpsTime']->format('Y-m-d H:i:s');
                        $response[$row['Vehicle_RegistrationNo']]['Latitude'] = $row1['Y'];
                        $response[$row['Vehicle_RegistrationNo']]['Longitude'] = $row1['X'];
                        $response[$row['Vehicle_RegistrationNo']]['Speed'] = $row1['Speed'];
                        // $response[$row['Vehicle_RegistrationNo']]['Direction'] =getDirection($row1['Angle']);
                        $response[$row['Vehicle_RegistrationNo']]['Ignition'] =$row1['Ignition'] == 0 ? 'OFF' : 'ON';
                        $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row1["Y"]."&lng=".$row1["X"]."");
                        $xml = json_decode($xml);
                        $response[$row['Vehicle_RegistrationNo']]['Address'] = $xml->location;

                        $GPSTIME = $row1['GpsTime']->format('Y-m-d H:i:s');
                        $day=getDatetimeDifference($login_time,$GPSTIME);
                        if($day > 0){
                            $response[$row['Vehicle_RegistrationNo']]['Engine value'] = 'NR';
                        }else{
                            if(intval($row1['Ignition'])==0){
                                $response[$row['Vehicle_RegistrationNo']]['Engine value'] = 'stopped';
                            }
                            else if(intval($row1['Ignition'])==1 && intval($row1['Speed'])==0){
                                $response[$row['Vehicle_RegistrationNo']]['Engine value'] = 'idle';
                            }
                            else if(intval($row1['Ignition'])==1 && intval($row1['Speed'])>0){
                                $response[$row['Vehicle_RegistrationNo']]['Engine value'] = 'moving';
                            }
                        }
                    }
                }



                $sub_query = "SELECT [GpsTime] , [Y] , [X] , [Speed] ,[Ignition] ,Angle    FROM [Tracking].[dbo].$get_current_track_data where V_Id = ? order by GpsTime Asc";
                $params=array($vehicle_list[$i]);
                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if ($stmt && sqlsrv_execute($stmt)) {
                    $FirstIgnitionOnTime="";
                    $LastIgnitionOnTime="";
                    while( $row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
                        $temp=array('lat'=>$row1['Y'],'lon'=>$row1['X'],'direction'=>getDirection($row1['Angle']));
                        array_push($response[$row['Vehicle_RegistrationNo']]['coordnaties list'],$temp);
                        if($FirstIgnitionOnTime==""){
                            if($row1['Ignition']==1){
                              
                                $FirstIgnitionOnTime =  $row1['GpsTime']->format('Y-m-d H:i:s');
                                $response[$row['Vehicle_RegistrationNo']]['First Ignition On Time'] = $FirstIgnitionOnTime;
                                $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row1["Y"]."&lng=".$row1["X"]."");
                                $xml = json_decode($xml);
                                $response[$row['Vehicle_RegistrationNo']]['First Ignition Location'] = $xml->location;
                            }
                            
                        }
                        else{
                            if($row1['Ignition']==1){
                                $LastIgnitionOnTime = "";
                            }
                        }

                        if($LastIgnitionOnTime==""){
                            if($row1['Ignition']==0){
                               
                                $LastIgnitionOnTime =  $row1['GpsTime']->format('Y-m-d H:i:s');
                                $response[$row['Vehicle_RegistrationNo']]['Last Ignition Off Time'] = $LastIgnitionOnTime;
                                $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row1["Y"]."&lng=".$row1["X"]."");
                                $xml = json_decode($xml);
                                $response[$row['Vehicle_RegistrationNo']]['Last Ignition Location'] = $xml->location;
                            }
                            
                        }


                    }
                }

            }
        } else {
            // Handle error
            die(print_r(sqlsrv_errors(), true));
        }
    }
    header('Content-type: application/json');
    echo json_encode($response);
    die;
}
    



?>