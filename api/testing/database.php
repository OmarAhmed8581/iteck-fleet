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
	     echo "Connection could not be established.<br />";
	     die( print_r( sqlsrv_errors(), true));
	}

	

     $server = "192.168.20.1";
     $myUser = "sa";
     $myPass = "iteck@12";
     $myDB = "Tracking";
     $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
     $connection_tracking = sqlsrv_connect($server, $connectionInfo);




?>