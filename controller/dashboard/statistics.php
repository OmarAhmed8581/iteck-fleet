<?php 

session_start();
require_once('../database.php');
header('Content-type: application/json');
header('Access-Control-Allow-Origin: *');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);

if(!array_key_exists('FleetId',$_SESSION)){
    header('Content-type: application/json');
    $data=array();
    echo json_encode($data);
    die;
}



$connection_tracking = track_connection();
$connection_crm = crm_connection();

$FleetId=$_SESSION['FleetId'];

$vehicle_list1 = array(); 
$vehicle_list2 = array(); 
$count2=1;
$vehicle_list = array();
$vehicle_id = array();
// $vehicle_list = array();
$data_link = array();
$total_fleet=0;
$address_status=false;

$query  = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
inner join INSTALLATION i on i.V_ID = B.V_ID 
inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0  ORDER BY VEH_REG
";

$params=array($FleetId);
$stmt = sqlsrv_prepare($connection_crm, $query, $params);
$data=array();
if($stmt && sqlsrv_execute($stmt))
{ 
    
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){

        $temp=array();
        array_push($temp,(string) $row["OBJECTID"]);
        array_push($temp,(string) $row["V_ID"]);
        array_push($temp,(string) $row["VEH_REG"]);
        array_push($vehicle_list,(string) $row["OBJECTID"]);
        array_push($vehicle_id,(string) $row["V_ID"]);
        
        $temp1=array();
        $temp1['Objectid'] = (string) $row["OBJECTID"];
        $temp1['VEH_REG'] = (string) $row["VEH_REG"];
        $temp1['FNAME'] = (string) $row["FNAME"];
        $temp1['LNAME'] = (string) $row["LNAME"];
        $temp1['CORP_ID'] = (string) $row["CORP_ID"];
        $temp1['CORP_NAME'] = (string) $row["CORP_NAME"];
        $temp1['BANK_ID'] = (string) $row["BANK_ID"];
        $temp1['ENGINE'] = (string) $row["ENGINE"];
        $temp1['SEC_QUE'] = (string) $row["SEC_QUE"];
        $temp1['SEC_ANS'] = (string) $row["SEC_ANS"];
        $temp1['lat'] = 0.0;
        $temp1['lon'] = 0.0;
        $temp1['location'] = "N/A";
        $temp1['seatbelt'] = "-";
        $temp1['speed'] = 0;
        $temp1['status'] = "NR";
        // $temp1['Veh_reg'] = (string) $row[1];
        array_push($vehicle_list1,$temp);
        $vehicle_list2[(string) $row["V_ID"]] = $temp1;

        // array_push($vehicle_list2,$temp1);
        $total_fleet= $total_fleet + 1;
    }
}

if(count($vehicle_list)>500){
    $address_status=true;
}



$d1 = join(",",$vehicle_list);
$v_id = join(",",$vehicle_id);

date_default_timezone_set("Asia/Karachi");
$login_time = date("Y-m-d H:i:s");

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

$sql = "

SELECT
    sum(fuelburned) AS LastMonth_FuelBurned,
    sum(FuelCost) AS LastMonth_FuelCost,
    sum(Distance) AS LastMonth_Distance
FROM
    MonthlySummary
WHERE
    MONTH = MONTH(DATEADD(MONTH, -1, GETDATE()))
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