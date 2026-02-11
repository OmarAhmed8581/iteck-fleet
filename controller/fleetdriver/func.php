<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header('Content-Type: application/json');
error_reporting(E_ALL);
require_once('../database.php');

$arr=array();
$connection_crm = crm_connection();

function SendMsg($message,$contact)
{
	global $connection_crm;
	header('Content-Type: text/plain');
	$sql = "INSERT INTO dbo.Messages ([SMS],[Number],[Status],[ScheduledDate],[EntryDate]) VALUES ('$message','$contact',0,GETDATE(),GETDATE())";

	$stmt = sqlsrv_query($connection_crm,$sql);
	if($stmt)
	{
		
	}
	else
	{
		print_r(sqlsrv_errors());
		die;
	}
}


?>