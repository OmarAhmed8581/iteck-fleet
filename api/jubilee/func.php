<?php
function login($connection,$id,$pwd)
{
    $tsql = "Select * from ERP_Tracking.dbo.FleetLogin where WebTrackId=? and WebTrackPassword = ?;";  

    /* Execute the query. */  

    $params = array($id,$pwd);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
       
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        return $row['FleetId'];
     
    }   
    else   
    {  
        echo "Error in statement execution.\n";  
        die( print_r( sqlsrv_errors(), true));  
    }  


}

function get_vehicle_list($connection,$group_id)
{
	$vehicles = array();
    $tsql = "  SELECT  B.V_ID ,B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    inner join INSTALLATION i on i.V_ID = B.V_ID 
    inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    WHERE A.[FleetId] = ? AND B.OBJECTID <> 0 ORDER BY VEH_REG ;";  

    /* Execute the query. */  

    $params = array($fleetid);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{  
	    while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
    	{
    		array_push($vehicles,[$row['OBJECTID'],$row['VEHICLE #'],$row['V_ID']]);
    		// echo $row['ObjectId']."<br>";
    	}

        sqlsrv_free_stmt( $stmt);
        return $vehicles;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}
function get_vehicle_loc($connection,$object_id)
{
	// $vehicles = array();
    $tsql = "select * from tavl2.tavl.ObjectLastMessage OLM left join tavl2.tavl.Message M on OLM.MessageId = M.MessageId
  left join tavl2.tavl.MessageData MD on M.MessageId = MD.MessageId
  left join tavl2.tavl.DataSource DS on MD.DataSourceId=DS.DataSourceId where DS.Name 
  like '%Ignition%' AND OLM.ObjectId =  ?;";  

    /* Execute the query. */  

    $params = array($object_id);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
	    $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
    	

        sqlsrv_free_stmt( $stmt);
        return $row;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}


function filter($data)
{
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}


function seconds2human($ss) {
$s = $ss%60;
$m = floor(($ss%3600)/60);
$h = floor(($ss%86400)/3600);
// $d = floor(($ss%2592000)/86400);
// $M = floor($ss/2592000);

return "$h hours, $m minutes, $s seconds";
}

function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {
    $earth_radius = 6371;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

    return $d;
}

function getGeocodedLocation($lat, $long) {
    $resp = file_get_contents("http://maps.nsnav.com/near_by.php?lat=".$lat."&lon=".$long);

    return $resp;
}

function getVehicleDetails($connection, $query) {
   $detail =array();
   $vid = '';
   $detail['STATUS'] = "Inactive";
    // echo "OK";die;
            $tsql = "SELECT * FROM dbo.VEHICLES V 
                        LEFT JOIN dbo.VEH_CONFIG VC ON V.V_ID = VC.V_ID
                        WHERE (V.VEH_REG = ? OR V.ENGINE = ? OR V.CHASIS = ?)";  

    /* Execute the query. */  

    $params = array($query,$query,$query);

	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	
            $detail['REG'] = $row['VEH_REG'];
            $detail['DOI'] = $row['DOC'];
            $detail['DOE'] = $row['DOE'];
            $detail['ENG'] = $row['ENGINE'];
            $detail['CHS'] = $row['CHASIS'];
            $vid = $row['V_ID'];
            $detail['STATUS'] = "Active";
        }  
         
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    } 
    if ($vid != '' || $vid != NULL)
    {
        $tsql = "SELECT TOP (1) * FROM CR_LOGS CL 
        LEFT JOIN dbo.REMOVAL R ON CL.LOG_ID = R.RID
        LEFT JOIN dbo.REMOVAL_STATUS RS ON R.Status = RS.RS_ID WHERE LOG_TYPE = 'REMOVAL' 
        AND VEH_ID = ? order by CL.CREATION_DATE DESC";  

        /* Execute the query. */  

        $params = array($vid);

        $stmt = sqlsrv_prepare($connection, $tsql, $params);
        if($stmt && sqlsrv_execute($stmt))
        {  
            while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
            {
                if ($row['RID'] != NULL)
                $detail['STATUS'] = "Inactive";
            }  
            
        }   
        else   
        {  
            echo "Error in statement execution.\n";  
            die( print_r( sqlsrv_errors(), true));  
        } 

    }
    

    return $detail; 
}

function getCustomerDetails($connection, $objectid) {
	$cust_detail =array();
	 $tsql = "SELECT C.FNAME ,A.VEH_REG FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.OBJECTID = ?";  
	 /* Execute the query. */  

    $params = array($objectid);

    $stmt = sqlsrv_prepare($connection, $tsql, $params);
    if($stmt && sqlsrv_execute($stmt))
    {   
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
            // $detail['MODEL'] = $row['Vehicle_Model'];
            // $detail['YEAR'] = $row['Vehicle_Year'];
            // $detail['COLOR'] = $row['Vehicle_Color'];
            // $detail['ENG'] = $row['Vehicle_EngineNo'];
            // $detail['CHS'] = $row['Vehicle_ChasisNo'];
        }  
         return $cust_detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}
function getDatetimeDifference($dt1,$dt2)
{
	$start = $dt1;//new DateTime($dt1);
	$end = $dt2; //new DateTime($dt2);

	return $end->getTimestamp() - $start->getTimestamp();
}
function getDatesFromRange($start, $end, $format = 'Y-m-d') {
    $array = array();
    $interval = new DateInterval('P1D');

    $realEnd = new DateTime($end);
    $realEnd->add($interval);

    $period = new DatePeriod(new DateTime($start), $interval, $realEnd);

    foreach($period as $date) { 
        $array[] = $date->format($format); 
    }

    return $array;
}
?>