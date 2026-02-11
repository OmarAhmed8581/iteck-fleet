<?php
require_once('../database.php');
header('Access-Control-Allow-Origin: *');


$dbhandle = crm_connection();

$search = $_GET['search'] ?? '';
$page = $_GET['page'] ?? 1;
$limit = 5;
$offset = ($page - 1) * $limit;

$sql = "SELECT ZoneId, Name, FleetId, Route, ZoneColor, cordinates
        FROM [Fleetzone]
        WHERE FleetId = 1378
        AND Name LIKE ?
        ORDER BY Name ASC
        OFFSET ? ROWS FETCH NEXT ? ROWS ONLY";

$params = ["$search%", $offset, $limit];


$stmt = sqlsrv_query($dbhandle, $sql, $params);
$results = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $results[] = $row;
}

header('Content-Type: application/json');
echo json_encode([
    "results" => $results,
    "pagination" => ["more" => count($results) === $limit]
]);
?>