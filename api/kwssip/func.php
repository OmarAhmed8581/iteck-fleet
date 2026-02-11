<?php


// // Function to extract Bearer token from the Authorization header
// function get_bearer_token($headers) {
//     $headers = apache_request_headers();
//     if (isset($headers['Authorization'])) {
//         $matches = [];
//         if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
//             return $matches[1];
//         }
//     }
//     return null;
// }

function CustomerData($connection,$V_reg){
    $sql = "SELECT  [Name]
        ,[ObjectId]
        ,[VEH_REG]
        ,[V_ID],
        FleetId
    FROM [ERP_Tracking].[dbo].[v_CustomerData] cd join ERP_Tracking.dbo.FleetVehicles  fv on cd.V_ID = fv.VehicleId  
    where VEH_REG=? and ObjectId <> 0 and FleetId = 780";

    $detail =array();
    $params=array($V_reg);
    $stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
    {   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $detail['Name'] = $row['Name'];
            $detail['ObjectId'] = $row['ObjectId'];
            $detail['VEH_REG'] = $row['VEH_REG'];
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

function current_location($connection,$V_id){

    $sql = "SELECT [V_Id]
        ,[ServerTime]
        ,[GpsTime]
        ,[Y]
        ,[X]
        ,[Speed]
        ,Ignition
        
    FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id=?";

    $detail =array();
    $params=array($V_id);
    $stmt = sqlsrv_prepare($connection, $sql, $params);
    if($stmt && sqlsrv_execute($stmt))
    {   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
            // print_r($row);
            $detail['ServerTime'] = $row['ServerTime'];
            $detail['GpsTime'] = $row['GpsTime'];
            $detail['Y'] = $row['Y'];
            $detail['X'] = $row['X'];
            $detail['Speed'] = $row['Speed'];
            $detail['Ignition'] = $row['Ignition'];
        }  
        return $detail;
    }   
    else   
    {  
        echo "Error in statement execution.\n";  
        die( print_r( sqlsrv_errors(), true));  
    }  
}

function Track_Tokens($connection,$Object_Id){

    $sql = "SELECT  [Token_Id]
        ,[Token]
        ,[Object_Id]  
    FROM [MobileApp].[dbo].[Track_Tokens] where Object_Id=? order by Creation_Time Desc";

    $detail =array();
    $params=array($Object_Id);
    $stmt = sqlsrv_prepare($connection, $sql, $params);
    if($stmt && sqlsrv_execute($stmt))
    {   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
           
            $detail['Token'] = $row['Token'];
        }  
        return $detail;
    }   
    else   
    {  
        echo "Error in statement execution.\n";  
        die( print_r( sqlsrv_errors(), true));  
    }  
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
      echo "Error: " . $e->getMessage();
      
  }
  
      
}


function get_fuel_prices($connection,$date)
{
    $fuel =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 * FROM FUEL_PRICES fp WHERE CREATION_DATE < '".$date."' ORDER BY CREATION_DATE DESC";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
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

function get_fuel_avg($connection,$objectid)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE OBJECTID = ".$objectid;  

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

function get_live_track_link($vehicle,$exp_time)
{

	$json = file_get_contents('http://192.168.20.244/generateToken/api/generate_code.php?vehicle='.$vehicle.'&expire_time='.urlencode($exp_time)); // this WILL do an http request for you
	$data = json_decode($json);
	//var_dump($data);die;
	return $data->{'msg'};
}


function report_tracking($connection,$st,$et,$vehicle_id,$dates,$fuel_avg,$fuel_prices){


    // global $avg_speeds,$max_speeds,$distance_total;
	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


    $stmt = sqlsrv_query( $connection, $sub_query);  
    $res = '';
    if ( $stmt )  
    {
        $mile1=array();
        $mile=array();
        $response=array();
        $date = '';
        $Totaldistance=0;
        $harsh_brake=0;
	    $harsh_acc=0;
        $lat = -1.0;
        $lon = -1.0;
        $prev_speed1 = null;
	    $prev_time1  = '';
        $excess_idling=0;
        $idling_start_time = '';
        $idling_end_time = '';
        $idling_loc = '';
        $idling = 0;
        $mov_duration = 0;
        $speeds = array();
        $overspeedcount=0;
        $max_speed =0;
        $overspeed = false;
        $speedlimit=50;
        $avg_speeds=array();
        $max_speeds=array();
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        { 
            
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile1))
            {
                
                if($row['Speed'] > 0){
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
                            $Totaldistance += getDistance($lat,$lon,$row['Y'], $row['X']); 
                        }
    
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                }				
            }
            else
            {
                if($row['Speed'] > 0){
                    $mile1[$row['GpsTime']->format('d/m/Y')] = 0.0;
                    if ($lat < 0.0 && $lon < 0.0) //first packet
                    {
                        $mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                        $lat = $row['Y'];
                        $lon = $row['X'];
                    }
                    else{
                        if ($row['Ignition'] == 1){
                            $mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
                            $Totaldistance += getDistance($lat,$lon,$row['Y'], $row['X']); 
                        }
                        $lat = $row['Y'];
                        $lon = $row['X'];
                         
                    }
                }		
    
            }


            if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
                if($row['Y']>0 and $row['X']>0){
                    if ($prev_ign == 0 )
                    {
                        
                        $ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
                        $loc2 = [$row['Y'],$row['X']];
                    }


                    if ($row['Ignition'] == 1  and $row['Speed']>0)   //packet with ignition
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
                        
                      
                        array_push($speeds,$row['Speed']);

                        

                    
                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($ign1 == '')
                        {
                            $ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc1 = [$row['Y'],$row['X']];
                        }
                        else
                        {
                            
                        }
                        if ($prev_time!= '')
                        {
                            $mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
                        }
                    
                    }
                    $prev_ign = $row['Ignition'];
                    $prev_time = $row['GpsTime'];
                }
				
					
			}
			else
			{
			   
				if ($date != '')
				{
					$table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,$distance,$max_speed];
					$stop_dur = 86400 - $mov_duration;
					$avg_speed = -1;
					if(count($speeds)<=0)
					{
						$avg_speed=0;
					}
					
					else
					{
						$avg_speed = array_sum($speeds)/count($speeds);
					}
					
					if (!is_nan($avg_speed))
						array_push($avg_speeds,$avg_speed);
					array_push($max_speeds, $max_speed);
					
				}



               

                    
                    $date = $row['GpsTime']->format('d/m/Y');
                    $distance = 0.0;
                    $max_speed = 0;
                    $speeds = array();
                    $ign1 = '';
                    $ign2 = '';
                    $loc1 = [];
                    $loc2 = [];
                    $mov_duration = 0;
                    $prev_time = '';
                    $prev_ign = $row['Ignition'];
                    $lat = -1.0;
                    $lon = -1.0;

                    

                    
                
                // $date = $row['GpsTime']->format('d/m/Y');
                

                    
                    $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


                   
                    
                    // $prev_ign = $row['Ignition'];


                    if ($row['Ignition'] == 1 and $row['Speed']>0)
                    {

                        
                        if ($prev_ign == 0)
                        {
                            
                            $ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc2 = [$row['Y'],$row['X']];
                        }

                        array_push($speeds,$row['Speed']);

                        

                        
                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($ign1 == '')
                        {
                            $ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc1 = [$row['Y'],$row['X']];
                        }
                        else
                        {
                           
                        }
                        if ($prev_time!= '')
                        {
                            $mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
                        }
						 
				


                    }



                    $prev_ign = $row['Ignition'];
                    $prev_time = $row['GpsTime'];

                
            }


            // Excess idling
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
    				if ($idle_dur > 1800)
					{
						
						// $total_idle += $idle_dur;
						$excess_idling+=1;
	    				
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

				if ($idle_dur > 1800)
				{
					
					// $total_idle += $idle_dur;
					$excess_idling+=1;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}

            // Overspeed
            if($row['Ignition'] == 1 ){
				if ($row['Speed'] >= $speedlimit && !$overspeed) //overspeed start
				{
					
					$overspeed = true;
				}
				else if($row['Speed'] < $speedlimit && $overspeed) // overspeed end
				{
					
					$overspeedcount=$overspeedcount+1;
					
					
					$max_speed = 0;	
					$overspeed = false;
				}
				else if($row['Speed'] > $speedlimit && $overspeed)
				{
					if($row['Speed']>$max_speed){
						$max_speed = $row['Speed'];
					}
					
				} 
			}
            // Harsh Violation
            if ($row['Ignition'] == 1) {
				if ($prev_speed1 === null) {
					$prev_speed1 = $row['Speed'];
					$prev_time1 = $row['GpsTime']; // Use the DateTime object directly
				} else {
					$current_speed = $row['Speed'];
					$current_time = $row['GpsTime']; // Use the DateTime object directly
			
					$time_diff = $current_time->getTimestamp() - $prev_time1->getTimestamp();
					
			
					if (($prev_speed1 - $current_speed < -20) && $time_diff < 50) {
						$harsh_acc += 1;
						$prev_speed1 = $current_speed;
						$prev_time1 = $current_time;
					} else if (($prev_speed1 - $current_speed > 30) && $time_diff < 50) {
						$harsh_brake += 1;
						$prev_speed1 = $current_speed;
						$prev_time1 = $current_time;
					}
				}
			}
        }





        $stop_dur = 86400 - $mov_duration;
		if(count($speeds)<=0)
		{
			$avg_speed=0;
		}
		
		else
		{
			$avg_speed = array_sum($speeds)/count($speeds);
		}

        $fuel_consumed=0;
        $fuel_price=0;

        if ($fuel_avg['petrol'] != 0)
		{
            $fuel_consumed = round(($Totaldistance/$fuel_avg['petrol']),2);
            $fuel_price = round(($Totaldistance/$fuel_avg['petrol'])*$fuel_prices['petrol'],2);
		}
		else if ($fuel_avg['diesel'] != 0)
		{
            $fuel_consumed = round(($Totaldistance/$fuel_avg['diesel']),2);
            $fuel_price = round(($Totaldistance/$fuel_avg['diesel'])*$fuel_prices['petrol'],2);
		}
		else if ($fuel_avg['cng'] != 0)
		{
			$fuel_consumed = round(($Totaldistance/$fuel_avg['cng']),2);
            $fuel_price = round(($Totaldistance/$fuel_avg['cng'])*$fuel_prices['cng'],2);
		}
		

        $response['Totaldistance'] = round($Totaldistance,2);
        $response['Totalfuel_consumed'] = round($fuel_consumed,2);
        $response['Totalfuel_price'] = round($fuel_price,2);
        $response['stop_dur'] = seconds2human($stop_dur);
        $response['mov_duration'] = seconds2human($mov_duration);
        $response['avg_speed'] = round($avg_speed,2);
        $response['max_speed'] =$max_speed;
        $response['harsh_brake'] =$harsh_brake;
        $response['harsh_acc'] =$harsh_acc;
        $response["excess_idling"]=$excess_idling;
        $response["overspeedcount"]=$overspeedcount;
       
        return $response;

    }

    
}
function seconds2human($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor($ss/3600);
	// $d = floor(($ss%2592000)/86400);
	// $M = floor($ss/2592000);
	if ($ss < 60)
		return "$s sec";
	else if ($ss >= 60 && $ss < 3600)
		return "$m min, $s sec";
	else if ($ss >= 3600 && $ss < 86400)
		return "$h hours, $m min, $s sec";
	else if ($ss >= 86400 && $ss < 2678400)
		return "$h hours, $m min, $s sec";
	else
		return "$h hours, $m min, $s sec";
}


function getDatetimeDifference($dt1,$dt2)
{
	$start = $dt1;
	$end = $dt2;
	return $end->getTimestamp() - $start->getTimestamp();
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


function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {
	if(($latitude1 == 0 or  $latitude1 == -1 ) and ($longitude1 == 0 or $longitude1 == -1))
	{
		return 0;
	}
    $earth_radius = 6371;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    

    // $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $a = (sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) *
            sin($dLon / 2) * sin($dLon / 2));
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

  


    return $d;
}








?>