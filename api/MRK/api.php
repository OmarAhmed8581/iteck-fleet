<?php
require_once('database.php'); 

header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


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

$vehicleid = [342122, 342120, 342121];

$response = [];

$query = "SELECT [ENGINE],[VEH_REG],[CHASIS],[V_ID]
          FROM [ERP_Tracking].[dbo].[VEHICLES] 
          WHERE [V_ID] IN (?, ?, ?)";

$stmt = sqlsrv_prepare($connection_crm, $query, $vehicleid);
sqlsrv_execute($stmt);
$response = [];
$response = [];

sqlsrv_execute($stmt);
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $response[$row['VEH_REG']] = [
        "V_ID"       => $row['V_ID'],   
        "Engine No"  => $row['ENGINE'],
        "Chasis No"  => $row['CHASIS'],
        "GPS Time"   => null,
        "Latitude"   => null,
        "Longitude"  => null,
        "Speed"      => null,
        "location"   => null
    ];
}

foreach ($response as $vehReg => &$value) {
    $tracking_query = "SELECT 
        [GpsTime],
        [Y],
        [X],
        [Speed],
        Ignition
      FROM [Tracking].[dbo].[VehicleLastLocation]
      WHERE [V_Id] = ?";

    $tracking_params = [$value["V_ID"]];   
    $tracking_stmt = sqlsrv_prepare($connection_tracking, $tracking_query, $tracking_params);
    sqlsrv_execute($tracking_stmt);

    if ($tracking_row = sqlsrv_fetch_array($tracking_stmt, SQLSRV_FETCH_ASSOC)) {
        $value["GPS Time"] = $tracking_row['GpsTime']->format('Y-m-d H:i:s');
        $value["Latitude"] = $tracking_row['Y'];
        $value["Longitude"] = $tracking_row['X'];
        $value["Speed"] = $tracking_row['Speed'];
        $value["Ignition"] = $tracking_row['Ignition'];
        $value["location"] = getGeocodedLocation($tracking_row['Y'], $tracking_row['X']);
    }

    unset($value["V_ID"]); 
}

echo json_encode($response);

?>