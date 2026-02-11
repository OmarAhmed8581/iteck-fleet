<?php 
session_start();
require_once('../database.php');

header('Access-Control-Allow-Origin: *');


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);


// $Fleetid=$_POST['fleet_id'];
// Fuel Calibration Code
function interpolateY($calibrationData, $x) {
    $size = count($calibrationData);
    // echo $x;
    // die;
    // var_dump($calibrationData);
    // die;
    if ($x < $calibrationData[0]['x'] || $x > $calibrationData[$size - 1]['x']) {
        return 0;
    }

    for ($i = 0; $i < $size - 1; $i++) {
        if ($x >= $calibrationData[$i]['x'] && $x <= $calibrationData[$i + 1]['x']) {
            // Linear interpolation
            $x0 = $calibrationData[$i]['x'];
            $y0 = $calibrationData[$i]['y'];
            $x1 = $calibrationData[$i + 1]['x'];
            $y1 = $calibrationData[$i + 1]['y'];

            return $y0 + (($y1 - $y0) * (($x - $x0) / ($x1 - $x0)));
        }
    }

    throw new Exception("x value not in range");
}


function getDatetimeDifference($dt1,$dt2)
{
    $datetime1 = new DateTime($dt1);
    $datetime2 = new DateTime($dt2);
    $interval = $datetime1->diff($datetime2);
    return $interval->d;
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
          // Process the JSON response
          $data = json_decode($response, true);
          // Handle the data as needed
          return $data['location'];
      }
  
      // Close cURL
      curl_close($curl);
  } catch (Exception $e) {
      // Handle any exceptions
      return 'N/A';
      
  }
  
      
}


function get_vehicle_sensor($connection_crm,$vehicle_id){

	$tsql = "SELECT [VehicleId]
			,[Name]
			,[Min]
			,[Max]
			,[Formula]
			,[Unit]
			,[Calibration]
		FROM [VehicleSensors] where [VehicleId] =  ?;";  

    /* Execute the query. */  

   	$params = array($vehicle_id);

	$stmt = sqlsrv_prepare($connection_crm, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{

        // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        if(count($row)==0){
            return NULL;
        }
        return $row['Calibration'];
    }   
    else   
    {  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
    }  
    return NULL;
}



$response=array();
if(!array_key_exists('FleetId',$_SESSION)){
    $response['status']=false;
    $response['messages']='Session Expired Please reload the pages.';
    header('Content-type: application/json');
    echo json_encode($response);
    die;
}
$Fleetid=$_SESSION['FleetId'];
$Overspeed=$_GET['overspeed'];
$dbhandle = crm_connection();
$connection_tracking = track_connection();


// Values to be inserted or updated
// $Fleetid = 123;
// $Overspeed = 75;
// $CreationDate = date("Y-m-d H:i:s");
// $ModificationDate = date("Y-m-d H:i:s");

// Check if Fleetid already exists
$checkSql = "SELECT COUNT(*) AS cnt FROM [dbo].[FleetOverspeed] WHERE [Fleetid] = ?";
$params = array($Fleetid);
$stmt = sqlsrv_query($dbhandle, $checkSql, $params);

if ($stmt === false) {
    die(print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if ($row['cnt'] > 0) {
    // Fleetid exists, perform an update
    $updateSql = "UPDATE [dbo].[FleetOverspeed]
                  SET [Overspeed] = ?, [ModificationDate] = getDate()
                  WHERE [Fleetid] = ?";
    $updateParams = array($Overspeed, $Fleetid);

    $updateStmt = sqlsrv_query($dbhandle, $updateSql, $updateParams);

    if ($updateStmt === false) {
        $response['status']=false;
        $response['messages']='Record not updated successfully.';
    } else {


        // Fleet Overspeed
        

        $response['status']=true;
        $response['messages']='Record updated successfully.';
    }
} else {
    $insertSql = "INSERT INTO [dbo].[FleetOverspeed] ([Fleetid], [Overspeed], [CreationDate])
                  VALUES (?, ?, getDate())";
    $insertParams = array($Fleetid, $Overspeed, $CreationDate);

    $insertStmt = sqlsrv_query($dbhandle, $insertSql, $insertParams);

    if ($insertStmt === false) {
        $response['status']=false;
        $response['messages']='Record not inserted successfully.';
    } else {
        $response['status']=true;
        $response['messages']='Record inserted successfully.';
    }
}


$vehicle_list = array(); 
$vehicle_list1 = array(); 
$count2=1;
$vehicle_list = array();
$vehicle_id = array();
$data_link = array();
$total_fleet=0;
$sub_query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
inner join INSTALLATION i on i.V_ID = B.V_ID 
inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0 ORDER BY VEH_REG";
$params=array($Fleetid);
$stmt = sqlsrv_prepare($dbhandle, $sub_query, $params);
$object_iddata=array();
if($stmt && sqlsrv_execute($stmt))
{ 
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_NUMERIC)){
        $temp=array();
        array_push($vehicle_list,(string) $row[0]);
        
        $total_fleet= $total_fleet + 1;

        // differnt 
        array_push($temp,(string) $row[0]);
        array_push($temp,(string) $row[1]);
        array_push($temp,(string) $row[11]);
        array_push($vehicle_list1,$temp);
        array_push($temp,(string) $row[2]);
        array_push($temp,(string) $row[3]);
        array_push($temp,(string) $row[4]);
        array_push($temp,(string) $row[5]);
        array_push($temp,(string) $row[6]);
        array_push($temp,(string) $row[7]);
        array_push($temp,(string) $row[8]);
        array_push($temp,(string) "-");
        array_push($temp,(string) $row[9]);
        array_push($temp,(string) $row[10]);
        $data_link[$row[0]] = $temp;
        $listdata[$row[11]] = $row[0];
        $object_iddata[$row[0]] = $row[11];
        array_push($vehicle_id,$row[11]);

    
    }
}


$vehicle_id = join(",",$vehicle_id);
$year = Date('Y');
$Month = Date('m');
$overspeed_save1=array();
$query="SELECT [V_Id]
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
,[SeatBelt],[FuelLevel]
FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id in (".$vehicle_id.") and Speed>= ".$Overspeed." order by V_Id ASC ";
 

 $params=array();
  $stmt = sqlsrv_prepare($connection_tracking, $query, $params);
  if($stmt && sqlsrv_execute($stmt))
  { 

      while($row1=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){


          $day = 0;
          $overspeed_save=array();
          $sec_ques = "";
          $sec_anser = "";

          
          $speed=0;
          $direction=0;
          $lat=0;
          $long=0;
          $ign=0;

          $objectid = $listdata[$row1["V_Id"]];
          // var_dump($listdata);
          // die;
          unset($listdata[$row1["V_Id"]]);
      

          $division=$data_link[$objectid][9];
          

          $TimeStamp="";
          $gpstime="";
          $status="not reporting";
          
          $day = 0;
          $seat_belt = "N/A";

          $fuellevel = $row1["FuelLevel"];
          $calibrationData = get_vehicle_sensor($dbhandle,$row1["V_Id"]);

          // echo gettype(count($calibrationData));
          // die;
          
          if(count($calibrationData)>0 && $fuellevel!=NULL){
              // echo $row1["V_Id"]."<br>";
              // die;
              $fuellevel = round(interpolateY( json_decode($calibrationData,true),$fuellevel),2);
          }

          if($fuellevel==null){
              $fuellevel=0;
          }

         
          
          // $name = $row1[9];
          // $value = $row1[10];

          if($row1["SeatBelt"]==1){
              $seat_belt = "Fastened";
          }
          else if($row1["SeatBelt"]==0){
              $seat_belt = "Not Fastened";
          }


          $speed =  $row1["Speed"];
          $direction= $row1["Angle"];
          $lat=$row1["Y"];
          $long=$row1["X"];
          $TimeStamp=$row1["GpsTime"];
          $ign=$row1["Ignition"];
          $gpstime=$row1["GpsTime"];
          
          

      

          $array_list=array();

          

          if($speed==""){
              $speed="0";
          }

          if($ign==""){
              $ign=0;
          }

          $address="None";

          if($address_check)
          {
          

              if($lat!="" && $long!=""){

                  try {
                      // $url = "http://192.168.20.251/near_by.php?lat=".$lat."&lon=".$long."";
                      $address = getGeocodedLocation($lat,$long);
                  //    $address = "NA";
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

          $GPSTIME="";

          if($gpstime!=""){
              $GPSTIME = $gpstime->format('Y-m-d H:i:s');
          }
          else{
              $GPSTIME="No GPS Time found";
          }

          // echo $GPSTIME;
          // die;

        if ($gpstime!=""){
            if(intval($ign)==1 && intval($speed)>0){
                if(intval($speed)>=$fleet_overspeed){
                    // $status="overspeed"; 
                    $overspeed+=1;
                    array_push($overspeed_save,$data_link[$objectid][0]);  
                    array_push($overspeed_save,$data_link[$objectid][1]);
                    array_push($overspeed_save,$address);
                    array_push($overspeed_save,$speed);
                    array_push($overspeed_save,$ign);
                    array_push($overspeed_save,$TimeStamp);
                    array_push($overspeed_save,$GPSTIME);
                    array_push($overspeed_save,$data_link[$objectid][5]);
                    array_push($overspeed_save,$data_link[$objectid][6]);
                    array_push($overspeed_save,$lat);
                    array_push($overspeed_save,$long);
                    if($FleetId=="312" ||  $FleetId=="165"){
                        array_push($overspeed_save,"Sinotrans Logistics Pakistan (Pvt) Ltd");
            
                    }
                    else{
            
                        if($data_link[$objectid][4]==""){
                            array_push($overspeed_save,"Na");
                        }
                        else{
                            array_push($overspeed_save,$data_link[$objectid][4]);
                        }
                    }
                    // array_push($overspeed_save,$data_link[$objectid][4]);
                    array_push($overspeed_save,$seat_belt);
                    array_push($overspeed_save,$sec_ques);
                    array_push($overspeed_save,$sec_anser);
                    array_push($overspeed_save,$division); //15
                    array_push($overspeed_save,$data_link[$objectid][11]);
                    array_push($overspeed_save,$data_link[$objectid][12]);
                    array_push($overspeed_save,$direction);
                    array_push($overspeed_save,$fuellevel);
                    array_push($overspeed_save1,$overspeed_save);

                }
            }
        }

      }
  }
  else{
      echo "Connection could not be established2.<br />";
      die( print_r( sqlsrv_errors(), true));
  }
$response['overspeed list'] = $overspeed_save1;
header('Content-type: application/json');
echo json_encode($response);

?>

