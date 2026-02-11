<?php
session_start();
require_once('../database.php');
header('Access-Control-Allow-Origin: *');


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);




// if(!array_key_exists('FleetId',$_SESSION)){
//     header('Content-type: application/json');
//     echo json_encode(['CLId' => "0",'count' => 0]);
//     die;
// }
$dbhandle = crm_connection();
$connection_tracking = track_connection();
$connection_autocall = AutoCall_connection();


$Fleetid=$_POST['fleetid'];
$vehicle_id = array();
$sub_query = "SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0 ORDER BY VEH_REG";


$params=array($Fleetid);
$stmt = sqlsrv_prepare($dbhandle, $sub_query, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
    while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_NUMERIC)){
        array_push($vehicle_id,$row[11]);
    }
}

$vehicle_id = join(",",$vehicle_id);

$max_zone_id = $_POST['max_zone_id'];
if($max_zone_id=="0"){
    $query="
        SELECT *
         FROM [AutoCalls].[dbo].[CallDetails] WITH (NOLOCK) where VehicleId in ($vehicle_id) AND LogTime >= DATEADD(HOUR, -6, GETDATE())  order by CLId Asc
    ";
    
    $result = sqlsrv_query($connection_autocall, $query);

    // Check if the query was successful
    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {


        $result = sqlsrv_query($connection_autocall, $query);

        if ($result === false) {
            die(print_r(sqlsrv_errors(), true));
        } else {
            // $cl_id=0;
            $count=0;
            $detail=array();
           
            while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){
                array_push($vehicle_id,$row['VehicleId']);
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
                         FROM [Tracking].[dbo].[ConsoleWarning] WITH (NOLOCK) where MessageText like '%Left%' and WarningId = ".$row['AlertId']."
                     ";
                     
                     $result1 = sqlsrv_query($connection_tracking, $query1);
                     $row1=sqlsrv_fetch_array( $result1, SQLSRV_FETCH_ASSOC);
                     if($row1!=Null){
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
            echo json_encode(['CLId' => $max_zone_id,'count' => $count, 'details' =>$detail]);
        }
    }    
   
}
else{
    $query="
        SELECT *
        FROM [AutoCalls].[dbo].[CallDetails] WITH (NOLOCK) where VehicleId in ($vehicle_id) and CLId> $max_zone_id  order by CLId Asc
    ";
    $result = sqlsrv_query($connection_autocall, $query);

    if ($result === false) {
        die(print_r(sqlsrv_errors(), true));
    } else {
        // $cl_id=0;
        $count=0;
        $detail=array();
       
        while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_ASSOC)){
            array_push($vehicle_id,$row['VehicleId']);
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
                     FROM [Tracking].[dbo].[ConsoleWarning] WITH (NOLOCK) where MessageText like '%Left%' and WarningId = ".$row['AlertId']."
                 ";
                 
                 $result1 = sqlsrv_query($connection_tracking, $query1);
                 $row1=sqlsrv_fetch_array( $result1, SQLSRV_FETCH_ASSOC);
                 if($row1!=Null){
                     $temp['Alert'] = $alert;
                     $temp['RegNum'] = $row['RegNum'];
                     $temp['AlertType'] = $row['AlertType'];
                     $temp['Alert'] = "Left zone ".$row1['ZoneName'];
                     $temp['PhoneNumber'] = $row['PhoneNumber'];
                     $temp['Callstatus'] = $row['CallStatus'];
                     array_push($detail,$temp);
                 }
 
             }
             else{
                 $temp['Alert'] = $alert;
                 $temp['RegNum'] = $row['RegNum'];
                 $temp['AlertType'] = $row['AlertType'];
                 $temp['Alert'] = 'Battery Tempering';
                 $temp['PhoneNumber'] = $row['PhoneNumber'];
                 $temp['Callstatus'] = $row['CallStatus'];
                 array_push($detail,$temp);
             }
            }
        }
        echo json_encode(['CLId' => $max_zone_id,'count' => $count, 'details' =>$detail]);
    }

}



?>