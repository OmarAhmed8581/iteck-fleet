<?php

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


function getBetweenDates($startDate, $endDate)
{
    $rangArray = [];
        
    $startDate = strtotime($startDate);
    $endDate = strtotime($endDate);
         
    for ($currentDate = $startDate; $currentDate <= $endDate; 
                                    $currentDate += (86400)) {
                                            
        $date = date('Y-m-d', $currentDate);
        $rangArray[] = $date;
    }

    return $rangArray;
}


function distance($latitude1, $longitude1, $latitude2, $longitude2, $unit) {
    if (($latitude1 == $latitude2) && ($longitude1 == $longitude2)) {
        return 0;
    }
    $theta = $longitude1 - $longitude2; 

    $distance = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta))); 
    $distance = acos($distance); 
    $distance = rad2deg($distance); 
    $distance = $distance * 60 * 1.1515; 
    switch($unit) { 
      case 'miles': 
        break; 
      case 'kilometers' : 
        $distance = $distance * 1.609344; 
    } 
    return $distance;
  }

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
          
          $data = json_decode($response, true);
          
          return $data['location'];
      }
  
      curl_close($curl);
  } catch (Exception $e) {
      
      echo "Error: " . $e->getMessage();
      
  }
  
      
}


$connection_tracking = track_connection();
$connection_crm = crm_connection();
$vehicle_list = array();

$vehicle_id=$_POST['veh_id'];
$vehicle_id_arr = explode(",", $vehicle_id);

$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$source=0;
$destination=0;
$source_address="";
$source_time="";
$destination_address="";
$destination_time="";
$count_card=0;
$lat_lng_list=array();
$lat1=0.0;
$lon1=0.0;
$lat2=0.0;
$lon2=0.0;
$distance1=0;

$s = explode(" ",$start_time);
                            
$e = explode(" ",$end_time);
$dates = getBetweenDates($s[0], $e[0]);

$count = count($dates);
$sub_query="";
$params = array();
$stats=array();
$data=array();
$stops = array();
$lat_lng=array();
$data=array();
foreach($vehicle_id_arr as $vehicle_id){
    for ($i=0;$i<$count;$i++){
        if ($i==0){
            if($count==1){

                $d1 = explode("-",$dates[$i]);
                $tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
                $sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
                [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
            
                array_push( $params,$vehicle_id);
                array_push( $params,$start_time);
                array_push( $params,$end_time);
            }
            else{

                $d1 = explode("-",$dates[$i]);
                $tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
                
                $sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
                [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

                array_push( $params,$vehicle_id);
                array_push( $params,$start_time);
                
            }

        }
        else if ($i==$count-1){
            $d1 = explode("-",$dates[$i]);
            $tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
            $sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
            [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

            array_push( $params,$vehicle_id);
            array_push( $params,$end_time);
        }
        else{
            $d1 = explode("-",$dates[$i]);
            $tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
            $sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
            from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
            array_push( $params,$vehicle_id);
            

        }

    }

    
    // Initialize stop tracking variables
    $stop_duration_tracking = false;
    $stop_start_time = null;
    $stop_coords = null;
    $stop_location = null;


    try {

        $polyline=array();
        $lat_lng=array();
        $lat_list=array();
        $lng_list=array();
        $flat=true;

        $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
        if($stmt && sqlsrv_execute($stmt))
        { 

            while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){


                $flat=false;
                $gps_time = date_format($row["GpsTime"], 'Y-m-d H:i:s');
                $time_stamp = date_format($row["ServerTime"], 'Y-m-d H:i:s');
                $point="";
                if($row["Ignition"]==1){
                    if($row["X"]!="" && $row["Y"]!=""){

                        $point=strval($row["Y"]).",".strval($row["X"]).",".$gps_time.",".strval($row["Angle"]).",".$time_stamp.",".strval($row["Speed"]);
                        array_push($lat_list,(float)$row["Y"]);
                        array_push($lng_list,(float)$row["X"]);
                        $data['Ing'] = $row["Ignition"];
                        $data['lat'] = $row["Y"];
                        $data['lng'] = $row["X"];
                        $data['Gpstime'] = $gps_time;
                        $data['Angle'] = $row["Angle"];
                        $data['TimeStamp'] = $time_stamp;
                        $data['Speed'] = $row["Speed"];
                        $data['Distance'] = round($distance1,2);
                        array_push($lat_lng,$data);


                        $temp = array($row["Y"],$row["X"]);
                        array_push($polyline,$temp);
                    }
                    else{
                        $point="None";

                    }
                    
                }


                if($source == 0){
                    if($row["Ignition"]==1){
                        
                        if($row["X"]!="" && $row["Y"]!=""){

                            $source_time = date_format($row["GpsTime"], 'Y-m-d H:i:s');

                            $lat1 = (float)$row["Y"];
                            $lon1 = (float)$row["X"];
                            $source_address = getGeocodedLocation($row["Y"],$row["X"]);              
                        }
                        else{
                            $source_address="No address found";
                        }

                        $source=1;
                    }
                }
                else if($destination==0){
                    if($row["Ignition"]==0){

                        if($row["X"]!="" && $row["Y"]!=""){
                            $gps_time = date_format($row["GpsTime"], 'Y-m-d H:i:s');
                            $time_stamp = date_format($row["ServerTime"], 'Y-m-d H:i:s');
                            
                            $destination_address = getGeocodedLocation($row["Y"],$row["X"]);
                            $point=strval($row["Y"]).",".strval($row["X"]).",".$gps_time.",".strval($row["Angle"]).",".$time_stamp.",".strval($row["Speed"]);
                            $data['Ing'] = $row["Ignition"];
                            $data['lat'] = $row["Y"];
                            $data['lng'] = $row["X"];
                            $data['Gpstime'] = $gps_time;
                            $data['Angle'] = $row["Angle"];
                            $data['TimeStamp'] = $time_stamp;
                            $data['Speed'] = $row["Speed"]; 

                            $temp = array($row["Y"],$row["X"]);
                            array_push($polyline,$temp);
                            
                            
                            $lat2 = (float)$row["Y"];
                            $lon2 = (float)$row["X"];
                        }
                        else{
                            $destination_address="No address found";
                            $point="None";
                        }

                        $distance = distance($lat1, $lon1, $lat2, $lon2, "kilometers");
                        $distance1 += number_format((float)$distance, 2, '.', '');
                        if($distance1 > 0.5){
                            $data['Distance'] = round($distance1,2);
                            array_push($lat_list,$lat2);
                            array_push($lng_list,$lon2);
                            array_push($lat_lng,$data);
                            array_push($stats,$lat_lng);
                        
                        }
                        $destination_address="";
                        $source_address="";
                        $distance1 =0;
                        $source=0;
                        
                    }
                    else{
                        $lat2 = (float)$row["Y"];     
                        $lon2 = (float)$row["X"];
                        $distance = distance($lat1, $lon1, $lat2, $lon2, "kilometers");
                        $distance1 += number_format((float)$distance, 2, '.', '');
                        $lat1 = $lat2;
                        $lon1 = $lon2;

                    }

                }



                // Stop Logic

                if ($row["Ignition"] == 0 && $row["Y"] != 0 && $row["X"] != 0 && !$stop_duration_tracking) {
                    $stop_start_time = $time_stamp;
                    $stop_coords = array("lat" =>$row["Y"], "lng" => $row["X"]);
                    // $stop_location = getGeocodedLocation($row["Y"], $row["X"]);
                    $stop_duration_tracking = true;
                }

                if ($row["Ignition"] == 1 && $stop_duration_tracking) {
                    $start = strtotime($stop_start_time);
                    $end = strtotime($time_stamp);
                    $duration_sec = $end - $start;
                    if ($duration_sec > 1800) { // 1800 seconds = 30 minutes

                        $stop_location = getGeocodedLocation($row["Y"], $row["X"]);
                        $duration = gmdate("H:i:s", $duration_sec);
                        $stops[$vehicle_id][] = array(
                            "gps_time" => $stop_start_time,
                            "duration" => $duration,
                            "coordinates" => $stop_coords,
                            "address" => $stop_location
                        );
                    }

                    $stop_duration_tracking = false;
                    $stop_start_time = null;
                }
            
            }
        }
        $stat[$vehicle_id] = $stats;
        $poly[$vehicle_id] = $polyline;

    }
    catch(Exception $e) {

        echo $e;
        die;
    }
}

$response=array();
$response['trip']  = $stat;
$response['polyline']  = $poly;
$response['stops']  = $stops;
ob_start();
    header('Content-type: application/json');
    echo json_encode($response);
    header("Connection: close");
    header("Content-length: " . (string)ob_get_length());
    ob_end_flush();
    die;



?>
