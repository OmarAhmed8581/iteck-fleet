<?php 


require_once('../database.php');

header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$connection_tracking = track_connection();
$connection_crm = crm_connection();

$FleetId=$_POST['FleetId'];
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;
$offset = ($page - 1) * $limit;

$result = sqlsrv_query($connection_crm,"

    SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ".$FleetId."  AND B.OBJECTID <> 0 ORDER BY VEH_REG
    OFFSET ". $offset." ROWS
    FETCH NEXT ".$limit." ROWS ONLY

");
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
    $temp1['FNAME'] = (string) $row["FNAME"];
    $temp1['LNAME'] = (string) $row["LNAME"];
    $temp1['CORP_ID'] = (string) $row["CORP_ID"];
    $temp1['CORP_NAME'] = (string) $row["CORP_NAME"];
    $temp1['BANK_ID'] = (string) $row["BANK_ID"];
    $temp1['ENGINE'] = (string) $row["ENGINE"];
    $temp1['SEC_QUE'] = (string) $row["SEC_QUE"];
    $temp1['SEC_ANS'] = (string) $row["SEC_ANS"];
    array_push($vehicle_list1,$temp);
    $vehicle_list2[(string) $row["V_ID"]] = $temp1;
    $total_fleet= $total_fleet + 1;
}
$d1 = join(",",$vehicle_list);
$v_id = join(",",$vehicle_id);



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
FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id in (".$v_id.") order by V_Id ASC");
date_default_timezone_set("Asia/Karachi");
$login_time = date("Y-m-d H:i:s");

$total_moving = 0;
$total_nr = 0;
$total_parked = 0;
$total_idle = 0;
$total_stopped = 0;
$total_os = 0;
$total_hb = 0;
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

        
    if($lat!="" && $long!=""){

        try {
            $address = getGeocodedLocation($lat,$long);
        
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



    $TimeStamp="";

    if($gpstime!=""){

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

            }
            else if(intval($ign)==1 && intval($speed)>0){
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


$data['vehicle_list']=$vehicle_list2;
$data['total_fleet']=$total_fleet;
$data['total_moving']=$total_moving;
$data['total_idle']=$total_idle;
$data['total_stopped']=$total_stopped;
$data['total_nr']=$total_nr;
$data['total_os']=$total_os;
$data['total_hb']=$total_hb;

echo json_encode($data);






?>