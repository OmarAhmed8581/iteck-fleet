<?php

function calculateIdlingDuration($rows) {
    $idle = 0;
    $prevTime = null;
    $flag = null;

    foreach ($rows as $row) {
        if ($prevTime) {
            $interval = $row['GpsTime']->diff($prevTime);
            $seconds = ($interval->days * 24 * 3600) +
                       ($interval->h * 3600) +
                       ($interval->i * 60) +
                       $interval->s;

            if ($flag === 'idle') {
                $idle += $seconds;
            }
        }

        if ($row['Ignition'] == 1 && $row['Speed'] == 0) {
            $flag = 'idle';
        } elseif ($row['Ignition'] == 1 && $row['Speed'] > 0) {
            $flag = 'running';
        } else {
            $flag = 'off';
        }

        $prevTime = $row['GpsTime'];
    }
    return $idle;
}

function calculateOverspeedCount($rows, $limit) {
    $count = 0;
    $flag = false;
    foreach ($rows as $row) {
        if ($row['Speed'] >= $limit && !$flag) {
            $count++;
            $flag = true;
        } elseif ($row['Speed'] < $limit) {
            $flag = false;
        }
    }
    return $count;
}

function get_fuel_average($connection,$objectid)
{
    $fuel_avg =array();
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE OBJECTID = ?";  
    $params = array($objectid);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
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

function calculateHarshBrakeCount($rows, $threshold = 20) {
    $count = 0;
    $prevSpeed = null;

    foreach ($rows as $row) {
        if ($prevSpeed !== null) {
            $drop = $prevSpeed - $row['Speed'];
            if ($drop >= $threshold) {
                $count++;
            }
        }
        $prevSpeed = $row['Speed'];
    }
    return $count;
}

function calculateMaxOverspeed($rows) {
    $max = 0;
    foreach ($rows as $row) {
        if ($row['Speed'] > $max) {
            $max = $row['Speed'];
        }
    }
    return $max;
}

function calculateMileage($rows) {
    $total = 0;
    $prevLat = null;
    $prevLon = null;

    foreach ($rows as $row) {
        if ($row['Ignition'] == 1 && $row['Speed'] > 0) {
            if ($prevLat !== null && $prevLon !== null) {
                $total += getDistance($prevLat, $prevLon, $row['Y'], $row['X']);
            }
            $prevLat = $row['Y'];
            $prevLon = $row['X'];
        }
    }
    return $total;
}

function calculateFuelBurned($distance, $fuel_avg) {
    if ($fuel_avg['petrol'] > 0) {
        return round($distance / $fuel_avg['petrol'], 2);
    } elseif ($fuel_avg['cng'] > 0) {
        return round($distance / $fuel_avg['cng'], 2);
    } elseif ($fuel_avg['diesel'] > 0) {
        return round($distance / $fuel_avg['diesel'], 2);
    }
    return 0;
}

function calculateFuelCost($fuel_burned, $fuel_prices) {
    return round($fuel_burned * $fuel_prices['petrol'], 2);
}

function buildTrackDataQuery($connection, $vehicle_id, $start_time, $end_time, $dates) {
   	$s = explode(" ",$start_time);
                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	$params = array();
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

    $rows = array();
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt)){
		while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{
            $rows[]=$row;
        }
    }else{
        echo "Error in statement execution.\n";
        die( print_r( sqlsrv_errors(), true));
    }
    return $rows;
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

function filter($data)
{
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}

function getVehicleDetails($connection, $objectid) {
	$detail =array();
	 // echo "OK";die;
	$tsql = "SELECT vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , 
			vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,
			vd.BRANCH_NAME,vd.FatherName,vd.CellNo
		FROM VehiclesDetails vd 
		WHERE vd.OBJECTID=?";  
 
	 /* Execute the query. */  
 
	$params=array($objectid);
	$detail['REG'] = '-';
			$detail['MAKE'] = '-';
			$detail['MODEL'] = '-';
			$detail['YEAR'] = '-';
			$detail['COLOR'] ='-';
			$detail['ENG'] ='-';
			$detail['CHS'] ='-';
			$detail['CN'] = '-';
			$detail['DOI'] = '-';
			$detail['CORP_BRANCH'] ='-';
			$detail['FatherName'] = '-';
			$detail['CellNo'] = '-';
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			// print_r($row);
			$detail['REG'] = $row['Vehicle_RegistrationNo'];
			$detail['MAKE'] = $row['Vehicle_Make'];
			$detail['MODEL'] = $row['Vehicle_Model'];
			$detail['YEAR'] = $row['Vehicle_Year'];
			$detail['COLOR'] = $row['Vehicle_Color'];
			$detail['ENG'] = $row['Vehicle_EngineNo'];
			$detail['CHS'] = $row['Vehicle_ChasisNo'];
			$detail['CN'] = $row['CustomerName'];
			$detail['DOI'] = $row['Vehicle_DateOfInstallation'];
			$detail['CORP_BRANCH'] = $row['BRANCH_NAME'];
			$detail['FatherName'] = $row['FatherName'];
			$detail['CellNo'] = $row['CellNo'];
		}  
		return $detail;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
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
















?>