<?php 
require_once('../database.php');
// require_once('connection.php'); 
// require_once('database.php'); 
header('Access-Control-Allow-Origin: *');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
session_start();


function getfleetzone($connection,$fleet_id){
    $tsql = "
       select * from ERP_Tracking.dbo.Fleetzone with (NOLOCK) where Fleetid = ?
    ";

    
    $params = array($fleet_id);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{
      
        // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        if ($row === false) {
            // No result found
            return False;
        }

       
        return False;
    }   
    else   
    {  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
    }  
    return False;
}

$connection_tavl = tavl_connection();
$connection_crm = crm_connection();
if($_SESSION["FleetId"] == '1036'){
    $query="
        SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
        [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
        FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
        [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
        WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
        and [tavl2].[tavl].[Zone].ZoneGroupId in(165) ORDER BY 
        [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order]; 
";
}
else if($_SESSION["FleetId"] == '1233'){
    $query="
    SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
    [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
    FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
    [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
    WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
    and [tavl2].[tavl].[Zone].Name like '%SAW%' or  [tavl2].[tavl].[Zone].ZoneId   in (5033,5032,7895,7896, 8434, 8433, 8432, 8431, 8430,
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
    8364, 8363) ORDER BY 
    [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order];";
}
else if($_SESSION["FleetId"] == '1292'){
    $query="
    SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
    [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
    FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
    [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
    WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
    and [tavl2].[tavl].[Zone].Name like '%OK-%' or  [tavl2].[tavl].[Zone].ZoneId   in (6810, 6809, 6808, 6807, 6806, 6805,6826, 6825, 6824, 6823, 6822, 6821, 6820, 6819, 6818, 6817, 6816, 6815, 6814, 6813, 6812, 6811) ORDER BY 
    [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order];";
}
else if(  $_SESSION["FleetId"] == '1377' || $_SESSION["FleetId"] == '1393' || $_SESSION["FleetId"] == '1505' || $_SESSION["FleetId"] == '1150' ){
    $fleetId = (int)$_SESSION['FleetId'];

    $query = "
        SELECT 
            FZ.Name,
            FZ.ZoneId,
            PZ.[Order],
            PZ.X,
            PZ.Y,
            FZ.ZoneColor
        FROM 
            [ERP_Tracking].[dbo].[Fleetzone] AS FZ
        LEFT JOIN 
            [ERP_Tracking].[dbo].[PolygonZone] AS PZ
            ON FZ.ZoneId = PZ.FleetZoneId
        WHERE 
            FZ.[FleetId] = $fleetId
        ORDER BY 
            FZ.ZoneId, PZ.[Order];
    ";

    $connection_tavl = crm_connection();
}
else if($_SESSION["FleetId"] == '1378'){
    $today_full = date("Y-m-d");

    // 1) Get revenueid list for today's date
    $query = "
        SELECT [plotassignid],
            [datekey],
            [revenueid]
        FROM [ERP_Tracking].[dbo].[plot_assigned]
        WHERE datekey = '$today_full'
    ";

    $connection_crm = crm_connection();
    $result = sqlsrv_query($connection_crm, $query);

    $revenueid_list = "";

    // If record found, prepare IN('A','B','C')
    if ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {

        $parts = explode(",", $row["revenueid"]);

        // Clean + quote each value
        $cleaned = array_map(function($v) {
            return "'" . trim($v) . "'";
        }, $parts);

        $revenueid_list = implode(",", $cleaned);
    }

    // If empty, avoid SQL error
    if ($revenueid_list == "") {
        $revenueid_list = "'0'";  // ensures IN() is not empty
    }

    // 2) Use that list in FleetZone query
    $fleetId = (int)$_SESSION['FleetId'];

    $query = "
        SELECT 
            FZ.Name,
            FZ.ZoneId,
            PZ.[Order],
            PZ.X,
            PZ.Y,
            FZ.ZoneColor
        FROM 
            [ERP_Tracking].[dbo].[Fleetzone] AS FZ
        LEFT JOIN 
            [ERP_Tracking].[dbo].[PolygonZone] AS PZ
            ON FZ.ZoneId = PZ.FleetZoneId
        WHERE 
            FZ.[FleetId] = $fleetId 
            AND FZ.Name IN ($revenueid_list)
        ORDER BY 
            FZ.ZoneId, PZ.[Order];
    ";

    // echo $query;
    // die;

    // Use second database connection (as you wrote)
    $connection_tavl = crm_connection();

}
else if($_SESSION["FleetId"] == '1371'){
    $query="
    SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
    [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
    FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
    [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
    WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
    and [tavl2].[tavl].[Zone].ZoneId   in (6152) ORDER BY 
    [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order];";
}
else if($_SESSION["FleetId"] == '1237'){
    $query="
    SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
    [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
    FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
    [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
    WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
    and [tavl2].[tavl].[Zone].Name like '%ACKP%' or  [tavl2].[tavl].[Zone].ZoneId   in ( 5753, 5752, 5751, 5750, 5749, 5748, 5747, 5746, 5745, 5744,
    5743, 5742, 5741, 5740, 5739, 5738, 5737, 5736, 5735, 5734)  ORDER BY 
    [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order];";
}
else{

    $fleetId = (int)$_SESSION['FleetId'];
    if(getfleetzone($connection_crm,$fleetid)){
        // Zone Alert
        $query = "
            SELECT 
                FZ.Name,
                FZ.ZoneId,
                PZ.[Order],
                PZ.X,
                PZ.Y,
                FZ.ZoneColor
            FROM 
                [ERP_Tracking].[dbo].[Fleetzone] AS FZ
            LEFT JOIN 
                [ERP_Tracking].[dbo].[PolygonZone] AS PZ
                ON FZ.ZoneId = PZ.FleetZoneId
            WHERE 
                FZ.[FleetId] = $fleetId
            ORDER BY 
                FZ.ZoneId, PZ.[Order];
        ";

        $connection_tavl = crm_connection();


    }else{
        $query="
            SELECT [tavl2].[tavl].[Zone].Name, [tavl2].[tavl].PolygonZone.ZoneId,
            [tavl2].[tavl].PolygonZone.[Order],[tavl2].[tavl].PolygonZone.X,[tavl2].[tavl].PolygonZone.Y
            FROM [tavl2].[tavl].[Zone]   LEFT JOIN [tavl2].[tavl].PolygonZone ON 
            [tavl2].[tavl].[Zone].ZoneId = [tavl2].[tavl].PolygonZone.ZoneId  
            WHERE [tavl2].[tavl].[Zone].Enabled=1 and [tavl2].[tavl].[Zone].Deleted=0   
            and [tavl2].[tavl].[Zone].GroupId in(3, 1554) ORDER BY 
            [tavl2].[tavl].PolygonZone.ZoneId, [tavl2].[tavl].[PolygonZone].[Order]; 
        ";
    }
  
    
}

$response=array();
$params = array();
$stmt = sqlsrv_prepare($connection_tavl, $query, $params);
if($stmt && sqlsrv_execute($stmt))
{ 

    $stmt = sqlsrv_prepare($connection_tavl, $query, $params);
    if ($stmt && sqlsrv_execute($stmt)) { 
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $name = $row['Name'];
            $zoneId = $row['ZoneId'];
            $order = $row['Order'];
            $x = $row['X'];
            $y = $row['Y'];
            $zoneColor = isset($row['ZoneColor']) ? $row['ZoneColor'] : '#FF0000';

            // Organize the data into a structured response array
            if (!isset($response[$name])) {
                $response[$name] = array();  // Create an array for each Zone name
            }
            $response[$name][] = array('X' => $x, 'Y' => $y, 'Order' => $order, 'ZoneId' => $zoneId, 'zoneColor' => $zoneColor);
        }
        // $file_path = 'zone_data.json';  // You can change the filename/path as needed
        // file_put_contents($file_path, json_encode($response, JSON_PRETTY_PRINT));
    } else {
        // Handle errors
        die(print_r(sqlsrv_errors(), true));
    }

}

header('Content-type: application/json');
echo json_encode($response);

















?>