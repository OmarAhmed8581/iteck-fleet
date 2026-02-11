<?php

header("Content-Type: application/json");

// Validate input
$lat1 = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$lon1 = isset($_GET['lon']) ? floatval($_GET['lon']) : null;
$lat2 = isset($_GET['lat2']) ? floatval($_GET['lat2']) : null;
$lon2 = isset($_GET['lon2']) ? floatval($_GET['lon2']) : null;

if ($lat1 === null || $lon1 === null || $lat2 === null || $lon2 === null) {
    echo json_encode(["error" => "Missing required parameters: lat, lon, lat2, lon2"]);
    exit;
}

// Build OSRM URL (public demo server)
$osrm_url = "http://221.120.248.123:5000/route/v1/driving/$lon1,$lat1;$lon2,$lat2?overview=simplified&geometries=geojson";
// echo $osrm_url;
// die;
// Call OSRM
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $osrm_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    echo json_encode(["error" => "Failed to reach OSRM server"]);
    exit;
}

// Decode OSRM JSON
$data = json_decode($response, true);

// Validate OSRM response
if (!isset($data['routes'][0])) {
    echo json_encode(["error" => "No route found"]);
    exit;
}

$route = $data['routes'][0];

// Output clean response
echo json_encode([
    "distance_meters" => $route["distance"],
    "duration_seconds" => $route["duration"],
    "polyline" => $route["geometry"],
    "source" => [$lat1, $lon1],
    "destination" => [$lat2, $lon2]
], JSON_PRETTY_PRINT);

