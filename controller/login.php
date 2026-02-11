<?php 

require_once('database.php'); 
ob_start();
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');


$email=$_POST['email'];
$pass=$_POST['password'];

$dbhandle = crm_connection();

$sub_query = "Select [FleetId], FleetTypeId , Report , GroupLimit , username from [ERP_Tracking].[dbo].[FleetLogin] with (NOLOCK)  where [WebTrackId]=? and [WebTrackPassword]=? AND [IsEnabled] = 1";
$params=array($email,$pass);
$stmt = sqlsrv_prepare($dbhandle, $sub_query, $params);
if($stmt && sqlsrv_execute($stmt))
{ 
	$data=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_NUMERIC);
	
	$stats = array('SECTOR1-N5','SECTOR2-N5',
	'SECTOR3-N5',
	'N5',
	'BEAT1-N5',
	'BEAT2-N5',
	'BEAT3-N5',
	'BEAT4-N5',
	'BEAT5-N5',
	'BEAT6-N5',
	'BEAT7-N5',
	'BEAT8-N5',
	'BEAT9-N5',
	'BEAT10-N5',
	'BEAT11-N5',
	'SECTOR1-M5',
	'SECTOR2-M5',
	'SECTOR-M3',
	'SECTOR-M4',
	'M5-ZONE',
	'BEAT-IMDC',
	'SECTOR1-M5-MUL',
	'SECTOR2-M5-SUK',
	'BEAT23-M5',
	'BEAT24-M5',
	'BEAT25-M5',
	'BEAT26-M5',
	'BEAT27-M5',
	'BEAT28-M5',
	'BEAT29-M5',
	'BEAT30-M5'
	);
	
	$stats_descon = array(
		"DESCON-AID",
		"DESCON-CDAS",
		"DESCON-ISD",
		"DESCON-MASTER",
		"DESCON-LMW",
		"CORPORATE-ADMIN",
		"DESCON-PGB",	
	);
	
	if($data!=""){
		$_SESSION['valid'] = true;
		$_SESSION['timeout'] = time();
		$_SESSION['username'] = $email;
		$_SESSION['FleetId'] = $data[0];
		$_SESSION["FleetTypeId"] = $data[1];
		$_SESSION["Report"] = $data[2];
		$_SESSION["GroupLimit"] = $data[3];
		$_SESSION["FleetuserEnable"] = $data[4];
	
		if (in_array(strtoupper($email), $stats))
		{
			$_SESSION['sector'] = 1;
		}
		else
		{
			$_SESSION['sector'] = 0;
		}
	
		if(in_array(strtoupper($email),$stats_descon))
		{
			$_SESSION['decson']=1;
			$_SESSION['sector']=-1;
		}
		else
		{
			$_SESSION['decson']=0;
		}
		$respond=array();
		$respond["Status"] = True;
		$respond["FleetId"] = $data[0];
		$respond["FleetTypeId"] = $data[1];
		echo json_encode($respond,JSON_INVALID_UTF8_IGNORE);
        die;
	}
	else{
		$respond["Status"] = FALSE;
		$respond["FleetId"] = 0;
		$respond["FleetTypeId"] = 0;
		echo json_encode($respond,JSON_INVALID_UTF8_IGNORE);
        die;
	}


}


?>