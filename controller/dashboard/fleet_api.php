<?php 


require_once('../database.php');

header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$connection_tracking = track_connection();
$connection_crm = crm_connection();
$total_mileage=0;
$FleetId=$_POST['FleetId'];

if($FleetId == '1233' || $FleetId == '1237' || $FleetId == '786' || $FleetId == '1292' || $FleetId == '1296' ){
    
    $sub_query = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    LEFT join INSTALLATION i on i.V_ID = B.V_ID 
    LEFT join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ".$FleetId."  AND B.OBJECTID <> 0 ORDER BY VEH_REG";

   
}
else if($FleetId == '1441' || $FleetId =='1465'  ){
    
    $sub_query = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    LEFT join INSTALLATION i on i.V_ID = B.V_ID 
    LEFT join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ".$FleetId."  ORDER BY VEH_REG";

   
}
else{

    $sub_query = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = ".$FleetId."  AND B.OBJECTID <> 0 ORDER BY VEH_REG";
}

// echo $sub_query;
// die;

$result = sqlsrv_query($connection_crm,$sub_query);
$vehicle_list1 = array(); 
$vehicle_list2 = array(); 
$count2=1;
$vehicle_list = array();
$vehicle_id = array();
// $vehicle_list = array();
$data_link = array();
$total_fleet=0;






function getGeocodedLocation($lat, $long) {
    try {
      // Initialize cURL
      $curl = curl_init();
  
      // Set the request URL
      $url = 'http://192.168.20.244:777/geopoint?lat='.$lat.'&lng='.$long;
      curl_setopt($curl, CURLOPT_URL, $url);
  
      // Set the request method to GET
      curl_setopt($curl, CURLOPT_HTTPGET, true);
  
      // Set the expected response as JSON
      curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
      ));
  
      // Set cURL option to return the response as a string
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
  
      // Execute the cURL request
      $response = curl_exec($curl);
  
      // Check if cURL request was successful
      if ($response === false) {
          throw new Exception(curl_error($curl));
      } else {
          // Process the JSON response
          $data = json_decode($response, true);
          // Handle the data as needed
          return $data['location'];
      }
  
      // Close cURL
      curl_close($curl);
  } catch (Exception $e) {
      // Handle any exceptions
      echo "Error: " . $e->getMessage();
      
  }
  
      
}


function getDatetimeDifference($dt1,$dt2)
{
    $datetime1 = new DateTime($dt1);
    $datetime2 = new DateTime($dt2);
    $interval = $datetime1->diff($datetime2);
    return $interval->d;
}

function getDatetimeDifferencehour($dt1, $dt2)
{
    $datetime1 = new DateTime($dt1);
    $datetime2 = new DateTime($dt2);

    $interval = $datetime1->diff($datetime2);

    // convert difference to total hours
    $hours = ($interval->days * 24) + $interval->h + ($interval->i / 60);

    return $hours > 3; // true if more than 2 hours, else false
}

function FleetOverSpeed($connection,$fleet_id){
    $tsql = "
        SELECT [FOSID]
        ,[Fleetid]
        ,[Overspeed]
        ,[CreationDate]
        ,[ModificationDate]
        FROM [ERP_Tracking].[dbo].[FleetOverspeed] with (NOLOCK) where Fleetid = ?
    ";

    
    $params = array($fleet_id);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
      
        // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        if ($row === false) {
            // No result found
            return 0;
        }

       
        return $row['Overspeed'];
    }   
    else   
    {  
		return 0;
    }  
    return 0;
}


$fleet_overspeed = FleetOverSpeed($connection_crm,$FleetId);
if ($result === false) {
    echo json_encode(['error' => 'Query failed', 'details' => sqlsrv_errors()]);
    exit;
}

$data=array();
while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){

    $temp=array();
    array_push($temp,(string) $row["OBJECTID"]);
    array_push($temp,(string) $row["V_ID"]);
    array_push($temp,(string) $row["VEH_REG"]);
    array_push($vehicle_list,(string) $row["OBJECTID"]);
    array_push($vehicle_id,(string) $row["V_ID"]);
    $temp1=array();
    $temp1['Objectid'] = (string) $row["OBJECTID"];
    $temp1['VEH_REG'] = (string) $row["VEH_REG"];
    $v_id = $row["V_ID"];
    $sub_query1 = "select dbo.[GetVehiclesUserName]($v_id)";
        
    // $params=array();
    $stmt1 = sqlsrv_query($connection_crm, $sub_query1);
    $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
    if ($row1 !== null) {
        $temp1['FNAME'] = (string) $row1[0];
    } else {
        $temp1['FNAME'] = (string) $row["FNAME"];
    }
    // $temp1['FNAME'] = (string) $row["FNAME"];
    $temp1['LNAME'] = (string) $row["LNAME"];
    $temp1['CORP_ID'] = (string) $row["CORP_ID"];
    $temp1['CORP_NAME'] = (string) $row["CORP_NAME"];
    $temp1['V_ID'] = (string) $row["V_ID"];
    $temp1['BANK_ID'] = (string) $row["BANK_ID"];
    $temp1['ENGINE'] = (string) $row["ENGINE"];
    $temp1['CHASIS'] = (string) $row["CHASIS"];
    $temp1['SEC_QUE'] = (string) $row["SEC_QUE"];
    $temp1['SEC_ANS'] = (string) $row["SEC_ANS"];
    array_push($vehicle_list1,$temp);
    $vehicle_list2[(string) $row["V_ID"]] = $temp1;
    $total_fleet= $total_fleet + 1;
}

$total_moving = 0;
$total_nr = 0;
$total_parked = 0;
$total_idle = 0;
$total_stopped = 0;
$total_os = 0;
$total_hb = 0;
$total_overspeed = 0;
$bulkCoordinates = [];

if(count($vehicle_list)>0){


    $d1 = join(",",$vehicle_list);
    $v_id = join(",",$vehicle_id);

    // echo $v_id;
    // die;


    // Total Mileages

    $year = Date('Y');
    $Month = Date('m');

    $query="select sum(Distance) as total_distance from MonthlySummary with (NOLOCK) where MONTH =? and YEAR = ? and VehicleId in ($v_id)";

    // $result = sqlsrv_query($connection_tracking,$query);


    $params=array($Month,$year);
    $stmt = sqlsrv_prepare($connection_tracking, $query, $params);
    if($stmt && sqlsrv_execute($stmt))
    { 
        $drow = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        $total_mileage =  round($drow['total_distance'],2);
    }
    // echo $total_mileage;
    // die;

    // Location

    $address_check = false;
    if(count($vehicle_list)<500){
        $address_check = true;
    }


    $NR='true';
    if($FleetId == 1536 || $FleetId == 1537 || $FleetId == 1538){
        $NR = 'false';
    }




    $result1 = sqlsrv_query($connection_tracking,"SELECT [V_Id]
    ,[ServerTime]
    ,[GpsTime]
    ,[Y]
    ,[X]
    ,[Angle]
    ,[Speed]
    ,[Altitude]
    ,[Valid]
    ,[Satelites]
    ,[Ignition]
    ,[EngineCut]
    ,[Battery]
    ,[BackupBattery]
    ,[PowerVolt]
    ,[GSMSignal]
    ,[HarshBrake]
    ,[HarshAccel]
    ,[HarshCorner]
    ,[SeatBelt]
    ,vc.[landmark]
    FROM [Tracking].[dbo].[VehicleLastLocation] vl with (NOLOCK)  
    left join [Tracking].[dbo].[vehiclecurrentlandmark1] vc on vl.V_Id = vc.[vid] where V_Id in (".$v_id.") order by V_Id ASC");
    date_default_timezone_set("Asia/Karachi");
    $login_time = date("Y-m-d H:i:s");

    if ($result1 === false) {
        echo json_encode(['error' => 'Query failed', 'details' => sqlsrv_errors()]);
        exit;
    }

    while($row1=sqlsrv_fetch_array( $result1, SQLSRV_FETCH_ASSOC)){



        $hours = 0;
        // $seat_belt = "N/A";
        $speed=0;
        $direction=0;
        $lat=0;
        $long=0;
        $ign=0;
        $time_stamp="";
        $gpstime="";
        $status="not reporting";
        $day = 0;
        $seat_belt = "N/A";
        
        $value = $row1["Ignition"];
        
        if($row1["SeatBelt"]==1){
            $seat_belt = "Fastened";
        }
        else if($row1["SeatBelt"]==0){
            $seat_belt = "Not Fastened";
        }

        // $temp1=array();
        // $temp1['SeatBelt'] =$seat_belt;
        

        $speed =  $row1["Speed"];
        $direction= $row1["Angle"];
        $lat=$row1["Y"];
        $long=$row1["X"];
        $TimeStamp=$row1["GpsTime"];
        $ign=$row1["Ignition"];
        $gpstime=$row1["GpsTime"];
        $PowerVolt = 0;

        if (!empty($row1["Battery"]) && is_numeric($row1["Battery"])) {
            $battery = $row1["Battery"];

            if ($battery > 100) {
                // Value is in millivolts
                $PowerVolt = $battery / 1000;
            } else {
                // Already in volts
                $PowerVolt = $battery;
            }
        }

        
        if($speed==""){
            $speed="0";
        }

        if($ign==""){
            $ign=0;
        }
                            
        $GPSTIME="";

        if($gpstime!=""){
            $GPSTIME = $gpstime->format('Y-m-d H:i:s');
        }
        else{
            $GPSTIME="No GPS Time found";
        }
        $address="None";
        if($address_check){

            
                
            if($lat!="" && $long!=""){

                try {
                    $address = !empty($row1["landmark"]) ? $row1["landmark"] : "NA";
                }
                
                //catch exception
                catch(Exception $e) {
                    echo 'Message: ' .$e->getMessage();
                    $address = "NA";
                }
                
            }
            else{
                $address="None";
                $speed = "0";
            
            }
        }



        $TimeStamp="";

        if($gpstime!=""){

            

            if($NR=='true'){
                $day=getDatetimeDifference($login_time,$GPSTIME);
                if($day > 0){
                    
                    $total_nr+=1;
                    $vehicle_list2[(string) $row1["V_Id"]]['status']  = "NR";
                    $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                    $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                    $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                    $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                    $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                    $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                    $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                    $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                    $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                }
                else{
                    
                    if(intval($ign)==0){

                        $total_stopped+=1;
                        $vehicle_list2[(string) $row1["V_Id"]]['status']  = "stopped";
                        $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                        $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                        $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                        $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                        $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                        $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                        $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                        $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                        $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
            
                    }
                    else if(intval($ign)==1 && intval($speed)==0){
                        $total_idle+=1;
                        $vehicle_list2[(string) $row1["V_Id"]]['status']  = "idling";
                        $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                        $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                        $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                        $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                        $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                        $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                        $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                        $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                        $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;

                    }
                    else if(intval($ign)==1 && intval($speed)>0){

                        if($fleet_overspeed>0){
                            if(intval($speed)>=$fleet_overspeed){

                                // echo  $row1["V_Id"];
                                // die;
                                $total_os+=1;
                                $vehicle_list2[(string) $row1["V_Id"]]['status']  = "speeding";
                                $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                                $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                                $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                                $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                                $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                                $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                                $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                                $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                                $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;

                                // var_dump($vehicle_list2[(string) $row1["V_Id"]]);
                                // die;



                            }else{
                                $total_moving+=1;
                                $vehicle_list2[(string) $row1["V_Id"]]['status']  = "moving";
                                $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                                $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                                $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                                $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                                $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                                $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                                $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                                $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                                $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                            }
                        }
                        else{   
                            $total_moving+=1;
                            $vehicle_list2[(string) $row1["V_Id"]]['status']  = "moving";
                            $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                            $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                            $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                            $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                            $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                            $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                            $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                            $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                            $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                        }
                    
                    }
                }
            }
            else{
                $hour=getDatetimeDifferencehour($login_time,$GPSTIME);

                if($hour){
                    
                    $total_nr+=1;
                    $vehicle_list2[(string) $row1["V_Id"]]['status']  = "NR";
                    $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                    $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                    $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                    $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                    $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                    $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                    $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                    $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                    $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                }
                else{
                    
                    if(intval($ign)==0){

                        $total_stopped+=1;
                        $vehicle_list2[(string) $row1["V_Id"]]['status']  = "stopped";
                        $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                        $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                        $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                        $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                        $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                        $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                        $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                        $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                        $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
            
                    }
                    else if(intval($ign)==1 && intval($speed)==0){
                        $total_idle+=1;
                        $vehicle_list2[(string) $row1["V_Id"]]['status']  = "idling";
                        $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                        $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                        $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                        $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                        $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                        $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                        $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                        $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                        $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;

                    }
                    else if(intval($ign)==1 && intval($speed)>0){

                        if($fleet_overspeed>0){
                            if(intval($speed)>=$fleet_overspeed){

                                // echo  $row1["V_Id"];
                                // die;
                                $total_os+=1;
                                $vehicle_list2[(string) $row1["V_Id"]]['status']  = "speeding";
                                $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                                $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                                $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                                $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                                $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                                $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                                $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                                $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                                $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;

                                // var_dump($vehicle_list2[(string) $row1["V_Id"]]);
                                // die;



                            }else{
                                $total_moving+=1;
                                $vehicle_list2[(string) $row1["V_Id"]]['status']  = "moving";
                                $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                                $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                                $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                                $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                                $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                                $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                                $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                                $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                                $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                            }
                        }
                        else{   
                            $total_moving+=1;
                            $vehicle_list2[(string) $row1["V_Id"]]['status']  = "moving";
                            $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
                            $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
                            $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
                            $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
                            $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
                            $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
                            $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
                            $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;
                            $vehicle_list2[(string) $row1["V_Id"]]['PowerVolt']  =$PowerVolt;
                        }
                    
                    }
                }
            }
        }
        else{
            $total_nr+=1;

            $vehicle_list2[(string) $row1["V_Id"]]['status']  = "NR";
            $vehicle_list2[(string) $row1["V_Id"]]['speed']  =$speed;
            $vehicle_list2[(string) $row1["V_Id"]]['lat']  =$lat;
            $vehicle_list2[(string) $row1["V_Id"]]['lon']  =$long;
            $vehicle_list2[(string) $row1["V_Id"]]['angle']  =$direction;
            $vehicle_list2[(string) $row1["V_Id"]]['GPStime']  =$GPSTIME;
            $vehicle_list2[(string) $row1["V_Id"]]['location']  =$address;
            $vehicle_list2[(string) $row1["V_Id"]]['ign']  =$ign;
            $vehicle_list2[(string) $row1["V_Id"]]['seatbelt']  =$seat_belt;   
        }
    }
}
// Bulk Location


$data['vehicle_list']=$vehicle_list2;
$data['total_fleet']=$total_fleet;
$data['total_moving']=$total_moving;
$data['total_idle']=$total_idle;
$data['total_stopped']=$total_stopped;
$data['total_nr']=$total_nr;
$data['total_os']=$total_os;
$data['total_hb']=$total_hb;
$data['overspeed']=$fleet_overspeed;
$data['total_mileage']=round($total_mileage);
echo json_encode($data,JSON_INVALID_UTF8_IGNORE);


?>