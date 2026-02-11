<?php 

require_once('../database.php');
header('Access-Control-Allow-Origin: *');
$token=$_GET['token'];
$query="select * from [ERP_Tracking].[dbo].[SummarySmsTokens] where [Token]='".$token."'";
$result = sqlsrv_query($connection_crm,$query);
$row=sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC);
$object_id = $row[1];
$reportstart = date_format($row[2], 'Y-m-d H:i:s');
$reportend = date_format($row[3], 'Y-m-d H:i:s');
$Expireddate = date_format($row[4], 'Y-m-d H:i:s');

$reportstart1=explode(" ",$reportstart);

$tuesday = strtotime("+1 day", strtotime($reportstart1[0]));
$tuesday = date("Y-m-d", $tuesday);
$wednesday = strtotime("+2 day", strtotime($reportstart1[0]));
$wednesday = date("Y-m-d", $wednesday);
$thursday = strtotime("+3 day", strtotime($reportstart1[0]));
$thursday = date("Y-m-d", $thursday);
$friday = strtotime("+4 day", strtotime($reportstart1[0]));
$friday = date("Y-m-d", $friday);
$saturday = strtotime("+5 day", strtotime($reportstart1[0]));
$saturday = date("Y-m-d", $saturday);
$sunday = strtotime("+6 day", strtotime($reportstart1[0]));
$sunday = date("Y-m-d", $sunday);

function trips_replay($connection,$objectid,$starttime,$endtime,$connection_crm){

    $query="exec GET_TRIPS_REPLAY '".$objectid."','".$starttime."','".$endtime."'";
    $result = sqlsrv_query($connection,$query);
    
    $source=0;
    $trips=0;
    $lat1=0.0;
    $lon1=0.0;
    $lat2=0.0;
    $lon2=0.0;

    $total_distance=0;
    $ignition_on=0;

    $speedlimit=85;

    $date_list=array();
    while($row=sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)){
        $temp=array();
        if($row[2]==1){
            if ($row[6] > $speedlimit){
                
                $lat1 = (float)$row[1];
                $lon1 = (float)$row[0];
                $url = "http://maps.nsnav.com/near_by.php?lat=".$lat1."&lon=".$lon1."";
                $address = file_get_contents($url);
                array_push($temp,$address);
                array_push($temp,$row[6]);
                array_push($date_list,$temp);

            }
          
        }
       
    }

    for($i=0;$i<$date_list.length;$i++){
        echo $date_list[i];
        die;
    }

    return $date_list;
}

$weekly_result=array("Monday"=>array(),"Tuesday"=>array(),"Wednesday"=>array(),"Thursday"=>array(),"Friday"=>array(),"Saturday"=>array(),"Sunday"=>array());
$weekly_result["Monday"]=trips_replay($connection_tavl,$object_id,$reportstart1[0]." 00:00:00",$reportstart1[0]." 23:59:59",$connection_crm);
$weekly_result["Tuesday"]=trips_replay($connection_tavl,$object_id,$tuesday." 00:00:00",$tuesday." 23:59:59",$connection_crm);
$weekly_result["Wednesday"]=trips_replay($connection_tavl,$object_id,$wednesday." 00:00:00",$wednesday." 23:59:59",$connection_crm);
$weekly_result["Thursday"]=trips_replay($connection_tavl,$object_id,$thursday." 00:00:00",$thursday." 23:59:59",$connection_crm);
$weekly_result["Friday"]=trips_replay($connection_tavl,$object_id,$friday." 00:00:00",$friday." 23:59:59",$connection_crm);
$weekly_result["Saturday"]=trips_replay($connection_tavl,$object_id,$saturday." 00:00:00",$saturday." 23:59:59",$connection_crm);
$weekly_result["Sunday"]=trips_replay($connection_tavl,$object_id,$sunday." 00:00:00",$sunday." 23:59:59",$connection_crm);

ob_start();
		header('Content-type: application/json');
		echo json_encode($weekly_result);
		header("Connection: close");
		header("Content-length: " . (string)ob_get_length());
		ob_end_flush();
		die;


























?>