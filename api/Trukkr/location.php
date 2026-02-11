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


function direction($degrees){
    $directions = ['North', 'North East', 'East', 'South East', 'South', 'South West', 'West', 'North West'];
    $degrees = $degrees * 8 / 360;
    $degrees = round($degrees, 0);
    $degrees = ($degrees + 8) % 8;
    $direction = $directions[$degrees];

    return $direction;
}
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
function tablecheck($connection,$dates,$database){
	$temp_dates=array();
	for($i=0;$i<count($dates);$i++){
		$d1 = explode("-",$dates[$i]);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sql = "select 1 from [".$database."].[dbo].[".$tdate."]";
		$params = array();
        $stmt = sqlsrv_prepare($connection, $sql, $params);
        if($stmt && sqlsrv_execute($stmt))
        {

            if($stmt !== FALSE)
            {
                array_push($temp_dates,$dates[$i]);
            }
        }
	}

	return $temp_dates;
}

function get_objectid($connection,$vehicle_id){
    $query="SELECT OBJECTID FROM [ERP_Tracking].[dbo].[VEHICLES]  where V_ID = ? ";
   
    $params = array($vehicle_id);

    $stmt = sqlsrv_prepare($connection, $query, $params);
    if($stmt && sqlsrv_execute($stmt))
    {   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            return $row['OBJECTID'];
        }  
        return "";
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

}

function getDatetimeDifference($dt1,$dt2)
{
	$start = $dt1;//new DateTime($dt1);
	$end = $dt2; //new DateTime($dt2);

	return $end->getTimestamp() - $start->getTimestamp();
}




$response=array();
if(isset($_GET['Clientid']) && isset($_GET['username']) && isset($_GET['password'])&& isset($_GET['type'])){

    $type = $_GET['type'];
    $clientid = $_GET['Clientid'];
    $username = $_GET['username'];
    $password = $_GET['password'];



    if($clientid == '1283'){
    
        if($username=="GOHAR-T-MILLS" && $password == "786"){

            
            if($type=="CurrentLocation"){
                $vehiclelist = $_GET['vehicle'];
                $response['data']=array();
                $query="
                SELECT [V_Id]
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
                FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id  in (".$vehiclelist.") order by V_Id";
            
                // $result = sqlsrv_query($connection_tracking,$query);
                $params = array();

                $stmt = sqlsrv_prepare($connection_tracking, $query, $params);
                if($stmt && sqlsrv_execute($stmt))
                {  
                    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
                        $temp=array();
                        $temp['vehicleId'] = $row['V_Id'];
                        $temp['lat'] = $row['Y'];
                        $temp['long'] = $row['X'];
                        $temp['timestamp'] = $row['GpsTime']->format('Y-m-d H:i:s');
                        $temp['speed'] = $row['Speed'];
                        if($row['Ignition']==1){
                            $temp['engineStatus']="ON";
                        }
                        else{
                            $temp['engineStatus']="OFF";
                        }
                        $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row["Y"]."&lng=".$row["X"]."");
                        $xml = json_decode($xml);
                        $temp['Location name'] = $xml->location;
                        $temp['Vehicle direction angle'] = direction($row['Angle']);
                        $temp['Fuel data'] = "-";
                        $temp['Temperature'] = "-";
                        $temp['Humidity'] = "-";
                        $temp['door'] = "-";
                        $temp['chiller'] = "-";
                        array_push($response['data'],$temp);
                    }
                }

                $response['Status'] = TRUE;
                header('Content-type: application/json');
                echo json_encode($response);
                die;
                
                
            }
            else if($type=="DetailedHistory"){


                $vehicle_id = $_GET['vehicle'];
                $start_time = $_GET['startTime'];
                $end_time = $_GET['endTime'];
                $s = explode(" ",$start_time);               
                $e = explode(" ",$end_time);
                $dates = getBetweenDates($s[0], $e[0]);
                // var_dump($dates);
                // die;
                $dates=tablecheck($connection_tracking,$dates,"Tracking");
                // var_dump($dates);
                // die;
                if(count($dates)>15){
                    $response['Status'] = FALSE;
                    $response['Reason'] = 'At least less then 15 days data should be fetch';
                    echo json_encode($response);
                    die;
                }


                $response['data']=array();
                $count = count($dates);
                $sub_query="";
                $params = array();
                for ($i=0;$i<$count;$i++){
                    if ($i==0){
                        if($count==1){

                            $d1 = explode("-",$dates[$i]);
                            $tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
                            $sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
                            [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ?  and GpsTime <= ? order by GpsTime Asc";
                        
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

                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if($stmt && sqlsrv_execute($stmt))
                {  
                    // $result = sqlsrv_query($connection_tracking,$sub_query);
                    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
                        $temp=array();
                        $temp['lat'] = $row['Y'];
                        $temp['long'] = $row['X'];
                        $temp['timestamp'] = $row['GpsTime']->format('Y-m-d H:i:s');
                        $temp['speed'] = $row['Speed'];
                        if($row['Ignition']==1){
                            $temp['engineStatus']="ON";
                        }
                        else{
                            $temp['engineStatus']="OFF";
                        }
                        $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row["Y"]."&lng=".$row["X"]."");
                        $xml = json_decode($xml);
                        $temp['Location name'] = $xml->location;
                        $temp['Vehicle direction angle'] = direction($row['Angle']);
                        $temp['Fuel data'] = "-";
                        $temp['Temperature'] = "-";
                        $temp['Humidity'] = "-";
                        $temp['door'] = "-";
                        $temp['chiller'] = "-";
                        array_push($response['data'],$temp);
                    }
                }

                $response['Status'] = TRUE;
                header('Content-type: application/json');
                echo json_encode($response);
                die;
            




            }
            else if($type=="VehicleViolations"){
                $vehicle_id = $_GET['vehicle'];
                $start_time = $_GET['startTime'];
                $end_time = $_GET['endTime'];
                $s = explode(" ",$start_time);               
                $e = explode(" ",$end_time);
               


                $dates = getBetweenDates($s[0], $e[0]);

                if(count($dates)>15){
                    $response['Status'] = FALSE;
                    $response['Reason'] = 'At least less then 15 days data should be fetch';
                    echo json_encode($response);
                    die;
                }

                $objectid = get_objectid($connection_crm,$vehicle_id);
                $harsh_brake  = 0;
                $check_ign=1;
                $harsh_acc = 0;
                $harsh_turn = 0;
                $overspeedcount = 0;
                $excess_idling = 0;
                $batteryremove = 0;
                $overspeed_flag = false;
                $running=0;
                $last_packet = '';
                $idling = 0;
                $idling_start_time = '';
                $idling_end_time = '';
                $idling_loc = '';
                $lat = -1.0;
                $lon = -1.0;
                $response['Status'] = True;
                $response['data']=array();
                $count = count($dates);
                $params = array();
                for ($i=0;$i<$count;$i++){
                    if ($i==0){
                        if($count==1){

                            $d1 = explode("-",$dates[$i]);
                            $tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
                            $sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
                            [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ?  and GpsTime <= ? order by GpsTime Asc";
                        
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


                $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
                if($stmt && sqlsrv_execute($stmt))
                {
                    
                    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
                        $violationLog=array();

                        if (array_key_exists("HarshBrake",$row)){
                            if($row['HarshBrake']!=null){
                    
                                array_push($violationLog,"Harsh braking");
                            }
                        }

                        if (array_key_exists("HarshAccel",$row)){
                            if($row['HarshAccel']!=null){
                                // $violationLog = "Harsh acceleration";
                                array_push($violationLog,"Harsh acceleration");
                            }
                        }

                        if (array_key_exists("HarshCorner",$row)){
                            if($row['HarshCorner']!=null){
                                // $violationLog = "Harsh Turns";
                                array_push($violationLog,"Harsh Turns");
                            }
                        }
                        
                        
                    

                        if($row['Battery']<5){
                            // $violationLog = "Battery Remove";
                            array_push($violationLog,"Battery Remove");
                        }

                        if ($row['Ignition'] == 1  && $row['Speed']>0) // ign On
                        {
                            $running=1;
                            if($row['Speed']>=80 && $overspeed_flag==false)
                            {
                                // $violationLog = "Battery Remove";
                                array_push($violationLog,"Over speeding");
                                $overspeed_flag=true;
                            }
                            else if($row['Speed']<80 && $overspeed_flag==true)
                            {
                                $overspeed_flag=false;
                            }
                        }


                        if ($row['Ignition'] == 0  && $row['Speed']==0){  // ign off
                            $running = 0 ;
                        }

                        if ($row['Ignition'] == 1 ) // ign On
                        {

                            if ($row['Speed'] == 0 && $idling == 0)  //idling start
                            {
                                
                                $idling = 1;
                                $idling_loc = [$row['Y'],$row['X']];
                                $idling_start_time = $row['GpsTime'];
                            
                            }
                            else if ($row['Speed'] > 0 && $idling == 1) // idling end
                            {
                                $idling_end_time = $last_packet['GpsTime'];

                                
                                $idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
                                if ($idle_dur > 30)
                                {
                                    if ($idle_dur > 30 && $idle_dur <= 300)
                                        {
                                            $excess_idling+=1;
                                            array_push($violationLog,"Idling");
                                        }
                                    else if ($idle_dur > 300 && $idle_dur <= 600)
                                        {
                                            $excess_idling+=1;
                                            array_push($violationLog,"Idling");
                                        }
                                    else if ($idle_dur > 600 )
                                        {
                                            $excess_idling+=1;
                                            array_push($violationLog,"Idling");
                                        }
                                
                                    
                                }
                                $idle_dur = 0;
                                $idling = 0;
                                $idling_start_time = '';
                                $idling_end_time = '';
                                $idling_loc = '';
                                
                            }

                            $last_packet = $row;
                        
                        }
                        else if ($row['Ignition'] == 0 && $idling == 1) //idling end
                        {
                            $idling_end_time = $last_packet['GpsTime'];
                            $idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
                            if ($idle_dur > 30)
                            {
                                if ($idle_dur > 30 && $idle_dur <= 300)
                                {
                                    $excess_idling+=1;
                                    array_push($violationLog,"Idling");
                                }
                                else if ($idle_dur > 300 && $idle_dur <= 600)
                                {
                                    $excess_idling+=1;
                                    array_push($violationLog,"Idling");
                                }
                                else if ($idle_dur > 600 )
                                {
                                    $excess_idling+=1;
                                    array_push($violationLog,"Idling");
                                }  
                            }
                            $idle_dur = 0;
                            $idling = 0;

                            $idling_start_time = '';
                            $idling_end_time = '';
                            $idling_loc = '';
                        }

                        $temp=array();

                        // var_dump($violationLog);
                        // die;

                        if (count($violationLog)==0){
                            $temp['Violation message logs'] = "No Violation";
                        }
                        else{
                            $temp['Violation message logs']   = join(",",$violationLog);
                        }
                        
                        $temp['lat'] = $row['Y'];
                        $temp['lat'] = $row['Y'];
                        $temp['long'] = $row['X'];
                        $temp['timestamp'] = $row['GpsTime']->format('Y-m-d H:i:s');
                        $temp['speed'] = $row['Speed'];
                        if($row['Ignition']==1){
                            $temp['engineStatus']="ON";
                        }
                        else{
                            $temp['engineStatus']="OFF";
                        }
                        $xml = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$row["Y"]."&lng=".$row["X"]."");
                        $xml = json_decode($xml);
                        $temp['Location name'] = $xml->location;
                        $temp['Vehicle direction angle'] = direction($row['Angle']);
                        $temp['Fuel data'] = "-";
                        $temp['Temperature'] = "-";
                        $temp['Humidity'] = "-";
                        $temp['door'] = "-";
                        $temp['chiller'] = "-";
                        array_push($response['data'],$temp);



                    }
                }

                
                header('Content-type: application/json');
                echo json_encode($response);
                die;




                // echo $top;
                // die;

            }
            else{
                $response['Status'] = FALSE;
                $response['Reason'] = 'Invalid Type';
                header('Content-type: application/json');
                echo json_encode($response);
                die;
            }

        }
        else{
            $response['Status'] = FALSE;
            $response['Reason'] = 'Invalid credentials';
            header('Content-type: application/json');
            echo json_encode($response);
            die;
        }
    }
    else{
        $response['Status'] = FALSE;
        $response['Reason'] = 'Invalid client id';
        header('Content-type: application/json');
        echo json_encode($response);
        die;
    }
}
else{
    $response['Status'] = FALSE;
    $response['Reason'] = 'Incomplete field';
    header('Content-type: application/json');
    echo json_encode($response);
    die;
}

// echo "test";
// die;



?>