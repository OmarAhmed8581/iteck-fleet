<?php



    function crm_connection(){
        $serverName = "192.168.21.33"; 
        $uid = "crm";   
        $pwd = "sadoIOJDDAS03209203@$#%";  
        $databaseName = "ERP_Tracking"; 
        $connectionInfo = array( "UID"=>$uid,                            
                                 "PWD"=>$pwd,                            
                                 "Database"=>$databaseName); 
    
    
        $connection_crm = sqlsrv_connect( $serverName, $connectionInfo);  
        // var_dump($connection);
        // if( $connection_crm ) {
        //  //echo "Connection established.<br />";
        // }else{
        //      echo "Connection could not be established CRM.<br />";
        //      die( print_r( sqlsrv_errors(), true));
        // }
        return $connection_crm;
    }



    function tavl_connection(){
        $serverName = "192.168.20.253"; 
        $uid = "developer";   
        $pwd = "tavldev123";  
        $databaseName = "tavl2"; 
        $connectionInfo = array( "UID"=>$uid,                            
                                 "PWD"=>$pwd,                            
                                 "Database"=>$databaseName); 
    
    
        $connection_tavl = sqlsrv_connect( $serverName, $connectionInfo);  
       

        return $connection_tavl;
    }


    function track_connection(){
        $server = "192.168.20.1";
        $myUser = "sa";
        $myPass = "iteck@12";
        $myDB = "Tracking";
        $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
        $connection_tracking = sqlsrv_connect($server, $connectionInfo);
        return $connection_tracking;
    }

    function mobile_connection(){
        $server = "192.168.20.1";
        $myUser = "sa";
        $myPass = "iteck@12";
        $myDB = "MobileApp";
        $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
        $connection_tracking = sqlsrv_connect($server, $connectionInfo);
        return $connection_tracking;
    }


    function AutoCall_connection(){
        $server = "192.168.20.1";
        $myUser = "sa";
        $myPass = "iteck@12";
        $myDB = "AutoCalls";
        $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
        $connection_tracking = sqlsrv_connect($server, $connectionInfo);
        return $connection_tracking;
    }


    function track_connection_erp(){
        $server = "192.168.20.1";
        $myUser = "sa";
        $myPass = "iteck@12";
        $myDB = "ERP_Tracking";
        $connectionInfo = array( "Database"=>$myDB, "UID"=>$myUser, "PWD"=>$myPass);
        $ERP_Trackingdb = sqlsrv_connect($server, $connectionInfo);
        return $ERP_Trackingdb;
    }
    



?>