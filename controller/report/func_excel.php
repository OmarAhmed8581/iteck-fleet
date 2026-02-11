<?php
//session_start();

use LDAP\Result;

function get_dealership($connection,$vehicleid){
	$sql = "Select * from ERP_Tracking.dbo.VehicleCustomInfo where CustomInfoName = 'DealerShipReportName' and VId=?";
	$params = array($vehicleid);

	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        return $row['CustomInfoValue'];
    }   
    else   
    {  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
    }  
}
// Fuel Calibration Code
function interpolateY($calibrationData, $x) {
    $size = count($calibrationData);
    if ($x < $calibrationData[0]['x'] || $x > $calibrationData[$size - 1]['x']) {
        throw new Exception("x is out of the bounds of the calibration data.");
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

function get_container_report($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$sub_query="";
	$params = array();
	

	if($FleetId == 1233){
				$zoneQuery = "SELECT 
								z.Name, 
								'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
							FROM 
								[tavl2].[tavl].[Zone] z
							JOIN 
								[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
							WHERE 
								z.Name LIKE '%SAW%'
							GROUP BY 
								z.Name";
			}
	else{
		$zoneQuery = "SELECT 
						z.Name, 
						'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
					FROM 
						[tavl2].[tavl].[Zone] z
					JOIN 
						[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
					WHERE 
						z.Name LIKE '%SWK%'
					GROUP BY 
						z.Name";
	}
	
	$stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
	$zones = [];
	while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
		$zoneName = $row['Name'];
		$polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
		$zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
	}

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
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$response=array();



	if($stmt && sqlsrv_execute($stmt))
	{
		$previousZone = null;
		$entryTime = null;
		$entryDate = null;
		$vehicleData = [];

		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			// Only consider points where Speed = 0 and Ignition = 0
			if ($row['Speed'] != 0) {
				continue; // Skip records where vehicle is moving or ignition is on
			}
		
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
			$gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
			$gpsDate = $row['GpsTime']->format('Y-m-d'); // Extract date only
		
			$currentZone = null;
		
			// Determine the current zone
			foreach ($zones as $zone) {
				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
					$currentZone = $zone['name'];
					break;
				}
			}
		
			// If vehicle enters a new zone
			if ($currentZone !== $previousZone) {
				if ($previousZone !== null && $entryTime !== null) {
					// Calculate time spent in previous zone
					$exitTime = strtotime($gpsDateTime);
					$durationSeconds = $exitTime - $entryTime;
		
					if ($durationSeconds > 0) {
						if (!isset($response[$entryDate])) {
							$response[$entryDate] = [];
						}
						if (!isset($response[$entryDate][$previousZone])) {
							$response[$entryDate][$previousZone] = [
								'duration' => "00:00:00",
								'locations' => []
							];
						}
						$hours = floor($durationSeconds / 3600);
						$minutes = floor(($durationSeconds % 3600) / 60);
						$seconds = $durationSeconds % 60;
						// Convert seconds to HH:MM:SS
						$formattedDuration = "";
						if ($hours > 0) {
							$formattedDuration .= $hours . "h ";
						}
						if ($minutes > 0) {
							$formattedDuration .= $minutes . "m ";
						}
						if ($seconds > 0 || $formattedDuration === "") {
							$formattedDuration .= $seconds . "s";
						}
						
						$response[$entryDate][$previousZone]['duration'] = trim($formattedDuration);
						$response[$entryDate][$previousZone]['locations'] = [
							'gps_time' => $gpsDateTime,
							'lat' => $vehicleCoords[1],
							'long' => $vehicleCoords[0]
						];
					}
				}
		
				// Set entry time and date for the new zone
				if ($currentZone !== null) {
					$entryTime = strtotime($gpsDateTime);
					$entryDate = $gpsDate;
					// $vehicleData = []; // Reset location data for new zone
				} else {
					$entryTime = null;
					// $vehicleData = [];
				}
			}
		
			// Store location data for this zone
			if ($currentZone !== null) {
				$vehicleData[] = [
					'gps_time' => $gpsDateTime,
					'lat' => $vehicleCoords[1],
					'long' => $vehicleCoords[0]
				];
			}
		
			$previousZone = $currentZone;
		}
		
		// Finalize last entry if it was inside a zone
		if ($previousZone !== null && $entryTime !== null) {
			$exitTime = strtotime($gpsDateTime);
			$durationSeconds = $exitTime - $entryTime;
		
			if ($durationSeconds > 0) {
				if (!isset($response[$entryDate])) {
					$response[$entryDate] = [];
				}
				if (!isset($response[$entryDate][$previousZone])) {
					$response[$entryDate][$previousZone] = [
						'duration' => "00:00:00",
						'locations' => []
					];
				}
		
				// Convert seconds to HH:MM:SS
				$hours = floor($durationSeconds / 3600);
				$minutes = floor(($durationSeconds % 3600) / 60);
				$seconds = $durationSeconds % 60;
		
				$formattedDuration = "";
				if ($hours > 0) {
					$formattedDuration .= $hours . "h ";
				}
				if ($minutes > 0) {
					$formattedDuration .= $minutes . "m ";
				}
				if ($seconds > 0 || $formattedDuration === "") {
					$formattedDuration .= $seconds . "s";
				}
				
				$response[$entryDate][$previousZone]['duration'] = trim($formattedDuration);
				$response[$entryDate][$previousZone]['locations'] =[
					'gps_time' => $gpsDateTime,
					'lat' => $vehicleCoords[1],
					'long' => $vehicleCoords[0]
				];
			}
		}

	
	}
	
	return $response;



}


function ccw($A, $B, $C) {
    return ($C[1] - $A[1]) * ($B[0] - $A[0]) > ($B[1] - $A[1]) * ($C[0] - $A[0]);
}

function segmentsIntersect($A, $B, $C, $D) {
    return (ccw($A, $C, $D) != ccw($B, $C, $D)) && (ccw($A, $B, $C) != ccw($A, $B, $D));
}
function polygonsIntersect($polygon1, $polygon2) {
    $count1 = count($polygon1);
    $count2 = count($polygon2);

    for ($i = 0; $i < $count1; $i++) {
        $a1 = $polygon1[$i];
        $a2 = $polygon1[($i + 1) % $count1];

        for ($j = 0; $j < $count2; $j++) {
            $b1 = $polygon2[$j];
            $b2 = $polygon2[($j + 1) % $count2];

            if (segmentsIntersect($a1, $a2, $b1, $b2)) {
                return true;
            }
        }
    }

    return false;
}


// Function to calculate distance between two polygons
function polygonDistance($polygon1, $polygon2) {
    // Parse GeoJSON to GeoPHP geometry objects
    $polygon1 = geoPHP::load($polygon1, 'geojson');
    $polygon2 = geoPHP::load($polygon2, 'geojson');

    // Get the centroids of both polygons
    $centroid1 = $polygon1->getCentroid();
    $centroid2 = $polygon2->getCentroid();

    // Calculate the distance between the centroids (in degrees)
    $distance = $centroid1->distance($centroid2);

    return $distance;
}

// function get_container_report1($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId,$vehicle_number){

// 	$s = explode(" ",$start_time);					
// 	$e = explode(" ",$end_time);
// 	$inside_fence_list  = array();
// 	$count = count($dates);
// 	$sub_query="";
// 	$params = array();

// 	if($FleetId == 1233){
// 		$zoneQuery = "select * from dbo.RYK_zone";
// 	}
// 	else if($FleetId == 1292){
// 		$zoneQuery = "select * from dbo.Okara_zone";
// 	}
// 	else{
// 		$zoneQuery = "select * from dbo.Khanpur_zone";
// 	}
	
// 	$stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
// 	$zones = [];
// 	while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
// 		$zoneName = $row['Name'];
// 		$polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
// 		$zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
// 	}

// 	// var_dump($zones);
// 	// die;

// 	for ($i=0;$i<$count;$i++){
// 		if ($i==0){
// 			if($count==1){

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
// 				array_push( $params,$end_time);
// 			}
// 			else{

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
				
// 			}

// 		}
// 		else if ($i==$count-1){
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

// 			array_push( $params,$vehicle_id);
// 			array_push( $params,$end_time);
// 		}
// 		else{
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
// 			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
// 			array_push( $params,$vehicle_id);
			

// 		}

// 	}
// 	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
// 	$response=array();
// 	$data=array();

// 	if($stmt && sqlsrv_execute($stmt))
// 	{
// 		$previousZone = null;
// 		$entryTime = null;
// 		$entryDate = null;
// 		$vehicleData = [];
// 		$DISTANCE_THRESHOLD_DEGREES = 0.00018;
		
// 		$vehicle_zone_tracker = []; 
// 		$vehicle_visited_zones = [];
// 		$zonecheck=[];
// 		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
// 			// Only consider points where Speed = 0 and Ignition = 0
// 			if ($row['Speed'] != 0) {
// 				continue; // Skip records where vehicle is moving or ignition is on
// 			}
		
// 			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
// 			$gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
// 			$gpsDate = $row['GpsTime']->format('Y-m-d'); // Extract date only
		
// 			// $entered_zone = null; //here later
// 			$entered_zone_list = [];
// 			// Determine the current zone
// 			foreach ($zones as $zone) {
// 				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {

					

// 					// $entered_zone = $zone['name'];
// 					$entered_zone_list[] = $zone['name'];
// 					// foreach ($zones as $other_zone) {
// 					// 	if ($other_zone['name'] === $zone['name']) {
// 					// 		continue; // skip self
// 					// 	}
			
// 					// 	// Check if polygons intersect or are within threshold distance
// 					// 	if (polygonsIntersect($zone['polygon'], $other_zone['polygon']) ||
// 					// 		polygonDistance($zone['polygon'], $other_zone['polygon']) <= $DISTANCE_THRESHOLD_DEGREES) {
// 					// 		$entered_zone_list[] = $other_zone['name'];
// 					// 	}
// 					// }
// 				}
// 			}
// 			$entered_zone_list = array_unique($entered_zone_list);

// 			// Reindex the array to ensure the keys are consecutive
// 			$entered_zone_list = array_values($entered_zone_list);
// 			foreach ($entered_zone_list as $entered_zone) {


// 				// if (!$entered_zone) continue;

// 				// // Initialize visited zones list if not already
// 				// if (!isset($vehicle_visited_zones[$vehicle_number])) {
// 				// 	$vehicle_visited_zones[$vehicle_number] = [];
// 				// }
		
// 				// // Skip if zone already visited by this vehicle
// 				// if (in_array($entered_zone, $vehicle_visited_zones[$vehicle_number])) {
// 				// 	continue;
// 				// }
		
// 				// // Log entry
// 				// array_push($data, [
// 				// 	$entered_zone,
// 				// 	$row['GpsTime']->format('Y-m-d H:i:s'),
// 				// 	$row['Y'] . ',' . $row['X']
// 				// ]);
		
// 				// // Mark zone as visited for this vehicle
// 				// $vehicle_visited_zones[$vehicle_number][] = $entered_zone;
// 				if ($entered_zone){
					
// 					// $entry_time = $vehicle_zone_tracker[$vehicle_number]["entry_time"];
// 					// if (isset($vehicle_zone_tracker[$vehicle_number])) {
// 					// 	array_push($data,[$entered_zone,$entry_time->format('Y-m-d H:i:s'),$row['Y'].','.$row['X']]);
// 					// 	if (isset($vehicle_zone_tracker[$vehicle_number])) {
// 					// 		unset($vehicle_zone_tracker[$vehicle_number]);
// 					// 	}
// 					// }
// 					// echo $entered_zone;
// 					// die;
// 					if (isset($vehicle_zone_tracker[$vehicle_number])) {
						
// 						$tracked_zone = $vehicle_zone_tracker[$vehicle_number]["zone"];
// 						$entry_time = $vehicle_zone_tracker[$vehicle_number]["entry_time"];
						
// 						if(!in_array($entered_zone,$zonecheck)){
// 							array_push($zonecheck,$entered_zone);
// 							array_push($data,[$entered_zone,$entry_time->format('Y-m-d H:i:s'),$row['Y'].','.$row['X']]);
// 						}
						
						
// 						if (isset($vehicle_zone_tracker[$vehicle_number])) {
// 							unset($vehicle_zone_tracker[$vehicle_number]);
// 						}
// 						// $vehicle_logged_zones[$vehicle_number][] = $entered_zone;
// 						// $entry_timestamp = $entry_time->getTimestamp(); // Convert entry_time to a timestamp
// 						// $current_timestamp = $row['GpsTime']->getTimestamp(); // Convert row['GpsTime'] to a timestamp

// 						// // Check if the vehicle stayed in the zone for more than 120 seconds
// 						// $time_in_zone = $current_timestamp - $entry_timestamp;
// 						// if ($tracked_zone == $entered_zone) {
// 						// 	if ($time_in_zone >= 0) {
// 						// 		array_push($data,[$entered_zone,$entry_time->format('Y-m-d H:i:s'),$row['Y'].','.$row['X']]);
								
// 						// 		if (isset($vehicle_zone_tracker[$vehicle_number])) {
// 						// 			unset($vehicle_zone_tracker[$vehicle_number]);
// 						// 		}
// 						// 	}
// 						// }
// 						// else {
// 						// 	// First-time entry
// 						// 	$vehicle_zone_tracker[$vehicle_number] = ["entry_time" => $row['GpsTime'], "zone" => $entered_zone];
// 						// 	// echo "Vehicle {$vehicle_number} entered {$entered_zone} at {$timestamp->format('Y-m-d H:i:s')}. Tracking started.";
// 						// }
// 					}
// 					else {

// 						$vehicle_zone_tracker[$vehicle_number] = ["entry_time" =>$row['GpsTime'] , "zone" => $entered_zone];
						
// 					}
// 				}
// 				else{
// 					if (isset($vehicle_zone_tracker[$vehicle_number])) {
// 						unset($vehicle_zone_tracker[$vehicle_number]);
// 					}
// 				}
// 			}
// 			// $previousZone = $currentZone;
// 		}
// 	}


	
// 	return $data;



// }

function get_container_report1($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId,$vehicle_number){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$params = array();

	$sql = "SELECT * FROM [ERP_Tracking].[dbo].[SC_zone] WHERE [vehicleid] = ? AND [alertentrytime] >? AND [alertentrytime] <? AND [fleetid] = ? ";
	$params = array($vehicle_id, $start_time, $end_time, $FleetId);
	$stmt = sqlsrv_prepare($connection_crm, $sql, $params);
	$result = sqlsrv_execute($stmt);

	if ($result === false) {
		die(print_r(sqlsrv_errors(), true));
	}

	$data = array();
	while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
		$data[] = $row;
	}
	return $data;



	
	
	
	
}




function get_otc_report1($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$sub_query="";
	$params = array();
	

	// $FleetId =1233;
	
	if($FleetId==1233){


		$zoneQuery = "SELECT 
						z.Name, 
						'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
					FROM 
						[tavl2].[tavl].[Zone] z
					JOIN 
						[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
					WHERE 
						 z.ZoneId in (5033,5032,7895,7896,7943,8434, 8433, 8432, 8431, 8430,
					8429, 8428, 8427, 8426, 8425,
					8424, 8423, 8422, 8421, 8420,
					8419, 8418, 8417, 8416, 8415,
					8414, 8413, 8412, 8411, 8410,
					8409, 8408, 8407, 8406, 8405,
					8404, 8403, 8402, 8401, 8400,
					8399, 8398, 8397, 8396, 8395,
					8394, 8393, 8392, 8391, 8390,
					8389, 8388, 8387, 8386, 8385,
					8384, 8383, 8382, 8381, 8380,
					8379, 8378, 8377, 8376, 8375,
					8374, 8373, 8372, 8371, 8370,
					8369, 8368, 8367, 8366, 8365,
					8364, 8363)
					GROUP BY 
						z.Name";
	}
	else if($FleetId==1292){
		$zoneQuery = "SELECT 
			z.Name, 
			'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
		FROM 
			[tavl2].[tavl].[Zone] z
		JOIN 
			[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
		WHERE 
			z.ZoneId in (6809, 6808, 6807, 6806, 6805,6826, 6825, 6824, 6823, 6822, 6821, 6820, 6819, 6818, 6817, 6816, 6815, 6814, 6813, 6812, 6811,6958, 6957, 6956, 6955, 6954, 6953, 6952, 6951, 6950, 6949,
			6948, 6947, 6946, 6945, 6944, 6943, 6942, 6941, 6940, 6939,
			6938, 6937, 6936, 6935, 6934, 6933, 6932, 6931, 6930, 6929,
			6928, 6927, 6926, 6925, 6924, 6923, 6922, 6921, 6920, 6919,
			6918, 6917, 6916, 6915, 6914, 6913, 6912, 6911, 6910, 6909,
			6908, 6907, 6906, 6905, 6904, 6903, 6902, 6901, 6900, 6899,
			6898, 6897, 6896, 6895, 6894, 6893, 6892, 6891, 6890, 6889,
			6888, 6887, 6886, 6885, 6884, 6883, 6882, 6881, 6880, 6879,
			6878, 6877, 6876, 6875, 6874, 6873, 6872, 6871, 6870, 6869,
			6868, 6867, 6866, 6865, 6864, 6863, 6862, 6861, 6860, 6859,
			6858, 6857, 6856, 6855, 6854, 6853, 6852, 6851, 6850, 6849,
			6848, 6847, 6846, 6845, 6844, 6843, 6842, 6841, 6840, 6839,
			6838, 6837, 6836, 6835, 6834, 6833, 6832, 6831, 6830, 6829,
			6828)
		GROUP BY 
			z.Name";
	}
	else{
		$zoneQuery = "SELECT 
			z.Name, 
				'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
			FROM 
				[tavl2].[tavl].[Zone] z
			JOIN 
				[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
			WHERE 
				z.ZoneId in ( 5753, 5752, 5751, 5750, 5749, 5748, 5747, 5746, 5745, 5744,
					5743, 5742, 5741, 5740, 5739, 5738, 5737, 5736, 5735, 5734)
			GROUP BY 
				z.Name";

		// echo $zoneQuery;
		// die;
	}

	echo $zoneQuery;
		die;

	
	$stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
	$zones = [];
	while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
		$zoneName = $row['Name'];
		$polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
		$zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
	}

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
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$response=array();



	if($stmt && sqlsrv_execute($stmt))
	{
		$previousZone = null;
		$entryTime = null;
		$entryDate = null;
		$vehicleData = [];
		$data=array();

		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			// Only consider points where Speed = 0 and Ignition = 0
			if ($row['Speed'] != 0 || $row['Ignition'] != 0) {
				continue; // Skip records where vehicle is moving or ignition is on
			}
		
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
			$gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
			$gpsDate = $row['GpsTime']->format('Y-m-d'); // Extract date only
		
			$currentZone = null;
		
			// Determine the current zone
			foreach ($zones as $zone) {
				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
					$currentZone = $zone['name'];
					break;
				}
			}
			

			
			// If vehicle enters a new zone
			if ($currentZone !== $previousZone) {
				// echo $gpsDateTime.'<br>';
				// echo $currentZone.'<br>';
				// die;
				if ($previousZone !== null && $entryTime !== null) {
					// Calculate time spent in previous zone
					$exitTime = strtotime($gpsDateTime);
					$durationSeconds = $exitTime - $entryTime;
		
					if ($durationSeconds > 0) {
						if (!isset($response[$entryDate])) {
							$response[$entryDate] = [];
						}
						if (!isset($response[$entryDate][$previousZone])) {
							$response[$entryDate][$previousZone] = [
								'duration' => "00:00:00",
								'locations' => []
							];
						}
						$hours = floor($durationSeconds / 3600);
						$minutes = floor(($durationSeconds % 3600) / 60);
						$seconds = $durationSeconds % 60;
						// Convert seconds to HH:MM:SS
						$formattedDuration = "";
						if ($hours > 0) {
							$formattedDuration .= $hours . "h ";
						}
						if ($minutes > 0) {
							$formattedDuration .= $minutes . "m ";
						}
						if ($seconds > 0 || $formattedDuration === "") {
							$formattedDuration .= $seconds . "s";
						}
						
						$response[$entryDate][$previousZone]['duration'] = trim($formattedDuration);
						$response[$entryDate][$previousZone]['locations'] = [
							'gps_time' => $gpsDateTime,
							'lat' => $vehicleCoords[1],
							'long' => $vehicleCoords[0]
						];



						// echo $previousZone;
					}
				}
		
				// Set entry time and date for the new zone
				if ($currentZone !== null) {
					$entryTime = strtotime($gpsDateTime);
					$entryDate = $gpsDate;
					// $vehicleData = []; // Reset location data for new zone
				} else {
					$entryTime = null;
					// $vehicleData = [];
				}
			}
		
			// Store location data for this zone
			// if ($currentZone !== null) {
			// 	$vehicleData[] = [
			// 		'gps_time' => $gpsDateTime,
			// 		'lat' => $vehicleCoords[1],
			// 		'long' => $vehicleCoords[0]
			// 	];
			// }
		
			$previousZone = $currentZone;
		}
		
		// Finalize last entry if it was inside a zone
		if ($previousZone !== null && $entryTime !== null) {
			$exitTime = strtotime($gpsDateTime);
			$durationSeconds = $exitTime - $entryTime;
		
			if ($durationSeconds > 0) {
				if (!isset($response[$entryDate])) {
					$response[$entryDate] = [];
				}
				if (!isset($response[$entryDate][$previousZone])) {
					$response[$entryDate][$previousZone] = [
						'duration' => "00:00:00",
						'locations' => []
					];
				}
		
				// Convert seconds to HH:MM:SS
				$hours = floor($durationSeconds / 3600);
				$minutes = floor(($durationSeconds % 3600) / 60);
				$seconds = $durationSeconds % 60;
		
				$formattedDuration = "";
				if ($hours > 0) {
					$formattedDuration .= $hours . "h ";
				}
				if ($minutes > 0) {
					$formattedDuration .= $minutes . "m ";
				}
				if ($seconds > 0 || $formattedDuration === "") {
					$formattedDuration .= $seconds . "s";
				}
				
				$response[$entryDate][$previousZone]['duration'] = trim($formattedDuration);
				$response[$entryDate][$previousZone]['locations'] =[
					'gps_time' => $gpsDateTime,
					'lat' => $vehicleCoords[1],
					'long' => $vehicleCoords[0]
				];

				// echo $previousZone;


			}
		}

	
	}
	// die;
	// var_dump($response);
	return $response;



}
function get_Hydrant_report1($connection, $vehicle_id, $start_time, $end_time, $dates, $connection_tavl) {
    // 1. Get Hydrant zones polygons
    $zoneQuery = "
        SELECT 
            z.Name, 
            '[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
        FROM 
            ERP_Tracking.dbo.Fleetzone z
        JOIN 
            ERP_Tracking.dbo.PolygonZone pz ON pz.FleetZoneId = z.ZoneId
        WHERE 
            z.Name like '%Hydrant%'
        GROUP BY 
            z.Name
    ";

    $stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zoneName = $row['Name'];
        $polygonPoints = json_decode($row['PolygonList'], true); // convert to array
        $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
    }
	// var_dump($zones);
	// die;
    // 2. Build query across multiple date tables
    $params = [];
    $count = count($dates);
    $sub_query = '';
    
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

    // 3. Prepare and execute statement
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if ($stmt === false) {
		echo "Statement preparation failed:<br>";
		print_r(sqlsrv_errors());
		die;
	}
	
	if (!sqlsrv_execute($stmt)) {
		echo "Statement execution failed:<br>";
		print_r(sqlsrv_errors());
		die;
	}


    $response = [];
    if ($stmt && sqlsrv_execute($stmt)) {
        $entered_zone = null;
        $entryTime = null;
        $exitTime = null;

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']]; // Usually X=longitude, Y=latitude
			
			// Convert GpsTime to string (Y-m-d H:i:s) for easier timestamp conversion
			$currentGpsTime = ($row['GpsTime'] instanceof DateTime) 
				? $row['GpsTime']->format('Y-m-d H:i:s') 
				: $row['GpsTime'];
		
			// Check if current point is inside any Hydrant zone polygon
			$isInAnyZone = false;
			foreach ($zones as $zone) {
				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
					$isInAnyZone = true;
		
					// Entering zone for first time
					if ($entered_zone === null) {
						$entered_zone = $zone['name'];
						$entryTime = $currentGpsTime;  // store as string
					}
					break; // no need to check other zones if already inside one
				}
			}
		
			// Vehicle is outside all zones now
			if (!$isInAnyZone && $entered_zone !== null) {
				$exitTime = $currentGpsTime;
		
				// Calculate duration in seconds inside zone
				$diffSeconds = strtotime($exitTime) - strtotime($entryTime);
		
				if ($diffSeconds >= 180) {  // only save if >= 180 sec
					$response[] = [
						'zone' => $entered_zone,
						'entry_time' => $entryTime,
						'exit_time' => $exitTime,
						'duration_seconds' => $diffSeconds,
					];
				}
		
				// Reset for next entry
				$entered_zone = null;
				$entryTime = null;
				$exitTime = null;
			}
		}
	}		
	// var_dump($response);
	// die;
    return $response;
}

function get_sanitation_summary($connection, $vehicle_id, $start_time, $end_time)
{
	$sub_query = "SELECT [vehiclenumber], [zonename], [alertentrytime]
				  FROM [ERP_Tracking].[dbo].[SC_zone] WITH (NOLOCK)
				  WHERE vehicleid = ? AND fleetid = ? AND alertentrytime >= ? AND alertentrytime <= ?
				  ORDER BY alertentrytime ASC";
	
	$params = array($vehicle_id, $_SESSION['FleetId'], $start_time, $end_time);
	$res = '<table>
		<thead>
			<tr>
				<th>Alert Entry Date</th>
				<th>Vehicle number</th>
				<th>Zone name</th>
			</tr>
		</thead>
		<tbody id="data">';
	
	$arr = array();
	$allowedZones = ['Cemented', 'Iron Bin', 'Open Point'];
	$counts = ['Cemented' => 0, 'Iron Bin' => 0, 'Open Point' => 0];

	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if ($stmt && sqlsrv_execute($stmt)) {
		$data = array(); 
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			$arr['data'][] = [
				'alertentrytime' => $row['alertentrytime']->format('Y-m-d H:i:s'),
				'vehiclenumber' => $row['vehiclenumber'],
				'zonename' => $row['zonename']
			];
			$data[] = $row;
		}

		if (!empty($data)) {
			foreach ($data as $row) {
				foreach ($allowedZones as $zone) {
					if (strpos($row['zonename'], $zone) === 0) {
						$counts[$zone]++;
						break;
					}
				}
			}
		}

		$arr['zone'] = $counts;
		
		return $arr;

	} else{
		die(print_r(sqlsrv_errors(), true));
	}
	return null;
}

function get_Hydrant_report3($connection, $vehicle_id, $start_time, $end_time, $dates, $connection_tavl) {
    // Load plot assignments
    $plotAssignments = json_decode(file_get_contents('plot_assign.json'), true);
    $validDates = array_keys($plotAssignments);
    $response = array();
    $currentDate = date('Y-m-d', strtotime($start_time));
    $assignedPlots = isset($plotAssignments[$currentDate]) ? $plotAssignments[$currentDate] : [];

    $zoneQuery = "
        SELECT [cbcid]
            ,[vehicleid]
            ,[hydrantpant]
            ,[hydrantpantdate]
            ,[plot]
            ,[plotdate]
            ,[distance]
        FROM [ERP_Tracking].[dbo].[CBC_assigned_report] where vehicleid = '$vehicle_id' AND hydrantpantdate >= '$start_time' AND hydrantpantdate <= '$end_time'
    ";
	
    $stmt = sqlsrv_query($connection_tavl, $zoneQuery);
    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
		// echo 'a';
		// die;
        // $hydrantZones[] = ['name' => $row['Name'], 'polygon' => json_decode($row['PolygonList'], true)];
        $response[] = [
            'vehicle_id' => $row['vehicleid'],
            'hydrant_name' => $row['hydrantpant'],
            'hydrant_exit_time' => $row['hydrantpantdate']->format('Y-m-d H:i:s'),
            'plot_name' => $row['plot'],
            'plot_entry_time' => $row['plotdate']->format('Y-m-d H:i:s'),
            'distance_km' => $row['distance'],
        ];
    }

    return $response;

}

function get_otc_report2($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId,$vehicle_number){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$sub_query="";
	$params = array();
	

	// $FleetId =1233;
	
	if($FleetId==1233){


		$zoneQuery = "SELECT 
						z.Name, 
						'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
					FROM 
						[tavl2].[tavl].[Zone] z
					JOIN 
						[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
					WHERE 
						 z.ZoneId in (5033,5032,7895,7896,7943, 8434, 8433, 8432, 8431, 8430,
    8429, 8428, 8427, 8426, 8425,
    8424, 8423, 8422, 8421, 8420,
    8419, 8418, 8417, 8416, 8415,
    8414, 8413, 8412, 8411, 8410,
    8409, 8408, 8407, 8406, 8405,
    8404, 8403, 8402, 8401, 8400,
    8399, 8398, 8397, 8396, 8395,
    8394, 8393, 8392, 8391, 8390,
    8389, 8388, 8387, 8386, 8385,
    8384, 8383, 8382, 8381, 8380,
    8379, 8378, 8377, 8376, 8375,
    8374, 8373, 8372, 8371, 8370,
    8369, 8368, 8367, 8366, 8365,
    8364, 8363)
					GROUP BY 
						z.Name";
	}
	else if($FleetId==1292){


		$zoneQuery = "SELECT 
			z.Name, 
			'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
		FROM 
			[tavl2].[tavl].[Zone] z
		JOIN 
			[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
		WHERE 
			z.ZoneId in (6809, 6808, 6807, 6806, 6805,6826, 6825, 6824, 6823, 6822, 6821, 6820, 6819, 6818, 6817, 6816, 6815, 6814, 6813, 6812, 6811,6958, 6957, 6956, 6955, 6954, 6953, 6952, 6951, 6950, 6949,
			6948, 6947, 6946, 6945, 6944, 6943, 6942, 6941, 6940, 6939,
			6938, 6937, 6936, 6935, 6934, 6933, 6932, 6931, 6930, 6929,
			6928, 6927, 6926, 6925, 6924, 6923, 6922, 6921, 6920, 6919,
			6918, 6917, 6916, 6915, 6914, 6913, 6912, 6911, 6910, 6909,
			6908, 6907, 6906, 6905, 6904, 6903, 6902, 6901, 6900, 6899,
			6898, 6897, 6896, 6895, 6894, 6893, 6892, 6891, 6890, 6889,
			6888, 6887, 6886, 6885, 6884, 6883, 6882, 6881, 6880, 6879,
			6878, 6877, 6876, 6875, 6874, 6873, 6872, 6871, 6870, 6869,
			6868, 6867, 6866, 6865, 6864, 6863, 6862, 6861, 6860, 6859,
			6858, 6857, 6856, 6855, 6854, 6853, 6852, 6851, 6850, 6849,
			6848, 6847, 6846, 6845, 6844, 6843, 6842, 6841, 6840, 6839,
			6838, 6837, 6836, 6835, 6834, 6833, 6832, 6831, 6830, 6829,
			6828)
		GROUP BY 
			z.Name";
	}
	else{
		$zoneQuery = "SELECT 
			z.Name, 
				'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
			FROM 
				[tavl2].[tavl].[Zone] z
			JOIN 
				[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
			WHERE 
				z.ZoneId in ( 5753, 5752, 5751, 5750, 5749, 5748, 5747, 5746, 5745, 5744,
		5743, 5742, 5741, 5740, 5739, 5738, 5737, 5736, 5735, 5734)
			GROUP BY 
				z.Name";

		// echo $zoneQuery;
		// die;
	}
	// echo $zoneQuery;
	// die;
	
	$stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
	$zones = [];
	while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
		$zoneName = $row['Name'];
		$polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
		$zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
	}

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
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$response=array();
	
	if ($stmt === false) {
		die("SQLSRV Prepare failed: " . print_r(sqlsrv_errors(), true));
	}


	if($stmt && sqlsrv_execute($stmt))
	{
		$previousZone = null;
		$entryTime = null;
		$entryDate = null;
		$vehicleData = [];
		$data=array();
		$vehicle_zone_tracker = []; 
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			// Only consider points where Speed = 0 and Ignition = 0
			if ($row['Speed'] != 0) {
				continue; // Skip records where vehicle is moving or ignition is on
			}
		
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
			$gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
			$gpsDate = $row['GpsTime']->format('Y-m-d'); // Extract date only
		
			$entered_zone = null;
		
			// Determine the current zone
			foreach ($zones as $zone) {
				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
					$entered_zone = $zone['name'];
					break;
				}
			}

			if ($entered_zone){
				
				if (isset($vehicle_zone_tracker[$vehicle_number])) {
					$tracked_zone = $vehicle_zone_tracker[$vehicle_number]["zone"];
					$entry_time = $vehicle_zone_tracker[$vehicle_number]["entry_time"];

					$entry_timestamp = $entry_time->getTimestamp(); // Convert entry_time to a timestamp
					$current0_timestamp = $row['GpsTime']->getTimestamp(); // Convert row['GpsTime'] to a timestamp

					// Check if the vehicle stayed in the zone for more than 120 seconds
					$time_in_zone = $current_timestamp - $entry_timestamp;
					if ($tracked_zone == $entered_zone) {
						if ($time_in_zone >= 120) {
							array_push($data,[$entered_zone,$entry_time->format('Y-m-d H:i:s'),$row['Y'].','.$row['X']]);
							if (isset($vehicle_zone_tracker[$vehicle_number])) {
								unset($vehicle_zone_tracker[$vehicle_number]);
							}
						}
					}
					else {
						// First-time entry
						$vehicle_zone_tracker[$vehicle_number] = ["entry_time" => $row['GpsTime'], "zone" => $entered_zone];
						// echo "Vehicle {$vehicle_number} entered {$entered_zone} at {$timestamp->format('Y-m-d H:i:s')}. Tracking started.";
					}
				}
				else {

					$vehicle_zone_tracker[$vehicle_number] = ["entry_time" =>$row['GpsTime'] , "zone" => $entered_zone];
					
				}
			}
			else{
				if (isset($vehicle_zone_tracker[$vehicle_number])) {
					unset($vehicle_zone_tracker[$vehicle_number]);
				}
			}
			// $previousZone = $currentZone;
		}
	}
	// var_dump($data);
	// die;
	// die;
	// var_dump($response);
	return $data;



}




function get_otc_report_distance($connection,$connection_crm,$connection_tavl,$objectid, $start_time, $end_time,$vehicle_id,$dates,$FleetId,$vehicle_number){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$sub_query="";
	$params = array();
	

	// $FleetId =1233;
	
	if($FleetId==1233){


		$zoneQuery = "SELECT 
						z.Name, 
						'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
					FROM 
						[tavl2].[tavl].[Zone] z
					JOIN 
						[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
					WHERE 
						 z.ZoneId in (5033,5032,7895,7896,7943, 8434, 8433, 8432, 8431, 8430,
    8429, 8428, 8427, 8426, 8425,
    8424, 8423, 8422, 8421, 8420,
    8419, 8418, 8417, 8416, 8415,
    8414, 8413, 8412, 8411, 8410,
    8409, 8408, 8407, 8406, 8405,
    8404, 8403, 8402, 8401, 8400,
    8399, 8398, 8397, 8396, 8395,
    8394, 8393, 8392, 8391, 8390,
    8389, 8388, 8387, 8386, 8385,
    8384, 8383, 8382, 8381, 8380,
    8379, 8378, 8377, 8376, 8375,
    8374, 8373, 8372, 8371, 8370,
    8369, 8368, 8367, 8366, 8365,
    8364, 8363)
					GROUP BY 
						z.Name";
	}
	else if($FleetId==1292){


		$zoneQuery = "SELECT 
			z.Name, 
			'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
		FROM 
			[tavl2].[tavl].[Zone] z
		JOIN 
			[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
		WHERE 
			z.ZoneId in (6809, 6808, 6807, 6806, 6805,6826, 6825, 6824, 6823, 6822, 6821, 6820, 6819, 6818, 6817, 6816, 6815, 6814, 6813, 6812, 6811,6958, 6957, 6956, 6955, 6954, 6953, 6952, 6951, 6950, 6949,
			6948, 6947, 6946, 6945, 6944, 6943, 6942, 6941, 6940, 6939,
			6938, 6937, 6936, 6935, 6934, 6933, 6932, 6931, 6930, 6929,
			6928, 6927, 6926, 6925, 6924, 6923, 6922, 6921, 6920, 6919,
			6918, 6917, 6916, 6915, 6914, 6913, 6912, 6911, 6910, 6909,
			6908, 6907, 6906, 6905, 6904, 6903, 6902, 6901, 6900, 6899,
			6898, 6897, 6896, 6895, 6894, 6893, 6892, 6891, 6890, 6889,
			6888, 6887, 6886, 6885, 6884, 6883, 6882, 6881, 6880, 6879,
			6878, 6877, 6876, 6875, 6874, 6873, 6872, 6871, 6870, 6869,
			6868, 6867, 6866, 6865, 6864, 6863, 6862, 6861, 6860, 6859,
			6858, 6857, 6856, 6855, 6854, 6853, 6852, 6851, 6850, 6849,
			6848, 6847, 6846, 6845, 6844, 6843, 6842, 6841, 6840, 6839,
			6838, 6837, 6836, 6835, 6834, 6833, 6832, 6831, 6830, 6829,
			6828)
		GROUP BY 
			z.Name";
	}
	else{
		$zoneQuery = "SELECT 
			z.Name, 
				'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
			FROM 
				[tavl2].[tavl].[Zone] z
			JOIN 
				[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
			WHERE 
				z.ZoneId in ( 5753, 5752, 5751, 5750, 5749, 5748, 5747, 5746, 5745, 5744,
					5743, 5742, 5741, 5740, 5739, 5738, 5737, 5736, 5735, 5734)
			GROUP BY 
				z.Name";

		// echo $zoneQuery;
		// die;
	}

	// $manualPolygon = [
	// 	[73.4550613720289, 30.7471298961057],
	// 	[73.461199566896, 30.7471114546934],
	// 	[73.4612631618096, 30.7416683216588],
	// 	[73.4549760908329, 30.7418158280482],
	// ];

	// echo $zoneQuery;
	// 	die;
	
	
	$stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
	$zones = [];
	while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
		$zoneName = $row['Name'];
		$polygonPoints = json_decode($row['PolygonList'], true); // Convert to array
		$zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
	}

	// var_dump($zones);
	// die;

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
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$response=array();



	if($stmt && sqlsrv_execute($stmt))
	{
		$previousZone = null;
		$entryTime = null;
		$entryDate = null;
		$vehicleData = [];
		$data=array();
		$vehicle_zone_tracker = []; 
		$entered_zone_OTC = null;
		$OTC_gpstime = null;
		$OTC_lat = -1;
		$OTC_lon = -1;
		$entered_zone_dumpsites = null;
		$dumpsites = False;
		$dumpsites_gpstime = null;
		$total_summ = 0;
		$lat = -1.0;
		$lon = -1.0;
		$mile = array();
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			// Only consider points where Speed = 0 and Ignition = 0
			// if ($row['Speed'] != 0) {
			// 	continue; // Skip records where vehicle is moving or ignition is on
			// }
		
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
			$gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
			$gpsDate = $row['GpsTime']->format('Y-m-d'); // Extract date only

			if($entered_zone_OTC && $dumpsites){

				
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
								$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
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
								$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
								
							}
							$lat = $row['Y'];
							$lon = $row['X'];
							
						}
					}		

				}
			
			
			}
		
		
		
		
			// Determine the current zone
			foreach ($zones as $zone) {
				if (strpos($zone['name'], 'OTC') !== false) {
					
					if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
						$entered_zone_OTC = $zone['name'];
						
						break;
					} else {
						
						if ($entered_zone_OTC && $dumpsites ==False) {
							if ($row['Speed'] > 0 && $row['Ignition'] == 1) {
								$OTC_gpstime = $row['GpsTime']->format('Y-m-d H:i:s');
								$dumpsites = True;
								$OTC_lat = $row['Y'];
								$OTC_lon = $row['X'];
							}
						}
					}
				} else {

					if ($entered_zone_OTC && $dumpsites) {
						
						if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
							$entered_zone_dumpsites = $zone['name'];
							$dumpsites_gpstime = $row['GpsTime']->format('Y-m-d H:i:s');
							$dumpsites = FALSE;
							
							
							// Only add if this pair hasn't been added yet
						
							array_push($data, [
								$entered_zone_OTC,
								$OTC_lat.",".$OTC_lon,
								$OTC_gpstime,
								$entered_zone_dumpsites,
								$row['Y'].",".$row['X'],
								$dumpsites_gpstime,

								round($total_summ,2)
							]);

							

							$total_summ = 0;
							$mile = array();
							$entered_zone_OTC = null;
							$OTC_gpstime = null;
							$entered_zone_dumpsites = null;
							$dumpsites = False;
							$dumpsites_gpstime = null;
						}
					}
				}
			}

			if ($entered_zone_OTC){
				
				if (isset($vehicle_zone_tracker[$vehicle_number])) {
					$tracked_zone = $vehicle_zone_tracker[$vehicle_number]["zone"];
					$entry_time = $vehicle_zone_tracker[$vehicle_number]["entry_time"];

					$entry_timestamp = $entry_time->getTimestamp(); // Convert entry_time to a timestamp
					$current_timestamp = $row['GpsTime']->getTimestamp(); // Convert row['GpsTime'] to a timestamp

					// Check if the vehicle stayed in the zone for more than 120 seconds
					$time_in_zone = $current_timestamp - $entry_timestamp;
					if ($tracked_zone == $entered_zone_OTC) {
						if ($time_in_zone >= 0) {
							
							if (isset($vehicle_zone_tracker[$vehicle_number])) {
								unset($vehicle_zone_tracker[$vehicle_number]);
							}
						}else{
							$entered_zone_OTC = null;
						}
					}
					else {
						// First-time entry
						$vehicle_zone_tracker[$vehicle_number] = ["entry_time" => $row['GpsTime'], "zone" => $entered_zone_OTC];
						// echo "Vehicle {$vehicle_number} entered {$entered_zone} at {$timestamp->format('Y-m-d H:i:s')}. Tracking started.";
					}
				}
				else {

					$vehicle_zone_tracker[$vehicle_number] = ["entry_time" =>$row['GpsTime'] , "zone" => $entered_zone_OTC];
					
				}
			}
			else{
				if (isset($vehicle_zone_tracker[$vehicle_number])) {
					unset($vehicle_zone_tracker[$vehicle_number]);
				}
			}
			// $previousZone = $currentZone;
		}
	}
	// var_dump($data);
	// die;
	// die;
	// var_dump($response);
	return $data;



}


function get_otc_report($connection, $connection_crm, $connection_tavl, $objectid, $start_time, $end_time, $vehicle_id, $dates,$FleetId) {
    $s = explode(" ", $start_time);
    $e = explode(" ", $end_time);
    $inside_fence_list = array();
    $count = count($dates);
    $sub_query = "";
    $params = array();
	if($FleetId==1233){


		$zoneQuery = "SELECT 
						z.Name, 
						'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
					FROM 
						[tavl2].[tavl].[Zone] z
					JOIN 
						[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
					WHERE 
						 z.ZoneId in (5033,5032,7895,7896,7943, 8434, 8433, 8432, 8431, 8430,
    8429, 8428, 8427, 8426, 8425,
    8424, 8423, 8422, 8421, 8420,
    8419, 8418, 8417, 8416, 8415,
    8414, 8413, 8412, 8411, 8410,
    8409, 8408, 8407, 8406, 8405,
    8404, 8403, 8402, 8401, 8400,
    8399, 8398, 8397, 8396, 8395,
    8394, 8393, 8392, 8391, 8390,
    8389, 8388, 8387, 8386, 8385,
    8384, 8383, 8382, 8381, 8380,
    8379, 8378, 8377, 8376, 8375,
    8374, 8373, 8372, 8371, 8370,
    8369, 8368, 8367, 8366, 8365,
    8364, 8363)
					GROUP BY 
						z.Name";
	}
	else{
		$zoneQuery = "SELECT 
			z.Name, 
				'[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList
			FROM 
				[tavl2].[tavl].[Zone] z
			JOIN 
				[tavl2].[tavl].PolygonZone pz ON pz.ZoneId = z.ZoneId
			WHERE 
				z.ZoneId in ( 5753, 5752, 5751, 5750, 5749, 5748, 5747, 5746, 5745, 5744,
		5743, 5742, 5741, 5740, 5739, 5738, 5737, 5736, 5735, 5734)
			GROUP BY 
				z.Name";

		// echo $zoneQuery;
		// die;
	}
    
    $stmt1 = sqlsrv_query($connection_tavl, $zoneQuery);
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zones[] = ['name' => $row['Name'], 'polygon' => json_decode($row['PolygonList'], true)];
    }

	// var_dump($zones);
	// die;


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
    
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    $response = [];
    if ($stmt && sqlsrv_execute($stmt)) {
        $previousZone = null;
        $entryTime = null;
        $entryDate = null;
        $gpsDateTime = null;
        $insideZone = false; 
        $currentEntry = []; // Track individual entry

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            if ($row['Speed'] != 0 || $row['Ignition'] != 0) continue;

            $vehicleCoords = [(float)$row['X'], (float)$row['Y']];
            $gpsDateTime = $row['GpsTime']->format('Y-m-d H:i:s');
            $gpsDate = $row['GpsTime']->format('Y-m-d');

            $currentZone = null;
            foreach ($zones as $zone) {
                if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
                    $currentZone = $zone['name'];
                    break;
                }
            }
			$lat_long = implode(", ", $vehicleCoords);
            // If the vehicle enters a new zone or re-enters the same zone
            if ($currentZone !== $previousZone) {
                if ($previousZone !== null && $entryTime !== null) {
                    // Store previous zone data
                    $exitTime = strtotime($gpsDateTime);
                    $durationSeconds = $exitTime - $entryTime;

                    if ($durationSeconds > 0) {
                        $response[$entryDate][$previousZone][] = [
                            'gps_time' => date('Y-m-d H:i:s', $entryTime),
                            'exit_time' => $gpsDateTime,
                            'duration' => $durationSeconds,
                            'alert' => $lat_long
                        ];
                    }
                }

                // New entry setup
                if ($currentZone !== null) {
                    $entryTime = strtotime($gpsDateTime);
                    $entryDate = $gpsDate;
                    $currentEntry = [
                        ['gps_time' => $gpsDateTime, 'lat' => $vehicleCoords[1], 'long' => $vehicleCoords[0]]
                    ];
                    $insideZone = true;
                } else {
                    $entryTime = null;
                }
            } else if ($insideZone) {
                // Add movement inside the zone
                $currentEntry[] = [
                    'gps_time' => $gpsDateTime,
                    'lat' => $vehicleCoords[1],
                    'long' => $vehicleCoords[0]
                ];
            }

            // Handle exit scenario
            if ($insideZone && $currentZone === null) {
                $exitTime = strtotime($gpsDateTime);
                $durationSeconds = $exitTime - $entryTime;

                if ($durationSeconds > 0) {
                    $response[$entryDate][$previousZone][] = [
                        'gps_time' => date('Y-m-d H:i:s', $entryTime),
                        'exit_time' => $gpsDateTime,
                        'duration' => $durationSeconds,
                        'alert' => $lat_long
                    ];
                }
                $insideZone = false;
                $currentEntry = [];
            }

            $previousZone = $currentZone;
        }

        // Final check if vehicle never exited at the end
        if ($previousZone !== null && $entryTime !== null && isset($gpsDateTime)) {
            $exitTime = strtotime($gpsDateTime);
            $durationSeconds = $exitTime - $entryTime;

            if ($durationSeconds > 0) {
                $response[$entryDate][$previousZone][] = [
                    'gps_time' => date('Y-m-d H:i:s', $entryTime),
                    'exit_time' => $gpsDateTime,
                    'duration' => $durationSeconds,
                    'alert' => $lat_long
                ];
            }
        }
    }

	// var_dump($response);
	// die;

    return $response;
}


// function get_daywise_mileage_trip_bulk($connection, $vehicle_ids, $start_time, $end_time, $dates)
// {
//     global $fuel_prices, $fuel_avg_array;

//     $data = [];
//     $mile = [];
//     $params = [];

//     // IN placeholders
//     $in_placeholders = implode(",", array_fill(0, count($vehicle_ids), "?"));

//     // Build query
//     $sub_query = "";
//     $count = count($dates);

// 	$okr_list = [
// 		"OKR-FL-01",
// 		"OKR-FL-04",
// 		"OKR-FL-05",
// 		"OKR-FL-06",
// 		"OKR-FL-11",
// 		"OKR-FL-10",
// 		"OKR-FL-03",
// 		"OKR-FL-02",
// 		"OKR-FL-12",
// 		"OKR-FL-13",
// 		"OKR-TL-02",
// 		"OKR-TL-01",
// 		"OKR-TL-06",
// 		"OKR-TL-05",
// 		"OKR-TL-08",
// 		"OKR-TL-04",
// 		"OKR-TL-03",
// 		"OKR-TL-07",
// 		"OKR-DC-01",
// 		"OKR-DC-02"
// 	];

//     for ($i = 0; $i < $count; $i++) {
//         $d1 = explode("-", $dates[$i]);
//         $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

//         if ($i == 0) {
//             if ($count == 1) {
//                 $sub_query = "SELECT V_Id, GpsTime, Y, X, Speed,Ignition
//                               FROM [Tracking].[dbo].[$tdate] WITH(nolock)
//                               WHERE V_Id IN ($in_placeholders) AND GpsTime >= ? AND GpsTime <= ?
//                               ORDER BY V_Id, GpsTime ASC";
//                 $params = array_merge($params, $vehicle_ids, [$start_time, $end_time]);
//             } else {
//                 $sub_query = "SELECT V_Id, GpsTime, Y, X, Speed,Ignition
//                               FROM [Tracking].[dbo].[$tdate] WITH(nolock)
//                               WHERE V_Id IN ($in_placeholders) AND GpsTime >= ? UNION";
//                 $params = array_merge($params, $vehicle_ids, [$start_time]);
//             }
//         } elseif ($i == $count - 1) {
//             $sub_query .= " SELECT V_Id, GpsTime, Y, X, Speed,Ignition
//                             FROM [Tracking].[dbo].[$tdate] WITH(nolock)
//                             WHERE V_Id IN ($in_placeholders) AND GpsTime <= ?
//                             ORDER BY V_Id, GpsTime ASC";
//             $params = array_merge($params, $vehicle_ids, [$end_time]);
//         } else {
//             $sub_query .= " SELECT V_Id, GpsTime, Y, X, Speed,Ignition
//                             FROM [Tracking].[dbo].[$tdate] WITH(nolock)
//                             WHERE V_Id IN ($in_placeholders) UNION";
//             $params = array_merge($params, $vehicle_ids);
//         }
//     }

//     // Prepare and execute
//     $stmt = sqlsrv_prepare($connection, $sub_query, $params);

//     if ($stmt && sqlsrv_execute($stmt)) {
//         // Keep last position per vehicle
//         $lastLat = [];
//         $lastLon = [];
//         $total_summ = [];
// 		$working_seconds = 0;
// 		$previous_time = null;

//         while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
//             $vid = $row['V_Id'];
//             $dateKey = $row['GpsTime']->format('d/m/Y');
// 			$gps_time = strtotime($dateKey);

//             if (!isset($mile[$vid][$dateKey])) {
//                 $mile[$vid][$dateKey] = 0.0;
//             }
//             if (!isset($total_summ[$vid])) {
//                 $total_summ[$vid] = 0.0;
//             }

//             if ($row['Speed'] > 0) {
//                 if (!isset($lastLat[$vid]) || !isset($lastLon[$vid])) {
//                     $lastLat[$vid] = $row['Y'];
//                     $lastLon[$vid] = $row['X'];
//                 } else {
//                     $dist = getDistance($lastLat[$vid], $lastLon[$vid], $row['Y'], $row['X']);
//                     $mile[$vid][$dateKey] += $dist;
//                     $total_summ[$vid] += $dist;
//                     $lastLat[$vid] = $row['Y'];
//                     $lastLon[$vid] = $row['X'];
//                 }
//             }

// 			if ($row['Ignition']) {
// 				if ($previous_time !== null) {
// 					$diff = $gps_time - $previous_time;
// 					$working_seconds += $diff;
// 				}
// 				$previous_time = $gps_time;
// 			} else {
// 				$previous_time = null;
// 			}
//         }

// 		$working_hours = $working_seconds / 3600;
//         // Build fuel/cost data per vehicle
//         foreach ($total_summ as $vid => $sum) {
//             if ($fuel_avg_array['petrol'] != 0) {
//                 $data[$vid] = [
//                     round($sum, 2),
//                     round($sum / $fuel_avg_array['petrol'], 2),
//                     round(($sum / $fuel_avg_array['petrol']) * $fuel_prices['petrol'], 2)
//                 ];
//             } elseif ($fuel_avg_array['diesel'] != 0) {
//                 $data[$vid] = [
//                     round($sum, 2),
//                     round($sum / $fuel_avg_array['diesel'], 2),
//                     round(($sum / $fuel_avg_array['diesel']) * $fuel_prices['diesel'], 2)
//                 ];
//             } elseif ($fuel_avg_array['cng'] != 0) {
//                 $data[$vid] = [
//                     round($sum, 2),
//                     round($sum / $fuel_avg_array['cng'], 2),
//                     round(($sum / $fuel_avg_array['cng']) * $fuel_prices['cng'], 2)
//                 ];
//             } else {
//                 $data[$vid] = [round($sum, 2), "0", "0"];
//             }
// 		$data[$vid]['working_hours'][] = $working_hours;

//         }
//     }

// 	// echo json_encode($data);
// 	// die;
//     return $data;
// }
function get_daywise_mileage_trip_archive($connection, $vehicle_ids, $start_time, $end_time, $dates,$reg){
	global $fuel_prices, $fuel_avg_array;
	$in_placeholders = implode(",", array_fill(0, count($vehicle_ids), "?"));
	$query = "SELECT [id]
      ,[v_id]
      ,[Mileage]
      ,[IgOnTime] 
      ,[date]
	FROM [Tracking].[dbo].[SuthraPunjabDistance]  with (NOLOCK)
	where [v_id] IN ($in_placeholders)  and date = ?";


	// echo $query;
	// die;

	$data = [];
	$mile = [];
	$params = [];

	$params = array_merge($params, $vehicle_ids, [$start_time]);
	$stmt = sqlsrv_prepare($connection, $query, $params);

	if (!$stmt) {
		die("SQL prepare failed: " . print_r(sqlsrv_errors(), true));
	}
	if (!sqlsrv_execute($stmt)) {
		die("SQL exec failed: " . print_r(sqlsrv_errors(), true));
	}

	if ($stmt && sqlsrv_execute($stmt)) {
		$total_mileage = [];
		$ig_on_time= [];
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			$total_mileage[$row['v_id']] = $row['Mileage'];
			$totalMinutes = (int) $row['IgOnTime'];
			// Convert minutes to seconds
			$totalSeconds = $totalMinutes * 60;

			$hours   = floor($totalSeconds / 3600);
			$minutes = floor(($totalSeconds % 3600) / 60);
			$secs    = $totalSeconds % 60;
			$ig_on_time[$row['v_id']]['working_hours'] = sprintf("%02d:%02d:%02d", $hours, $minutes, $secs);
			
			$data[$row['v_id']] = [
				round($row['Mileage'], 2),
				$ig_on_time[$row['v_id']]['working_hours']
			];
		}
	}

	// var_dump($data);
	// die;
    return $data;

}
function get_daywise_mileage_trip_bulk($connection, $vehicle_ids, $start_time, $end_time, $dates,$reg)
{	
    global $fuel_prices, $fuel_avg_array;
	// echo 'a1';
	// die;
    $data = [];
    $mile = [];
    $params = [];

	$okr_list = [
		"OKR-FL-01",
		"OKR-FL-04",
		"OKR-FL-05",
		"OKR-FL-06",
		"OKR-FL-11",
		"OKR-FL-10",
		"OKR-FL-03",
		"OKR-FL-02",
		"OKR-FL-12",
		"OKR-FL-13",
		"OKR-TL-02",
		"OKR-TL-01",
		"OKR-TL-06",
		"OKR-TL-05",
		"OKR-TL-08",
		"OKR-TL-04",
		"OKR-TL-03",
		"OKR-TL-07",
		"OKR-DC-01",
		"OKR-DC-02"
	];
    // IN placeholders
    $in_placeholders = implode(",", array_fill(0, count($vehicle_ids), "?"));

    // Build query
    $sub_query = "";
    $count = count($dates);

    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

        if ($i == 0) {
            if ($count == 1) {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Speed,Ignition
                              FROM [dbo].[$tdate] WITH(nolock)
                              WHERE V_Id IN ($in_placeholders) AND GpsTime >= ? AND GpsTime <= ?
                              ORDER BY V_Id, GpsTime ASC";
                $params = array_merge($params, $vehicle_ids, [$start_time, $end_time]);
            } else {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Speed,Ignition
                              FROM [dbo].[$tdate] WITH(nolock)
                              WHERE V_Id IN ($in_placeholders) AND GpsTime >= ? UNION";
                $params = array_merge($params, $vehicle_ids, [$start_time]);
            }
        } elseif ($i == $count - 1) {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Speed,Ignition
                            FROM [dbo].[$tdate] WITH(nolock)
                            WHERE V_Id IN ($in_placeholders) AND GpsTime <= ?
                            ORDER BY V_Id, GpsTime ASC";
            $params = array_merge($params, $vehicle_ids, [$end_time]);
        } else {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Speed,Ignition
                            FROM [dbo].[$tdate] WITH(nolock)
                            WHERE V_Id IN ($in_placeholders) UNION";
            $params = array_merge($params, $vehicle_ids);
        }
    }

    // Prepare and execute
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);

	if (!$stmt) {
		die("SQL prepare failed: " . print_r(sqlsrv_errors(), true));
	}
	if (!sqlsrv_execute($stmt)) {
		die("SQL exec failed: " . print_r(sqlsrv_errors(), true));
	}

    if ($stmt && sqlsrv_execute($stmt)) {
        // Keep last position per vehicle
        $lastLat = [];
        $lastLon = [];
        $total_summ = [];
		$working_seconds = [];
		$previous_time   = [];
		$working_hours   = [];
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            
			$vid = $row['V_Id'];
            $dateKey = $row['GpsTime']->format('d/m/Y');
			$gps_time = strtotime($row['GpsTime']->format('Y-m-d H:i:s'));

            if (!isset($mile[$vid][$dateKey])) {
                $mile[$vid][$dateKey] = 0.0;
            }
            if (!isset($total_summ[$vid])) {
                $total_summ[$vid] = 0.0;
            }
			if (in_array($reg[$vid][0], $okr_list)) {
				if ($row['Speed'] > 0) {
					if (!isset($lastLat[$vid]) || !isset($lastLon[$vid])) {
						$lastLat[$vid] = $row['Y'];
						$lastLon[$vid] = $row['X'];
					} else {
						$dist = getDistance($lastLat[$vid], $lastLon[$vid], $row['Y'], $row['X']);
						$mile[$vid][$dateKey] += $dist;
						$total_summ[$vid] += $dist;
						$lastLat[$vid] = $row['Y'];
						$lastLon[$vid] = $row['X'];
					}
				}
			}
			else{
				if ($row['Ignition'] == 1) {
					if (!isset($lastLat[$vid]) || !isset($lastLon[$vid])) {
						$lastLat[$vid] = $row['Y'];
						$lastLon[$vid] = $row['X'];
					} else {
						$dist = getDistance($lastLat[$vid], $lastLon[$vid], $row['Y'], $row['X']);
						$mile[$vid][$dateKey] += $dist;
						$total_summ[$vid] += $dist;
						$lastLat[$vid] = $row['Y'];
						$lastLon[$vid] = $row['X'];
					}
				}
			}
			
			 if (!isset($working_seconds[$vid])) {
				$working_seconds[$vid] = 0;
				$previous_time[$vid] = null;
			}

			if (!in_array($reg[$vid][0], $okr_list)) {
				if ($row['Ignition']) {
					if ($previous_time[$vid] !== null) {
						$diff = $gps_time - $previous_time[$vid];
						$working_seconds[$vid] += $diff;
					}
					$previous_time[$vid] = $gps_time;
				} else {
					$previous_time[$vid] = null;
				}
			}else{
				$working_seconds[$vid] = 1440 * 60;
			} 

			$seconds = $working_seconds[$vid];

			$hours = floor($seconds / 3600);
			$minutes = floor(($seconds % 3600) / 60);
			$secs = $seconds % 60;

			$working_hours[$vid]['working_hours'] = sprintf("%02d:%02d:%02d", $hours, $minutes, $secs);
			$data[$vid] = [
				round($total_summ[$vid], 2),
				$working_hours[$vid]['working_hours']
			];
			
			// echo json_encode($data);
			// die;
			// $working_hours[$vid]['working_hours'] = gmdate("H:i:s",$working_seconds[$vid]);
		}

        // Build fuel/cost data per vehicle
        // foreach ($total_summ as $vid => $sum) {
        //     if ($fuel_avg_array['petrol'] != 0) {
        //         $data[$vid] = [
        //             round($sum, 2),
        //             round($sum / $fuel_avg_array['petrol'], 2),
        //             round(($sum / $fuel_avg_array['petrol']) * $fuel_prices['petrol'], 2),
		// 			$working_hours[$vid]['working_hours']
        //         ];
        //     } elseif ($fuel_avg_array['diesel'] != 0) {
        //         $data[$vid] = [
        //             round($sum, 2),
        //             round($sum / $fuel_avg_array['diesel'], 2),
        //             round(($sum / $fuel_avg_array['diesel']) * $fuel_prices['diesel'], 2),
		// 			$working_hours[$vid]['working_hours']

        //         ];
        //     } elseif ($fuel_avg_array['cng'] != 0) {
        //         $data[$vid] = [
        //             round($sum, 2),
        //             round($sum / $fuel_avg_array['cng'], 2),
        //             round(($sum / $fuel_avg_array['cng']) * $fuel_prices['cng'], 2),
		// 			$working_hours[$vid]['working_hours']
        //         ];
        //     } else {
        //         $data[$vid] = [round($sum, 2), "0", "0",$working_hours[$vid]['working_hours']];
        //     }
		

        // }
    }

	// echo json_encode($data);
	// die;
    return $data;
}

// function isPointInPolygonSC($point, $polygon) {
//     $x = $point[0];
//     $y = $point[1];
//     $inside = false;
//     $numPoints = count($polygon);

//     for ($i = 0, $j = $numPoints - 1; $i < $numPoints; $j = $i++) {
//         $xi = $polygon[$i][0];
//         $yi = $polygon[$i][1];
//         $xj = $polygon[$j][0];
//         $yj = $polygon[$j][1];

//         $intersect = (($yi > $y) != ($yj > $y)) &&
//                      ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
//         if ($intersect) {
//             $inside = !$inside;
//         }
//     }
//     return $inside;
// }


function isPointInPolygonSC($point, $polygon) {
    $x = $point[0];
    $y = $point[1];
    $inside = false;
    $numPoints = count($polygon);

    for ($i = 0, $j = $numPoints - 1; $i < $numPoints; $j = $i++) {
        $xi = $polygon[$i][0];
        $yi = $polygon[$i][1];
        $xj = $polygon[$j][0];
        $yj = $polygon[$j][1];

        // Check if point is exactly on a boundary (fix for edge cases)
        if (($x == $xi && $y == $yi) || ($x == $xj && $y == $yj)) {
            return true;
        }

        // Improved intersection calculation to avoid precision issues
        if ((($yi > $y) != ($yj > $y)) &&
            ($x < ($xj - $xi) * ($y - $yi) / max(($yj - $yi), 0.0000001) + $xi)) {
            $inside = !$inside;
        }
    }

    return $inside;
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
        return $row['Calibration'];
    }   
    else   
    {  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
    }  
}



function login($connection,$id,$pwd)
{
    $tsql = "EXEC validate_login ?, ?;";  

    /* Execute the query. */  

   	$params = array($id,$pwd);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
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


$inside_fence_list=array();
$outside_fence_list=array();
$fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];
$fences = array();


function filter($data)
{
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}


function get_vehicle_id($connection,$object_id){
	$query = 'SELECT VEHICLES.V_ID  FROM CUSTOMER INNER JOIN INSTALLATION ON CUSTOMER.CUST_ID = INSTALLATION.CUST_ID INNER JOIN VEHICLES ON INSTALLATION.V_ID = VEHICLES.V_ID JOIN SECURITYS ON VEHICLES.V_ID = SECURITYS.VEH_ID WHERE  VEHICLES.OBJECTID =?';
	// echo $query;
	// die;
	$params = array($object_id);

	$stmt = sqlsrv_prepare($connection, $query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
		$row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
		return $row[0]; 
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


function getInstallationReport($connection,$st,$et)
{
	$data = array();
	$tsql = "SELECT PD.DEVICE_ID,P.P_NAME AS Segment , CORP.CORP_NAME AS InsComp ,BR.BRANCH_NAME AS Branch,BNK.B_NAME AS Bank,A.VEH_REG AS Reg,MK.MK_NAME AS Make,M.M_NAME AS Model,I.PO_NO AS PO_No, I.REF_NO AS RefNo,
	A.ENGINE AS Eng, A.CHASIS AS Chs, I.INT_SITE AS Showroom,VC.DOC AS Completion,I.PAY_DUE AS Schedule, CT.NAME AS Name ,
	CT.CNIC AS Cnic, CTY.C_NAME AS City FROM   
	dbo.INSTALLATION AS I 
	INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
	INNER JOIN dbo.MAKE MK ON A.MK_ID = MK.MK_ID 
	INNER JOIN dbo.MODEL M ON A.M_ID = M.M_ID 
	INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID
	LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
	INNER JOIN dbo.PRODUCT P ON I.P_ID =P.P_ID 
	INNER JOIN dbo.CUSTOMER_TEMP CT ON I.CUST_ID = CT.CUST_TEMP_ID 
	INNER JOIN dbo.CITY CTY ON CT.C_ID = CTY.C_ID 
	LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
	LEFT JOIN dbo.CORP_BRANCHES CORP_B ON I.CORP_BRANCH_ID = CORP_B.CORP_BRANCH_ID 
	LEFT JOIN dbo.BRANCHES BR ON CORP_B.BRANCH_ID = BR.BRANCH_ID 
	LEFT JOIN dbo.BANK BNK ON A.BANK_ID = BNK.B_ID 

	WHERE I.PAY_DUE >= ? AND I.PAY_DUE <= ?
	UNION

	SELECT PD.DEVICE_ID,P.P_NAME AS Segment , CORP.CORP_NAME AS InsComp ,BR.BRANCH_NAME AS Branch,BNK.B_NAME AS Bank,A.VEH_REG AS Reg,MK.MK_NAME AS Make,M.M_NAME AS Model,I.PO_NO AS PO_No, I.REF_NO AS RefNo,
	A.ENGINE AS Eng, A.CHASIS AS Chs, I.INT_SITE AS Showroom,VC.DOC AS Completion,I.PAY_DUE AS Schedule, C.FNAME AS Name ,
	C.CNIC AS Cnic, CTY.C_NAME AS City FROM   
	dbo.INSTALLATION AS I 
	INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
	INNER JOIN dbo.MAKE MK ON A.MK_ID = MK.MK_ID 
	INNER JOIN dbo.MODEL M ON A.M_ID = M.M_ID 
	INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID
	LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
	INNER JOIN dbo.PRODUCT P ON I.P_ID =P.P_ID 
	INNER JOIN dbo.CUSTOMER C ON I.CUST_ID = C.CUST_ID 
	INNER JOIN dbo.CITY CTY ON C.C_ID = CTY.C_ID 
	LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
	LEFT JOIN dbo.CORP_BRANCHES CORP_B ON I.CORP_BRANCH_ID = CORP_B.CORP_BRANCH_ID 
	LEFT JOIN dbo.BRANCHES BR ON CORP_B.BRANCH_ID = BR.BRANCH_ID 
	LEFT JOIN dbo.BANK BNK ON A.BANK_ID = BNK.B_ID 

	WHERE I.PAY_DUE >= ? AND I.PAY_DUE <= ?

	order by I.PAY_DUE DESC ";

	$params = array($st,$et,$st,$et);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
		$idx = 1;
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			
			
			if ($row['Completion'] == NULL || $row['DEVICE_ID'] == NULL)
				$status = "Pending";
			else
				$status = "Done";

			if ($row['Schedule'] != NULL)
				$schedule = $row['Schedule']->format('d/m/Y H:i:s A');
			else 
				$schedule = '';
			
			if ($row['Completion'] != NULL)
				$completion = $row['Completion']->format('d/m/Y H:i:s A');
			else 
				$completion = '';
			array_push($data, [$idx,$row['Name'],$row['InsComp'],$row['Branch'],$row['Bank'],$row['Segment'],$row['Reg'],$row['RefNo'],$row['PO_No'],$row['Eng'],$row['Chs'],$row['Cnic'],$row['Make'],$row['Model'],$row['Showroom'],$row['City'],$schedule,$completion,$status]);
			$idx += 1;
		}  
		return $data;
	}
}
// agri things
// function get_agri_report($connection,$connection_crm,$objectid, $start_time, $end_time,$vehicle_id,$dates,$zones,$zoneid){
// 	$s = explode(" ",$start_time);
								
// 	$e = explode(" ",$end_time);
// 	$inside_fence_list  = array();
// 	$count = count($dates);
// 	$sub_query="";
// 	$params = array();
	

// 	$entered_fences_list = array();


// 	for ($i=0;$i<$count;$i++){
// 		if ($i==0){
// 			if($count==1){

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
// 				array_push( $params,$end_time);
// 			}
// 			else{

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
				
// 			}

// 		}
// 		else if ($i==$count-1){
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

// 			array_push( $params,$vehicle_id);
// 			array_push( $params,$end_time);
// 		}
// 		else{
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
// 			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
// 			array_push( $params,$vehicle_id);
			

// 		}

// 	}
// 	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
// 	$response=array();
// 	$response['W.H ( 6:00 AM 08:00 PM )'] = 0;
// 	$response['N.H  (08:00PM-12:00PM)'] = 0;
// 	$response['L.N.H (00:01 AM 06:00 AM)'] = 0;
// 	$response['Sunday'] = 0;
// 	$response['First Ignition On Time'] = '';
// 	$response['On Time If Till  8:30 am'] = '';
// 	$response['8:30  am to 9:30 am'] = '';
// 	$response['9:30  am to 12 pm'] = '';
// 	$response['After 12 PM'] = '';
// 	$response['Last Ignition Off Time'] = '';
// 	$response['Working hours Exceeds 10 Hours'] = '';
// 	$response['Work Duration'] = '';
// 	$response['out_of_territory'] = 0;


// 	if($stmt && sqlsrv_execute($stmt))
// 	{
// 		$FirstIgnitionOnTime="";
// 		$LastIgnitionOnTime="";
// 		$lat=-1;
// 		$lon=-1;
// 		$sunlat=-1;
// 		$sunlon=-1;
// 		$object_zones = getLoadZoneObjectAgri($connection_crm,$objectid,$zoneid);
// 		$zone_status = FALSE;
// 		$serverstatus = '';
// 		while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
// 		{
// 			// zone and territory
// 			// for enter zone
// 			$servertime = new DateTime($row['GpsTime']->format('Y-m-d H:i:s'));
// 			$sunday_format = $servertime->format('l'); // 'l' returns the full day of the week, e.g., 'Sunday'
			
// 			if($FirstIgnitionOnTime==""){
// 				if($row['Ignition']==1){

					

						
					
// 						$FirstIgnitionOnTime1 =  $row['GpsTime']->format('Y-m-d H:i');
// 						$FirstIgnitionOnTime =  $row['GpsTime']->format('H:i');
// 						$response['First Ignition On Time'] = $FirstIgnitionOnTime1;
// 						// Check if the first ignition is before 08:30:00
// 						$ignitionTime = new DateTime($FirstIgnitionOnTime);
// 						$limitTime = new DateTime('08:30:00');

// 						// 
// 					$serverstatus = $sunday_format;
// 					if($sunday_format != 'Sunday'){
						
					
// 						if($ignitionTime <= $limitTime) {
// 							$response['On Time If Till  8:30 am'] = 'Y';
// 						} else {
// 							$response['On Time If Till  8:30 am'] = 'N';
// 						}

						

// 						//Check if it's between 08:30 AM and 09:30 AM
						
// 						$limitTimeEarly = new DateTime('08:30');
// 						$limitTimeLate = new DateTime('09:30');

// 						if ($ignitionTime > $limitTimeEarly && $ignitionTime <= $limitTimeLate) {
// 							$response['8:30  am to 9:30 am'] = 'Y';
// 						} else {
// 							$response['8:30  am to 9:30 am'] = 'N';
// 						}

// 						//  Between 9:30 AM and 12:00 PM
// 						$limitTimeLeaveStart = new DateTime('09:30:00');
// 						$limitTimeLeaveEnd = new DateTime('12:00:00');

// 						if ($ignitionTime >= $limitTimeLeaveStart && $ignitionTime <= $limitTimeLeaveEnd) {
// 							$response['9:30  am to 12 pm'] = 'Y';
// 						} else {
// 							$response['9:30  am to 12 pm'] = 'N';
// 						}

						


// 						// Check if it's after 12:00 PM (Absent)
// 						if ($ignitionTime > $limitTimeLeaveEnd) {
// 							$response['After 12 PM'] = 'Y';  // After 12:00 PM
// 						}
// 						else{
// 							$response['After 12 PM'] = 'N';  // 
// 						}
// 					}
					
// 				}
				
// 			}
// 			else{
// 				if($row['Ignition']==1){
// 					$LastIgnitionOnTime = "";
// 				}
// 			}
// 			if($FirstIgnitionOnTime!=""){
// 				if($LastIgnitionOnTime==""){
// 					if($row['Ignition']==0){
					   
// 						$LastIgnitionOnTime =  $row['GpsTime']->format('Y-m-d H:i');
// 						$response['Last Ignition Off Time'] = $LastIgnitionOnTime;
	
// 					}
					
// 				}
// 			}
			

// 			$servertime = new DateTime($row['GpsTime']->format('Y-m-d H:i:s'));
		
// 			// echo $sunday_format;
// 			// die;
// 			if ($sunday_format == 'Sunday'){
// 				if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
// 					if($row['Speed'] > 0){
// 						if ($sunlat < 0.0 && $sunlon < 0.0) //first packet
// 						{
// 							$sunlat = $row['Y'];
// 							$sunlon = $row['X'];
// 						}
// 						else{
// 							if ($row['Ignition'] == 1){
// 								$response['Sunday'] += getDistance($sunlat,$sunlon,$row['Y'], $row['X']);
// 							}

// 							$sunlat = $row['Y'];
// 							$sunlon = $row['X'];
// 						}
// 					}
// 				}

// 			}
// 			else{
// 				if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
				
// 					if($zoneid!=0){
	
// 						$result_inside = array();
// 						$result_outside = array();
// 						$exited_fences = array();
// 						$entered_fences = array();
	
// 						foreach ($zones as $zoneid => $zone) {
// 							if (array_key_exists($objectid, $object_zones)) {
// 								if (in_array($zone['name'], $object_zones[$objectid])) {
// 									if (isPointInPolygon($zone['bounds'],(float)$row['X'],(float)$row['Y'])) {
// 										$result_inside[] = strval($zoneid);
	
// 									}
// 									else{
// 										$result_outside[] = strval($zoneid);
// 									}
									
// 								}
// 							}
// 						}//CHECK THIS 
	
// 						if (count($result_outside) > 0) {
// 							foreach ($inside_fence_list as $f) {
// 								if (in_array($f, $result_outside)) {
// 									$exited_fences[] = $f;
// 								}
// 							}
// 						}
					
// 						if (count($result_inside) > 0) {
// 							foreach ($result_inside as $ri) {
// 								if (!in_array($ri, $inside_fence_list)) {
// 									$entered_fences[] = $ri;
// 								}
// 							}
// 						}
					
// 						$inside_fence_list = $result_inside;
	
// 						foreach ($exited_fences as $exited_fence) {
// 							if ($exited_fence !== null) {
// 								$zone_status = true;
// 								break;
								
							
// 							}
// 						}
// 						foreach ($entered_fences as $entered_fence) {
// 							if ($entered_fence !== null) {
// 								// Uncomment the line below to print the exited fence name
// 								// echo "Entered Fence: " . $zones[strval($exited_fence)]['name'];
// 								// echo "entered_fence \n";
// 								// echo $row['GpsTime']->format('Y-m-d H:i:s').'\n';
// 								$zone_status = false;
// 								break;
// 								// array_push( $entered_fences_list,$row['GpsTime']->format('Y-m-d H:i:s'));
// 								// break;
								
	
								
// 							}
// 						}
	
						
	
// 						// echo $zone_status;
// 						if($zone_status){
// 							if($row['Speed'] > 0){
// 								if ($lat < 0.0 && $lon < 0.0) //first packet
// 								{
// 									$outlat = $row['Y'];
// 									$outlon = $row['X'];
// 								}
// 								else{
// 									if ($row['Ignition'] == 1){
// 										$response['out_of_territory'] += getDistance($lat,$lon,$row['Y'], $row['X']);
// 									}
	
									
// 								}
// 							}
	
// 						}
// 						$outlat = $row['Y'];
// 						$outlon = $row['X'];
// 					}
// 				}
// 			}
			
			
// 			if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
// 				if($row['Speed'] > 0){
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$response['W.H ( 6:00 AM 08:00 PM )'] += getDistance($lat,$lon,$row['Y'], $row['X']);
// 						}

// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 				}
// 			}
// 			else if ($servertime->format('H:i') > '20:00' and  $servertime->format('H:i') <= '23:59') {
// 				if($row['Speed'] > 0){
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$response['N.H  (08:00PM-12:00PM)'] += getDistance($lat,$lon,$row['Y'], $row['X']);
// 						}

// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 				}
// 			}
// 			else if ($servertime->format('H:i') >= '00:00' and  $servertime->format('H:i') < '6:00') {
// 				if($row['Speed'] > 0){
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$response['L.N.H (00:01 AM 06:00 AM)'] += getDistance($lat,$lon,$row['Y'], $row['X']);
// 						}

// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 				}
// 			}


// 		}
// 		// echo $serverstatus;
// 		// die;
// 		if($serverstatus != 'Sunday'){
// 			if ($response['First Ignition On Time'] != "" && $response['Last Ignition Off Time'] != "") {
// 				// Create DateTime objects for the start and end times
// 				$startTime = new DateTime($response['First Ignition On Time']);
// 				$endTime = new DateTime($response['Last Ignition Off Time']);
				
// 				// Calculate the time difference (work duration)
// 				$workDuration = $startTime->diff($endTime);
			
// 				// Format the difference based on whether hours are present or not
// 				if ($workDuration->h > 0) {
// 					// Format as hours, minutes, and seconds
// 					$response['Work Duration'] = $workDuration->format('%H:%I');
// 				} else {
// 					// Format only as minutes and seconds if no hours are present
// 					$response['Work Duration'] = $workDuration->format('%H:%I');
// 				}
			
// 				// Calculate total hours including days (each day equals 24 hours)
// 				$totalHours = (int)$workDuration->format('%H') + ($workDuration->format('%d') * 24);
			
// 				// Check if total hours exceed 10 and set the appropriate response
// 				if ($totalHours >= 10) {
// 					$response['Working hours Exceeds 10 Hours'] = 'Y';
// 				} else {
// 					$response['Working hours Exceeds 10 Hours'] = 'N';
// 				}
// 			}
// 		}
// 	}
	
// 	return $response;



// }

function get_agri_report($connection,$connection_crm,$objectid, $start_time, $end_time,$vehicle_id,$dates,$zones,$zoneid,$holiday_found){

	$s = explode(" ",$start_time);					
	$e = explode(" ",$end_time);
	$inside_fence_list  = array();
	$count = count($dates);
	$sub_query="";
	$params = array();
	

	$entered_fences_list = array();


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
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$response=array();
	$response['W.H ( 6:00 AM 08:00 PM )'] = 0;
	$response['N.H  (08:00PM-12:00PM)'] = 0;
	$response['L.N.H (00:01 AM 06:00 AM)'] = 0;
	$response['Sunday'] = 0;
	$response['First Ignition On Time'] = '';
	$response['On Time If Till  8:30 am'] = '';
	$response['8:30  am to 9:30 am'] = '';
	$response['9:30  am to 12 pm'] = '';
	$response['After 12 PM'] = '';
	$response['Last Ignition Off Time'] = '';
	$response['Working hours Exceeds 10 Hours'] = '';
	$response['Work Duration'] = '0:0';
	$response['out_of_territory'] = 0;
	$response['holiday'] = '';


	if($stmt && sqlsrv_execute($stmt))
	{
		$FirstIgnitionOnTime="";
		$LastIgnitionOnTime="";
		$lat=-1;
		$lon=-1;
		$sunlat=-1;
		$serverstatus='';
		$sunlon=-1;
		$object_zones = getLoadZoneObjectAgri($connection_crm,$objectid,$zoneid);
		$zone_status = FALSE;
		$IsSunday = FALSE;
		
		while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{
			// zone and territory
			// for enter zone
			
			$servertime = new DateTime($row['GpsTime']->format('Y-m-d H:i:s'));
			$sunday_format = $servertime->format('l'); // 'l' returns the full day of the week, e.g., 'Sunday'
			$holiday_format = $row['GpsTime']->format('Y-m-d');
			

		
	

			if ($sunday_format == 'Sunday' or $holiday_format == $holiday_found){
				if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
					if($row['Speed'] > 0){
						if ($sunlat < 0.0 && $sunlon < 0.0) //first packet
						{
							$sunlat = $row['Y'];
							$sunlon = $row['X'];
						}
						else{
							if ($row['Ignition'] == 1){
								$response['Sunday'] += getDistance($sunlat,$sunlon,$row['Y'], $row['X']);
								
							}

							$sunlat = $row['Y'];
							$sunlon = $row['X'];
						}
					}
					$IsSunday = TRUE;
				}
			}
			else{
				$servertime = new DateTime($row['GpsTime']->format('Y-m-d H:i:s'));
				if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
					
					if($zoneid!=0){

						$result_inside = array();
						$result_outside = array();
						$exited_fences = array();
						$entered_fences = array();

						foreach ($zones as $zoneid => $zone) {
							if (array_key_exists($objectid, $object_zones)) {
								if (in_array($zone['name'], $object_zones[$objectid])) {
									if (isPointInPolygon($zone['bounds'],(float)$row['X'],(float)$row['Y'])) {
										$result_inside[] = strval($zoneid);

									}
									else{
										$result_outside[] = strval($zoneid);
									}
									
								}
							}
						}//CHECK THIS 

						if (count($result_outside) > 0) {
							foreach ($inside_fence_list as $f) {
								if (in_array($f, $result_outside)) {
									$exited_fences[] = $f;
								}
							}
						}
					
						if (count($result_inside) > 0) {
							foreach ($result_inside as $ri) {
								if (!in_array($ri, $inside_fence_list)) {
									$entered_fences[] = $ri;
								}
							}
						}
					
						$inside_fence_list = $result_inside;

						foreach ($exited_fences as $exited_fence) {
							if ($exited_fence !== null) {
								$zone_status = true;
								break;
								
							
							}
						}
						foreach ($entered_fences as $entered_fence) {
							if ($entered_fence !== null) {
								// Uncomment the line below to print the exited fence name
								// echo "Entered Fence: " . $zones[strval($exited_fence)]['name'];
								// echo "entered_fence \n";
								// echo $row['GpsTime']->format('Y-m-d H:i:s').'\n';
								$zone_status = false;
								break;
								// array_push( $entered_fences_list,$row['GpsTime']->format('Y-m-d H:i:s'));
								// break;
								

								
							}
						}

						

						// echo $zone_status;
						if($zone_status){
							if($row['Speed'] > 0){
								if ($lat < 0.0 && $lon < 0.0) //first packet
								{
									$outlat = $row['Y'];
									$outlon = $row['X'];
								}
								else{
									if ($row['Ignition'] == 1){
										$response['out_of_territory'] += getDistance($lat,$lon,$row['Y'], $row['X']);
									}

									
								}
							}

						}
						$outlat = $row['Y'];
						$outlon = $row['X'];
					}
				}
			}
			if($FirstIgnitionOnTime==""){
				if($row['Ignition']==1){
				  
					$FirstIgnitionOnTime1 =  $row['GpsTime']->format('Y-m-d H:i');
					$FirstIgnitionOnTime =  $row['GpsTime']->format('H:i');
					$response['First Ignition On Time'] = $FirstIgnitionOnTime1;
					// Check if the first ignition is before 08:30:00
					$ignitionTime = new DateTime($FirstIgnitionOnTime);
					$limitTime = new DateTime('08:30:00');
					

					if($ignitionTime <= $limitTime) {
						$response['On Time If Till  8:30 am'] = 'Y';
					} else {
						$response['On Time If Till  8:30 am'] = 'N';
					}

					

					//Check if it's between 08:30 AM and 09:30 AM
					
					$limitTimeEarly = new DateTime('08:30');
					$limitTimeLate = new DateTime('09:30');

					if ($ignitionTime > $limitTimeEarly && $ignitionTime <= $limitTimeLate) {
						$response['8:30  am to 9:30 am'] = 'Y';
					} else {
						$response['8:30  am to 9:30 am'] = 'N';
					}

					//  Between 9:30 AM and 12:00 PM
					$limitTimeLeaveStart = new DateTime('09:30:00');
					$limitTimeLeaveEnd = new DateTime('12:00:00');

					if ($ignitionTime >= $limitTimeLeaveStart && $ignitionTime <= $limitTimeLeaveEnd) {
						$response['9:30  am to 12 pm'] = 'Y';
					} else {
						$response['9:30  am to 12 pm'] = 'N';
					}

					


						// Check if it's after 12:00 PM (Absent)
					if ($ignitionTime > $limitTimeLeaveEnd) {
						$response['After 12 PM'] = 'Y';  // After 12:00 PM
					}
					else{
						$response['After 12 PM'] = 'N';  // 
					}
				
					
				}
				
			}
			else{
				if($row['Ignition']==1){
					$LastIgnitionOnTime = "";
				}
			}
			if($FirstIgnitionOnTime!=""){
				if($LastIgnitionOnTime==""){
					if($row['Ignition']==0){
					   
						$LastIgnitionOnTime =  $row['GpsTime']->format('Y-m-d H:i');
						$response['Last Ignition Off Time'] = $LastIgnitionOnTime;
	
					}
					
				}
			}
			


			
			
			if ($servertime->format('H:i') >= '06:00' and  $servertime->format('H:i') <= '20:00') {
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$response['W.H ( 6:00 AM 08:00 PM )'] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}
			}
			else if ($servertime->format('H:i') > '20:00' and  $servertime->format('H:i') <= '23:59') {
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$response['N.H  (08:00PM-12:00PM)'] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}
			}
			else if ($servertime->format('H:i') >= '00:00' and  $servertime->format('H:i') < '6:00') {
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$response['L.N.H (00:01 AM 06:00 AM)'] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}
			}
			if($IsSunday){
				$response['Working hours Exceeds 10 Hours']='';
				$response['On Time If Till  8:30 am']='';
				$response['8:30  am to 9:30 am']='';
				$response['9:30  am to 12 pm']='';
				$response['After 12 PM']='';
			}

		}
		

		
		if ($response['First Ignition On Time'] != "" && $response['Last Ignition Off Time'] != "") {
			// Create DateTime objects for the start and end times
			$startTime = new DateTime($response['First Ignition On Time']);
			$endTime = new DateTime($response['Last Ignition Off Time']);
			
			// Calculate the time difference (work duration)
			$workDuration = $startTime->diff($endTime);
		
			// Format the difference based on whether hours are present or not
			if ($workDuration->h > 0) {
				// Format as hours, minutes, and seconds
				$response['Work Duration'] = $workDuration->format('%H:%I');
			} else {
				// Format only as minutes and seconds if no hours are present
				$response['Work Duration'] = $workDuration->format('%H:%I');
			}
		
			// Calculate total hours including days (each day equals 24 hours)
			$totalHours = (int)$workDuration->format('%H') + ($workDuration->format('%d') * 24);
		
			// Check if total hours exceed 10 and set the appropriate response
			if ($totalHours >= 10) {
				$response['Working hours Exceeds 10 Hours'] = 'Y';
			} else {
				$response['Working hours Exceeds 10 Hours'] = 'N';
			}
			if($IsSunday){
				$response['Working hours Exceeds 10 Hours'] = '';
			}
		}

	
	}
	
	return $response;



}

function getzone_territory($connection,$vehicle_id){
	$zones = array();
	$zones['zone'] = '';
	$zones['territory']= '';
	$zones['username']='';
	$zones['zoneID']=0;
	$sql = "SELECT [region]
			,[territory],[username]
			FROM [ERP_Tracking].[dbo].[vehicle_region] WHERE vehID = ?";
	$params=array($vehicle_id);
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			// print_r($row);
			$zones['zone'] = $row['region'];
			$zones['territory'] = $row['territory'];
			$zones['username']=$row['username'];
			
		}  
		
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
	$sql = "select  ZoneId from [tavl2].[tavl].[Zone] where Name = ?";
	$params=array($zones['territory']);
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		$zones['zoneID'] = array();
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			// print_r($row);
			$zones['zoneID'][] = $row['ZoneId'];
			
		}  
		// return $zone;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
	return $zones;

}

function load_polygon_zones_agri($connection,$ZoneID){
	$placeholders = implode(',', array_fill(0, count($ZoneID), '?'));
	$query = "SELECT PZ.PolygonZoneId,PZ.ZoneId,PZ.[Order],PZ.X,PZ.Y,Z.Name FROM [tavl2].[tavl].[PolygonZone] PZ 
	left join [tavl2].[tavl].[Zone] Z on PZ.ZoneId=Z.ZoneId where PZ.ZoneId IN (select min(ZoneId) FROM [tavl2].[tavl].[Zone] Z where Z.Enabled = '1' and Z.Deleted = '0' and Z.ZoneGroupId IS NOT NULL and ZoneId IN ($placeholders) Group by Name)
	order by PZ.ZoneId , PZ.[Order],Z.Name;";
	$params = array_merge( $ZoneID);
	$stmt = sqlsrv_prepare($connection, $query, $params);
	$zoneid = 0;
	$zones = array();
	if($stmt && sqlsrv_execute($stmt))
	{
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
			$zone_id = (string) $row['ZoneId'];

			if ($zoneid != $zone_id) {
				$zoneid = $zone_id;
	
				$zones[$zone_id] = array();
				$zones[$zone_id]['bounds'] = array(array($row['X'], $row['Y']));
				$zones[$zone_id]['name'] = trim($row['Name']);
			} else {
				$zones[$zone_id]['bounds'][] = array($row['X'], $row['Y']);
			}
		}

		// Process bounds for each zone
		foreach ($zones as $zoneid => &$zone) {
			$bounds_str = '';
			foreach ($zone['bounds'] as $bound) {
				$bounds_str .= implode(',', $bound) . ',';
			}
			$zone['bounds'] = rtrim($bounds_str, ',');
		}
	}
	return $zones;
}
function getLoadZoneObjectAgri($connection,$object_id,$zoneid){
	$placeholders = implode(',', array_fill(0, count($zoneid), '?'));
	$query = "Select GrpO.ObjectId,Z.ZoneId,Z.Name from tavl2.tavl.Zone AS Z 
	left join tavl2.tavl.ZoneGroup AS ZG ON Z.ZoneGroupId = ZG.ZoneGroupId 
	left join tavl2.tavl.GroupObject AS GrpO ON ZG.GroupId = GrpO.GroupId 
	where Z.Deleted = 0 AND GrpO.ObjectId = ? and Z.ZoneID in ($placeholders) order by GrpO.ObjectId";
	$params = array_merge([$object_id], $zoneid);
	$stmt = sqlsrv_prepare($connection, $query, $params);
	// Processing results 
	$object_zones=array();
	if($stmt && sqlsrv_execute($stmt))
	{	
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {	
			$object_zones[$object_id] = [$row['ZoneId'],$row['Name']];
		}
	}
	return $object_zones;
}

function getInstallationInfo($connection,$query)
{
    $body ='';
    // echo "OK";die;
    // echo $query;
    $tsql = "SELECT B.B_NAME AS Bank_Name,C.FNAME AS C_Name,A.VEH_REG AS Reg,A.AGRN AS Agrn, CORP.CORP_NAME AS InsComp,I.PO_NO AS PO_No,I.REF_NO as Ref_No,I2.REF_NO as Prev_Ref_No,CORP.CORP_ID AS CorpID,BR.BRANCH_NAME AS Branch,B.B_ID AS BankID,A.ENGINE AS Eng,A.CHASIS AS Chs,M.MK_NAME AS Make,
    	M2.M_NAME AS Model, Y.Y_NAME AS Year, VC.DOC,VC.DOE,RT.RT_ID,VC2.DOC AS Prev_DOC,VC2.DOE AS Prev_DOE,RT.TRANSFER_DATE AS Transfer_Date,RC.CONVERSION_DATE, PD.DEVICE_ID FROM   
		dbo.INSTALLATION AS I 
		INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
		
		INNER JOIN dbo.CUSTOMER AS C ON I.CUST_ID = C.CUST_ID
		INNER JOIN dbo.BANK AS B ON A.BANK_ID = B.B_ID 
		LEFT JOIN dbo.CORP_BRANCHES cb  ON I.CORP_BRANCH_ID = cb.CORP_BRANCH_ID 
		LEFT JOIN dbo.BRANCHES BR  ON cb.BRANCH_ID = BR.BRANCH_ID 
		INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
		INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
		INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
		INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
		LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
		LEFT JOIN dbo.REMOVAL_TRANSFER RT ON A.V_ID = RT.V_ID_CURRENT
		LEFT JOIN dbo.REMOVAL_CONVERSION RC ON RT.RT_ID = RC.RT_ID 
		LEFT JOIN dbo.INSTALLATION AS I2 ON RT.V_ID_OLD = I2.V_ID
		LEFT JOIN dbo.VEH_CONFIG VC2 ON RT.V_ID_OLD = VC2.V_ID
		LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
		  WHERE A.VEH_REG = ? OR A.ENGINE = ? OR A.CHASIS = ?";  

    /* Execute the query. */  
    // echo $tsql;
	$params = array($query,$query,$query);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
    		$row_count = sqlsrv_num_rows( $stmt );
    		if ($row_count > 0)
    		{
    				// echo "Statement executed.<br>\n";  
	        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
	          	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
      Whose owner is, M/s: '.$row['Bank_Name'].' on A/C of: '.$row['C_Name'].'.</p>

      <table align="center">';
      if ($row['DEVICE_ID'] == NULL  || $row['DEVICE_ID'] == '')
      {
      	echo "Installation not completed yet..!!";
      	die;
      }
      if ($row['Reg'] == $row['Agrn'])
      	$reg = "UNREGISTERED";
      else
      	$reg = $row['Reg'];
       // echo ($row['B_NAME'])."<br>";
      if ($row['InsComp'] != '' && ($row['CorpID'] == 2021 || $row['CorpID'] == 2018 || $row['CorpID'] == 2030 ))
      {
      		    $body .= '<tr>
		        <td class="col-1">Insurance Co.</td>
		        <td class="col-2">'.$row['InsComp'].'</td>
		      </tr>
		      <tr>
		        <td class="col-1">Branch</td>
		        <td class="col-2">'.$row['Branch'].'</td>
		      </tr>
		      ';
			
      }
      else if ( $row['CorpID'] == 2031)
      {
      		    $body .= '<tr>
		        <td class="col-1">Insurance Co.</td>
		        <td class="col-2">'.$row['InsComp'].'</td>
		      </tr>
		      <tr>
		        <td class="col-1">Branch</td>
		        <td class="col-2">HEAD OFFICE</td>
		      </tr>
		      ';
			
      }
       else if ( $row['CorpID'] == 1012 || $row['BankID'] == 10 || $row['BankID'] == 11)
	      {
	      		    $body .= '
	      		    <tr>
			        <td class="col-1">P.O</td>
			        <td class="col-2">'.$row['PO_No'].'</td>
			      </tr><tr>
			        <td class="col-1">Insurance Co.</td>
			        <td class="col-2">'.$row['InsComp'].'</td>
			      </tr>
			     
			      ';
				
	      }
       if ($row['BankID'] == 14 || $row['BankID'] == 4)
      {		
      		
      				$body .= '<tr>
				        <td class="col-1">P.O</td>
				        <td class="col-2">'.$row['PO_No'].'</td>
				      </tr>
				      ';
				     if ($row['RT_ID'] != NULL)
				     {
				     	$body .= '<tr>
				        <td class="col-1">Prev. Reference # </td>
				        <td class="col-2">'.$row['Prev_Ref_No'].'</td>
				      </tr>
				      '; 
				     }
				      $body .= '<tr>
				        <td class="col-1">Reference # </td>
				        <td class="col-2">'.$row['Ref_No'].'</td>
				      </tr>
				      '; 
						
      				
      	    
      }
      $body .= '<tr>
		        <td class="col-1">Vehicle Registration</td>
		        <td class="col-2">'.$reg.'</td>
		      </tr>
		      ';
		      $body.= '<tr>
	        <td class="col-1">Engine No.</td>
	        <td class="col-2">'.$row['Eng'].'</td>
	      </tr>
	      <tr>
	        <td class="col-1">Chassis</td>
	        <td class="col-2">'.$row['Chs'].'</td>
	      </tr>' ;
	      $body.= '<tr>
        <td class="col-1">Make</td>
        <td class="col-2">'.$row['Make'].'</td>
      </tr>
      <tr>
        <td class="col-1">Model</td>
        <td class="col-2">'.$row['Model'].'</td>
      </tr>
      <tr>
        <td class="col-1">Year</td>
        <td class="col-2">'.$row['Year'].'</td>
      </tr>';
      
	      if (($row['BankID'] == 14 || $row['BankID'] == 4 || $row['BankID'] == 10023 || $row['BankID'] == 10014) && $row['RT_ID'] != NULL )
	      {
	      	if ($row['CONVERSION_DATE'] != NULL)

	      	$body .= '<tr>
	        <td class="col-1">Date Of Conversion</td>
	        <td class="col-2">'.$row['CONVERSION_DATE']->format('d/m/Y H:i:s A').'</td>
	      </tr>';
	        else
	        	$body .= '<tr>
	        <td class="col-1">Date Of Conversion</td>
	        <td class="col-2">-</td>
	      </tr>';
		  	
	      }
	      
	      	$body .= '<tr>
	        <td class="col-1">Date Of Installation</td>
	        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
	      </tr>
	      <tr>
	        <td class="col-1">Validity</td>
	        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
	      </tr>
	      </table>' ;
		     
	       
	        return $body;
	       
    		}
    		else 
    		{
				
		    $tsql = "SELECT B.B_NAME AS Bank_Name,RC.CONVERSION_DATE ,CT.NAME AS C_Name,A.VEH_REG AS Reg,A.AGRN AS Agrn, CORP.CORP_NAME AS InsComp,I.PO_NO AS PO_No,I.REF_NO as Ref_No,I2.REF_NO as Prev_Ref_No,CORP.CORP_ID AS CorpID,BR.BRANCH_NAME AS Branch,B.B_ID AS BankID,A.ENGINE AS Eng,A.CHASIS AS Chs,M.MK_NAME AS Make, M2.M_NAME AS Model, Y.Y_NAME AS Year, VC.DOC,VC.DOE,RT.RT_ID,VC2.DOC AS Prev_DOC,VC2.DOE AS Prev_DOE,RT.TRANSFER_DATE AS Transfer_Date,PD.DEVICE_ID FROM   
				dbo.INSTALLATION AS I 
				INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
				
				INNER JOIN dbo.CUSTOMER_TEMP AS CT ON I.CUST_ID  = CT.CUST_TEMP_ID 
				INNER JOIN dbo.BANK AS B ON A.BANK_ID = B.B_ID 
				LEFT JOIN dbo.CORP_BRANCHES cb  ON I.CORP_BRANCH_ID = cb.CORP_BRANCH_ID 
				LEFT JOIN dbo.BRANCHES BR  ON cb.BRANCH_ID = BR.BRANCH_ID 
				INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
				INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
				INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
				INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
				LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
				LEFT JOIN dbo.REMOVAL_TRANSFER RT ON A.V_ID = RT.V_ID_CURRENT
				LEFT JOIN dbo.REMOVAL_CONVERSION RC ON RT.RT_ID = RC.RT_ID 
				LEFT JOIN dbo.INSTALLATION AS I2 ON RT.V_ID_OLD = I2.V_ID
				LEFT JOIN dbo.VEH_CONFIG VC2 ON RT.V_ID_OLD = VC2.V_ID
				LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
				  WHERE A.VEH_REG = ? OR A.ENGINE = ? OR A.CHASIS = ?";  

			    /* Execute the query. */  

				$params = array($query,$query,$query);

				$stmt = sqlsrv_prepare($connection, $tsql, $params);
				if($stmt && sqlsrv_execute($stmt))
				{
			    		$row_count = sqlsrv_num_rows( $stmt );
					    // echo "NUM:".$row_count;
					    if ($row_count > 0)
					    {
					    	// echo "Statement executed.<br>\n";  
				        	$row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
				            $body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
			      			Whose owner is, M/s: '.$row['Bank_Name'].' on A/C of: '.$row['C_Name'].'.</p>
							<table align="center">';
							if ($row['DEVICE_ID'] == NULL  || $row['DEVICE_ID'] == '')
						      {
						      	echo "Installation not completed yet..!!";
						      	die;
						      }
						      if ($row['Reg'] == $row['Agrn'])
						      	$reg = "UNREGISTERED";
						      else
						      	$reg = $row['Reg'];
						      if ($row['InsComp'] != '' && ($row['CorpID'] == 2021 || $row['CorpID'] == 2018 || $row['CorpID'] == 2030 ))
						      {
						      		    $body .= '<tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Branch</td>
								        <td class="col-2">'.$row['Branch'].'</td>
								      </tr>
								      ';
									
						      }
						      else if ( $row['CorpID'] == 2031)
						      {
						      		    $body .= '<tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Branch</td>
								        <td class="col-2">HEAD OFFICE</td>
								      </tr>
								      ';
									
						      }
						      else if ( $row['CorpID'] == 1012 || $row['BankID'] == 10 || $row['BankID'] == 11)
						      {
						      		    $body .= '<tr>
								        <td class="col-1">P.O</td>
								        <td class="col-2">'.$row['PO_No'].'</td>
								      </tr><tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								     
								      ';
									
						      }
						       // echo ($row['B_NAME'])."<br>";
						      if ($row['BankID'] == 14 || $row['BankID'] == 4)
						      {
						      	    $body .= '<tr>
								        <td class="col-1">P.O</td>
								        <td class="col-2">'.$row['PO_No'].'</td>
								      </tr>
								      ';
								      if ($row['RT_ID'] != NULL)
									     {
									     	$body .= '<tr>
									        <td class="col-1">Prev. Reference # </td>
									        <td class="col-2">'.$row['Prev_Ref_No'].'</td>
									      </tr>
									      '; 
									     }
								      $body .= '<tr>
								        <td class="col-1">Reference # </td>
								        <td class="col-2">'.$row['Ref_No'].'</td>
								      </tr>
								      '; 
								
						      }
						     
					          $body .= '<tr>
						        <td class="col-1">Vehicle Registration</td>
						        <td class="col-2">'.$reg.'</td>
						      </tr>
						      ';
						      $body.= '<tr>
					        <td class="col-1">Engine No.</td>
					        <td class="col-2">'.$row['Eng'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Chassis</td>
					        <td class="col-2">'.$row['Chs'].'</td>
					      </tr>' ;
						      $body.= '<tr>
					        <td class="col-1">Make</td>
					        <td class="col-2">'.$row['Make'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Model</td>
					        <td class="col-2">'.$row['Model'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Year</td>
					        <td class="col-2">'.$row['Year'].'</td>
					      </tr>';
					       if (($row['BankID'] == 14 || $row['BankID'] == 4 || $row['BankID'] == 10023 || $row['BankID'] == 10014) && $row['RT_ID'] != NULL )
						      {
						      	if ($row['CONVERSION_DATE'] != NULL)

						      	$body .= '<tr>
						        <td class="col-1">Date Of Conversion</td>
						        <td class="col-2">'.$row['CONVERSION_DATE']->format('d/m/Y H:i:s A').'</td>
						      </tr>';
						        else
						        	$body .= '<tr>
						        <td class="col-1">Date Of Conversion</td>
						        <td class="col-2">-</td>
						      </tr>';
							  	
						      }
						         
						   	$body .= '<tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
		     
						        return $body;    			
    		
		    			}
		    			else
		    			{
		    				$tsql = "SELECT * FROM   
							dbo.INSTALLATION AS I 
							INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
							INNER JOIN dbo.CUSTOMER AS C ON I.CUST_ID = C.CUST_ID
							INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
							INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
							INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
							INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
							 				  WHERE A.VEH_REG = ? OR A.ENGINE = ? OR A.CHASIS = ?";  

						    /* Execute the query. */  

						    $params = array($query,$query,$query);

							$stmt = sqlsrv_prepare($connection, $tsql, $params);
							if($stmt && sqlsrv_execute($stmt))
							{
						    		$row_count = sqlsrv_num_rows( $stmt );
								    // echo "NUM:".$row_count;
								    if ($row_count > 0)
								    {
								    	echo "Statement executed.<br>\n";  
								        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
								        if ($row['BANK_ID'] == NULL || is_null($row['B_NAME']))
								        	$ms = "N/A";
								        else
								        	$ms = $row['B_NAME'];
								                 	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
							      				Whose owner is, M/s: '.$ms.' on A/C of: '.$row['FNAME'].'.</p>
												<table align="center">';

									      if ($row['VEH_REG'] == $row['AGRN'])
									      	$reg = "UNREGISTERED";
									      else
									      	$reg = $row['VEH_REG'];
									      
								          $body .= '<tr>
									        <td class="col-1">Vehicle Registration</td>
									        <td class="col-2">'.$reg.'</td>
									      </tr>
									      ';
									      $body.= '<tr>
								        <td class="col-1">Engine No.</td>
								        <td class="col-2">'.$row['ENGINE'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Chassis</td>
								        <td class="col-2">'.$row['CHASIS'].'</td>
								      </tr>' ;
								      $body.= '<tr>
							        <td class="col-1">Make</td>
							        <td class="col-2">'.$row['MK_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Model</td>
							        <td class="col-2">'.$row['M_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Year</td>
							        <td class="col-2">'.$row['Y_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
							         return $body;    			
								    }
								    else
								    {
								    	$tsql = "SELECT * FROM   
							dbo.INSTALLATION AS I 
							INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
							INNER JOIN dbo.CUSTOMER_TEMP AS CT ON I.CUST_ID  = CT.CUST_TEMP_ID 
							INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
							INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
							INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
							INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
							 				  WHERE A.VEH_REG = ? OR A.ENGINE = ? OR A.CHASIS = ?";  

						    /* Execute the query. */  

						    $params = array($query,$query,$query);

							$stmt = sqlsrv_prepare($connection, $tsql, $params);
							if($stmt && sqlsrv_execute($stmt))
							{
						    		$row_count = sqlsrv_num_rows( $stmt );
								    // echo "NUM:".$row_count;
								    if ($row_count > 0)
								    {
								    	echo "Statement executed.<br>\n";  
								        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
								        if ($row['BANK_ID'] == NULL || is_null($row['B_NAME']))
								        	$ms = "N/A";
								        else
								        	$ms = $row['B_NAME'];
								                 	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
							      				Whose owner is, M/s: '.$ms.' on A/C of: '.$row['NAME'].'.</p>
												<table align="center">';

									      if ($row['VEH_REG'] == $row['AGRN'])
									      	$reg = "UNREGISTERED";
									      else
									      	$reg = $row['VEH_REG'];
									      
								          $body .= '<tr>
									        <td class="col-1">Vehicle Registration</td>
									        <td class="col-2">'.$reg.'</td>
									      </tr>
									      ';
									      $body.= '<tr>
								        <td class="col-1">Engine No.</td>
								        <td class="col-2">'.$row['ENGINE'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Chassis</td>
								        <td class="col-2">'.$row['CHASIS'].'</td>
								      </tr>' ;
								      $body.= '<tr>
							        <td class="col-1">Make</td>
							        <td class="col-2">'.$row['MK_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Model</td>
							        <td class="col-2">'.$row['M_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Year</td>
							        <td class="col-2">'.$row['Y_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
							         return $body;    			
								    }
								    		
						    	}
								    }		
						    	}
		    			}
		    
    
					}
		}

	}
}


function get_fuel_avg($connection,$objectid)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE OBJECTID = ?";  

    /* Execute the query. */  

    $params = array($objectid);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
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

//start ignition: $se //end ignition: $ee
function get_mileage_report($connection,$connection_crm,$objectid, $start_time, $end_time,$vehicle_id,$dates)
{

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

	// echo $sub_query;
	// die;


	$res = '<table>
		<thead>
			<tr>
			<th scope="col">
				Date <br/><span class="span">dd/mm/yy</span>
			</th>
			<th scope="col">
				Start Ignition <br/><span class="span">hh:mm:ss</span>
			</th>
			<th scope="col">
				Start Location <br/> 
			</th>
			<th scope="col">
				End Ignition <br/><span class="span">hh:mm:ss</span>
			</th>
			<th scope="col">
				End Location
			</th>
			<th scope="col">
				Mileage <br/><span class="span">Km</span>
			</th>
			<th scope="col">
				Fuel Burned <br/><span class="span">Ltr</span>
			</th>
			<th scope="col">
				Fuel Cost <br/><span class="span">Rs.</span>
			</th>
			</tr>
		</thead>
		<tbody id="data">';
	global $distance,$fuel_prices,$fuel_avg;
	$mile =array();
	// echo "OK";die;
	// $tsql = "SELECT * FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	//         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	//         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."'  AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";  


	/* Execute the query. */  
	
	 
	$result='';
	//$row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)) 
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		$finalresult=array();
		$mileage=array();
		$mile = array();
		$latitude=-1;
		$longitude=-1;
		$firstignitionarrived=false;
		$firstignition=0;
		$tempignitionrecord=0;
		$tempdate=null;
		$islastvaluezero=false;
		$startlocation="";
		$endlocation="";
		$IsFirstRecord=true;
		$lastdaterecord=null;
		$totalmileage=0.0;
		$totalfuelburned=0.0;
		$totalfuelcost=0.0;
		$fuel_burn=0.0;
		$fuel_prices = get_fuel_prices($connection_crm,$start_time);
		
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);
		$data = array();

		// var_dump($fuel_avg);
		// die;
		
		while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{

			
			
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mileage))
			{
				if ($row['Ignition'] == 0){
					$islastvaluezero=true;
				}
				if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						
						if ($row['Ignition'] == 1){
							if($firstignitionarrived==false)
							{
								$firstignition=$row['GpsTime']->format('h:i a');
								$startlocation = getGeocodedLocation($row['Y'],$row['X']);
								// $startlocation='<a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
								$firstignitionarrived=true;
							
							}
							if($islastvaluezero==true)
							{
								$tempignitionrecord=$row['GpsTime']->format('h:i a');
								$endlocation = getGeocodedLocation($row['Y'],$row['X']);
								// $endlocation='<a class="link" target="_blank" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
								
							}
							$islastvaluezero=false;
							$mileage[$row['GpsTime']->format('d/m/Y')]+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
							
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];

						
					}
				}				
			}
			else
			{

						
					if($IsFirstRecord==true)
					{
						$IsFirstRecord=false;
					}
					else
					{
					
						
						if($fuel_avg['petrol']!=0)
						{
						
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['petrol']),2);
						}
						else if($fuel_avg['cng']!=0)
						{
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['petrol']),2);	
						}
						else if($fuel_avg['diesel']!=0)
						{
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['diesel']),2);
						}
						$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);


						//To add check if fi and ei records are available for the date.(if not do not add the record)

						$finalrecord=['date'=>$tempdate,'fi'=>$firstignition, 
													's_loc'=>$startlocation, 
													'ei'=>$tempignitionrecord,
													'e_loc'=>$endlocation,
													'mileage'=>$mileage[$tempdate],
													'fuel_burned'=>$fuel_burn,
													'fuel_cost'=>$fuel_cost];
						$totalmileage+=$finalrecord['mileage'];
						$totalfuelburned+=$finalrecord['fuel_burned'];
						$totalfuelcost+=$finalrecord['fuel_cost'];

						array_push($data,[$finalrecord['date'],$finalrecord['fi'],$finalrecord['s_loc'],$finalrecord['ei'],$finalrecord['e_loc'],round($finalrecord['mileage'],2),$finalrecord['fuel_burned'],$finalrecord['fuel_cost']]);
						
						$firstignitionarrived=false;
						$firstignition=0;
						$tempignitionrecord=0;
					}
					$tempdate=$row['GpsTime']->format('d/m/Y');
					$mileage[$row['GpsTime']->format('d/m/Y')]=0.0;
					if ($row['Ignition'] == 0){
						$islastvaluezero=true;
					}
					if($row['Speed'] > 0){
						if ($latitude < 0.0 && $longitude < 0.0) //first packet
						{
							// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$latitude = $row['Y'];
							$longitude = $row['X'];
						}
						else{
							
							if ($row['Ignition'] == 1){
								if($firstignitionarrived==false)
								{
									$firstignition=$row['GpsTime']->format('h:i a');
									$startlocation='<a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
									$firstignitionarrived=true;
								
								}
								if($islastvaluezero==true)
								{
									$tempignitionrecord=$row['GpsTime']->format('h:i a');
									$endlocation='<a class="link" target="_blank" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
									
								}
								$islastvaluezero=false;
								$mileage[$row['GpsTime']->format('d/m/Y')]+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
								
							}
							$latitude = $row['Y'];
							$longitude = $row['X'];
	
							
						}
					}



			

			}
			
		}#while loop end
		
		
		$m=0;
		if($tempdate!=null){
			$m = $mileage[$tempdate];
		}
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['petrol']),2);
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['cng']),2);	
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['diesel']),2);
		}
		$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
		//To add check if fi and ei records are available for the date.
		$lastdaterecord=['date'=>$tempdate,'fi'=>$firstignition, 
		's_loc'=>$startlocation, 
		'ei'=>$tempignitionrecord,
		'e_loc'=>$endlocation,
		'mileage'=>$m,
		'fuel_burned'=>$fuel_burn,
		'fuel_cost'=>$fuel_cost];
		$totalmileage+=$lastdaterecord['mileage'];
		$totalfuelburned+=$lastdaterecord['fuel_burned'];
		$totalfuelcost+=$lastdaterecord['fuel_cost'];

		
		array_push($data,[$lastdaterecord['date'],$lastdaterecord['fi'],$lastdaterecord['s_loc'],$lastdaterecord['ei'],$lastdaterecord['e_loc'],round($lastdaterecord['mileage'],2),$lastdaterecord['fuel_burned'],$lastdaterecord['fuel_cost']]);
		// $res.='<tr><td>'.$lastdaterecord['date'].
		// 		'</td><td>'.$lastdaterecord['fi'].
		// 		'</td><td>'.$lastdaterecord['s_loc'].
		// 		'</td><td>'.$lastdaterecord['ei'].
		// 		'</td><td>'.$lastdaterecord['e_loc'].
		// 		'</td><td>'.round($lastdaterecord['mileage'],2).
		// 		'</td><td>'.$lastdaterecord['fuel_burned'].
		// 		'</td><td>'.$lastdaterecord['fuel_cost'].'</td></tr>';
		
	$res.='</tbody></table>';
	//$finalresult[]=$lastdaterecord;
	return $record=['data'=>$data,'total_mileage'=>$totalmileage,'total_fuelburned'=>$totalfuelburned,'total_fuelcost'=>$totalfuelcost];
	}

	return $record=['data'=>[],'total_mileage'=>0,'total_fuelburned'=>0,'total_fuelcost'=>0];
	

    
}


function get_mileage_report_API($objectid,$st,$et,$vehicle_id,$dates){
	global $distance;
    $fastapi_url = "http://192.168.20.244:999/milegaes-report";
    $params = http_build_query([
        'object_id' => $objectid,
        'start_time' => $st,
        'end_time' => $et,
        'vehicle_id' => $vehicle_id,
        'dates' => json_encode($dates),
		'fleetid' => $_SESSION['FleetId']
    ]);
    // echo json_encode($params);
	// die;
    $response = file_get_contents($fastapi_url . '?' . $params);
    $body = json_decode($response, true);
	// echo json_encode($body);
	// die;
	return $body;
}

function get_mileage_summary_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$dates)
{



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
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

			// //SQL query to fetch data 
			// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
			// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
			// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime desc";  

			// $stmt = sqlsrv_query($connection, $sub_query);  
			$vehicle_details=getVehicleDetails($connection_crm,$objectid);
			$Vehicle_no=$vehicle_details['REG'];
			$engine_no=$vehicle_details['ENG'];
			$chassis_no=$vehicle_details['CHS'];
			$max_speed=0.0;
			$engine_idle_time=0.0;
			$engine_running_time=0.0;
			$engine_stop_time=0.0;
			$Total_distance=0.0;
			$flag='';
			$latitude=-1;
			$longitude=-1;
			$previoustimestamp=$st;
			$mile=array();
			$data=array();

			$stmt = sqlsrv_prepare($connection, $sub_query, $params);
			if($stmt && sqlsrv_execute($stmt))
			{
				while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
				{




					// Mileage calculation

					if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
					{
						
						if($row['Speed'] > 0){
							if ($latitude < 0.0 && $longitude < 0.0) //first packet
							{
								// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
								$latitude = $row['Y'];
								$longitude = $row['X'];
							}
							else{
								if ($row['Ignition'] == 1){
									$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
									$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
									
								}
								$latitude = $row['Y'];
								$longitude = $row['X'];

								
							}
						}				
					}
					else
					{
						if($row['Speed'] > 0){
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
							if ($latitude < 0.0 && $longitude < 0.0) //first packet
							{
								// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
								$latitude = $row['Y'];
								$longitude = $row['X'];
							}
							else{
								if ($row['Ignition'] == 1){
									$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
									$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
									
								}
								$latitude = $row['Y'];
								$longitude = $row['X'];
								
							}
						}		

					}

					

					if($flag=='running')
					{
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$engine_running_time+=$diffInSeconds;
					}
					if($flag=='idle')
					{
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$engine_idle_time+=$diffInSeconds;
					}
					if($flag=='stop')
					{
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$engine_stop_time+=$diffInSeconds;
					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Ignition']==1 && $row['Speed']>5)
					{
						if($max_speed < $row['Speed'])
						{
							$max_speed=$row['Speed'];
						}
						$flag='running';	
					}
					if($row['Ignition']==0)
					{
						$flag='stop';
						
					}
					if($row['Ignition']==1 && $row['Speed']==0)
					{
						$flag='idle';	
						
					}
					// $latitude=$row['X'];
					// $longitude=$row['Y'];
				
				}  # while loop end
			}
		$fuel_burn=0.0;
		$fuel_prices = get_fuel_prices($connection_crm,$st);
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);
		$std = new DateTime($st);
		$etd = new DateTime($et);
		$active_days = $std ->diff($etd);
		$active_days_in_seconds  = DateIntervalToMinutes($active_days) * 60;
		$engine_stop_time = $active_days_in_seconds - ($engine_running_time + $engine_idle_time);
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['petrol']),2);
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['cng']),2);	
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['diesel']),2);
		}
		$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);

		array_push($data,[$Vehicle_no,$engine_no,$chassis_no,round($Total_distance,2),seconds2human($engine_running_time),seconds2human($engine_idle_time),seconds2human($engine_stop_time),$max_speed,$fuel_burn,$fuel_cost]);


		// $res ='<tr><td>'.$Vehicle_no.
		// 			'</td><td>'.$engine_no.
		// 			'</td><td>'.$chassis_no.
		// 			'</td><td>'.round($Total_distance,2).
		// 			'</td><td>'.seconds2human($engine_running_time).
		// 			'</td><td>'.seconds2human($engine_idle_time).
		// 			'</td><td>'.seconds2human($engine_stop_time).
		// 			'</td><td>'.$max_speed.
		// 			'</td><td>'.$fuel_burn.
		// 			'</td><td>'.$fuel_cost.'</td></tr>';
		
		$record=['data'=>$data,
					'total_mileage'=>$Total_distance,
					'total_fuelburned'=>$fuel_burn,
					'total_fuelcost'=>$fuel_cost,
					'total_engine_runtime'=>$engine_running_time,
					'total_engine_idletime'=>$engine_idle_time,
					'total_engine_stoptime'=>$engine_stop_time,
					'max_speed'=>$max_speed];
		return $record;

}

/*****************This function is not referenced due to the following error******************
Fatal error: Allowed memory size of 134217728 bytes exhausted (tried to allocate 262144 bytes) 
*****************************************************************************************
function DateIntervalToSeconds($interval)
{
	return $interval->days*86400 + $interval->h*3600 + $interval->i*60 + $interval ->s;
} 
>>>>>>>WORKAROUND FOR THIS IS TO CONVERT TIME INTERVAL TO MINUTES<<<<<<<<<<
*****************************************************************************************/
function DateIntervalToMinutes($interval)
{
	return $interval->days*1440 + $interval->h*60 + $interval->i + $interval->s*0.0166666667;
}

function get_journey_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$dates)
{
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
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);
	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
	// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";  
	
	$date=array();
	
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0;
	$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp=$st;
	$mile=array();
	$longitude=-1.0; $latitude=-1.0; 
	$last_packet = '';
	$data=array();

	
	#
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{

			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
			{
				$date[$row['GpsTime']->format('d/m/Y')]=0.0;
				if($firstrecordflag)
				{
					$firstrecordflag=false;
				}
				else
				{
					
					if($fuel_avg['petrol']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
					}
					else if($fuel_avg['cng']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
					}
					else if($fuel_avg['diesel']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
					}
					$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
					$avg_speed=$speedSum/$packet_counter;#
					//Single date record//
					$sdrec=["distance"=>$total_distance,
						"max_speed"=>$max_speed,
						"avg_speed"=>$avg_speed,
						"overspeed"=>$overspeedcount,
						"ignition"=>$ignitioncount,
						"idle_duration"=>$idle_time,
						"driving_duration"=>$driving_duration,
						"eng_running_duration"=>$idle_time+$driving_duration,
						"fuel_burn"=>$fuel_burned,
						"fuel_cost"=>$fuel_cost];

					array_push($data,[$temp_date,round($total_distance,2),$max_speed,round($avg_speed,2),$overspeedcount,$ignitioncount,seconds2human($idle_time),seconds2human($driving_duration),seconds2human($idle_time+$driving_duration),$fuel_burned,$fuel_cost]);
					$res.='<tr><td>'.$temp_date.'</td><td>'
						.round($total_distance,2).'</td><td>'
						.$max_speed.'</td><td>'
						.round($avg_speed,2).'</td><td>'
						.$overspeedcount.'</td><td>'
						.$ignitioncount.'</td><td>'
						.seconds2human($idle_time).'</td><td>'
						.seconds2human($driving_duration).'</td><td>'
						.seconds2human($idle_time+$driving_duration).'</td><td>'
						.$fuel_burned.'</td><td>'
						.$fuel_cost.'</td></tr>';
					array_push($alldaysrecord,$sdrec);
					// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					//reseting all values
					// $longitude=-1; $latitude=-1; 
					// $latitude = $row['X'];
					// $longitude = $row['Y'];
					$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
					$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0;
					$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
					$longitude=-1.0; $latitude=-1.0; 
					$temp_date='';
					/* Flags */
					$overspeed_flag=false;
					$flag='';


				}
			}


			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];
						
					}
				}		

			}
			
			$temp_date=$row['GpsTime']->format('d/m/Y');
			$packet_counter+=1;
			//Flags are set to record the duration for each state.
			if($flag=='running')
			{
				$interval = $row['GpsTime']->diff($previoustimestamp);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				$driving_duration+=$diffInSeconds;
			}
			if($flag=='idle')
			{
				$interval = $row['GpsTime']->diff($previoustimestamp);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				$idle_time+=$diffInSeconds;
			}
			/*Setting Previous Timestamp */
			$previoustimestamp=$row['GpsTime'];
			//
			if($row['Ignition']==1 && $row['Speed']>5)
			{
				//max_speed count
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				//ignition count
				if($zeroflag)
				{
					$zeroflag=false;
					$ignitioncount+=1;
				}
				
				//Everytime cars go above 80, It overspeeds
				if($row['Speed']>=80 && $overspeed_flag==false)
				{
					$overspeedcount+=1;
					$overspeed_flag=true;
				}
				else if($row['Speed']<80 && $overspeed_flag==true)
				{
					$overspeed_flag=false;
				}


				$speedSum+=$row['Speed'];
				$flag='running';
			
				
			}
			if($row['Ignition']==1 && $row['Speed'] == 0)
			{
				if($zeroflag)
				{
					$zeroflag=false;
					$ignitioncount+=1;
				}
				$flag='idle';
				
			}
			if($row['Ignition']==0)
			{
				$zeroflag=true;
			}
			
		} # while loop end
	}
	// $fuel_prices = get_fuel_prices($connection_crm,$st);
	// 			$fuel_avg = get_fuel_avg($connection_crm,$objectid);
	if($fuel_avg['petrol']!=0)
	{
		$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
	}
	else if($fuel_avg['cng']!=0)
	{
		$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
	}
	else if($fuel_avg['diesel']!=0)
	{
		$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
	}
	$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
	$avg_speed=$speedSum/$packet_counter;#
	//Single date record//
	$sdrec=["distance"=>$total_distance,
		"max_speed"=>$max_speed,
		"avg_speed"=>$avg_speed,
		"overspeed"=>$overspeedcount,
		"ignition"=>$ignitioncount,
		"idle_duration"=>$idle_time,
		"driving_duration"=>$driving_duration,
		"eng_running_duration"=>$idle_time+$driving_duration,
		"fuel_burn"=>$fuel_burned,
		"fuel_cost"=>$fuel_cost];

	
	array_push($data,[$temp_date,round($total_distance,2),$max_speed,round($avg_speed,2),$overspeedcount,$ignitioncount,seconds2human($idle_time),seconds2human($driving_duration),seconds2human($idle_time+$driving_duration),$fuel_burned,$fuel_cost]);
	$res.='<tr><td>'.$temp_date.'</td><td>'
		.round($total_distance,2).'</td><td>'
		.$max_speed.'</td><td>'
		.round($avg_speed,2).'</td><td>'
		.$overspeedcount.'</td><td>'
		.$ignitioncount.'</td><td>'
		.seconds2human($idle_time).'</td><td>'
		.seconds2human($driving_duration).'</td><td>'
		.seconds2human($idle_time+$driving_duration).'</td><td>'
		.$fuel_burned.'</td><td>'
		.$fuel_cost.'</td></tr>';
	array_push($alldaysrecord,$sdrec);

	$res.='</tbody></table>';
	//These are all days values
	$gt_driving=0; $gt_idle=0; $gt_overspeed=0; $gt_ignition=0; 
	$gt_fuelburn=0; $gt_fuelcost=0; $gt_eng_running=0; $gt_distance=0;
	//compiling all days records
	foreach($alldaysrecord as $sdrec)
	{
		$gt_driving+=$sdrec['driving_duration'];
		$gt_idle+=$sdrec['idle_duration'];
		$gt_overspeed+=$sdrec['overspeed'];
		$gt_ignition+=$sdrec['ignition'];
		$gt_fuelburn+=$sdrec['fuel_burn'];
		$gt_fuelcost+=$sdrec['fuel_cost'];
		$gt_eng_running+=$sdrec['eng_running_duration'];
		$gt_distance+=$sdrec['distance'];
	}
	//putting all days records into an array for returning
	$temp=array();
	$temp['data']=$data;
	$temp['gt_driving']=$gt_driving;
	$temp['gt_idle']=$gt_idle;
	$temp['gt_overspeed']=$gt_overspeed;
	$temp['gt_ignition']=$gt_ignition;
	$temp['gt_fuelburn']=$gt_fuelburn;
	$temp['gt_fuelcost']=$gt_fuelcost;
	$temp['gt_eng_running']=$gt_eng_running;
	$temp['gt_distance']=$gt_distance;

	return $temp;

}


function get_descon_driverscored_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track,$dates)
{
	
	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}
   
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	$mile=array();
	$total_distance=0; 
	
	$date=array();

	$longitude=-1; $latitude=-1; 
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
	$fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp=$st;
	$previoustimestampos="";
	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$check_ign=1;
	$idling = 0;
	$running=0;
	$stop_time=0;
	$excess_idling=0;
	$res='';
	$alldaysrecord=array();

	$mile = array();
	$last_packet = '';
	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
    // $stmt = sqlsrv_query( $connection_track, $sub_query);  
	$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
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
							$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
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
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}

			// Seat belt

			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
				{
					$date[$row['GpsTime']->format('d/m/Y')]=0.0;
					if($firstrecordflag)
					{
						$firstrecordflag=false;
					}
					else
					{
						
						if($fuel_avg['petrol']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
						}
						else if($fuel_avg['cng']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
						}
						else if($fuel_avg['diesel']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
						}
						$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
						$avg_speed=$speedSum/$packet_counter;#
						//Single date record//
						$sdrec=["distance"=>$total_distance,
							"max_speed"=>$max_speed,
							"avg_speed"=>$avg_speed,
							"overspeed"=>$overspeedcount,
							"ignition"=>$ignitioncount,
							"idle_duration"=>$idle_time,
							"driving_duration"=>$driving_duration,
							"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
							"fuel_burn"=>$fuel_burned,
							"fuel_cost"=>$fuel_cost];
						array_push($alldaysrecord,$sdrec);
						//reseting all values
						$longitude=-1; $latitude=-1; 
						$speedSum=0.0; 
						$max_speed=0.0; 
						// $overspeedcount=0;
						$ignitioncount=0;
						// $driving_duration=0.0;
						// $total_distance=0; 
						$fuel_burned=0; 
						$fuel_cost=0;
						$packet_counter=0;
						$temp_date='';
						/* Flags */
						$overspeed_flag=false;
						$flag='';
					}
				}
				$temp_date=$row['GpsTime']->format('d/m/Y');
				$packet_counter+=1;




				// idling report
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
							// $excess_idling +=1;
							
							
						}
						// $idle_time+=$idle_dur;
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
						// $excess_idling +=1;
						
					}
					// $idle_time+=$idle_dur;
					$idle_dur = 0;
					$idling = 0;
					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					
					
				}

				//Flags are set to record the duration for each state.
				if($flag=='running')
				{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$driving_duration+=$diffInSeconds;
					
					if($idle_time>30){
						// $excess_idling +=1;
						$previoustimestampos="";
						$idle_time=0;
					}
					

				}
				if($flag=='idle')
				{

					if($previoustimestampos==""){
						$previoustimestampos=$row['GpsTime'];
					}
					else{

						$interval = $row['GpsTime']->diff($previoustimestampos);
						$t1 = date_format($previoustimestampos, 'Y-m-d H:i:s');
						$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
						$timestamp1 = strtotime($t1);
						$timestamp2 = strtotime($t2);
						$t  = (int)$timestamp2 - (int)$timestamp1;
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						// $idle_time += getDatetimeDifference($row['GpsTime'],$previoustimestampos);
						
						$previoustimestampos=$row['GpsTime'];
						
						
						
						
					}

					
					
				}
				/*Setting Previous Timestamp */
				
				//
				if($row['Ignition']==1 && $row['Speed']>0)
				{
					//max_speed count
					if($max_speed < $row['Speed'])
					{
						$max_speed=$row['Speed'];
					}
					//ignition count
					if($zeroflag)
					{
						$zeroflag=false;
						$ignitioncount+=1;
					}
					//Everytime cars go above 80, It overspeeds

					if($row['Speed']>=120 && $overspeed_flag==false)
					{
						$overspeedcount+=1;
						$overspeed_flag=true;
					}
					else if($row['Speed']<120 && $overspeed_flag==true)
					{
						$overspeed_flag=false;
					}
					$speedSum+=$row['Speed'];
					$flag='running';
					$running=1;
			
					
				}
				if($row['Ignition']==1 && $row['Speed'] == 0)
				{
					if($zeroflag)
					{
						$zeroflag=false;

						$ignitioncount+=1;
					}
					$flag='idle';
					
				}
				if($row['Ignition']==0  && $row['Speed']==0){
					$running=0;
					if($check_ign==0){
						$seat_belt=$seat_belt+1;
						$running=0;
						$check_ign=1;
					}
				}


				$previoustimestamp=$row['GpsTime'];

				$latitude=$row['Y'];
				$longitude=$row['X'];


				
			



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
								}
							else if ($idle_dur > 300 && $idle_dur <= 600)
								{
									$excess_idling+=1;
								}
							else if ($idle_dur > 600 )
								{
									$excess_idling+=1;
								}
							$idle_time += $idle_dur;
							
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
						}
						else if ($idle_dur > 300 && $idle_dur <= 600)
						{
							$excess_idling+=1;
						}
						else if ($idle_dur > 600 )
						{
							$excess_idling+=1;
						}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$idle_time += $idle_dur;
						
					}
					$idle_dur = 0;
					$idling = 0;

					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					

				}

				// Seat sensor
				if($row['SeatBelt'] == "0"  && $row['Speed']>0 ){
					if($running==1){
						
						if($check_ign==1){
							if($row['Ignition']==1){
								$check_ign=0;	
							}
						}
					}
				}
				else if($row['SeatBelt'] == "1"){
					if($check_ign==0){
						$seat_belt=$seat_belt+1;
						$running=0;
						$check_ign=1;
					}
					
				}
				if($row['HarshAccel'] != NULL){ 
					
					$harsh_acc=$harsh_acc+1;
					
				}

				if($row['HarshBrake'] != NULL){ 
					
					$harsh_brake=$harsh_brake+1;
					
				}

		}
	}
		
	$allow_event_km=0.02/100; // 0.2
	$dis = $total_distance*$allow_event_km; // 105.8
	$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling+$seat_belt; //6
	if($sum>0){
		$div = $sum / $dis;
		$score = 10/$div;
	}
	else{
		$score = 10;
	}

	


	$grade = "";

	if($score>=8 && $score<=10){
		$grade="Excellent";
	}
	else if($score>=6 && $score<8){
		$grade="Good";
	}
	else if($score>=4 && $score<6){
		$grade="Not Good";
	}
	else if($score>=2 && $score<4){
		$grade="Bad";
	}
	else{
		$grade="Very Bad";
	}

	$temp = array();
	$temp["harsh_acc"]=$harsh_acc;
	$temp["harsh_brake"]=$harsh_brake;
	$temp["overspeedcount"]=$overspeedcount;
	$temp["excess_idling"]=$excess_idling;
	$temp["seat_belt"]=$seat_belt;
	$temp["total_distance"]=round($total_distance,1);
	$temp["score"]=round($score,2);
	$temp["grade"]=$grade;

	return $temp;
}
function get_date_range($st,$et){
	$period = new DatePeriod(
		new DateTime($st),
		new DateInterval('P1D'),
		new DateTime($et)
   );

   return $period;
}


function get_descon_driver_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track){

	$s = explode(" ",$st);
	$e = explode(" ",$et);

	$date_range = getBetweenDates($s[0],$e[0]);
	// var_dump($date_range);
	// die;
	$res='';
	for ($i=0;$i<count($date_range);$i++) {
		$date1 =  $date_range[$i];

		

		$date=array();
		$longitude=-1; $latitude=-1; 
		$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
		$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
		$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
		$temp_date='';
		/* Flags */
		$overspeed_flag=false;
		$flag='';
		$zeroflag=true; //check if last packet's value was 0.
		$firstrecordflag=true;
		$previoustimestamp=$st;
		$previoustimestampos="";
		$harsh_brake=0;
		$harsh_acc=0;
		$seat_belt=0;
		$check_ign=1;
		$running=0;
		$stop_time=0;
		$excess_idling=0;
		$lat = -1.0;
		$lon = -1.0;
		$gps="";
		$dis=0;
		// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
		$count=0;
		$mile=array();
		$total_distance=0; 
		
		$last_packet = '';

        $idling = 0;
        $idling_start_time = '';
        $idling_end_time = '';
        $idling_loc = '';
		$fuel_prices = get_fuel_prices($connection_crm,$st);
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);


		$d1 = explode("-",$date1);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
		,[HarshAccel]
		,[HarshCorner]
		,[SeatBelt] from 
		[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ?  order by GpsTime Asc";
		$params=array($vehicle_id,$st,$et);
		$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
		if($stmt && sqlsrv_execute($stmt))
		{   
			while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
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
							$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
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
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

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
						// if($idle_dur>=300){
						// 	$total_sev_low += 1;
						// }
						if ($idle_dur > 30)
						{
							if ($idle_dur > 30 && $idle_dur <= 300)
								{
									$excess_idling+=1;
								}
							else if ($idle_dur > 300 && $idle_dur <= 600)
								{
									$excess_idling+=1;
								}
							else if ($idle_dur > 600 )
								{
									$excess_idling+=1;
								}
							// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
							// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
							$idle_time += $idle_dur;
							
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

					// $interval = $row['GpsTime']->diff($last_packet['GpsTime']);
					// $t1 = date_format($last_packet['GpsTime'], 'Y-m-d H:i:s');
					// $t2 = date_format($idling_start_time, 'Y-m-d H:i:s');
					// $timestamp1 = strtotime($t1);
					// $timestamp2 = strtotime($t2);
					// $t  = (int)$timestamp2 - (int)$timestamp1;
					// $idle_dur = $t;

					// echo $idle_dur;
					// die;


					if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
						{
							$excess_idling+=1;
						}
						else if ($idle_dur > 300 && $idle_dur <= 600)
						{
							$excess_idling+=1;
						}
						else if ($idle_dur > 600 )
						{
							$excess_idling+=1;
						}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$idle_time += $idle_dur;
						
					}
					$idle_dur = 0;
					$idling = 0;

					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					

				}

				if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
					{
						$date[$row['GpsTime']->format('d/m/Y')]=0.0;
						// var_dump($date);
						// die;
						if($firstrecordflag)
						{
							$firstrecordflag=false;
						}
						else
						{
							
							if($fuel_avg['petrol']!=0)
							{
								$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
							}
							else if($fuel_avg['cng']!=0)
							{
								$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
							}
							else if($fuel_avg['diesel']!=0)
							{
								$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
							}
							$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
							$avg_speed=$speedSum/$packet_counter;#
							//Single date record//
							$sdrec=["distance"=>$total_distance,
								"max_speed"=>$max_speed,
								"avg_speed"=>$avg_speed,
								"overspeed"=>$overspeedcount,
								"ignition"=>$ignitioncount,
								"idle_duration"=>$idle_time,
								"driving_duration"=>$driving_duration,
								"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
								"fuel_burn"=>$fuel_burned,
								"fuel_cost"=>$fuel_cost];
							array_push($alldaysrecord,$sdrec);
							//reseting all values
							$longitude=-1; $latitude=-1; 
							$speedSum=0.0; 
							$max_speed=0.0; 
							// $overspeedcount=0;
							$ignitioncount=0;
							// $driving_duration=0.0;
							// $total_distance=0; 
							$fuel_burned=0; 
							$fuel_cost=0;
							$packet_counter=0;
							$temp_date='';
							/* Flags */
							$overspeed_flag=false;
							$flag='';
						}
					}
					$temp_date=$row['GpsTime']->format('d/m/Y');
					$packet_counter+=1;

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
							// $excess_idling +=1;
							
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
						// $excess_idling +=1;
						
					}
					$idle_dur = 0;
					$idling = 0;
					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					
				}



					//Flags are set to record the duration for each state.
					if($flag=='running')
					{
						$interval = $row['GpsTime']->diff($previoustimestamp);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$driving_duration+=$diffInSeconds;
						if($idle_time>=300){
							// $excess_idling +=1;
							$previoustimestampos="";
							$idle_time=0;
						}

						$previoustimestampos="";
						$idle_time=0;



					}
					if($flag=='idle')
					{

						if($previoustimestampos==""){
							$previoustimestampos=$row['GpsTime'];
						}
						else{

							$interval = $row['GpsTime']->diff($previoustimestampos);
							$t1 = date_format($previoustimestampos, 'Y-m-d H:i:s');
							$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
							$timestamp1 = strtotime($t1);
							$timestamp2 = strtotime($t2);
							$t  = (int)$timestamp2 - (int)$timestamp1;
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$previoustimestampos=$row['GpsTime'];
			
							$idle_time+=$t;
						}

						
						
					}
					/*Setting Previous Timestamp */
					
					//
					if($row['Ignition']==1 && $row['Speed']>0)
					{
						//max_speed count
						if($max_speed < $row['Speed'])
						{
							$max_speed=$row['Speed'];
						}
						//ignition count
						if($zeroflag)
						{
							$zeroflag=false;
							$ignitioncount+=1;
						}
						//Everytime cars go above 80, It overspeeds
						if($row['Speed']>=120 && $overspeed_flag==false)
						{
							$overspeedcount+=1;
							$overspeed_flag=true;
						}
						else if($row['Speed']<120 && $overspeed_flag==true)
						{
							$overspeed_flag=false;
						}
						$speedSum+=$row['Speed'];
						$flag='running';
						$running=1;
						//calculating distance by means of extracting distance between two latlng points
						// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						
						
					}
					
					if($row['Ignition']==1 && $row['Speed'] == 0)
					{
						if($zeroflag)
						{
							$zeroflag=false;

							$ignitioncount+=1;
						}
						$flag='idle';
						$running=0;
						//calculating distance by means of extracting distance between two latlng points
						// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
					}

					$previoustimestamp=$row['GpsTime'];

					$latitude=$row['Y'];
					$longitude=$row['X'];
					// Seat sensor
					if($row['SeatBelt'] == "0" ){
						if($running==1){
							if($check_ign==1){
								if($row['Ignition']==1){
									$check_ign=0;	
								}
							}
						}		
					}
					else if($row['SeatBelt'] == "1" ){
						if($check_ign==0){
							$seat_belt=$seat_belt+1;
							$running=0;
							$check_ign=1;
						}
					}


					if($row['HarshAccel'] != NULL){ 
						
						$harsh_acc=$harsh_acc+1;
						
					}

					if($row['HarshBrake'] != NULL){ 
						
						$harsh_brake=$harsh_brake+1;
						
					}


			}
		}
		

		$allow_event_km=0.02/100; // 0.2
		$dis = $total_distance*$allow_event_km; // 105.8
		$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling+$seat_belt; //6
		if($sum>0){
			$div = $sum / $dis;
			$score = 10/$div;
		}
		else{
			$score = 10;
		}

		
	

		$grade = "";

		if($score>=8 && $score<=10){
			$grade="Excellent";
		}
		else if($score>=6 && $score<8){
			$grade="Good";
		}
		else if($score>=4 && $score<6){
			$grade="Not Good";
		}
		else if($score>=2 && $score<4){
			$grade="Bad";
		}
		else{
			$grade="Very Bad";
		}

		// $fuel_prices = get_fuel_prices($connection_crm,$date1);
		// $fuel_avg = get_fuel_avg($connection_crm,$objectid);
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
		}
		$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#


		if($total_distance==0){
			$score="-";
			$grade="-";
		}
		else{
			$score = round($score,2);
		}

		array_push($data,[$date1,round($total_distance,2),$fuel_burned,$fuel_cost,$harsh_acc,$harsh_brake,$overspeedcount,$seat_belt,$excess_idling,$score,$grade]);

		// $res.='<tr>
		// 		<td>'.$date1.'</td>
		// 		<td>'.round($total_distance,2).' km</td>
		// 		<td>'.$ignitioncount.'</td>
		// 		<td>'.$fuel_burned.'</td>
		// 		<td>'.$fuel_cost.'</td>


		// 		<td>'.$harsh_acc.'</td>
		// 		<td>'.$harsh_brake.'</td>
		// 		<td>'.$overspeedcount.'</td>
		// 		<td>'.$seat_belt.'</td>
		// 		<td>'.$excess_idling.'</td>


		// 		<td>'.$score.'</td>
		// 		<td>'. $grade .'</td>
				
		// 	</tr>';
		



	}

	// $res.='</tbody></table>';



	return $pcrec=["data"=>$data,
							   "gt_driving"=>0,
							   "gt_idle"=>0,
							   "gt_overspeed"=>0,
							   "gt_ignition"=>0,
							   "gt_fuelburn"=>0,
							   "gt_fuelcost"=>0,
							   "gt_eng_running"=>0,
							   "gt_distance"=>0];
	

}



function getAnglesFromSides($ab, $bc, $ac){

    $a = $bc;
    $b = $ac;
    $c = $ab;

    $a_div = 2 * $b * $c;
    if ($a_div == 0){
        $a_div = 1;
    }
    $b_div = 2 * $c * $a;
    if ($b_div == 0){
       $b_div = 1;
    }
    $c_div = 2 * $a * $b;
    if ($c_div == 0){
        $c_div = 1;
    }

    $div1 = (pow($b, 2) + pow($c, 2) - pow($a, 2))/$a_div;
    $div2 = (pow($c, 2) + pow($a, 2) - pow($b, 2)) / $b_div;  
    $div3 = (pow($a, 2) + pow($b, 2) - pow($c, 2)) / $c_div;
    if ($div1 > 1){
        $div1 = 0.9999;
    }
    if ($div2 > 1){
        $div2 = 0.9999;
    }
    if ($div3 > 1){
        $div3 = 0.9999;
    }
    if ($div1 < -1){
        $div1 = -0.9999;
    }
    if ($div2 < -1){
        $div2 = -0.9999;
    }
    if ($div3 < -1){
        $div3 = -0.9999;
    }

 

    $cos1 = acos($div1);
    $cos2 = acos($div2);
    $cos3 = acos($div3);

    $angle=array();
    $angle['a']=rad2deg($cos1);
    $angle['b']=rad2deg($cos2);
    $angle['c']=rad2deg($cos3);

    return $angle;
}

function getLengthBetweenCoordinates($lat1,$lon1,$lat2,$lon2){
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    return ($miles * 1.609344);
}

function getHeightFromBaseTriangle($ab,$ac, $bc){
    $s = ($ab + $ac + $bc) / 2;

    $area = sqrt($s * ($s - $ab) * ($s - $ac) * ($s - $bc));

    if (($area == 0)== 0 || (.5 * $ab) == 0){
        return 0;
    }

    $height = $area / (.5 * $ab);

    return $height;
}



function getGeoDistancePointToSegment($a,$b,$c){
    $ab = getLengthBetweenCoordinates($a['lat'], $a['lng'], $b['lat'], $b['lng']);
    $ac = getLengthBetweenCoordinates($a['lat'], $a['lng'], $c['lat'], $c['lng']);
    $bc = getLengthBetweenCoordinates($b['lat'], $b['lng'], $c['lat'], $c['lng']);
    $angle = getAnglesFromSides($ab, $bc, $ac);
    if ($angle['a'] <= 90 && $angle['b'] <= 90){
        return getHeightFromBaseTriangle($ab, $ac, $bc);
    }    
    else{
        if($ac>$bc){
            return $bc;
        }
        else{
            return $ac;
        }
    }

}





function IsPointOnLine($points,$lon,$lat){
	$lineX = array();
	$lineY = array();
	$points_arr = explode(",",$points);
	if (count($points_arr)%2==0){

	}
	else{
		array_pop($points_arr);
	}

	$points_num = 0;
	$i = 0;
	while ($i < count($points_arr)){
		array_push($lineX,$points_arr[$i]);
		array_push($lineY,$points_arr[$i+1]);
		$i+=2;
		$points_num+=1;
	}

	$i = 0;
	$a = array();
	$b = array();
	$c = array();
	$distance = Null;
	while ($i < $points_num-1){
		$a["lat"] = (float)$lineX[$i];
		$a["lng"] = (float)$lineY[$i];
		$b["lat"] = (float)$lineX[$i+1];
		$b["lng"] = (float)$lineY[$i+1];
		$c["lat"] = $lat;
		$c["lng"] = $lon;

		$dist = getGeoDistancePointToSegment($a, $b, $c);
		$dist = round($dist,6);

		if ($distance==null){
			$distance = $dist;
		}
		else{
			if($distance>$dist){
				$distance = $dist;
			}
		}
		$i+=1;

	}

 
	return $distance;


}

function IsPointInPolygon($polygon, $lon, $lat){



	$polygonX = array();
	$polygonY = array();
	$vertices = explode(",",$polygon);
	if (count($vertices)%2==0){

	}
	else{
		array_pop($vertices);
	}

	$polygonSides = 0;
	$i = 0;

	while ($i < count($vertices)){
		array_push($polygonX,$vertices[$i]);
		array_push($polygonY,$vertices[$i+1]);
		$i+=2;
		$polygonSides+=1;
	}

	$j = $polygonSides - 1;
	$oddNodes = False;
	for($i=0;$i<$polygonSides;$i++){
		if(($polygonY[$i]<$lat && $polygonY[$j]>=$lat)||($polygonY[$j]<$lat && $polygonY[$i]>=$lat)){
			if($polygonX[$i]+($lat-$polygonY[$i])/($polygonY[$j]-$polygonY[$i])*($polygonX[$j]-$polygonX[$i])<$lon){
				if($oddNodes){
					$oddNodes =False;
				}
				else{
					$oddNodes =True;
				}
				
				
			}

		}
		$j = $i;
	}
	
	return $oddNodes;



}


function tablecheck($connection,$dates){
	$temp_dates=array();
	for($i=0;$i<count($dates);$i++){
		$d1 = explode("-",$dates[$i]);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sql = "select 1 from [Tracking].[dbo].[".$tdate."]";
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


function getObjectNumber($objectId,$connection){

    $sql = "EXEC GetNumberByObjectId ?";
    $params=array($objectId);
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
		return $row[0];
	}

}

function generate_warning_console($objectId,$messageId,$fenceName,$sourceTime,$exited_fence,$transition,$connection){
    global $object_zones, $zones, $routes,$fence,$fences;
  
    if ($transition == 'outside'){
		$fence['et'] = $sourceTime;
		$fence['m2'] = $messageId;
		$fence['ZoneId'] = $exited_fence;
		$fence['Name'] = $fenceName;
		// var_dump($fence);
		if (count($fence) != NULL)
			if (array_key_exists('st', $fence) && array_key_exists('et', $fence))
				array_push($fences, $fence);
		$fence = array();
        // $text = "Your Vehicle ".(string)getObjectNumber($objectId,$connection)." has left zone ".(string)$fenceName.", ".(string)$sourceTime;
        // echo $text."\n";
    }
    else{

		// echo $sourceTime -> format("Y-m-d H:i:s");
		// die;
		$fence = ['st' => $sourceTime,'m1' => $messageId,'ZoneId' => $exited_fence,'Name' => $fenceName];
        // $text = "Your Vehicle ".(string)getObjectNumber($objectId,$connection)." has entered zone ".(string)$fenceName.", ".(string)$sourceTime;
        // echo $text."\n";
    }

}




function getzone($connection){
	$sql = "SELECT PZ.PolygonZoneId,PZ.ZoneId,PZ.[Order],PZ.X,PZ.Y,Z.Name FROM [tavl2].[tavl].[PolygonZone] PZ left join [tavl2].[tavl].[Zone] Z on PZ.ZoneId=Z.ZoneId where PZ.ZoneId IN (select max(ZoneId) FROM [tavl2].[tavl].[Zone] Z where Z.Enabled = '1' and Z.Deleted = '0' Group by Name) order by PZ.ZoneId , PZ.[Order],Z.Name;";
	$stmt = sqlsrv_query($connection,$sql);
	$zones = array();
	$zoneid = 0;
	$flat = -1;
	$params=array();
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
		while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{

			$zone_id =(string)$row['ZoneId'];

			if($zoneid != $zone_id){
				
				if($flat==-1){
					$zoneid = $zone_id;
					$flat=0;
					$temp=array();
					array_push($temp,$row['X']);
					array_push($temp,$row['Y']);
					
				}
				else{
				
					$zones[$zoneid]["bounds"] = join(",",$temp);
					$zoneid = $zone_id;
					$temp=array();
					array_push($temp,$row['X']);
					array_push($temp,$row['Y']);
				}
			

				$zones[$zoneid]['name']=(string)$row["Name"];
			
			}
			else{


				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);

			}

		}
	}
	return $zones;
}



function getroute($connection){
	$sql = "SELECT RZ.RoadZoneId,RZ.ZoneId,RZ.[Order],RZ.X,RZ.Y,Z.Name FROM [tavl2].[tavl].[RoadZone] RZ left join [tavl2].[tavl].[Zone] Z on RZ.ZoneId=Z.ZoneId where RZ.ZoneId IN (select max(ZoneId) FROM [tavl2].[tavl].[Zone] Z where Z.Enabled = '1' and Z.Deleted = '0' Group by Name) order by RZ.ZoneId , RZ.[Order],Z.Name;";
	$stmt = sqlsrv_query($connection,$sql);
	$routes = array();
	$routeid = 0;
	$count=0;
	$flat = -1;
	$params=array();
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{
			$count=$count+1;

		
			$route_id =(string)$row['ZoneId'];

			if($routeid != $route_id){
			

				if($flat==-1){
					$routeid = $route_id;
					$flat=0;
					$temp=array();
					array_push($temp,$row['X']);
					array_push($temp,$row['Y']);
					
				}
				else{
				
					$routes[$routeid]["points"] = join(",",$temp);
					$routeid = $route_id;
					$temp=array();
					array_push($temp,$row['X']);
					array_push($temp,$row['Y']);
				}


				$routes[$route_id]['name']=(string)$row["Name"];
			
			}
			else{
				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);
			
				
			}

		}
	}
	return $routes;
}



function getobjectzone($connection){

	$sql ="Select GrpO.ObjectId,Z.ZoneId,Z.Name from tavl2.tavl.Zone AS Z left join tavl2.tavl.ZoneGroup AS ZG ON Z.ZoneGroupId = ZG.ZoneGroupId left join tavl2.tavl.GroupObject AS GrpO ON ZG.GroupId = GrpO.GroupId where GrpO.ObjectId IS NOT NULL order by GrpO.ObjectId";
	$stmt = sqlsrv_query($connection,$sql);
	$object_id = -1;
	$zonelist=array();
	$object_zone=array();
	$params=array();
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
			if ($object_id != (int)$row["ObjectId"]){
				if(count($zonelist)>0){
					$object_zone[(string)$object_id] = array_unique($zonelist);
					$zonelist=array();
				}
				$object_id = (int)$row["ObjectId"];

			}
			else if($object_id == (int)$row["ObjectId"]) {
				array_push($zonelist,$row["Name"]);
				$object_id = (int)$row["ObjectId"];
			}
		}
	}
	return $object_zone;
}


function geofence_analysis($lon, $lat, $objectID,$msgID,$serverTime,$zones,$object_zone,$connection){
    global $inside_fence_list,$outside_fence_list,$fence;
    $result_inside = array();
    # previously_inside = []
    $result_outside = array();
    $exited_fences = array();
    $entered_fences = array();
    $exited_fence = Null;

    if ((int)$lon == 0 || (int)$lat == 0){
        return;
    }

	foreach ($zones as $key => $value){
          
		if (array_key_exists((string)$objectID,$object_zone)==1){
		   
			
			if(in_array($zones[$key]['name'],$object_zone[(string)$objectID])==1){
				// echo in_array($zones[$key]['name'],$object_zone[(string)$objectID]);
				// die;
				if(array_key_exists('bounds',$zones[$key])){

				
					if(IsPointInPolygon($zones[$key]['bounds'],(float)$lon,(float)$lat)){
						array_push($result_inside,(string)$key);
					}
					else{
						array_push($result_outside,(string)$key);
					}
				}
			}
		}
	}

   

	
	if(count($result_inside)>0 && count($inside_fence_list)==0){
		$inside_fence_list = $result_inside;
	}
	else{
		for($i=0;$i<count($inside_fence_list);$i++){
			
			if(in_array($inside_fence_list[$i],$result_outside)){
			  
				// array_push($inside_fence_list[$i],$exited_fences);
				array_push($exited_fences,$inside_fence_list[$i]);
				$exited_fence = $inside_fence_list[$i];
			}
		}
		$inside_fence_list = $result_inside;
	}



	if (count($result_outside) > 0 && count($outside_fence_list) == 0){
		$outside_fence_list = $result_outside;
	}
	else{
		for($i=0;$i<count($outside_fence_list);$i++){
			if(in_array($outside_fence_list[$i],$result_inside)){
				// array_push($outside_fence_list[$i],$entered_fences);
				array_push($entered_fences,$outside_fence_list[$i]);
			}
		}
		$outside_fence_list = $result_outside;
	}

 
	

	if(count($exited_fences)>0){

	   
		
		if(array_key_exists($objectID,$object_zone)){
			
			foreach ($exited_fences as $key){
			   
				if (array_key_exists( (string)$key,$zones)){
					generate_warning_console((string)$objectID, (string)$msgID,$zones[(string)$key]['name'], $serverTime  , $key , "outside",$connection);
				} 

				// if(array_key_exists( (string)$key,$routes)){
				// 	generate_warning_console((string)$objectID, (string)$msgID,$routes[(string)$key]['name'], $serverTime   , $key , "outside",$connection);
				// }
			}
		}
	}


	if(count($entered_fences)>0){


		// var_dump($result_inside);
		// var_dump($outside_fence_list);

		if(array_key_exists($objectID,$object_zone)){
			foreach ($entered_fences as $key){
				if (array_key_exists( (string)$key,$zones)){
					
					generate_warning_console((string)$objectID, (string)$msgID,$zones[(string)$key]['name'], $serverTime , $key , "inside",$connection);
				} 

				// if(array_key_exists( (string)$key,$routes)){
					
				// 	generate_warning_console((string)$objectID, (string)$msgID,$routes[(string)$key]['name'], $serverTime  , $key , "inside",$connection);
				// }
			}
		}
	}
	
        

}


function getGeofenceReport2($connection,$reg,$st,$et,$zones,$route,$objectzone,$objectid)
{	
	global $inside_fence_list, $outside_fence_list, $total_fence,$fences,$total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;;

	$date =  date("Y-m-d H:i:s",strtotime("-2 hour"));

	$distance = 0;
    $driving = 0;
    $idle = 0;
    $os = 0;
    $eng = 0;
    // $fence = 0;
    $sql ="select MODU.Imei, datepart(hour,timestamp - gpstime) as H, datepart(minute,timestamp - gpstime) as M, MESG.ObjectId, 
    MESG.TimeStamp,MESG.GpsTime,MESG.Y,MESG.X, OBJE. Number,MESG.VectorSpeed ,OBJE.Comment, SC.GsmNumber , MD.MessageId ,Value from [tavl2].tavl.Message as MESG inner join [tavl2].[tavl].Object as OBJE on MESG.ObjectId = OBJE.ObjectId inner join tavl2.tavl.MessageData MD with (NOLOCK) on MESG.MessageId= MD.MessageId inner join tavl2.tavl.DataSource DS with (NOLOCK) on MD.DataSourceId = DS.DataSourceId inner join [tavl2].[tavl].ModuleObject as MO on MO.ObjectId = OBJE.ObjectId 
    inner join  [tavl2].[tavl].[SimCardModule] as SM on MO.ModuleId = SM.ModuleId
    inner join  [tavl2].[tavl].[Module] as MODU on MO.ModuleId = MODU.ModuleId 
    inner join [tavl2].[tavl].[SimCard] as SC on SM.SimCardId = SC.SimCardId 
    where OBJE.Number = ? and GpsTime >= ? and  GpsTime <= ? and DS.Name = 'Ignition Status' and MESG.VectorSpeed < 181 and MD.Value = 1 order by GpsTime";
	$fences =array();

	$params=array($reg,$st,$et);
	$stmt = sqlsrv_prepare($connection, $sql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
		while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
			
			
			if($row["Value"]==1){
				geofence_analysis($row["X"],$row["Y"],$row["ObjectId"],$row["MessageId"],$row["GpsTime"],$zones,$objectzone,$connection);
			}
			
		}


        $column = array_column($fences, 'st');

		// var_dump($fences);
		// die;
		array_multisort($column, SORT_ASC, $fences);
		$res = '<table>
        <thead>
          <tr>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Location 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Geo Fence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Distance<br/><span class="span">Km</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Engine Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
             Driving Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
              Stop Idle Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Over Speed Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
          </tr>
        </thead>
          <tbody id="data">';
        $prev_fence_st = '';
		foreach ($fences as $f)
        	{
        		
        		if (!is_null($f) && !is_null($f['st']) && !is_null($f['et']))
        		{
        			$distance = 0;
			    $driving = 0;
			    $idle = 0;
			    $os = 0;
			    $eng = 0;
			    $fence = 0;
        		

        		$result = getCompiledDataBwTimes($connection,$f['m1'],$f['m2'],$objectid);
        		// var_dump($result);
        		
			    if (array_key_exists('sl', $result) && array_key_exists('el', $result) && $result['dis'] > 0)
			    {
			    	if ($f['st'] != $prev_fence_st)
			    	{
			    		$total_distance += $result['dis'];
					    $total_eng += $result['eng_dur'];
					    $total_driving += $result['mov_dur'];
					    $total_idle += $result['idle_dur'];
					    $total_os += $result['os_dur'];
					    $total_fence += getDatetimeDifference($f['st'],$f['et']); 
				    	
			    	}
			    	$prev_fence_st = $f['st'];
			    	$res .= '<tr><td>'.$f['st']->format('d/m/Y h:i A').'</td><td>'.$f['et']->format('d/m/Y h:i A').'</td><td>'.getGeocodedLocation($result['sl'][0],$result['sl'][1]).'</td><td>'.getGeocodedLocation($result['el'][0],$result['el'][1]).'</td><td>'.$f['Name'].'</td><td>'.round($result['dis'],2).'</td><td>'.seconds2human($result['eng_dur']).'</td><td>'.seconds2human($result['mov_dur']).'</td><td>'.seconds2human($result['idle_dur']).'</td><td>'.seconds2human(getDatetimeDifference($f['st'],$f['et'])).'</td><td>'.seconds2human($result['os_dur']).'</td></tr>';
        		
			    }
			    
			    }
        		
        	}
	
       	return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}



function get_descon_report($connection,$connection_crm,$objectid,$st,$et,$drivername,$vehicle_id,$connection_track,$dates)
{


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;

	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	$mile=array();
	$total_distance=0; 
	$date=array();
	$longitude=-1; $latitude=-1; 
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
	$fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp="";
	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$check_ign=1;
	$running=0;
	$stop_time=0;

	$excess_idling=0;
	
	$last_packet = '';

	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
	$res='';
	$alldaysrecord=array();
	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);
    $stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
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
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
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
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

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
					// if($idle_dur>=300){
					// 	$total_sev_low += 1;
					// }
    				if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 600 )
							{
								$excess_idling+=1;
							}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$idle_time += $idle_dur;
	    				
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
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 600 )
					{
						$excess_idling+=1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$idle_time += $idle_dur;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}



			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
			{
				$date[$row['GpsTime']->format('d/m/Y')]=0.0;
				if($firstrecordflag)
				{
					$firstrecordflag=false;
				}
				else
				{
					
					if($fuel_avg['petrol']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
					}
					else if($fuel_avg['cng']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
					}
					else if($fuel_avg['diesel']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
					}
					$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
					$avg_speed=$speedSum/$packet_counter;#
					//Single date record//
					$sdrec=["distance"=>$total_distance,
						"max_speed"=>$max_speed,
						"avg_speed"=>$avg_speed,
						"overspeed"=>$overspeedcount,
						"ignition"=>$ignitioncount,
						"idle_duration"=>$idle_time,
						"driving_duration"=>$driving_duration,
						"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
						"fuel_burn"=>$fuel_burned,
						"fuel_cost"=>$fuel_cost];
					
					array_push($alldaysrecord,$sdrec);
					//reseting all values
					$longitude=-1; $latitude=-1; 
					$speedSum=0.0; 
					// $max_speed=0.0; 
					$overspeedcount=0;
					// $ignitioncount=0;
					// $driving_duration=0.0;
					$total_distance=0; 
					$fuel_burned=0; 
					$fuel_cost=0;
					$packet_counter=0;
					$temp_date='';
					/* Flags */
					$overspeed_flag=false;
					$flag='';


				}
			}
			$temp_date=$row['GpsTime']->format('d/m/Y');
			$packet_counter+=1;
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
						// $excess_idling +=1;
						
					}
					// $idle_time+=$idle_dur;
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
					// $excess_idling +=1;
					
				}
				// $idle_time+=$idle_dur;
				$idle_dur = 0;
				$idling = 0;
				$idling_start_time = '';
				$idling_end_time = '';
				$idling_loc = '';
				
			}

			//Flags are set to record the duration for each state.
			if($flag=='running')
			{
				$interval = $row['GpsTime']->diff($previoustimestamp);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				$driving_duration+=$diffInSeconds;
			}
			if($flag=='idle')
			{
				if($previoustimestamp!=""){
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$t1 = date_format($previoustimestamp, 'Y-m-d H:i:s');
					$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$timestamp1 = strtotime($t1);
					$timestamp2 = strtotime($t2);
					$t  = (int)$timestamp2 - (int)$timestamp1;
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				
				}
			}
			/*Setting Previous Timestamp */
			
			//
			if($row['Ignition']==1 && $row['Speed']>0)
			{
				//max_speed count
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				//ignition count
				if($zeroflag)
				{
					$zeroflag=false;
					$ignitioncount+=1;
				}
				//Everytime cars go above 80, It overspeeds
				
				if($row['Speed']>=120 && $overspeed_flag==false)
				{
					$overspeedcount+=1;
					$overspeed_flag=true;
				}
				else if($row['Speed']<120 && $overspeed_flag==true)
				{
					$overspeed_flag=false;
				}
				$speedSum+=$row['Speed'];
				$flag='running';
				$running=1;
				//calculating distance by means of extracting distance between two latlng points
				// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
				
				
			}
			if($row['Ignition']==0  && $row['Speed']==0){
				$running=0;
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}
			}


			if($row['Ignition']==1 && $row['Speed'] == 0)
			{
				if($zeroflag)
				{
					$zeroflag=false;

					$ignitioncount+=1;
				}
				$flag='idle';
				//calculating distance by means of extracting distance between two latlng points
				// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
			}

			if($row['Ignition']==0)
			{
				$zeroflag=true;
				$running=0;

				if($previoustimestamp!=""){
					// echo $previoustimestamp.",";
					// echo $row['GpsTime'];
					// die;
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$t1 = date_format($previoustimestamp, 'Y-m-d H:i:s');
					$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$timestamp1 = strtotime($t1);
					$timestamp2 = strtotime($t2);
					$t  = (int)$timestamp2 - (int)$timestamp1;
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$stop_time+=$t;
				}
				
			

			}

			$previoustimestamp=$row['GpsTime'];

			$latitude=$row['Y'];
			$longitude=$row['X'];


			if( $row['SeatBelt'] == "0" && $row['Speed']>0){
				if($running==1){
					
					if($check_ign==1){
						if($row['Ignition']==1){
							$check_ign=0;	
						}
					}
				}
				
			}
			else if($row['SeatBelt'] == "1" ){
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}

				
			}


			if($row['HarshAccel'] != NULL){ 
				
				$harsh_acc=$harsh_acc+1;
				
			}
			else if($row['HarshBrake'] != NULL){ 
				// echo $row['HarshBrake']."</br>";
				// echo date_format($row['GpsTime'], 'Y-m-d H:i:s')."</br>";
				$harsh_brake=$harsh_brake+1;
				
			}
		}


	}

	// die;





	
	//SQL query to fetch data 
	
	
	// $fuel_prices = get_fuel_prices($connection_crm,$st);
	// 			$fuel_avg = get_fuel_avg($connection_crm,$objectid);
				if($fuel_avg['petrol']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
				}
				else if($fuel_avg['cng']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
				}
				else if($fuel_avg['diesel']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
				}
				$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
				if($packet_counter!=0){
					$avg_speed=$speedSum/$packet_counter;#
				}
				else{
					$avg_speed=0;
				}
				
				//Single date record//
				$sdrec=["distance"=>$total_distance,
					   "max_speed"=>$max_speed,
					   "avg_speed"=>$avg_speed,
					   "overspeed"=>$overspeedcount,
					   "ignition"=>$ignitioncount,
					   "idle_duration"=>$idle_time,
					   "driving_duration"=>$driving_duration,
					   "eng_running_duration"=>86400 - ($idle_time+$driving_duration), // it is actually engine stop duration(modified from get_journey_report)
					   "fuel_burn"=>$fuel_burned,
					   "fuel_cost"=>$fuel_cost];
				// $res.='<tr><td>'.$temp_date.'</td><td>'
				// 	 .round($total_distance,2).'</td><td>'
				// 	 .$max_speed.'</td><td>'
				// 	 .round($avg_speed,2).'</td><td>'
				// 	 .$overspeedcount.'</td><td>'
				// 	 .$ignitioncount.'</td><td>'
				// 	 .seconds2human($idle_time).'</td><td>'
				// 	 .seconds2human($driving_duration).'</td><td>'
				// 	 .seconds2human( 86400 - ($idle_time+$driving_duration)).'</td><td>'
				// 	 .$fuel_burned.'</td><td>'
				// 	 .$fuel_cost.'</td><td>-</td><td>-</td></tr>';
				array_push($alldaysrecord,$sdrec);

				
				//These are all days values
				$gt_driving=0; $gt_idle=0; $gt_overspeed=0; $gt_ignition=0; 
				$gt_fuelburn=0; $gt_fuelcost=0; $gt_eng_running=0; $gt_distance=0;
				//compiling all days records
				// var_dump($alldaysrecord);
				// die;
				foreach($alldaysrecord as $sdrec)
				{
					$gt_driving+=$sdrec['driving_duration'];
					$gt_idle+=$sdrec['idle_duration'];
					$gt_overspeed+=$sdrec['overspeed'];
					$gt_ignition+=$sdrec['ignition'];
					$gt_fuelburn+=$sdrec['fuel_burn'];
					$gt_fuelcost+=$sdrec['fuel_cost'];
					$gt_eng_running+=$sdrec['eng_running_duration']; //it is actually engine stop duration
					$gt_distance+=$sdrec['distance'];
				}

				$stop_value=0;
				if(($idle_time+$driving_duration)<86400){
					$stop_value = round(86400 - ($idle_time+$driving_duration),0);
				}
				else{
					$stop_value = round(($idle_time+$driving_duration) - 86400 ,0);
				}
				


				// $res.='<tr>
				// 		<td>'.round($gt_distance,1).' km</td>
				// 		<td>'.$ignitioncount.'</td>
				// 		<td>'.round($gt_fuelburn,2).' ltrs</td>
				// 		<td>'.round($gt_fuelcost,2).' PKR</td>

				// 		<td>'.seconds2human($stop_value).'</td>
				// 		<td>'.seconds2human(round($driving_duration,0)).'</td>
				// 		<td>'.seconds2human(round($idle_time,0)).'</td>
				// 		<td> '.$drivername.'</td>
				// 		<td>'. $gt_overspeed .'</td>
				// 		<td>'.$max_speed.'</td>
				// 		<td> '.$harsh_brake.' </td>
				// 		<td> '.$harsh_acc.' </td>
				// 		<td> '.$seat_belt.' </td>
				// 	</tr>';
				// $res.='</tbody></table>'
				$data=array();

				array_push($data,[round($gt_distance,1),$ignitioncount,
					round($gt_fuelburn,2),round($gt_fuelcost,2),seconds2human($stop_value),seconds2human(round($driving_duration,0)),seconds2human(round($idle_time,0))
					,$drivername, $gt_overspeed ,$max_speed,$harsh_brake,$harsh_acc,$seat_belt]);



			
				//putting all days records into an array for returning
				return $pcrec=["report"=>$data,
							   "gt_driving"=>$driving_duration,
							   "gt_idle"=>$idle_time,
							   "gt_overspeed"=>$gt_overspeed,
							   "gt_ignition"=>$gt_ignition,
							   "gt_fuelburn"=>$gt_fuelburn,
							   "gt_fuelcost"=>$gt_fuelcost,
							   "gt_eng_running"=>$stop_value,
							   "gt_distance"=>$gt_distance];
}

function get_stopoverviolation_report($connection,$objectid, $st, $et,$vehicle_id,$dates)
{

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

		$stmt = sqlsrv_query($connection, $sub_query); 

		$stopovers=array();
		$res='';
		$startdate=$st;
		$enddate=$st;
		$tempdate=null;
		$duration=0.0;
		$latitude=-1;
		$longitude=-1;
		$location='';
		$isFirstStopOver=true;
		$isFirstDate=true;
		$record_exists=false;
		$data=array();
		$stmt = sqlsrv_prepare($connection, $sub_query, $params);
		if($stmt && sqlsrv_execute($stmt))
		{ 
			while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
				$record_exists=true;
				if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$stopovers))
				{
					if($isFirstDate)
					{
						$isFirstDate=false;
					}
					else
					{
						$res.='</tbody></table>';
					}
					$stopovers[$row['GpsTime']->format('d/m/Y')]=0.0;
					$data[$row['GpsTime']->format('l,F d,Y')]=array();
					
				}
				if($row['Ignition']==0 && $row['Speed']==0)
				{                
					if($isFirstStopOver)
					{
						$isFirstStopOver=false;
						$startdate=$row['GpsTime'];
						if($tempdate!=null){
							$interval=$row['GpsTime']->diff($tempdate);
							$diffInSeconds=DateIntervalToMinutes($interval)*60;
							$duration+=$diffInSeconds;
						}
					
						
					}

				}
				if($row['Ignition']==1)
				{
					if($startdate!=$st)
					{
						$enddate=$tempdate;
						$interval=$enddate->diff($startdate);
						$diffInSeconds=DateIntervalToMinutes($interval)*60;
						$duration+=$diffInSeconds;
						$location=getGeocodedLocation($latitude,$longitude);
						array_push($data[$row['GpsTime']->format('l,F d,Y')],[$startdate->format('g:i:sa'),$enddate->format('g:i:sa'),seconds2human($duration),$location]);
						$location=''; $latitude=-1; $longitude=-1;
						$startdate=$st; $enddate=$st; 
						$isFirstStopOver=True;  $duration=0.0;
					}
				}
			
				$tempdate=$row['GpsTime'];
				$latitude=$row['Y'];
				$longitude=$row['X'];
			

			} #while loop end
		}
	
	$temp=array();
	$temp['data'] = $data;
	return $temp;


}

function get_tripsAPI($objectid,$st,$et,$vehicle_id,$dates){
	global $distance;
    $fastapi_url = "http://192.168.20.244:999/trip-report";
    $params = http_build_query([
        'object_id' => $objectid,
        'start_time' => $st,
        'end_time' => $et,
        'vehicle_id' => $vehicle_id,
        'dates' => json_encode($dates)
    ]);
	$data=array();
	$response = file_get_contents($fastapi_url . '?' . $params);
    $body = json_decode($response, true);

	foreach ($body['data'] as $row) {
		// Ensure expected indexes exist
		$starttime = htmlspecialchars($row[0] ?? '');
		$endtime  = htmlspecialchars($row[1] ?? '');
		$startlocation     = htmlspecialchars($row[2] ?? '');
		$endlocation    = htmlspecialchars($row[3] ?? '');
		$drivertime  = htmlspecialchars($row[4] ?? '');
		$ildetime       = htmlspecialchars($row[5] ?? '');
		$stoptime       = htmlspecialchars($row[6] ?? '');
		$distance  = isset($row[7]) ? round($row[7], 2) : 0;
		$status  = htmlspecialchars($row[8] ?? '');

		if($status=='stop'){
			array_push($data,[$starttime,$endtime,$startlocation,$endlocation,"-","-",$stoptime,"-","stop"]);
						
		}else{
			array_push($data,[$starttime,$endtime,$startlocation,$endlocation,$drivertime,$ildetime,"-",round($distance,1),"move"]);		
		}


	}


	$data1=array();
	$data1['data'] = $data;
	$data1['total distance'] =$body['totals']['total distance'];
	$data1['total stop'] = $body['totals']['total stop'];
	$data1['total idle'] = $body['totals']['total idle'];
	$data1['total driving'] = $body['totals']['total driving'];
	return $data1;


}


function get_trips($connection,$vehicle_id,$start_time,$end_time,$dates){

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}
	
	// $stmt = sqlsrv_query( $connection, $sub_query); 
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$previoustimestamp=null;
	$idlepervious=null;
	$idlenext=null;
	$data=array();
	$stop_status = false;
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			// 

			if($row['Ignition']==1){
				if($source==false){
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							array_push($data,[$stopstart_time,$stopend_time,$end_location,$end_location,"-","-",seconds2human(round($stop_duration,0)),"-","stop"]);
							// $res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td></tr>';
					
						}
						$start_time = null;
						$start_location = null;
						$end_time = null;
						$end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
					}
					$source=true;
					$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$start_location = getGeocodedLocation($row['Y'],$row['X']);
					$start_lat = $row['Y'];
					$start_lon = $row['X'];
					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
						}
						
					}

				}
				else{
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;

							// if($idlenext)
						}
						
					}
					else{

						if($idle_time==null){
							$idle_time = $row['GpsTime'];
							$idlenext = $row['GpsTime'];
						}
						else{
							$interval = $row['GpsTime']->diff($idle_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$idle_duration+=$diffInSeconds;
							$idle_time = $row['GpsTime'];
							$idlepervious = $row['GpsTime'];
						}

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
					
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{

		
				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						

						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = getGeocodedLocation($row['Y'],$row['X']);
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						$totaldriving_duration+=$driving_duration;
						$totalidle_duration+=$idle_duration;
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];	
						array_push($data,[$start_time,$end_time,$start_location,$end_location,seconds2human(round($driving_duration,0)),seconds2human(round($idle_duration,0)),"-",round($distance,1),"move"]);
						// $res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td></tr>';
						
					}
			
				}
			}
		} 
	}

	// $res .= "</tbody></table>";
	$data1=array();
	$data1['data'] = $data;
	$data1['total distance'] = $totaldistance;
	$data1['total stop'] = $totalstop_duration;
	$data1['total idle'] = $totalidle_duration;
	$data1['total driving'] = $totaldriving_duration;
	return $data1;

}

function get_trips1($connection,$vehicle_id,$start_time,$end_time,$dates){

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}	
	// echo 'test';
	// die;
	// $stmt = sqlsrv_query( $connection, $sub_query); 
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$previoustimestamp=null;
	$idlepervious=null;
	$idlenext=null;
	$idle_lat_pervious = 0.0;
	$idle_lon_pervious = 0.0;
	$idle_lat_next = 0.0;
	$idle_lon_next = 0.0;
	$data=array();
	$stop_status = false;
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			// 

			if($row['Ignition']==1){
			
				if($source==false){

					
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							// array_push($data,[$stopstart_time,$stopend_time,$end_location,$end_location,"-","-",seconds2human(round($stop_duration,0)),"-","stop"]);
							// $res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td></tr>';
					
						}
						$start_time = null;
						$start_location = null;
						$end_time = null;
						$end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
					}
					// echo "Trip Start<br>";
					$source=true;
					$idle_duration=0;
					$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$start_location = 'N/A';
					$start_lat = $row['Y'];
					$start_lon = $row['X'];
					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
							$idle_lat_pervious = 0.0;
							$idle_lon_pervious = 0.0;
							$idle_lat_next = 0.0;
							$idle_lon_next = 0.0;

							// echo "Idling End<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
							// die;


							// if($idlenext !=null && $idlepervious!=null){
							// 	$interval = $idlenext->diff($idlepervious);
							// 	$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							// 	$idlepervious=null;
							// 	$idlenext=null;
							// 	if($diffInSeconds>120){
							// 		$idle_duration+=$diffInSeconds;
							// 	}
							// 	else{
							// 		$driving_duration+=$diffInSeconds;
							// 	}

							// }



						}
						
					}

				}
				else{
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
			
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
							$idle_lat_pervious = 0.0;
							$idle_lon_pervious = 0.0;
							$idle_lat_next = 0.0;
							$idle_lon_next = 0.0;
							// echo "Idling End<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
							// die;


							
							// if($idlenext !=null && $idlepervious!=null){
							// 	$interval = $idlenext->diff($idlepervious);
							// 	$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
								
							// 	$idlepervious=null;
							// 	$idlenext=null;

							// 	if($diffInSeconds>120){
							// 		$idle_duration+=$diffInSeconds;
							// 	}
							// 	else{
							// 		$driving_duration+=$diffInSeconds;
							// 	}
								
							// }

						}
						
					}
					else{
						if ($idle_lat_pervious == 0.0 && $idle_lon_pervious == 0.0){
							// echo "Idling Start<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s') . "<br>";
							$idle_lat_pervious = $row['Y'];
							$idle_lon_pervious = $row['X'];
							$idle_time = $row['GpsTime'];
							$idlepervious = $row['GpsTime'];
							

						}
						else{
							
							$idle_lat_next = $row['Y'];
							$idle_lon_next = $row['X'];

							$idle_dis = getDistance($idle_lat_pervious,$idle_lon_pervious,$idle_lat_next, $idle_lon_next);
							
							if ($idle_dis == 0){
								
								if($idle_time==null){
									$idle_time = $row['GpsTime'];
									$idlenext = $row['GpsTime'];
								}
								else{
									$interval = $row['GpsTime']->diff($idle_time);
									$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
									$idle_duration+=$diffInSeconds;
									$idle_time = $row['GpsTime'];
									$idlepervious = $row['GpsTime'];
	
									$idle_lat_pervious = $idle_lat_next;
									$idle_lon_pervious = $idle_lon_next;
								}
								
								
							}else{
								// echo "Idling End<br>";
								// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
								// die;
								$interval = $row['GpsTime']->diff($previoustimestamp);
								$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
								
								$driving_duration+=$diffInSeconds;
								$drive_time = $row['GpsTime'];
								$idle_lat_pervious = 0.0;
								$idle_lon_pervious = 0.0;
								$idle_lat_next = 0.0;
								$idle_lon_next = 0.0;
								

							}
							
							
						}
						

						

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{

		
				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						
						// echo "Trip End<br>";
						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = 'N/A';
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
						$idle_lat_pervious = 0.0;
						$idle_lon_pervious = 0.0;
						$idle_lat_next = 0.0;
						$idle_lon_next = 0.0;
						

						if($distance>1){
							$totaldriving_duration+=$driving_duration;
							$totalidle_duration+=$idle_duration;
							
							$end_location = getGeocodedLocation($end_lat,$end_lon);
							$start_location = getGeocodedLocation($start_lat,$start_lon);
							array_push($data,[$start_time,$end_time,$start_location,$end_location,seconds2human(round($driving_duration,0)),seconds2human(round($idle_duration,0)),"-",round($distance,1),"move"]);
							$idle_duration = 0;
						}	
						// $res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td></tr>';
						
					}
			
				}
			}
		} 
	}
	// die;

	// $res .= "</tbody></table>";
	$data1=array();
	$data1['data'] = $data;
	$data1['total distance'] = $totaldistance;
	$data1['total stop'] = $totalstop_duration;
	$data1['total idle'] = $totalidle_duration;
	$data1['total driving'] = $totaldriving_duration;
	return $data1;

}
function get_trips2($connection,$vehicle_id,$start_time,$end_time,$dates){
	global $coordinates_list1,$unique_coords,$seen;
	$s = explode(" ",$start_time);
	$coordinatesList = [];
								
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}	
	// echo 'test';
	// die;
	// $stmt = sqlsrv_query( $connection, $sub_query); 
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$previoustimestamp=null;
	$idlepervious=null;
	$idlenext=null;
	$idle_lat_pervious = 0.0;
	$idle_lon_pervious = 0.0;
	$idle_lat_next = 0.0;
	$idle_lon_next = 0.0;
	$data=array();
	$stop_status = false;
	
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			// 

			if($row['Ignition']==1){
			
				if($source==false){

					
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							// array_push($data,[$stopstart_time,$stopend_time,$end_location,$end_location,"-","-",seconds2human(round($stop_duration,0)),"-","stop"]);
							// $res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td></tr>';
					
						}
						$start_time = null;
						$start_location = null;
						$end_time = null;
						$end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
					}
					// echo "Trip Start<br>";
					$source=true;
					$idle_duration=0;
					$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$start_location = 'N/A';
					$start_lat = $row['Y'];
					$start_lon = $row['X'];
					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
							$idle_lat_pervious = 0.0;
							$idle_lon_pervious = 0.0;
							$idle_lat_next = 0.0;
							$idle_lon_next = 0.0;

							// echo "Idling End<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
							// die;


							// if($idlenext !=null && $idlepervious!=null){
							// 	$interval = $idlenext->diff($idlepervious);
							// 	$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							// 	$idlepervious=null;
							// 	$idlenext=null;
							// 	if($diffInSeconds>120){
							// 		$idle_duration+=$diffInSeconds;
							// 	}
							// 	else{
							// 		$driving_duration+=$diffInSeconds;
							// 	}

							// }



						}
						
					}

				}
				else{
					if($row['Speed']>0){
						
						if($previoustimestamp!=null){	
			
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
							$idle_lat_pervious = 0.0;
							$idle_lon_pervious = 0.0;
							$idle_lat_next = 0.0;
							$idle_lon_next = 0.0;
							// echo "Idling End<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
							// die;


							
							// if($idlenext !=null && $idlepervious!=null){
							// 	$interval = $idlenext->diff($idlepervious);
							// 	$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
								
							// 	$idlepervious=null;
							// 	$idlenext=null;

							// 	if($diffInSeconds>120){
							// 		$idle_duration+=$diffInSeconds;
							// 	}
							// 	else{
							// 		$driving_duration+=$diffInSeconds;
							// 	}
								
							// }

						}
						
					}
					else{
						if ($idle_lat_pervious == 0.0 && $idle_lon_pervious == 0.0){
							// echo "Idling Start<br>";
							// echo $row['GpsTime']->format('d/m/Y H:i:s') . "<br>";
							$idle_lat_pervious = $row['Y'];
							$idle_lon_pervious = $row['X'];
							$idle_time = $row['GpsTime'];
							$idlepervious = $row['GpsTime'];
							

						}
						else{
							
							$idle_lat_next = $row['Y'];
							$idle_lon_next = $row['X'];

							$idle_dis = getDistance($idle_lat_pervious,$idle_lon_pervious,$idle_lat_next, $idle_lon_next);
							
							if ($idle_dis == 0){
								
								if($idle_time==null){
									$idle_time = $row['GpsTime'];
									$idlenext = $row['GpsTime'];
								}
								else{
									$interval = $row['GpsTime']->diff($idle_time);
									$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
									$idle_duration+=$diffInSeconds;
									$idle_time = $row['GpsTime'];
									$idlepervious = $row['GpsTime'];
	
									$idle_lat_pervious = $idle_lat_next;
									$idle_lon_pervious = $idle_lon_next;
								}
								
								
							}else{
								// echo "Idling End<br>";
								// echo $row['GpsTime']->format('d/m/Y H:i:s')."<br>";
								// die;
								$interval = $row['GpsTime']->diff($previoustimestamp);
								$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
								
								$driving_duration+=$diffInSeconds;
								$drive_time = $row['GpsTime'];
								$idle_lat_pervious = 0.0;
								$idle_lon_pervious = 0.0;
								$idle_lat_next = 0.0;
								$idle_lon_next = 0.0;
								

							}
							
							
						}
						

						

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{

		
				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						
						// echo "Trip End<br>";
						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = 'N/A';
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
						$idle_lat_pervious = 0.0;
						$idle_lon_pervious = 0.0;
						$idle_lat_next = 0.0;
						$idle_lon_next = 0.0;
						

						if($distance>1){
							$totaldriving_duration+=$driving_duration;
							$totalidle_duration+=$idle_duration;
							
							$end_location = 'N/A';
							$start_location = 'N/A';

							$key = $start_lat . ',' . $start_lon; // create a unique string key

							if (!isset($seen[$key])) {
								$seen[$key] = true;
								$coordinates_list1[] = [
									'lat' => $start_lat,
									'lng' => $start_lon,
									'vId' => '1',  // optional: use unique ID if needed
								];
							}
							
							// $coordinates_list1[] = [
							// 	'lat' => $start_lat,
							// 	'lng' => $start_lon,
							// 	'vId' => '1',  // optional: use unique ID if needed
							// ];
							$key = $end_lat . ',' . $end_lon;
							if (!isset($seen[$key])) {
								$seen[$key] = true;
								$coordinates_list1[] = [
									'lat' => $end_lat,
									'lng' => $end_lon,
									'vId' => '1',
								];
							}

							// $coordinates_list1[] = [
							// 	'lat' => $end_lat,
							// 	'lng' => $end_lon,
							// 	'vId' => '1',
							// ];

							array_push($data,[$start_time,$end_time,$start_location,$end_location,seconds2human(round($driving_duration,0)),seconds2human(round($idle_duration,0)),"-",round($distance,1),"move",$start_lat.",".$start_lon,$end_lat.",".$end_lon]);
							$idle_duration = 0;
						}	
						// $res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td></tr>';
						
					}
			
				}
			}
		} 
	}
	// die;
	// $locations = getGeocodedLocation_bulk($coordinatesList);
	// var_dump($locations);
	// die;
	// $res .= "</tbody></table>";
	$data1=array();
	$data1['data'] = $data;
	$data1['coordinatesList'] = $coordinatesList;
	// $data1['locations'] = $locations;
	$data1['total distance'] = $totaldistance;
	$data1['total stop'] = $totalstop_duration;
	$data1['total idle'] = $totalidle_duration;
	$data1['total driving'] = $totaldriving_duration;
	return $data1;

}

function date_difference_in_seconds($date1, $date2) {
    // Convert dates to Unix timestamps
    $timestamp1 = strtotime($date1);
    $timestamp2 = strtotime($date2);
    
    // Calculate the difference in seconds
    $difference_in_seconds = abs($timestamp2 - $timestamp1);
    
    return $difference_in_seconds;
}
function kmlreport($connection,$vehicle_id,$start_time,$end_time,$dates){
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
				$sub_query  = "select *  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select * from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select * from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select *
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}
	
	$coordinates = [];
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	// $cordia
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			array_push($coordinates,[$row['Y'],$row['X']]);
			// $coordinates[] = $row;
		}
	}else{
		echo "Error executing statement: ";
        print_r(sqlsrv_errors());
        die;
	}

	// var_dump($coordinates);
	// die;
	return $coordinates;
}

function driverscored_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track,$dates,$speedlimit){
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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$overspeedcount=0;
	$excess_idling=0;
	$score = 0;
	$total_distance = 0;
	$grade='NA';
	// $speedlimit=50;
	$mile=array();
	$overspeed = false;
	$lat = -1.0;
	$lon = -1.0;
	$max_speed = 0;
	$last_packet = '';
	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
	$prev_speed = null;
	$prev_time  = '';

	$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{  

			// Distance calculation 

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
							$dis = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $dis;
							$total_distance += $dis;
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
							$dis = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $dis;
							$total_distance += $dis;
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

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

			// Harsh Violation
			if ($row['Ignition'] == 1) {
				if ($prev_speed === null) {
					$prev_speed = $row['Speed'];
					$prev_time = $row['GpsTime']; // Use the DateTime object directly
				} else {
					$current_speed = $row['Speed'];
					$current_time = $row['GpsTime']; // Use the DateTime object directly
			
					$time_diff = $current_time->getTimestamp() - $prev_time->getTimestamp();
					
			
					if (($prev_speed - $current_speed < -20) && $time_diff < 50) {
						$harsh_acc += 1;
						$prev_speed = $current_speed;
						$prev_time = $current_time;
					} else if (($prev_speed - $current_speed > 30) && $time_diff < 50) {
						$harsh_brake += 1;
						$prev_speed = $current_speed;
						$prev_time = $current_time;
					}
				}
			}
			// if($row['Ignition'] == 1 ){
			
			// 	if($prev_speed==null){
			// 		$prev_speed = $row['Speed'];
			// 		$prev_time = $row['GpsTime'];
					
					
			// 	}
			// 	else{

			// 		echo strtotime($row['GpsTime']->format('d/m/Y H:i:s')) - strtotime($prev_time->format('d/m/Y H:i:s'));
			// 		die;
			// 		if(($prev_speed - $row['Speed']<-20) && (strtotime($row['GpsTime']->format('d/m/Y H:i:s')) - strtotime($prev_time->format('d/m/Y H:i:s'))) < 50){
						
			// 			$prev_speed = $row['Speed'];
			// 			$prev_time = $row['GpsTime'];
			// 			$harsh_brake+=1;
			// 		}
			// 		else if(($prev_speed - $row['Speed']>30) && (strtotime($row['GpsTime']->format('d/m/Y H:i:s')) - strtotime($prev_time->format('d/m/Y H:i:s'))) < 50){
			// 			$prev_speed = $row['Speed'];
			// 			$prev_time = $row['GpsTime'];
			// 			$harsh_acc+=1;
			// 		}
			// 	}

				
			// }




		}
	}
	


	
	$allow_event_km=0.02/100; // 0.2
	$dis = $total_distance*$allow_event_km; // 105.8
	$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling+$seat_belt; //6
	if($sum>0){
		$div = $sum / $dis;
		$score = 10/$div;
	}
	else{
		$score = 10;
	}


	$grade = "";

	if($score>=8 && $score<=10){
		$grade="Excellent";
	}
	else if($score>=6 && $score<8){
		$grade="Good";
	}
	else if($score>=4 && $score<6){
		$grade="Average";
	}
	else if($score>=2 && $score<4){
		$grade="Bad";
	}
	else{
		$grade="Poor";
	}




	$temp = array();
	$temp["harsh_acc"]=$harsh_acc;
	$temp["harsh_brake"]=$harsh_brake;
	$temp["overspeedcount"]=$overspeedcount;
	$temp["excess_idling"]=$excess_idling;
	$temp["seat_belt"]=$seat_belt;
	$temp["total_distance"]=round($total_distance,2);
	$temp["score"]=round($score,2);
	$temp["grade"]=$grade;
	

	return $temp;

	
}


function get_trips_indus($connection,$vehicle_id,$start_time,$end_time,$dates){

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}
	
	// $stmt = sqlsrv_query( $connection, $sub_query); 
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$previoustimestamp=null;
	$data=array();
	$stop_status = false;
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			// 

			if($row['Ignition']==1){
				if($source==false){
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							array_push($data,[$stopstart_time,$stopend_time,$end_location,$end_location,"-","-",seconds2human(round($stop_duration,0)),"-","stop"]);
							// $res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td></tr>';
					
						}
						// $start_time = null;
						// $start_location = null;
						// $end_time = null;
						// $end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
					}
					$source=true;

					if($start_time==null){
						$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$start_location = getGeocodedLocation($row['Y'],$row['X']);
					}
					
					$start_lat = $row['Y'];
					$start_lon = $row['X'];
					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
						}
						
					}

				}
				else{
					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
							$idle_time = null;
						}
						
					}
					else{

						if($idle_time==null){
							$idle_time = $row['GpsTime'];
						}
						else{
							$interval = $row['GpsTime']->diff($idle_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$idle_duration+=$diffInSeconds;
							$idle_time = $row['GpsTime'];
						}

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
					
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{

		
				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						

						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = getGeocodedLocation($row['Y'],$row['X']);
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						$totaldriving_duration+=$driving_duration;
						$totalidle_duration+=$idle_duration;
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];	
						// $res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td></tr>';
						array_push($data,[$start_time,$end_time,$start_location,$end_location,seconds2human(round($driving_duration,0)),seconds2human(round($idle_duration,0)),'-',round($distance,1),"move"]);
		
					}
			
				}
			}
		} 
	}

	if($start_time==null){
		$start_time='-';
		$end_time='-';
		$start_location='-';
		$end_location='-';
	}

	// array_push($data,[$start_time,$end_time,$start_location,$end_location,seconds2human(round($totaldriving_duration,0)),seconds2human(round($totalidle_duration,0)),seconds2human(round($totalstop_duration,0)),round($totaldistance,1),"move"]);
					

	// $res .= "</tbody></table>";
	$data1=array();
	$data1['data'] = $data;
	$data1['total distance'] = $totaldistance;
	$data1['total stop'] = $totalstop_duration;
	$data1['total idle'] = $totalidle_duration;
	$data1['total driving'] = $totaldriving_duration;
	return $data1;

}


function get_calibrateFuelReading($connection_track,$vehicle_id,$start_time,$end_time,$dates,$calibrationData){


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[FuelLevel]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[FuelLevel]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] ,[FuelLevel] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] ,[FuelLevel]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	

	$fuel_pervious = 0;
	$fuel_next = 0;
	$fuel_consumed = 0;
	$fuel_fill = 0;
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$totalfuelconsumed=0;
	$totalfuelfilled=0;
	$previoustimestamp=null;
	$stop_status = false;
	$mile=array();
	$data=array();
	$start_lat1 = 0.0;
	$start_lon1 = 0.0;
	$end_lat1 = 0.0;
	$end_lon1 = 0.0;
	$trips_count=0;
	$total_trips_count=0;
	$date="";
	$trip_enable=false;


	$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			
			if (!array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				if($trip_enable){
					if($trips_count>0){
						$res1 .= '<tr><td>'.$date.'</td><td>'. $trips_count.'</td></tr>';	
						$total_trips_count+=$trips_count;
						$mile[$date] = $trips_count;
					}
					$trip_enable=false;
				}
				$date=$row['GpsTime']->format('d/m/Y');
				$mile[$date]=0;
				
				$trips_count=0;
				$trip_enable=true;
			}

			if($row['Ignition']==1){
				if($source==false){
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							$totalfuelfilled+=$fuel_fill;
							array_push($data,[$stopstart_time,$stopend_time,getGeocodedLocation($end_lat,$end_lon),getGeocodedLocation($end_lat,$end_lon),"-","-",seconds2human(round($stop_duration,0)),"-","0 ltr",round($fuel_fill,2)." ltr","stop"]);
						
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							// $res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td><td>0 ltr</td><td>'.round($fuel_fill,2).' ltr</td></tr>';
							$trips_count+=1;
						}
						$start_time = null;
						$start_location = null;
						$end_time = null;
						$end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;

						$start_lat1 = 0.0;
						$start_lon1 = 0.0;
						$end_lat1 = 0.0;
						$end_lon1 = 0.0;
						
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
						// $fuel_pervious = 0;
						// $fuel_next = 0;
						$fuel_consumed = 0;
						$fuel_fill=0;
					}
					$source=true;
					$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$start_location = getGeocodedLocation($row['Y'],$row['X']);
					$start_lat = $row['Y'];
					$start_lon = $row['X'];

					$start_lat1 = $row['Y'];
					$start_lon1 = $row['X'];



					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					$fuellevel=$row['FuelLevel'];
					// Fuel consumed

					
				
					if($fuel_pervious==0){
						$fuel_pervious = interpolateY( json_decode($calibrationData,true),$fuellevel);
						
						// die;
					}
					else{
						$fuel_next = interpolateY( json_decode($calibrationData,true),$fuellevel);
						$diff_fuel= $fuel_next - $fuel_pervious;
						if($diff_fuel<0){
							$diff_fuel = $diff_fuel * -1;
							$fuel_consumed  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						else if($diff_fuel>=2){
							$fuel_fill  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						
					}


					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
						}
						
					}

				}
				else{
					$fuellevel=$row['FuelLevel'];
					if($fuel_pervious==0){
						$fuel_pervious = interpolateY(json_decode($calibrationData,true),$fuellevel);
						
					}
					else{
						
						$fuel_next = interpolateY(json_decode($calibrationData,true),$fuellevel);
						$diff_fuel= $fuel_next - $fuel_pervious;
						
						if($diff_fuel<0){
							$diff_fuel = $diff_fuel * -1;
							$fuel_consumed  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						else if($diff_fuel>=2){
							$fuel_fill  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						// $fuel_pervious = $fuel_next;
					}


					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
						}
						
					}
					else{

						if($idle_time==null){
							$idle_time = $row['GpsTime'];
						}
						else{
							$interval = $row['GpsTime']->diff($idle_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$idle_duration+=$diffInSeconds;
							$idle_time = $row['GpsTime'];
						}

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
					
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{
				$fuellevel=$row['FuelLevel'];

				
				
				if($fuel_pervious==0){
					
					$fuel_pervious = interpolateY( json_decode($calibrationData,true),$fuellevel);
				
					// die;
				}
				else{
					
					$fuel_next = interpolateY( json_decode($calibrationData,true),$fuellevel);
					$diff_fuel= $fuel_next - $fuel_pervious;
					if($diff_fuel<0){
						$diff_fuel = $diff_fuel * -1;
						$fuel_consumed  += $diff_fuel;
						$fuel_pervious = $fuel_next;
					}
					else if($diff_fuel>=2){
						$fuel_fill  += $diff_fuel;
						$fuel_pervious = $fuel_next;
					}
					// $fuel_pervious = $fuel_next;
				}


				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						// die;

						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = getGeocodedLocation($row['Y'],$row['X']);
						$end_lat = $row['Y'];
						$end_lon = $row['X'];

						$end_lat1 = $row['Y'];
						$end_lon1 = $row['X'];


						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						$totaldriving_duration+=$driving_duration;
						$totalidle_duration+=$idle_duration;
						$totalfuelconsumed+=$fuel_consumed;
						$totalfuelfilled+=$fuel_fill;
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];	
						array_push($data,[$start_time,$end_time,getGeocodedLocation($start_lat1,$start_lon1),getGeocodedLocation($end_lat1,$end_lon1),seconds2human(round($driving_duration,0)),seconds2human(round($idle_duration,0)),"-",round($distance,1),round($fuel_consumed,2)." ltr",round($fuel_fill,2)." ltr","move"]);
						// $res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td><td>'.round($fuel_consumed,2).' ltr</td><td>'.round($fuel_fill,2).' ltr</td></tr>';
						$trips_count+=1;
						// $fuel_pervious = 0;
						// $fuel_next = 0;
						$fuel_consumed = 0;
						$fuel_fill=0;

					}
				}
			}
		} 

	
		$data1=array();
		$data1['data'] = $data;
		$data1['total distance'] = $totaldistance;
		$data1['total stop'] = $totalstop_duration;
		$data1['total idle'] = $totalidle_duration;
		$data1['total fuel consumed'] = $totalfuelconsumed;
		$data1['total fuel filling'] = $totalfuelfilled;
		$data1['total driving'] = $totaldriving_duration;
		return $data1;

	}

}

function get_daywise_mileage_trip($connection,$vehicle_id,$start_time,$end_time,$dates,$reg)
{
	$data=array();
	global $distance,$fuel_prices,$fuel_avg_array;
	$mile =array();
	$s = explode(" ",$start_time);

	$okr_list = [
		"OKR-FL-01",
		"OKR-FL-04",
		"OKR-FL-05",
		"OKR-FL-06",
		"OKR-FL-11",
		"OKR-FL-10",
		"OKR-FL-03",
		"OKR-FL-02",
		"OKR-FL-12",
		"OKR-FL-13",
		"OKR-TL-02",
		"OKR-TL-01",
		"OKR-TL-06",
		"OKR-TL-05",
		"OKR-TL-08",
		"OKR-TL-04",
		"OKR-TL-03",
		"OKR-TL-07",
		"OKR-DC-01",
		"OKR-DC-02"
	];
	
	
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
	$data=array();

	
	// $stmt = sqlsrv_query( $connection, $sub_query);  
	
	$distance = 0.0;
	
	$lat = -1.0;
	$lon = -1.0;
	$gps="";
	$dis=0;
	// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
	$count=0;
	$total_summ=0;
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{  

			if (in_array($reg, $okr_list)) {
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
							
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							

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
							
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
								
							
							$lat = $row['Y'];
							$lon = $row['X'];
							
						}
					}		

				}
			}
			else{
				if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
				{
					
					if($row['Ignition'] > 0){
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							

							$lat = $row['Y'];
							$lon = $row['X'];
						}
					}				
				}
				else
				{
					if($row['Ignition'] > 0){
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
								
							
							$lat = $row['Y'];
							$lon = $row['X'];
							
						}
					}		

				}
			}
		
		
		}
	}

	
		

	if ($fuel_avg_array['petrol'] != 0)
	{
		array_push($data,[round($total_summ,2),round(($total_summ/$fuel_avg_array['petrol']),2),round(($total_summ/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2)]);
		
	}
	else if ($fuel_avg_array['diesel'] != 0)
	{
		array_push($data,[round($total_summ,2),round(($total_summ/$fuel_avg_array['diesel']),2),round(($total_summ/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2)]);
		
	}
	else if ($fuel_avg_array['cng'] != 0)
	{
		array_push($data,[round($total_summ,2),round(($total_summ/$fuel_avg_array['cng']),2),round(($total_summ/$fuel_avg_array['cng'])*$fuel_prices['cng'],2)]);
	
	}
	else
	{
		array_push($data,[round($total_summ,2),"0","0"]);
		
	}


	return $data;
}

function get_daywise_mileage($connection,$connection_crm,$vehicle_id,$start_time,$end_time,$dates)
{
	$data=array();
	global $distance,$fuel_prices,$fuel_avg_array;
	$mile =array();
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
	$data=array();

	
	// $stmt = sqlsrv_query( $connection, $sub_query);  
	
	$distance = 0.0;
	
	$lat = -1.0;
	$lon = -1.0;
	$gps="";
	$dis=0;
	// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
	$count=0;
	$calibration = get_vehicle_sensor($connection_crm,$vehicle_id);
	$calibration = json_decode($calibration, true);
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	$prevFuelLiters = null;
	$fuel_burn_per_day = [];
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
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
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}


			if ($calibration != null && $row['FuelLevel'] != null) {

				$dateKey = $row['GpsTime']->format('d/m/Y');
				$currentFuelLiters  = interpolateY($calibration, $row['FuelLevel']);
				
				if (!isset($fuel_burn_per_day[$dateKey])) {
					$fuel_burn_per_day[$dateKey] = 0;
					$prevFuelLiters = null;
				}

				   // If we have a previous reading
				if ($prevFuelLiters !== null) {

					 if ($prevFuelLiters > $currentFuelLiters) {

						$burn = $prevFuelLiters - $currentFuelLiters;
						// if($burn > 100){
						// 	echo $row['FuelLevel'] . " - " . $currentFuelLiters . " - " . $prevFuelLiters ." - ". $row['GpsTime']->format('d/m/Y H:i:s')."\n";
						// 	die;
						// }
						// echo $burn ."\n";

						// Optional noise filter
						if ($burn > 0.1 && $burn < 0.9) { // Assuming burn less than 100 liters between readings
							$fuel_burn_per_day[$dateKey] += $burn;
						}
						// $fuel_burn_per_day[$dateKey] += $burn;
						$prevFuelLiters = $currentFuelLiters;
					}
				}

				// Update previous fuel
				$prevFuelLiters = $currentFuelLiters;
			}
		
		
		}
	}

	foreach($mile as $x => $x_value) {
		

	if ($fuel_avg_array['petrol'] != 0)
		{
		array_push($data,[$x, round($x_value,2),round(isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['petrol'], 2),round((isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['petrol']) * $fuel_prices['petrol'], 2)]);
		$distance += round($x_value,2);
		}
		else if ($fuel_avg_array['diesel'] != 0)
		{
			array_push($data,[$x, round(isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['diesel'], 2),round((isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['diesel']) * $fuel_prices['diesel'], 2)]);
			$distance += round($x_value,2);
		}
		else if ($fuel_avg_array['cng'] != 0)
		{
			array_push($data,[$x, round(isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['cng'], 2),round((isset($fuel_burn_per_day[$x]) ? $fuel_burn_per_day[$x] : $x_value/$fuel_avg_array['cng']) * $fuel_prices['cng'], 2)]);
			$distance += round($x_value,2);
		}
		else
		{
			array_push($data,[$x, round($x_value,2),"0","0"]);
			$distance += round($x_value,2);
		}


	}


	var_dump($data);
	die;

	return $data;
}

// function get_daywise_mileage($connection,$vehicle_id,$start_time,$end_time,$dates)
// {
// 	$data=array();
// 	global $distance,$fuel_prices,$fuel_avg_array;
// 	$mile =array();
// 	$s = explode(" ",$start_time);

							
// 	$e = explode(" ",$end_time);

// 	$count = count($dates);
	
// 	$sub_query="";
// 	$params = array();
// 	for ($i=0;$i<$count;$i++){
// 		if ($i==0){
// 			if($count==1){

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
// 				array_push( $params,$end_time);
// 			}
// 			else{

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$start_time);
				
// 			}

// 		}
// 		else if ($i==$count-1){
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

// 			array_push( $params,$vehicle_id);
// 			array_push( $params,$end_time);
// 		}
// 		else{
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
// 			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
// 			array_push( $params,$vehicle_id);
			

// 		}

// 	}
// 	$data=array();

	
// 	// $stmt = sqlsrv_query( $connection, $sub_query);  
	
// 	$distance = 0.0;
	
// 	$lat = -1.0;
// 	$lon = -1.0;
// 	$gps="";
// 	$dis=0;
// 	// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
// 	$count=0;
// 	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
// 	if($stmt && sqlsrv_execute($stmt))
// 	{ 
// 		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
// 		{  


// 			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
// 			{
				
// 				if($row['Speed'] > 0){
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
// 						}

// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 				}				
// 			}
// 			else
// 			{
// 				if($row['Speed'] > 0){
// 					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							
// 						}
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
						
// 					}
// 				}		

// 			}
		
		
// 		}
// 	}

// 	foreach($mile as $x => $x_value) {
		

// 		if ($fuel_avg_array['petrol'] != 0)
// 				{
// 				array_push($data,[$x, round($x_value,2),round(($x_value/$fuel_avg_array['petrol']),2),round(($x_value/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2)]);
// 				$distance += round($x_value,2);
// 				}
// 				else if ($fuel_avg_array['diesel'] != 0)
// 				{
// 					array_push($data,[$x, round($x_value,2),round(($x_value/$fuel_avg_array['diesel']),2),round(($x_value/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2)]);
// 					$distance += round($x_value,2);
// 				}
// 				else if ($fuel_avg_array['cng'] != 0)
// 				{
// 					array_push($data,[$x, round($x_value,2),round(($x_value/$fuel_avg_array['cng']),2),round(($x_value/$fuel_avg_array['cng'])*$fuel_prices['cng'],2)]);
// 					$distance += round($x_value,2);
// 				}
// 				else
// 				{
// 					array_push($data,[$x, round($x_value,2),"0","0"]);
// 					$distance += round($x_value,2);
// 				}


// 		}

	
// 	return $data;
// }


function get_alert_report($connection_crm, $vehicle_id, $st, $et) {
    $data = [];
	$sub_query = "Select * from ERP_Tracking.dbo.SC_zone 
	WHERE vehicleid in ($vehicle_id) AND alertentrytime >= ? AND alertentrytime <= ? 
	ORDER BY alertentrytime desc";
	$parms = array($st, $et);
    $stmt = sqlsrv_prepare($connection_crm, $sub_query, $parms);

    if (sqlsrv_execute($stmt)) {
        $data = [];
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $data[] = [
                "vehiclenumber" => $result['vehiclenumber'],
                "zonename" => $result['zonename'],
                "alertentrytime" => isset($result['alertentrytime']) ? $result['alertentrytime']->format('Y-m-d H:i:s') : null,
            ];
        }
    } else {
        echo "Error in statement execution.\n";  
        die( print_r( sqlsrv_errors(), true));  
    }
    return $data;
}


function getOverspeedingReport($connection,$objectid,$st,$et,$speedlimit,$vehicle_id,$dates)
{
    // $mileages =array();
    // echo "OK";die;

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;
    $table = "";
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 AND MD.Value = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

	$data=array();

	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		$lat = -1.0;
        $lon = -1.0;
        $overspeed = false;
        $trips = array();
        $overspeeding_trip = array();
		$duration = 0;
		$os_count=0;
		$max_speed = 0;
		$starttime="";
		$endtime="";
		$startlat = -1;
		$startlon = -1;
		$endlat = -1;
		$endlon = -1;
		$duration = 0;
		$os_count=0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
            if ($row['Speed'] >= $speedlimit && !$overspeed) //overspeed start
                {
                    $overspeed = true;
                    $overspeeding_trip = array();
					
					$max_speed = $row['Speed'];
					$starttime=$row['GpsTime'];
					$endtime=$row['GpsTime'];

					$startlat = $row['Y'];
					$startlon = $row['X'];
					$endlat =  $row['Y'];
					$endlon = $row['X'];


                    // array_push($overspeeding_trip  , $row);
                    //print_r($row);
                    //echo"<br>";
                }
            else if($row['Speed'] < $speedlimit && $overspeed) // overspeed end
                {
                    // echo "Overspeed Trip<br>";
                    // var_dump($overspeeding_trip);

					$dur = getDatetimeDifference($starttime , $endtime);
					// $table .= '<tr><td>'.$starttime->format('d/m/Y H:i:s A').'</td><td>'.$endtime->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($startlat,$startlon).'</td><td>'.getGeocodedLocation($endlat,$endlon).'</td><td>'.seconds2human($dur).'</td><td>'.$max_speed.' km/hr</td></tr><br>';
					array_push($data,[$starttime->format('d/m/Y H:i:s A'),$endtime->format('d/m/Y H:i:s A'),getGeocodedLocation($startlat,$startlon),getGeocodedLocation($endlat,$endlon),seconds2human($dur),$max_speed.' km/hr']);
					$duration += $dur;
					$os_count+=1;

					$max_speed = 0;
					$starttime="";
					$endtime="";
					$startlat = -1;
					$startlon = -1;
					$endlat = -1;
					$endlon = -1;



                    // array_push($trips,$overspeeding_trip);
                    // echo "<br>";
                    $overspeed = false;
                }
            else if($row['Speed'] > $speedlimit && $overspeed)
                {
					if($row['Speed']>$max_speed){
						$max_speed = $row['Speed'];
					}
					$endlat =  $row['Y'];
					$endlon = $row['X'];
					$endtime=$row['GpsTime'];
                    // array_push($overspeeding_trip  , $row);

                }  
        } 
			
			if ($table!=""){

				$temp=array();
				$temp['data'] = $data;
				$temp['Total duration'] = seconds2human($duration);
				$temp['Total Overspeed'] = $os_count;

				return $temp;
				// return $table.'<tr>
				// 	<td colspan="6"></td>
				// </tr>
				
				// <tr>
				
				// 	<td colspan="2" class="Total">'.seconds2human($duration).'</td>
				// 	<td colspan="2" class="Total">Total Overspeed: '.$os_count.'</td>
				// 	<td colspan="2"></td>
				// </tr>';
			}
			else{
				$temp=array();
				$temp['data'] = $data;
				$temp['Total duration'] = seconds2human($duration);
				$temp['Total Overspeed'] = $os_count;

				return $temp;
			}
		

			// return $mileages;
		}   
		else   
		{  
			echo "Error in statement execution.\n";  
			die( print_r( sqlsrv_errors(), true));  
		}  

    
 
 }


 function getNotifications($connection,$vehicle_id,$st,$et,$connection_crm){

	// $V_id = explode(',',$vehicle_id);
	$vehicle_reg=array();

	$query="select VEH_REG from ERP_Tracking.dbo.VEHICLES where V_ID in ($vehicle_id)";
	$result = sqlsrv_query($connection_crm, $query);
	if ($result === false) {
		die(print_r(sqlsrv_errors(), true));
	} else {
		while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){
			array_push($vehicle_reg,$row['VEH_REG']);
		}
	}

	$veh_search_string = '';
	foreach ($vehicle_reg as $veh)
	{	
		$veh_search_string.="'".$veh."',";
	}
	$veh_search_string = substr($veh_search_string, 0, -1);




	$query="
		SELECT [NotificationId]
       ,[EntryDate]
       ,[SentDate]
       ,[AppLoginId]
       ,[NotificationText]
       ,[NotificationTypeId]
       ,[NotificationTitle]
       ,[Response]
       ,[VehicleRegistration]
       ,[RecvDate]
   FROM [MobileApp].[dbo].[Notifications] WITH (NOLOCK) where VehicleRegistration in ($veh_search_string) and EntryDate>= '$st' and EntryDate<= '$et'  order by NotificationId Asc
	";

	$result = sqlsrv_query($connection, $query);

	if ($result === false) {
		die(print_r(sqlsrv_errors(), true));
	} else {
		// $cl_id=0;
		$count=0;
		$detail=array();
		$notificationTexts = array();
		$notificationText= '';
		while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){
			$notificationText =  $row['NotificationText'];
			if (!in_array($notificationText, $notificationTexts)) {
				$temp=array();
				$temp['VehicleRegistration'] =  $row['VehicleRegistration'];
				$temp['NotificationText'] = $row['NotificationText'];
				$temp['NotificationTitle'] = $row['NotificationTitle'];
				array_push($detail,$temp);
				$notificationTexts[] = $notificationText;
			}
		}
		
		
	}

	$response['detail']=$detail;
	return $response;
}

 
function getAlarmAert($connection,$vehicle_id,$st,$et){
	$query="
		SELECT *
		FROM [AutoCalls].[dbo].[CallDetails] where VehicleId in ($vehicle_id) AND LogTime >= '$st' and LogTime <= '$et'  order by CLId Asc
	";



	$result = sqlsrv_query($connection, $query);
	$total_battery=0;
	$total_nogo=0;

    // Check if the query was successful
    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {


        $result = sqlsrv_query($connection, $query);

        if ($result === false) {
            die(print_r(sqlsrv_errors(), true));
        } else {
            // $cl_id=0;
            $count=0;
            $detail=array();
           
            while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){
                $max_zone_id = $row['CLId'];
                $count+=1;
                $temp=array();
                $basename = basename($row['SoundFile']); // Gets "batterytempering_1699689083_BYA581.wav"
                $parts = explode('_', $basename);
                $alert = $parts[0];
                if($alert!='latenightcall'){
                   
    
                    if($row['AlertType']==2){
     
                    
                     $query1="
                         SELECT [WarningId]
                             ,[VehicleId]
                             ,[ZoneName]
                         FROM [Tracking].[dbo].[ConsoleWarning] where MessageText like '%Left%' and WarningId = ".$row['AlertId']."
                     ";
                     
                     $result1 = sqlsrv_query($connection, $query1);
                     $row1=sqlsrv_fetch_array( $result1, SQLSRV_FETCH_ASSOC);
                     if($row1!=Null){
						$total_nogo+=1;
						$temp['Alertdata'] = $alert;
						$temp['RegNum'] = $row['RegNum'];
						$temp['AlertType'] = $row['AlertType'];
						$temp['Alert'] = "Left zone ".$row1['ZoneName'];
						$temp['PhoneNumber'] = $row['PhoneNumber'];
						$temp['Callstatus'] = $row['CallStatus'];
						array_push($detail,$temp);
                     }
                 }
                 else{
					$total_battery+=1;
					$temp['Alertdata'] = $alert;
					$temp['RegNum'] = $row['RegNum'];
					$temp['AlertType'] = $row['AlertType'];
					$temp['Alert'] = 'Battery Tempering';
					$temp['PhoneNumber'] = $row['PhoneNumber'];
					$temp['Callstatus'] = $row['CallStatus'];
					array_push($detail,$temp);

				
                 }
                }
            }
			
			
        }
    } 
	$response['detail']=$detail;
	$response['total_nogo']=$total_nogo;
	$response['total_battery']=$total_battery;
	return $response;
}

 function getEventsReport($connection, $objectid, $st, $et) {
	global $ignition,$battery,$overspeed;
    $tsql = " Select [EventLogId]
		,[VehicleId]
		,[ObjectId]
		,[Name]
		,[Value]
		,[GpsTime]
		,[Speed]
		,[Altitude]
		,[X]
		,[Y]
		,[Angle]
		,[Satelites]
		,[ServerTime] From [Tracking].[dbo].[EventLog]
		WHERE ObjectId = ?  AND GpsTime >= ? AND GpsTime <= ? order by GpsTime Asc ";  
  
    /* Execute the query. */  
	$data=array();
	$params=array($objectid,$st,$et);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			if (stristr($row['Name'],"Ignition") > NULL)
			{
				$ignition += 1;
				array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$row['Name'] , getGeocodedLocation($row['Y'],$row['X'])]);
				// $response .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$row['Name'].'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a></td></tr>';
			}
			else if (stristr($row['Name'],"FMB Battery") != NULL)
			{
				$battery += 1;
				array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$row['Name'] , getGeocodedLocation($row['Y'],$row['X'])]);
			}
			
		}  
		$temp=array();
		$temp['data']=$data;
		return $temp;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}   
}

function getEventsReportBulk($connection, $objectIds, $st, $et) {
    global $ignition, $battery, $overspeed;
    
    // --- Step 1: Build dynamic placeholders for SQL ---
    $placeholders = implode(',', array_fill(0, count($objectIds), '?'));
    $tsql = "
        SELECT [EventLogId], [VehicleId], [ObjectId], [Name], [Value],
               [GpsTime], [Speed], [Altitude], [X], [Y], [Angle],
               [Satelites], [ServerTime]
        FROM [Tracking].[dbo].[EventLog]
        WHERE ObjectId IN ($placeholders)
          AND GpsTime >= ? AND GpsTime <= ?
        ORDER BY GpsTime ASC
    ";
    
    // --- Step 2: Prepare parameters ---
    $params = array_merge($objectIds, [$st, $et]);
    
    $data = [];
    $coordinates = [];
    $rows = [];
    
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
    if ($stmt && sqlsrv_execute($stmt)) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $objectId = $row['ObjectId'];
            $name = $row['Name'];

            if (!isset($counts[$objectId])) {
                $counts[$objectId] = [
                    'ignition' => 0,
                    'battery' => 0,
                    'overspeed' => 0
                ];
            }
			if (stripos($name, "Ignition") !== false) $counts[$objectId]['ignition']++;
            if (stripos($name, "FMB Battery") !== false) $counts[$objectId]['battery']++;
            // Store coordinate info indexed by object ID and internal index
            $coordinates[] = [
                'lat' => $row['Y'],
                'lng' => $row['X'],
                'vId' => "1" // required by your API, not for mapping
            ];

            $rows[] = [
                'objectId' => $objectId,
                'lat' => $row['Y'],
                'lng' => $row['X'],
                'date' => $row['GpsTime']->format('d/m/Y H:i A'),
                'Name' => $row['Name'],
                'location' => ''
            ];
        }

        // --- Step 3: Call bulk geo API once ---
        $locationData = [];
        if (!empty($coordinates)) {
            $ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => $coordinates]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            $apiResponse = curl_exec($ch);
            curl_close($ch);
            
            $decoded = json_decode($apiResponse, true);
            if (!empty($decoded['locations'])) {
                foreach ($decoded['locations'] as $i => $loc) {
					$locationMap[$i] = $loc;  // no ['address']
				}
            }
        }

		foreach ($rows as $i => &$r) {
			$key = "{$r['lat']},{$r['lng']}";
			$r['location'] = $locationMap[$key] ?? 'Unknown location';
		}
		unset($r);
		// --- Step 4: Organize data by object ID ---
		foreach ($rows as $r) {
			$objectId = $r['objectId'];
			 if (!isset($data[$objectId])) {
                // use existing $counts or defaults
                $data[$objectId] = [
                    'data' => [],
                    'ignition' => $counts[$objectId]['ignition'] ?? 0,
                    'battery' => $counts[$objectId]['battery'] ?? 0,
                ];
            }
			$data[$objectId]['data'][] = $r;
		}
		return $data;

    } else {
        echo "Error in statement execution.\n";
        die(print_r(sqlsrv_errors(), true));
    }
}

function get_stopover_report($connection,$objectid, $st, $et,$vehicle_id,$dates)
{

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}



    $res = '<table>
                <thead>
                    <tr>
                        <th scope="col">
                            Start Date 
                        </th>
                        <th scope="col">
                               End Date      
                        </th>
                        <th scope="col">
                            Location 
                        </th>
                        <th scope="col">
                            Duration
                        </th>
                        <th scope="col">
                            View
                        </th>
                    </tr>
                 </thead>
          <tbody id="data">';
        //<!--<br/><span class="span">hh:mm:ss</span>-->
        //SQL query to fetch data 
		// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.VisibleSatelites <> 0 AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";
        // $stmt = sqlsrv_query($connection, $sub_query); 

	$stopovers=array();
	$startdate="";
	$enddate="";
	$tempdate="";
	$flag='';
	$duration=0.0;
	$stopover=0;
	$isfirstrecord=true;
	$latitude=-1;
	$longitude=-1;
	$location='';
	$isFirstStopOver=true;
	$wasIgnitionOn=true;
	/*These are totals for each object(car) for all dates */
	$total_duration=0.0; $total_stopovers=0;
	$record_exists=false;
	$data=array();
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
			$record_exists=true;

			if ($startdate == "" and $enddate ==""){
				$startdate=$row['GpsTime']->format('d/m/Y h:i:sa');
				$enddate=$row['GpsTime']->format('d/m/Y h:i:sa');
				$tempdate=$row['GpsTime']->format('d/m/Y h:i:sa');
			}

			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$stopovers))
			{
				$stopovers[$row['GpsTime']->format('d/m/Y')]=0.0;
				
				if($isfirstrecord)
				{
					$isfirstrecord=false;
				}
				else
				{
					$total_duration+=$duration;
					$total_stopovers+=$stopover;
					/**Adding duration for the last stop packet for a date */
					if(!$wasIgnitionOn)
					{
						$interval = $row['GpsTime']->diff($tempdate);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  
						$duration+=$diffInSeconds;
					}
					/*************************************************/
					if ($startdate!=null and $enddate!=null){

						
						
						// var_dump($enddate);
						// die;
						// $res.='<tr><td>'.$startdate.
						// 		'</td><td>'.$enddate.
						// 		'</td><td>'.$location.
						// 		'</td><td>'.seconds2human(($duration)).
						// 		'</td><td>'.'<a href="https://www.google.com/maps/search/?api=1&query='.$latitude.','.$longitude.'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a>'.'</td></tr>';
						
						
						array_push($data,[$startdate,$enddate,$location,seconds2human(($duration))]);
						
						$stopover=0; $duration=0.0;
						$longitude=-1; $latitude=-1;
						$wasIgnitionOn=true;
						$startdate="";
						$enddate="";
						$isFirstStopOver=true;
					}
				}
			}
			if($flag=='stop')
			{
				
				if($isFirstStopOver)
				{
					$isFirstStopOver=false;
					$startdate=$tempdate->format('d/m/Y h:i:sa');

				}
				$interval = $row['GpsTime']->diff($tempdate);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  
				$duration+=$diffInSeconds;
			}
			$tempdate=$row['GpsTime'];
			if($row['Ignition']==0 && $row['Speed']==0)
			{
				$flag='stop';
				if($wasIgnitionOn)
				{
					$stopover+=1;
					$enddate=$row['GpsTime']->format('d/m/Y h:i:sa');
					$latitude=$row['Y']; $longitude=$row['X'];
					$location=getGeocodedLocation($latitude,$longitude);
					$wasIgnitionOn=false;

				}
			}
			if($row['Ignition']==1)
			{
				$flag='idle/driving';
				$wasIgnitionOn=true;
			}

		} #while loop end
	}

	if($record_exists)
	{
		/**LAST DATE RECORD */
		$total_duration+=$duration;
		$total_stopovers+=$stopover;
		
		array_push($data,[$startdate,$enddate,$location,seconds2human(($duration))]);
	}
					


	// $res.="</tbody></table>";

	$result=['data'=>$data,'total_duration'=>$total_duration,'total_stop'=>$total_stopovers];
	return $result;

}

function get_movement_track($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance;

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	$mileages =array();
	$mile=array();
	$data=array();
	
	// $stmt = sqlsrv_query( $connection, $sub_query);  
		$res = '<table>
		<thead>
			<tr>
			<th scope="col">
				Start Date <br/><span class="span">dd/mm/yy</span>
			</th>
			<th scope="col">
				Ignition
			</th>
			<th scope="col">
				Speed <br/> <span class="span">Km/Hr</span>
			</th>
			<th scope="col">
				Status
			</th>
			<th scope="col">
				Location
			</th>
			<th scope="col">
				Latitude
			</th>
			<th scope="col">
				Longitude
			</th>
			<th scope="col">
				Distance <br/><span class="span">km</span>
			</th>
			</tr>
		</thead>
		<tbody id="data">';
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		$distance = 0.0;
		$lat = -1.0;
		$lon = -1.0;
		$TempRecord="";
		$TempRecordarray=array();
		$WasPreviouslyOn=false;
		$OnCheck=0;
		$IsFirstRecord=true;
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  

			// echo $row['Ignition'].'-';
			$status="";
			$ignition = "";
			if ($row['Ignition'] == 1 && $row['Speed'] == 0)
			{
				$status = "Idle";
				$ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
				
			}
			else if ($row['Ignition'] == 1 && $row['Speed'] > 0)
			{
				$status = "Moving";
				$ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
			}
			else if ($row['Ignition'] == 0)
			{
				$status = "Stop";
				$ignition = "OFF";
				$location = getGeocodedLocationMovement($row['Y'],$row['X']);
				$TempRecord='<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.$location.'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
				$TempRecordarray['GpsTime'] = $row['GpsTime']->format('d/m/Y H:i A');
				$TempRecordarray['ignition'] = $ignition;
				$TempRecordarray['Speed'] =$row['Speed'];
				$TempRecordarray['status'] = $status;
				$TempRecordarray['location'] = $location;
				$TempRecordarray['Y'] = $row['Y'];
				$TempRecordarray['X'] = $row['X'];
				$TempRecordarray['distance'] = round($distance,2);
				
				array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,$location,$row['Y'] ,$row['X'] , round($distance,2)]);
				// echo 'debug 3';
				
				if($WasPreviouslyOn)
				{
					#check if previous record as ON
					#If(true) Then the current False record will be written
					$WasPreviouslyOn=false;
				}
				else
				{
					if($IsFirstRecord)
					{
						$IsFirstRecord=false;
					}
					else
					{
						// echo 'debug 8';
						$TempRecord="";
						$TempRecordarray=array();
						// continue;
					}
					
					
				}
			}

			if($OnCheck==1)
			{
				$res.=$TempRecord;
			
				
				array_push($data,[$TempRecordarray['GpsTime'],$TempRecordarray['ignition'],$TempRecordarray['Speed'],$TempRecordarray['status'],$TempRecordarray['location'],$TempRecordarray['Y'] ,$TempRecordarray['X'] ,  $TempRecordarray['distance']]);
				
				// echo 'debug 4';
				// var_dump($data);
				// die;
				$TempRecord="";
				$TempRecordarray=array();
				$OnCheck=0;
			}


			// $res .= "<tr><td>".$row['GpsTime']->format('d/m/Y H:i A')."</td><td>".$ignition."</td><td>".$status."</td><td>".$row['VectorSpeed']."</td><td>".getGeocodedLocation($row['Y'],$row['X'])."</td><td>".$row['Y']."</td><td>".$row['X']."</td><td>".round($distance,2)."</td></tr>";
			// $res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
			$location = getGeocodedLocationMovement($row['Y'],$row['X']);
			array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,$location,$row['Y'] ,$row['X'] , round($distance,2)]);
			// var_dump($data);
			// echo 'debug 5';
			// var_dump($data);
			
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
							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
							$distance += $d;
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
							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
							$distance += $d;
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}
			
		}  
	//    print_r($distance);
		$temp=array();
		$temp['data']=$data;
		// die;
		return $temp;
		// return $res."</tbody></table>";
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	} 

    
 
}

function get_movement_track_API($objectid,$st,$et,$vehicle_id,$dates,$min){
	global $distance;
    $fastapi_url = "http://192.168.20.244:999/movement-track";
    $params = http_build_query([
        'object_id' => $objectid,
        'start_time' => $st,
        'end_time' => $et,
        'vehicle_id' => $vehicle_id,
        'dates' => json_encode($dates),
		'min'=>$min
    ]);
    
    // $response = file_get_contents($fastapi_url . '?' . $params);
    // $body = json_decode($response, true);

	$url = $fastapi_url . '?' . $params; 
	$url = html_entity_decode($url, ENT_QUOTES, 'UTF-8');
	$ch = curl_init($url);
	curl_setopt_array($ch, [
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 300,          // allow heavy data
		CURLOPT_HTTPHEADER => ['Accept: application/json'],
	]);

	$response = curl_exec($ch);

	if ($response === false) {
		die('CURL error: ' . curl_error($ch));
	}

	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);

	if ($httpCode !== 200) {
		die("FastAPI error HTTP $httpCode");
	}

	$body = json_decode($response, true);

	if (json_last_error() !== JSON_ERROR_NONE) {
		die('JSON decode error: ' . json_last_error_msg());
	}

	return $body;
}


function get_movement_track_fuel_API($objectid,$st,$et,$vehicle_id,$dates,$min){
	global $distance;
    $fastapi_url = "http://192.168.20.244:999/movement-track";
    $params = http_build_query([
        'object_id' => $objectid,
        'start_time' => $st,
        'end_time' => $et,
        'vehicle_id' => $vehicle_id,
        'dates' => json_encode($dates),
		'min'=>$min
    ]);
    
    $response = file_get_contents($fastapi_url . '?' . $params);
    $body = json_decode($response, true);
	return $body;
}


// function get_movement_track($connection,$objectid,$st,$et,$vehicle_id,$dates)
// {
// 	global $distance;

// 	$s = explode(" ",$st);
								
// 	$e = explode(" ",$et);

// 	$count = count($dates);
// 	$sub_query="";
// 	$params = array();
// 	for ($i=0;$i<$count;$i++){
// 		if ($i==0){
// 			if($count==1){

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
// 				,[HarshAccel]
// 				,[HarshCorner]
// 				,[SeatBelt]  from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$st);
// 				array_push( $params,$et);
// 			}
// 			else{

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
// 				,[HarshAccel]
// 				,[HarshCorner]
// 				,[SeatBelt]  from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$st);
				
// 			}

// 		}
// 		else if ($i==$count-1){
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
// 			,[HarshAccel]
// 			,[HarshCorner]
// 			,[SeatBelt]  from 
// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

// 			array_push( $params,$vehicle_id);
// 			array_push( $params,$et);
// 		}
// 		else{
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
// 			,[HarshAccel]
// 			,[HarshCorner]
// 			,[SeatBelt] 
// 			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
// 			array_push( $params,$vehicle_id);
			

// 		}

// 	}


// 	$mileages =array();
// 	$mile=array();
// 	$data=array();
	
// 	// $stmt = sqlsrv_query( $connection, $sub_query);  
// 		$res = '<table>
// 		<thead>
// 			<tr>
// 			<th scope="col">
// 				Start Date <br/><span class="span">dd/mm/yy</span>
// 			</th>
// 			<th scope="col">
// 				Ignition
// 			</th>
// 			<th scope="col">
// 				Speed <br/> <span class="span">Km/Hr</span>
// 			</th>
// 			<th scope="col">
// 				Status
// 			</th>
// 			<th scope="col">
// 				Location
// 			</th>
// 			<th scope="col">
// 				Latitude
// 			</th>
// 			<th scope="col">
// 				Longitude
// 			</th>
// 			<th scope="col">
// 				Distance <br/><span class="span">km</span>
// 			</th>
// 			</tr>
// 		</thead>
// 		<tbody id="data">';
// 	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
// 	if($stmt && sqlsrv_execute($stmt))
// 	{ 
// 		$distance = 0.0;
// 		$lat = -1.0;
// 		$lon = -1.0;
// 		$TempRecord="";
// 		$TempRecordarray=array();
// 		$WasPreviouslyOn=false;
// 		$OnCheck=0;
// 		$IsFirstRecord=true;
// 		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
// 		{  

// 			// echo $row['Ignition'].'-';
// 			$status="";
// 			$ignition = "";
// 			if ($row['Ignition'] == 1 && $row['Speed'] == 0)
// 			{
// 				$status = "Idle";
// 				$ignition = "ON";
// 				$WasPreviouslyOn=true;
// 				if($TempRecord!="")
// 				{
// 					$OnCheck=1;
// 				}
				
// 			}
// 			else if ($row['Ignition'] == 1 && $row['Speed'] > 0)
// 			{
// 				$status = "Moving";
// 				$ignition = "ON";
// 				$WasPreviouslyOn=true;
// 				if($TempRecord!="")
// 				{
// 					$OnCheck=1;
// 				}
// 			}
// 			else if ($row['Ignition'] == 0)
// 			{
// 				$status = "Stop";
// 				$ignition = "OFF";
// 				// $TempRecord='<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
// 				// $TempRecordarray['GpsTime'] = $row['GpsTime']->format('d/m/Y H:i A');
// 				// $TempRecordarray['ignition'] = $ignition;
// 				// $TempRecordarray['Speed'] =$row['Speed'];
// 				// $TempRecordarray['status'] = $status;
// 				// $TempRecordarray['location'] = getGeocodedLocation($row['Y'],$row['X']);
// 				// $TempRecordarray['Y'] = $row['Y'];
// 				// $TempRecordarray['X'] = $row['X'];
// 				// $TempRecordarray['distance'] = round($distance,2);
				
// 				// array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,getGeocodedLocation($row['Y'],$row['X']),$row['Y'] ,$row['X'] , round($distance,2)]);

// 				$coordinates[] = [
// 					'lat' => $row['Y'], 
// 					'lng' => $row['X'],
// 				];
	
// 				$rows[] = [
// 					'lat' => $row['Y'],
// 					'lon' => $row['X'],
// 					'date' => $row['GpsTime']->format('d/m/Y H:i A'),
// 					'distance' => round($distance,2),
// 					'speed' => $row['Speed'],
// 					'status' => $status,
// 					'ignition' => $ignition
// 				];
// 				// echo 'debug 3';
				
// 				if($WasPreviouslyOn)
// 				{
// 					#check if previous record as ON
// 					#If(true) Then the current False record will be written
// 					$WasPreviouslyOn=false;
// 				}
// 				else
// 				{
// 					if($IsFirstRecord)
// 					{
// 						$IsFirstRecord=false;
// 					}
// 					else
// 					{
// 						// echo 'debug 8';
// 						$TempRecord="";
// 						$TempRecordarray=array();
// 						// continue;
// 					}
					
					
// 				}
// 			}

// 			if($OnCheck==1)
// 			{
// 				$res.=$TempRecord;
// 				// array_push($data,[$TempRecordarray['GpsTime'],$TempRecordarray['ignition'],$TempRecordarray['Speed'],$TempRecordarray['status'],$TempRecordarray['location'],$TempRecordarray['Y'] ,$TempRecordarray['X'] ,  $TempRecordarray['distance']]);
				
// 				// echo 'debug 4';
// 				// var_dump($data);
// 				// die;
// 				$TempRecord="";
// 				$TempRecordarray=array();
// 				$OnCheck=0;
// 			}


// 			// $res .= "<tr><td>".$row['GpsTime']->format('d/m/Y H:i A')."</td><td>".$ignition."</td><td>".$status."</td><td>".$row['VectorSpeed']."</td><td>".getGeocodedLocation($row['Y'],$row['X'])."</td><td>".$row['Y']."</td><td>".$row['X']."</td><td>".round($distance,2)."</td></tr>";
// 			// $res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
			
// 			// array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,getGeocodedLocation($row['Y'],$row['X']),$row['Y'] ,$row['X'] , round($distance,2)]);
			
// 			$coordinates[] = [
// 				'lat' => $row['Y'], 
// 				'lng' => $row['X'],
// 			];

// 			$rows[] = [
// 				'lat' => $row['Y'],
// 				'lon' => $row['X'],
// 				'date' => $row['GpsTime']->format('d/m/Y H:i A'),
// 				'distance' => round($distance,2),
// 				'speed' => $row['Speed'],
// 				'status' => $status,
// 				'ignition' => $ignition
// 			];
// 			// var_dump($data);
// 			// echo 'debug 5';
// 			// var_dump($data);
			
// 			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
// 			{
				
// 				if($row['Speed'] > 0){
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
// 							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
// 							$distance += $d;
// 						}

// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 				}				
// 			}
// 			else
// 			{
// 				if($row['Speed'] > 0){
// 					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
// 					if ($lat < 0.0 && $lon < 0.0) //first packet
// 					{
// 						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
// 					}
// 					else{
// 						if ($row['Ignition'] == 1){
// 							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
// 							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
// 							$distance += $d;
							
// 						}
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
						
// 					}
// 				}		

// 			}
			
// 		}  
// 		if (!empty($coordinates)) {
// 			$ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
// 			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// 			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => $coordinates]));
// 			curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
// 			$apiResponse = curl_exec($ch);
// 			curl_close($ch);
	
// 			$decoded = json_decode($apiResponse, true);
// 			if (!empty($decoded['locations'])) {
// 				$locationData = $decoded['locations'];
// 			}
// 		}
		
// 		if(!empty($rows)){
// 			foreach ($rows as $row) {
// 				$key = "{$row['lat']},{$row['lon']}";
// 				$location = isset($locationData[$key]) ? $locationData[$key] : "Unknown location";
		
// 				$res .= '<tr><td>'.$row['date'].'</td><td>'.$row['ignition'].'</td><td>'.$row['speed'].'</td><td>'.$row['status'].'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['lat'].','.$row['lon'].'" target=""></a></td><td>'.$row['lat'].'</td><td>'.$row['lon'].'</td><td>'.$row['distance'].'</td></tr>';
	
// 				array_push($data,[$row['date'],$row['ignition'],$row['speed'],$row['status'],$location,$row['lat'] ,$row['lon'] ,$row['distance']]);
// 			}
// 		}
// 	//    print_r($distance);
// 		$temp=array();
// 		$temp['data']=$data;
// 		// die;
// 		return $temp;
// 		// return $res."</tbody></table>";
// 	}   
// 	else   
// 	{  
// 		echo "Error in statement execution.\n";  
// 		die( print_r( sqlsrv_errors(), true));  
// 	} 

    
 
// }


function get_movement_track_short($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance;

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	$mileages =array();
	$mile=array();
	$data=array();
	
	// $stmt = sqlsrv_query( $connection, $sub_query);  
		$res = '<table>
		<thead>
			<tr>
			<th scope="col">
				Start Date <br/><span class="span">dd/mm/yy</span>
			</th>
			<th scope="col">
				Ignition
			</th>
			<th scope="col">
				Speed <br/> <span class="span">Km/Hr</span>
			</th>
			<th scope="col">
				Status
			</th>
			<th scope="col">
				Location
			</th>
			<th scope="col">
				Latitude
			</th>
			<th scope="col">
				Longitude
			</th>
			<th scope="col">
				Distance <br/><span class="span">km</span>
			</th>
			</tr>
		</thead>
		<tbody id="data">';
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		$distance = 0.0;
		$lat = -1.0;
		$lon = -1.0;
		$TempRecord="";
		$TempRecordarray=array();
		$WasPreviouslyOn=false;
		$OnCheck=0;
		$IsFirstRecord=true;
		$data1=array();
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  

			// echo $row['Ignition'].'-';
			$status="";
			$ignition = "";
			if ($row['Ignition'] == 1 && $row['Speed'] == 0)
			{
				$status = "Idle";
				$ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
				
			}
			else if ($row['Ignition'] == 1 && $row['Speed'] > 0)
			{
				$status = "Moving";
				$ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
			}
			else if ($row['Ignition'] == 0)
			{
				$status = "Stop";
				$ignition = "OFF";
				$TempRecord='<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
				$TempRecordarray['GpsTime'] = $row['GpsTime']->format('d/m/Y H:i A');
				$TempRecordarray['ignition'] = $ignition;
				$TempRecordarray['Speed'] =$row['Speed'];
				$TempRecordarray['status'] = $status;
				$TempRecordarray['location'] = getGeocodedLocation($row['Y'],$row['X']);
				$TempRecordarray['Y'] = $row['Y'];
				$TempRecordarray['X'] = $row['X'];
				$TempRecordarray['distance'] = round($distance,2);
				
				array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,getGeocodedLocation($row['Y'],$row['X']),$row['Y'] ,$row['X'] , round($distance,2)]);
				// echo 'debug 3';
				
				if($WasPreviouslyOn)
				{
					#check if previous record as ON
					#If(true) Then the current False record will be written
					$WasPreviouslyOn=false;
				}
				else
				{
					if($IsFirstRecord)
					{
						$IsFirstRecord=false;
					}
					else
					{
						// echo 'debug 8';
						$TempRecord="";
						$TempRecordarray=array();
						// continue;
					}
				}
			}
			if (array_key_exists($row['GpsTime']->format('d/m/Y H:i A'),$data1)){
			
			}
			else{
				$data1[$row['GpsTime']->format('d/m/Y H:i A')]=array();
				if($OnCheck==1)
				{
					$res.=$TempRecord;
					array_push($data,[$TempRecordarray['GpsTime'],$TempRecordarray['ignition'],$TempRecordarray['Speed'],$TempRecordarray['status'],$TempRecordarray['location'],$TempRecordarray['Y'] ,$TempRecordarray['X'] ,  $TempRecordarray['distance']]);
					$TempRecord="";
					$TempRecordarray=array();
					$OnCheck=0;
				}
			}


			// $res .= "<tr><td>".$row['GpsTime']->format('d/m/Y H:i A')."</td><td>".$ignition."</td><td>".$status."</td><td>".$row['VectorSpeed']."</td><td>".getGeocodedLocation($row['Y'],$row['X'])."</td><td>".$row['Y']."</td><td>".$row['X']."</td><td>".round($distance,2)."</td></tr>";
			// $res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
			
			array_push($data,[$row['GpsTime']->format('d/m/Y H:i A'),$ignition,$row['Speed'],$status,getGeocodedLocation($row['Y'],$row['X']),$row['Y'] ,$row['X'] , round($distance,2)]);
			// var_dump($data);
			// echo 'debug 5';
			// var_dump($data);
			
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
							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
							$distance += $d;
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
							$d = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $d;
							$distance += $d;
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}
			
		}  
	//    print_r($distance);
		$temp=array();
		$temp['data']=$data;
		// die;
		return $temp;
		// return $res."</tbody></table>";
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	} 

    
 
}
function get_consolidated_report($connection,$objectid,$st,$et,$vehicle_id,$dates)
{

	global $avg_speeds,$max_speeds,$distance_total;
	// print_r($st);
		// die;
	$data=array();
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
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;

	$table_row =array();
	$res = '';
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		$distance = 0.0;
		$max_speed = 0;
		$speeds = array();
		$ign1 = '';
		$ign2 = '';
		$loc1 = [];
		$loc2 = [];
		$mov_duration = 0;
		$prev_ign = 0;
		$prev_time = '';
		$date = '';

		$lat = -1.0;
		$lon = -1.0;


		$lat1 = -1.0;
		$lon1 = -1.0;
		
		$mile=array();
		$mile1=array();
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  


			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile1))
		{
			
			if($row['Speed'] > 0){
				if ($lat1 < 0.0 && $lon1 < 0.0) //first packet
				{
					$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat1 = $row['Y'];
					$lon1 = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat1,$lon1,$row['Y'], $row['X']);
						$distance += getDistance($lat1,$lon1,$row['Y'], $row['X']); 
					}

					$lat1 = $row['Y'];
					$lon1 = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat1 < 0.0 && $lon1 < 0.0) //first packet
				{
					$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat1 = $row['Y'];
					$lon1 = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat1,$lon1,$row['Y'], $row['X']);
						$distance += getDistance($lat1,$lon1,$row['Y'], $row['X']); 
					}
					$lat1 = $row['Y'];
					$lon1 = $row['X'];
					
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
					$table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,round($distance,2),$max_speed];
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
					
					if (count($loc1) > 0 && count($loc2) > 0)
					array_push($data,[$date,$ign1,$ign2,getGeocodedLocation($loc1[0],$loc1[1]),getGeocodedLocation($loc2[0],$loc2[1]),seconds2human($stop_dur),seconds2human($mov_duration),round($avg_speed,2),$max_speed,round($distance,2)]);
					// $res .= '<tr><td>'.$date.'</td><td>'.$ign1.'</td><td>'.$ign2.'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc1[0].','.$loc1[1].'" target="" class="link">'.getGeocodedLocation($loc1[0],$loc1[1]).'</a></td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc2[0].','.$loc2[1].'" target="" class="link">'.getGeocodedLocation($loc2[0],$loc2[1]).'</a></td><td>'.seconds2human($stop_dur).'</td><td>'.seconds2human($mov_duration).'</td><td>'.round($avg_speed,2).'</td><td>'.$max_speed.'</td><td>'.round($distance,2).'</td></tr>';
					$distance_total += round($distance,2);
					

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

				

					
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


				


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
			
		
		

			
		} 
		$table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,$distance,$max_speed];
		$stop_dur = 86400 - $mov_duration;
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
		if($loc1!=null && $loc2!=null)
		{
			array_push($data,[$date,$ign1,$ign2,getGeocodedLocation($loc1[0],$loc1[1]),getGeocodedLocation($loc2[0],$loc2[1]),seconds2human($stop_dur),seconds2human($mov_duration),round($avg_speed,2),$max_speed,round($distance,2)]);
		
		}
		$temp=array();
		$temp['data'] =$data;
		$temp['max speed'] = max($max_speeds);
		$temp['avg speed'] = round(array_sum($avg_speeds)/count($avg_speeds),2);
		$distance_total += $distance;
		
		return $temp;
	}
	else{
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}

    
 
}

function get_continous_driving_report($connection,$objectid,$st,$et,$dur,$vehicle_id,$dates)
{
	global $distance_total;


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}








	$drivings =array();
	// echo "OK";die;
	// $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

	/* Execute the query. */  
	$res = '';
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
		$distance = 0.0;
		$is_driving = false;
		$driving = array();
		$ign1 = '';
		$ign2 = '';
		$loc1 = [];
		$loc2 = [];
		$mov_duration = 0;
		$prev_ign = 0;
		$prev_time = '';
		$date = '';

		$lat = -1.0;
		$lon = -1.0;
		$mile=array();
		$data=array();
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$prev_time = $row['GpsTime'];
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
							$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
						}

						if (!$is_driving)
						{
							$driving['st'] = $row['GpsTime'];
							$driving['lat1'] = $row['Y'];
							$driving['lon1'] = $row['X'];
							
							$is_driving = true;
						}
						else if($is_driving)
						{
						}

						$lat = $row['Y'];
						$lon = $row['X'];  
						$prev_time = $row['GpsTime'];
					}
				}
				else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
					if ($is_driving)
					{
						$driving['et'] = $row['GpsTime'];
						$driving['lat2'] = $row['Y'];
						$driving['lon2'] = $row['X'];
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						$driving['mov'] = $mov_duration;
						$driving['dis'] = $distance;
						array_push($drivings, $driving);

						$is_driving = false;
						$distance = 0.0;
						$mov_duration = 0;
						$prev_time = '';
						$lat = -1.0;
						$lon = -1.0;
							
					}
				}			
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$prev_time = $row['GpsTime'];
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
							$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
						}

						if (!$is_driving)
						{
							$driving['st'] = $row['GpsTime'];
							$driving['lat1'] = $row['Y'];
							$driving['lon1'] = $row['X'];
							
							$is_driving = true;
						}
						else if($is_driving)
						{
						}

						$lat = $row['Y'];
						$lon = $row['X'];
						$prev_time = $row['GpsTime'];
					}
				}
				else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
					if ($is_driving)
					{
						$driving['et'] = $row['GpsTime'];
						$driving['lat2'] = $row['Y'];
						$driving['lon2'] = $row['X'];
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						$driving['mov'] = $mov_duration;
						$driving['dis'] = $distance;
						array_push($drivings, $driving);

						$is_driving = false;
						$distance = 0.0;
						$mov_duration = 0;
						$prev_time = '';
						$lat = -1.0;
						$lon = -1.0;
							
					}
				}		

			}

			
		}

		for($x = 0; $x < sizeof($drivings); $x++) 
		{
			if ($drivings[$x]['mov'] >= $dur )
			{
				if (seconds2human($drivings[$x]['mov'])!="0 seconds"){
				array_push($data,[$drivings[$x]['st']->format('d-m-Y'),$drivings[$x]['st']->format('H:i:s A'),$drivings[$x]['et']->format('H:i:s A'),getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']),getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']),seconds2human($drivings[$x]['mov']),round($drivings[$x]['dis'],2)]);

				// array_push($data,[$drivings[$x]['st']->format('d-m-Y'),$drivings[$x]['st']->format('H:i:s A'),$drivings[$x]['et']->format('H:i:s A'),getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']),getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']),seconds2human($drivings[$x]['mov']),round($drivings[$x]['dis'],2)]);
				// $res .= '<tr><td>'.$drivings[$x]['st']->format('d-m-Y').'</td><td>'.$drivings[$x]['st']->format('H:i:s A').'</td><td>'.$drivings[$x]['et']->format('H:i:s A').'</td><td>'.getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']).'</td><td>'.getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']).'</td><td>'.seconds2human($drivings[$x]['mov']).'</td><td>'.round($drivings[$x]['dis'],2).'</td></tr>';
				$distance_total += 	$drivings[$x]['dis'];
				}
			}

		
			}
		$temp=array();
		$temp["data"] = $data;
		return $temp;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}   

    
 
}

function get_generate_ign_report($connection,$objectid,$st,$et,$vehicle_id,$dates,$connection_crm)
{
	global $distance_total;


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	// $fuel_avg = get_fuel_avg($connection_crm,$objectid);
    $drivings =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  
	$res = '';
    // $stmt = sqlsrv_query( $connection, $sub_query); 
	$fuel_prices = get_fuel_prices($connection_crm,$st); 
        
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
        $distance = 0.0;
        $is_driving = false;
        $driving = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
                 Start Date <br><span class="span">dd-mm-yyyy</span>
                </th>

				<th scope="col" class="border-left bg-primary text-white">
				End Date <br><span class="span">dd-mm-yyyy</span>
			   </th>
               
                <th scope="col" class="border-left bg-primary text-white">
                  Duration <span class="span"></span>
                </th>
				<th scope="col" class="border-left bg-primary text-white">
				Fuel <span class="span"></span>
				<th scope="col" class="border-left bg-primary text-white">
				Amount <span class="span"></span>
			  </th>
                
          </tr>
        </thead>
          <tbody id="data">';
		$startdt="";
		$enddt="";
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  	if (array_key_exists($row['GpsTime']->format('d/m/Y'),$driving))
			{
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
				else if($row['Ignition'] == 0 and $row['Speed']<100){
					if ($is_driving)
					{
						$enddt = $row['GpsTime'];
						// $driving[$row['GpsTime']->format('d/m/Y')] += getDatetimeDifference($startdt,$enddt);
						$val = getDatetimeDifference($startdt,$enddt);
						$conumption = (($val/ 60)/60)*8;
						$cost = round($conumption*$fuel_prices['diesel'],2);
						$res .= '<tr><td>'.$startdt->format('d/m/Y  h:i:s A').'</td><td>'.$enddt->format('d/m/Y  h:i:s A').'</td><td>'.seconds2human($val).'</td><td>'.round($conumption,2).' Liter</td><td>'.$cost.' Rs</td></tr>';
						$is_driving = false;

					}
				}
			}
			else{
				$driving[$row['GpsTime']->format('d/m/Y')] = 0.0;
				$is_driving = false;
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
			}
        }

        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function get_generate_report($connection,$objectid,$st,$et,$vehicle_id,$dates,$connection_crm)
{
	global $distance_total;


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

    $drivings =array();
    /* Execute the query. */  
	$res = '';
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
        $distance = 0.0;
        $is_driving = false;
        $driving = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
                  Date <br><span class="span">dd-mm-yyyy</span>
                </th>
               
                <th scope="col" class="border-left bg-primary text-white">
                  Duration <span class="span"></span>
                </th>
				<th scope="col" class="border-left bg-primary text-white">
				Fuel <span class="span"></span>
				<th scope="col" class="border-left bg-primary text-white">
				Amount <span class="span"></span>
			  </th>
                
          </tr>
        </thead>
          <tbody id="data">';
		$startdt="";
		$enddt="";
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  	if (array_key_exists($row['GpsTime']->format('d/m/Y'),$driving))
			{
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
				else if($row['Ignition'] == 0 and $row['Speed']<100){
					if ($is_driving)
					{
						$enddt = $row['GpsTime'];
						$driving[$row['GpsTime']->format('d/m/Y')] += getDatetimeDifference($startdt,$enddt);
						$is_driving = false;

					}
				}
			}
			else{
				$driving[$row['GpsTime']->format('d/m/Y')] = 0.0;
				$is_driving = false;
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
			}
        }



		$fuel_prices = get_fuel_prices($connection_crm,$st);

	

		

		// var_dump($driving);
		// die;
		foreach($driving as $x => $val) {
			// echo "$x = $val<br>";
			$conumption = (($val/ 60)/60)*8;
			$cost = round($conumption*$fuel_prices['diesel'],2);
			

			$res .= '<tr><td>'.$x.'</td><td>'.seconds2human($val).'</td><td>'.round($conumption,2).' Liter</td><td>'.$cost.' Rs</td></tr>';
	        
		}



		// 	$res .= '<tr><td>'.$drivings[$x].'</td><td>'.$drivings[$x]['st']->format('H:i:s A').'</td><td>'.$drivings[$x]['et']->format('H:i:s A').'</td><td>'.getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']).'</td><td>'.getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']).'</td><td>'.seconds2human($drivings[$x]['mov']).'</td><td>'.round($drivings[$x]['dis'],2).'</td></tr>';
			   	

	      
	    // }

        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}
function getGeocodedLocationMovement($lat, $long) {
    try {
      // Initialize cURL
	global $locationCache;

	$key = $lat.','.$long;
	
    if (isset($locationCache[$key])) {
        return $locationCache[$key];
    }

      $curl = curl_init();
  
      // Set the request URL
      $url = 'http://192.168.20.244:788/geopoint?lat='.$lat.'&lng='.$long;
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
		  $locationCache[$key] = $data['location'];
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

function getCurrentFleetReport($connection,$connection_crm,$vehicleids)
{
	global $stop,$moving,$idle;

	$tsql = "SELECT [V_Id]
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
		,vc.[landmark]
		FROM [Tracking].[dbo].[VehicleLastLocation] vl with (NOLOCK)  
		 left join [Tracking].[dbo].[vehiclecurrentlandmark1] vc on vl.V_Id = vc.[vid]
		 where V_Id in (".join(",",$vehicleids).")";


    // $stmt = sqlsrv_query( $connection, $tsql);  
	$res = '';
	// $v_id = join(",",$vehicleids);
	$params=array();
	$data=array();
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  	
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  
			$status = 'NA';
			// var_dump($row);
			if ($row['Speed'] == 0 && $row['Ignition'] == 1) //idling
			{
				$status = "Idle";
				$idle += 1;
			}
			else if ($row['Speed'] > 0 && $row['Ignition'] == 1) //moving

			{
				$status = "Moving";
				$moving += 1;
			}
			else if ($row['Speed'] == 0 && $row['Ignition'] == 0) //stop
			{
				$status = "Stop";
				$stop += 1;
			}
			$details = getVehicleDetails2($connection_crm,$row['V_Id']);
			// var_dump($details);
			$data1 = getCustomerDetails1($connection_crm,$row['V_Id']);
			$username = '';
			if($data1['LNAME']!='-'){
				$username =$data1['LNAME'];
			}
			else{
				$username =$data1['FNAME'];
			}
			$V_id = $row['V_Id'];
			$sub_query1 = "select dbo.[GetVehiclesUserName]($V_id)";
        
			$stmt1 = sqlsrv_query($connection_crm, $sub_query1);
			$row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			if ($row1 !== null) {
				// $detail['FatherNameuser'] = $row1[0];
				$username = $row1[0];
			} 

			$address = !empty($row["landmark"]) ? $row["landmark"] : "NA";
			array_push($data,[$row['GpsTime']->format('d-M-Y h:i A'),$username,$details['REG'],$details['ENG'],$details['CHS'],$details['MAKE'],$details['MODEL'],$details['YEAR'],$details['COLOR'],$status,$address,$details['DOI']->format('d-M-Y h:i A')]);
			// $res .= '<tr><td>'.$row['GpsTime']->format('d-M-Y h:i A').'</td><td>'.$details['REG'].'</td><td>'.$details['ENG'].'</td><td>'.$details['CHS'].'</td><td>'.$details['MAKE'].'</td><td>'.$details['MODEL'].'</td><td>'.$details['YEAR'].'</td><td>'.$details['COLOR'].'</td><td>'.$status.'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td>'.$row['Speed'].'</td></tr>';
		} 		
		$temp=array();
		$temp['data'] = $data;
		return $temp;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
}

function getFleetSummaryReport_old($connection,$st,$et,$objectid)
{
	$tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
			LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
			where DS.Name like 'Ignition%' AND M.ObjectId = ? AND M.VisibleSatelites <> 0 AND M.GpsTime >= ? AND M.GpsTime <= ? AND Valid = 1 ORDER BY M.GpsTime";  
	//  $stmt = sqlsrv_query( $connection, $tsql);  
	$res = '';
	$params=array($objectid,$st,$et);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
    	$distance = 0.0;
        $max_speed = 0;
        $on_duration = 0;
        $drive_duration = 0;
        $prev_ign = 0;
        $prev_on_time = '';
        $prev_drive_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;

    	while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	
    		if ($row['Value'] == 1 )
    		{
    			if ($lat < 0.0 && $lon < 0.0)
				{
				    $lat = $row['Y'];
				    $lon = $row['X'];       
				}
				else 
				{
				    $distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
					$lat = $row['Y'];
				    $lon = $row['X']; 

				}
    			if ($row['VectorSpeed'] > $max_speed)
				{
					$max_speed = $row['VectorSpeed'];
					
				}


    			if ($prev_on_time!= '')
    			{
    				$on_duration += getDatetimeDifference($prev_on_time,$row['GpsTime']);

    			}
    			if ($prev_drive_time != '')
    			{
    				if ($row['VectorSpeed'] > 0)
    				{
    					$drive_duration += getDatetimeDifference($prev_drive_time,$row['GpsTime']);
    					$prev_drive_time = $row['GpsTime'];	
    				}
    				
    			}
    			else
    			{
    				$prev_drive_time = $row['GpsTime'];
    			}
				$lat = $row['Y'];
				$lon = $row['X'];
    		}

    		$prev_on_time = $row['GpsTime'];

        	

        }
        $st = strtotime($st);
        $et = strtotime($et);
        $off_duration = $et-$st-$on_duration;
        $idle_duration = $on_duration - $drive_duration;
        // echo $et-$st-$on_duration." ".$on_duration."<br>";
        // $st = new DateTime($st);
        // $et = new DateTime($et);$et-$st-$on_duration.
        echo $distance." ".$on_duration." ".$off_duration." ".$max_speed." ".$drive_duration." ".$idle_duration;  
    }
}


function get_Seatbelt($connection,$objectid,$st,$et,$top,$dates,$vehicle_id){

	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;
	
	$date=array();
	$longitude=-1; $latitude=-1;
	$flat="";
	$starttime="";
	$endtime="";
	$seat_belt=0;
	$lat1="";
	$lng1="";
	$lat2="";
	$lng2="";
	$location1="";
	$location2="";
	$seat=true;
	$check_ign=1;
	$running=0;

	$data=array();

	#
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{
			
			if($row['Ignition']==1 && $row['Speed']>0){
				$flat="running";
				$running=1;
			}
			else if($row['Ignition']==0 && $row['Speed']==0){
				$flat="stop";
				$running=0;
				if($seat==false){
					if($row['Ignition']==0){
						$endtime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
						$lat2=$row['Y'];
						$lng2=$row['X'];
						$seat_belt=0;
						$location2 = getGeocodedLocation($lat1,$lng1);
						$timestamp1 = strtotime($starttime);
						$timestamp2 = strtotime($endtime);
						$dur  = (int)$timestamp2 - (int)$timestamp1;
						$temp=array();
						$temp["starttime"]=$starttime;
						$temp["endtime"]=$endtime;
						$temp["lat1"]=$lat1;
						$temp["lng1"]=$lng1;
						$temp["lat2"]=$lat2;
						$temp["lng2"]=$lng2;
						$temp["location1"]=$location1;
						$temp["location2"]=$location2;
						$timestamp1 = strtotime($starttime);
						$timestamp2 = strtotime($endtime);
						$dur  = (int)$timestamp2 - (int)$timestamp1;
						$temp["duration"]=$dur;
						array_push($data,$temp);
						$check_ign=1;
						$seat=true;
					}
				}
			}
			if($row['SeatBelt']=="0" && $row['Speed']>0){
				if($running==1){
					if($check_ign==1){
						$starttime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
						$seat_belt = 1;
						$lat1=$row['Y'];
						$lng1=$row['X'];
						$location1 = getGeocodedLocation($lat1,$lng1);
						$seat=false;
						$check_ign=0;	
					}
				}
			}
			else if($row['SeatBelt']=="1"){
				if($check_ign==0){
					$endtime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$lat2=$row['Y'];
					$lng2=$row['X'];
					$seat_belt=0;
					$location2 = getGeocodedLocation($lat1,$lng1);
					$temp=array();
					$temp["starttime"]=$starttime;
					$temp["endtime"]=$endtime;
					$temp["lat1"]=$lat1;
					$temp["lng1"]=$lng1;
					$temp["lat2"]=$lat2;
					$temp["lng2"]=$lng2;
					$temp["location1"]=$location1;
					$temp["location2"]=$location2;
					$timestamp1 = strtotime($starttime);
					$timestamp2 = strtotime($endtime);
					$dur  = (int)$timestamp2 - (int)$timestamp1;
					$temp["duration"]=$dur;

					array_push($data,$temp);
					$seat=true;
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}
			}
		}
	}
	return $data;
		
	
}

function get_harsh_violation($connection,$objectid,$st,$et,$top,$dates,$vehicle_id){


	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
	// $tsql = "SELECT top($top) VectorSpeed,GpsTime,Value,X,Y,DS.Name  as datasource FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// where DS.Name like '%green%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND  Valid = 1 ORDER BY M.GpsTime";  
	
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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	 
	$data = array("harsh brake"=>array(),"harsh accel"=>array());
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{
			$gps = date_format($row['GpsTime'], 'Y-m-d H:i:s');
			$x = $row['Y'];
			$y = $row['X'];
			
			if($row['HarshBrake']!=null){
				
				$location = getGeocodedLocation($x,$y);
					
				$temp=array();
				array_push($temp,$location);
				array_push($temp,$x);
				array_push($temp,$y);
				array_push($temp,$gps);
				array_push($data["harsh brake"],$temp);	
			}
			else if($row['HarshAccel']!=null){	
				
				$location = getGeocodedLocation($x,$y);
				$temp=array();
				array_push($temp,$location);
				array_push($temp,$x);
				array_push($temp,$y);
				array_push($temp,$gps);
				array_push($data["harsh accel"],$temp);
			
			}
			
		}
	}

	return $data;
}

function getFleetSummaryReport($connection,$st,$et,$objectid,$vehicle_id,$dates)
{
	global $connection_crm;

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	$vehicle_details=getVehicleDetails($connection_crm,$objectid);
	$Vehicle_no=$vehicle_details['REG'];
	$engine_no=$vehicle_details['ENG'];
	$chassis_no=$vehicle_details['CHS'];
	$max_speed=0.0;
	$engine_idle_time=0.0;
	$engine_running_time=0.0;
	$engine_stop_time=0.0;
	$Total_distance=0.0;
	$total_stops = 0;
	$flag='';
	$latitude=0.0;
	$longitude=0.0;
	$previoustimestamp=$st;
	$mile=array();
	$data=array();
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{

			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}

						$latitude = $row['Y'];
						$longitude = $row['X']; 
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];  
					}
				}		

			}

			
		
			if($flag=='running')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_running_time+=$diffInSeconds;
			}
			if($flag=='idle')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_idle_time+=$diffInSeconds;
			}
			if($flag=='stop')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_stop_time+=$diffInSeconds;
			}
			$previoustimestamp=$row['GpsTime'];
			if($row['Ignition']==1 && $row['Speed']>0)
			{
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				$flag='running';	
				// $Total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
			}
			if($row['Ignition']==0)
			{
				if($flag == "idle" || $flag=="running")
				{
					$total_stops+=1;
				}
				$flag='stop';	
			}
			if($row['Ignition']==1 && $row['Speed']==0)
			{
				$flag='idle';	
				// $Total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
			}
			
		
		}  # while loop end
	}
	$fuel_burn=0.0;
	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);
	if($fuel_avg['petrol']!=0)
	{
		$fuel_burn = round(($Total_distance/$fuel_avg['petrol']),2);
	}
	else if($fuel_avg['cng']!=0)
	{
		$fuel_burn = round(($Total_distance/$fuel_avg['cng']),2);	
	}
	else if($fuel_avg['diesel']!=0)
	{
		$fuel_burn = round(($Total_distance/$fuel_avg['diesel']),2);
	}
	$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);

	$std = new DateTime($st);
	$etd = new DateTime($et);
	$active_days = $std ->diff($etd);
	$active_days_in_seconds  = DateIntervalToMinutes($active_days) * 60;
	$engine_stop_time = $active_days_in_seconds - ($engine_running_time  + $engine_idle_time);  
	$active_days = DateIntervalToMinutes($active_days) /1440;
	$active_days = round($active_days,2);
	$Total_distance = round($Total_distance,2);
	array_push($data,[$Vehicle_no,$active_days,seconds2human($engine_running_time + $engine_idle_time),seconds2human($engine_stop_time),seconds2human($engine_running_time),seconds2human($engine_idle_time),$max_speed,$total_stops,$fuel_burn,$fuel_cost,$Total_distance]);

	$temp=array();
	$temp['data']=$data;
	$temp['total_mileage']=$Total_distance;
	$temp['total_fuelburned']=$fuel_burn;
	$temp['total_fuelcost']=$fuel_cost;
	$temp['total_engine_runtime']=$engine_running_time;
	$temp['total_engine_idletime']=$engine_idle_time;
	$temp['total_engine_stoptime']=$engine_stop_time;
	$temp['max_speed']=$max_speed;

	return $temp;
   
}

function getIdlingReport($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $total_idle, $total_sev_low, $total_sev_med, $total_sev_high;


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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;


	$idle_row =array();
	$data =array();
	$res = '';
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
    {   
		$last_packet = '';
		$idling = 0;
		$idling_start_time = '';
		$idling_end_time = '';
		$idling_loc = '';
		
		$lat = -1.0;
		$lon = -1.0;
		
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{  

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
					// if($idle_dur>=300){
					// 	$total_sev_low += 1;
					// }
					if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$severity = 'LOW';
								$color = 'green';
								$total_sev_low += 1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$severity = 'MEDIUM';
								$color= 'Orange';
								$total_sev_med += 1;
							}
						else if ($idle_dur > 600 )
							{
								$severity = 'HIGH';
								$color = 'red';
								$total_sev_high += 1;
							}

						array_push($data,[$idling_start_time->format('d/m/Y H:i:s A'),$idling_end_time->format('d/m/Y H:i:s A'),getGeocodedLocation($idling_loc[0],$idling_loc[1]),seconds2human($idle_dur),$severity]);
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$total_idle += $idle_dur;
						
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
						$severity = 'LOW';
						$color = 'green';
						$total_sev_low += 1;
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$severity = 'MEDIUM';
						$color= 'Orange';
						$total_sev_med += 1;
					}
					else if ($idle_dur > 600 )
					{
						$severity = 'HIGH';
						$color = 'red';
						$total_sev_high += 1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					array_push($data,[$idling_start_time->format('d/m/Y H:i:s A'),$idling_end_time->format('d/m/Y H:i:s A'),getGeocodedLocation($idling_loc[0],$idling_loc[1]),seconds2human($idle_dur),$severity]);
						
					// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$total_idle += $idle_dur;
					
				}
				$idle_dur = 0;
				$idling = 0;

				$idling_start_time = '';
				$idling_end_time = '';
				$idling_loc = '';
				

			}

		} 

		$temp=array();
		$temp['data'] = $data;
		return $temp;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  

    
 
}

function getCompiledDataBwTimestrack($connection,$start_time,$end_time,$vehicle_id)
{


	$s = explode(" ",$start_time);                         
	$e = explode(" ",$end_time);
	$dates = getBetweenDates($s[0], $e[0]);
	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	$result = array();
	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
    {  
    	$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;

        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	// echo "hello";
        	if (!array_key_exists('sl', $result))
        	{
        		// echo "hello";
        		$result['sl'][0] = $row['Y'];
        		$result['sl'][1] = $row['X'];
        	}
        	$result['el'][0] = $row['Y'];
        	$result['el'][1] = $row['X'];
        		if ($row['Ignition'] == 1)
        		{
					// array_push($speeds,$row['VectorSpeed']);
        			if ($row['Speed'] > 100 && $row['Speed'] < 150 && $prev_os_time != '')
        			{
        				$os_duration += getDatetimeDifference($prev_os_time,$row['GpsTime']);
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['Speed'] > 100 && $row['Speed'] < 150 && $prev_os_time == '')
        			{
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['Speed'] < 100)
        			{
        				$prev_os_time = "";
        			}

        			if ($lat < 0.0 && $lon < 0.0)
					{
					    $lat = $row['Y'];
					    $lon = $row['X'];       
					}
					else 
					{


						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
						$lat = $row['Y'];
					    $lon = $row['X']; 

					}
        			

    				if ($prev_eng_time!= '')
        			{
        				$eng_duration += getDatetimeDifference($prev_eng_time,$row['GpsTime']);
        				$prev_eng_time = $row['GpsTime'];
        			}
        			else
        			{
        				$prev_eng_time = $row['GpsTime'];
        			}
        			
        			if ($prev_mov_time!= '' && $row['Speed'] > 0)
        			{

        				$mov_duration += getDatetimeDifference($prev_mov_time,$row['GpsTime']);
        				$prev_mov_time = $row['GpsTime'];

        			}
        			else if($prev_mov_time == '')
        			{
        				$prev_mov_time = $row['GpsTime'];
        			}
        			if ($prev_idle_time!= '' && $row['Speed'] == 0)
        			{

        				$idle_duration += getDatetimeDifference($prev_idle_time,$row['GpsTime']);
        				$prev_idle_time = $row['GpsTime'];

        			}
        			else if($prev_idle_time == '')
        			{
        				$prev_idle_time = $row['GpsTime'];
        			}
					$lat = $row['Y'];
					$lon = $row['X']; 
        		}
        		else if ($row['Ignition'] == 0)
        		{
        			$prev_eng_time = '';
        			$prev_mov_time = '';
        			$prev_idle_time = '';
        			$prev_os_time = "";
        		} 
        } 
        $result['dis'] = $distance;
        $result['eng_dur'] = $eng_duration;
        $result['mov_dur'] = $mov_duration;
        $result['idle_dur'] = $idle_duration;
        $result['os_dur'] = $os_duration;


		// var_dump($result);
		// die;

        return $result;
        // echo $distance."<br>";
        // echo $eng_duration."<br>";
        // echo $mov_duration."<br>";
        // echo $idle_duration."<br>";
        // echo $os_duration."<br>";
    }
}


function getGeofenceReport($connection,$objectid,$st,$et)
{
	global $total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;
	$motorway_ids = array('N5','M5-ZONE','BEAT-IMDC','BEAT1-N5','BEAT10-N5','BEAT11-N5','BEAT2-N5','BEAT23-M5','BEAT24-M5','BEAT25-M5','BEAT26-M5','BEAT27-M5','BEAT28-M5','BEAT29-M5','BEAT3-N5','BEAT30-M5','BEAT4-N5','BEAT5-N5','BEAT6-N5','BEAT7-N5','BEAT8-N5','BEAT9-N5','SECTOR-M3','SECTOR-M4','SECTOR1-M5','SECTOR1-N5','SECTOR2-M5','SECTOR2-N5','SECTOR3-N5');
	//$username = $_SESSION['username'];
	$fences =array();
	$inside = false;
	$fence = array();
	$fence_key=array();
	// $fence['st'] = "HELLO";
	// var_dump($fence);die;
	// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];

	$distance = 0;
	$driving = 0;
	$idle = 0;
	$os = 0;
	$eng = 0;


	$tsql = "SELECT [WarningId]
		,cw.VehicleId
		,cw.ObjectId
		,cw.MessageText
		,cw.CreationTime
		,cw.Confirmation
		,cw.SourceTime
		,cw.ZoneName
		,cw.GpsTime
		,cw.Speed
		,cw.Altitude
		,cw.X
		,cw.Y
		,cw.Angle
		,cw.Satelites
		,cw.Number
		,cw.ZoneId,
		zs.Inside
		,zs.MessageId 
	FROM [Tracking].[dbo].[ConsoleWarning] cw left join [Tracking].[dbo].ZoneStateEntries zs on zs.id = cw.ZSEID 
	where cw.ObjectId =?
	and cw.GpsTime >= ? and cw.GpsTime <= ? order by cw.GpsTime Asc"; 

	// echo $tsql;
	// die;

	/* Execute the query. */  
	$res = '';
	$params=array($objectid,$st,$et);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
    {  


			$distance = 0.0;      
			$os_duration = 0;
			$mov_duration = 0;
			$eng_duration =0;
			$idle_duration = 0;

			$prev_os_time = '';
			$prev_eng_time = '';
			$prev_mov_time = '';
			$prev_idle_time = '';
			
			$prev_time = '';

			$lat = -1.0;
			$lon = -1.0;
			$result = array();
			$data = array();

			while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
			{  
				if ($row['Inside'] == 1 && !$inside)
				{
					
					$fence['st'] = $row['GpsTime'];
					// $fence['m1'] = 
					// var_dump($fence['m1']);
					$fence['m1'] = $row['MessageId'];
					$fence['ZoneId'] = $row['ZoneId'];
					$fence['Name'] = $row['ZoneName'];
					//var_dump($fence);die;
		
					$inside = true;
				}
				else if ($row['Inside'] == 0 && $inside)
				{
					$fence['VehicleId'] = $row['VehicleId'];
					$fence['et'] = $row['GpsTime'];
					$fence['m2'] = $row['MessageId'];
					$fence['ZoneId'] = $row['ZoneId'];
					$fence['Name'] = $row['ZoneName'];
					// var_dump($fence);
					if (count($fence) != NULL)
						if (array_key_exists('st', $fence) && array_key_exists('et', $fence))
							array_push($fences, $fence);
					$fence = array();
					// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];
		
					$inside = false;
				}            
			} 
			$column = array_column($fences, 'st');

			array_multisort($column, SORT_ASC, $fences);

			// var_dump($fences);
			// die;
			
			$prev_fence_st = '';
			foreach ($fences as $f)
				{
					
					if (!is_null($f) && !is_null($f['st']) && !is_null($f['et']))
					{
						$distance = 0;
						$driving = 0;
						$idle = 0;
						$os = 0;
						$eng = 0;
						$fence = 0;
					

					$result = getCompiledDataBwTimestrack($connection,$f['st']->format('Y-m-d H:i:s'),$f['et']->format('Y-m-d H:i:s'),$f['VehicleId']);
					


					// var_dump($result);

					if ($result != NULL){
					
						if (array_key_exists('sl', $result) && array_key_exists('el', $result) && $result['dis'] > 0)
						{
							if ($f['st'] != $prev_fence_st)
							{
								$total_distance += $result['dis'];
								$total_eng += $result['eng_dur'];
								$total_driving += $result['mov_dur'];
								$total_idle += $result['idle_dur'];
								$total_os += $result['os_dur'];
								$total_fence += getDatetimeDifference($f['st'],$f['et']); 
								
							}

							if (array_key_exists(trim($f['Name']),$fence_key)){
								$fence_key[trim($f['Name'])]+=1;
							}
							else{
								$fence_key[trim($f['Name'])] = 1;
							}
							$prev_fence_st = $f['st'];
							array_push($data,[$f['st']->format('d/m/Y h:i A'),$f['et']->format('d/m/Y h:i A'),getGeocodedLocation($result['sl'][0],$result['sl'][1]),getGeocodedLocation($result['el'][0],$result['el'][1]),$f['Name'],round($result['dis'],2),seconds2human($result['eng_dur']),seconds2human($result['mov_dur']),
							seconds2human($result['idle_dur']),seconds2human(getDatetimeDifference($f['st'],$f['et'])),seconds2human($result['os_dur'])]);
							// $res .= '<tr><td>'.$f['st']->format('d/m/Y h:i A').'</td><td>'.$f['et']->format('d/m/Y h:i A').'</td><td>'.getGeocodedLocation($result['sl'][0],$result['sl'][1]).'</td><td>'.getGeocodedLocation($result['el'][0],$result['el'][1]).'</td><td>'.$f['Name'].'</td><td>'.round($result['dis'],2).'</td><td>'.seconds2human($result['eng_dur']).'</td><td>'.seconds2human($result['mov_dur']).'</td><td>'.seconds2human($result['idle_dur']).'</td><td>'.seconds2human(getDatetimeDifference($f['st'],$f['et'])).'</td><td>'.seconds2human($result['os_dur']).'</td></tr>';
						
						}
					}
					
					}
					
				}
			
			$output=array();
			$res .= '</tbody></table>';
			$output['data'] = $data;
			$output['fence_key'] = $fence_key;
			// echo $res;
			// die;
			return $output;
		}   
		else   
		{  
			echo "Error in statement execution.\n";  
			die( print_r( sqlsrv_errors(), true));  
		} 

    
 
}


function getGeofenceReportsummary($connection,$objectid,$st,$et)
{
	global $total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;
	$motorway_ids = array('N5','M5-ZONE','BEAT-IMDC','BEAT1-N5','BEAT10-N5','BEAT11-N5','BEAT2-N5','BEAT23-M5','BEAT24-M5','BEAT25-M5','BEAT26-M5','BEAT27-M5','BEAT28-M5','BEAT29-M5','BEAT3-N5','BEAT30-M5','BEAT4-N5','BEAT5-N5','BEAT6-N5','BEAT7-N5','BEAT8-N5','BEAT9-N5','SECTOR-M3','SECTOR-M4','SECTOR1-M5','SECTOR1-N5','SECTOR2-M5','SECTOR2-N5','SECTOR3-N5');
	//$username = $_SESSION['username'];
	$fences =array();
    $inside = false;
    $fence = array();
	$fence_key=array();
    // $fence['st'] = "HELLO";
    // var_dump($fence);die;
	// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];

	$distance = 0;
    $driving = 0;
    $idle = 0;
    $os = 0;
    $eng = 0;
    // $fence = 0;



    // $tsql = "SELECT ZSE.ObjectId,ZSE.DateTime,ZSE.ZoneId,ZSE.MessageId,ZSE.Inside,Z.Name FROM tavl.ZoneStateEntries ZSE with (NOLOCK)
	// INNER JOIN tavl.Zone Z ON ZSE.ZoneId = Z.ZoneId
	// WHERE  ZSE.ObjectId = ".$objectid." AND ZSE.DateTime >= '".$st."' AND ZSE.DateTime <= '".$et."' ORDER BY ZoneId";  


	$tsql = "SELECT [WarningId]
		,cw.VehicleId
		,cw.ObjectId
		,cw.MessageText
		,cw.CreationTime
		,cw.Confirmation
		,cw.SourceTime
		,cw.ZoneName
		,cw.GpsTime
		,cw.Speed
		,cw.Altitude
		,cw.X
		,cw.Y
		,cw.Angle
		,cw.Satelites
		,cw.Number
		,cw.ZoneId,
		zs.Inside
		,zs.MessageId 
	FROM [Tracking].[dbo].[ConsoleWarning] cw left join [Tracking].[dbo].ZoneStateEntries zs on zs.id = cw.ZSEID where 
	cw.ObjectId =?
	and cw.GpsTime >= ? and cw.GpsTime <= ? order by cw.GpsTime Asc"; 
	
	// echo $tsql;
	// die;

    /* Execute the query. */  
	$res = '';
	$params=array($objectid,$st,$et);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
    {  


		$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;
		$result = array();
		
		$data=array();
 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			$total_fence++;
			$status="";
        	if ($row['Inside'] == 1)
        	{
        		$status = "Entry";
        	}
        	else if ($row['Inside'] == 0)
        	{
				$status = "Exit";
        	}   
			// $res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y h:i A').'</td><td>'.$row['ZoneName'].'</td><td>'.$status.'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td>'.$row['Speed'].'</td></tr>';			        
			array_push($data,[$row['GpsTime']->format('d/m/Y h:i A'),$row['ZoneName'],$status,getGeocodedLocation($row['Y'],$row['X']),$row['Speed']]);
        
		} 
		$res .= '</tbody></table>';
		$output['data'] = $data;
		$output['fence_key'] = $fence_key;
		// echo $res;
		// die;
       	return $output;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function getCustomReport_LeaderAG($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

    // echo $sub_query;
    // die;




    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
    { 
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
         // print_r($row);
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
                        if ($row['Ignition'] == 1 and $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
                                {
                                    $f_ign = $row['GpsTime'];
                                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
                                }
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 0.2 )
                                    {$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
                            }
                            $l_ign = $row['GpsTime'];
                            // $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['X'], $row['Y']);

                            // $lat = $row['X'];
                            // $lon = $row['Y']; 
                            
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
                        }
                            
                    }
                    else
                    {
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }
		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}


function seconds2day($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor(($ss%86400)/3600);
	$d = floor(($ss%2592000)/86400);
	$M = floor($ss/2592000);
	if ($ss < 60)
		return "$s seconds";
	else if ($ss >= 60 && $ss < 3600)
		return "$m minutes, $s seconds";
	else if ($ss >= 3600 && $ss < 86400)
		return "$h hours, $m minutes, $s seconds";
	else if ($ss >= 86400 && $ss < 2678400)
		return "$d days, $h hours, $m minutes, $s seconds";
	else
		return "$M months, $d days, $h hours, $m minutes, $s seconds";
}



function seconds2human($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor($ss/3600);
	// $d = floor(($ss%2592000)/86400);
	// $M = floor($ss/2592000);
	if ($ss < 60)
		return "$s seconds";
	else if ($ss >= 60 && $ss < 3600)
		return "$m minutes, $s seconds";
	else if ($ss >= 3600 && $ss < 86400)
		return "$h hours, $m minutes, $s seconds";
	else if ($ss >= 86400 && $ss < 2678400)
		return "$h hours, $m minutes, $s seconds";
	else
		return "$h hours, $m minutes, $s seconds";
}


function getCompiledDataBwTimes($connection,$m1,$m2,$objectId)
{

	//$tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	//		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	//		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectId."' AND M.GpsTime >= '".$t1->format('Y-m-d H:i:s')."' AND M.GpsTime <= '".$t2->format('Y-m-d H:i:s')."' AND Valid = 1 ORDER BY M.GpsTime"; 
	$tsql = "SELECT * FROM [tavl].[Message] AS M with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
			LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
			where DS.Name like 'Ignition%' AND M.ObjectId = ? AND 
			M.MessageId >= ? AND M.VisibleSatelites <> 0 AND M.MessageId <= ? AND Valid = 1 ORDER BY M.GpsTime"; 
	//echo $tsql."<br>";
	// $stmt = sqlsrv_query( $connection, $tsql);  
    $result = array();
	$params=array($objectId,$m1,$m2);
    $stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
    {   
    	$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;

        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	// echo "hello";
        	if (!array_key_exists('sl', $result))
        	{
        		// echo "hello";
        		$result['sl'][0] = $row['Y'];
        		$result['sl'][1] = $row['X'];
        	}
        	$result['el'][0] = $row['Y'];
        	$result['el'][1] = $row['X'];
        		if ($row['Value'] == 1)
        		{
					// array_push($speeds,$row['VectorSpeed']);
        			if ($row['VectorSpeed'] > 100 && $row['VectorSpeed'] < 150 && $prev_os_time != '')
        			{
        				$os_duration += getDatetimeDifference($prev_os_time,$row['GpsTime']);
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['VectorSpeed'] > 100 && $row['VectorSpeed'] < 150 && $prev_os_time == '')
        			{
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['VectorSpeed'] < 100)
        			{
        				$prev_os_time = "";
        			}

        			if ($lat < 0.0 && $lon < 0.0)
					{
					    $lat = $row['Y'];
					    $lon = $row['X'];       
					}
					else 
					{


						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
						$lat = $row['Y'];
					    $lon = $row['X']; 

					}
        			

    				if ($prev_eng_time!= '')
        			{
        				$eng_duration += getDatetimeDifference($prev_eng_time,$row['GpsTime']);
        				$prev_eng_time = $row['GpsTime'];
        			}
        			else
        			{
        				$prev_eng_time = $row['GpsTime'];
        			}
        			
        			if ($prev_mov_time!= '' && $row['VectorSpeed'] > 0)
        			{

        				$mov_duration += getDatetimeDifference($prev_mov_time,$row['GpsTime']);
        				$prev_mov_time = $row['GpsTime'];

        			}
        			else if($prev_mov_time == '')
        			{
        				$prev_mov_time = $row['GpsTime'];
        			}
        			if ($prev_idle_time!= '' && $row['VectorSpeed'] == 0)
        			{

        				$idle_duration += getDatetimeDifference($prev_idle_time,$row['GpsTime']);
        				$prev_idle_time = $row['GpsTime'];

        			}
        			else if($prev_idle_time == '')
        			{
        				$prev_idle_time = $row['GpsTime'];
        			}
					$lat = $row['Y'];
					$lon = $row['X']; 
        		}
        		else if ($row['Value'] == 0)
        		{
        			$prev_eng_time = '';
        			$prev_mov_time = '';
        			$prev_idle_time = '';
        			$prev_os_time = "";
        		}
        		


        	
        	
           

            
        } 
        $result['dis'] = $distance;
        $result['eng_dur'] = $eng_duration;
        $result['mov_dur'] = $mov_duration;
        $result['idle_dur'] = $idle_duration;
        $result['os_dur'] = $os_duration;

        return $result;
        // echo $distance."<br>";
        // echo $eng_duration."<br>";
        // echo $mov_duration."<br>";
        // echo $idle_duration."<br>";
        // echo $os_duration."<br>";
    }
}
function seconds2DHMS1($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor(($ss%86400)/3600);
	$d = floor(($ss%2592000)/86400);
	$M = floor($ss/2592000);
	if ($ss < 60)
		return sprintf("%02d", $s);
	else if ($ss >= 60 && $ss < 3600)
		return sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 3600 && $ss < 86400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 86400 && $ss < 2678400)
		return sprintf("%02d", $d).":".sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else
		return sprintf("%02d", $M).":".sprintf("%02d", $d).":".sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
}




function seconds2DHMS($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor($ss/3600);
	// $d = floor(($ss%2592000)/86400);
	// $M = floor($ss/2592000);
	if ($ss < 60)
		return sprintf("%02d", $s);
	else if ($ss >= 60 && $ss < 3600)
		return sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 3600 && $ss < 86400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 86400 && $ss < 2678400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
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

function getGeocodedLocation_bulk($coordinatesList) {
    try {
        $url = 'http://192.168.20.239:779/bulkgeopoints1';

        $payload = json_encode([
            'coordinates' => $coordinatesList
        ]);

        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($payload)
            ]
        ]);

        $response = curl_exec($curl);

        if ($response === false) {
            throw new Exception(curl_error($curl));
        }

        curl_close($curl);

        $data = json_decode($response, true);

        if (isset($data['locations'])) {
            return $data['locations']; // Return the list of resolved locations
        } else {
            return [];
        }

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        return [];
    }
}


function getNearestArea($lat, $long) {
 try{
    // $resp = file_get_contents("http://192.168.20.251/near_by_area.php?lat=".$lat."&lon=".$long);
  	// $resp = explode(",", $resp);
  	// return $resp;

	  $resp = getGeocodedLocation($lat,$long);
	  return $resp;
    }
 //catch exception
  catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
  }
}


function alldriverscored_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track,$dates,$speedlimit){
	

	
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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
		}

	}



	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$overspeedcount=0;
	$excess_idling=0;
	$score = 0;
	$total_distance = 0;
	$grade='NA';
	// $speedlimit=50;
	$mile=array();
	$overspeed = false;
	$lat = -1.0;
	$lon = -1.0;
	$max_speed = 0;
	$last_packet = '';
	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
	$prev_speed = null;
	$prev_time  = '';

	$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{  

			// Distance calculation 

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
							$dis = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $dis;
							$total_distance += $dis;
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
							$dis = getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += $dis;
							$total_distance += $dis;
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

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
    				if ($idle_dur > 300)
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

				if ($idle_dur > 300)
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

			// Harsh Violation
			if($row['Ignition'] == 1 ){
			
				if($prev_speed==null){
					$prev_speed = $row['Speed'];
					$prev_time = $row['GpsTime'];
					
					
				}
				else if(($prev_speed - $row['Speed']<-20) && (strtotime($row['GpsTime']->format('d/m/Y H:i:s')) - strtotime($prev_time->format('d/m/Y H:i:s'))) < 50){
					
					$prev_speed = $row['Speed'];
					$prev_time = $row['GpsTime'];
					$harsh_brake+=1;
				}
				else if(($prev_speed - $row['Speed']>30) && (strtotime($row['GpsTime']->format('d/m/Y H:i:s')) - strtotime($prev_time->format('d/m/Y H:i:s'))) < 50){
					$prev_speed = $row['Speed'];
					$prev_time = $row['GpsTime'];
					$harsh_acc+=1;
				}

				
			}




		}
	}
	


	
	$allow_event_km=0.02/100; // 0.2
	$dis = $total_distance*$allow_event_km; // 105.8
	$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling; //6
	if($sum>0){
		$div = $sum / $dis;
		$score = 10/$div;
	}
	else{
		$score = 10;
	}

	$grade = "";
	if($score>=8 && $score<=10){
		$grade="Excellent";
	}
	else if($score>=6 && $score<8){
		$grade="Good";
	}
	else if($score>=4 && $score<6){
		$grade="Average";
	}
	else if($score>=2 && $score<4){
		$grade="Bad";
	}
	else{
		$grade="Poor";
	}


	$temp = array();
	$temp["harsh_acc"]=$harsh_acc;
	$temp["harsh_brake"]=$harsh_brake;
	$temp["overspeedcount"]=$overspeedcount;
	$temp["excess_idling"]=$excess_idling;
	$temp["seat_belt"]=$seat_belt;
	$temp["total_distance"]=round($total_distance,2);
	$temp["score"]=round($score,2);
	$temp["grade"]=$grade;
	

	return $temp;

	
}





function getVehicleDetails_list($connection, $objectid) {
	$detail =array();
	 // echo "OK";die;
	$tsql = "SELECT vd.OBJECTID ,  vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , 
			vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,
			vd.BRANCH_NAME,vd.FatherName,vd.CellNo,v.PETROL_AVG,v.DIESAL_AVG,v.CNG_AVG, vd.Vehicle_Id
		FROM VehiclesDetails  vd  with (NOLOCK)  inner join VEHICLES v  with (NOLOCK) on v.OBJECTIDINT = vd.OBJECTIDINT
		WHERE vd.OBJECTID in ($objectid)";  
 
	 /* Execute the query. */  
	// echo $tsql;
	// die;
	$params=array($objectid);
	// $detail['REG'] = '-';
	// 		$detail['MAKE'] = '-';
	// 		$detail['MODEL'] = '-';
	// 		$detail['YEAR'] = '-';
	// 		$detail['COLOR'] ='-';
	// 		$detail['ENG'] ='-';
	// 		$detail['CHS'] ='-';
	// 		$detail['CN'] = '-';
	// 		$detail['DOI'] = '-';
	// 		$detail['CORP_BRANCH'] ='-';
	// 		$detail['FatherName'] = '-';
	// 		$detail['CellNo'] = '-';
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			// print_r($row);
			$detail[ $row['OBJECTID']]['REG'] = $row['Vehicle_RegistrationNo'];
			$detail[ $row['OBJECTID']]['MAKE'] = $row['Vehicle_Make'];
			$detail[ $row['OBJECTID']]['MODEL'] = $row['Vehicle_Model'];
			$detail[ $row['OBJECTID']]['YEAR'] = $row['Vehicle_Year'];
			$detail[ $row['OBJECTID']]['COLOR'] = $row['Vehicle_Color'];
			$detail[ $row['OBJECTID']]['ENG'] = $row['Vehicle_EngineNo'];
			$detail[ $row['OBJECTID']]['CHS'] = $row['Vehicle_ChasisNo'];
			$detail[ $row['OBJECTID']]['CN'] = $row['CustomerName'];
			$detail[ $row['OBJECTID']]['DOI'] = $row['Vehicle_DateOfInstallation'];
			$detail[ $row['OBJECTID']]['CORP_BRANCH'] = $row['BRANCH_NAME'];
			$detail[ $row['OBJECTID']]['FatherName'] = $row['FatherName'];
			$detail[ $row['OBJECTID']]['CellNo'] = $row['CellNo'];
			$detail[ $row['OBJECTID']]['PETROL_AVG'] = $row['PETROL_AVG'];
			$detail[ $row['OBJECTID']]['DIESAL_AVG'] = $row['DIESAL_AVG'];
			$detail[ $row['OBJECTID']]['CNG_AVG'] = $row['CNG_AVG'];
			$Vid = $row['Vehicle_Id'];
			$sub_query1 = "select dbo.[GetVehiclesUserName]($Vid)";
        
			$stmt1 = sqlsrv_query($connection, $sub_query1);
			$row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			if ($row1[0] != '-' && isset($row1[0]) && !empty($row1[0])) {
				// $detail['FatherNameuser'] = $row1[0];
				// array_push($temp,(string) $row1[0]);
				$detail[ $row['OBJECTID']]['username'] = str_replace("?","", utf8_decode($row1[0]));
			} else {
				// $detail['FatherNameuser'] = 'No Name Found'; // or some default value
				// array_push($temp,(string) $row[10]);
				$detail[ $row['OBJECTID']]['username'] = str_replace("?","", utf8_decode($row['CustomerName']));
			}
		}  
		return $detail;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
 }


function getVehicleDetails($connection, $objectid) {
	$detail =array();
	 // echo "OK";die;
	$tsql = "SELECT vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , 
			vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,
			vd.BRANCH_NAME,vd.FatherName,vd.CellNo,vd.Vehicle_Id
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
			// $stmt1 = sqlsrv_query($connection, $sub_query1);
			// $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			// if ($row1 !== null) {
			// 	// $detail['FatherNameuser'] = $row1[0];
			// 	$detail['CN'] = $row1[0];
			// } else {
			
			// 	$detail['CN'] = $row['CustomerName'];
			// }

			$detail['CN'] = $row['CustomerName'];
			$detail['DOI'] = $row['Vehicle_DateOfInstallation'];
			$detail['CORP_BRANCH'] = $row['BRANCH_NAME'];
			// $detail['FatherName'] = $row['FatherName'];
			$detail['CellNo'] = $row['CellNo'];

			$Vid = $row['Vehicle_Id'];
			$sub_query1 = "select dbo.[GetVehiclesUserName]($Vid)";
			$stmt1 = sqlsrv_query($connection, $sub_query1);
			$row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			if ($row1 !== null) {
				// $detail['FatherNameuser'] = $row1[0];
				// array_push($temp,(string) $row1[0]);
				$detail['FatherName'] = str_replace("?","", utf8_decode($row1[0]));
			} else {
				// $detail['FatherNameuser'] = 'No Name Found'; // or some default value
				// array_push($temp,(string) $row[10]);
				$detail['FatherName'] = str_replace("?","", utf8_decode($row['FatherName']));
			}
		}  
		return $detail;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
 }
 
 
 
 function getVehicleDetails2($connection, $vid) {
	$detail =array();
	 // echo "OK";die;
	$tsql = "SELECT cdv.Vehicle_RegistrationNo,cdv.Vehicle_Make , cdv.Vehicle_Model , cdv.Vehicle_Year , cdv.Vehicle_Color, cdv.Vehicle_EngineNo ,cdv.Vehicle_ChasisNo,cdv.CustomerName,cdv.Vehicle_DateOfInstallation 
		FROM CRMVehiclesDetails_V cdv 
		WHERE Vehicle_Id = ?";  
 
	 /* Execute the query. */  
 
	$params=array($vid);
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

			// $sub_query1 = "select dbo.[GetVehiclesUserName]($vid)";
        
			// $stmt1 = sqlsrv_query($connection, $sub_query1);
			// $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			// if ($row1 !== null) {
			// 	// $detail['FatherNameuser'] = $row1[0];
			// 	$detail['CN'] = $row1[0];
			// } else {
			
			// 	$detail['CN'] = $row['CustomerName'];
			// }

			$detail['CN'] = $row['CustomerName'];
			
			$detail['DOI'] = $row['Vehicle_DateOfInstallation'];
		}  
		return $detail;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
 }


 
function getCustomerDetails1($connection, $v_id) {
	$cust_detail =array();
	$tsql = "SELECT C.FNAME ,A.VEH_REG,C.LNAME FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.V_ID = ?";  
	 /* Execute the query. */  

	$params=array($v_id);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
			$cust_detail['LNAME'] = $row['LNAME'];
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

 function getCustomerDetails($connection, $objectid) {
	$cust_detail =array();
	$tsql = "SELECT C.FNAME ,A.VEH_REG FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.OBJECTID = ?";  
	 /* Execute the query. */  

	$params=array($objectid);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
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



function get_summary_report($connection, $connection_crm, $objectid, $st, $et, $vehicle_id, $dates)
{


	 /* ===============================
       1. GET MONTH & YEAR FROM ST
    =============================== */
    $month = (int)date('m', strtotime($st));   // e.g. 11
    $year  = (int)date('Y', strtotime($st));   // e.g. 2025

    /* ===============================
       2. MONTHLY CALCULATION QUERY
    =============================== */
    $sql = "
        SELECT 
            ISNULL(SUM(Distance),0)   AS total_distance,
            ISNULL(SUM(FuelBurned),0) AS fuel_burned,
            ISNULL(SUM(FuelCost),0)   AS fuel_cost
        FROM [Tracking].[dbo].[MonthlyCalculation] WITH (NOLOCK)
        WHERE Vehicle_id = ?
          AND [Month] = ?
          AND [Year] = ?
    ";

    $params = [$vehicle_id, $month, $year];
    $stmt = sqlsrv_prepare($connection, $sql, $params);

    if (!$stmt || !sqlsrv_execute($stmt)) {
        print_r(sqlsrv_errors());
        return false;
    }

    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

    // /* ===============================
    //    3. RETURN RESULT
    // =============================== */
    // return [
    //     'vehicle_id'     => $vehicle_id,
    //     'total_distance' => round((float)$row['total_distance'], 2),
    //     'fuel_burned'    => round((float)$row['fuel_burned'], 2),
    //     'fuel_cost'      => round((float)$row['fuel_cost'], 2),
    //     'month'          => $month,
    //     'year'           => $year
    // ];

	$fuel_prices = get_fuel_prices($connection_crm,$st);

    $fuel_burned = 0.0;
	$fuel_avg = get_fuel_avg($connection_crm, $objectid);
    if ($fuel_avg['petrol'] > 0){
         $avg = $fuel_avg['petrol'];
    }else if ($fuel_avg['cng'] > 0){
        $avg = $fuel_avg['cng'];
    }
    else if ($fuel_avg['diesel'] > 0){
        $avg = $fuel_avg['diesel'];
    }

    return [
        'total_distance' => round((float)$row['total_distance'], 2),
        'fuel_burned'    => round((float)$row['fuel_burned'], 2),
        'avg'      => $avg
    ];
}

// function get_summary_report($connection, $connection_crm, $objectid, $st, $et, $vehicle_id, $dates)
// {
//     $count = count($dates);
//     $sub_query = "";
//     $params = [];

//     for ($i = 0; $i < $count; $i++) {
//         $d = explode("-", $dates[$i]);
//         $tdate = "TrackData{$d[0]}{$d[1]}{$d[2]}";

//         if ($i == 0) {
//             $sub_query .= "SELECT [GpsTime], [X], [Y], [Speed], [Ignition] FROM [Tracking].[dbo].[{$tdate}] WITH (NOLOCK) WHERE V_Id = ? AND GpsTime >= ?";
//             $params[] = $vehicle_id;
//             $params[] = $st;
//             $sub_query .= ($count == 1) ? " AND GpsTime <= ? ORDER BY GpsTime ASC" : " UNION ";
//             if ($count == 1) $params[] = $et;
//         } elseif ($i == $count - 1) {
//             $sub_query .= "SELECT [GpsTime], [X], [Y], [Speed], [Ignition] FROM [Tracking].[dbo].[{$tdate}] WITH (NOLOCK) WHERE V_Id = ? AND GpsTime <= ? ORDER BY GpsTime ASC";
//             $params[] = $vehicle_id;
//             $params[] = $et;
//         } else {
//             $sub_query .= "SELECT [GpsTime], [X], [Y], [Speed], [Ignition] FROM [Tracking].[dbo].[{$tdate}] WITH (NOLOCK) WHERE V_Id = ? UNION ";
//             $params[] = $vehicle_id;
//         }
//     }

//     $fuel_avg = get_fuel_avg($connection_crm, $objectid);

//     $total_distance = 0.0;
//     $speed_sum = 0.0;
//     $packet_count = 0;
//     $latitude = 0.0;
//     $longitude = 0.0;

//     $stmt = sqlsrv_prepare($connection, $sub_query, $params);
//     if ($stmt && sqlsrv_execute($stmt)) {
//         while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
//             $speed = $row['Speed'];
//             $packet_count++;
//             $speed_sum += $speed;

//             if ($speed > 0){
//                 if($row['Ignition'] == 1) {
//                     if ($latitude != 0.0 && $longitude != 0.0) {
//                         $distance = getDistance($latitude, $longitude, $row['Y'], $row['X']);
//                         $total_distance += $distance;
//                     }
//                     $latitude = $row['Y'];
//                     $longitude = $row['X'];
//                 }
//             }
        
//         }
//     }else{
//         echo "Query preparation or execution failed:<br>";
//         if ($stmt === false) {
//             echo "sqlsrv_prepare failed.<br>";
//         }
//         echo "SQL Error Details:<br>";
//         print_r(sqlsrv_errors());        
//     }

//     $avg_speed = $packet_count > 0 ? round($speed_sum / $packet_count, 2) : 0.0;
    

// 			$fuel_prices = get_fuel_prices($connection_crm,$st);

//     $fuel_burned = 0.0;
//     if ($fuel_avg['petrol'] > 0){
//         $fuel_burned = round($total_distance / $fuel_avg['petrol'], 2);
//         $avg = $fuel_avg['petrol'];
//     }else if ($fuel_avg['cng'] > 0){
//         $fuel_burned = round($total_distance / $fuel_avg['cng'], 2);
//         $avg = $fuel_avg['cng'];
//     }
//     else if ($fuel_avg['diesel'] > 0){
//         $fuel_burned = round($total_distance / $fuel_avg['diesel'], 2);
//         $avg = $fuel_avg['diesel'];
//     }
// 			$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);

//     return [
//         'total_distance' => round($total_distance, 2),
//         'fuel_burned'    => $fuel_burned,
//         'avg'      => $avg
//     ];
// }



function fetchZoneCoordinates($connection, $zones) {
    foreach ($zones as $index => $zone) {
        $coords = [];
        $polygonZone = sqlsrv_prepare($connection, "
            SELECT [PolygonZoneId], [FleetZoneId], [Order], [X], [Y]
            FROM [ERP_Tracking].[dbo].[PolygonZone]
            WHERE FleetZoneId = ?;
        ", [$zone['zoneid']]);

        if ($polygonZone && sqlsrv_execute($polygonZone)) {
            while ($row = sqlsrv_fetch_array($polygonZone, SQLSRV_FETCH_ASSOC)) {
                $coords[] = ['X' => $row['X'], 'Y' => $row['Y']];
            }

            if (count($coords) > 0 && ($coords[0]['X'] !== end($coords)['X'] || $coords[0]['Y'] !== end($coords)['Y'])) {
                $coords[] = $coords[0];
            }

            $zones[$index]['coordinates'] = $coords;
        } else {
            echo "Error fetching zone coordinates.\n";
            die(print_r(sqlsrv_errors(), true));
        }
    }

    return $zones;
}
function polygonArrayToString($polygonArray) {
    $flat = [];
    foreach ($polygonArray as $point) {
        $flat[] = $point['X'];
        $flat[] = $point['Y'];
    }
    return implode(',', $flat);
}


function getVehicleDetails_V_ID($connection, $vehicleid) {
	$detail =array();
	 // echo "OK";die;
			 $tsql = "SELECT vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,vd.BRANCH_NAME,vd.FatherName ,vd.Vehicle_Id
				 FROM VehiclesDetails vd 
				 WHERE vd.Vehicle_Id=".$vehicleid."";  
	
	 /* Execute the query. */  
 
	 $stmt = sqlsrv_query( $connection, $tsql);  
		
	 if ( $stmt )  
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
			 $Vid = $row['Vehicle_Id'];
			 $sub_query1 = "select dbo.[GetVehiclesUserName]($Vid)";
			 
			 // $params=array();
			 $stmt1 = sqlsrv_query($connection, $sub_query1);
			 $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			 if ($row1 !== null) {
				 $detail['FatherNameuser'] = $row1[0];
			 } else {
				 $detail['FatherNameuser'] = 'No Name Found'; // or some default value
			 }
 
 
			 $detail['FatherName'] = $row['FatherName'];
			 // $detail['FatherNameuser'] = $row1[0];
		 }  

		//  var_dump($detail);
		//  die;
		  return $detail;
	 }   
	 else   
	 {  
		  echo "Error in statement execution.\n";  
		  die( print_r( sqlsrv_errors(), true));  
	 }  
 }
 
function get_fuel_avg_VID($connection,$Vehicle_Id)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE V_ID = ".$Vehicle_Id;  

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


function get_Hydrant_report1test($connection,$vehicle_id,$start_time,$end_time,$dates, $plant){
    $recordedPlants=array();
    $vehicleStates = [];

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
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] 
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;


    $tripData = [];
    $locationArray=array();
    $stmt = sqlsrv_prepare($connection, $sub_query, $params);

    if ($stmt && sqlsrv_execute($stmt)) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
             if (!($row['GpsTime'] instanceof DateTime)) {
                echo "GpsTime is not DateTime for row:\n";
                // print_r($row);
                $row['GpsTime'] = new DateTime($row['GpsTime']);
            }
            $tripData[] = $row;
        }
    } else {
        echo "Error fetching trip data.\n";
        die(print_r(sqlsrv_errors(), true));
    }


    $DEBUG = false; // Toggle this to true for detailed logs

    foreach ($tripData as $row) {
        $vehicleId = $row['V_Id'];
        $vehiclePoint = ['X' => $row['X'], 'Y' => $row['Y']];

        // Ensure GpsTime is valid
        if (!isset($row['GpsTime']) || !($row['GpsTime'] instanceof DateTime)) {
            if ($DEBUG) {
                echo "⚠️ Invalid GpsTime found:\n";
                print_r($row);
            }
            continue;
        }

        $currentTime = clone $row['GpsTime'];

        if ($row['Ignition'] == 1) {
            foreach ($plant as $plantZone) {
                $plantName = $plantZone['Name'];

                if (!isset($vehicleStates[$vehicleId][$plantName])) {
                    $vehicleStates[$vehicleId][$plantName] = [
                        'inPlantSince' => null,
                        'plantConfirmed' => false,
                        'plantExit' => null,
                        'wasInPlant' => false,
                        'lastExitTime' => null,
                        'insidePlant' => false
                    ];
                }

                $state = &$vehicleStates[$vehicleId][$plantName];

                $polygonString = polygonArrayToString($plantZone['coordinates']);
                $inThisPlant = IsPointInPolygon($polygonString, $vehiclePoint['X'], $vehiclePoint['Y']);

                if ($inThisPlant) {
                    if (!$state['insidePlant']) {
                        $state['inPlantSince'] = clone $currentTime;
                        $state['insidePlant'] = true;

                        if ($DEBUG) {
                            echo "➡️ Vehicle $vehicleId entered $plantName at " . $currentTime->format('Y-m-d H:i:s') . "\n";
                        }
                    }

                    if (!$state['plantConfirmed'] && $state['inPlantSince']) {
                        $diff = $currentTime->getTimestamp() - $state['inPlantSince']->getTimestamp();

                        if ($diff >= 180) {
                            $state['plantConfirmed'] = true;
                            $state['wasInPlant'] = true;

                            if ($DEBUG) {
                                echo "✅ Vehicle $vehicleId confirmed inside $plantName for 3+ minutes.\n";
                            }
                        }
                    }
                } else {
                    if ($state['plantConfirmed'] && $state['wasInPlant']) {
                        $exitTimeStr = $currentTime->format('Y-m-d H:i:s');

                        if ($state['lastExitTime'] !== $exitTimeStr) {
                            $recordedPlants[$vehicleId][] = [
                                'Hydrant' => $plantName,
                                'plant_exit_time' => $exitTimeStr,
                            ];

                            $state['lastExitTime'] = $exitTimeStr;

                            if ($DEBUG) {
                                echo "⬅️ Vehicle $vehicleId exited $plantName at $exitTimeStr\n";
                            }
                        }

                        // Reset after confirmed exit
                        $state['inPlantSince'] = null;
                        $state['plantConfirmed'] = false;
                        $state['wasInPlant'] = false;
                        $state['insidePlant'] = false;
                    }

                    // Ensure the plant state is marked as "outside"
                    $state['insidePlant'] = false;
                }
            }
        }
    }



    return $recordedPlants;
}

