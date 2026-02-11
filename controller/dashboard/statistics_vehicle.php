<?php 

session_start();
header('Access-Control-Allow-Origin: *');
require_once('../database.php');

header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);





$connection_tracking = track_connection();
$connection_crm = crm_connection();

$vehicle_list1 = array(); 
$vehicle_list2 = array(); 
$count2=1;
$vehicle_list = array();
$vehicle_id = array();
// $vehicle_list = array();
$data_link = array();
$total_fleet=0;
$address_status=false;

$v_id = $_POST['vehicle_id'];

date_default_timezone_set("Asia/Karachi");
$login_time = date("Y-m-d H:i:s");

$sql = "select sum(Distance) as Distance,sum(FuelConsumed) as FuelConsumed,sum(FuelCost) as FuelCost from CurrentDayVehicleSummary where DateKey = convert(date,getdate()) and VehicleId in( ".$v_id.")";
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
// today
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['Today']["fuel"]  = 0;
    $data['Today']["cost"]  = 0;
    $data['Today']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $data['Today']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $data['Today']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $data['Today']["cost"]  = round($row["FuelCost"],2);
    }
}

// yesterday
$sql = "select sum(Distance) as Distance,sum(FuelBurned) as FuelConsumed,sum(FuelCost) as FuelCost from VehicleSummary where DateKey = convert(date,getdate() - 1) and VehicleId in( ".$v_id.")";
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['Yesterday']["fuel"]  = 0;
    $data['Yesterday']["cost"]  = 0;
    $data['Yesterday']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $data['Yesterday']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $data['Yesterday']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $data['Yesterday']["cost"]  = round($row["FuelCost"],2);
    }
}
// this week
$sql = "SET DATEFIRST 1; SELECT 
        SUM(Distance) AS Distance,
        SUM(FuelBurned) AS FuelConsumed,
        SUM(FuelCost) AS FuelCost 
    FROM VehicleSummary 
    WHERE DateKey between (select dateadd(day,-6-datepart(dw, getdate()), CONVERT(date,getdate()))) and (select dateadd(day,-datepart(dw, getdate()), CONVERT(date,getdate())))
    AND VehicleId IN (".$v_id.")";

$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['This Week']["fuel"]  = 0;
    $data['This Week']["cost"]  = 0;
    $data['This Week']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $data['This Week']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $data['This Week']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $data['This Week']["cost"]  = round($row["FuelCost"],2);
    }
}

// last week
$sql = "SET DATEFIRST 1; select sum(Distance) as Distance,sum(FuelBurned) as FuelConsumed,sum(FuelCost) as FuelCost  
        FROM [Tracking].[dbo].[VehicleSummary]
        WHERE DateKey BETWEEN 
        DATEADD(DAY, -14 - (DATEPART(dw, GETDATE()) - 1), CONVERT(DATE, GETDATE()))
        AND DATEADD(DAY, -8 - (DATEPART(dw, GETDATE()) - 1), CONVERT(DATE, GETDATE())) and VehicleId in( ".$v_id.")";
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['Last Week']["fuel"]  = 0;
    $data['Last Week']["cost"]  = 0;
    $data['Last Week']["distance"]  = 0;
    if($row["FuelConsumed"]!=null){
        $data['Last Week']["fuel"]  = round($row["FuelConsumed"],2);
    }
    if($row["Distance"]!=null){
        $data['Last Week']["distance"]  = round($row["Distance"],2);
    }
    if( $row["FuelCost"]!=null)
    {
        $data['Last Week']["cost"]  = round($row["FuelCost"],2);
    }
}

$past_seven= date('Y-m-d', strtotime('-7 day'));
$sql = "select sum(fuelburned) as fuelburned , sum(FuelCost) as Fuelcost , sum(Distance) as Distance   from MonthlySummary where MONTH = month(getdate()) and VehicleId in( ".$v_id.")";
// echo $sql;
// die;
$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);

if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['This Month']["fuel"]  = 0;
    $data['This Month']["distance"]  = 0;
    $data['This Month']["cost"]  = 0;
    if($row["fuelburned"]!=null){
        $data['This Month']["fuel"]  = round($row["fuelburned"],2);
    }
    if($row["Distance"]!=null){
        $data['This Month']["distance"]  = round($row["Distance"],2);
    }
    if( $row["Fuelcost"]!=null)
    {
        $data['This Month']["cost"]  = round($row["Fuelcost"],2);
    }
}




// Get the first day of the previous month
$firstDayOfPreviousMonth = new DateTime('first day of last month');
// Get the last day of the previous month
$lastDayOfPreviousMonth = new DateTime('last day of last month');
// Format the dates to 'Y-m-d'
$startDate = $firstDayOfPreviousMonth->format('Y-m-d');
$endDate = $lastDayOfPreviousMonth->format('Y-m-d');


$sql = "

SELECT
    sum(FuelBurned) AS LastMonth_FuelBurned,
    sum(FuelCost) AS LastMonth_FuelCost,
    sum(Distance) AS LastMonth_Distance
 FROM VehicleSummary 
    WHERE DateKey BETWEEN '$startDate' AND '$endDate' 
AND VehicleId IN ( ".$v_id.") 

";

$params=array();
$stmt = sqlsrv_prepare($connection_tracking, $sql, $params);

if($stmt && sqlsrv_execute($stmt))
{ 
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $data['Last Month']["fuel"]  = 0;
    $data['Last Month']["distance"]  = 0;
    $data['Last Month']["cost"]  = 0;
    if($row["LastMonth_FuelBurned"]!=null){
        $data['Last Month']["fuel"]  = round($row["LastMonth_FuelBurned"],2);
    }
    if($row["LastMonth_Distance"]!=null){
        $data['Last Month']["distance"]  = round($row["LastMonth_Distance"],2);
    }
    if( $row["LastMonth_FuelCost"]!=null)
    {
        $data['Last Month']["cost"]  = round($row["LastMonth_FuelCost"],2);
    }
}

$date = date("Y-m-d");
$date = date_create($date);
$date = date_sub($date,date_interval_create_from_date_string("1 days"));

$total_mileage = 0;
$total_fuel = 0;
$total_cost = 0;
$total_trip = 0;

for($i=0; $i<7; $i++)
{
    $d = $date -> format("Y-m-d");
    $sql = "select sum(FuelBurned) as fuelburned ,sum(Distance) as distance, sum(FuelCost) as Fuelcost,sum(Trips) as Trips 
    from VehicleSummary with(nolock) where VehicleId in(".$v_id.") and DateKey >= '".$d." 00:00:00' and DateKey <= '".$d." 23:59:59'";
    $params=array();
    $stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
    if($stmt && sqlsrv_execute($stmt))
    { 
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        $data['past seven days']["Mileage"][$date -> format("Y-m-d")]=0.0;
        $data['past seven days']["Fuel"][$date -> format("Y-m-d")]=0.0;
        $data['past seven days']["FuelCost"][$date -> format("Y-m-d")]=0.0;
        $data['past seven days']["Trips"][$date -> format("Y-m-d")]=0.0;

        if($row["fuelburned"]!=null){
            $data['past seven days']["Fuel"][$date -> format("Y-m-d")] = round($row["fuelburned"],2);
            $total_fuel +=  round($row["fuelburned"],2);
        }
        if($row["distance"]!=null){
            $data['past seven days']["Mileage"][$date -> format("Y-m-d")]  = round($row["distance"],2);
            $total_mileage+=round($row["distance"],2);
        }
        if( $row["Fuelcost"]!=null)
        {
            $data['past seven days']["FuelCost"][$date -> format("Y-m-d")] = round($row["Fuelcost"],2);
            $total_cost +=  round($row["Fuelcost"],2);
        }

        if( $row["Trips"]!=null)
        {
            $data['past seven days']["Trips"][$date -> format("Y-m-d")] = $row["Trips"];
            $total_trip += $row["Trips"];
        }
    }

    date_sub($date,date_interval_create_from_date_string("1 days"));
}


$date = date("Y-m-d");
$date = date_create($date);
$date = date_sub($date,date_interval_create_from_date_string("1 days"));


for($i=0; $i<28; $i++)
{
    $d = $date -> format("Y-m-d");
    $sql = "select sum(FuelBurned) as fuelburned ,sum(Distance) as distance, sum(FuelCost) as Fuelcost,sum(Trips) 
    as Trips from VehicleSummary with(nolock) where VehicleId in(".$v_id.") and DateKey >= '".$d." 00:00:00' and DateKey <= '".$d." 23:59:59'";
    $params=array();
    $stmt = sqlsrv_prepare($connection_tracking, $sql, $params);
    if($stmt && sqlsrv_execute($stmt))
    { 
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        $data['past twenty eight days']["Mileage"][$date -> format("Y-m-d")]=0.0;
        $data['past twenty eight days']["Fuel"][$date -> format("Y-m-d")]=0.0;
        $data['past twenty eight days']["FuelCost"][$date -> format("Y-m-d")]=0.0;
        $data['past twenty eight days']["Trips"][$date -> format("Y-m-d")]=0.0;

        if($row["fuelburned"]!=null){
            $data['past twenty eight days']["Fuel"][$date -> format("Y-m-d")] = round($row["fuelburned"],2);
            // $total_fuel +=  round($row["fuelburned"],2);
        }
        if($row["distance"]!=null){
            $data['past twenty eight days']["Mileage"][$date -> format("Y-m-d")]  = round($row["distance"],2);
            // $total_mileage+=round($row["distance"],2);
        }
        if( $row["Fuelcost"]!=null)
        {
            $data['past twenty eight days']["FuelCost"][$date -> format("Y-m-d")] = round($row["Fuelcost"],2);
            // $total_cost +=  round($row["Fuelcost"],2);
        }

        if( $row["Trips"]!=null)
        {
            $data['past twenty eight days']["Trips"][$date -> format("Y-m-d")] = $row["Trips"];
            // $total_trip += $row["Trips"];
        }
    }

    date_sub($date,date_interval_create_from_date_string("1 days"));
}

$data["average mileage"] = round($total_mileage/7,2);
$data["average fuel"] = round($total_fuel/7,2);
$data["average cost"] = round($total_cost/7,2);
$data["average trips"] = round($total_trip/7,2);

echo json_encode($data);

?>