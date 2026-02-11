<?php
 require_once('../database.php'); 
 header('Access-Control-Allow-Origin: *');
 header('Content-type: application/json');
 ini_set('display_errors', 1);
 ini_set('display_startup_errors', 1);
 error_reporting(E_ALL);
 
 session_start();
 $search = $_POST["search"];
 $response=array();

try{
    $connection_crm = crm_connection();

    $query  = "select * from ERP_Tracking.dbo.VehiclesDetails where (Vehicle_RegistrationNo like '%".$search."%'
 		or CustomerName like '%".$search."%'
		or Vehicle_EngineNo like '%".$search."%'
		or Vehicle_ChasisNo like '%".$search."%')";

        $stmt = sqlsrv_prepare($connection_crm, $query);
        $data=array();
        if($stmt && sqlsrv_execute($stmt))
        { 
            while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
    
                $response['data'][]  = $row;
               
            }
    
        }
        
        echo json_encode($response);
    }
    catch(Exception $e) {
        errorlogger($e->getMessage());
        echo 'Message: ' .$e->getMessage();
    }