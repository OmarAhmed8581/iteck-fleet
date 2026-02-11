<?php

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = track_connection();
 
$arr = [
    "message" => "", 
    "success" => false,  
    "data" => []  
];

if (empty($conn)) {
    die(json_encode(["message" => "Connection failed", "errors" => sqlsrv_errors()]));
}else{
    if(isset($_POST['search'])){
        $input = $_POST['search'];
        search($conn,$arr,$input);
    }else{
        $arr['message'] = "Input is required";
    }
}
function search($conn,&$arr,$input){
    if (strlen($input) < 3) {
        return;
    }
    $search = "%".$input."%";

    $stmt = sqlsrv_prepare(
        $conn,
        "SELECT TOP (5) [id],
                [Name],
                [Latitude],
                [Longitude],
                [Street],
                CONCAT([Name], ',', [Street], ',', Area) as [location]
         FROM [Tracking].[dbo].[GeoPoints] WITH (NOLOCK)
         WHERE [Name] LIKE ? OR Street LIKE ? OR Area LIKE ?
         ORDER BY id DESC",
        [$search, $search, $search]
    );
    
    if (sqlsrv_execute($stmt)) {
        $arr["success"] = true;
        $zones = [];
    
        while ($result = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $arr['data'][] = [
                    "id"       => $result['id'],
                    "Name"         => $result['Name'],
                    "Latitude"      => $result['Latitude'],
                    "Longitude"      => $result['Longitude'],
                    "Street"        => $result['Street'] ?? null,
                    "location"    => $result['location'],
                ];
            }
        
    }else {
        $arr["message"] = "Query execution failed";
        $arr["errors"] = sqlsrv_errors();
        $arr["success"] = false;
    }
    if (empty($arr["data"])) {
        $arr["message"] = "No Data";
        $arr["success"] = false;
    }

}

echo json_encode($arr);

?>