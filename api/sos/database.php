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
	    //  echo "Connection could not be established.<br />";
	    //  die( print_r( sqlsrv_errors(), true));
        header('Content-type: application/json');
        $response['Status']=FALSE;
        $response['Reason']='Connection could not be established CRM';
        echo json_encode($response);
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
	    header('Content-type: application/json');
        $response['Success']=FALSE;
        $response['Reason']='Connection could not be established TAVL';
        echo json_encode($response);
	}

     $server = "192.168.20.1";
     $myUser = "sa";
     $myPass = "iteck@12";
     $myDB = "Tracking";
     $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
     $connection_tracking = sqlsrv_connect($server, $connectionInfo);
     if( $connection_tracking ) {
        //echo "Connection established.<br />";
       }else{
           header('Content-type: application/json');
           $response['Success']=FALSE;
           $response['Reason']='Connection could not be established Tracking';
           echo json_encode($response);
       }
   

     $myServer = "192.168.21.34\SQLSERVER2019";
     $myUser = "dev";
     $myPass = "tavldev123";

     $connectionInfo = array( "UID"=>$myUser, "PWD"=>$myPass);
     $dbhandle = sqlsrv_connect($myServer, $connectionInfo);
     if( $dbhandle ) {
        //echo "Connection established.<br />";
       }else{
           header('Content-type: application/json');
           $response['Success']=FALSE;
           $response['Reason']='Connection could not be established dbhandle';
           echo json_encode($response);
       }



?>