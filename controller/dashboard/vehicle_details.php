<?php 

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$connection_tracking = track_connection();
$connection_crm = crm_connection();
$vehicleid=$_POST['veh_id'];
$vehicle_list = array();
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

$SQL = "	SELECT B.OBJECTID,B.VEH_REG ,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    LEFT join INSTALLATION i on i.V_ID = B.V_ID 
    LEFT join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE B.V_ID =  $vehicleid AND B.OBJECTID <> 0 ORDER BY VEH_REG";

$STMT = sqlsrv_query($connection_crm,$SQL);
$row = sqlsrv_fetch_array( $STMT, SQLSRV_FETCH_ASSOC);
$vehicle_list["VEH_REG"] = $row['VEH_REG'];
$vehicle_list["FNAME"] = $row['FNAME'];
$vehicle_list["LNAME"] = $row['LNAME'];
$vehicle_list["CORP_ID"] = $row['CORP_ID'];
$vehicle_list["CORP_NAME"] = $row['CORP_NAME'];
$vehicle_list["BANK_ID"] = $row['BANK_ID'];
$vehicle_list["ENGINE"] = $row['ENGINE'];
$vehicle_list["SEC_QUE"] = $row['SEC_QUE'];
$vehicle_list["SEC_ANS"] = $row['SEC_ANS'];
$vehicle_list["V_ID"] = $row['V_ID'];




$division_query="select  V.OBJECTID, BRANCH_NAME AS DIVISION FROM  BRANCHES B JOIN CORP_BRANCHES CB ON B.BRANCH_ID = CB.BRANCH_ID JOIN INSTALLATION I ON I.CORP_BRANCH_ID = CB.CORP_BRANCH_ID JOIN VEHICLES V ON I.V_ID = V.V_ID WHERE V.V_ID in (".$vehicleid.") ";

$d_result = sqlsrv_query($connection_crm,$division_query);
$vehicle_list["division"] = "None";
$drow = sqlsrv_fetch_array( $d_result, SQLSRV_FETCH_ASSOC);
if($drow!=""){  
    $vehicle_list["division"] = $drow["DIVISION"];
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
FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id in (".$vehicleid.") order by V_Id ASC");


date_default_timezone_set("Asia/Karachi");
$login_time = date("Y-m-d H:i:s");
while($row1=sqlsrv_fetch_array( $result1, SQLSRV_FETCH_ASSOC)){

 
    $sec_ques = "";
    $sec_anser = "";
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

    $speed =  $row1["Speed"];
    $direction= $row1["Angle"];
    $lat=$row1["Y"];
    $long=$row1["X"];
    $TimeStamp=$row1["GpsTime"];
    $ign=$row1["Ignition"];
    $value = $row1["Ignition"];
    $gpstime=$row1["GpsTime"];




    if($speed==""){
        $speed="0";
    }

    if($ign==""){
        $ign=0;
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

    
    $GPSTIME="";

    if($gpstime!=""){
        $GPSTIME = $gpstime->format('Y-m-d H:i:s');
    }
    else{
        $GPSTIME="No GPS Time found";
    }


    if($gpstime!=""){

        $day=getDatetimeDifference($login_time,$GPSTIME);

        if($day > 0){
            $vehicle_list["status"] = "NR";
            $vehicle_list["Location"] = $address;
            $vehicle_list["speed"] = $speed;
            $vehicle_list["ign"] = $ign;
            $vehicle_list["TimeStamp"] = $time_stamp;
            $vehicle_list["GPSTIME"] = $GPSTIME;
            $vehicle_list["lat"] = $lat;
            $vehicle_list["long"] = $long;
            $vehicle_list["long"] = $long;
            $vehicle_list["angle"] = $direction;
            $vehicle_list["SeatBelt"] = $seat_belt;
        }
        else{
            if(intval($ign)==0){

                $vehicle_list["status"] = "stopped";
                $vehicle_list["Location"] = $address;
                $vehicle_list["speed"] = $speed;
                $vehicle_list["ign"] = $ign;
                $vehicle_list["TimeStamp"] = $time_stamp;
                $vehicle_list["GPSTIME"] = $GPSTIME;
                $vehicle_list["lat"] = $lat;
                $vehicle_list["long"] = $long;
                $vehicle_list["angle"] = $direction;
                $vehicle_list["SeatBelt"] = $seat_belt;   
            }
            else if(intval($ign)==1 && intval($speed)==0){
                $vehicle_list["status"] = "idling";
                $vehicle_list["Location"] = $address;
                $vehicle_list["speed"] = $speed;
                $vehicle_list["ign"] = $ign;
                $vehicle_list["TimeStamp"] = $time_stamp;
                $vehicle_list["GPSTIME"] = $GPSTIME;
                $vehicle_list["lat"] = $lat;
                $vehicle_list["long"] = $long;
                $vehicle_list["angle"] = $direction;
                $vehicle_list["SeatBelt"] = $seat_belt;
                
            }
            else if(intval($ign)==1 && intval($speed)>0){
                $vehicle_list["status"] = "moving";
                $vehicle_list["Location"] = $address;
                $vehicle_list["speed"] = $speed;
                $vehicle_list["ign"] = $ign;
                $vehicle_list["TimeStamp"] = $time_stamp;
                $vehicle_list["GPSTIME"] = $GPSTIME;
                $vehicle_list["lat"] = $lat;
                $vehicle_list["long"] = $long;
                $vehicle_list["angle"] = $direction;
                $vehicle_list["SeatBelt"] = $seat_belt;
                
            }

        }
    }
    else{
        $vehicle_list["status"] = "NR";
        $vehicle_list["Location"] = $address;
        $vehicle_list["speed"] = $speed;
        $vehicle_list["ign"] = $ign;
        $vehicle_list["TimeStamp"] = $time_stamp;
        $vehicle_list["GPSTIME"] = $GPSTIME;
        $vehicle_list["lat"] = $lat;
        $vehicle_list["long"] = $long;
        $vehicle_list["angle"] = $direction;
        $vehicle_list["SeatBelt"] = $seat_belt;
        
    }
}



// Mileages 


$today= date('Y-m-d');
$sql = "SELECT sum([Distance]) as total_distance,sum([FuelConsumed]) as total_fuelconsumed ,sum([FuelCost]) as total_fuelcost FROM [Tracking].[dbo].[CurrentDayVehicleSummary] where  DateKey = '$today'  and  VehicleId in( ".$vehicleid.")";

$stmt = sqlsrv_query($connection_tracking,$sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$vehicle_list['Today']["fuel"]  = 0;
$vehicle_list['Today']["distance"]  = 0;
$vehicle_list['Today']["cost"]  = 0;
if($row["total_fuelconsumed"]!=null){
    $vehicle_list['Today']["fuel"]  = round($row["total_fuelconsumed"],2);
}
if($row["total_distance"]!=null){
    $vehicle_list['Today']["distance"]  = round($row["total_distance"],2);
}
if( $row["total_fuelcost"]!=null)
{
    $vehicle_list['Today']["cost"]  = round($row["total_fuelcost"],2);
}


$yesterday= date('Y-m-d', strtotime('-1 day'));
$v_id = $vehicle_list["V_ID"];
$sql = "SELECT [Distance],[FuelBurned] ,[FuelCost] FROM [Tracking].[dbo].[VehicleSummary]  where VehicleId = '".$vehicleid."' and DateKey='".$yesterday."'";
$stmt = sqlsrv_query($connection_tracking,$sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$vehicle_list['Yesterday']["fuel"]  = 0;
$vehicle_list['Yesterday']["distance"]  = 0;
$vehicle_list['Yesterday']["cost"]  = 0;
if($row["FuelBurned"]!=null){
    $vehicle_list['Yesterday']["fuel"]  = round($row["FuelBurned"],2);
}
if($row["Distance"]!=null){
    $vehicle_list['Yesterday']["distance"]  = round($row["Distance"],2);
}
if( $row["FuelCost"]!=null)
{
    $vehicle_list['Yesterday']["cost"]  =  (int)$row["FuelCost"];

}


$sql = "select sum(fuelburned) as fuelburned , sum(FuelCost) as Fuelcost , sum(Distance) as Distance   from MonthlySummary where MONTH = month(getdate()) and VehicleId in( ".$vehicleid.")";
// echo $sql;
// die;
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);

if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $vehicle_list['This Month']["fuel"]  = 0;
    $vehicle_list['This Month']["distance"]  = 0;
    $vehicle_list['This Month']["cost"]  = 0;
    if($row["fuelburned"]!=null){
        $vehicle_list['This Month']["fuel"]  = round($row["fuelburned"],2);
    }
    if($row["Distance"]!=null){
        $vehicle_list['This Month']["distance"]  = round($row["Distance"],2);
    }
    if( $row["Fuelcost"]!=null)
    {
        $vehicle_list['This Month']["cost"]  = round($row["Fuelcost"],2);
    }
}

// Get the first day of the previous month
$firstDayOfPreviousMonth = new DateTime('first day of last month');
// Get the last day of the previous month
$lastDayOfPreviousMonth = new DateTime('last day of last month');
// Format the dates to 'Y-m-d'
$startDate = $firstDayOfPreviousMonth->format('Y-m-d');
$endDate = $lastDayOfPreviousMonth->format('Y-m-d');


$sql = "

SELECT
    sum(FuelBurned) AS LastMonth_FuelBurned,
    sum(FuelCost) AS LastMonth_FuelCost,
    sum(Distance) AS LastMonth_Distance
 FROM VehicleSummary 
    WHERE DateKey BETWEEN '$startDate' AND '$endDate' 
AND VehicleId IN ( ".$vehicleid.") 

";

$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);

if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
   $vehicle_list['Last Month']["fuel"]  = 0;
   $vehicle_list['Last Month']["distance"]  = 0;
   $vehicle_list['Last Month']["cost"]  = 0;
    if($row["LastMonth_FuelBurned"]!=null){
       $vehicle_list['Last Month']["fuel"]  = round($row["LastMonth_FuelBurned"],2);
    }
    if($row["LastMonth_Distance"]!=null){
       $vehicle_list['Last Month']["distance"]  = round($row["LastMonth_Distance"],2);
    }
    if( $row["LastMonth_FuelCost"]!=null)
    {
       $vehicle_list['Last Month']["cost"]  = round($row["LastMonth_FuelCost"],2);
    }
}



$past_seven= date('Y-m-d', strtotime('-7 day'));
$sql = "SELECT sum([Distance]) as total_distance,sum([FuelBurned]) as total_fuelconsumed ,sum([FuelCost]) as total_fuelcost FROM [Tracking].[dbo].[VehicleSummary] where  DateKey >= '$past_seven' and DateKey <= '$yesterday' and  VehicleId in( ".$vehicleid.")";

$stmt = sqlsrv_query($connection_tracking,$sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$vehicle_list['seven days']["fuel"]  = 0;
$vehicle_list['seven days']["distance"]  = 0;
$vehicle_list['seven days']["cost"]  = 0;
if($row["total_fuelconsumed"]!=null){
    $vehicle_list['seven days']["fuel"]  = round($row["total_fuelconsumed"],2);
}
if($row["total_distance"]!=null){
    $vehicle_list['seven days']["distance"]  = round($row["total_distance"],2);
}
if( $row["total_fuelcost"]!=null)
{
    $vehicle_list['seven days']["cost"]  = round($row["total_fuelcost"],2);
}

$past_twenty_eight= date('Y-m-d', strtotime('-28 day'));
$sql = "SELECT sum([Distance]) as total_distance,sum([FuelBurned]) as total_fuelconsumed ,sum([FuelCost]) as total_fuelcost FROM [Tracking].[dbo].[VehicleSummary] where  DateKey >= '$past_twenty_eight' and DateKey <= '$yesterday' and  VehicleId in( ".$vehicleid.")";

$stmt = sqlsrv_query($connection_tracking,$sql);
$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$vehicle_list['twenty eight days']["fuel"]  = 0;
$vehicle_list['twenty eight days']["distance"]  = 0;
$vehicle_list['twenty eight days']["cost"]  = 0;
if($row["total_fuelconsumed"]!=null){
    $vehicle_list['twenty eight days']["fuel"]  = round($row["total_fuelconsumed"],2);
}
if($row["total_distance"]!=null){
    $vehicle_list['twenty eight days']["distance"]  = round($row["total_distance"],2);
}
if( $row["total_fuelcost"]!=null)
{
    $vehicle_list['twenty eight days']["cost"]  = round($row["total_fuelcost"],2);
}

$date = date("Y-m-d");
$date = date_create($date);
$date = date_sub($date,date_interval_create_from_date_string("1 days"));


$total_mileage = 0;
$total_fuel = 0;
$total_cost = 0;
$total_trip = 0;


for($i=0; $i<7; $i++)
{
    $d = $date -> format("Y-m-d");
    $sql = "select sum(FuelBurned) as fuelburned ,sum(Distance) as distance, sum(FuelCost) as Fuelcost,sum(Trips) as Trips from VehicleSummary where VehicleId = '$vehicleid' and DateKey >= '".$d." 00:00:00' and DateKey <= '".$d." 23:59:59'";
    $stmt = sqlsrv_query($connection_tracking,$sql);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $vehicle_list['past seven days']["Mileage"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past seven days']["Fuel"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past seven days']["FuelCost"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past seven days']["Trips"][$date -> format("Y-m-d")]=0.0;
    if($row["fuelburned"]!=null){
        $vehicle_list['past seven days']["Fuel"][$date -> format("Y-m-d")] = round($row["fuelburned"],2);
        $total_fuel +=  round($row["fuelburned"],2);
    }
    if($row["distance"]!=null){
        $vehicle_list['past seven days']["Mileage"][$date -> format("Y-m-d")]  = round($row["distance"],2);
        $total_mileage+=round($row["distance"],2);
    }
    if( $row["Fuelcost"]!=null)
    {
        $vehicle_list['past seven days']["FuelCost"][$date -> format("Y-m-d")] = round($row["Fuelcost"],2);
        $total_cost +=  round($row["Fuelcost"],2);
    }
    if( $row["Trips"]!=null)
    {
        $vehicle_list['past seven days']["Trips"][$date -> format("Y-m-d")] = $row["Trips"];
        $total_trip += $row["Trips"];
    }
    date_sub($date,date_interval_create_from_date_string("1 days"));
}


$date = date("Y-m-d");
$date = date_create($date);
$date = date_sub($date,date_interval_create_from_date_string("1 days"));


// $total_mileage = 0;
// $total_fuel = 0;
// $total_cost = 0;
// $total_trip = 0;


for($i=0; $i<28; $i++)
{
    $d = $date -> format("Y-m-d");
    $sql = "select sum(FuelBurned) as fuelburned ,sum(Distance) as distance, sum(FuelCost) as Fuelcost,sum(Trips) as Trips from VehicleSummary where VehicleId = '$vehicleid' and DateKey >= '".$d." 00:00:00' and DateKey <= '".$d." 23:59:59'";
    $stmt = sqlsrv_query($connection_tracking,$sql);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $vehicle_list['past twenty eight days']["Mileage"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past twenty eight days']["Fuel"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past twenty eight days']["FuelCost"][$date -> format("Y-m-d")]=0.0;
    $vehicle_list['past twenty eight days']["Trips"][$date -> format("Y-m-d")]=0.0;
    if($row["fuelburned"]!=null){
        $vehicle_list['past twenty eight days']["Fuel"][$date -> format("Y-m-d")] = round($row["fuelburned"],2);
        // $total_fuel +=  round($row["fuelburned"],2);
    }
    if($row["distance"]!=null){
        $vehicle_list['past twenty eight days']["Mileage"][$date -> format("Y-m-d")]  = round($row["distance"],2);
        // $total_mileage+=round($row["distance"],2);
    }
    if( $row["Fuelcost"]!=null)
    {
        $vehicle_list['past twenty eight days']["FuelCost"][$date -> format("Y-m-d")] = round($row["Fuelcost"],2);
        // $total_cost +=  round($row["Fuelcost"],2);
    }
    if( $row["Trips"]!=null)
    {
        $vehicle_list['past twenty eight days']["Trips"][$date -> format("Y-m-d")] = $row["Trips"];
        // $total_trip += $row["Trips"];
    }
    date_sub($date,date_interval_create_from_date_string("1 days"));
}


// this week
$sql = "SET DATEFIRST 1; SELECT 
        SUM(Distance) AS Distance,
        SUM(FuelBurned) AS FuelConsumed,
        SUM(FuelCost) AS FuelCost 
    FROM VehicleSummary 
    WHERE DateKey between (select dateadd(day,-6-datepart(dw, getdate()), CONVERT(date,getdate()))) and (select dateadd(day,-datepart(dw, getdate()), CONVERT(date,getdate())))
    AND VehicleId IN (".$vehicleid.")";

$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $vehicle_list['This Week']["fuel"]  = 0;
    $vehicle_list['This Week']["cost"]  = 0;
    $vehicle_list['This Week']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $vehicle_list['This Week']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $vehicle_list['This Week']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $vehicle_list['This Week']["cost"]  = round($row["FuelCost"],2);
    }
}

// last week
$sql = "SET DATEFIRST 1; select sum(Distance) as Distance,sum(FuelBurned) as FuelConsumed,sum(FuelCost) as FuelCost  
        FROM [Tracking].[dbo].[VehicleSummary]
        WHERE DateKey BETWEEN 
        DATEADD(DAY, -14 - (DATEPART(dw, GETDATE()) - 1), CONVERT(DATE, GETDATE()))
        AND DATEADD(DAY, -8 - (DATEPART(dw, GETDATE()) - 1), CONVERT(DATE, GETDATE())) and VehicleId in( ".$vehicleid.")";
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $vehicle_list['Last Week']["fuel"]  = 0;
    $vehicle_list['Last Week']["cost"]  = 0;
    $vehicle_list['Last Week']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $vehicle_list['Last Week']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $vehicle_list['Last Week']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $vehicle_list['Last Week']["cost"]  = round($row["FuelCost"],2);
    }
}


$vehicle_list["average mileage"] = round($total_mileage/7,2);
$vehicle_list["average fuel"] = round($total_fuel/7,2);
$vehicle_list["average cost"] = round($total_cost/7,2);
$vehicle_list["average trips"] = round($total_trip/7,2);



echo json_encode($vehicle_list,JSON_INVALID_UTF8_IGNORE);



?>