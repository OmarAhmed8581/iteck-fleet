<?php
require_once 'response.php';

function get_date_range($st,$et){
	$period = new DatePeriod(
		new DateTime($st),
		new DateInterval('P1D'),
		new DateTime($et)
   );

   return $period; 
}

function get_vehicle_loc($connection,$v_id){
	// $vehicles = array();
    $tsql = "SELECT V_Id, GpsTime, Y, X, Speed, Ignition  FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id =  ".$v_id.";";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
	    $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
    	
        // if (!$row) error("NO_DATA_FOUND", 404);
        sqlsrv_free_stmt( $stmt);
        return $row;
    }   
    else   
    {  
          error("DATABASE_QUERY_FAILED", 500);
    }  


}

function getGeocodedLocation($lat, $long) {
    $resp = file_get_contents("http://maps.nsnav.com/near_by.php?lat=".$lat."&lon=".$long);

    return $resp;
}

function vehicle_details($connection,$v_reg){
    	// $vehicles = array();
    $tsql = "SELECT [VehicleId]
  FROM [Tracking].[dbo].[VehicleSummary] where VehicleRegistration =  '".$v_reg."';";  
    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
	    $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
    	
        if (!$row) error("Vehicle ".$v_reg." Not Found", 404);
        sqlsrv_free_stmt( $stmt);
        return $row;
    }   
    else   
    {       
         if (!$stmt) error("DATABASE_QUERY_FAILED", 500); 
    }  

}

function getGeocodedLocation_bulk($coordinatesList) {
    try {
        $url = 'http://192.168.20.244:779/bulkgeopoints1';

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

function get_dates_report($connection_tracking, $start_time, $end_time, $vehicle_id, $veh_reg) {
    
    
    $date = get_date_range($start_time, $end_time);
    foreach ($date as $d) {
                $dates[] = $d->format("Y-m-d"); 
            }
    $count = count($dates);
    $query_parts = [];
    $params = [];
    $coordinatesList = [];



    foreach ($dates as $i => $date) {
       
        $d1 = explode("-", substr($date, 0, 10));
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

        $base_query = "SELECT [GpsTime], [Y] as lat, [X] as lng, [Angle], [Speed], [Ignition] FROM [Tracking].[dbo].[$tdate] WITH (NOLOCK) WHERE V_Id = ?";

        if ($i == 0) {
            $params[] = $vehicle_id;
            $base_query .= " AND GpsTime >= ?";
            $params[] = $start_time;
            if ($count == 1) {
                $base_query .= " AND GpsTime <= ?";
                $params[] = $end_time;
            }
        } elseif ($i == $count - 1) {
            $params[] = $vehicle_id;
            $base_query .= " AND GpsTime <= ?";
            $params[] = $end_time;
        } else {
            $params[] = $vehicle_id;
        }

        $query_parts[] = $base_query;
    }

    $sub_query = implode(" UNION ", $query_parts) . " ORDER BY GpsTime ASC";

    $stmt = sqlsrv_prepare($connection_tracking, $sub_query, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }

    sqlsrv_execute($stmt);

    $obj_arr = [];
    $lat = $lon = -1;
    $distance = 0;

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $row['GpsTime'] = $row['GpsTime']->format('Y-m-d H:i:s');
        $ignitionStatus = (int)$row['Ignition'];
        $row['Ignition'] = $ignitionStatus ? 'ON' : 'OFF';

        if ($row['Speed'] > 0) {
            if ($lat < 0.0 && $lon < 0.0) {
                $lat = $row['lat'];
                $lon = $row['lng'];
            } elseif ($ignitionStatus) {
                $distance += getDistance($lat, $lon, $row['lat'], $row['lng']);
                $lat = $row['lat'];
                $lon = $row['lng'];
            }
        }

        $status = 'NR';
        if ($ignitionStatus === 0) {
            $status = 'stopped';
        } elseif ($row['Speed'] == 0) {
            $status = 'idle';
        } else {
            $status = 'moving';
        }

        // $geoResponse = @file_get_contents("http://192.168.20.244:777/geopoint?lat={$lat}&lng={$lon}");
        // $geoData = json_decode($geoResponse);
        // $loc = $geoData->location ?? 'Unknown';

        $row['status'] = $status;
        $row['Direction'] = $row['Angle'];
        $row['Regno'] = $veh_reg;
        $row['Distance'] = $distance;
        // $row['Loc'] = $loc;
        unset($row['Angle']);
        //   $coordinatesList[] = [
        //     'lat' => $row['lat'],
        //     'lng' => $row['lng']
        // ];

                // Prepare for geolocation
        $key = round($row['lat'], 6) . ',' . round($row['lng'], 6); // round to avoid float mismatch
        $coordinateKeys[] = $key;
        $coordinatesList[] = ['lat' => $row['lat'], 'lng' => $row['lng']];
        $obj_arr[] = $row;
    }

    

    // foreach ($obj_arr as &$row) {
    //     $row['mileage'] = round($mileage, 2);
    //     $row['Loc'] = $locations[$index] ?? 'Unknown';
    // }
        // Add mileage and location name to each record
    $locationMap = getGeocodedLocation_bulk($coordinatesList);

    foreach ($obj_arr as $index => &$row) {
        // $row['mileage'] = round($mileage, 2);
        $key = $coordinateKeys[$index];
        $row['Loc'] = $locationMap[$key] ?? 'Unknown';
    }


    return $obj_arr;
}