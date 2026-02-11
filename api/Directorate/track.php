<?php
include('database.php');
       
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


function get_date_range($st,$et){
	$period = new DatePeriod(
		new DateTime($st),
		new DateInterval('P1D'),
		new DateTime($et)
   );

   return $period; 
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

function v_id($connection_crm,$vehicle_regs){
    $sub_query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
        INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
        inner join INSTALLATION i on i.V_ID = B.V_ID 
        inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
        LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
        LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
        WHERE A.[FleetId] = 1180  AND B.VEH_REG in (".$vehicle_regs.")  AND B.OBJECTID <> 0 ORDER BY VEH_REG ";

    $params=array();

    $stmt = sqlsrv_prepare($connection_crm, $sub_query, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    
    sqlsrv_execute($stmt);
    return $stmt; 

}

function get_dates_report($connection_tracking, $start_time, $end_time,$dates, $vehicle_id,$connection_crm)
{
	$s = explode(" ",$start_time);
                            
	$e = explode(" ",$end_time);


    $count = count($dates);

    $sub_query="";
	$params = array();
    $fuel_avg = get_fuel_avg($connection_crm,$vehicle_id);


	for ($i=0;$i<$count;$i++){
        $d1 = explode("-", substr($dates[$i], 0, 10));
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2] . "";

        if ($i==0){
			if($count==1){
				$sub_query  = "select [GpsTime]      ,[Y] as Latitude      ,[X] as Longitude      ,[Angle]      ,[Speed] , [Ignition] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{				
				$sub_query  = "select [GpsTime]      ,[Y] as Latitude      ,[X] as Longitude      ,[Angle]      ,[Speed] , [Ignition] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$sub_query  .= " select [GpsTime]      ,[Y] as Latitude      ,[X] as Longitude      ,[Angle]      ,[Speed] , [Ignition] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and  GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{

			$sub_query  .= " select [GpsTime]      ,[Y] as Latitude      ,[X] as Longitude      ,[Angle]      ,[Speed] , [Ignition]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);

		}

	}
    

    $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    sqlsrv_execute($stmt);
    
    $obj_arr = array();
    $lat=-1;
    $lon=-1;
    $distance= 0;
    $fuel_consumed=0;
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $row['GpsTime'] = $row['GpsTime']->format('Y-m-d H:i:s');
        $row['Ignition'] = $row['Ignition'] == 0 ? 'OFF' : 'ON';
        if($row['Speed'] > 0){
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                $lat = $row['Latitude'];
                $lon = $row['Longitude'];
            }
            else{
                if ($row['Ignition'] == 'ON'){
                    $distance += getDistance($lat,$lon,$row['Latitude'], $row['Longitude']);
                }

                $lat = $row['Latitude'];
                $lon = $row['Longitude'];
            }
        }
       
        $row['Distance'] = round($distance,2);
         
    
                       
        if ($fuel_avg['petrol'] != 0)
        {
            $fuel_consumed += round(($distance/$fuel_avg['petrol']),2);
        }
        else if ($fuel_avg['diesel'] != 0)
        {
            $fuel_consumed += round(($distance/$fuel_avg['diesel']),2);
        }
        else if ($fuel_avg['cng'] != 0)
        {
            $fuel_consumed += round(($distance/$fuel_avg['cng']),2);
        }
        $row['Fuel burned'] = round($fuel_consumed,2);

        $direction = getDirection($row['Angle']); 
        $row['Direction'] = $direction; 
        unset($row['Angle']);
        $obj_arr[] = $row; 
    }
 
    return $obj_arr; 
}


function getDirection($angle) {
    // List of directions
    $directions = ['North', 'North East', 'East', 'South East', 'South', 'South West', 'West', 'North West'];

    // Convert the angle into the index of the direction array
    $degrees = ($angle * 8) / 360;

    // Round the value
    $degrees = round($degrees);

    // Adjust the index to wrap around the array (ensure the value stays within 0-7 range)
    $degrees = ($degrees + 8) % 8;

    // Return the corresponding direction
    return $directions[$degrees];
}


function get_fuel_avg($connection,$V_id)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE V_ID = ".$V_id;  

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

if (isset($_GET['starttime']) && isset($_GET['endtime'])) {
    $date = get_date_range($_GET['starttime'], $_GET['endtime']);
    //print_r($dates);
    $vehicles = $_GET['v_ids'];
    $vehicles = explode(",",$vehicles);
    // $vehicles = array_map(fn($val) => "'" . trim($val) . "'", $vehicles);
    $vehicles = array_map(function($val) {
        return "'" . trim($val) . "'";
    }, $vehicles);
    $vehicles = implode(",",$vehicles);
  
    $dates = [];
    foreach ($date as $d) {
        $dates[] = $d->format("Y-m-d"); 
    }


    // var_dump($dates);
    // die;

    $stmt = v_id($connection_crm,$vehicles);
    $vehicle_info = [];
    
    while ($row1 = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $vehicle_info[] = [
            'vid' => $row1['V_ID'],
            'veh_reg' => $row1['VEHICLE #'],
        ];
    }



    $fuel_consumed=0;

    $result = [];

    // var_dump($vehicle_info);
    // die;
    foreach ($vehicle_info as $info) {
        $veh_reg = $info['veh_reg'];
        $vid = $info['vid'];
        $response = get_dates_report($connection_tracking, $_GET['starttime'], $_GET['endtime'], $dates, $vid,$connection_crm);   
        $result[$veh_reg] = $response;
         
    }
   
    if (empty($result)) {
        echo "No data found for the given date range.";
    } else {
        header('Content-type: application/json');
        echo json_encode($result);
    }

}else{
    echo 'Start and End date is required';
}

    ?>