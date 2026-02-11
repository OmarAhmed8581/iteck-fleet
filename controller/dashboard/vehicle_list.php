<?php 

require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header('Content-type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$FleetId = $_POST["FleetId"];
$response=array();
try{
    $connection_crm = crm_connection();

    $query  = "SELECT B.OBJECTID,B.VEH_REG,B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID, m.MK_NAME , md.M_NAME  FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    Left Join MAKE m on m.MK_ID = B.MK_ID
	Left join MODEL md on md.M_ID = B.M_ID
    WHERE A.[FleetId] = ?  AND B.OBJECTID <> 0  ORDER BY VEH_REG
    ";

    $params=array($FleetId);
    $stmt = sqlsrv_prepare($connection_crm, $query, $params);
    $data=array();
    if($stmt && sqlsrv_execute($stmt))
    { 
        while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
            
            $temp=array();
           
            $temp['OBJECTID'] = $row['OBJECTID'];
            $temp['V_ID'] = $row['V_ID'];
            $temp['ENGINE'] = $row['ENGINE'];
            $temp['CHASIS'] = $row['CHASIS'];
            $temp['UserName'] = $row['FNAME'];
            
            
            $v_id = $row["V_ID"];
            
            
            // Username
            $sub_query1 = "select dbo.[GetVehiclesUserName]($v_id)";
            
            // $params=array();
            $stmt1 = sqlsrv_query($connection_crm, $sub_query1);
            $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
            if ($row1 !== null) {
                $fname = (string) $row1[0];
            } else {
                $fname = (string) $row["FNAME"];
            }

            if($_SESSION["FleetuserEnable"]==1){
                $temp['VEH_REG'] = $row['VEH_REG']."(".$fname.")";
            }
            else{
                $temp['VEH_REG'] = $row['VEH_REG'];
            }
         
            $temp['Make'] = $row['MK_NAME'];
            $temp['Model'] = $row['M_NAME'];
            array_push($response,$temp);
        }

    }
    
    echo json_encode($response,JSON_INVALID_UTF8_IGNORE);
}
catch(Exception $e) {
    errorlogger($e->getMessage());
    echo 'Message: ' .$e->getMessage();
}





?>