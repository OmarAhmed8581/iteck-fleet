<?php

	$serverName = "192.168.21.33"; 
    $uid = "crm";   
    $pwd = "sadoIOJDDAS03209203@$#%";  
    $databaseName = "ERP_Tracking"; 
    $connectionInfo = array( "UID"=>$uid,                            
                             "PWD"=>$pwd,                            
                             "Database"=>$databaseName); 


    $connection_crm = sqlsrv_connect( $serverName, $connectionInfo);  
    // var_dump($connection);
    if( $connection_crm ) {
     //echo "Connection established.<br />";
	}else{
	     echo "Connection could not be established CRM.<br />";
	     die( print_r( sqlsrv_errors(), true));
	}

	$serverName = "192.168.20.253"; 
    $uid = "developer";   
    $pwd = "tavldev123";  
    $databaseName = "tavl2"; 
    $connectionInfo = array( "UID"=>$uid,                            
                             "PWD"=>$pwd,                            
                             "Database"=>$databaseName); 


    $connection_tavl = sqlsrv_connect( $serverName, $connectionInfo);  
    // var_dump($connection);
    if( $connection_tavl ) {
     //echo "Connection established.<br />";
	}else{
	     echo "Connection could not be established TAVL.<br />";
	     die( print_r( sqlsrv_errors(), true));
	}


     $server = "192.168.20.1";
     $myUser = "sa";
     $myPass = "iteck@12";
     $myDB = "Tracking";
     $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
     $connection_tracking = sqlsrv_connect($server, $connectionInfo);



     $server = "192.168.20.1";
     $myUser = "sa";
     $myPass = "iteck@12";
     $myDB = "ERP_Tracking";
     $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
     $ERP_Trackingdb = sqlsrv_connect($server, $connectionInfo);



     $myServer = "192.168.21.34\SQLSERVER2019";
     $myUser = "dev";
     $myPass = "tavldev123";
     $myDB = "Tracking_Archive2025";
     $connectionInfo = array("Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
     $connection_archive = sqlsrv_connect($myServer, $connectionInfo);



?>