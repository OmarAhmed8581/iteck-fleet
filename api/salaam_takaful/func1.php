<?php





function login($connection,$id,$pwd)
{
    $tsql = "EXEC validate_login ?, ?;";  

    /* Execute the query. */  

    $params = array($id,$pwd);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 

        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        return $row['GroupId'];
    }   
    else   
    {  
        echo "Error in statement execution.\n";  
        die( print_r( sqlsrv_errors(), true));  
    }  


}

function getEventsLog($connection,$objectId,$st,$et)
{
    $sql ="select * from tavl.EventLog with(nolock) where ObjectId = ? and 
    GpsTime>=? and GpsTime <=? and Name = 'Over Speeding' order by GpsTime desc";
    
    $record = array();
    $params = array($objectId,$st,$et);
    $stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))   
        {
            if(array_key_exists($row['GpsTime']->format('d/m/Y'),$record))
            {
                $record[$row['GpsTime']->format('d/m/Y')]["OverSpeed"] += 1;
            }
            else
            {
                $record[$row['GpsTime']->format('d/m/Y')]["OverSpeed"] = 1;
            }
            
        }
    }
    
    return $record;


}
function get_vehicle_list($connection,$group_id)
{
	$vehicles = array();
    $tsql = "SELECT A.ObjectId,B.VEH_REG,B.V_ID FROM UserDetails A 
	INNER JOIN VEHICLES B ON A.ObjectId = B.OBJECTID 
	-- LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
	WHERE A.GroupId = ? ORDER BY VEH_REG ;";  

    /* Execute the query. */  

    $params = array($group_id);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
	    while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
    	{
    		array_push($vehicles,[$row['ObjectId'],$row['VEH_REG'],$row['V_ID']]);
    		// echo $row['ObjectId']."<br>";
    	}

        sqlsrv_free_stmt( $stmt);
        return $vehicles;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}
function get_vehicle_loc($connection,$object_id)
{
	// $vehicles = array();
    $tsql = "select * from tavl2.tavl.ObjectLastMessage OLM left join tavl2.tavl.Message M on OLM.MessageId = M.MessageId
  left join tavl2.tavl.MessageData MD on M.MessageId = MD.MessageId
  left join tavl2.tavl.DataSource DS on MD.DataSourceId=DS.DataSourceId where DS.Name like '%Ignition%'
   AND OLM.ObjectId = ?  ;";  

    /* Execute the query. */  

    $params = array($object_id);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
	    $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
    	

        sqlsrv_free_stmt( $stmt);
        return $row;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}


function filter($data)
{
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}


function seconds2human($ss) {
$s = $ss%60;
$m = floor(($ss%3600)/60);
$h = floor(($ss%86400)/3600);
// $d = floor(($ss%2592000)/86400);
// $M = floor($ss/2592000);

return "$h hours, $m minutes, $s seconds";
}

function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {
    $earth_radius = 6371;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

    return $d;
}

function getGeocodedLocation($lat, $long) {
    $resp = file_get_contents("http://maps.nsnav.com/near_by.php?lat=".$lat."&lon=".$long);

    return $resp;
}

function getVehicle($connection, $eng, $chs) {
   $detail =array();
    // echo "OK";die;
    $tsql = "SELECT V_ID  FROM dbo.VEHICLES  WHERE ENGINE = ? AND CHASIS= ? ";  

    
    
    /* Execute the query. */  

    $params = array($eng,$chs);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	
            $detail['V_ID'] = $row['V_ID'];
            
        }  
         return $detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}

function get_vehicle_id($connection,$reg){
	$query = "SELECT VEHICLES.V_ID  FROM CUSTOMER INNER JOIN INSTALLATION ON CUSTOMER.CUST_ID = INSTALLATION.CUST_ID
    INNER JOIN VEHICLES ON INSTALLATION.V_ID = VEHICLES.V_ID JOIN SECURITYS ON VEHICLES.V_ID = SECURITYS.VEH_ID WHERE   
    VEHICLES.OBJECTID =?";
	$params = array($reg);
    $stmt = sqlsrv_prepare($connection, $query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
	// $result = sqlsrv_query($connection,$query);
        $row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
        return $row[0]; 
    }
}

function tablecheck($connection,$dates,$database){
	$temp_dates=array();
	for($i=0;$i<count($dates);$i++){
		$d1 = explode("-",$dates[$i]);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sql = "select 1 from [".$database."].[dbo].[".$tdate."]";
		$stmt = sqlsrv_query($connection,$sql);

		$params=array();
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

function get_daywise_mileage($connection,$objectid,$st,$et,$dates,$vehicle_id)
{
    global $distance,$fuel_prices,$fuel_avg;

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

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
				array_push( $params,$st.' 00:00:00');
				array_push( $params,$et.' 23:59:59');
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st.' 00:00:00');
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et.' 23:59:59');
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


   
    



    $mile =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl2].[tavl].[Message] AS M LEFT JOIN [tavl2].[tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl2].[tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */ 
    // var_dump($params);
    // die; 
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    if($stmt && sqlsrv_execute($stmt))
    {    
        $distance = 0.0;
       
        $lat = -1.0;
        $lon = -1.0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
            if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
            {
                
                if($row['Speed'] > 0){
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile[$row['GpsTime']->format('d/m/Y')] += round(getDistance($lat,$lon,$row['Y'], $row['X']),2);
                        }

                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                }				
            }
            else
            {
                // $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
                if($row['Speed'] > 0){
                   
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile[$row['GpsTime']->format('d/m/Y')] += round(getDistance($lat,$lon,$row['Y'], $row['X']),2);
                            
                        }
                        $lat = $row['Y'];
                        $lon = $row['X'];
                        
                    }
                }		

            }

             
        }

        // var_dump($mile);

       
        return $mile;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}

function get_daywise_mileage_arched($connection,$objectid,$st,$et,$dates,$vehicle_id)
{
    global $distance,$fuel_prices,$fuel_avg;

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking_Archive].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st.' 00:00:00');
				array_push( $params,$et.' 23:59:59');
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking_Archive].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st.' 00:00:00');
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking_Archive].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et.' 23:59:59');
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking_Archive].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}
    // echo $sub_query;
    // die;




    $mile =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl2].[tavl].[Message] AS M LEFT JOIN [tavl2].[tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl2].[tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    if($stmt && sqlsrv_execute($stmt))
    { 

        $distance = 0.0;
        $lat = -1.0;
        $lon = -1.0;

        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			
            if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
            {
                
                if($row['Speed'] > 0){
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
                        }

                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                }				
            }
            else
            {
                if($row['Speed'] > 0){
                    $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile[$row['GpsTime']->format('d/m/Y')] += round(getDistance($lat,$lon,$row['Y'], $row['X']),2);
                            
                        }
                        $lat = $row['Y'];
                        $lon = $row['X'];
                        
                    }
                }		

            }

             
        }
       
        return $mile;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}
function getCustomerDetails($connection, $objectid) {
	$cust_detail =array();
	 $tsql = "SELECT C.FNAME ,A.VEH_REG FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.OBJECTID = ?";  
	 /* Execute the query. */  
    $params=array($objectid);
     $stmt = sqlsrv_prepare($connection, $sub_query, $params);
     if($stmt && sqlsrv_execute($stmt))
     { 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
            // $detail['MODEL'] = $row['Vehicle_Model'];
            // $detail['YEAR'] = $row['Vehicle_Year'];
            // $detail['COLOR'] = $row['Vehicle_Color'];
            // $detail['ENG'] = $row['Vehicle_EngineNo'];
            // $detail['CHS'] = $row['Vehicle_ChasisNo'];
        }  
         return $cust_detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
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

function getDatetimeDifference($dt1,$dt2)
{
	$start = $dt1;//new DateTime($dt1);
	$end = $dt2; //new DateTime($dt2);

	return $end->getTimestamp() - $start->getTimestamp();
}
function getDatesFromRange($start, $end, $format = 'Y-m-d') {
    $array = array();
    $interval = new DateInterval('P1D');

    $realEnd = new DateTime($end);
    $realEnd->add($interval);

    $period = new DatePeriod(new DateTime($start), $interval, $realEnd);

    foreach($period as $date) { 
        $array[] = $date->format($format); 
    }

    return $array;
}
?>