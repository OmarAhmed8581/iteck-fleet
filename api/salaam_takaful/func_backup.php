<?php





function login($connection,$id,$pwd)
{
    $tsql = "EXEC validate_login '".$id."', '".$pwd."';";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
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
    $sql ="select * from tavl.EventLog with(nolock) where ObjectId = $objectId and GpsTime>='$st' and GpsTime <='$et' and Name = 'Over Speeding' order by GpsTime desc";
    $stmt = sqlsrv_query($connection,$sql);
    $record = array();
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
    
    return $record;
}
function get_vehicle_list($connection,$group_id)
{
	$vehicles = array();
    $tsql = "SELECT A.ObjectId,B.VEH_REG,B.V_ID FROM UserDetails A 
	INNER JOIN VEHICLES B ON A.ObjectId = B.OBJECTID 
	-- LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
	WHERE A.GroupId = '".$group_id."' ORDER BY VEH_REG ;";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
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
  left join tavl2.tavl.DataSource DS on MD.DataSourceId=DS.DataSourceId where DS.Name like '%Ignition%' AND OLM.ObjectId =  '".$object_id."';";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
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
            $tsql = "SELECT OBJECTID 
                FROM dbo.VEHICLES 
                WHERE ENGINE = '".$eng."' AND CHASIS='".$chs."'";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
    {  
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $detail['objectId'] = $row['OBJECTID'];
            
        }  
         return $detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}
function get_daywise_mileage($connection,$objectid,$st,$et)
{
    global $distance,$fuel_prices,$fuel_avg;
    $mile =array();
    // echo "OK";die;
    $tsql = "SELECT * FROM [tavl2].[tavl].[Message] AS M LEFT JOIN [tavl2].[tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
            LEFT JOIN [tavl2].[tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
            where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
        $distance = 0.0;
       
        $lat = -1.0;
        $lon = -1.0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			if (!array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
            {
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
			}
         // print_r($row);
			if ($row['Y'] == 0.0 || $row['X'] == 0.0) // GPS invalid Packet
            {
                continue;

            }
            else if ($row['Valid'] == 0)
            {
                continue;
            }
            else if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
                $lat = $row['Y'];
                $lon = $row['X'];
            }
			
            else 
            {
                if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
                {
                    if ($row['Value'] == 1)   //packet with ignition
                    {
                        $mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);

                        $lat = $row['Y'];
                        $lon = $row['X'];    
                    }
                        
                }
                else
                {
                    $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
                    $lat = $row['Y'];
                    $lon = $row['X'];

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
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.OBJECTID = ".$objectid;  
	 /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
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