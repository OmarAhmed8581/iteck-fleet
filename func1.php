<?php
//session_start();

use LDAP\Result;

function login($connection,$id,$pwd)
{
    $tsql = "EXEC validate_login '".$id."', '".$pwd."';";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);


        sqlsrv_free_stmt( $stmt);
        return $row['GroupId'];
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}
function interpolateY($calibrationData, $x) {
    $size = count($calibrationData);
	// echo $size;
	// die;

	
	
    if ($x < $calibrationData[0]['x'] || $x > $calibrationData[$size - 1]['x']) {
		// var_dump($x);
		// die;
        throw new Exception("x is out of the bounds of the calibration data.");
    }

    for ($i = 0; $i < $size - 1; $i++) {
        if ($x >= $calibrationData[$i]['x'] && $x <= $calibrationData[$i + 1]['x']) {
            // Linear interpolation
            $x0 = $calibrationData[$i]['x'];
            $y0 = $calibrationData[$i]['y'];
            $x1 = $calibrationData[$i + 1]['x'];
            $y1 = $calibrationData[$i + 1]['y'];

            return $y0 + (($y1 - $y0) * (($x - $x0) / ($x1 - $x0)));
        }
    }

    throw new Exception("x value not in range");
}


$inside_fence_list=array();
$outside_fence_list=array();
$fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];
$fences = array();


function filter($data)
{
    $data=trim($data);
    $data=stripslashes($data);
    $data=htmlspecialchars($data);
    return $data;
}


function get_vehicle_id($connection,$object_id){
	$query = 'SELECT VEHICLES.V_ID  FROM CUSTOMER INNER JOIN INSTALLATION ON CUSTOMER.CUST_ID = INSTALLATION.CUST_ID INNER JOIN VEHICLES ON INSTALLATION.V_ID = VEHICLES.V_ID JOIN SECURITYS ON VEHICLES.V_ID = SECURITYS.VEH_ID WHERE  VEHICLES.OBJECTID ='.$object_id.'';
	// echo $query;
	// die;
	$result = sqlsrv_query($connection,$query);
	$row=sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC);
	return $row[0]; 
}


function getBetweenDates($startDate, $endDate)
{
	$rangArray = [];		
	$startDate = strtotime($startDate);
	$endDate = strtotime($endDate);
	for ($currentDate = $startDate; $currentDate <= $endDate; 
									$currentDate += (86400)) {
											
		$date = date('Y-m-d', $currentDate);
		$rangArray[] = $date;
	}
	return $rangArray;
}



function get_fuel_prices($connection,$date)
{
    $fuel =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 * FROM FUEL_PRICES fp WHERE CREATION_DATE < '".$date."' ORDER BY CREATION_DATE DESC";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);

        // print_r($row);
        $fuel['petrol'] = $row['PERTOL'];
        $fuel['diesel'] = $row['DIESEL'];
        $fuel['cng'] = $row['CNG'];
        sqlsrv_free_stmt( $stmt);
        return $fuel;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}
function getInstallationReport($connection,$st,$et)
{
	$data = array();
	$tsql = "SELECT PD.DEVICE_ID,P.P_NAME AS Segment , CORP.CORP_NAME AS InsComp ,BR.BRANCH_NAME AS Branch,BNK.B_NAME AS Bank,A.VEH_REG AS Reg,MK.MK_NAME AS Make,M.M_NAME AS Model,I.PO_NO AS PO_No, I.REF_NO AS RefNo,
	A.ENGINE AS Eng, A.CHASIS AS Chs, I.INT_SITE AS Showroom,VC.DOC AS Completion,I.PAY_DUE AS Schedule, CT.NAME AS Name ,
	CT.CNIC AS Cnic, CTY.C_NAME AS City FROM   
	dbo.INSTALLATION AS I 
	INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
	INNER JOIN dbo.MAKE MK ON A.MK_ID = MK.MK_ID 
	INNER JOIN dbo.MODEL M ON A.M_ID = M.M_ID 
	INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID
	LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
	INNER JOIN dbo.PRODUCT P ON I.P_ID =P.P_ID 
	INNER JOIN dbo.CUSTOMER_TEMP CT ON I.CUST_ID = CT.CUST_TEMP_ID 
	INNER JOIN dbo.CITY CTY ON CT.C_ID = CTY.C_ID 
	LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
	LEFT JOIN dbo.CORP_BRANCHES CORP_B ON I.CORP_BRANCH_ID = CORP_B.CORP_BRANCH_ID 
	LEFT JOIN dbo.BRANCHES BR ON CORP_B.BRANCH_ID = BR.BRANCH_ID 
	LEFT JOIN dbo.BANK BNK ON A.BANK_ID = BNK.B_ID 

	WHERE I.PAY_DUE >= '".$st."' AND I.PAY_DUE <= '".$et."'


	UNION

	SELECT PD.DEVICE_ID,P.P_NAME AS Segment , CORP.CORP_NAME AS InsComp ,BR.BRANCH_NAME AS Branch,BNK.B_NAME AS Bank,A.VEH_REG AS Reg,MK.MK_NAME AS Make,M.M_NAME AS Model,I.PO_NO AS PO_No, I.REF_NO AS RefNo,
	A.ENGINE AS Eng, A.CHASIS AS Chs, I.INT_SITE AS Showroom,VC.DOC AS Completion,I.PAY_DUE AS Schedule, C.FNAME AS Name ,
	C.CNIC AS Cnic, CTY.C_NAME AS City FROM   
	dbo.INSTALLATION AS I 
	INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
	INNER JOIN dbo.MAKE MK ON A.MK_ID = MK.MK_ID 
	INNER JOIN dbo.MODEL M ON A.M_ID = M.M_ID 
	INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID
	LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
	INNER JOIN dbo.PRODUCT P ON I.P_ID =P.P_ID 
	INNER JOIN dbo.CUSTOMER C ON I.CUST_ID = C.CUST_ID 
	INNER JOIN dbo.CITY CTY ON C.C_ID = CTY.C_ID 
	LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
	LEFT JOIN dbo.CORP_BRANCHES CORP_B ON I.CORP_BRANCH_ID = CORP_B.CORP_BRANCH_ID 
	LEFT JOIN dbo.BRANCHES BR ON CORP_B.BRANCH_ID = BR.BRANCH_ID 
	LEFT JOIN dbo.BANK BNK ON A.BANK_ID = BNK.B_ID 

	WHERE I.PAY_DUE >= '".$st."' AND I.PAY_DUE <= '".$et."'

	order by I.PAY_DUE DESC ";

	$stmt = sqlsrv_query( $connection, $tsql);  
			if ($stmt)
			{
				$idx = 1;
				while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
				{
					
					
					if ($row['Completion'] == NULL || $row['DEVICE_ID'] == NULL)
						$status = "Pending";
					else
						$status = "Done";

					if ($row['Schedule'] != NULL)
						$schedule = $row['Schedule']->format('d/m/Y H:i:s A');
					else 
						$schedule = '';
					
					if ($row['Completion'] != NULL)
						$completion = $row['Completion']->format('d/m/Y H:i:s A');
					else 
						$completion = '';
					array_push($data, [$idx,$row['Name'],$row['InsComp'],$row['Branch'],$row['Bank'],$row['Segment'],$row['Reg'],$row['RefNo'],$row['PO_No'],$row['Eng'],$row['Chs'],$row['Cnic'],$row['Make'],$row['Model'],$row['Showroom'],$row['City'],$schedule,$completion,$status]);
					$idx += 1;
				}  
				return $data;
			}
}
function getInstallationInfo($connection,$query)
{
    $body ='';
    // echo "OK";die;
    // echo $query;
    $tsql = "SELECT B.B_NAME AS Bank_Name,C.FNAME AS C_Name,A.VEH_REG AS Reg,A.AGRN AS Agrn, CORP.CORP_NAME AS InsComp,I.PO_NO AS PO_No,I.REF_NO as Ref_No,I2.REF_NO as Prev_Ref_No,CORP.CORP_ID AS CorpID,BR.BRANCH_NAME AS Branch,B.B_ID AS BankID,A.ENGINE AS Eng,A.CHASIS AS Chs,M.MK_NAME AS Make,
    	M2.M_NAME AS Model, Y.Y_NAME AS Year, VC.DOC,VC.DOE,RT.RT_ID,VC2.DOC AS Prev_DOC,VC2.DOE AS Prev_DOE,RT.TRANSFER_DATE AS Transfer_Date,RC.CONVERSION_DATE, PD.DEVICE_ID FROM   
		dbo.INSTALLATION AS I 
		INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
		
		INNER JOIN dbo.CUSTOMER AS C ON I.CUST_ID = C.CUST_ID
		INNER JOIN dbo.BANK AS B ON A.BANK_ID = B.B_ID 
		LEFT JOIN dbo.CORP_BRANCHES cb  ON I.CORP_BRANCH_ID = cb.CORP_BRANCH_ID 
		LEFT JOIN dbo.BRANCHES BR  ON cb.BRANCH_ID = BR.BRANCH_ID 
		INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
LEFT JOIN dbo.REMOVAL_TRANSFER RT ON A.V_ID = RT.V_ID_CURRENT
LEFT JOIN dbo.REMOVAL_CONVERSION RC ON RT.RT_ID = RC.RT_ID 
LEFT JOIN dbo.INSTALLATION AS I2 ON RT.V_ID_OLD = I2.V_ID
LEFT JOIN dbo.VEH_CONFIG VC2 ON RT.V_ID_OLD = VC2.V_ID
		LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
		  WHERE A.VEH_REG = '".$query."' OR A.ENGINE = '".$query."' OR A.CHASIS = '".$query."'";  

    /* Execute the query. */  
    // echo $tsql;
    $stmt = sqlsrv_query( $connection, $tsql,array(), array( "Scrollable" => 'static' ));  
    	if ($stmt)
    	{
    		$row_count = sqlsrv_num_rows( $stmt );
    		if ($row_count > 0)
    		{
    				// echo "Statement executed.<br>\n";  
	        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
	          	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
      Whose owner is, M/s: '.$row['Bank_Name'].' on A/C of: '.$row['C_Name'].'.</p>

      <table align="center">';
      if ($row['DEVICE_ID'] == NULL  || $row['DEVICE_ID'] == '')
      {
      	echo "Installation not completed yet..!!";
      	die;
      }
      if ($row['Reg'] == $row['Agrn'])
      	$reg = "UNREGISTERED";
      else
      	$reg = $row['Reg'];
       // echo ($row['B_NAME'])."<br>";
      if ($row['InsComp'] != '' && ($row['CorpID'] == 2021 || $row['CorpID'] == 2018 || $row['CorpID'] == 2030 ))
      {
      		    $body .= '<tr>
		        <td class="col-1">Insurance Co.</td>
		        <td class="col-2">'.$row['InsComp'].'</td>
		      </tr>
		      <tr>
		        <td class="col-1">Branch</td>
		        <td class="col-2">'.$row['Branch'].'</td>
		      </tr>
		      ';
			
      }
      else if ( $row['CorpID'] == 2031)
      {
      		    $body .= '<tr>
		        <td class="col-1">Insurance Co.</td>
		        <td class="col-2">'.$row['InsComp'].'</td>
		      </tr>
		      <tr>
		        <td class="col-1">Branch</td>
		        <td class="col-2">HEAD OFFICE</td>
		      </tr>
		      ';
			
      }
       else if ( $row['CorpID'] == 1012 || $row['BankID'] == 10 || $row['BankID'] == 11)
	      {
	      		    $body .= '
	      		    <tr>
			        <td class="col-1">P.O</td>
			        <td class="col-2">'.$row['PO_No'].'</td>
			      </tr><tr>
			        <td class="col-1">Insurance Co.</td>
			        <td class="col-2">'.$row['InsComp'].'</td>
			      </tr>
			     
			      ';
				
	      }
       if ($row['BankID'] == 14 || $row['BankID'] == 4)
      {		
      		
      				$body .= '<tr>
				        <td class="col-1">P.O</td>
				        <td class="col-2">'.$row['PO_No'].'</td>
				      </tr>
				      ';
				     if ($row['RT_ID'] != NULL)
				     {
				     	$body .= '<tr>
				        <td class="col-1">Prev. Reference # </td>
				        <td class="col-2">'.$row['Prev_Ref_No'].'</td>
				      </tr>
				      '; 
				     }
				      $body .= '<tr>
				        <td class="col-1">Reference # </td>
				        <td class="col-2">'.$row['Ref_No'].'</td>
				      </tr>
				      '; 
						
      				
      	    
      }
      $body .= '<tr>
		        <td class="col-1">Vehicle Registration</td>
		        <td class="col-2">'.$reg.'</td>
		      </tr>
		      ';
		      $body.= '<tr>
	        <td class="col-1">Engine No.</td>
	        <td class="col-2">'.$row['Eng'].'</td>
	      </tr>
	      <tr>
	        <td class="col-1">Chassis</td>
	        <td class="col-2">'.$row['Chs'].'</td>
	      </tr>' ;
	      $body.= '<tr>
        <td class="col-1">Make</td>
        <td class="col-2">'.$row['Make'].'</td>
      </tr>
      <tr>
        <td class="col-1">Model</td>
        <td class="col-2">'.$row['Model'].'</td>
      </tr>
      <tr>
        <td class="col-1">Year</td>
        <td class="col-2">'.$row['Year'].'</td>
      </tr>';
      
	      if (($row['BankID'] == 14 || $row['BankID'] == 4 || $row['BankID'] == 10023 || $row['BankID'] == 10014) && $row['RT_ID'] != NULL )
	      {
	      	if ($row['CONVERSION_DATE'] != NULL)

	      	$body .= '<tr>
	        <td class="col-1">Date Of Conversion</td>
	        <td class="col-2">'.$row['CONVERSION_DATE']->format('d/m/Y H:i:s A').'</td>
	      </tr>';
	        else
	        	$body .= '<tr>
	        <td class="col-1">Date Of Conversion</td>
	        <td class="col-2">-</td>
	      </tr>';
		  	
	      }
	      
	      	$body .= '<tr>
	        <td class="col-1">Date Of Installation</td>
	        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
	      </tr>
	      <tr>
	        <td class="col-1">Validity</td>
	        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
	      </tr>
	      </table>' ;
		     
	       
	        return $body;
	       
    		}
    		else 
    		{
				
		    $tsql = "SELECT B.B_NAME AS Bank_Name,RC.CONVERSION_DATE ,CT.NAME AS C_Name,A.VEH_REG AS Reg,A.AGRN AS Agrn, CORP.CORP_NAME AS InsComp,I.PO_NO AS PO_No,I.REF_NO as Ref_No,I2.REF_NO as Prev_Ref_No,CORP.CORP_ID AS CorpID,BR.BRANCH_NAME AS Branch,B.B_ID AS BankID,A.ENGINE AS Eng,A.CHASIS AS Chs,M.MK_NAME AS Make, M2.M_NAME AS Model, Y.Y_NAME AS Year, VC.DOC,VC.DOE,RT.RT_ID,VC2.DOC AS Prev_DOC,VC2.DOE AS Prev_DOE,RT.TRANSFER_DATE AS Transfer_Date,PD.DEVICE_ID FROM   
				dbo.INSTALLATION AS I 
				INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
				
				INNER JOIN dbo.CUSTOMER_TEMP AS CT ON I.CUST_ID  = CT.CUST_TEMP_ID 
				INNER JOIN dbo.BANK AS B ON A.BANK_ID = B.B_ID 
				LEFT JOIN dbo.CORP_BRANCHES cb  ON I.CORP_BRANCH_ID = cb.CORP_BRANCH_ID 
				LEFT JOIN dbo.BRANCHES BR  ON cb.BRANCH_ID = BR.BRANCH_ID 
				INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
				INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
				INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
				INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
				LEFT JOIN dbo.PAIRED_DEVICES PD ON VC.DEVICE_ID = PD.DEVICE_ID
				LEFT JOIN dbo.REMOVAL_TRANSFER RT ON A.V_ID = RT.V_ID_CURRENT
				LEFT JOIN dbo.REMOVAL_CONVERSION RC ON RT.RT_ID = RC.RT_ID 
				LEFT JOIN dbo.INSTALLATION AS I2 ON RT.V_ID_OLD = I2.V_ID
				LEFT JOIN dbo.VEH_CONFIG VC2 ON RT.V_ID_OLD = VC2.V_ID
				LEFT JOIN dbo.CORPORATES CORP ON A.CORP_ID = CORP.CORP_ID 
				  WHERE A.VEH_REG = '".$query."' OR A.ENGINE = '".$query."' OR A.CHASIS = '".$query."'";  

			    /* Execute the query. */  

			    $stmt = sqlsrv_query( $connection, $tsql,array(), array( "Scrollable" => 'static' ));  
			    	if ($stmt)
			    	{
			    		$row_count = sqlsrv_num_rows( $stmt );
					    // echo "NUM:".$row_count;
					    if ($row_count > 0)
					    {
					    	// echo "Statement executed.<br>\n";  
				        	$row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
				            $body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
			      			Whose owner is, M/s: '.$row['Bank_Name'].' on A/C of: '.$row['C_Name'].'.</p>
							<table align="center">';
							if ($row['DEVICE_ID'] == NULL  || $row['DEVICE_ID'] == '')
						      {
						      	echo "Installation not completed yet..!!";
						      	die;
						      }
						      if ($row['Reg'] == $row['Agrn'])
						      	$reg = "UNREGISTERED";
						      else
						      	$reg = $row['Reg'];
						      if ($row['InsComp'] != '' && ($row['CorpID'] == 2021 || $row['CorpID'] == 2018 || $row['CorpID'] == 2030 ))
						      {
						      		    $body .= '<tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Branch</td>
								        <td class="col-2">'.$row['Branch'].'</td>
								      </tr>
								      ';
									
						      }
						      else if ( $row['CorpID'] == 2031)
						      {
						      		    $body .= '<tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Branch</td>
								        <td class="col-2">HEAD OFFICE</td>
								      </tr>
								      ';
									
						      }
						      else if ( $row['CorpID'] == 1012 || $row['BankID'] == 10 || $row['BankID'] == 11)
						      {
						      		    $body .= '<tr>
								        <td class="col-1">P.O</td>
								        <td class="col-2">'.$row['PO_No'].'</td>
								      </tr><tr>
								        <td class="col-1">Insurance Co.</td>
								        <td class="col-2">'.$row['InsComp'].'</td>
								      </tr>
								     
								      ';
									
						      }
						       // echo ($row['B_NAME'])."<br>";
						      if ($row['BankID'] == 14 || $row['BankID'] == 4)
						      {
						      	    $body .= '<tr>
								        <td class="col-1">P.O</td>
								        <td class="col-2">'.$row['PO_No'].'</td>
								      </tr>
								      ';
								      if ($row['RT_ID'] != NULL)
									     {
									     	$body .= '<tr>
									        <td class="col-1">Prev. Reference # </td>
									        <td class="col-2">'.$row['Prev_Ref_No'].'</td>
									      </tr>
									      '; 
									     }
								      $body .= '<tr>
								        <td class="col-1">Reference # </td>
								        <td class="col-2">'.$row['Ref_No'].'</td>
								      </tr>
								      '; 
								
						      }
						     
					          $body .= '<tr>
						        <td class="col-1">Vehicle Registration</td>
						        <td class="col-2">'.$reg.'</td>
						      </tr>
						      ';
						      $body.= '<tr>
					        <td class="col-1">Engine No.</td>
					        <td class="col-2">'.$row['Eng'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Chassis</td>
					        <td class="col-2">'.$row['Chs'].'</td>
					      </tr>' ;
						      $body.= '<tr>
					        <td class="col-1">Make</td>
					        <td class="col-2">'.$row['Make'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Model</td>
					        <td class="col-2">'.$row['Model'].'</td>
					      </tr>
					      <tr>
					        <td class="col-1">Year</td>
					        <td class="col-2">'.$row['Year'].'</td>
					      </tr>';
					       if (($row['BankID'] == 14 || $row['BankID'] == 4 || $row['BankID'] == 10023 || $row['BankID'] == 10014) && $row['RT_ID'] != NULL )
						      {
						      	if ($row['CONVERSION_DATE'] != NULL)

						      	$body .= '<tr>
						        <td class="col-1">Date Of Conversion</td>
						        <td class="col-2">'.$row['CONVERSION_DATE']->format('d/m/Y H:i:s A').'</td>
						      </tr>';
						        else
						        	$body .= '<tr>
						        <td class="col-1">Date Of Conversion</td>
						        <td class="col-2">-</td>
						      </tr>';
							  	
						      }
						         
						   	$body .= '<tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
		     
						        return $body;    			
    		
		    			}
		    			else
		    			{
		    				$tsql = "SELECT * FROM   
							dbo.INSTALLATION AS I 
							INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
							INNER JOIN dbo.CUSTOMER AS C ON I.CUST_ID = C.CUST_ID
							INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
							INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
							INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
							INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
							 				  WHERE A.VEH_REG = '".$query."' OR A.ENGINE = '".$query."' OR A.CHASIS = '".$query."'";  

						    /* Execute the query. */  

						    $stmt = sqlsrv_query( $connection, $tsql,array(), array( "Scrollable" => 'static' ));  
						    	if ($stmt)
						    	{
						    		$row_count = sqlsrv_num_rows( $stmt );
								    // echo "NUM:".$row_count;
								    if ($row_count > 0)
								    {
								    	echo "Statement executed.<br>\n";  
								        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
								        if ($row['BANK_ID'] == NULL || is_null($row['B_NAME']))
								        	$ms = "N/A";
								        else
								        	$ms = $row['B_NAME'];
								                 	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
							      				Whose owner is, M/s: '.$ms.' on A/C of: '.$row['FNAME'].'.</p>
												<table align="center">';

									      if ($row['VEH_REG'] == $row['AGRN'])
									      	$reg = "UNREGISTERED";
									      else
									      	$reg = $row['VEH_REG'];
									      
								          $body .= '<tr>
									        <td class="col-1">Vehicle Registration</td>
									        <td class="col-2">'.$reg.'</td>
									      </tr>
									      ';
									      $body.= '<tr>
								        <td class="col-1">Engine No.</td>
								        <td class="col-2">'.$row['ENGINE'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Chassis</td>
								        <td class="col-2">'.$row['CHASIS'].'</td>
								      </tr>' ;
								      $body.= '<tr>
							        <td class="col-1">Make</td>
							        <td class="col-2">'.$row['MK_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Model</td>
							        <td class="col-2">'.$row['M_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Year</td>
							        <td class="col-2">'.$row['Y_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
							         return $body;    			
								    }
								    else
								    {
								    	$tsql = "SELECT * FROM   
							dbo.INSTALLATION AS I 
							INNER JOIN dbo.VEHICLES AS A ON A.V_ID = I.V_ID 
							INNER JOIN dbo.CUSTOMER_TEMP AS CT ON I.CUST_ID  = CT.CUST_TEMP_ID 
							INNER JOIN dbo.MAKE M ON A.MK_ID  = M.MK_ID 
							INNER JOIN dbo.MODEL M2 ON A.M_ID  = M2.M_ID 
							INNER JOIN dbo.YEARS Y ON A.Y_ID  = Y.Y_ID 
							INNER JOIN dbo.VEH_CONFIG VC ON A.V_ID = VC.V_ID 
							 				  WHERE A.VEH_REG = '".$query."' OR A.ENGINE = '".$query."' OR A.CHASIS = '".$query."'";  

						    /* Execute the query. */  

						    $stmt = sqlsrv_query( $connection, $tsql,array(), array( "Scrollable" => 'static' ));  
						    	if ($stmt)
						    	{
						    		$row_count = sqlsrv_num_rows( $stmt );
								    // echo "NUM:".$row_count;
								    if ($row_count > 0)
								    {
								    	echo "Statement executed.<br>\n";  
								        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
								        if ($row['BANK_ID'] == NULL || is_null($row['B_NAME']))
								        	$ms = "N/A";
								        else
								        	$ms = $row['B_NAME'];
								                 	$body .= '<p class="detail">This is to certify that itecknologi tracking device has been installed in the following vehicle.
							      				Whose owner is, M/s: '.$ms.' on A/C of: '.$row['NAME'].'.</p>
												<table align="center">';

									      if ($row['VEH_REG'] == $row['AGRN'])
									      	$reg = "UNREGISTERED";
									      else
									      	$reg = $row['VEH_REG'];
									      
								          $body .= '<tr>
									        <td class="col-1">Vehicle Registration</td>
									        <td class="col-2">'.$reg.'</td>
									      </tr>
									      ';
									      $body.= '<tr>
								        <td class="col-1">Engine No.</td>
								        <td class="col-2">'.$row['ENGINE'].'</td>
								      </tr>
								      <tr>
								        <td class="col-1">Chassis</td>
								        <td class="col-2">'.$row['CHASIS'].'</td>
								      </tr>' ;
								      $body.= '<tr>
							        <td class="col-1">Make</td>
							        <td class="col-2">'.$row['MK_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Model</td>
							        <td class="col-2">'.$row['M_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Year</td>
							        <td class="col-2">'.$row['Y_NAME'].'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Date Of Installation</td>
							        <td class="col-2">'.$row['DOC']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      <tr>
							        <td class="col-1">Validity</td>
							        <td class="col-2">'.$row['DOE']->format('d/m/Y H:i:s A').'</td>
							      </tr>
							      </table>' ;
							         return $body;    			
								    }
								    		
						    	}
								    }		
						    	}
		    			}
		    
    
					}
}

    
    // else   
    // {  
    //      echo "Error in statement execution.\n";  
    //      die( print_r( sqlsrv_errors(), true));  
    // }  

    
 
}
}
function get_fuel_avg($connection,$objectid)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE OBJECTID = ".$objectid;  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);

        // print_r($row);
        $fuel_avg['petrol'] = $row['PETROL_AVG'];
        $fuel_avg['diesel'] = $row['DIESAL_AVG'];
        $fuel_avg['cng'] = $row['CNG_AVG'];
        sqlsrv_free_stmt( $stmt);
        return $fuel_avg;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}


function get_fuel_avg_VID($connection,$Vehicle_Id)
{
    $fuel_avg =array();
    // echo "OK";die;
    $tsql = "SELECT TOP 1 PETROL_AVG , DIESAL_AVG , CNG_AVG FROM VEHICLES v WHERE V_ID = ".$Vehicle_Id;  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  

    if ( $stmt )  
    {  
         // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);

        // print_r($row);
        $fuel_avg['petrol'] = $row['PETROL_AVG'];
        $fuel_avg['diesel'] = $row['DIESAL_AVG'];
        $fuel_avg['cng'] = $row['CNG_AVG'];
        sqlsrv_free_stmt( $stmt);
        return $fuel_avg;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

//start ignition: $se //end ignition: $ee
function get_mileage_report($connection,$connection_crm,$objectid, $start_time, $end_time,$vehicle_id,$dates)
{

	$s = explode(" ",$start_time);
                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	echo $sub_query;
	die;


	$res = '<table>
          <thead>
            <tr>
              <th scope="col">
                Date <br/><span class="span">dd/mm/yy</span>
              </th>
              <th scope="col">
                Start Ignition <br/><span class="span">hh:mm:ss</span>
              </th>
              <th scope="col">
                Start Location <br/> 
              </th>
              <th scope="col">
                End Ignition <br/><span class="span">hh:mm:ss</span>
              </th>
              <th scope="col">
                End Location
              </th>
              <th scope="col">
                Mileage <br/><span class="span">Km</span>
              </th>
              <th scope="col">
                Fuel Burned <br/><span class="span">Ltr</span>
              </th>
              <th scope="col">
                Fuel Cost <br/><span class="span">Rs.</span>
              </th>
            </tr>
          </thead>
          <tbody id="data">';
	global $distance,$fuel_prices,$fuel_avg;
    $mile =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."'  AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";  

   
    /* Execute the query. */  
	
    $stmt = sqlsrv_query($connection, $sub_query);  
	$result='';
	//$row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
	if($stmt)
	{
		$finalresult=array();
		$mileage=array();
		$mile = array();
		$latitude=-1;
		$longitude=-1;
		$firstignitionarrived=false;
		$firstignition=0;
		$tempignitionrecord=0;
		$tempdate=null;
		$islastvaluezero=false;
		$startlocation="";
		$endlocation="";
		$IsFirstRecord=true;
		$lastdaterecord=null;
		$totalmileage=0.0;
		$totalfuelburned=0.0;
		$totalfuelcost=0.0;
		$fuel_burn=0.0;
		$fuel_prices = get_fuel_prices($connection_crm,$start_time);
		
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);

		// var_dump($fuel_avg);
		// die;
		
		while($row=sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
		{

			
			
            if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mileage))
			{
				if ($row['Ignition'] == 0){
                    $islastvaluezero=true;
                }
			    if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
                        
                        if ($row['Ignition'] == 1){
                            if($firstignitionarrived==false)
                            {
                                $firstignition=$row['GpsTime']->format('h:i a');
                                $startlocation='<a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
                                $firstignitionarrived=true;
                            
                            }
                            if($islastvaluezero==true)
                            {
                                $tempignitionrecord=$row['GpsTime']->format('h:i a');
                                $endlocation='<a class="link" target="_blank" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
                                
                            }
                            $islastvaluezero=false;
                            $mileage[$row['GpsTime']->format('d/m/Y')]+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
							
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];

						
					}
				}				
			}
			else
			{

                



					
					if($IsFirstRecord==true)
					{
						$IsFirstRecord=false;
					}
					else
					{
                     
						
						if($fuel_avg['petrol']!=0)
						{
                          
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['petrol']),2);
						}
						else if($fuel_avg['cng']!=0)
						{
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['petrol']),2);	
						}
						else if($fuel_avg['diesel']!=0)
						{
							$fuel_burn = round(($mileage[$tempdate]/$fuel_avg['diesel']),2);
						}
						$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);


						//To add check if fi and ei records are available for the date.(if not do not add the record)

						$finalrecord=['date'=>$tempdate,'fi'=>$firstignition, 
													's_loc'=>$startlocation, 
													'ei'=>$tempignitionrecord,
													'e_loc'=>$endlocation,
													'mileage'=>$mileage[$tempdate],
													'fuel_burned'=>$fuel_burn,
													'fuel_cost'=>$fuel_cost];
						$totalmileage+=$finalrecord['mileage'];
						$totalfuelburned+=$finalrecord['fuel_burned'];
						$totalfuelcost+=$finalrecord['fuel_cost'];
						$res.='<tr><td>'.$finalrecord['date'].
								'</td><td>'.$finalrecord['fi'].
								'</td><td>'.$finalrecord['s_loc'].
								'</td><td>'.$finalrecord['ei'].
								'</td><td>'.$finalrecord['e_loc'].
								'</td><td>'.round($finalrecord['mileage'],2).
								'</td><td>'.$finalrecord['fuel_burned'].
								'</td><td>'.$finalrecord['fuel_cost'].'</td></tr>';
						//$finalresult[]=$finalrecord;
						$firstignitionarrived=false;
						$firstignition=0;
						$tempignitionrecord=0;
                    }
                    $tempdate=$row['GpsTime']->format('d/m/Y');
                    $mileage[$row['GpsTime']->format('d/m/Y')]=0.0;
                    if ($row['Ignition'] == 0){
                        $islastvaluezero=true;
                    }
                    if($row['Speed'] > 0){
                        if ($latitude < 0.0 && $longitude < 0.0) //first packet
                        {
                            // $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$latitude = $row['Y'];
							$longitude = $row['X'];
                        }
                        else{
                            
                            if ($row['Ignition'] == 1){
                                if($firstignitionarrived==false)
                                {
                                    $firstignition=$row['GpsTime']->format('h:i a');
                                    $startlocation='<a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
                                    $firstignitionarrived=true;
                                
                                }
                                if($islastvaluezero==true)
                                {
                                    $tempignitionrecord=$row['GpsTime']->format('h:i a');
                                    $endlocation='<a class="link" target="_blank" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="_blank">'.getGeocodedLocation($row['Y'],$row['X']).'</a>';
                                    
                                }
                                $islastvaluezero=false;
                                $mileage[$row['GpsTime']->format('d/m/Y')]+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
                                
                            }
							$latitude = $row['Y'];
							$longitude = $row['X'];
    
                            
                        }
                    }



               

			}
			
		}#while loop end
		// $fuel_burn=0.0;
		// $fuel_prices = get_fuel_prices($connection_crm,$st);
		// $fuel_avg = get_fuel_avg($connection_crm,$objectid);
		
		$m=0;
		if($tempdate!=null){
			$m = $mileage[$tempdate];
		}
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['petrol']),2);
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['cng']),2);	
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burn = round(($m/$fuel_avg['diesel']),2);
		}
		$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
		//To add check if fi and ei records are available for the date.
		$lastdaterecord=['date'=>$tempdate,'fi'=>$firstignition, 
		's_loc'=>$startlocation, 
		'ei'=>$tempignitionrecord,
		'e_loc'=>$endlocation,
		'mileage'=>$m,
		'fuel_burned'=>$fuel_burn,
		'fuel_cost'=>$fuel_cost];
		$totalmileage+=$lastdaterecord['mileage'];
		$totalfuelburned+=$lastdaterecord['fuel_burned'];
		$totalfuelcost+=$lastdaterecord['fuel_cost'];
		$res.='<tr><td>'.$lastdaterecord['date'].
				'</td><td>'.$lastdaterecord['fi'].
				'</td><td>'.$lastdaterecord['s_loc'].
				'</td><td>'.$lastdaterecord['ei'].
				'</td><td>'.$lastdaterecord['e_loc'].
				'</td><td>'.round($lastdaterecord['mileage'],2).
				'</td><td>'.$lastdaterecord['fuel_burned'].
				'</td><td>'.$lastdaterecord['fuel_cost'].'</td></tr>';
		
	$res.='</tbody></table>';
	//$finalresult[]=$lastdaterecord;
	return $record=['report'=>$res,'total_mileage'=>$totalmileage,'total_fuelburned'=>$totalfuelburned,'total_fuelcost'=>$totalfuelcost];
	}
	 

    
}

function get_mileage_summary_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$dates)
{


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

		// //SQL query to fetch data 
		// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime desc";  

		$stmt = sqlsrv_query($connection, $sub_query);  
		$vehicle_details=getVehicleDetails($connection_crm,$objectid);
		$Vehicle_no=$vehicle_details['REG'];
		$engine_no=$vehicle_details['ENG'];
		$chassis_no=$vehicle_details['CHS'];
		$max_speed=0.0;
		$engine_idle_time=0.0;
		$engine_running_time=0.0;
		$engine_stop_time=0.0;
		$Total_distance=0.0;
		$flag='';
		$latitude=-1;
		$longitude=-1;
		$previoustimestamp=$st;
		$mile=array();
		while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{




			// Mileage calculation

			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
							
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];

						
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
							 
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];
						
					}
				}		

			}

			// if ($latitude == 0.0 && $longitude == 0.0) //first packet
			// {
			// 	$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
			// 	$latitude = $row['X'];
			// 	$longitude = $row['Y'];    
			// }
			// else 
			// {
	
			// 	if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			// 	{
			// 		if($row['Y']>0 && $row['X']>0){
			// 			if($row['Ignition'] == 0){
			// 				$latitude = $row['X'];
			// 				$longitude = $row['Y'];    
			// 			}
			// 			else if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
			// 			{
			// 				$mile[$row['GpsTime']->format('d/m/Y')] += round(getDistance($latitude,$longitude,$row['X'], $row['Y']),2);
			// 				$Total_distance+=round(getDistance($latitude,$longitude,$row['X'], $row['Y']),2);
			// 				$latitude = $row['X'];
			// 				$longitude = $row['Y'];    
			// 			}
			// 		}
						
			// 	}
			// 	else
			// 	{
			// 		$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
			// 		$latitude = $row['X'];
			// 		$longitude = $row['Y'];    
	
			// 	}
				
			// }


			if($flag=='running')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_running_time+=$diffInSeconds;
			}
			if($flag=='idle')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_idle_time+=$diffInSeconds;
			}
			if($flag=='stop')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_stop_time+=$diffInSeconds;
			}
			$previoustimestamp=$row['GpsTime'];
			if($row['Ignition']==1 && $row['Speed']>5)
			{
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				$flag='running';	
			}
			if($row['Ignition']==0)
			{
				$flag='stop';
				
			}
			if($row['Ignition']==1 && $row['Speed']==0)
			{
				$flag='idle';	
				
			}
			// $latitude=$row['X'];
			// $longitude=$row['Y'];
		
		}  # while loop end
		$fuel_burn=0.0;
		$fuel_prices = get_fuel_prices($connection_crm,$st);
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);
		$std = new DateTime($st);
		$etd = new DateTime($et);
		$active_days = $std ->diff($etd);
		$active_days_in_seconds  = DateIntervalToMinutes($active_days) * 60;
		$engine_stop_time = $active_days_in_seconds - ($engine_running_time + $engine_idle_time);
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['petrol']),2);
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['cng']),2);	
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['diesel']),2);
		}
		$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);

		$res ='<tr><td>'.$Vehicle_no.
					'</td><td>'.$engine_no.
					'</td><td>'.$chassis_no.
					'</td><td>'.round($Total_distance,2).
					'</td><td>'.seconds2human($engine_running_time).
					'</td><td>'.seconds2human($engine_idle_time).
					'</td><td>'.seconds2human($engine_stop_time).
					'</td><td>'.$max_speed.
					'</td><td>'.$fuel_burn.
					'</td><td>'.$fuel_cost.'</td></tr>';
		$record=['report'=>$res,
					'total_mileage'=>$Total_distance,
					'total_fuelburned'=>$fuel_burn,
					'total_fuelcost'=>$fuel_cost,
					'total_engine_runtime'=>$engine_running_time,
					'total_engine_idletime'=>$engine_idle_time,
					'total_engine_stoptime'=>$engine_stop_time,
					'max_speed'=>$max_speed];
		return $record;



}

/*****************This function is not referenced due to the following error******************
Fatal error: Allowed memory size of 134217728 bytes exhausted (tried to allocate 262144 bytes) 
*****************************************************************************************
function DateIntervalToSeconds($interval)
{
	return $interval->days*86400 + $interval->h*3600 + $interval->i*60 + $interval ->s;
} 
>>>>>>>WORKAROUND FOR THIS IS TO CONVERT TIME INTERVAL TO MINUTES<<<<<<<<<<
*****************************************************************************************/
function DateIntervalToMinutes($interval)
{
	return $interval->days*1440 + $interval->h*60 + $interval->i + $interval->s*0.0166666667;
}

function get_journey_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$dates)
{


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);
	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
	// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";  
	
	$date=array();
	
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0;
	$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp=$st;
	$mile=array();
	$longitude=-1.0; $latitude=-1.0; 
	$last_packet = '';

	
	#
	$stmt = sqlsrv_query($connection, $sub_query);  
	while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
	{

		if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
		{
			$date[$row['GpsTime']->format('d/m/Y')]=0.0;
			if($firstrecordflag)
			{
				$firstrecordflag=false;
			}
			else
			{
				
				if($fuel_avg['petrol']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
				}
				else if($fuel_avg['cng']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
				}
				else if($fuel_avg['diesel']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
				}
				$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
				$avg_speed=$speedSum/$packet_counter;#
				//Single date record//
				$sdrec=["distance"=>$total_distance,
					   "max_speed"=>$max_speed,
					   "avg_speed"=>$avg_speed,
					   "overspeed"=>$overspeedcount,
					   "ignition"=>$ignitioncount,
					   "idle_duration"=>$idle_time,
					   "driving_duration"=>$driving_duration,
					   "eng_running_duration"=>$idle_time+$driving_duration,
					   "fuel_burn"=>$fuel_burned,
					   "fuel_cost"=>$fuel_cost];
				$res.='<tr><td>'.$temp_date.'</td><td>'
				   	.round($total_distance,2).'</td><td>'
					.$max_speed.'</td><td>'
					.round($avg_speed,2).'</td><td>'
					 .$overspeedcount.'</td><td>'
					 .$ignitioncount.'</td><td>'
					 .seconds2human($idle_time).'</td><td>'
					 .seconds2human($driving_duration).'</td><td>'
					 .seconds2human($idle_time+$driving_duration).'</td><td>'
					 .$fuel_burned.'</td><td>'
					 .$fuel_cost.'</td></tr>';
				array_push($alldaysrecord,$sdrec);
                // $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				//reseting all values
				// $longitude=-1; $latitude=-1; 
                // $latitude = $row['X'];
                // $longitude = $row['Y'];
				$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
				$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0;
				$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
				$temp_date='';
				/* Flags */
				$overspeed_flag=false;
				$flag='';


			}
		}




        //  mileage cal

		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($latitude == 0.0 && $longitude == 0.0) //first packet
				{
					// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$latitude = $row['Y'];
					$longitude = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
						$total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
					}
					$latitude = $row['Y'];
					$longitude = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($latitude == 0.0 && $longitude == 0.0) //first packet
				{
					// $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$latitude = $row['Y'];
					$longitude = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
						$total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
					}
					$latitude = $row['Y'];
					$longitude = $row['X'];
					 
				}
			}		

		}


		// idling data

		



		
		$temp_date=$row['GpsTime']->format('d/m/Y');
		$packet_counter+=1;
		//Flags are set to record the duration for each state.
		if($flag=='running')
		{
			$interval = $row['GpsTime']->diff($previoustimestamp);
			$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
			$driving_duration+=$diffInSeconds;
		}
		if($flag=='idle' && $row['Ignition']==1 && $row['Speed'] == 0)
		{
			$interval = $row['GpsTime']->diff($previoustimestamp);
			$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
			$idle_time+=$diffInSeconds;
		}
		/*Setting Previous Timestamp */
		$previoustimestamp=$row['GpsTime'];
		//
		if($row['Ignition']==1 && $row['Speed']>5)
		{
			//max_speed count
			if($max_speed < $row['Speed'])
			{
				$max_speed=$row['Speed'];
			}
			//ignition count
			if($zeroflag)
			{
				$zeroflag=false;
				$ignitioncount+=1;
			}
			
			//Everytime cars go above 80, It overspeeds
			if($row['Speed']>=80 && $overspeed_flag==false)
			{
				$overspeedcount+=1;
				$overspeed_flag=true;
			}
			else if($row['Speed']<80 && $overspeed_flag==true)
			{
				$overspeed_flag=false;
			}


			$speedSum+=$row['Speed'];
			$flag='running';
			//calculating distance by means of extracting distance between two latlng points
			// $total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
			
			
		}
		if($row['Ignition']==1 && $row['Speed'] == 0)
		{
			if($zeroflag)
			{
				$zeroflag=false;
				$ignitioncount+=1;
			}
			$flag='idle';
			//calculating distance by means of extracting distance between two latlng points
			// $total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
		}
		if($row['Ignition']==0)
		{
			$zeroflag=true;
		}
		// $latitude=$row['X'];
		// $longitude=$row['Y'];
	} # while loop end
	// $fuel_prices = get_fuel_prices($connection_crm,$st);
	// 			$fuel_avg = get_fuel_avg($connection_crm,$objectid);
				if($fuel_avg['petrol']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
				}
				else if($fuel_avg['cng']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
				}
				else if($fuel_avg['diesel']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
				}
				$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
				$avg_speed=$speedSum/$packet_counter;#
				//Single date record//
				$sdrec=["distance"=>$total_distance,
					   "max_speed"=>$max_speed,
					   "avg_speed"=>$avg_speed,
					   "overspeed"=>$overspeedcount,
					   "ignition"=>$ignitioncount,
					   "idle_duration"=>$idle_time,
					   "driving_duration"=>$driving_duration,
					   "eng_running_duration"=>$idle_time+$driving_duration,
					   "fuel_burn"=>$fuel_burned,
					   "fuel_cost"=>$fuel_cost];
				$res.='<tr><td>'.$temp_date.'</td><td>'
					 .round($total_distance,2).'</td><td>'
					 .$max_speed.'</td><td>'
					 .round($avg_speed,2).'</td><td>'
					 .$overspeedcount.'</td><td>'
					 .$ignitioncount.'</td><td>'
					 .seconds2human($idle_time).'</td><td>'
					 .seconds2human($driving_duration).'</td><td>'
					 .seconds2human($idle_time+$driving_duration).'</td><td>'
					 .$fuel_burned.'</td><td>'
					 .$fuel_cost.'</td></tr>';
				array_push($alldaysrecord,$sdrec);

				$res.='</tbody></table>';
				//These are all days values
				$gt_driving=0; $gt_idle=0; $gt_overspeed=0; $gt_ignition=0; 
				$gt_fuelburn=0; $gt_fuelcost=0; $gt_eng_running=0; $gt_distance=0;
				//compiling all days records
				foreach($alldaysrecord as $sdrec)
				{
					$gt_driving+=$sdrec['driving_duration'];
					$gt_idle+=$sdrec['idle_duration'];
					$gt_overspeed+=$sdrec['overspeed'];
					$gt_ignition+=$sdrec['ignition'];
					$gt_fuelburn+=$sdrec['fuel_burn'];
					$gt_fuelcost+=$sdrec['fuel_cost'];
					$gt_eng_running+=$sdrec['eng_running_duration'];
					$gt_distance+=$sdrec['distance'];
				}
				//putting all days records into an array for returning
				return $pcrec=["report"=>$res,
							   "gt_driving"=>$gt_driving,
							   "gt_idle"=>$gt_idle,
							   "gt_overspeed"=>$gt_overspeed,
							   "gt_ignition"=>$gt_ignition,
							   "gt_fuelburn"=>$gt_fuelburn,
							   "gt_fuelcost"=>$gt_fuelcost,
							   "gt_eng_running"=>$gt_eng_running,
							   "gt_distance"=>$gt_distance];
}

function get_total($connection,$vehicle_id,$start_time,$end_time,$dates,$objectid,$connection_tavl,$top)
{

	$s = explode(" ",$start_time);

							
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}
	
	$stmt = sqlsrv_query( $connection, $sub_query,array(), array( "Scrollable" => 'static' )); 
	$total_ignition = sqlsrv_num_rows( $stmt );

	$tsql = "SELECT top($top) VectorSpeed,GpsTime,Value,X,Y,DS.Name  as datasource FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	where (DS.Name like '%green%' or DS.Name like '%Seat Belt Status%') AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$start_time."' AND M.GpsTime <= '".$end_time."' AND M.VisibleSatelites <> 0 AND  Valid = 1 ORDER BY M.GpsTime";  
	
	$stmt = sqlsrv_query( $connection_tavl, $tsql,array(), array( "Scrollable" => 'static' )); 
	$total_voliation = sqlsrv_num_rows( $stmt );

	
	// echo $total_ignition
	return $total_ignition+$total_voliation;

}


function get_descon_driverscored_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track,$dates)
{
	
	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);


	$s = explode(" ",$st);

                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;
   
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	$mile=array();
	$total_distance=0; 
	
	$date=array();

	$longitude=-1; $latitude=-1; 
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
	$fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp=$st;
	$previoustimestampos="";
	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$check_ign=1;
	$idling = 0;
	$running=0;
	$stop_time=0;
	$excess_idling=0;
	$res='';
	$alldaysrecord=array();

	$mile = array();
	$last_packet = '';
	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
    $stmt = sqlsrv_query( $connection_track, $sub_query);  
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}

		// Seat belt

		if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
			{
				$date[$row['GpsTime']->format('d/m/Y')]=0.0;
				if($firstrecordflag)
				{
					$firstrecordflag=false;
				}
				else
				{
					
					if($fuel_avg['petrol']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
					}
					else if($fuel_avg['cng']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
					}
					else if($fuel_avg['diesel']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
					}
					$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
					$avg_speed=$speedSum/$packet_counter;#
					//Single date record//
					$sdrec=["distance"=>$total_distance,
						"max_speed"=>$max_speed,
						"avg_speed"=>$avg_speed,
						"overspeed"=>$overspeedcount,
						"ignition"=>$ignitioncount,
						"idle_duration"=>$idle_time,
						"driving_duration"=>$driving_duration,
						"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
						"fuel_burn"=>$fuel_burned,
						"fuel_cost"=>$fuel_cost];
					array_push($alldaysrecord,$sdrec);
					//reseting all values
					$longitude=-1; $latitude=-1; 
					$speedSum=0.0; 
					$max_speed=0.0; 
					// $overspeedcount=0;
					$ignitioncount=0;
					// $driving_duration=0.0;
					// $total_distance=0; 
					$fuel_burned=0; 
					$fuel_cost=0;
					$packet_counter=0;
					$temp_date='';
					/* Flags */
					$overspeed_flag=false;
					$flag='';
				}
			}
			$temp_date=$row['GpsTime']->format('d/m/Y');
			$packet_counter+=1;




			// idling report
			if ($row['Ignition'] == 1 ) // ign On
			{
	
				if ($row['Speed'] == 0 && $idling == 0)  //idling start
				{
					
					$idling = 1;
					$idling_loc = [$row['Y'],$row['X']];
					$idling_start_time = $row['GpsTime'];
				
				}
				else if ($row['Speed'] > 0 && $idling == 1) // idling end
				{

					$idling_end_time = $last_packet['GpsTime'];
					$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					
					
					if ($idle_dur > 30)
					{
						// $excess_idling +=1;
						
						
					}
					// $idle_time+=$idle_dur;
					$idle_dur = 0;
					$idling = 0;
					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					
					
				}
	
				$last_packet = $row;
			
			}
			else if ($row['Ignition'] == 0 && $idling == 1) //idling end
			{
				$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
				
				if ($idle_dur > 30)
				{
					// $excess_idling +=1;
					
				}
				// $idle_time+=$idle_dur;
				$idle_dur = 0;
				$idling = 0;
				$idling_start_time = '';
				$idling_end_time = '';
				$idling_loc = '';
				
				
			}

			//Flags are set to record the duration for each state.
			if($flag=='running')
			{
				$interval = $row['GpsTime']->diff($previoustimestamp);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				$driving_duration+=$diffInSeconds;
				
				if($idle_time>30){
					// $excess_idling +=1;
					$previoustimestampos="";
					$idle_time=0;
				}
				

			}
			if($flag=='idle')
			{

				if($previoustimestampos==""){
					$previoustimestampos=$row['GpsTime'];
				}
				else{

					$interval = $row['GpsTime']->diff($previoustimestampos);
					$t1 = date_format($previoustimestampos, 'Y-m-d H:i:s');
					$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$timestamp1 = strtotime($t1);
					$timestamp2 = strtotime($t2);
					$t  = (int)$timestamp2 - (int)$timestamp1;
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					// $idle_time += getDatetimeDifference($row['GpsTime'],$previoustimestampos);
					
					$previoustimestampos=$row['GpsTime'];
					
					
					
					
				}

				
				
			}
			/*Setting Previous Timestamp */
			
			//
			if($row['Ignition']==1 && $row['Speed']>0)
			{
				//max_speed count
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				//ignition count
				if($zeroflag)
				{
					$zeroflag=false;
					$ignitioncount+=1;
				}
				//Everytime cars go above 80, It overspeeds

				if($row['Speed']>=120 && $overspeed_flag==false)
				{
					$overspeedcount+=1;
					$overspeed_flag=true;
				}
				else if($row['Speed']<120 && $overspeed_flag==true)
				{
					$overspeed_flag=false;
				}
				$speedSum+=$row['Speed'];
				$flag='running';
				$running=1;
		
				
			}
			if($row['Ignition']==1 && $row['Speed'] == 0)
			{
				if($zeroflag)
				{
					$zeroflag=false;

					$ignitioncount+=1;
				}
				$flag='idle';
				
			}
			if($row['Ignition']==0  && $row['Speed']==0){
				$running=0;
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}
			}


			$previoustimestamp=$row['GpsTime'];

			$latitude=$row['Y'];
			$longitude=$row['X'];


			
		



		if ($row['Ignition'] == 1 ) // ign On
    		{

    			if ($row['Speed'] == 0 && $idling == 0)  //idling start
    			{
    				
				    $idling = 1;
				    $idling_loc = [$row['Y'],$row['X']];
				    $idling_start_time = $row['GpsTime'];
				
    			}
    			else if ($row['Speed'] > 0 && $idling == 1) // idling end
    			{
    				$idling_end_time = $last_packet['GpsTime'];

					
    				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					
    				if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 600 )
							{
								$excess_idling+=1;
							}
						$idle_time += $idle_dur;
	    				
					}
					$idle_dur = 0;
    				$idling = 0;
    				$idling_start_time = '';
			        $idling_end_time = '';
			        $idling_loc = '';
			        
    			}

    			$last_packet = $row;
    		
    		}
    		else if ($row['Ignition'] == 0 && $idling == 1) //idling end
    		{
    			$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);

			


				if ($idle_dur > 30)
				{
					if ($idle_dur > 30 && $idle_dur <= 300)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 600 )
					{
						$excess_idling+=1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$idle_time += $idle_dur;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}

			// Seat sensor
			if($row['SeatBelt'] == "0"  && $row['Speed']>0 ){
				if($running==1){
					
					if($check_ign==1){
						if($row['Ignition']==1){
							$check_ign=0;	
						}
					}
				}
			}
			else if($row['SeatBelt'] == "1"){
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}
				
			}
			if($row['HarshAccel'] != NULL){ 
				
				$harsh_acc=$harsh_acc+1;
				
			}

			if($row['HarshBrake'] != NULL){ 
				
				$harsh_brake=$harsh_brake+1;
				
			}



	}
	
	
	



				$allow_event_km=0.02/100; // 0.2
				$dis = $total_distance*$allow_event_km; // 105.8
				$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling+$seat_belt; //6
				if($sum>0){
					$div = $sum / $dis;
					$score = 10/$div;
				}
				else{
					$score = 10;
				}

				
			

				$grade = "";

				if($score>=8 && $score<=10){
					$grade="Excellent";
				}
				else if($score>=6 && $score<8){
					$grade="Good";
				}
				else if($score>=4 && $score<6){
					$grade="Not Good";
				}
				else if($score>=2 && $score<4){
					$grade="Bad";
				}
				else{
					$grade="Very Bad";
				}

				$temp = array();
				$temp["harsh_acc"]=$harsh_acc;
				$temp["harsh_brake"]=$harsh_brake;
				$temp["overspeedcount"]=$overspeedcount;
				$temp["excess_idling"]=$excess_idling;
				$temp["seat_belt"]=$seat_belt;
				$temp["total_distance"]=round($total_distance,1);
				$temp["score"]=round($score,2);
				$temp["grade"]=$grade;

				return $temp;
}
function get_date_range($st,$et){
	$period = new DatePeriod(
		new DateTime($st),
		new DateInterval('P1D'),
		new DateTime($et)
   );

   return $period;
}


function get_descon_driver_report($connection,$connection_crm,$objectid,$st,$et,$vehicle_id,$connection_track){

	$s = explode(" ",$st);
	$e = explode(" ",$et);

	// $date_range = getBetweenDates($s[0],$e[0]);
	// var_dump($date_range);
	die;
	$res='';
	for ($i=0;$i<count($date_range);$i++) {
		$date1 =  $date_range[$i];

		

		$date=array();
		$longitude=-1; $latitude=-1; 
		$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
		$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
		$total_distance=0; $fuel_burned=0; $fuel_cost=0;$packet_counter=0;
		$temp_date='';
		/* Flags */
		$overspeed_flag=false;
		$flag='';
		$zeroflag=true; //check if last packet's value was 0.
		$firstrecordflag=true;
		$previoustimestamp=$st;
		$previoustimestampos="";
		$harsh_brake=0;
		$harsh_acc=0;
		$seat_belt=0;
		$check_ign=1;
		$running=0;
		$stop_time=0;
		$excess_idling=0;
		$lat = -1.0;
		$lon = -1.0;
		$gps="";
		$dis=0;
		// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
		$count=0;
		$mile=array();
		$total_distance=0; 
		
		$last_packet = '';

        $idling = 0;
        $idling_start_time = '';
        $idling_end_time = '';
        $idling_loc = '';
		$fuel_prices = get_fuel_prices($connection_crm,$st);
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);


		$d1 = explode("-",$date1);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
		,[HarshAccel]
		,[HarshCorner]
		,[SeatBelt] from 
		[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
		$stmt = sqlsrv_query($connection_track, $sub_query);
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}

		if ($row['Ignition'] == 1 ) // ign On
    		{

    			if ($row['Speed'] == 0 && $idling == 0)  //idling start
    			{
    				
				    $idling = 1;
				    $idling_loc = [$row['Y'],$row['X']];
				    $idling_start_time = $row['GpsTime'];
				
    			}
    			else if ($row['Speed'] > 0 && $idling == 1) // idling end
    			{
    				$idling_end_time = $last_packet['GpsTime'];

					
    				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					// if($idle_dur>=300){
					// 	$total_sev_low += 1;
					// }
    				if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 600 )
							{
								$excess_idling+=1;
							}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$idle_time += $idle_dur;
	    				
					}
					$idle_dur = 0;
    				$idling = 0;
    				$idling_start_time = '';
			        $idling_end_time = '';
			        $idling_loc = '';
			        
    			}

    			$last_packet = $row;
    		
    		}
    		else if ($row['Ignition'] == 0 && $idling == 1) //idling end
    		{
    			$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);

				// $interval = $row['GpsTime']->diff($last_packet['GpsTime']);
				// $t1 = date_format($last_packet['GpsTime'], 'Y-m-d H:i:s');
				// $t2 = date_format($idling_start_time, 'Y-m-d H:i:s');
				// $timestamp1 = strtotime($t1);
				// $timestamp2 = strtotime($t2);
				// $t  = (int)$timestamp2 - (int)$timestamp1;
				// $idle_dur = $t;

				// echo $idle_dur;
				// die;


				if ($idle_dur > 30)
				{
					if ($idle_dur > 30 && $idle_dur <= 300)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 600 )
					{
						$excess_idling+=1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$idle_time += $idle_dur;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}

			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
				{
					$date[$row['GpsTime']->format('d/m/Y')]=0.0;
					// var_dump($date);
					// die;
					if($firstrecordflag)
					{
						$firstrecordflag=false;
					}
					else
					{
						
						if($fuel_avg['petrol']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
						}
						else if($fuel_avg['cng']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
						}
						else if($fuel_avg['diesel']!=0)
						{
							$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
						}
						$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
						$avg_speed=$speedSum/$packet_counter;#
						//Single date record//
						$sdrec=["distance"=>$total_distance,
							"max_speed"=>$max_speed,
							"avg_speed"=>$avg_speed,
							"overspeed"=>$overspeedcount,
							"ignition"=>$ignitioncount,
							"idle_duration"=>$idle_time,
							"driving_duration"=>$driving_duration,
							"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
							"fuel_burn"=>$fuel_burned,
							"fuel_cost"=>$fuel_cost];
						array_push($alldaysrecord,$sdrec);
						//reseting all values
						$longitude=-1; $latitude=-1; 
						$speedSum=0.0; 
						$max_speed=0.0; 
						// $overspeedcount=0;
						$ignitioncount=0;
						// $driving_duration=0.0;
						// $total_distance=0; 
						$fuel_burned=0; 
						$fuel_cost=0;
						$packet_counter=0;
						$temp_date='';
						/* Flags */
						$overspeed_flag=false;
						$flag='';
					}
				}
				$temp_date=$row['GpsTime']->format('d/m/Y');
				$packet_counter+=1;

				if ($row['Ignition'] == 1 ) // ign On
			{
	
				if ($row['Speed'] == 0 && $idling == 0)  //idling start
				{
					
					$idling = 1;
					$idling_loc = [$row['Y'],$row['X']];
					$idling_start_time = $row['GpsTime'];
				
				}
				else if ($row['Speed'] > 0 && $idling == 1) // idling end
				{

					$idling_end_time = $last_packet['GpsTime'];
					$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					
					
					if ($idle_dur > 30)
					{
						// $excess_idling +=1;
						
					}
					$idle_dur = 0;
					$idling = 0;
					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					
				}
	
				$last_packet = $row;
			
			}
			else if ($row['Ignition'] == 0 && $idling == 1) //idling end
			{
				$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
				
				if ($idle_dur > 30)
				{
					// $excess_idling +=1;
					
				}
				$idle_dur = 0;
				$idling = 0;
				$idling_start_time = '';
				$idling_end_time = '';
				$idling_loc = '';
				
			}



				//Flags are set to record the duration for each state.
				if($flag=='running')
				{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$driving_duration+=$diffInSeconds;
					if($idle_time>=300){
						// $excess_idling +=1;
						$previoustimestampos="";
						$idle_time=0;
					}

					$previoustimestampos="";
					$idle_time=0;



				}
				if($flag=='idle')
				{

					if($previoustimestampos==""){
						$previoustimestampos=$row['GpsTime'];
					}
					else{

						$interval = $row['GpsTime']->diff($previoustimestampos);
						$t1 = date_format($previoustimestampos, 'Y-m-d H:i:s');
						$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
						$timestamp1 = strtotime($t1);
						$timestamp2 = strtotime($t2);
						$t  = (int)$timestamp2 - (int)$timestamp1;
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$previoustimestampos=$row['GpsTime'];
		
						$idle_time+=$t;
					}

					
					
				}
				/*Setting Previous Timestamp */
				
				//
				if($row['Ignition']==1 && $row['Speed']>0)
				{
					//max_speed count
					if($max_speed < $row['Speed'])
					{
						$max_speed=$row['Speed'];
					}
					//ignition count
					if($zeroflag)
					{
						$zeroflag=false;
						$ignitioncount+=1;
					}
					//Everytime cars go above 80, It overspeeds
					if($row['Speed']>=120 && $overspeed_flag==false)
					{
						$overspeedcount+=1;
						$overspeed_flag=true;
					}
					else if($row['Speed']<120 && $overspeed_flag==true)
					{
						$overspeed_flag=false;
					}
					$speedSum+=$row['Speed'];
					$flag='running';
					$running=1;
					//calculating distance by means of extracting distance between two latlng points
					// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
					
					
				}
				
				if($row['Ignition']==1 && $row['Speed'] == 0)
				{
					if($zeroflag)
					{
						$zeroflag=false;

						$ignitioncount+=1;
					}
					$flag='idle';
					$running=0;
					//calculating distance by means of extracting distance between two latlng points
					// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
				}

				$previoustimestamp=$row['GpsTime'];

				$latitude=$row['Y'];
				$longitude=$row['X'];
				// Seat sensor
				if($row['SeatBelt'] == "0" ){
					if($running==1){
						if($check_ign==1){
							if($row['Ignition']==1){
								$check_ign=0;	
							}
						}
					}		
				}
				else if($row['SeatBelt'] == "1" ){
					if($check_ign==0){
						$seat_belt=$seat_belt+1;
						$running=0;
						$check_ign=1;
					}
				}


				if($row['HarshAccel'] != NULL){ 
					
					$harsh_acc=$harsh_acc+1;
					
				}

				if($row['HarshBrake'] != NULL){ 
					
					$harsh_brake=$harsh_brake+1;
					
				}


		}
		

		$allow_event_km=0.02/100; // 0.2
		$dis = $total_distance*$allow_event_km; // 105.8
		$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling+$seat_belt; //6
		if($sum>0){
			$div = $sum / $dis;
			$score = 10/$div;
		}
		else{
			$score = 10;
		}

		
	

		$grade = "";

		if($score>=8 && $score<=10){
			$grade="Excellent";
		}
		else if($score>=6 && $score<8){
			$grade="Good";
		}
		else if($score>=4 && $score<6){
			$grade="Not Good";
		}
		else if($score>=2 && $score<4){
			$grade="Bad";
		}
		else{
			$grade="Very Bad";
		}

		// $fuel_prices = get_fuel_prices($connection_crm,$date1);
		// $fuel_avg = get_fuel_avg($connection_crm,$objectid);
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
		}
		$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#


		if($total_distance==0){
			$score="-";
			$grade="-";
		}
		else{
			$score = round($score,2);
		}


		$res.='<tr>
				<td>'.$date1.'</td>
				<td>'.round($total_distance,2).' km</td>
				<td>'.$ignitioncount.'</td>
				<td>'.$fuel_burned.'</td>
				<td>'.$fuel_cost.'</td>


				<td>'.$harsh_acc.'</td>
				<td>'.$harsh_brake.'</td>
				<td>'.$overspeedcount.'</td>
				<td>'.$seat_belt.'</td>
				<td>'.$excess_idling.'</td>


				<td>'.$score.'</td>
				<td>'. $grade .'</td>
				
			</tr>';
		



	}

	$res.='</tbody></table>';



	return $pcrec=["report"=>$res,
							   "gt_driving"=>0,
							   "gt_idle"=>0,
							   "gt_overspeed"=>0,
							   "gt_ignition"=>0,
							   "gt_fuelburn"=>0,
							   "gt_fuelcost"=>0,
							   "gt_eng_running"=>0,
							   "gt_distance"=>0];
	

}



function getAnglesFromSides($ab, $bc, $ac){

    $a = $bc;
    $b = $ac;
    $c = $ab;

    $a_div = 2 * $b * $c;
    if ($a_div == 0){
        $a_div = 1;
    }
    $b_div = 2 * $c * $a;
    if ($b_div == 0){
       $b_div = 1;
    }
    $c_div = 2 * $a * $b;
    if ($c_div == 0){
        $c_div = 1;
    }

    $div1 = (pow($b, 2) + pow($c, 2) - pow($a, 2))/$a_div;
    $div2 = (pow($c, 2) + pow($a, 2) - pow($b, 2)) / $b_div;  
    $div3 = (pow($a, 2) + pow($b, 2) - pow($c, 2)) / $c_div;
    if ($div1 > 1){
        $div1 = 0.9999;
    }
    if ($div2 > 1){
        $div2 = 0.9999;
    }
    if ($div3 > 1){
        $div3 = 0.9999;
    }
    if ($div1 < -1){
        $div1 = -0.9999;
    }
    if ($div2 < -1){
        $div2 = -0.9999;
    }
    if ($div3 < -1){
        $div3 = -0.9999;
    }

 

    $cos1 = acos($div1);
    $cos2 = acos($div2);
    $cos3 = acos($div3);

    $angle=array();
    $angle['a']=rad2deg($cos1);
    $angle['b']=rad2deg($cos2);
    $angle['c']=rad2deg($cos3);

    return $angle;
}

function getLengthBetweenCoordinates($lat1,$lon1,$lat2,$lon2){
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    return ($miles * 1.609344);
}

function getHeightFromBaseTriangle($ab,$ac, $bc){
    $s = ($ab + $ac + $bc) / 2;

    $area = sqrt($s * ($s - $ab) * ($s - $ac) * ($s - $bc));

    if (($area == 0)== 0 || (.5 * $ab) == 0){
        return 0;
    }

    $height = $area / (.5 * $ab);

    return $height;
}



function getGeoDistancePointToSegment($a,$b,$c){
    $ab = getLengthBetweenCoordinates($a['lat'], $a['lng'], $b['lat'], $b['lng']);
    $ac = getLengthBetweenCoordinates($a['lat'], $a['lng'], $c['lat'], $c['lng']);
    $bc = getLengthBetweenCoordinates($b['lat'], $b['lng'], $c['lat'], $c['lng']);
    $angle = getAnglesFromSides($ab, $bc, $ac);
    if ($angle['a'] <= 90 && $angle['b'] <= 90){
        return getHeightFromBaseTriangle($ab, $ac, $bc);
    }    
    else{
        if($ac>$bc){
            return $bc;
        }
        else{
            return $ac;
        }
    }

}





function IsPointOnLine($points,$lon,$lat){
	$lineX = array();
	$lineY = array();
	$points_arr = explode(",",$points);
	if (count($points_arr)%2==0){

	}
	else{
		array_pop($points_arr);
	}

	$points_num = 0;
	$i = 0;
	while ($i < count($points_arr)){
		array_push($lineX,$points_arr[$i]);
		array_push($lineY,$points_arr[$i+1]);
		$i+=2;
		$points_num+=1;
	}

	$i = 0;
	$a = array();
	$b = array();
	$c = array();
	$distance = Null;
	while ($i < $points_num-1){
		$a["lat"] = (float)$lineX[$i];
		$a["lng"] = (float)$lineY[$i];
		$b["lat"] = (float)$lineX[$i+1];
		$b["lng"] = (float)$lineY[$i+1];
		$c["lat"] = $lat;
		$c["lng"] = $lon;

		$dist = getGeoDistancePointToSegment($a, $b, $c);
		$dist = round($dist,6);

		if ($distance==null){
			$distance = $dist;
		}
		else{
			if($distance>$dist){
				$distance = $dist;
			}
		}
		$i+=1;

	}

 
	return $distance;


}

function IsPointInPolygon($polygon, $lon, $lat){



	$polygonX = array();
	$polygonY = array();
	$vertices = explode(",",$polygon);
	if (count($vertices)%2==0){

	}
	else{
		array_pop($vertices);
	}

	$polygonSides = 0;
	$i = 0;

	while ($i < count($vertices)){
		array_push($polygonX,$vertices[$i]);
		array_push($polygonY,$vertices[$i+1]);
		$i+=2;
		$polygonSides+=1;
	}

	$j = $polygonSides - 1;
	$oddNodes = False;
	for($i=0;$i<$polygonSides;$i++){
		if(($polygonY[$i]<$lat && $polygonY[$j]>=$lat)||($polygonY[$j]<$lat && $polygonY[$i]>=$lat)){
			if($polygonX[$i]+($lat-$polygonY[$i])/($polygonY[$j]-$polygonY[$i])*($polygonX[$j]-$polygonX[$i])<$lon){
				if($oddNodes){
					$oddNodes =False;
				}
				else{
					$oddNodes =True;
				}
				
				
			}

		}
		$j = $i;
	}
	
	return $oddNodes;



}


function tablecheck($connection,$dates){
	$temp_dates=array();
	for($i=0;$i<count($dates);$i++){
		$d1 = explode("-",$dates[$i]);
		$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
		$sql = "select 1 from [Tracking].[dbo].[".$tdate."]";
		$stmt = sqlsrv_query($connection,$sql);

		if($stmt !== FALSE)
		{
			array_push($temp_dates,$dates[$i]);
		}
	}

	return $temp_dates;
}


function getObjectNumber($objectId,$connection){

    $sql = "EXEC GetNumberByObjectId ".(string)$objectId;
    $stmt = sqlsrv_query($connection,$sql);
    $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_NUMERIC);
    return $row[0];

}
function generate_warning_console($objectId,$messageId,$fenceName,$sourceTime,$exited_fence,$transition,$connection){
    global $object_zones, $zones, $routes,$fence,$fences;
  
    if ($transition == 'outside'){
		$fence['et'] = $sourceTime;
		$fence['m2'] = $messageId;
		$fence['ZoneId'] = $exited_fence;
		$fence['Name'] = $fenceName;
		// var_dump($fence);
		if (count($fence) != NULL)
			if (array_key_exists('st', $fence) && array_key_exists('et', $fence))
				array_push($fences, $fence);
		$fence = array();
        // $text = "Your Vehicle ".(string)getObjectNumber($objectId,$connection)." has left zone ".(string)$fenceName.", ".(string)$sourceTime;
        // echo $text."\n";
    }
    else{

		// echo $sourceTime -> format("Y-m-d H:i:s");
		// die;
		$fence = ['st' => $sourceTime,'m1' => $messageId,'ZoneId' => $exited_fence,'Name' => $fenceName];
        // $text = "Your Vehicle ".(string)getObjectNumber($objectId,$connection)." has entered zone ".(string)$fenceName.", ".(string)$sourceTime;
        // echo $text."\n";
    }

}




function getzone($connection){
	$sql = "SELECT PZ.PolygonZoneId,PZ.ZoneId,PZ.[Order],PZ.X,PZ.Y,Z.Name FROM 
	[tavl2].[tavl].[PolygonZone] PZ left join [tavl2].[tavl].[Zone] Z 
	on PZ.ZoneId=Z.ZoneId 
	where PZ.ZoneId IN (select max(ZoneId) FROM [tavl2].[tavl].[Zone] Z 
	where Z.Enabled = '1' and Z.Deleted = '0' Group by Name) 
	order by PZ.ZoneId , PZ.[Order],Z.Name;";
	$stmt = sqlsrv_query($connection,$sql);
	$zones = array();
	$zoneid = 0;
	$flat = -1;
	while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
	{

		$zone_id =(string)$row['ZoneId'];

		if($zoneid != $zone_id){
			
			if($flat==-1){
				$zoneid = $zone_id;
				$flat=0;
				$temp=array();
				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);
				
			}
			else{
			
				$zones[$zoneid]["bounds"] = join(",",$temp);
				$zoneid = $zone_id;
				$temp=array();
				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);
			}
		

			$zones[$zoneid]['name']=(string)$row["Name"];
		
		}
		else{


			array_push($temp,$row['X']);
			array_push($temp,$row['Y']);

		}

	}
	return $zones;
}



function getroute($connection){
	$sql = "SELECT RZ.RoadZoneId,RZ.ZoneId,RZ.[Order],RZ.X,RZ.Y,Z.Name FROM [tavl2].[tavl].[RoadZone] RZ left join [tavl2].[tavl].[Zone] Z on RZ.ZoneId=Z.ZoneId where RZ.ZoneId IN (select max(ZoneId) FROM [tavl2].[tavl].[Zone] Z where Z.Enabled = '1' and Z.Deleted = '0' Group by Name) order by RZ.ZoneId , RZ.[Order],Z.Name;";
	$stmt = sqlsrv_query($connection,$sql);
	$routes = array();
	$routeid = 0;
	$count=0;
	$flat = -1;
	while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))
	{
		$count=$count+1;

	
		$route_id =(string)$row['ZoneId'];

		if($routeid != $route_id){
		

			if($flat==-1){
				$routeid = $route_id;
				$flat=0;
				$temp=array();
				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);
				
			}
			else{
			
				$routes[$routeid]["points"] = join(",",$temp);
				$routeid = $route_id;
				$temp=array();
				array_push($temp,$row['X']);
				array_push($temp,$row['Y']);
			}


			$routes[$route_id]['name']=(string)$row["Name"];
		
		}
		else{
			array_push($temp,$row['X']);
			array_push($temp,$row['Y']);
		
			
		}

	}
	return $routes;
}



function getobjectzone($connection){

	$sql ="Select GrpO.ObjectId,Z.ZoneId,Z.Name from tavl2.tavl.Zone 
	AS Z left join tavl2.tavl.ZoneGroup AS ZG ON Z.ZoneGroupId = ZG.ZoneGroupId 
	left join tavl2.tavl.GroupObject AS GrpO ON ZG.GroupId = GrpO.GroupId 
	where GrpO.ObjectId IS NOT NULL order by GrpO.ObjectId";
	$stmt = sqlsrv_query($connection,$sql);
	$object_id = -1;
	$zonelist=array();
	$object_zone=array();

	while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
		if ($object_id != (int)$row["ObjectId"]){
			if(count($zonelist)>0){
				$object_zone[(string)$object_id] = array_unique($zonelist);
				$zonelist=array();
			}
			$object_id = (int)$row["ObjectId"];

		}
		else if($object_id == (int)$row["ObjectId"]) {
			array_push($zonelist,$row["Name"]);
			$object_id = (int)$row["ObjectId"];
		}
	}
	return $object_zone;
}


function geofence_analysis($lon, $lat, $objectID,$msgID,$serverTime,$zones,$object_zone,$connection){
    global $inside_fence_list,$outside_fence_list,$fence;
    $result_inside = array();
    # previously_inside = []
    $result_outside = array();
    $exited_fences = array();
    $entered_fences = array();
    $exited_fence = Null;

    if ((int)$lon == 0 || (int)$lat == 0){
        return;
    }

	foreach ($zones as $key => $value){
          
		if (array_key_exists((string)$objectID,$object_zone)==1){
		   
			
			if(in_array($zones[$key]['name'],$object_zone[(string)$objectID])==1){
				// echo in_array($zones[$key]['name'],$object_zone[(string)$objectID]);
				// die;
				if(array_key_exists('bounds',$zones[$key])){

				
					if(IsPointInPolygon($zones[$key]['bounds'],(float)$lon,(float)$lat)){
						array_push($result_inside,(string)$key);
					}
					else{
						array_push($result_outside,(string)$key);
					}
				}
			}
		}
	}

   

	// foreach ($routes as $key => $value){
	  
	// 	if (array_key_exists((string)$objectID,$object_zone)==1){
		   
			
	// 		if(in_array($routes[$key]['name'],$object_zone[(string)$objectID])==1){
	// 			// echo in_array($zones[$key]['name'],$object_zone[(string)$objectID]);
	// 			// die;
	// 			if(array_key_exists('points',$routes[$key])){
	// 				if(IsPointOnLine($routes[$key]['points'],(float)$lon,(float)$lat)<0.06){
	// 					array_push($result_inside,(string)$key);
	// 				}
	// 				else{
	// 					array_push($result_outside,(string)$key);
	// 				}
	// 			}
	// 		}
	// 	}
	// }


	// var_dump($result_inside)."<br>";
	// var_dump($result_outside);
	// die;

	
	if(count($result_inside)>0 && count($inside_fence_list)==0){
		$inside_fence_list = $result_inside;
	}
	else{
		for($i=0;$i<count($inside_fence_list);$i++){
			
			if(in_array($inside_fence_list[$i],$result_outside)){
			  
				// array_push($inside_fence_list[$i],$exited_fences);
				array_push($exited_fences,$inside_fence_list[$i]);
				$exited_fence = $inside_fence_list[$i];
			}
		}
		$inside_fence_list = $result_inside;
	}



	if (count($result_outside) > 0 && count($outside_fence_list) == 0){
		$outside_fence_list = $result_outside;
	}
	else{
		for($i=0;$i<count($outside_fence_list);$i++){
			if(in_array($outside_fence_list[$i],$result_inside)){
				// array_push($outside_fence_list[$i],$entered_fences);
				array_push($entered_fences,$outside_fence_list[$i]);
			}
		}
		$outside_fence_list = $result_outside;
	}

 
	

	if(count($exited_fences)>0){

	   
		
		if(array_key_exists($objectID,$object_zone)){
			
			foreach ($exited_fences as $key){
			   
				if (array_key_exists( (string)$key,$zones)){
					generate_warning_console((string)$objectID, (string)$msgID,$zones[(string)$key]['name'], $serverTime  , $key , "outside",$connection);
				} 

				// if(array_key_exists( (string)$key,$routes)){
				// 	generate_warning_console((string)$objectID, (string)$msgID,$routes[(string)$key]['name'], $serverTime   , $key , "outside",$connection);
				// }
			}
		}
	}


	if(count($entered_fences)>0){


		// var_dump($result_inside);
		// var_dump($outside_fence_list);

		if(array_key_exists($objectID,$object_zone)){
			foreach ($entered_fences as $key){
				if (array_key_exists( (string)$key,$zones)){
					
					generate_warning_console((string)$objectID, (string)$msgID,$zones[(string)$key]['name'], $serverTime , $key , "inside",$connection);
				} 

				// if(array_key_exists( (string)$key,$routes)){
					
				// 	generate_warning_console((string)$objectID, (string)$msgID,$routes[(string)$key]['name'], $serverTime  , $key , "inside",$connection);
				// }
			}
		}
	}
	
        

}


function getGeofenceReport2($connection,$reg,$st,$et,$zones,$route,$objectzone,$objectid)
{	
	global $inside_fence_list, $outside_fence_list, $total_fence,$fences,$total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;;

	$date =  date("Y-m-d H:i:s",strtotime("-2 hour"));

	$distance = 0;
    $driving = 0;
    $idle = 0;
    $os = 0;
    $eng = 0;
    // $fence = 0;
    $sql ="select MODU.Imei, datepart(hour,timestamp - gpstime) as H, datepart(minute,timestamp - gpstime) as M, MESG.ObjectId, 
    MESG.TimeStamp,MESG.GpsTime,MESG.Y,MESG.X, OBJE. Number,MESG.VectorSpeed ,OBJE.Comment, SC.GsmNumber , MD.MessageId ,Value from [tavl2].tavl.Message as MESG inner join [tavl2].[tavl].Object as OBJE on MESG.ObjectId = OBJE.ObjectId inner join tavl2.tavl.MessageData MD with (NOLOCK) on MESG.MessageId= MD.MessageId inner join tavl2.tavl.DataSource DS with (NOLOCK) on MD.DataSourceId = DS.DataSourceId inner join [tavl2].[tavl].ModuleObject as MO on MO.ObjectId = OBJE.ObjectId 
    inner join  [tavl2].[tavl].[SimCardModule] as SM on MO.ModuleId = SM.ModuleId
    inner join  [tavl2].[tavl].[Module] as MODU on MO.ModuleId = MODU.ModuleId 
    inner join [tavl2].[tavl].[SimCard] as SC on SM.SimCardId = SC.SimCardId 
    where OBJE.Number = '$reg' and GpsTime >= '$st' and  GpsTime <= '$et' and DS.Name = 'Ignition Status' and MESG.VectorSpeed < 181 and MD.Value = 1 order by GpsTime";
	$fences =array();

	$stmt = sqlsrv_query($connection,$sql);
	if ( $stmt )  
	{ 
		while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
			
			
			if($row["Value"]==1){
				geofence_analysis($row["X"],$row["Y"],$row["ObjectId"],$row["MessageId"],$row["GpsTime"],$zones,$objectzone,$connection);
			}
			
		}

// 	global $total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;
// 	$motorway_ids = array('N5','M5-ZONE','BEAT-IMDC','BEAT1-N5','BEAT10-N5','BEAT11-N5','BEAT2-N5','BEAT23-M5','BEAT24-M5','BEAT25-M5','BEAT26-M5','BEAT27-M5','BEAT28-M5','BEAT29-M5','BEAT3-N5','BEAT30-M5','BEAT4-N5','BEAT5-N5','BEAT6-N5','BEAT7-N5','BEAT8-N5','BEAT9-N5','SECTOR-M3','SECTOR-M4','SECTOR1-M5','SECTOR1-N5','SECTOR2-M5','SECTOR2-N5','SECTOR3-N5');
// 	//$username = $_SESSION['username'];
// 	$fences =array();
//     $inside = false;
//     $fence = array();
//     // $fence['st'] = "HELLO";
//     // var_dump($fence);die;
// 	// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];

// 	$distance = 0;
//     $driving = 0;
//     $idle = 0;
//     $os = 0;
//     $eng = 0;
//     // $fence = 0;

//     $tsql = "SELECT ZSE.ObjectId,ZSE.DateTime,ZSE.ZoneId,ZSE.MessageId,ZSE.Inside,Z.Name FROM tavl.ZoneStateEntries ZSE with (NOLOCK)
//  INNER JOIN tavl.Zone Z ON ZSE.ZoneId = Z.ZoneId
//  WHERE  ZSE.ObjectId = ".$objectid." AND ZSE.DateTime >= '".$st."' AND ZSE.DateTime <= '".$et."' ORDER BY ZoneId";  

// 	echo $tsql;
// 	die;

//     /* Execute the query. */  

//     $stmt = sqlsrv_query( $connection, $tsql);  
//     $res = '';
//     if ( $stmt )  
//     {  

 
//         while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
//         {  
//         	if ($row['Inside'] == 1 && !$inside)
//         	{
//         		// $fence = ['st' => $row['DateTime'],'m1' => $row['MessageId'],'ZoneId' => $row['ZoneId'],'Name' => $row['Name']];
        		
//         		// var_dump($row);
//         		$fence['st'] = $row['DateTime'];
//         		 // $fence['m1'] = 
//         		// var_dump($fence['m1']);
//         		$fence['m1'] = $row['MessageId'];
//         		$fence['ZoneId'] = $row['ZoneId'];
//         		$fence['Name'] = $row['Name'];
//         		//var_dump($fence);die;
    
//         		$inside = true;
//         	}
//         	else if ($row['Inside'] == 0 && $inside)
//         	{

//         		$fence['et'] = $row['DateTime'];
//         		$fence['m2'] = $row['MessageId'];
//         		$fence['ZoneId'] = $row['ZoneId'];
//         		$fence['Name'] = $row['Name'];
//         		// var_dump($fence);
//         		if (count($fence) != NULL)
//         			if (array_key_exists('st', $fence) && array_key_exists('et', $fence))
//         				array_push($fences, $fence);
//         		$fence = array();
//         		// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];
    
//         		$inside = false;
//         	}

            
//         } 
        $column = array_column($fences, 'st');

		// var_dump($fences);
		// die;
		array_multisort($column, SORT_ASC, $fences);
		$res = '<table>
        <thead>
          <tr>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Location 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Geo Fence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Distance<br/><span class="span">Km</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Engine Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
             Driving Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
              Stop Idle Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Over Speed Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
          </tr>
        </thead>
          <tbody id="data">';
        $prev_fence_st = '';
		foreach ($fences as $f)
        	{
        		
        		if (!is_null($f) && !is_null($f['st']) && !is_null($f['et']))
        		{
        			$distance = 0;
			    $driving = 0;
			    $idle = 0;
			    $os = 0;
			    $eng = 0;
			    $fence = 0;
        		

        		$result = getCompiledDataBwTimes($connection,$f['m1'],$f['m2'],$objectid);
        		// var_dump($result);
        		
			    if (array_key_exists('sl', $result) && array_key_exists('el', $result) && $result['dis'] > 0)
			    {
			    	if ($f['st'] != $prev_fence_st)
			    	{
			    		$total_distance += $result['dis'];
					    $total_eng += $result['eng_dur'];
					    $total_driving += $result['mov_dur'];
					    $total_idle += $result['idle_dur'];
					    $total_os += $result['os_dur'];
					    $total_fence += getDatetimeDifference($f['st'],$f['et']); 
				    	
			    	}
			    	$prev_fence_st = $f['st'];
			    	$res .= '<tr><td>'.$f['st']->format('d/m/Y h:i A').'</td><td>'.$f['et']->format('d/m/Y h:i A').'</td><td>'.getGeocodedLocation($result['sl'][0],$result['sl'][1]).'</td><td>'.getGeocodedLocation($result['el'][0],$result['el'][1]).'</td><td>'.$f['Name'].'</td><td>'.round($result['dis'],2).'</td><td>'.seconds2human($result['eng_dur']).'</td><td>'.seconds2human($result['mov_dur']).'</td><td>'.seconds2human($result['idle_dur']).'</td><td>'.seconds2human(getDatetimeDifference($f['st'],$f['et'])).'</td><td>'.seconds2human($result['os_dur']).'</td></tr>';
        		
			    }
			    
			    }
        		
        	}
	
       	return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}

function get_descon_report($connection,$connection_crm,$objectid,$st,$et,$drivername,$vehicle_id,$connection_track,$dates)
{


	$s = explode(" ",$st);

                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;

	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	$mile=array();
	$total_distance=0; 
	$date=array();
	$longitude=-1; $latitude=-1; 
	$speedSum=0.0; $max_speed=0.0; $overspeedcount=0;
	$ignitioncount=0; $idle_time=0.0; $driving_duration=0.0; $stop_time = 0.0;
	$fuel_burned=0; $fuel_cost=0;$packet_counter=0;
	$temp_date='';
	/* Flags */
	$overspeed_flag=false;
	$flag='';
	$zeroflag=true; //check if last packet's value was 0.
	$firstrecordflag=true;
	$previoustimestamp="";
	$harsh_brake=0;
	$harsh_acc=0;
	$seat_belt=0;
	$check_ign=1;
	$running=0;
	$stop_time=0;

	$excess_idling=0;
	
	$last_packet = '';

	$idling = 0;
	$idling_start_time = '';
	$idling_end_time = '';
	$idling_loc = '';
	$res='';
	$alldaysrecord=array();
	$fuel_prices = get_fuel_prices($connection_crm,$st);
	$fuel_avg = get_fuel_avg($connection_crm,$objectid);
    $stmt = sqlsrv_query( $connection_track, $sub_query);  
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$total_distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}

		if ($row['Ignition'] == 1 ) // ign On
    		{

    			if ($row['Speed'] == 0 && $idling == 0)  //idling start
    			{
    				
				    $idling = 1;
				    $idling_loc = [$row['Y'],$row['X']];
				    $idling_start_time = $row['GpsTime'];
				
    			}
    			else if ($row['Speed'] > 0 && $idling == 1) // idling end
    			{
    				$idling_end_time = $last_packet['GpsTime'];

					
    				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					// if($idle_dur>=300){
					// 	$total_sev_low += 1;
					// }
    				if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$excess_idling+=1;
							}
						else if ($idle_dur > 600 )
							{
								$excess_idling+=1;
							}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$idle_time += $idle_dur;
	    				
					}
					$idle_dur = 0;
    				$idling = 0;
    				$idling_start_time = '';
			        $idling_end_time = '';
			        $idling_loc = '';
			        
    			}

    			$last_packet = $row;
    		
    		}
    		else if ($row['Ignition'] == 0 && $idling == 1) //idling end
    		{
    			$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);

		

				if ($idle_dur > 30)
				{
					if ($idle_dur > 30 && $idle_dur <= 300)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$excess_idling+=1;
					}
					else if ($idle_dur > 600 )
					{
						$excess_idling+=1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					// $res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$idle_time += $idle_dur;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}



			if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$date))
			{
				$date[$row['GpsTime']->format('d/m/Y')]=0.0;
				if($firstrecordflag)
				{
					$firstrecordflag=false;
				}
				else
				{
					
					if($fuel_avg['petrol']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
					}
					else if($fuel_avg['cng']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
					}
					else if($fuel_avg['diesel']!=0)
					{
						$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
					}
					$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
					$avg_speed=$speedSum/$packet_counter;#
					//Single date record//
					$sdrec=["distance"=>$total_distance,
						"max_speed"=>$max_speed,
						"avg_speed"=>$avg_speed,
						"overspeed"=>$overspeedcount,
						"ignition"=>$ignitioncount,
						"idle_duration"=>$idle_time,
						"driving_duration"=>$driving_duration,
						"eng_running_duration"=>86400 - ($idle_time+$driving_duration),
						"fuel_burn"=>$fuel_burned,
						"fuel_cost"=>$fuel_cost];
					
					array_push($alldaysrecord,$sdrec);
					//reseting all values
					$longitude=-1; $latitude=-1; 
					$speedSum=0.0; 
					// $max_speed=0.0; 
					$overspeedcount=0;
					// $ignitioncount=0;
					// $driving_duration=0.0;
					$total_distance=0; 
					$fuel_burned=0; 
					$fuel_cost=0;
					$packet_counter=0;
					$temp_date='';
					/* Flags */
					$overspeed_flag=false;
					$flag='';


				}
			}
			$temp_date=$row['GpsTime']->format('d/m/Y');
			$packet_counter+=1;
			if ($row['Ignition'] == 1 ) // ign On
			{
	
				if ($row['Speed'] == 0 && $idling == 0)  //idling start
				{
					
					$idling = 1;
					$idling_loc = [$row['Y'],$row['X']];
					$idling_start_time = $row['GpsTime'];
				
				}
				else if ($row['Speed'] > 0 && $idling == 1) // idling end
				{

					$idling_end_time = $last_packet['GpsTime'];
					$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					
					
					if ($idle_dur > 30)
					{
						// $excess_idling +=1;
						
					}
					// $idle_time+=$idle_dur;
					$idle_dur = 0;
					$idling = 0;
					$idling_start_time = '';
					$idling_end_time = '';
					$idling_loc = '';
					
				}
	
				$last_packet = $row;
			
			}
			else if ($row['Ignition'] == 0 && $idling == 1) //idling end
			{
				$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
				
				if ($idle_dur > 30)
				{
					// $excess_idling +=1;
					
				}
				// $idle_time+=$idle_dur;
				$idle_dur = 0;
				$idling = 0;
				$idling_start_time = '';
				$idling_end_time = '';
				$idling_loc = '';
				
			}

			//Flags are set to record the duration for each state.
			if($flag=='running')
			{
				$interval = $row['GpsTime']->diff($previoustimestamp);
				$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				$driving_duration+=$diffInSeconds;
			}
			if($flag=='idle')
			{
				if($previoustimestamp!=""){
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$t1 = date_format($previoustimestamp, 'Y-m-d H:i:s');
					$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$timestamp1 = strtotime($t1);
					$timestamp2 = strtotime($t2);
					$t  = (int)$timestamp2 - (int)$timestamp1;
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
				
				}
			}
			/*Setting Previous Timestamp */
			
			//
			if($row['Ignition']==1 && $row['Speed']>0)
			{
				//max_speed count
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				//ignition count
				if($zeroflag)
				{
					$zeroflag=false;
					$ignitioncount+=1;
				}
				//Everytime cars go above 80, It overspeeds
				
				if($row['Speed']>=120 && $overspeed_flag==false)
				{
					$overspeedcount+=1;
					$overspeed_flag=true;
				}
				else if($row['Speed']<120 && $overspeed_flag==true)
				{
					$overspeed_flag=false;
				}
				$speedSum+=$row['Speed'];
				$flag='running';
				$running=1;
				//calculating distance by means of extracting distance between two latlng points
				// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
				
				
			}
			if($row['Ignition']==0  && $row['Speed']==0){
				$running=0;
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}

			}


			if($row['Ignition']==1 && $row['Speed'] == 0)
			{
				if($zeroflag)
				{
					$zeroflag=false;

					$ignitioncount+=1;
				}
				$flag='idle';
				//calculating distance by means of extracting distance between two latlng points
				// $total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
			}

			if($row['Ignition']==0)
			{
				$zeroflag=true;
				$running=0;

				if($previoustimestamp!=""){
					// echo $previoustimestamp.",";
					// echo $row['GpsTime'];
					// die;
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$t1 = date_format($previoustimestamp, 'Y-m-d H:i:s');
					$t2 = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$timestamp1 = strtotime($t1);
					$timestamp2 = strtotime($t2);
					$t  = (int)$timestamp2 - (int)$timestamp1;
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$stop_time+=$t;
				}
				
				// echo $stop_time;
				// die;


			}

			$previoustimestamp=$row['GpsTime'];

			$latitude=$row['Y'];
			$longitude=$row['X'];


			if( $row['SeatBelt'] == "0" && $row['Speed']>0){
				if($running==1){
					
					if($check_ign==1){
						if($row['Ignition']==1){
							$check_ign=0;	
						}
					}
				}
				
			}
			else if($row['SeatBelt'] == "1" ){
				if($check_ign==0){
					$seat_belt=$seat_belt+1;
					$running=0;
					$check_ign=1;
				}

				
			}


			if($row['HarshAccel'] != NULL){ 
				
				$harsh_acc=$harsh_acc+1;
				
			}
			else if($row['HarshBrake'] != NULL){ 
				// echo $row['HarshBrake']."</br>";
				// echo date_format($row['GpsTime'], 'Y-m-d H:i:s')."</br>";
				$harsh_brake=$harsh_brake+1;
				
			}





	}

	// die;





	
	//SQL query to fetch data 
	
	
	// $fuel_prices = get_fuel_prices($connection_crm,$st);
	// 			$fuel_avg = get_fuel_avg($connection_crm,$objectid);
				if($fuel_avg['petrol']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['petrol']),2);#
				}
				else if($fuel_avg['cng']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['cng']),2);#
				}
				else if($fuel_avg['diesel']!=0)
				{
					$fuel_burned = round(($total_distance/$fuel_avg['diesel']),2);#
				}
				$fuel_cost = round($fuel_burned*$fuel_prices['petrol'],2);#
				if($packet_counter!=0){
					$avg_speed=$speedSum/$packet_counter;#
				}
				else{
					$avg_speed=0;
				}
				
				//Single date record//
				$sdrec=["distance"=>$total_distance,
					   "max_speed"=>$max_speed,
					   "avg_speed"=>$avg_speed,
					   "overspeed"=>$overspeedcount,
					   "ignition"=>$ignitioncount,
					   "idle_duration"=>$idle_time,
					   "driving_duration"=>$driving_duration,
					   "eng_running_duration"=>86400 - ($idle_time+$driving_duration), // it is actually engine stop duration(modified from get_journey_report)
					   "fuel_burn"=>$fuel_burned,
					   "fuel_cost"=>$fuel_cost];
				// $res.='<tr><td>'.$temp_date.'</td><td>'
				// 	 .round($total_distance,2).'</td><td>'
				// 	 .$max_speed.'</td><td>'
				// 	 .round($avg_speed,2).'</td><td>'
				// 	 .$overspeedcount.'</td><td>'
				// 	 .$ignitioncount.'</td><td>'
				// 	 .seconds2human($idle_time).'</td><td>'
				// 	 .seconds2human($driving_duration).'</td><td>'
				// 	 .seconds2human( 86400 - ($idle_time+$driving_duration)).'</td><td>'
				// 	 .$fuel_burned.'</td><td>'
				// 	 .$fuel_cost.'</td><td>-</td><td>-</td></tr>';
				array_push($alldaysrecord,$sdrec);

				
				//These are all days values
				$gt_driving=0; $gt_idle=0; $gt_overspeed=0; $gt_ignition=0; 
				$gt_fuelburn=0; $gt_fuelcost=0; $gt_eng_running=0; $gt_distance=0;
				//compiling all days records
				// var_dump($alldaysrecord);
				// die;
				foreach($alldaysrecord as $sdrec)
				{
					$gt_driving+=$sdrec['driving_duration'];
					$gt_idle+=$sdrec['idle_duration'];
					$gt_overspeed+=$sdrec['overspeed'];
					$gt_ignition+=$sdrec['ignition'];
					$gt_fuelburn+=$sdrec['fuel_burn'];
					$gt_fuelcost+=$sdrec['fuel_cost'];
					$gt_eng_running+=$sdrec['eng_running_duration']; //it is actually engine stop duration
					$gt_distance+=$sdrec['distance'];
				}

				$stop_value=0;
				if(($idle_time+$driving_duration)<86400){
					$stop_value = round(86400 - ($idle_time+$driving_duration),0);
				}
				else{
					$stop_value = round(($idle_time+$driving_duration) - 86400 ,0);
				}
				


				$res.='<tr>
						<td>'.round($gt_distance,1).' km</td>
						<td>'.$ignitioncount.'</td>
						<td>'.round($gt_fuelburn,2).' ltrs</td>
						<td>'.round($gt_fuelcost,2).' PKR</td>

						<td>'.seconds2human($stop_value).'</td>
						<td>'.seconds2human(round($driving_duration,0)).'</td>
						<td>'.seconds2human(round($idle_time,0)).'</td>
						<td> '.$drivername.'</td>
						<td>'. $gt_overspeed .'</td>
						<td>'.$max_speed.'</td>
						<td> '.$harsh_brake.' </td>
						<td> '.$harsh_acc.' </td>
						<td> '.$seat_belt.' </td>
					</tr>';
				$res.='</tbody></table>';

			
				//putting all days records into an array for returning
				return $pcrec=["report"=>$res,
							   "gt_driving"=>$driving_duration,
							   "gt_idle"=>$idle_time,
							   "gt_overspeed"=>$gt_overspeed,
							   "gt_ignition"=>$gt_ignition,
							   "gt_fuelburn"=>$gt_fuelburn,
							   "gt_fuelcost"=>$gt_fuelcost,
							   "gt_eng_running"=>$stop_value,
							   "gt_distance"=>$gt_distance];
}

function get_stopoverviolation_report($connection,$objectid, $st, $et,$vehicle_id,$dates)
{

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

        //SQL query to fetch data 
		// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";
        $stmt = sqlsrv_query($connection, $sub_query); 

		$stopovers=array();
        $res='';
        $startdate=$st;
        $enddate=$st;
        $tempdate=null;
        $duration=0.0;
        $latitude=-1;
        $longitude=-1;
        $location='';
        $isFirstStopOver=true;
        $isFirstDate=true;
		$record_exists=false;
        while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
			$record_exists=true;
            if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$stopovers))
            {
                if($isFirstDate)
                {
                    $isFirstDate=false;
                }
                else
                {
                    $res.='</tbody></table>';
                }
                $stopovers[$row['GpsTime']->format('d/m/Y')]=0.0;
                $res .= '<table>
                <thead>
                    <tr>
                        <th colspan="4" style="text-align:center;" >
                            '.$row['GpsTime']->format('l,F d,Y')/*This will represent time as Saturday, November 21, 2020 */.'
                        </th>
                 </thead> 
                 <thead>
                 <tr>
                     <th scope="col">
                        Start Date
                     </th>
                     <th scope="col">
                        End Date
                     </th>
                     <th scope="col">
                        Duration
                     </th>
                     <th scope="col">
                        Location
                     </th>
                  </thead><tbody id="data">';               
                
            }
            if($row['Ignition']==0 && $row['Speed']==0)
            {                
                if($isFirstStopOver)
                {
                    $isFirstStopOver=false;
                    $startdate=$row['GpsTime'];
					if($tempdate!=null){
						$interval=$row['GpsTime']->diff($tempdate);
						$diffInSeconds=DateIntervalToMinutes($interval)*60;
						$duration+=$diffInSeconds;
					}
                   
                    
                }

            }
            if($row['Ignition']==1)
            {
                if($startdate!=$st)
                {
                    $enddate=$tempdate;
                    $interval=$enddate->diff($startdate);
                    $diffInSeconds=DateIntervalToMinutes($interval)*60;
                    $duration+=$diffInSeconds;
                    $location=getGeocodedLocation($latitude,$longitude);
               
        
             	    /***************adding single record for a date*************** */
					$res.='<tr><td>'.$startdate->format('g:i:sa').
								'</td><td>'.$enddate->format('g:i:sa').
								'</td><td>'.seconds2human($duration).
								'</td><td >'.'<a  style="text-decoration:none; color:black;" href="https://www.google.com/maps/search/?api=1&query='.$latitude.','.$longitude.'">'.$location.'</a>'.'</td></tr>'; 
					/******Reseting values for next record for the same date ******/
					$location=''; $latitude=-1; $longitude=-1;
					$startdate=$st; $enddate=$st; 
					$isFirstStopOver=True;  $duration=0.0;
				}
            }
           
            $tempdate=$row['GpsTime'];
            $latitude=$row['Y'];
            $longitude=$row['X'];
           

        } #while loop end
		if($record_exists)
		{
			$res.='</tbody></table>';
		}
      
        return $res;

}


function get_trips($connection,$vehicle_id,$start_time,$end_time,$dates){

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
		}
	}
	
	$stmt = sqlsrv_query( $connection, $sub_query); 
	$res = '
	<p style="font-size:15px;font-weight:bold;margin-top:10px;margin-bottom:10px">
			Trips Detail
		</p>
		<table>
	<thead>
		<tr>
		<th scope="col">
			Start Time
		</th>
		<th scope="col">
			End Time
		</th>
		<th scope="col">
			Start Location 
		</th>
		<th scope="col">
			End Location
		</th>
		<th scope="col">
			Drive Time
		</th>
		<th scope="col">
			Idle Time
		</th>
		<th scope="col">
			Stop Time
		</th>
		<th scope="col">
			Distance Travelled
		</th>
		</tr>
	</thead>
		<tbody id="data">';

	$res1 = '
		<p style="font-size:15px;font-weight:bold;margin-top:10px;margin-bottom:10px">
			Trips Summary
		</p>
		<table>
		<thead>
			<tr>
			<th scope="col">
				Date
			</th>
			<th scope="col">
				Trips Count
			</th>
			
			</tr>
		</thead>
			<tbody id="data">';

	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;
	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$previoustimestamp=null;
	$stop_status = false;
	$mile=array();
	
	
	$trips_count=0;
	$total_trips_count=0;
	$date="";
	$trip_enable=false;



	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{
		
		if (!array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			if($trip_enable){
				if($trips_count>0){
					$res1 .= '<tr><td>'.$date.'</td><td>'. $trips_count.'</td></tr>';	
					$total_trips_count+=$trips_count;
					$mile[$date] = $trips_count;
				}
				$trip_enable=false;
			}
			$date=$row['GpsTime']->format('d/m/Y');
			$mile[$date]=0;
			
			$trips_count=0;
			$trip_enable=true;
		}



		if($row['Ignition']==1){
			if($source==false){
				if($stop_status){
					if($stopstart_time!=null){	
						// var_dump($stopend_time)
						$interval = $stopstart_time->diff($stopend_time);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$stop_duration+=$diffInSeconds;
						$totalstop_duration+=$stop_duration;
						$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
						$stopend_time = $stopend_time->format('d/m/Y H:i:s');
						// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
						$res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td></tr>';
						$trips_count+=1;
					}
					$start_time = null;
					$start_location = null;
					$end_time = null;
					$end_location = null;
					$stopstart_time=null;
					$stopend_time=null;
					$distance = 0.0;
					$start_lat = 0.0;
					$start_lon = 0.0;
					$end_lat = 0.0;
					$end_lon = 0.0;
					$drive_time=null;
					// $source=false;
					// $destination = false;
					$driving_duration=0;
					$idle_time=null;
					$idle_duration=0;
					$stop_time=null;
					$stop_duration=0;
					$stop_status = false;	
				}
				$source=true;
				$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
				$start_location = getGeocodedLocation($row['Y'],$row['X']);
				$start_lat = $row['Y'];
				$start_lon = $row['X'];
				$stop_status = false;
				$previoustimestamp=$row['GpsTime'];
				if($row['Speed']>5){
					
					if($previoustimestamp!=null){	
									
						$interval = $row['GpsTime']->diff($previoustimestamp);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$driving_duration+=$diffInSeconds;
						$drive_time = $row['GpsTime'];
					}
					
				}

			}
			else{
				if($row['Speed']>5){
					
					if($previoustimestamp!=null){	
									
						$interval = $row['GpsTime']->diff($previoustimestamp);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$driving_duration+=$diffInSeconds;
						$drive_time = $row['GpsTime'];
					}
					
				}
				else{

					if($idle_time==null){
						$idle_time = $row['GpsTime'];
					}
					else{
						$interval = $row['GpsTime']->diff($idle_time);
						$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
						$idle_duration+=$diffInSeconds;
						$idle_time = $row['GpsTime'];
					}

				}
				$previoustimestamp=$row['GpsTime'];
				if($row['Speed']>0){
				
					$end_lat = $row['Y'];
					$end_lon = $row['X'];
					$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
					
					$start_lat = $end_lat;
					$start_lon = $end_lon;
				}
			}
		}
		else{

	
			if($stop_status){
				if($stop_time==null){
					$stop_time = $row['GpsTime'];
					$stopstart_time = $row['GpsTime'];
					$stopend_time = $row['GpsTime'];
				}
				else{
					
					
					$stop_time = $row['GpsTime'];
					$stopend_time = $row['GpsTime'];
				}
			}
			if($source){

				
				if($row['Ignition']==0){
					$source=false;

					

					$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$end_location = getGeocodedLocation($row['Y'],$row['X']);
					$end_lat = $row['Y'];
					$end_lon = $row['X'];
					// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
					$stop_status = true;
					$totaldriving_duration+=$driving_duration;
					$totalidle_duration+=$idle_duration;
					$totaldistance+=$distance;
					$stop_time = $row['GpsTime'];	
					$stopstart_time = $row['GpsTime'];
					$stopend_time = $row['GpsTime'];	
					$res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat.','.$start_lon.'" target="_blank">'.getGeocodedLocation($start_lat,$start_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td></tr>';
					$trips_count+=1;
				}
			}
		}
	} 

	if($trip_enable){
		if($trips_count>0){
			$res1 .= '<tr><td>'.$date.'</td><td>'. $trips_count.'</td></tr>';	
			$total_trips_count+=$trips_count;
			$mile[$date] = $trips_count;
		}
		$trip_enable=false;
	}

	$res .= "</tbody></table>";
	$res1 .= "</tbody></table>";
	$data=array();
	$data['res'] = $res;
	$data['res1'] = $res1;
	$data['total distance'] = $totaldistance;
	$data['total stop'] = $totalstop_duration;
	$data['total idle'] = $totalidle_duration;
	$data['total driving'] = $totaldriving_duration;
	$data['total trips'] =$total_trips_count;
	$data['total trips date'] =$mile;
	return $data;

}

function get_daywise_mileage($connection,$vehicle_id,$start_time,$end_time,$dates)
{
	global $distance,$fuel_prices,$fuel_avg_array;
    $mile =array();
	// $t=tablecheck($connection,$dates);
	// var_dump($t);
	// die;
    // echo "OK";die;

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}
   

    // echo $sub_query;
    // die;
	
   


    // $tsql = "SELECT * FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 and Valid = 1 ORDER BY M.GpsTime Asc";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
	
	$distance = 0.0;
	$res = '<table>
	<thead>
		<tr>
		<th scope="col">
			Date
		</th>
		<th scope="col">
			Mileage <br/><span class="span">KM</span>
		</th>
		<th scope="col">
			Fuel Burned <br/> <span class="span">Litre(s).</span>
		</th>
		<th scope="col">
			Fuel Cost <br/> <span class="span">Rs.</span>
		</th>
		</tr>
	</thead>
		<tbody id="data">';
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}
	
	}
    // echo $count;
    // die; 

    // var_dump($mile);
    // die;
	// var_dump($mile);
	foreach($mile as $x => $x_value) {
			// echo "" . $x . "," . round($x_value,2)."Km,".round(($x_value/$fuel_avg['petrol']),2)."ltrs,Rs.".round(($x_value/$fuel_avg['petrol'])*$fuel_prices['petrol'],2);
		if ($fuel_avg_array['petrol'] != 0)
		{
			$res .= "<tr><td>".$x."</td><td>". round($x_value,2)."</td><td>".round(($x_value/$fuel_avg_array['petrol']),2)."</td><td>".round(($x_value/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2)."</td></tr>";
			$distance += round($x_value,2);
		}
		else if ($fuel_avg_array['diesel'] != 0)
		{
			$res .= "<tr><td>".$x."</td><td>". round($x_value,2)."</td><td>".round(($x_value/$fuel_avg_array['diesel']),2)."</td><td>".round(($x_value/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2)."</td></tr>";
			$distance += round($x_value,2);
		}
		else if ($fuel_avg_array['cng'] != 0)
		{
			$res .= "<tr><td>".$x."</td><td>". round($x_value,2)."</td><td>".round(($x_value/$fuel_avg_array['cng']),2)."</td><td>".round(($x_value/$fuel_avg_array['cng'])*$fuel_prices['cng'],2)."</td></tr>";
			$distance += round($x_value,2);
		}
		else
		{
			$res .= "<tr><td>".$x."</td><td>". round($x_value,2)."</td><td>0</td><td>0</td></tr>";
			$distance += round($x_value,2);
		}
		}
	$res .= "</tbody></table>";
	return $res;

}


function get_daywise_mileage1($connection,$vehicle_id,$start_time,$end_time,$dates)
{
	global $distance,$fuel_prices,$fuel_avg_array;
    $mile =array();
	// $t=tablecheck($connection,$dates);
	// var_dump($t);
	// die;
    // echo "OK";die;

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}
   

    // echo $sub_query;
    // die;
	
   


    // $tsql = "SELECT * FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 and Valid = 1 ORDER BY M.GpsTime Asc";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
	
	$distance = 0.0;
	
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$distance  += getDistance($lat,$lon,$row['Y'], $row['X']);
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$distance  += getDistance($lat,$lon,$row['Y'], $row['X']);
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}
	
	}
	return $distance ;

}

function get_vehicle_sensor($connection_crm,$vehicle_id){

	$tsql = "SELECT [VehicleId]
			,[Name]
			,[Min]
			,[Max]
			,[Formula]
			,[Unit]
			,[Calibration]
		FROM [VehicleSensors] where [VehicleId] =  ?;";  

    /* Execute the query. */  

   	$params = array($vehicle_id);

	$stmt = sqlsrv_prepare($connection_crm, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{

        // echo "Statement executed.<br>\n";  
        $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC);
        sqlsrv_free_stmt( $stmt);
        return $row['Calibration'];
    }   
    else   
    {  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
    }  
}
function get_Track_Master_mileages($connection,$vehicle_id,$start_time,$end_time,$dates)
{

	global $distance,$fuel_prices,$fuel_avg_array;
	$mile =array();
	// $t=tablecheck($connection,$dates);
	// var_dump($t);
	// die;
    // echo "OK";die;

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$dates[$i]." 08:00:00");
				array_push( $params,$dates[$i]." 20:00:00");
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$dates[$i]." 08:00:00");
				array_push( $params,$dates[$i]." 20:00:00");
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$dates[$i]." 08:00:00");
			array_push( $params,$dates[$i]." 20:00:00");
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ?   union";
			array_push( $params,$vehicle_id);
			array_push( $params,$dates[$i]." 08:00:00");
			array_push( $params,$dates[$i]." 20:00:00");
			
			

		}

	}

	
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;


	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{  


			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}
		}
	
	}
	$fuelburned=0;
	$fuelcost = 0;
	if ($fuel_avg_array['petrol'] != 0)
	{
		$fuelburned = round(($dis/$fuel_avg_array['petrol']),2);
		$fuelcost = round(($dis/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);	
	}
	else if ($fuel_avg_array['diesel'] != 0)
	{
		$fuelburned = round(($dis/$fuel_avg_array['diesel']),2);
		$fuelcost = round(($dis/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

		
	}
	else if ($fuel_avg_array['cng'] != 0)
	{
		$fuelburned = round(($dis/$fuel_avg_array['diesel']),2);
		$fuelcost = round(($dis/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
	}


	$data=array();
	$data['distance'] = round($dis,2);
	$data['fuelburned'] = round($fuelburned,2);
	$data['fuelcost'] = round($fuelcost,2);
	return $data;

}

function get_calibrateFuelReading($connection_track,$vehicle_id,$start_time,$end_time,$dates,$calibrationData){

	// $array = json_decode($calibrationData, true);

	// var_dump(json_decode($calibrationData,true));
	// die;

	// // Output the PHP array
	// print_r($array);
	// die;

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[FuelLevel]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				array_push( $params,$end_time);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[FuelLevel]  from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$start_time);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] ,[FuelLevel] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$end_time);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt] ,[FuelLevel]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	$res = '
	<p style="font-size:15px;font-weight:bold;margin-top:10px;margin-bottom:10px">
			Trips Detail
		</p>
		<table>
	<thead>
		<tr>
		<th scope="col">
			Start Time
		</th>
		<th scope="col">
			End Time
		</th>
		<th scope="col">
			Start Location 
		</th>
		<th scope="col">
			End Location
		</th>
		<th scope="col">
			Drive Time
		</th>
		<th scope="col">
			Idle Time
		</th>
		<th scope="col">
			Stop Time
		</th>
		<th scope="col">
			Distance Travelled
		</th>
		<th scope="col">
			Fuel Consumed
		</th>
		<th scope="col">
			Fuel Filling
		</th>
		</tr>
	</thead>
		<tbody id="data">';

	$res1 = '
		<p style="font-size:15px;font-weight:bold;margin-top:10px;margin-bottom:10px">
			Trips Summary
		</p>
		<table>
		<thead>
			<tr>
			<th scope="col">
				Date
			</th>
			<th scope="col">
				Trips Count
			</th>
			
			</tr>
		</thead>
			<tbody id="data">';


	// $stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	// $yInterpolated=0;
	// if($stmt && sqlsrv_execute($stmt))
	// { 
	// 	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	// 	{
	// 		$xToFind = $row['FuelLevel'];
	// 		try {
	// 			$yInterpolated = interpolateY( json_decode($calibrationData,true), 
	// 			$xToFind);
	// 			// echo "Interpolated y for x = $xToFind: $yInterpolated";
	// 		} catch (Exception $e) {
	// 			echo "Error: " . $e->getMessage();
	// 		}

	// 	}
	// }
	// return "Interpolated y : $yInterpolated";
	$fuel_pervious = 0;
	$fuel_next = 0;
	$fuel_consumed = 0;
	$fuel_fill = 0;
	$source=false;
	$destination = false;
	$start_time = null;
	$start_location = null;
	$end_time = null;
	$end_location = null;
	$distance = 0.0;
	$totaldistance = 0.0;
	$start_lat = 0.0;
	$start_lon = 0.0;
	$end_lat = 0.0;
	$end_lon = 0.0;


	$start_lat1 = 0.0;
	$start_lon1 = 0.0;
	$end_lat1 = 0.0;
	$end_lon1 = 0.0;

	$drive_time=null;
	$driving_duration=0;
	$idle_time=null;
	$idle_duration=0;
	$stop_time=null;
	$stopstart_time=null;
	$stopend_time=null;
	$stop_duration=0;
	$totalstop_duration=0;
	$totalidle_duration=0;
	$totaldriving_duration=0;
	$totalfuelconsumed=0;
	$totalfuelfilled=0;
	$previoustimestamp=null;
	$stop_status = false;
	$mile=array();
	
	
	$trips_count=0;
	$total_trips_count=0;
	$date="";
	$trip_enable=false;


	$stmt = sqlsrv_prepare($connection_track, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{
			
			if (!array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				if($trip_enable){
					if($trips_count>0){
						$res1 .= '<tr><td>'.$date.'</td><td>'. $trips_count.'</td></tr>';	
						$total_trips_count+=$trips_count;
						$mile[$date] = $trips_count;
					}
					$trip_enable=false;
				}
				$date=$row['GpsTime']->format('d/m/Y');
				$mile[$date]=0;
				
				$trips_count=0;
				$trip_enable=true;
			}

			if($row['Ignition']==1){
				if($source==false){
					if($stop_status){
						if($stopstart_time!=null){	
							// var_dump($stopend_time)
							$interval = $stopstart_time->diff($stopend_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$stop_duration+=$diffInSeconds;
							$totalstop_duration+=$stop_duration;
							$stopstart_time = $stopstart_time->format('d/m/Y H:i:s');
							$stopend_time = $stopend_time->format('d/m/Y H:i:s');
							$totalfuelfilled+=$fuel_fill;
							// $res .= "<tr style='background:#ECA9A9'><td>".$stopstart_time."</td><td>". $stopend_time."</td><td>".$end_location."</td><td>".$end_location."</td><td>-</td><td>-</td><td>".seconds2human(round($stop_duration,0))."</td><td>-</td></tr>";
							$res .= '<tr style="background:#ECA9A9"><td>'.$stopstart_time.'</td><td>'. $stopend_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat.','.$end_lon.'" target="_blank">'.getGeocodedLocation($end_lat,$end_lon).'</a></td><td>-</td><td>-</td><td>'.seconds2human(round($stop_duration,0)).'</td><td>-</td><td>0 ltr</td><td>'.round($fuel_fill,2).' ltr</td></tr>';
							$trips_count+=1;
						}
						$start_time = null;
						$start_location = null;
						$end_time = null;
						$end_location = null;
						$stopstart_time=null;
						$stopend_time=null;
						$distance = 0.0;
						$start_lat = 0.0;
						$start_lon = 0.0;
						$end_lat = 0.0;
						$end_lon = 0.0;
						// $fuel_pervious = 0;
						// $fuel_next = 0;

						$start_lat1 = 0.0;
						$start_lon1 = 0.0;
						$end_lat1 = 0.0;
						$end_lon1= 0.0;
						$drive_time=null;
						// $source=false;
						// $destination = false;
						$driving_duration=0;
						$idle_time=null;
						$idle_duration=0;
						$stop_time=null;
						$stop_duration=0;
						$stop_status = false;	
						// $fuel_pervious = 0;
						// $fuel_next = 0;
						$fuel_consumed = 0;
						$fuel_fill=0;
					}
					$source=true;
					$start_time = $row['GpsTime']->format('d/m/Y H:i:s');
					$start_location = getGeocodedLocation($row['Y'],$row['X']);
					$start_lat = $row['Y'];
					$start_lon = $row['X'];

					$start_lat1 = $row['Y'];
					$start_lon1 = $row['X'];


					$stop_status = false;
					$previoustimestamp=$row['GpsTime'];
					$fuellevel=$row['FuelLevel'];
					// Fuel consumed

					
				
					if($fuel_pervious==0){
						if($fuellevel!=null){
							$fuel_pervious = interpolateY( json_decode($calibrationData,true),$fuellevel);
							// if($fuel_pervious==58.43137254902){
							// 	echo $fuel_next."_";
							// 	echo $fuel_pervious."_";
							// 	echo $diff_fuel."_";
							// 	echo $row['GpsTime']->format('d/m/Y H:i:s');
							// 	die;
							// }
						}
					}
					else{
						if($fuellevel!=null){
							$fuel_next = interpolateY( json_decode($calibrationData,true),$fuellevel);
							$diff_fuel= $fuel_next - $fuel_pervious;
							// if($fuel_next==58.43137254902){
							// 	echo $fuel_next."_";
							// 	echo $fuel_pervious."_";
							// 	echo $diff_fuel."_";
							// 	echo $row['GpsTime']->format('d/m/Y H:i:s');
							// 	die;
							// }
							if($diff_fuel<0){
								$diff_fuel = $diff_fuel * -1;
								$fuel_consumed  += $diff_fuel;
								$fuel_pervious = $fuel_next;
							}
							else if($diff_fuel>=2){
								$fuel_fill  += $diff_fuel;
								$fuel_pervious = $fuel_next;
							}
							$fuel_pervious = $fuel_next;
						}
						
					}


					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
						}
						
					}

				}
				else{
					$fuellevel=$row['FuelLevel'];
					if($fuel_pervious==0){
						if($fuellevel!=null){
							$fuel_pervious = interpolateY(json_decode($calibrationData,true),$fuellevel);

							// if($fuel_pervious==58.43137254902){
							// 	echo $fuel_next."_";
							// 	echo $fuel_pervious."_";
							// 	echo $diff_fuel."_";
							// 	echo $row['GpsTime']->format('d/m/Y H:i:s');
							// 	die;
							// }
						}
						
					}
					else{
						if($fuellevel!=null){

							


							$fuel_next = interpolateY(json_decode($calibrationData,true),$fuellevel);
							

							$diff_fuel= $fuel_next - $fuel_pervious;
							// 58.43137254902
							// if($fuel_next==58.43137254902){
							// 	echo $fuel_next."_";
							// 	echo $fuel_pervious."_";
							// 	echo $diff_fuel."_";
							// 	echo $row['GpsTime']->format('d/m/Y H:i:s');
							// 	die;
							// }

							
							if($diff_fuel<0){
								$diff_fuel = $diff_fuel * -1;
								$fuel_consumed  += $diff_fuel;
								$fuel_pervious = $fuel_next;
							}
							else if($diff_fuel>=2){
								$fuel_fill  += $diff_fuel;
								$fuel_pervious = $fuel_next;
							}
						}
						// $fuel_pervious = $fuel_next;
					}


					if($row['Speed']>5){
						
						if($previoustimestamp!=null){	
										
							$interval = $row['GpsTime']->diff($previoustimestamp);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$driving_duration+=$diffInSeconds;
							$drive_time = $row['GpsTime'];
						}
						
					}
					else{

						if($idle_time==null){
							$idle_time = $row['GpsTime'];
						}
						else{
							$interval = $row['GpsTime']->diff($idle_time);
							$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
							$idle_duration+=$diffInSeconds;
							$idle_time = $row['GpsTime'];
						}

					}
					$previoustimestamp=$row['GpsTime'];
					if($row['Speed']>0){
					
						$end_lat = $row['Y'];
						$end_lon = $row['X'];
						$distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						
						$start_lat = $end_lat;
						$start_lon = $end_lon;
					}
				}
			}
			else{
				$fuellevel=$row['FuelLevel'];

				
				
				if($fuel_pervious==0){
					if($fuellevel!=null){
						$fuel_pervious = interpolateY( json_decode($calibrationData,true),$fuellevel);
					}
				
					// die;
				}
				else{
					if($fuellevel!=null){

						
						$fuel_next = interpolateY( json_decode($calibrationData,true),$fuellevel);
						$diff_fuel= $fuel_next - $fuel_pervious;
						if($diff_fuel<0){
							$diff_fuel = $diff_fuel * -1;
							$fuel_consumed  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						else if($diff_fuel>=2){
							$fuel_fill  += $diff_fuel;
							$fuel_pervious = $fuel_next;
						}
						$fuel_pervious = $fuel_next;
					}
					// $fuel_pervious = $fuel_next;
				}


				if($stop_status){
					if($stop_time==null){
						$stop_time = $row['GpsTime'];
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
					else{
						
						
						$stop_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];
					}
				}
				if($source){

					
					if($row['Ignition']==0){
						$source=false;

						// die;

						$end_time = $row['GpsTime']->format('d/m/Y H:i:s');
						$end_location = getGeocodedLocation($row['Y'],$row['X']);
						$end_lat = $row['Y'];
						$end_lon = $row['X'];

						$end_lat1 = $row['Y'];
						$end_lon1 = $row['X'];
						// $distance += getDistance($start_lat,$start_lon,$end_lat, $end_lon);
						$stop_status = true;
						$totaldriving_duration+=$driving_duration;
						$totalidle_duration+=$idle_duration;
						$totalfuelconsumed+=$fuel_consumed;
						$totalfuelfilled+=$fuel_fill;
						$totaldistance+=$distance;
						$stop_time = $row['GpsTime'];	
						$stopstart_time = $row['GpsTime'];
						$stopend_time = $row['GpsTime'];	
						$res .= '<tr><td>'.$start_time.'</td><td>'. $end_time.'</td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$start_lat1.','.$start_lon1.'" target="_blank">'.$start_location.'</a></td><td><a class="link"  href="https://www.google.com/maps/search/?api=1&query='.$end_lat1.','.$end_lon1.'" target="_blank">'.$end_location.'</a></td><td>'.seconds2human(round($driving_duration,0)).'</td><td>'.seconds2human(round($idle_duration,0)).'</td><td>-</td><td>'.round($distance,1).' km</td><td>'.round($fuel_consumed,2).' ltr</td><td>'.round($fuel_fill,2).' ltr</td></tr>';
						$trips_count+=1;
						// $fuel_pervious = 0;
						// $fuel_next = 0;
						$fuel_consumed = 0;
						$fuel_fill=0;
						// $fuel_pervious = 0;


					}
				}
			}
		} 

		if($trip_enable){
			if($trips_count>0){
				$res1 .= '<tr><td>'.$date.'</td><td>'. $trips_count.'</td></tr>';	
				$total_trips_count+=$trips_count;
				$mile[$date] = $trips_count;
			}
			$trip_enable=false;
		}

		$res .= "</tbody></table>";
		$res1 .= "</tbody></table>";
		$data=array();
		$data['res'] = $res;
		$data['res1'] = $res1;
		$data['total distance'] = $totaldistance;
		$data['total stop'] = $totalstop_duration;
		$data['total idle'] = $totalidle_duration;
		$data['total driving'] = $totaldriving_duration;
		$data['total fuel consumed'] = $totalfuelconsumed;
		$data['total fuel filling'] = $totalfuelfilled;
		$data['total trips'] =$total_trips_count;
		$data['total trips date'] =$mile;
		
		return $data;

	}
	// var_dump($data);
	// die;
}

function get_Track_Master_mileages24hrs($connection,$vehicle_id,$start_time,$end_time,$dates)
{

	global $distance,$fuel_prices,$fuel_avg_array;
	$mile =array();
	// $t=tablecheck($connection,$dates);
	// var_dump($t);
	// die;
    // echo "OK";die;

	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[HarshBrake] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[HarshBrake] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
			,[HarshCorner]
			,[SeatBelt],[HarshBrake] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
			,[HarshCorner]
			,[SeatBelt],[HarshBrake]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	
	$lat = -1.0;
	$lon = -1.0;
    $gps="";
    $dis12=0;
	$dis=0;
    // $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    $count=0;


	$stmt = sqlsrv_prepare($connection, $sub_query, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
		while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
		{  
			$gpsDate = $row['GpsTime']->format('d/m/Y');
			$dateOnly = DateTime::createFromFormat('d/m/Y', $gpsDate);
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				$gpsTime = $row['GpsTime']->format('d/m/Y H:i:s');		
				$dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $gpsTime);
				
				if ($dateTime >= $dateOnly->setTime(8, 0, 0) && $dateTime <= $dateOnly->setTime(20, 0, 0) ){
					
					if($row['Speed'] > 0){
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							if ($row['Ignition'] == 1){
								$dis12 += getDistance($lat,$lon,$row['Y'], $row['X']);
								$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							}
	
							$lat = $row['Y'];
							$lon = $row['X'];
						}
					}

				}


				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}				
			}
			else
			{

				$gpsTime = $row['GpsTime']->format('d/m/Y H:i:s');		
				$dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $gpsTime);
				
				if ($dateTime >= $dateOnly->setTime(8, 0, 0) && $dateTime <= $dateOnly->setTime(20, 0, 0) ){
					if($row['Speed'] > 0){
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							if ($row['Ignition'] == 1){
								$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
								$dis12 += getDistance($lat,$lon,$row['Y'], $row['X']);
								$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
							}
							$lat = $row['Y'];
							$lon = $row['X'];
							
						}
					}
				}

				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$dis += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}

			}
		}
	
	}
	$fuelburned12=0;
	$fuelcost12 = 0;
	if ($fuel_avg_array['petrol'] != 0)
	{
		$fuelburned12 = round(($dis12/$fuel_avg_array['petrol']),2);
		$fuelcost12 = round(($dis12/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);	
	}
	else if ($fuel_avg_array['diesel'] != 0)
	{
		$fuelburned12 = round(($dis12/$fuel_avg_array['diesel']),2);
		$fuelcost12 = round(($dis12/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

		
	}
	else if ($fuel_avg_array['cng'] != 0)
	{
		$fuelburned12 = round(($dis12/$fuel_avg_array['diesel']),2);
		$fuelcost12 = round(($dis12/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
	}

	$fuelburned24=0;
	$fuelcost24 = 0;
	if ($fuel_avg_array['petrol'] != 0)
	{
		$fuelburned24 = round(($dis/$fuel_avg_array['petrol']),2);
		$fuelcost24 = round(($dis/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);	
	}
	else if ($fuel_avg_array['diesel'] != 0)
	{
		$fuelburned24 = round(($dis/$fuel_avg_array['diesel']),2);
		$fuelcost24 = round(($dis/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

		
	}
	else if ($fuel_avg_array['cng'] != 0)
	{
		$fuelburned24 = round(($dis/$fuel_avg_array['diesel']),2);
		$fuelcost24 = round(($dis/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
	}


	$data=array();
	$data['distance12'] = round($dis12,2);
	$data['fuelburned12'] = round($fuelburned12,2);
	$data['fuelcost12'] = round($fuelcost12,2);
	$data['distance24'] = round($dis,2);
	$data['fuelburned24'] = round($fuelburned24,2);
	$data['fuelcost24'] = round($fuelcost24,2);


	return $data;

}

function get_Track_Master($connection,$vehicle_id,$start_time,$end_time,$dates)
{
	global $distance,$fuel_prices,$fuel_avg_array;
    $mile =array();
	
	$s = explode(" ",$start_time);

                            
	$e = explode(" ",$end_time);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[HarshBrake] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
				,[HarshCorner]
				,[SeatBelt],[HarshBrake] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
			,[HarshCorner]
			,[SeatBelt],[HarshBrake] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshAccel]
			,[HarshCorner]
			,[SeatBelt],[HarshBrake]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;
   

	

    $stmt = sqlsrv_query( $connection, $sub_query);  
	
	$distance = 0.0;
	
	$lat = -1.0;
	$lon = -1.0;

	$lat12 = -1.0;
	$lon12 = -1.0;


    $gps="";
    $dis=0;
    
    $count=0;
	$status_hour="";

	$mileags24hrs=0;
	$fuelburned24hrs=0;
	$fuelcost24hrs=0;
	$maxspeed24hr=0;
	$prev_ign24hr = 0;
	$Startignition24hr = 0;
	$Lastignition24hr = 0;
	$speeds24hrs = array();
	$Avgspeeds24hrs = array();
	$last_packet24hrs = '';
	$idling24hrs = 0;
	$Totalidling24hrs = 0;
	$idling_start_time24hrs = '';
	$idling_end_time24hrs = '';
	$mov_duration24= 0;
	$prev_time24 = '';
	$is_driving24 = false;
	$lat = -1.0;
	$lon = -1.0;



	$mileags12hrs=0;
	$fuelburned12hrs=0;
	$fuelcost12hrs=0;
	$maxspeed12hr=0;
	$Startignition12hr = 0;
	$Lastignition12hr = 0;
	$speeds12hrs = array();
	$Avgspeeds12hrs = array();
	$last_packet12hrs = '';
	$idling12hrs = 0;
	$Totalidling12hrs = 0;
	$idling_start_time12hrs = '';
	$idling_end_time12hrs = '';
	$mov_duration12= 0;
	$prev_time12 = '';
	$is_driving12 = false;
	$source12hrs=false;
	$start_ign='';


	$HarshBrake=0;
	$HarshAccel=0;
	$seat=true;
	$check_ign=1;
	$running=0;
	$flat="";
	$data_list=array();
	$seatbelt=0;
	$source24hrs=false;
	while( $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC))  
	{  


		$gpsTime = $row['GpsTime']->format('d/m/Y H:i:s');
		$gpsDate = $row['GpsTime']->format('d/m/Y');

		$data=array();

			

	
		$data['mileags24hrs'] = 0;
		$data['fuelburned24hrs'] = 0;
		$data['fuelcost24hrs'] = 0;
		$data['maxspeed24hr'] = 0;
		$data['Startignition24hr'] = '';
		$data['Lastignition24hr'] = '';
		$data['Avgspeeds24hrs'] = 0;
		$data['Totalidling24hrs'] = 0;
		$data['Movduration24hrs'] = 0;
		$data['Engineduration24hrs'] = 0;
		$data['mileags12hrs'] = 0;
		$data['fuelburned12hrs'] = 0;
		$data['fuelcost12hrs'] = 0;
		$data['maxspeed12hr'] = 0;
		$data['Startignition12hr'] = '';
		$data['Lastignition12hr'] = '';
		$data['Avgspeeds12hrs'] =0;
		$data['Totalidling12hrs'] = 0;
		$data['Movduration12hrs'] = 0;
		$data['Engineduration12hrs'] = 0;
		$data['HarshBrake'] = 0;
		$data['HarshAccel'] = 0;
		$data['seatbelt'] = 0;

		$dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $gpsTime);
		$dateOnly = DateTime::createFromFormat('d/m/Y', $gpsDate);

	
		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			if($row['Ignition']==1){
				if($source24hrs==False){

					if($Startignition24hr==0){
						if($row['Ignition']==1 && $row['Speed'] > 0){
							$Startignition24hr = $row['GpsTime']->format('h:i:s A');
							$start_ign=$row['GpsTime'];
							// echo $Startignition24hr." ";
						}
					}
					else{
						if($row['Ignition']==0){
							$Lastignition24hr = $row['GpsTime']->format('h:i:s A');
						}
					}	
					if($row['Speed'] > 0){
						
						$source24hrs=True;
						array_push($speeds24hrs,$row['Speed']);
						$status_hour="24 hour";
						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						
						}
						else{
							if ($row['Ignition'] == 1){
								$distance = getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += $distance;
								$mileags24hrs  += $distance;
								// echo $mileags24hrs." ";
								// echo $lat.','.$lon." ";
								// echo $row['Y'].','.$row['X']." ";
								// die;
								$mov_duration24 += getDatetimeDifference($prev_time24,$row['GpsTime']);
							}

							if (!$is_driving24)
							{
								
								$is_driving24 = true;
							}

							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
						$lat = $row['Y'];
						$lon = $row['X'];
					}		
					
					if ($row['Speed'] > $maxspeed24hr)
					{
						$maxspeed24hr = $row['Speed'];
						
					}


					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}


					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					
					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}


				}
				else{
					if($Startignition24hr==0){
						if($row['Ignition']==1 && $row['Speed'] > 0){
							$Startignition24hr = $row['GpsTime']->format('h:i:s A');
							$start_ign=$row['GpsTime'];
							// echo $Startignition24hr." ";
						}
					}
					else{
						if($row['Ignition']==0){
							$Lastignition24hr = $row['GpsTime']->format('h:i:s A');
						}
					}	
					if($row['Speed'] > 0){
						
						$source24hrs=True;
						array_push($speeds24hrs,$row['Speed']);
						$status_hour="24 hour";
						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						
						}
						else{
							if ($row['Ignition'] == 1){
								$distance = getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += $distance;
								$mileags24hrs  += $distance;
								// echo $mileags24hrs." ";
								// echo $lat.','.$lon." ";
								// echo $row['Y'].','.$row['X']." ";
								// die;
								$mov_duration24 += getDatetimeDifference($prev_time24,$row['GpsTime']);
							}

							if (!$is_driving24)
							{
								
								$is_driving24 = true;
							}

							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
						$lat = $row['Y'];
						$lon = $row['X'];
					}		
					
					if ($row['Speed'] > $maxspeed24hr)
					{
						$maxspeed24hr = $row['Speed'];
						
					}


					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}


					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					
					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}
				}
			}
			else if($row['Ignition']==0){
				if($source24hrs){

					
					$source24hrs=False;
					if($Startignition24hr==0){
						if($row['Ignition']==1 && $row['Speed'] > 0){
							$Startignition24hr = $row['GpsTime']->format('h:i:s A');
							$start_ign=$row['GpsTime'];
							// echo $Startignition24hr." ";
						}
					}
					else{
						if($row['Ignition']==0){
							$Lastignition24hr = $row['GpsTime']->format('h:i:s A');
						}
					}	
					if($row['Speed'] > 0){
						array_push($speeds24hrs,$row['Speed']);
						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}
						if ($lat < 0.0 && $lon < 0.0) //first packet
						{
							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							
							if (!$is_driving24)
							{
								
								$is_driving24 = true;
							}

							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
					}

					
					if ($row['Speed'] > $maxspeed24hr)
					{
						$maxspeed24hr = $row['Speed'];
						
					}

					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}




					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}

					

					if(count($speeds24hrs)<=0)
					{
						$Avgspeeds24hrs=0;
					}
					
					else
					{
						$Avgspeeds24hrs = round(array_sum($speeds24hrs)/count($speeds24hrs),2);
					}

					if ($fuel_avg_array['petrol'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['petrol']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);	
					}
					else if ($fuel_avg_array['diesel'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

						
					}
					else if ($fuel_avg_array['cng'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
					}

					$gpsTime = $start_ign->format('d/m/Y H:i:s');		
					$dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $gpsTime);


					if ($dateTime >= $dateOnly->setTime(8, 0, 0) && $dateTime <= $dateOnly->setTime(20, 0, 0) ){
						$status_hour="";
						$data['mileags24hrs'] = round($mileags24hrs,2);
						$data['fuelburned24hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost24hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed24hr'] = $maxspeed24hr;
						$data['Startignition24hr'] = $Startignition24hr;
						$data['Lastignition24hr'] = $Lastignition24hr;
						$data['Avgspeeds24hrs'] = $Avgspeeds24hrs;
						$data['Totalidling24hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration24hrs'] = seconds2human($mov_duration24);
						$data['Engineduration24hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['mileags12hrs'] = round($mileags24hrs,2);
						$data['fuelburned12hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost12hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed12hr'] = $maxspeed24hr;
						$data['Startignition12hr'] = $Startignition24hr;
						$data['Lastignition12hr'] = $Lastignition24hr;
						$data['Avgspeeds12hrs'] = $Avgspeeds24hrs;
						$data['Totalidling12hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration12hrs'] = seconds2human($mov_duration24);
						$data['Engineduration12hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['HarshBrake'] = $HarshBrake;
						$data['HarshAccel'] = $HarshAccel;
						$data['seatbelt'] = $seatbelt;
						array_push($data_list,$data);
					}
					else{

						$status_hour="";
						$data['mileags24hrs'] = round($mileags24hrs,2);
						$data['fuelburned24hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost24hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed24hr'] = $maxspeed24hr;
						$data['Startignition24hr'] = $Startignition24hr;
						$data['Lastignition24hr'] = $Lastignition24hr;
						$data['Avgspeeds24hrs'] = $Avgspeeds24hrs;
						$data['Totalidling24hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration24hrs'] = seconds2human($mov_duration24);
						$data['Engineduration24hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['mileags12hrs'] = 0;
						$data['fuelburned12hrs'] = 0;
						$data['fuelcost12hrs'] = 0;
						$data['maxspeed12hr'] = 0;
						$data['Startignition12hr'] = 0;
						$data['Lastignition12hr'] = 0;
						$data['Avgspeeds12hrs'] = 0;
						$data['Totalidling12hrs'] = 0;
						$data['Movduration12hrs'] = 0;
						$data['Engineduration12hrs'] = 0;
	
	
						$data['HarshBrake'] = $HarshBrake;
						$data['HarshAccel'] = $HarshAccel;
						$data['seatbelt'] = $seatbelt;
						array_push($data_list,$data);
					}


				
					// echo $mileags24hrs;
					// die;
					


					$mileags24hrs=0;
					$fuelburned24hrs=0;
					$fuelcost24hrs=0;
					$maxspeed24hr=0;
					$Startignition24hr = 0;
					$Lastignition24hr = 0;
					$speeds24hrs = array();
					$Avgspeeds24hrs = array();
					$last_packet24hrs = '';
					$idling24hrs = 0;
					$Totalidling24hrs = 0;
					$idling_start_time24hrs = '';
					$idling_end_time24hrs = '';
					$mov_duration24= 0;
					$prev_time24 = '';
					$is_driving24 = false;
					$source24hrs=false;
					$HarshBrake=0;
					$HarshAccel=0;
					$$seatbelt=0;
					$seat=true;
					$check_ign=1;
					$running=0;
					
					
					$flat="";
					// $lat = -1.0;
					// $lon = -1.0;
				}



			}

		}
		else
		{

			if($row['Ignition']==1){
				if($source24hrs==False){
					if($row['Speed'] > 0){
						$status_hour="24 hour";
						$source24hrs=TRUE;
						array_push($speeds24hrs,$row['Speed']);
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}



						if ($lat < 0.0 && $lon < 0.0) //first packet
						{

							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];

						}
						else{
							if ($row['Ignition'] == 1){
								$distance = getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += $distance;
								$mileags24hrs  += $distance;
								// echo 'abc: '.$mileags24hrs;
								// die;
								$mov_duration24 += getDatetimeDifference($prev_time24,$row['GpsTime']);
							}

							if (!$is_driving24)
							{
								$is_driving24 = true;
							}
							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
							
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
						$lat = $row['Y'];
						$lon = $row['X'];

					}		
					

					if($row['Ignition']==1 && $row['Speed'] > 0 ){
						$Startignition24hr = $row['GpsTime']->format('h:i:s A');
						$start_ign=$row['GpsTime'];
						// echo $Startignition24hr." ";
					}
					// $prev_time24 = $row['GpsTime'];
					$maxspeed24hr = $row['Speed'];


					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}




					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}





				}else{
					if($row['Speed'] > 0){
						$status_hour="24 hour";
						$source24hrs=TRUE;
						array_push($speeds24hrs,$row['Speed']);
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}



						if ($lat < 0.0 && $lon < 0.0) //first packet
						{

							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];

						}
						else{
							if ($row['Ignition'] == 1){
								$distance = getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += $distance;
								$mileags24hrs  += $distance;
								// echo 'abc: '.$mileags24hrs;
								// die;
								$mov_duration24 += getDatetimeDifference($prev_time24,$row['GpsTime']);
							}

							if (!$is_driving24)
							{
								$is_driving24 = true;
							}
							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
							
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
						$lat = $row['Y'];
						$lon = $row['X'];

					}		
					

					if($row['Ignition']==1 && $row['Speed'] > 0 ){
						$Startignition24hr = $row['GpsTime']->format('h:i:s A');
						$start_ign=$row['GpsTime'];
						// echo $Startignition24hr." ";
					}
					// $prev_time24 = $row['GpsTime'];
					$maxspeed24hr = $row['Speed'];


					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}




					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}
				}
			}
			else if($row['Ignition']==0){

				if($source24hrs){
					$source24hrs=FALSE;

					if($row['Speed'] > 0){
						$source24hrs=TRUE;
						array_push($speeds24hrs,$row['Speed']);
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


						if($prev_time24==""){
							$prev_time24 = $row['GpsTime'];
						}



						if ($lat < 0.0 && $lon < 0.0) //first packet
						{

							$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
							$lat = $row['Y'];
							$lon = $row['X'];
						}
						else{
							if ($row['Ignition'] == 1){
								$distance = getDistance($lat,$lon,$row['Y'], $row['X']);
								$mile[$row['GpsTime']->format('d/m/Y')] += $distance;
								$mileags24hrs  += $distance;
								$mov_duration24 += getDatetimeDifference($prev_time24,$row['GpsTime']);
							}

							if (!$is_driving24)
							{
								$is_driving24 = true;
							}
							$lat = $row['Y'];
							$lon = $row['X'];
							$prev_time24 = $row['GpsTime'];
							
						}
					}
					else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
						if ($is_driving24)
						{
							$is_driving24 = false;
							$prev_time24 = '';			
						}
					}		
					

					if($row['Ignition']==1){
						$Startignition24hr = $row['GpsTime']->format('h:i:s A');
						$start_ign=$row['GpsTime'];
						// echo $Startignition24hr." ";
					}
					// $prev_time24 = $row['GpsTime'];
					$maxspeed24hr = $row['Speed'];


					if ($row['Ignition'] == 1 ) // ign On
					{

						if ($row['Speed'] == 0 && $idling24hrs == 0)  //idling start
						{
							
							$idling24hrs = 1;
							$idling_start_time24hrs = $row['GpsTime'];
						
						}
						else if ($row['Speed'] > 0 && $idling24hrs == 1) // idling end
						{
							$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
							$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
							if ($idle_dur > 30)
							{
								$Totalidling24hrs += $idle_dur;
							}


							$idle_dur = 0;
							$idling24hrs = 0;
							$idling_start_time24hrs = '';
							$idling_end_time24hrs = '';
					
						}

						$last_packet24hrs = $row;
					
					}
					else if ($row['Ignition'] == 0 && $idling24hrs == 1) //idling end
					{
						$idling_end_time24hrs = $last_packet24hrs['GpsTime'];
						$idle_dur = getDatetimeDifference($idling_start_time24hrs,$last_packet24hrs['GpsTime']);
						if ($idle_dur > 30)
						{
							$Totalidling24hrs += $idle_dur;
							
						}
						$idle_dur = 0;
						$idling24hrs = 0;
						$idling_start_time24hrs = '';
						$idling_end_time24hrs = '';

					}  


					// Seatbelt

					if($row['Ignition']==1 && $row['Speed']>0){
						$flat="running";
						$running=1;
					}
					else if($row['Ignition']==0 && $row['Speed']==0){
						$flat="stop";
						$running=0;
						if($seat==false){
							if($row['Ignition']==0){
								$seatbelt+=1;
								$check_ign=1;
								$seat=true;
							}
						}
					}




					if($row['SeatBelt']=="0" && $row['Speed']>0){
						if($running==1){
							if($check_ign==1){
								$seatbelt = 1;
								$seat=false;
								$check_ign=0;	
							}
						}
					}
					else if($row['SeatBelt']=="1"){
						if($check_ign==0){
							$seat=true;
							$seatbelt=$seatbelt+1;
							$running=0;
							$check_ign=1;
						}
					}

					if($row['HarshBrake']!=null){
						$HarshBrake+=1;
		
					}
					else if($row['HarshAccel']!=null){		
						$HarshAccel+=1;
					}


					if(count($speeds24hrs)<=0)
					{
						$Avgspeeds24hrs=0;
					}
					
					else
					{
						$Avgspeeds24hrs = round(array_sum($speeds24hrs)/count($speeds24hrs),2);
					}

					if ($fuel_avg_array['petrol'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['petrol']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);	
					}
					else if ($fuel_avg_array['diesel'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

						
					}
					else if ($fuel_avg_array['cng'] != 0)
					{
						$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
						$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
					}


					// echo $mileags24hrs;
					// die;

					$gpsTime = $start_ign->format('d/m/Y H:i:s');		
					$dateTime = DateTime::createFromFormat('d/m/Y H:i:s', $gpsTime);

					if ($dateTime >= $dateOnly->setTime(8, 0, 0) && $dateTime <= $dateOnly->setTime(20, 0, 0) ){
						$status_hour="";
						$data['mileags24hrs'] = round($mileags24hrs,2);
						$data['fuelburned24hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost24hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed24hr'] = $maxspeed24hr;
						$data['Startignition24hr'] = $Startignition24hr;
						$data['Lastignition24hr'] = $Lastignition24hr;
						$data['Avgspeeds24hrs'] = $Avgspeeds24hrs;
						$data['Totalidling24hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration24hrs'] = seconds2human($mov_duration24);
						$data['Engineduration24hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['mileags12hrs'] = round($mileags24hrs,2);
						$data['fuelburned12hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost12hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed12hr'] = $maxspeed24hr;
						$data['Startignition12hr'] = $Startignition24hr;
						$data['Lastignition12hr'] = $Lastignition24hr;
						$data['Avgspeeds12hrs'] = $Avgspeeds24hrs;
						$data['Totalidling12hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration12hrs'] = seconds2human($mov_duration24);
						$data['Engineduration12hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['HarshBrake'] = $HarshBrake;
						$data['HarshAccel'] = $HarshAccel;
						$data['seatbelt'] = $seatbelt;
						array_push($data_list,$data);
					}
					else{

						$status_hour="";
						$data['mileags24hrs'] = round($mileags24hrs,2);
						$data['fuelburned24hrs'] = round($fuelburned24hrs,2);
						$data['fuelcost24hrs'] = round($fuelcost24hrs,2);
						$data['maxspeed24hr'] = $maxspeed24hr;
						$data['Startignition24hr'] = $Startignition24hr;
						$data['Lastignition24hr'] = $Lastignition24hr;
						$data['Avgspeeds24hrs'] = $Avgspeeds24hrs;
						$data['Totalidling24hrs'] = seconds2human($Totalidling24hrs);
						$data['Movduration24hrs'] = seconds2human($mov_duration24);
						$data['Engineduration24hrs'] = seconds2human($Totalidling24hrs+$mov_duration24);
	
						$data['mileags12hrs'] = 0;
						$data['fuelburned12hrs'] = 0;
						$data['fuelcost12hrs'] = 0;
						$data['maxspeed12hr'] = 0;
						$data['Startignition12hr'] = 0;
						$data['Lastignition12hr'] = 0;
						$data['Avgspeeds12hrs'] = 0;
						$data['Totalidling12hrs'] = 0;
						$data['Movduration12hrs'] = 0;
						$data['Engineduration12hrs'] = 0;
	
	
						$data['HarshBrake'] = $HarshBrake;
						$data['HarshAccel'] = $HarshAccel;
						$data['seatbelt'] = $seatbelt;
						array_push($data_list,$data);
					}

					
					$mileags24hrs=0;
					$fuelburned24hrs=0;
					$fuelcost24hrs=0;
					$maxspeed24hr=0;
					$Startignition24hr = 0;
					$Lastignition24hr = 0;
					$speeds24hrs = array();
					$Avgspeeds24hrs = array();
					$last_packet24hrs = '';
					$idling24hrs = 0;
					$Totalidling24hrs = 0;
					$idling_start_time24hrs = '';
					$idling_end_time24hrs = '';
					$mov_duration24= 0;
					$prev_time24 = '';
					$is_driving24 = false;
					$source24hrs=false;
					$HarshBrake=0;
					$HarshAccel=0;
					$seatbelt=0;
					$seat=true;
					$check_ign=1;
					
					$running=0;
					$flat="";
					// $lat = -1.0;
					// $lon = -1.0;



				}
			}
		}


		

			
		
		


		// if ($fuel_avg_array['petrol'] != 0)
		// {
		// 	$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['petrol']),2);
		// 	$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);

		// 	$fuelburned12hrs = round(($mileags12hrs/$fuel_avg_array['petrol']),2);
		// 	$fuelcost12hrs = round(($mileags12hrs/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2);
		// }
		// else if ($fuel_avg_array['diesel'] != 0)
		// {
		// 	$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
		// 	$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);

		// 	$fuelburned12hrs = round(($mileags12hrs/$fuel_avg_array['diesel']),2);
		// 	$fuelcost12hrs = round(($mileags12hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
		// }
		// else if ($fuel_avg_array['cng'] != 0)
		// {
		// 	$fuelburned24hrs = round(($mileags24hrs/$fuel_avg_array['diesel']),2);
		// 	$fuelcost24hrs = round(($mileags24hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);


		// 	$fuelburned12hrs = round(($mileags12hrs/$fuel_avg_array['diesel']),2);
		// 	$fuelcost12hrs = round(($mileags12hrs/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2);
		// }
		

		
		// if($mileags24hrs==0){
		// 	$Startignition24hr = 0;
		// 	$Lastignition24hr = 0;
		// }

		// if(count($speeds24hrs)<=0)
		// {
		// 	$Avgspeeds24hrs=0;
		// }
		
		// else
		// {
		// 	$Avgspeeds24hrs = round(array_sum($speeds24hrs)/count($speeds24hrs),2);
		// }
	}
		

	// var_dump($data_list);
	// die;
	
	return $data_list;
	
}



function getOverspeedingReport($connection,$objectid,$st,$et,$speedlimit,$vehicle_id,$dates)
{
    // $mileages =array();
    // echo "OK";die;

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


    $table = "";
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    //         LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    //         where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 AND MD.Value = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  

    if ( $stmt )  
    {  
		$lat = -1.0;
        $lon = -1.0;
        $overspeed = false;
        $trips = array();
        $overspeeding_trip = array();
		$duration = 0;
		$os_count=0;
		$max_speed = 0;
		$starttime="";
		$endtime="";
		$startlat = -1;
		$startlon = -1;
		$endlat = -1;
		$endlon = -1;
		$duration = 0;
		$os_count=0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
            if ($row['Speed'] >= $speedlimit && !$overspeed) //overspeed start
                {
                    $overspeed = true;
                    $overspeeding_trip = array();
					
					$max_speed = $row['Speed'];
					$starttime=$row['GpsTime'];
					$endtime=$row['GpsTime'];

					$startlat = $row['Y'];
					$startlon = $row['X'];
					$endlat =  $row['Y'];
					$endlon = $row['X'];


                    // array_push($overspeeding_trip  , $row);
                    //print_r($row);
                    //echo"<br>";
                }
            else if($row['Speed'] < $speedlimit && $overspeed) // overspeed end
                {
                    // echo "Overspeed Trip<br>";
                    // var_dump($overspeeding_trip);

					$dur = getDatetimeDifference($starttime , $endtime);
					$table .= '<tr><td>'.$starttime->format('d/m/Y H:i:s A').'</td><td>'.$endtime->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($startlat,$startlon).'</td><td>'.getGeocodedLocation($endlat,$endlon).'</td><td>'.seconds2human($dur).'</td><td>'.$max_speed.' km/hr</td></tr><br>';
					$duration += $dur;
					$os_count+=1;

					$max_speed = 0;
					$starttime="";
					$endtime="";
					$startlat = -1;
					$startlon = -1;
					$endlat = -1;
					$endlon = -1;



                    // array_push($trips,$overspeeding_trip);
                    // echo "<br>";
                    $overspeed = false;
                }
            else if($row['Speed'] > $speedlimit && $overspeed)
                {
					if($row['Speed']>$max_speed){
						$max_speed = $row['Speed'];
					}
					$endlat =  $row['Y'];
					$endlon = $row['X'];
					$endtime=$row['GpsTime'];
                    // array_push($overspeeding_trip  , $row);

                }  
        } 
        // echo sizeof($trips);
        // if (sizeof($trips) == 0)
        // {
        // 	return "";
        // }
        // $duration = 0;
		// $os_count=0;
        // for($x = 0; $x < sizeof($trips); $x++) 
	    //   {
	    //     $arr = $trips[$x];
	    //     $max_speed = 0;
	    //     // echo $arr[0]['GpsTime']->format('d/m/Y H:i:s A')." ".$arr[sizeof($arr)-1]['GpsTime']->format('d/m/Y H:i:s A')." ".getDatetimeDifference($arr[0]['GpsTime'] , $arr[sizeof($arr)-1]['GpsTime'])."<br>";
	    // 		for($y = 0; $y < sizeof($arr); $y++)
	    // 		{
	    // 			if ($arr[$y]['Speed'] > $max_speed)
	    // 				$max_speed = $arr[$y]['Speed'];
	    // 		} 
	    //     // echo "MaxSpeed ".$max_speed."<br>";
	    // 	$dur = getDatetimeDifference($arr[0]['GpsTime'] , $arr[sizeof($arr)-1]['GpsTime']);
	    //     $table .= '<tr><td>'.$arr[0]['GpsTime']->format('d/m/Y H:i:s A').'</td><td>'.$arr[sizeof($arr)-1]['GpsTime']->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($arr[0]['Y'],$arr[0]['X']).'</td><td>'.getGeocodedLocation($arr[sizeof($arr)-1]['Y'],$arr[sizeof($arr)-1]['X']).'</td><td>'.seconds2human($dur).'</td><td>'.$max_speed.' km/hr</td></tr><br>';
	    //     $duration += $dur;
		// 	$os_count+=1;

	    //     }
		if ($table!=""){
			return $table.'<tr>
				<td colspan="6"></td>
			</tr>
			
			<tr>
			
				<td colspan="2" class="Total">'.seconds2human($duration).'</td>
				<td colspan="2" class="Total">Total Overspeed: '.$os_count.'</td>
				<td colspan="2"></td>
			</tr>';
		}
		else{
			return "";
		}
	   

        // return $mileages;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
 }

 function getEventsReport($connection, $objectid, $st, $et) {
	global $ignition,$battery,$overspeed;
   // $detail =array();
   $response = '<table>
        <thead>
          <tr>
          <th scope="col">
          Date
        </th>
        <th scope="col">
          Alert Name
        </th>
        <th scope="col">
          Location Name
        </th>
        <th scope="col">
          View
        </th>
          </tr>
        </thead>
          <tbody id="data">';
    // echo "OK";die;
    $tsql = " Select [EventLogId]
		,[VehicleId]
		,[ObjectId]
		,[Name]
		,[Value]
		,[GpsTime]
		,[Speed]
		,[Altitude]
		,[X]
		,[Y]
		,[Angle]
		,[Satelites]
		,[ServerTime] From [Tracking].[dbo].[EventLog]
		WHERE ObjectId = ".$objectid."  AND GpsTime >= '".$st."' AND GpsTime <= '".$et."' order by GpsTime Asc ";  
  
    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
    {  
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	if (stristr($row['Name'],"Ignition") > NULL)
        	{
        		$ignition += 1;
        		$response .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$row['Name'].'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a></td></tr>';
        	}
        	else if (stristr($row['Name'],"FMB Battery") != NULL)
        	{
        		$battery += 1;
        		$response .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$row['Name'].'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a></td></tr>';
        	}
            // $response .= "<tr><td>".$row['GpsTime']->format('d/m/Y H:i A')."</td><td>".$row['Name']."</td><td>".getGeocodedLocation($row['Y'],$row['X'])."</td><td>"."<a href='https://www.google.com/maps/search/?api=1&query=".$row['Y'].",".$row['X']."' target='blank'><img src='https://www.pngkey.com/png/full/852-8521906_google-maps-icon-png-point-de-google-maps.png' width='20px'></a></td></tr>";
            
        }  
        $response.= "</tbody></table>";
          // echo $response;
          return $response;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}

function get_stopover_report($connection,$objectid, $st, $et,$vehicle_id,$dates)
{

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}



    $res = '<table>
                <thead>
                    <tr>
                        <th scope="col">
                            Start Date 
                        </th>
                        <th scope="col">
                               End Date      
                        </th>
                        <th scope="col">
                            Location 
                        </th>
                        <th scope="col">
                            Duration
                        </th>
                        <th scope="col">
                            View
                        </th>
                    </tr>
                 </thead>
          <tbody id="data">';
        //<!--<br/><span class="span">hh:mm:ss</span>-->
        //SQL query to fetch data 
		// $tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
    	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
    	// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.VisibleSatelites <> 0 AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";
        $stmt = sqlsrv_query($connection, $sub_query); 

        $stopovers=array();
        $startdate="";
        $enddate="";
        $tempdate="";
        $flag='';
        $duration=0.0;
        $stopover=0;
        $isfirstrecord=true;
        $latitude=-1;
        $longitude=-1;
        $location='';
        $isFirstStopOver=true;
        $wasIgnitionOn=true;
        /*These are totals for each object(car) for all dates */
        $total_duration=0.0; $total_stopovers=0;
		$record_exists=false;
        while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC)){
			$record_exists=true;

			if ($startdate == "" and $enddate ==""){
				$startdate=$row['GpsTime']->format('d/m/Y h:i:sa');
				$enddate=$row['GpsTime']->format('d/m/Y h:i:sa');
				$tempdate=$row['GpsTime']->format('d/m/Y h:i:sa');
			}

            if(!array_key_exists($row['GpsTime']->format('d/m/Y'),$stopovers))
            {
                $stopovers[$row['GpsTime']->format('d/m/Y')]=0.0;
                
                if($isfirstrecord)
                {
                    $isfirstrecord=false;
                }
                else
                {
                    $total_duration+=$duration;
                    $total_stopovers+=$stopover;
                    /**Adding duration for the last stop packet for a date */
                    if(!$wasIgnitionOn)
                    {
                        $interval = $row['GpsTime']->diff($tempdate);
                        $diffInSeconds = DateIntervalToMinutes($interval) * 60;  
                        $duration+=$diffInSeconds;
                    }
                    /*************************************************/
					if ($startdate!=null and $enddate!=null){

						
						// var_dump($enddate);
						// die;
						$res.='<tr><td>'.$startdate.
								'</td><td>'.$enddate.
								'</td><td>'.$location.
								'</td><td>'.seconds2human(($duration)).
								'</td><td>'.'<a href="https://www.google.com/maps/search/?api=1&query='.$latitude.','.$longitude.'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a>'.'</td></tr>';
						$stopover=0; $duration=0.0;
						$longitude=-1; $latitude=-1;
						$wasIgnitionOn=true;
						$startdate="";
						$enddate="";
						$isFirstStopOver=true;
					}
                }
            }
            if($flag=='stop')
            {
				
                if($isFirstStopOver)
                {
                    $isFirstStopOver=false;
                    $startdate=$tempdate->format('d/m/Y h:i:sa');

                }
                $interval = $row['GpsTime']->diff($tempdate);
                $diffInSeconds = DateIntervalToMinutes($interval) * 60;  
                $duration+=$diffInSeconds;
            }
            $tempdate=$row['GpsTime'];
            if($row['Ignition']==0 && $row['Speed']==0)
            {
                $flag='stop';
                if($wasIgnitionOn)
                {
					$stopover+=1;
                    $enddate=$row['GpsTime']->format('d/m/Y h:i:sa');
                    $latitude=$row['Y']; $longitude=$row['X'];
                    $location=getGeocodedLocation($latitude,$longitude);
                    $wasIgnitionOn=false;

                }
            }
            if($row['Ignition']==1)
            {
                $flag='idle/driving';
                $wasIgnitionOn=true;
            }

        } #while loop end

		/*This will check if any record exists for the given object id*/
		if($record_exists)
		{
			/**LAST DATE RECORD */
			$total_duration+=$duration;
			$total_stopovers+=$stopover;
		 	$res.='<tr><td>'.$startdate.
			   '</td><td>'.$enddate.
			   '</td><td>'.$location.
			   '</td><td>'.seconds2human(($duration)).
			   '</td><td>'.'<a href="https://www.google.com/maps/search/?api=1&query='.$latitude.','.$longitude.'" target=""><img src="./assets/images/googleMaps.png" width="40px"/></a>'.'</td></tr>';
	   		/********************* */
		}
      				  


        $res.="</tbody></table>";

        $result=['report'=>$res,'total_duration'=>$total_duration,'total_stop'=>$total_stopovers];
        return $result;

}

function get_movement_track($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance;

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


    $mileages =array();
	$mile=array();
	
    // echo "OK";die;
//     $tsql = "SELECT * FROM [tavl].[Message] AS M WITH (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
// where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.VisibleSatelites <> 0 AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
        $res = '<table>
          <thead>
            <tr>
              <th scope="col">
                Start Date <br/><span class="span">dd/mm/yy</span>
              </th>
              <th scope="col">
                Ignition
              </th>
              <th scope="col">
                Speed <br/> <span class="span">Km/Hr</span>
              </th>
              <th scope="col">
                Status
              </th>
              <th scope="col">
                Location
              </th>
              <th scope="col">
                Latitude
              </th>
              <th scope="col">
                Longitude
              </th>
              <th scope="col">
                Distance <br/><span class="span">km</span>
              </th>
            </tr>
          </thead>
          <tbody id="data">';
    if ( $stmt )  
    {  
        $distance = 0.0;
        $lat = -1.0;
        $lon = -1.0;
		$TempRecord="";
		$WasPreviouslyOn=false;
		$OnCheck=0;
		$IsFirstRecord=true;
		$data=array();
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
            $status="";
            $ignition = "";
            if ($row['Ignition'] == 1 && $row['Speed'] == 0)
            {
                $status = "Idle";
                $ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
				
            }
            else if ($row['Ignition'] == 1 && $row['Speed'] > 0)
            {
                $status = "Moving";
                $ignition = "ON";
				$WasPreviouslyOn=true;
				if($TempRecord!="")
				{
					$OnCheck=1;
				}
            }
            else if ($row['Ignition'] == 0)
            {
                $status = "Stop";
                $ignition = "OFF";
				$TempRecord='<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
				if($WasPreviouslyOn)
				{
					#check if previous record as ON
					#If(true) Then the current False record will be written
					$WasPreviouslyOn=false;
				}
				else
				{
					if($IsFirstRecord)
					{
						$IsFirstRecord=false;
					}
					else
					{
						$TempRecord="";
						continue;
					}
					
					
				}
            }

			if($OnCheck==1)
			{
				$res.=$TempRecord;
				$TempRecord="";
				$OnCheck=0;
			}


        
		
		$res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y H:i A').'</td><td>'.$ignition.'</td><td>'.$row['Speed'].'</td><td>'.$status.'</td><td><a class="link" href="https://www.google.com/maps/search/?api=1&query='.$row['Y'].','.$row['X'].'" target="">'.getGeocodedLocation($row['Y'],$row['X']).'</a></td><td>'.$row['Y'].'</td><td>'.$row['X'].'</td><td>'.round($distance,2).'</td></tr>';
       
		
		
		if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){

						$d = getDistance($lat,$lon,$row['Y'], $row['X']);
						$mile[$row['GpsTime']->format('d/m/Y')] += $d;
						$distance += $d;
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$d = getDistance($lat,$lon,$row['Y'], $row['X']);
						$mile[$row['GpsTime']->format('d/m/Y')] += $d;
						$distance += $d;
						
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}
             // $response['VRN'] = $row['Number'];
             // $response['Customer'] = $row['Comment'];
             // $response['Lat'] = $row['Y'];
             // $response['Lon'] = $row['X'];
             // $response['GPS_time'] = $row['GpsTime'];
             // $msg_id = $row['MessageId'];
             // echo "Col1: ".$row[0]."\n";  
             // echo "Col2: ".$row[1]."\n";  
             // echo "Col3: ".$row[2]."<br>\n";  
             // echo "-----------------<br>\n";  
        }  
    //    print_r($distance);
        return $res."</tbody></table>";
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}
function get_consolidated_report($connection,$objectid,$st,$et,$vehicle_id,$dates)
{


	global $avg_speeds,$max_speeds,$distance_total;


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}





    $table_row =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    // /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
        $res = '';
    if ( $stmt )  
    {  
        $distance = 0.0;
        $max_speed = 0;
        $speeds = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
          Date <span class="span">dd/mm/yy</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          First Ignition <span class="span">hh:mm:ss</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Last Ignition <span class="span">hh:mm:ss</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          First Location
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Last Location
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Stop <br />
          Duration <span class="span">hh:mm:ss</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Movement <br />
          Duration <span class="span">dd:hh:mm:ss</span>
        </th>

        <th scope="col" class="border-left bg-primary text-white">
          Avg <br />Speed <span class="span">km/hr</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Max <br />Speed <span class="span">km/hr</span>
        </th>
        <th scope="col" class="border-left bg-primary text-white">
          Distance <span class="span">km</span>
        </th>
          </tr>
        </thead>
          <tbody id="data">';
		  $mile=array();
		  $mile1=array();
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	// if ($date != $row['GpsTime']->format('d/m/Y')) //new packet
        	// {
        	// 	if ($date != '')
        	// 	{
        	// 		$table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,$distance,$max_speed];
        	// 		$stop_dur = 86400 - $mov_duration;
        	// 		$avg_speed = -1;
			// 		if(count($speeds)<=0)
			// 		{
			// 			$avg_speed=0;
			// 		}
					
			// 		else
			// 		{
			// 			$avg_speed = array_sum($speeds)/count($speeds);
			// 		}
					
        	// 		if (!is_nan($avg_speed))
			//         	array_push($avg_speeds,$avg_speed);
			// 		array_push($max_speeds, $max_speed);
			// 		// var_dump($loc1);
			// 		// var_dump($table_row[$date]);
			// 		// var_dump($row);
			// 		if (count($loc1) > 0 && count($loc2) > 0)
        	// 		$res .= '<tr><td>'.$date.'</td><td>'.$ign1.'</td><td>'.$ign2.'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc1[0].','.$loc1[1].'" target="" class="link">'.getGeocodedLocation($loc1[0],$loc1[1]).'</a></td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc2[0].','.$loc2[1].'" target="" class="link">'.getGeocodedLocation($loc2[0],$loc2[1]).'</a></td><td>'.seconds2human($stop_dur).'</td><td>'.seconds2human($mov_duration).'</td><td>'.round($avg_speed,2).'</td><td>'.$max_speed.'</td><td>'.round($distance,2).'</td></tr>';
        	// 		$distance_total += $distance;
        	// 	}
        	// 	$date = $row['GpsTime']->format('d/m/Y');
        	// 	$distance = 0.0;
		    //     $max_speed = 0;
		    //     $speeds = array();
		    //     $ign1 = '';
		    //     $ign2 = '';
		    //     $loc1 = [];
		    //     $loc2 = [];
		    //     $mov_duration = 0;
		    //     $prev_time = '';
		    //     $prev_ign = $row['Ignition'];
		    //     $lat = -1.0;
        	// 	$lon = -1.0;

        	// 	if ($row['Ignition'] == 1)
        	// 	{

        			
        	// 		if ($prev_ign == 0 )
        	// 		{
        				
        	// 			$ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
        	// 			$loc2 = [$row['Y'],$row['X']];
        	// 		}

        	// 		array_push($speeds,$row['Speed']);

        	// 		if ($lat < 0.0 && $lon < 0.0)
			//          {
			//                 $lat = $row['X'];
			//                 $lon = $row['Y'];       
			//          }
			//          else 
			//          {
			// 			$distance += getDistance($lat,$lon,$row['X'], $row['Y']); 
			// 			$lat = $row['X'];
			// 			$lon = $row['Y']; 
			            
			//          }
        	// 		if ($row['Speed'] > $max_speed)
    		// 		{
    		// 			$max_speed = $row['Speed'];
    					
    		// 		}

        	// 		if ($ign1 == '')
    		// 		{
    		// 			$ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
    		// 			$loc1 = [$row['Y'],$row['X']];
    		// 		}
        	// 		else
        	// 		{
        	// 			// $ign2 = $row['GpsTime']->format('Y-m-d');
        	// 			// $loc2 = [$row['Y'],$row['X']];	
        	// 		}
        	// 		if ($prev_time!= '')
        	// 		{
        	// 			$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);

        	// 		}
        	// 	$lat = $row['X'];
        	// 	$lon = $row['Y'];
        	// 	}
        	// 	$prev_ign = $row['Ignition'];
        	// 	$prev_time = $row['GpsTime'];

        	// }
        	// else  // same packet
        	// {
        		

        	// 	if ($row['Ignition'] == 1)
        	// 	{

        	// 		if ($prev_ign == 0 )
        	// 		{
        				
        	// 			$ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
        	// 			$loc2 = [$row['Y'],$row['X']];
        	// 		}

        	// 		array_push($speeds,$row['Speed']);
        	// 		if ($lat < 0.0 && $lon < 0.0)
			//          {
			//                 $lat = $row['X'];
			//                 $lon = $row['Y'];       
			//          }
			//          else 
			//          {
			//                 $distance += getDistance($lat,$lon,$row['X'], $row['Y']); 
			//                  $lat = $row['X'];
			//                 $lon = $row['Y']; 
			            
			//          }
        	// 		if ($row['Speed'] > $max_speed)
    		// 		{
    		// 			$max_speed = $row['Speed'];
    					
    		// 		}

        	// 		if ($ign1 == '')
    		// 		{
    		// 			$ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
    		// 			$loc1 = [$row['Y'],$row['X']];
    		// 		}
        	// 		else
        	// 		{
        	// 			// $ign2 = $row['GpsTime']->format('Y-m-d');
        	// 			// $loc2 = [$row['Y'],$row['X']];	
        	// 		}
        	// 		if ($prev_time!= '')
        	// 		{
        	// 			$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);

        	// 		}
        	// 	$lat = $row['X'];
        	// 	$lon = $row['Y'];
        	// 	}
        	// 	$prev_ign = $row['Ignition'];
        	// 	$prev_time = $row['GpsTime'];
        	// }


			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile1))
		{
			
			if($row['Speed'] > 0){
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
					}

					$lat = $row['Y'];
					$lon = $row['X'];
				}
			}				
		}
		else
		{
			if($row['Speed'] > 0){
				$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0;
				if ($lat < 0.0 && $lon < 0.0) //first packet
				{
					$mile1[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					$lat = $row['Y'];
					$lon = $row['X'];
				}
				else{
					if ($row['Ignition'] == 1){
						$mile1[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
					}
					$lat = $row['Y'];
					$lon = $row['X'];
					 
				}
			}		

		}

			






			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
					if($row['Y']>0 and $row['X']>0){
                        if ($prev_ign == 0 )
                        {
                            
                            $ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc2 = [$row['Y'],$row['X']];
                        }


						if ($row['Ignition'] == 1  and $row['Speed']>0)   //packet with ignition
						{
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							
							// $distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
							// $lat = $row['Y'];
							// $lon = $row['X'];  

							
							

							array_push($speeds,$row['Speed']);

							

						
							if ($row['Speed'] > $max_speed)
							{
								$max_speed = $row['Speed'];
								
							}

							if ($row['Speed'] > $max_speed)
							{
								$max_speed = $row['Speed'];
								
							}

							if ($ign1 == '')
							{
								$ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
								$loc1 = [$row['Y'],$row['X']];
							}
							else
							{
								// $ign2 = $row['GpsTime']->format('Y-m-d');
								// $loc2 = [$row['Y'],$row['X']];	
							}
							if ($prev_time!= '')
							{
								$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
							}
                            
							// $lat = $row['X'];
							// $lon = $row['Y'];




						}
                        $prev_ign = $row['Ignition'];
                        $prev_time = $row['GpsTime'];
					}
				
					
			}
			else
			{
			   
				if ($date != '')
				{
					$table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,$distance,$max_speed];
					$stop_dur = 86400 - $mov_duration;
					$avg_speed = -1;
					if(count($speeds)<=0)
					{
						$avg_speed=0;
					}
					
					else
					{
						$avg_speed = array_sum($speeds)/count($speeds);
					}
					
					if (!is_nan($avg_speed))
						array_push($avg_speeds,$avg_speed);
					array_push($max_speeds, $max_speed);
					// var_dump($loc1);
					// var_dump($table_row[$date]);
					// var_dump($row);
					if (count($loc1) > 0 && count($loc2) > 0)
					$res .= '<tr><td>'.$date.'</td><td>'.$ign1.'</td><td>'.$ign2.'</td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc1[0].','.$loc1[1].'" target="" class="link">'.getGeocodedLocation($loc1[0],$loc1[1]).'</a></td><td><a href="https://www.google.com/maps/search/?api=1&query='.$loc2[0].','.$loc2[1].'" target="" class="link">'.getGeocodedLocation($loc2[0],$loc2[1]).'</a></td><td>'.seconds2human($stop_dur).'</td><td>'.seconds2human($mov_duration).'</td><td>'.round($avg_speed,2).'</td><td>'.$max_speed.'</td><td>'.round($distance,2).'</td></tr>';
					$distance_total += $distance;
					

				}

               

                    
                    $date = $row['GpsTime']->format('d/m/Y');
                    $distance = 0.0;
                    $max_speed = 0;
                    $speeds = array();
                    $ign1 = '';
                    $ign2 = '';
                    $loc1 = [];
                    $loc2 = [];
                    $mov_duration = 0;
                    $prev_time = '';
                    $prev_ign = $row['Ignition'];
                    $lat = -1.0;
                    $lon = -1.0;

                    

                    
                
                // $date = $row['GpsTime']->format('d/m/Y');
                

                    
                    $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;


                   
                    
                    // $prev_ign = $row['Ignition'];


                    if ($row['Ignition'] == 1 and $row['Speed']>0)
                    {

                        
                        if ($prev_ign == 0)
                        {
                            
                            $ign2 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc2 = [$row['Y'],$row['X']];
                        }

                        array_push($speeds,$row['Speed']);

                        

                        
                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($row['Speed'] > $max_speed)
                        {
                            $max_speed = $row['Speed'];
                            
                        }

                        if ($ign1 == '')
                        {
                            $ign1 = $row['GpsTime']->format('d/m/Y h:i:s A');
                            $loc1 = [$row['Y'],$row['X']];
                        }
                        else
                        {
                            // $ign2 = $row['GpsTime']->format('Y-m-d');
                            // $loc2 = [$row['Y'],$row['X']];	
                        }
                        if ($prev_time!= '')
                        {
                            $mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
                        }
						 
						// $lat = $row['Y'];
						// $lon = $row['X'];  
                        // $lat = $row['X'];
                        // $lon = $row['Y'];


                    }

                    $prev_ign = $row['Ignition'];
                    $prev_time = $row['GpsTime'];

                
            }
            
		
           

            
        } 
        $table_row[$date] = [$ign1,$loc1,$ign2,$loc2,$mov_duration,$distance,$max_speed];
        $stop_dur = 86400 - $mov_duration;
		if(count($speeds)<=0)
		{
			$avg_speed=0;
		}
		
		else
		{
			$avg_speed = array_sum($speeds)/count($speeds);
		}
		
			
        
        if (!is_nan($avg_speed))
        	array_push($avg_speeds,$avg_speed);
		array_push($max_speeds, $max_speed);
		if($loc1!=null && $loc2!=null)
		{
			$res .= '<tr><td>'.$date.'</td><td>'.$ign1.'</td><td>'.$ign2.'</td>
		<td><a href="https://www.google.com/maps/search/?api=1&query='.$loc1[0].','.$loc1[1].'" target="" class="link">'.getGeocodedLocation($loc1[0],$loc1[1]).'</a></td>
		<td><a href="https://www.google.com/maps/search/?api=1&query='.$loc2[0].','.$loc2[1].'" target="" class="link">'.getGeocodedLocation($loc2[0],$loc2[1]).'</a></td>
		<td>'.seconds2human($stop_dur).'</td>
		<td>'.seconds2human($mov_duration).'</td>
		<td>'.round($avg_speed,2).'</td>
		<td>'.$max_speed.'</td>
		<td>'.round($distance,2).'</td></tr>'; 
		}
		
        $distance_total += $distance;
    //    print_r($distance);

        // return $res."</tbody></table>";
        // var_dump($table_row);
        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function get_continous_driving_report($connection,$objectid,$st,$et,$dur,$vehicle_id,$dates)
{
	global $distance_total;


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}








    $drivings =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
        $res = '';
    if ( $stmt )  
    {  
        $distance = 0.0;
        $is_driving = false;
        $driving = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
                  Date <br><span class="span">dd-mm-yyyy</span>
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  Start Time <span class="span">hh:mm:ss</span>
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  End Time <span class="span">hh:mm:ss</span>
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  Start <br />Location
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  End <br />Location
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  Duration <span class="span"></span>
                </th>
                <th scope="col" class="border-left bg-primary text-white">
                  Distance <br><span class="span">km</span>
                </th>
          </tr>
        </thead>
          <tbody id="data">';
		  $mile=array();
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$prev_time = $row['GpsTime'];
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
		        			$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
						}

						if (!$is_driving)
						{
							$driving['st'] = $row['GpsTime'];
							$driving['lat1'] = $row['Y'];
							$driving['lon1'] = $row['X'];
							
							$is_driving = true;
						}
						else if($is_driving)
						{
						}

						$lat = $row['Y'];
						$lon = $row['X'];  
						$prev_time = $row['GpsTime'];
					}
				}
				else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
					if ($is_driving)
					{
						$driving['et'] = $row['GpsTime'];
						$driving['lat2'] = $row['Y'];
						$driving['lon2'] = $row['X'];
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						$driving['mov'] = $mov_duration;
						$driving['dis'] = $distance;
						array_push($drivings, $driving);

						$is_driving = false;
						$distance = 0.0;
						$mov_duration = 0;
						$prev_time = '';
						$lat = -1.0;
						$lon = -1.0;
							
					}
				}			
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$prev_time = $row['GpsTime'];
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
		        			$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
						}

						if (!$is_driving)
						{
							$driving['st'] = $row['GpsTime'];
							$driving['lat1'] = $row['Y'];
							$driving['lon1'] = $row['X'];
							
							$is_driving = true;
						}
						else if($is_driving)
						{
						}

						$lat = $row['Y'];
						$lon = $row['X'];
						$prev_time = $row['GpsTime'];
					}
				}
				else if ($row['Ignition'] == 0 || $row['Speed'] == 0){
					if ($is_driving)
					{
						$driving['et'] = $row['GpsTime'];
						$driving['lat2'] = $row['Y'];
						$driving['lon2'] = $row['X'];
						$distance += getDistance($lat,$lon,$row['Y'], $row['X']);
						$driving['mov'] = $mov_duration;
						$driving['dis'] = $distance;
						array_push($drivings, $driving);

						$is_driving = false;
						$distance = 0.0;
						$mov_duration = 0;
						$prev_time = '';
						$lat = -1.0;
						$lon = -1.0;
							
					}
				}		

			}


        	// if ($row['Ignition'] == 1 && $row['Speed'] > 0) //drive
        	// {
        	// 	if ($lat < 0.0 && $lon < 0.0) // first packet
		    //     {
		    //     	$prev_time = $row['GpsTime'];
	        //         $lat = $row['X'];
	        //         $lon = $row['Y'];       
		    //     }
		    //     else
		    //     {
		    //     	$distance += getDistance($lat,$lon,$row['X'], $row['Y']);
		    //     	$mov_duration += getDatetimeDifference($prev_time,$row['GpsTime']);
        			
		    //     }
        	// 	if (!$is_driving)
        	// 	{
        	// 		$driving['st'] = $row['GpsTime'];
        	// 		$driving['lat1'] = $row['Y'];
        	// 		$driving['lon1'] = $row['X'];
        			
        	// 		$is_driving = true;
        	// 	}
        	// 	else if($is_driving)
        	// 	{
        	// 	}

        	// 	$lat = $row['X'];
        	// 	$lon = $row['Y'];
        	// 	$prev_time = $row['GpsTime'];
        	// }
        	// else if ($row['Ignition'] == 0 || $row['Speed'] == 0) // not driving or stop driving
        	// {
        	// 	if ($is_driving)
        	// 	{
        	// 		$driving['et'] = $row['GpsTime'];
	    	// 		$driving['lat2'] = $row['Y'];
	    	// 		$driving['lon2'] = $row['X'];
			// 		// $distance += getDistance($lat,$lon,$row['X'], $row['Y']);
	    	// 		$driving['mov'] = $mov_duration;
	    	// 		$driving['dis'] = $distance;
	        // 		array_push($drivings, $driving);

	        // 		$is_driving = false;
	        // 		$distance = 0.0;
			//         $mov_duration = 0;
			//         $prev_time = '';
			//         $lat = -1.0;
	        // 		$lon = -1.0;
						
        	// 	}
        		
        	// }







            
        }

        for($x = 0; $x < sizeof($drivings); $x++) 
	      {
	        if ($drivings[$x]['mov'] >= $dur )
	       	{
				if (seconds2human($drivings[$x]['mov'])!="0 seconds"){

				
	       		$res .= '<tr><td>'.$drivings[$x]['st']->format('d-m-Y').'</td><td>'.$drivings[$x]['st']->format('H:i:s A').'</td><td>'.$drivings[$x]['et']->format('H:i:s A').'</td><td>'.getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']).'</td><td>'.getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']).'</td><td>'.seconds2human($drivings[$x]['mov']).'</td><td>'.round($drivings[$x]['dis'],2).'</td></tr>';
	        	$distance_total += 	$drivings[$x]['dis'];
				}
	       	}

	      
	        }

        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function get_generate_ign_report($connection,$objectid,$st,$et,$vehicle_id,$dates,$connection_crm)
{
	global $distance_total;


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


	// $fuel_avg = get_fuel_avg($connection_crm,$objectid);












    $drivings =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query); 
	$fuel_prices = get_fuel_prices($connection_crm,$st); 
        $res = '';
    if ( $stmt )  
    {  
        $distance = 0.0;
        $is_driving = false;
        $driving = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
                 Start Date <br><span class="span">dd-mm-yyyy</span>
                </th>

				<th scope="col" class="border-left bg-primary text-white">
				End Date <br><span class="span">dd-mm-yyyy</span>
			   </th>
               
                <th scope="col" class="border-left bg-primary text-white">
                  Duration <span class="span"></span>
                </th>
				<th scope="col" class="border-left bg-primary text-white">
				Fuel <span class="span"></span>
				<th scope="col" class="border-left bg-primary text-white">
				Amount <span class="span"></span>
			  </th>
                
          </tr>
        </thead>
          <tbody id="data">';
		$startdt="";
		$enddt="";
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  	if (array_key_exists($row['GpsTime']->format('d/m/Y'),$driving))
			{
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
				else if($row['Ignition'] == 0 and $row['Speed']<100){
					if ($is_driving)
					{
						$enddt = $row['GpsTime'];
						// $driving[$row['GpsTime']->format('d/m/Y')] += getDatetimeDifference($startdt,$enddt);
						$val = getDatetimeDifference($startdt,$enddt);
						$conumption = (($val/ 60)/60)*8;
						$cost = round($conumption*$fuel_prices['diesel'],2);
						$res .= '<tr><td>'.$startdt->format('d/m/Y  h:i:s A').'</td><td>'.$enddt->format('d/m/Y  h:i:s A').'</td><td>'.seconds2human($val).'</td><td>'.round($conumption,2).' Liter</td><td>'.$cost.' Rs</td></tr>';
						$is_driving = false;

					}
				}
			}
			else{
				$driving[$row['GpsTime']->format('d/m/Y')] = 0.0;
				$is_driving = false;
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
			}
        }



		

	

		

		// var_dump($driving);
		// die;
		// foreach($driving as $x => $val) {
		// 	// echo "$x = $val<br>";
		// 	$conumption = (($val/ 60)/60)*8;
		// 	$cost = round($conumption*$fuel_prices['diesel'],2);
			

		// 	$res .= '<tr><td>'.$x.'</td><td>'.seconds2human($val).'</td><td>'.round($conumption,2).' Liter</td><td>'.$cost.' Rs</td></tr>';
	        
		// }



		// 	$res .= '<tr><td>'.$drivings[$x].'</td><td>'.$drivings[$x]['st']->format('H:i:s A').'</td><td>'.$drivings[$x]['et']->format('H:i:s A').'</td><td>'.getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']).'</td><td>'.getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']).'</td><td>'.seconds2human($drivings[$x]['mov']).'</td><td>'.round($drivings[$x]['dis'],2).'</td></tr>';
			   	

	      
	    // }

        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function get_generate_report($connection,$objectid,$st,$et,$vehicle_id,$dates,$connection_crm)
{
	global $distance_total;


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}


	// $fuel_avg = get_fuel_avg($connection_crm,$objectid);












    $drivings =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
        $res = '';
    if ( $stmt )  
    {  
        $distance = 0.0;
        $is_driving = false;
        $driving = array();
        $ign1 = '';
        $ign2 = '';
        $loc1 = [];
        $loc2 = [];
        $mov_duration = 0;
        $prev_ign = 0;
        $prev_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;
        $res .= '<table>
        <thead>
          <tr>
          <th scope="col" class="border-left bg-primary text-white">
                  Date <br><span class="span">dd-mm-yyyy</span>
                </th>
               
                <th scope="col" class="border-left bg-primary text-white">
                  Duration <span class="span"></span>
                </th>
				<th scope="col" class="border-left bg-primary text-white">
				Fuel <span class="span"></span>
				<th scope="col" class="border-left bg-primary text-white">
				Amount <span class="span"></span>
			  </th>
                
          </tr>
        </thead>
          <tbody id="data">';
		$startdt="";
		$enddt="";
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  	if (array_key_exists($row['GpsTime']->format('d/m/Y'),$driving))
			{
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
				else if($row['Ignition'] == 0 and $row['Speed']<100){
					if ($is_driving)
					{
						$enddt = $row['GpsTime'];
						$driving[$row['GpsTime']->format('d/m/Y')] += getDatetimeDifference($startdt,$enddt);
						$is_driving = false;

					}
				}
			}
			else{
				$driving[$row['GpsTime']->format('d/m/Y')] = 0.0;
				$is_driving = false;
				if ($row['Ignition'] == 1 and $row['Speed']<100){
					if (!$is_driving)
					{
						$startdt = $row['GpsTime'];
						$is_driving = true;

					}
				}
			}
        }



		$fuel_prices = get_fuel_prices($connection_crm,$st);

	

		

		// var_dump($driving);
		// die;
		foreach($driving as $x => $val) {
			// echo "$x = $val<br>";
			$conumption = (($val/ 60)/60)*8;
			$cost = round($conumption*$fuel_prices['diesel'],2);
			

			$res .= '<tr><td>'.$x.'</td><td>'.seconds2human($val).'</td><td>'.round($conumption,2).' Liter</td><td>'.$cost.' Rs</td></tr>';
	        
		}



		// 	$res .= '<tr><td>'.$drivings[$x].'</td><td>'.$drivings[$x]['st']->format('H:i:s A').'</td><td>'.$drivings[$x]['et']->format('H:i:s A').'</td><td>'.getGeocodedLocation($drivings[$x]['lat1'],$drivings[$x]['lon1']).'</td><td>'.getGeocodedLocation($drivings[$x]['lat2'],$drivings[$x]['lon2']).'</td><td>'.seconds2human($drivings[$x]['mov']).'</td><td>'.round($drivings[$x]['dis'],2).'</td></tr>';
			   	

	      
	    // }

        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}


function getCurrentFleetReport($connection,$connection_crm,$vehicleids)
{
	global $stop,$moving,$idle;

	

	$tsql = "SELECT [V_Id]
			,[ServerTime]
			,[GpsTime]
			,[Y]
			,[X]
			,[Angle]
			,[Speed]
			,[Altitude]
			,[Valid]
			,[Satelites]
			,[Ignition]
			,[EngineCut]
			,[Battery]
			,[BackupBattery]
			,[PowerVolt]
			,[GSMSignal]
			,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]
		FROM [Tracking].[dbo].[VehicleLastLocation] where V_Id in (".join(",",$vehicleids).")";


    $stmt = sqlsrv_query( $connection, $tsql);  
        $res = '';
    if ( $stmt )  
    {  
        $res = '<table>
        <thead>
          <tr>
          <th scope="col">
                  Date <br/> <span class="span">dd/mm/yyyy <br />hh:mm:ss</span>
                </th>
                <th scope="col">
                  Vehicle #
                </th>
                <th scope="col">
                  Engine #
                </th>
                <th scope="col">
                  Chassis #
                </th>
                <th scope="col">
                  Make
                </th>
                <th scope="col">
                  Model
                </th>
                <th scope="col">
                  Year
                </th>
                <th scope="col">
                  Color
                </th>
                <th scope="col">
                  Status
                </th>
                <th scope="col">
                  Location
                </th>
                <th scope="col">
                  Speed <br/> <span class="span">km/Hr</span>
                </th>
          </tr>
        </thead>
          <tbody id="data">';
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	$status = 'NA';
        	// var_dump($row);
        	if ($row['Speed'] == 0 && $row['Ignition'] == 1) //idling
        	{
        		$status = "Idle";
        		$idle += 1;
        	}
        	else if ($row['Speed'] > 0 && $row['Ignition'] == 1) //moving
   
        	{
        		$status = "Moving";
        		$moving += 1;
        	}
        	else if ($row['Speed'] == 0 && $row['Ignition'] == 0) //stop
        	{
        		$status = "Stop";
        		$stop += 1;
        	}
        	$details = getVehicleDetails2($connection_crm,$row['V_Id']);
        	// var_dump($details);
            $res .= '<tr><td>'.$row['GpsTime']->format('d-M-Y h:i A').'</td><td>'.$details['REG'].'</td><td>'.$details['ENG'].'</td><td>'.$details['CHS'].'</td><td>'.$details['MAKE'].'</td><td>'.$details['MODEL'].'</td><td>'.$details['YEAR'].'</td><td>'.$details['COLOR'].'</td><td>'.$status.'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td>'.$row['Speed'].'</td></tr>';
        } 
        
  
        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function getFleetSummaryReport_old($connection,$st,$et,$objectid)
{
	$tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
			LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
			where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.VisibleSatelites <> 0 AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  
	 $stmt = sqlsrv_query( $connection, $tsql);  
        $res = '';
    if ( $stmt )  
    {
    	$distance = 0.0;
        $max_speed = 0;
        $on_duration = 0;
        $drive_duration = 0;
        $prev_ign = 0;
        $prev_on_time = '';
        $prev_drive_time = '';
        $date = '';

        $lat = -1.0;
        $lon = -1.0;

    	while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	
    		if ($row['Value'] == 1 )
    		{
    			if ($lat < 0.0 && $lon < 0.0)
				{
				    $lat = $row['Y'];
				    $lon = $row['X'];       
				}
				else 
				{
				    $distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
					$lat = $row['Y'];
				    $lon = $row['X']; 

				}
    			if ($row['VectorSpeed'] > $max_speed)
				{
					$max_speed = $row['VectorSpeed'];
					
				}


    			if ($prev_on_time!= '')
    			{
    				$on_duration += getDatetimeDifference($prev_on_time,$row['GpsTime']);

    			}
    			if ($prev_drive_time != '')
    			{
    				if ($row['VectorSpeed'] > 0)
    				{
    					$drive_duration += getDatetimeDifference($prev_drive_time,$row['GpsTime']);
    					$prev_drive_time = $row['GpsTime'];	
    				}
    				
    			}
    			else
    			{
    				$prev_drive_time = $row['GpsTime'];
    			}
				$lat = $row['Y'];
				$lon = $row['X'];
    		}

    		$prev_on_time = $row['GpsTime'];

        	

        }
        $st = strtotime($st);
        $et = strtotime($et);
        $off_duration = $et-$st-$on_duration;
        $idle_duration = $on_duration - $drive_duration;
        // echo $et-$st-$on_duration." ".$on_duration."<br>";
        // $st = new DateTime($st);
        // $et = new DateTime($et);$et-$st-$on_duration.
        echo $distance." ".$on_duration." ".$off_duration." ".$max_speed." ".$drive_duration." ".$idle_duration;  
    }
}



function get_Seatbelt($connection,$objectid,$st,$et,$top,$dates,$vehicle_id){

	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
	$s = explode(" ",$st);

                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;
	
	$date=array();
	$longitude=-1; $latitude=-1;
	$flat="";
	$starttime="";
	$endtime="";
	$seat_belt=0;
	$lat1="";
	$lng1="";
	$lat2="";
	$lng2="";
	$location1="";
	$location2="";
	$seat=true;
	$check_ign=1;
	$running=0;

	$data=array();

	#
	$stmt = sqlsrv_query($connection, $sub_query);  
	while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
	{
		
		if($row['Ignition']==1 && $row['Speed']>0){
			$flat="running";
			$running=1;
		}
		else if($row['Ignition']==0 && $row['Speed']==0){
			$flat="stop";
			$running=0;
			if($seat==false){
				if($row['Ignition']==0){
					$endtime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$lat2=$row['Y'];
					$lng2=$row['X'];
					$seat_belt=0;
					$location2 = getGeocodedLocation($lat1,$lng1);
					$timestamp1 = strtotime($starttime);
					$timestamp2 = strtotime($endtime);
					$dur  = (int)$timestamp2 - (int)$timestamp1;
					$temp=array();
					$temp["starttime"]=$starttime;
					$temp["endtime"]=$endtime;
					$temp["lat1"]=$lat1;
					$temp["lng1"]=$lng1;
					$temp["lat2"]=$lat2;
					$temp["lng2"]=$lng2;
					$temp["location1"]=$location1;
					$temp["location2"]=$location2;
					$timestamp1 = strtotime($starttime);
					$timestamp2 = strtotime($endtime);
					$dur  = (int)$timestamp2 - (int)$timestamp1;
					$temp["duration"]=$dur;
					array_push($data,$temp);
					$check_ign=1;
					$seat=true;
				}
			}
		}
		if($row['SeatBelt']=="0" && $row['Speed']>0){
			if($running==1){
				if($check_ign==1){
					$starttime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
					$seat_belt = 1;
					$lat1=$row['Y'];
					$lng1=$row['X'];
					$location1 = getGeocodedLocation($lat1,$lng1);
					$seat=false;
					$check_ign=0;	
				}
			}
		}
		else if($row['SeatBelt']=="1"){
			if($check_ign==0){
				$endtime = date_format($row['GpsTime'], 'Y-m-d H:i:s');
				$lat2=$row['Y'];
				$lng2=$row['X'];
				$seat_belt=0;
				$location2 = getGeocodedLocation($lat1,$lng1);
				$temp=array();
				$temp["starttime"]=$starttime;
				$temp["endtime"]=$endtime;
				$temp["lat1"]=$lat1;
				$temp["lng1"]=$lng1;
				$temp["lat2"]=$lat2;
				$temp["lng2"]=$lng2;
				$temp["location1"]=$location1;
				$temp["location2"]=$location2;
				$timestamp1 = strtotime($starttime);
				$timestamp2 = strtotime($endtime);
				$dur  = (int)$timestamp2 - (int)$timestamp1;
				$temp["duration"]=$dur;

				array_push($data,$temp);
				$seat=true;
				$seat_belt=$seat_belt+1;
				$running=0;
				$check_ign=1;
			}
		}
	
			

	}
	

	
	return $data;
		
	
}

function get_harsh_violation($connection,$objectid,$st,$et,$top,$dates,$vehicle_id){


	$res='';
	$alldaysrecord=array();
	//SQL query to fetch data 
	// $tsql = "SELECT top($top) VectorSpeed,GpsTime,Value,X,Y,DS.Name  as datasource FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	// LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// where DS.Name like '%green%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND  Valid = 1 ORDER BY M.GpsTime";  
	
	$s = explode(" ",$st);

                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and (HarshBrake is not null or HarshAccel is not null) and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
				,[HarshAccel]
				,[HarshCorner]
				,[SeatBelt] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and (HarshBrake is not null or HarshAccel is not null) and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal],[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]  from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and (HarshBrake is not null or HarshAccel is not null) and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] ,[HarshBrake]
			,[HarshAccel]
			,[HarshCorner]
			,[SeatBelt]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and (HarshBrake is not null or HarshAccel is not null)   union";
	
		}

	}


	$stmt = sqlsrv_query($connection, $sub_query);  
	$data = array("harsh brake"=>array(),"harsh accel"=>array());

	while ($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
	{
		$gps = date_format($row['GpsTime'], 'Y-m-d H:i:s');
		$x = $row['Y'];
		$y = $row['X'];
		$location = getGeocodedLocation($x,$y);
		if($row['HarshBrake']!=null){
			
				
				
			$temp=array();
			array_push($temp,$location);
			array_push($temp,$x);
			array_push($temp,$y);
			array_push($temp,$gps);
			array_push($data["harsh brake"],$temp);	
		}
		else if($row['HarshAccel']!=null){		
			$temp=array();
			array_push($temp,$location);
			array_push($temp,$x);
			array_push($temp,$y);
			array_push($temp,$gps);
			array_push($data["harsh accel"],$temp);
		
		}
		
	}

	// var_dump($data);
	// die;
	
	
	return $data;
}

function getFleetSummaryReport($connection,$st,$et,$objectid,$vehicle_id,$dates)
{
	global $connection_crm;

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// //SQL query to fetch data 
	// 	$tsql = "SELECT VectorSpeed,GpsTime,Value,X,Y FROM [tavl].[Message] AS M  with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD   on M.MessageID = MD.MessageId
	// 	LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 	where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND M.VisibleSatelites <> 0 AND Valid = 1 ORDER BY M.GpsTime";  
		
		
		
		$stmt = sqlsrv_query($connection, $sub_query);  
		$vehicle_details=getVehicleDetails($connection_crm,$objectid);
		$Vehicle_no=$vehicle_details['REG'];
		$engine_no=$vehicle_details['ENG'];
		$chassis_no=$vehicle_details['CHS'];
		$max_speed=0.0;
		$engine_idle_time=0.0;
		$engine_running_time=0.0;
		$engine_stop_time=0.0;
		$Total_distance=0.0;
		$total_stops = 0;
		$flag='';
		$latitude=0.0;
		$longitude=0.0;
		$previoustimestamp=$st;
		$mile=array();
		while($row=sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))
		{

			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}

						$latitude = $row['Y'];
						$longitude = $row['X']; 
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($latitude < 0.0 && $longitude < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$latitude = $row['Y'];
						$longitude = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($latitude,$longitude,$row['Y'], $row['X']);
							$Total_distance+=getDistance($latitude,$longitude,$row['Y'], $row['X']);
						}
						$latitude = $row['Y'];
						$longitude = $row['X'];  
					}
				}		

			}

			// if ($latitude == 0.0 && $longitude == 0.0) //first packet
            // {
            //     $mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
            //     $latitude = $row['X'];
            //     $longitude = $row['Y'];
            // }
            // else 
            // {

            //     if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
            //     {
            //         if($row['Y']>0 and $row['X']>0){
            //             if($row['Ignition'] == 0){
            //                 $latitude = $row['X'];
            //                 $longitude = $row['Y'];  
            //             }
            //             else if ($row['Ignition'] == 1 and $row['Speed'] > 0)   //packet with ignition
            //             {
            //                 $mile[$row['GpsTime']->format('d/m/Y')] += round(getDistance($latitude,$longitude,$row['X'], $row['Y']),2);
            //                 $Total_distance+=round(getDistance($latitude,$longitude,$row['X'], $row['Y']),2);
            //                 $latitude = $row['X'];
            //                 $longitude = $row['Y'];    
            //             }
            //         }
                        
            //     }
            //     else
            //     {
            //         $mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
            //         $latitude = $row['X'];
            //         $longitude = $row['Y'];

            //     }
                
            // }
		
			if($flag=='running')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_running_time+=$diffInSeconds;
			}
			if($flag=='idle')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_idle_time+=$diffInSeconds;
			}
			if($flag=='stop')
			{
					$interval = $row['GpsTime']->diff($previoustimestamp);
					$diffInSeconds = DateIntervalToMinutes($interval) * 60;  //This will give us interval in seconds
					$engine_stop_time+=$diffInSeconds;
			}
			$previoustimestamp=$row['GpsTime'];
			if($row['Ignition']==1 && $row['Speed']>0)
			{
				if($max_speed < $row['Speed'])
				{
					$max_speed=$row['Speed'];
				}
				$flag='running';	
				// $Total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
			}
			if($row['Ignition']==0)
			{
				if($flag == "idle" || $flag=="running")
				{
					$total_stops+=1;
				}
				$flag='stop';	
			}
			if($row['Ignition']==1 && $row['Speed']==0)
			{
				$flag='idle';	
				// $Total_distance+=getDistance($latitude,$longitude,$row['X'], $row['Y']);
			}
			// $latitude=$row['X'];
			// $longitude=$row['Y'];
		
		}  # while loop end
		$fuel_burn=0.0;
		$fuel_prices = get_fuel_prices($connection_crm,$st);
		$fuel_avg = get_fuel_avg($connection_crm,$objectid);
		if($fuel_avg['petrol']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['petrol']),2);
		}
		else if($fuel_avg['cng']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['cng']),2);	
		}
		else if($fuel_avg['diesel']!=0)
		{
			$fuel_burn = round(($Total_distance/$fuel_avg['diesel']),2);
		}
		$fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);

		$std = new DateTime($st);
		$etd = new DateTime($et);
		$active_days = $std ->diff($etd);
		$active_days_in_seconds  = DateIntervalToMinutes($active_days) * 60;
		$engine_stop_time = $active_days_in_seconds - ($engine_running_time  + $engine_idle_time);  
		$active_days = DateIntervalToMinutes($active_days) /1440;
		$active_days = round($active_days,2);
		$res ='<tr><td>'.$Vehicle_no.
					'</td><td>'.$active_days.
					'</td><td>'.seconds2human($engine_running_time + $engine_idle_time).
					'</td><td>'.seconds2human($engine_stop_time).
					'</td><td>'.seconds2human($engine_running_time).
					'</td><td>'.seconds2human($engine_idle_time).
					'</td><td>'.$max_speed.
					'</td><td>'.$total_stops.
					'</td><td>'.$fuel_burn.
					'</td><td>'.$fuel_cost.'</td></tr>';
		$record=['report'=>$res,
					'total_mileage'=>$Total_distance,
					'total_fuelburned'=>$fuel_burn,
					'total_fuelcost'=>$fuel_cost,
					'total_engine_runtime'=>$engine_running_time,
					'total_engine_idletime'=>$engine_idle_time,
					'total_engine_stoptime'=>$engine_stop_time,
					'max_speed'=>$max_speed];
		return $record;
   
}

function getIdlingReport($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $total_idle, $total_sev_low, $total_sev_med, $total_sev_high;


	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;


    $idle_row =array();
    // echo "OK";die;
    // $tsql = "SELECT * FROM [tavl].[Message]  AS M with(nolock) LEFT JOIN [tavl].[MessageData]  AS MD with(nolock) on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource]  AS DS with(nolock) ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectid."' AND M.GpsTime >= '".$st."' AND M.GpsTime <= '".$et."' AND Valid = 1 ORDER BY M.GpsTime";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  
        $res = '';
    if ( $stmt )  
    {  
    	$last_packet = '';

        $idling = 0;
        $idling_start_time = '';
        $idling_end_time = '';
        $idling_loc = '';
        
        $lat = -1.0;
        $lon = -1.0;
        $res = '<table>
        <thead>
          <tr>
            <th scope="col" class="border-left bg-primary text-white">
              Start Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              End Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Location 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Idling Duration<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Severity
            </th>
          </tr>
        </thead>
          <tbody id="data">';
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  

        	if ($row['Ignition'] == 1 ) // ign On
    		{

    			if ($row['Speed'] == 0 && $idling == 0)  //idling start
    			{
    				
				    $idling = 1;
				    $idling_loc = [$row['Y'],$row['X']];
				    $idling_start_time = $row['GpsTime'];
				
    			}
    			else if ($row['Speed'] > 0 && $idling == 1) // idling end
    			{
    				$idling_end_time = $last_packet['GpsTime'];

					
    				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
					// if($idle_dur>=300){
					// 	$total_sev_low += 1;
					// }
    				if ($idle_dur > 30)
					{
						if ($idle_dur > 30 && $idle_dur <= 300)
							{
								$severity = 'LOW';
								$color = 'green';
								$total_sev_low += 1;
							}
						else if ($idle_dur > 300 && $idle_dur <= 600)
							{
								$severity = 'MEDIUM';
								$color= 'Orange';
								$total_sev_med += 1;
							}
						else if ($idle_dur > 600 )
							{
								$severity = 'HIGH';
								$color = 'red';
								$total_sev_high += 1;
							}
						// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
						$res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
						$total_idle += $idle_dur;
	    				
					}
					$idle_dur = 0;
    				$idling = 0;
    				$idling_start_time = '';
			        $idling_end_time = '';
			        $idling_loc = '';
			        
    			}

    			$last_packet = $row;
    		
    		}
    		else if ($row['Ignition'] == 0 && $idling == 1) //idling end
    		{
    			$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);

				// $interval = $row['GpsTime']->diff($last_packet['GpsTime']);
				// $t1 = date_format($last_packet['GpsTime'], 'Y-m-d H:i:s');
				// $t2 = date_format($idling_start_time, 'Y-m-d H:i:s');
				// $timestamp1 = strtotime($t1);
				// $timestamp2 = strtotime($t2);
				// $t  = (int)$timestamp2 - (int)$timestamp1;
				// $idle_dur = $t;

				// echo $idle_dur;
				// die;


				if ($idle_dur > 30)
				{
					if ($idle_dur > 30 && $idle_dur <= 300)
					{
						$severity = 'LOW';
						$color = 'green';
						$total_sev_low += 1;
					}
					else if ($idle_dur > 300 && $idle_dur <= 600)
					{
						$severity = 'MEDIUM';
						$color= 'Orange';
						$total_sev_med += 1;
					}
					else if ($idle_dur > 600 )
					{
						$severity = 'HIGH';
						$color = 'red';
						$total_sev_high += 1;
					}
					// echo 'Start:'.$idling_start_time->format('d/m/Y H:i:s A')." End:".$idling_end_time->format('d/m/Y H:i:s A')." Loc:".getGeocodedLocation($idling_loc[0],$idling_loc[1]).' Dur:'.seconds2human($idle_dur).'<br>';
					$res .= '<tr><td>'.$idling_start_time->format('d/m/Y H:i:s A').'</td><td>'.$idling_end_time->format('d/m/Y H:i:s A').'</td><td>'.getGeocodedLocation($idling_loc[0],$idling_loc[1]).'</td><td>'.seconds2human($idle_dur).'</td><td style="color:'.$color.'">'.$severity.'</td></tr>';
					$total_idle += $idle_dur;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}
        	
           

            
        } 
        
    //    print_r($distance);

        // return $res."</tbody></table>";
        // var_dump($table_row);
        return $res.'</tbody></table>';
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}

function getCompiledDataBwTimestrack($connection,$start_time,$end_time,$vehicle_id)
{



	//$tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	//		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	//		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectId."' AND M.GpsTime >= '".$t1->format('Y-m-d H:i:s')."' AND M.GpsTime <= '".$t2->format('Y-m-d H:i:s')."' AND Valid = 1 ORDER BY M.GpsTime"; 
	// $tsql = "SELECT * FROM [tavl].[Message] AS M with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	// 		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	// 		where DS.Name like 'Ignition%' AND M.ObjectId = ".$objectId." AND M.MessageId >= ".$m1." AND M.VisibleSatelites <> 0 AND M.MessageId <= ".$m2." AND Valid = 1 ORDER BY M.GpsTime"; 
	// //echo $tsql."<br>";

	$s = explode(" ",$start_time);                         
	$e = explode(" ",$end_time);
	$dates = getBetweenDates($s[0], $e[0]);
	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' and GpsTime <= '".$end_time."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$start_time."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$end_time."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

	// echo $sub_query;
	// die;

	$stmt = sqlsrv_query( $connection, $sub_query);  
    $result = array();
    if ( $stmt )  
    {  
    	$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;

        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	// echo "hello";
        	if (!array_key_exists('sl', $result))
        	{
        		// echo "hello";
        		$result['sl'][0] = $row['Y'];
        		$result['sl'][1] = $row['X'];
        	}
        	$result['el'][0] = $row['Y'];
        	$result['el'][1] = $row['X'];
        		if ($row['Ignition'] == 1)
        		{
					// array_push($speeds,$row['VectorSpeed']);
        			if ($row['Speed'] > 100 && $row['Speed'] < 150 && $prev_os_time != '')
        			{
        				$os_duration += getDatetimeDifference($prev_os_time,$row['GpsTime']);
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['Speed'] > 100 && $row['Speed'] < 150 && $prev_os_time == '')
        			{
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['Speed'] < 100)
        			{
        				$prev_os_time = "";
        			}

        			if ($lat < 0.0 && $lon < 0.0)
					{
					    $lat = $row['Y'];
					    $lon = $row['X'];       
					}
					else 
					{


						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
						$lat = $row['Y'];
					    $lon = $row['X']; 

					}
        			

    				if ($prev_eng_time!= '')
        			{
        				$eng_duration += getDatetimeDifference($prev_eng_time,$row['GpsTime']);
        				$prev_eng_time = $row['GpsTime'];
        			}
        			else
        			{
        				$prev_eng_time = $row['GpsTime'];
        			}
        			
        			if ($prev_mov_time!= '' && $row['Speed'] > 0)
        			{

        				$mov_duration += getDatetimeDifference($prev_mov_time,$row['GpsTime']);
        				$prev_mov_time = $row['GpsTime'];

        			}
        			else if($prev_mov_time == '')
        			{
        				$prev_mov_time = $row['GpsTime'];
        			}
        			if ($prev_idle_time!= '' && $row['Speed'] == 0)
        			{

        				$idle_duration += getDatetimeDifference($prev_idle_time,$row['GpsTime']);
        				$prev_idle_time = $row['GpsTime'];

        			}
        			else if($prev_idle_time == '')
        			{
        				$prev_idle_time = $row['GpsTime'];
        			}
					$lat = $row['Y'];
					$lon = $row['X']; 
        		}
        		else if ($row['Ignition'] == 0)
        		{
        			$prev_eng_time = '';
        			$prev_mov_time = '';
        			$prev_idle_time = '';
        			$prev_os_time = "";
        		} 
        } 
        $result['dis'] = $distance;
        $result['eng_dur'] = $eng_duration;
        $result['mov_dur'] = $mov_duration;
        $result['idle_dur'] = $idle_duration;
        $result['os_dur'] = $os_duration;


		// var_dump($result);
		// die;

        return $result;
        // echo $distance."<br>";
        // echo $eng_duration."<br>";
        // echo $mov_duration."<br>";
        // echo $idle_duration."<br>";
        // echo $os_duration."<br>";
    }
}


function getGeofenceReport($connection,$objectid,$st,$et)
{
	global $total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;
	$motorway_ids = array('N5','M5-ZONE','BEAT-IMDC','BEAT1-N5','BEAT10-N5','BEAT11-N5','BEAT2-N5','BEAT23-M5','BEAT24-M5','BEAT25-M5','BEAT26-M5','BEAT27-M5','BEAT28-M5','BEAT29-M5','BEAT3-N5','BEAT30-M5','BEAT4-N5','BEAT5-N5','BEAT6-N5','BEAT7-N5','BEAT8-N5','BEAT9-N5','SECTOR-M3','SECTOR-M4','SECTOR1-M5','SECTOR1-N5','SECTOR2-M5','SECTOR2-N5','SECTOR3-N5');
	//$username = $_SESSION['username'];
	$fences =array();
    $inside = false;
    $fence = array();
	$fence_key=array();
    // $fence['st'] = "HELLO";
    // var_dump($fence);die;
	// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];

	$distance = 0;
    $driving = 0;
    $idle = 0;
    $os = 0;
    $eng = 0;
    // $fence = 0;



    // $tsql = "SELECT ZSE.ObjectId,ZSE.DateTime,ZSE.ZoneId,ZSE.MessageId,ZSE.Inside,Z.Name FROM tavl.ZoneStateEntries ZSE with (NOLOCK)
	// INNER JOIN tavl.Zone Z ON ZSE.ZoneId = Z.ZoneId
	// WHERE  ZSE.ObjectId = ".$objectid." AND ZSE.DateTime >= '".$st."' AND ZSE.DateTime <= '".$et."' ORDER BY ZoneId";  


	$tsql = "SELECT [WarningId]
		,cw.VehicleId
		,cw.ObjectId
		,cw.MessageText
		,cw.CreationTime
		,cw.Confirmation
		,cw.SourceTime
		,cw.ZoneName
		,cw.GpsTime
		,cw.Speed
		,cw.Altitude
		,cw.X
		,cw.Y
		,cw.Angle
		,cw.Satelites
		,cw.Number
		,cw.ZoneId,
		zs.Inside
		,zs.MessageId 
	FROM [Tracking].[dbo].[ConsoleWarning] cw left join [Tracking].[dbo].ZoneStateEntries zs on zs.id = cw.ZSEID where cw.ObjectId =".$objectid ." 
	and cw.GpsTime >='".$st."'and cw.GpsTime <='".$et."' order by cw.GpsTime Asc"; 
	
	// echo $tsql;
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
    $res = '';
    if ( $stmt )  
    {  


		$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;
		$result = array();
 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	if ($row['Inside'] == 1 && !$inside)
        	{
        		// $fence = ['st' => $row['DateTime'],'m1' => $row['MessageId'],'ZoneId' => $row['ZoneId'],'Name' => $row['Name']];
        		
        		// var_dump($row);
        		$fence['st'] = $row['GpsTime'];
        		 // $fence['m1'] = 
        		// var_dump($fence['m1']);
        		$fence['m1'] = $row['MessageId'];
        		$fence['ZoneId'] = $row['ZoneId'];
        		$fence['Name'] = $row['ZoneName'];
        		//var_dump($fence);die;
    
        		$inside = true;
        	}
        	else if ($row['Inside'] == 0 && $inside)
        	{
				$fence['VehicleId'] = $row['VehicleId'];
        		$fence['et'] = $row['GpsTime'];
        		$fence['m2'] = $row['MessageId'];
        		$fence['ZoneId'] = $row['ZoneId'];
        		$fence['Name'] = $row['ZoneName'];
        		// var_dump($fence);
        		if (count($fence) != NULL)
        			if (array_key_exists('st', $fence) && array_key_exists('et', $fence))
        				array_push($fences, $fence);
        		$fence = array();
        		// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];
    
        		$inside = false;
        	}            
        } 
        $column = array_column($fences, 'st');

		array_multisort($column, SORT_ASC, $fences);

		// var_dump($fences);
		// die;
		$res = '<table>
        <thead>
          <tr>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Date<br/><span class="span">dd/mm/yy hh:mm</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Entry Location 
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Exit Location
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Geo Fence
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Distance<br/><span class="span">Km</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Engine Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
             Driving Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
            <th scope="col" class="border-left bg-primary text-white">
              Stop Idle Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            <th scope="col" class="border-left bg-primary text-white">
              Fence Over Speed Duration<br/><span class="span">hh:mm:ss</span>
            </th>
            
          </tr>
        </thead>
          <tbody id="data">';
        $prev_fence_st = '';
		foreach ($fences as $f)
        	{
        		
        		if (!is_null($f) && !is_null($f['st']) && !is_null($f['et']))
        		{
        			$distance = 0;
					$driving = 0;
					$idle = 0;
					$os = 0;
					$eng = 0;
					$fence = 0;
        		

        		$result = getCompiledDataBwTimestrack($connection,$f['st']->format('Y-m-d H:i:s'),$f['et']->format('Y-m-d H:i:s'),$f['VehicleId']);
				


        		// var_dump($result);

				if ($result != NULL){
        		
					if (array_key_exists('sl', $result) && array_key_exists('el', $result) && $result['dis'] > 0)
					{
						if ($f['st'] != $prev_fence_st)
						{
							$total_distance += $result['dis'];
							$total_eng += $result['eng_dur'];
							$total_driving += $result['mov_dur'];
							$total_idle += $result['idle_dur'];
							$total_os += $result['os_dur'];
							$total_fence += getDatetimeDifference($f['st'],$f['et']); 
							
						}

						if (array_key_exists(trim($f['Name']),$fence_key)){
							$fence_key[trim($f['Name'])]+=1;
						}
						else{
							$fence_key[trim($f['Name'])] = 1;
						}
						$prev_fence_st = $f['st'];
						$res .= '<tr><td>'.$f['st']->format('d/m/Y h:i A').'</td><td>'.$f['et']->format('d/m/Y h:i A').'</td><td>'.getGeocodedLocation($result['sl'][0],$result['sl'][1]).'</td><td>'.getGeocodedLocation($result['el'][0],$result['el'][1]).'</td><td>'.$f['Name'].'</td><td>'.round($result['dis'],2).'</td><td>'.seconds2human($result['eng_dur']).'</td><td>'.seconds2human($result['mov_dur']).'</td><td>'.seconds2human($result['idle_dur']).'</td><td>'.seconds2human(getDatetimeDifference($f['st'],$f['et'])).'</td><td>'.seconds2human($result['os_dur']).'</td></tr>';
					
					}
				}
			    
			    }
        		
        	}
		
		$output=array();
		$res .= '</tbody></table>';
		$output['res'] = $res;
		$output['fence_key'] = $fence_key;
		// echo $res;
		// die;
       	return $output;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}



// SC RYK/Khanpur
function isPointInPolygonSC($point, $polygon) {
    
	$x = $point[0];
    $y = $point[1];
    $inside = false;
    $numPoints = count($polygon);

    for ($i = 0, $j = $numPoints - 1; $i < $numPoints; $j = $i++) {
        $xi = $polygon[$i][0];
        $yi = $polygon[$i][1];
        $xj = $polygon[$j][0];
        $yj = $polygon[$j][1];

        // Check if point is exactly on a boundary (fix for edge cases)
        if (($x == $xi && $y == $yi) || ($x == $xj && $y == $yj)) {
            return true;
        }

        // Improved intersection calculation to avoid precision issues
        if ((($yi > $y) != ($yj > $y)) &&
            ($x < ($xj - $xi) * ($y - $yi) / max(($yj - $yi), 0.0000001) + $xi)) {
            $inside = !$inside;
        }
    }

    return $inside;
}
function ccw($A, $B, $C) {
    return ($C[1] - $A[1]) * ($B[0] - $A[0]) > ($B[1] - $A[1]) * ($C[0] - $A[0]);
}

function segmentsIntersect($A, $B, $C, $D) {
    return (ccw($A, $C, $D) != ccw($B, $C, $D)) && (ccw($A, $B, $C) != ccw($A, $B, $D));
}
function polygonsIntersect($polygon1, $polygon2) {
    $count1 = count($polygon1);
    $count2 = count($polygon2);

    for ($i = 0; $i < $count1; $i++) {
        $a1 = $polygon1[$i];
        $a2 = $polygon1[($i + 1) % $count1];

        for ($j = 0; $j < $count2; $j++) {
            $b1 = $polygon2[$j];
            $b2 = $polygon2[($j + 1) % $count2];

            if (segmentsIntersect($a1, $a2, $b1, $b2)) {
                return true;
            }
        }
    }

    return false;
}


// Function to calculate distance between two polygons
function polygonDistance($polygon1, $polygon2) {
    // Parse GeoJSON to GeoPHP geometry objects
    $polygon1 = geoPHP::load($polygon1, 'geojson');
    $polygon2 = geoPHP::load($polygon2, 'geojson');

    // Get the centroids of both polygons
    $centroid1 = $polygon1->getCentroid();
    $centroid2 = $polygon2->getCentroid();


    // Calculate the distance between the centroids (in degrees)
    $distance = $centroid1->distance($centroid2);

    return $distance;
}


function polygonEnterCount($connection_tracking, $connection_crm, $fleetId, $vehicle_id, $start_time, $end_time, $dates) {
    // 1. Fetch polygons
    $query = "SELECT [Name], [PolygonList] 
              FROM [ERP_Tracking].[dbo].[FLeet_PolygoneZone] 
              WHERE Fleetid = ?";
    $stmt = sqlsrv_query($connection_crm, $query, [$fleetId]);

    $polygons = [];
    if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $coords = json_decode($row['PolygonList'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $polygons[$row['Name']] = $coords;
            }
        }
        sqlsrv_free_stmt($stmt);
    }

    if (!isset($polygons['Procon engineering'])) {
        return [];
    }

    // 2. Build track query
    $sub_query = "";
    $params = [];
    $count = count($dates);

    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

        if ($i == 0) {
            if ($count == 1) {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                              FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                              WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ?
                              ORDER BY GpsTime ASC";
                $params = array_merge($params, [$vehicle_id, $start_time, $end_time]);
            } else {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                              FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                              WHERE V_Id = ? AND GpsTime >= ? UNION";
                $params = array_merge($params, [$vehicle_id, $start_time]);
            }
        } elseif ($i == $count - 1) {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                            FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                            WHERE V_Id = ? AND GpsTime <= ?
                            ORDER BY GpsTime ASC";
            $params = array_merge($params, [$vehicle_id, $end_time]);
        } else {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                            FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                            WHERE V_Id = ? UNION";
            $params = array_merge($params, [$vehicle_id]);
        }
    }

    $stmt = sqlsrv_query($connection_tracking, $sub_query, $params);
    if (!$stmt) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 3. Tracking logic
    $result = [];
    $state = [
        'atProcon' => false,
        'lastProconExit' => null,
        'activePolygon' => null
    ];
    $prev = ['lat' => null, 'lon' => null, 'time' => null];

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
        $lat = $row['Y'];
        $lon = $row['X'];
        $gps_time = $row['GpsTime'];

        $insideProcon = IsPointInPolygon2($polygons['Procon engineering'], $lat, $lon);

        // entering Procon
        if ($insideProcon && !$state['atProcon']) {
            $state['atProcon'] = true;
        }

        // leaving Procon
        if (!$insideProcon && $state['atProcon']) {
            $state['atProcon'] = false;
            $state['lastProconExit'] = $gps_time;
            $state['activePolygon'] = null; // reset
        }

        // After leaving Procon → check destination
        if ($state['lastProconExit']) {
            foreach ($polygons as $pname => $coords) {
                if ($pname === 'Procon engineering') continue;

                if (IsPointInPolygon2($coords, $lat, $lon)) {
                    if (!isset($result[$pname])) {
                        $result[$pname] = [
                            'polygon_name' => $pname,
                            'count' => 0,
                            'distance' => 0.0,
                            'mov_duration' => 0,
							'idle_duration' => 0
                        ];
                    }
                    $result[$pname]['count']++;
                    $state['activePolygon'] = $pname;

                    // reset Procon cycle
                    $state['lastProconExit'] = null;
                    break;
                }
            }
        }

        // ---- Distance & moving duration (only if active polygon) ----
        if ($prev['lat'] !== null && $state['activePolygon']) {
            $dist = getDistance($prev['lat'], $prev['lon'], $lat, $lon);

            $pname = $state['activePolygon'];
            $result[$pname]['distance'] += $dist;

            if ($row['Ignition'] == 1 && $prev['time']) {
				if($row['Speed'] > 5) {
					$diff = $gps_time->getTimestamp() - $prev['time']->getTimestamp();
					if ($diff > 0) {
						$result[$pname]['mov_duration'] += $diff;
					}
				}else{
					$diff = $gps_time->getTimestamp() - $prev['time']->getTimestamp();
					if ($diff > 0) {
						$result[$pname]['idle_duration'] += $diff;
					}
				}
            }
        }

        $prev = ['lat' => $lat, 'lon' => $lon, 'time' => $gps_time];
    }

    sqlsrv_free_stmt($stmt);

    // 4. Format output
    $output = [];
    foreach ($result as $pdata) {
        $output[] = [
            "polygon_name" => $pdata['polygon_name'],
            "count"        => $pdata['count'],
            "distance"     => round($pdata['distance'], 2),
            "mov_duration" => secondsToHMS($pdata['mov_duration']),
			"idle_duration" => secondsToHMS($pdata['idle_duration']),
        ];
    }

	// echo json_encode($output);
	// die;
    return $output;
}

function secondsToHMS($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    return sprintf("%02d:%02d:%02d", $hours, $minutes, $secs);
}


function polygonEnterCountWeekly($connection_tracking, $connection_crm, $fleetId, $vehicle_id, $start_time, $end_time, $dates) {
    // 1. Fetch polygons
    $query = "SELECT [Name], [PolygonList] 
              FROM [ERP_Tracking].[dbo].[FLeet_PolygoneZone] 
              WHERE Fleetid = ?";
    $stmt = sqlsrv_query($connection_crm, $query, [$fleetId]);

    $polygons = [];
    if ($stmt) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $coords = json_decode($row['PolygonList'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $polygons[$row['Name']] = $coords;
            }
        }
        sqlsrv_free_stmt($stmt);
    }

    if (!isset($polygons['Procon engineering'])) {
        return [];
    }

    // 2. Build track query
    $sub_query = "";
    $params = [];
    $count = count($dates);

    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];

        if ($i == 0) {
            if ($count == 1) {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                              FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                              WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ?
                              ORDER BY GpsTime ASC";
                $params = array_merge($params, [$vehicle_id, $start_time, $end_time]);
            } else {
                $sub_query = "SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                              FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                              WHERE V_Id = ? AND GpsTime >= ? UNION";
                $params = array_merge($params, [$vehicle_id, $start_time]);
            }
        } elseif ($i == $count - 1) {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                            FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                            WHERE V_Id = ? AND GpsTime <= ?
                            ORDER BY GpsTime ASC";
            $params = array_merge($params, [$vehicle_id, $end_time]);
        } else {
            $sub_query .= " SELECT V_Id, GpsTime, Y, X, Ignition,Speed
                            FROM [Tracking].[dbo].[$tdate] WITH(nolock)
                            WHERE V_Id = ? UNION";
            $params = array_merge($params, [$vehicle_id]);
        }
    }

    $stmt = sqlsrv_query($connection_tracking, $sub_query, $params);
    if (!$stmt) {
        die(print_r(sqlsrv_errors(), true));
    }

    // 1. Shift timing
	$shiftStart = new DateTime("08:00:00");
	$shiftEnd   = new DateTime("16:30:00");

	// 3. Tracking logic
	$result = [];
	$state = [
		'atProcon' => false,
		'lastProconExit' => null,
		'activePolygon' => null
	];
	$prev = ['lat' => null, 'lon' => null, 'time' => null, 'ign' => null, 'speed' => null];

	while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

		$lat = $row['Y'];
		$lon = $row['X'];
		$gps_time = $row['GpsTime'];
		$ignition = $row['Ignition'];
		$speed = $row['Speed'];
		$gpsTimeOnly = new DateTime($gps_time->format("H:i:s"));


		// Check if point is inside or outside shift time
		$isOvertime = ($gpsTimeOnly < $shiftStart || $gpsTimeOnly > $shiftEnd);
		// echo $gpsTimeOnly->format('H:i:s') . " - " . ($isOvertime ? "Overtime" : "Normal") . "\n";

		$insideProcon = IsPointInPolygon2($polygons['Procon engineering'], $lat, $lon);

		// entering Procon
		if ($insideProcon && !$state['atProcon']) {
			$state['atProcon'] = true;
		}

		// leaving Procon
		if (!$insideProcon && $state['atProcon']) {
			$state['atProcon'] = false;
			$state['lastProconExit'] = $gps_time;
			$state['activePolygon'] = null;
		}

		// check destination after leaving Procon
		if ($state['lastProconExit']) {
			foreach ($polygons as $pname => $coords) {
				if ($pname === 'Procon engineering') continue;

				if (IsPointInPolygon2($coords, $lat, $lon)) {

					if (!isset($result[$pname])) {
						$result[$pname] = [
							'polygon_name' => $pname,
							'count' => 0,
							'distance' => 0.0,
							'mov_duration' => 0,
							'idle_duration' => 0,
							'overtime_distance' => 0.0,
							'overtime_mov_dur' => 0,
							'overtime_idle_dur' => 0,
						];
					}

					$result[$pname]['count']++;
					$state['activePolygon'] = $pname;

					// reset Procon cycle
					$state['lastProconExit'] = null;
					break;
				}
			}
		}

		// ---- Distance & durations ----
		if ($prev['lat'] !== null && $state['activePolygon']) {

			$dist = getDistance($prev['lat'], $prev['lon'], $lat, $lon);
			$pname = $state['activePolygon'];

			$timeDiff = $gps_time->getTimestamp() - $prev['time']->getTimestamp();
			if ($timeDiff < 0) $timeDiff = 0;

			// NORMAL distance
			if (!$isOvertime) {
				$result[$pname]['distance'] += $dist;
			} 
			// OVERTIME distance
			else {
				$result[$pname]['overtime_distance'] += $dist;
			}

			// MOVING duration
			if ($ignition == 1 && $speed > 5) {
				if (!$isOvertime) {
					$result[$pname]['mov_duration'] += $timeDiff;
				} else {
					$result[$pname]['overtime_mov_dur'] += $timeDiff;
				}
			}

			// IDLE duration
			if ($ignition == 1 && $speed <= 5) {
				if (!$isOvertime) {
					$result[$pname]['idle_duration'] += $timeDiff;
				} else {
					$result[$pname]['overtime_idle_dur'] += $timeDiff;
				}
			}
		}

		// Save last row
		$prev = [
			'lat' => $lat,
			'lon' => $lon,
			'time' => $gps_time,
			'ign' => $ignition,
			'speed' => $speed
		];
	}

	sqlsrv_free_stmt($stmt);

	// 4. Format output
	$output = [];
	foreach ($result as $pdata) {
		$output[] = [
			"polygon_name"        => $pdata['polygon_name'],
			"count"               => $pdata['count'],
			"distance"            => round($pdata['distance'], 2),
			"mov_duration"        => secondsToHMS($pdata['mov_duration']),
			"idle_duration"       => secondsToHMS($pdata['idle_duration']),
			"overtime_distance"   => round($pdata['overtime_distance'], 2),
			"overtime_mov_dur"    => secondsToHMS($pdata['overtime_mov_dur']),
			"overtime_idle_dur"   => secondsToHMS($pdata['overtime_idle_dur']),
		];
	}


	// echo json_encode($output);
	// die;
    return $output;
}

function hmsToSeconds($hms) {
    list($h, $m, $s) = explode(":", $hms);
    return $h * 3600 + $m * 60 + $s;
}


function IsPointInPolygon2($polygon, $lat, $lon) {
    $inside = false;
    $j = count($polygon) - 1;
    for ($i = 0; $i < count($polygon); $i++) {
        $xi = $polygon[$i][0];
        $yi = $polygon[$i][1];
        $xj = $polygon[$j][0];
        $yj = $polygon[$j][1];

        $intersect = (($yi > $lat) != ($yj > $lat)) &&
            ($lon < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-9) + $xi);
        if ($intersect) {
            $inside = !$inside;
        }
        $j = $i;
    }
    return $inside;
}


function getVehicleDetails_list($connection, $objectid) {
	$detail =array();
	 // echo "OK";die;
	$tsql = "SELECT vd.OBJECTID ,  vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , 
			vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,
			vd.BRANCH_NAME,vd.FatherName,vd.CellNo,v.PETROL_AVG,v.DIESAL_AVG,v.CNG_AVG
		FROM VehiclesDetails  vd  with (NOLOCK)  inner join VEHICLES v  with (NOLOCK) on v.OBJECTIDINT = vd.OBJECTIDINT
		WHERE vd.OBJECTID in ($objectid)";  
 
	 /* Execute the query. */  
	// echo $tsql;
	// die;
	$params=array($objectid);
	// $detail['REG'] = '-';
	// 		$detail['MAKE'] = '-';
	// 		$detail['MODEL'] = '-';
	// 		$detail['YEAR'] = '-';
	// 		$detail['COLOR'] ='-';
	// 		$detail['ENG'] ='-';
	// 		$detail['CHS'] ='-';
	// 		$detail['CN'] = '-';
	// 		$detail['DOI'] = '-';
	// 		$detail['CORP_BRANCH'] ='-';
	// 		$detail['FatherName'] = '-';
	// 		$detail['CellNo'] = '-';
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{   
		while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		{
			// print_r($row);
			$detail[ $row['OBJECTID']]['REG'] = $row['Vehicle_RegistrationNo'];
			$detail[ $row['OBJECTID']]['MAKE'] = $row['Vehicle_Make'];
			$detail[ $row['OBJECTID']]['MODEL'] = $row['Vehicle_Model'];
			$detail[ $row['OBJECTID']]['YEAR'] = $row['Vehicle_Year'];
			$detail[ $row['OBJECTID']]['COLOR'] = $row['Vehicle_Color'];
			$detail[ $row['OBJECTID']]['ENG'] = $row['Vehicle_EngineNo'];
			$detail[ $row['OBJECTID']]['CHS'] = $row['Vehicle_ChasisNo'];
			$detail[ $row['OBJECTID']]['CN'] = $row['CustomerName'];
			$detail[ $row['OBJECTID']]['DOI'] = $row['Vehicle_DateOfInstallation'];
			$detail[ $row['OBJECTID']]['CORP_BRANCH'] = $row['BRANCH_NAME'];
			$detail[ $row['OBJECTID']]['FatherName'] = $row['FatherName'];
			$detail[ $row['OBJECTID']]['CellNo'] = $row['CellNo'];
			$detail[ $row['OBJECTID']]['PETROL_AVG'] = $row['PETROL_AVG'];
			$detail[ $row['OBJECTID']]['DIESAL_AVG'] = $row['DIESAL_AVG'];
			$detail[ $row['OBJECTID']]['CNG_AVG'] = $row['CNG_AVG'];
		}  
		return $detail;
	}   
	else   
	{  
		echo "Error in statement execution.\n";  
		die( print_r( sqlsrv_errors(), true));  
	}  
 }



function geofence_report_test($connection, $connection_crm, $connection_tavl, $objectid, $start_time, $end_time, $vehicle_id, $dates, $FleetId, $vehicle_number) {
    $s = explode(" ", $start_time);					
    $e = explode(" ", $end_time);
    $inside_fence_list = array();
    $count = count($dates);
    $sub_query = "";
    $params = array();
    $data = array();

    // Get zones for the fleet
    $zoneQuery = "SELECT [Name], [PolygonList] FROM [ERP_Tracking].[dbo].[FLeet_PolygoneZone] WHERE Fleetid = ?";
    $stmt1 = sqlsrv_query($connection_tavl, $zoneQuery, array($FleetId));
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zoneName = $row['Name'];
        $polygonPoints = json_decode($row['PolygonList'], true);
        $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
    }

	
    // Build the tracking data query dynamically
    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
        if ($i == 0 && $count == 1) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $start_time, $end_time);
        } elseif ($i == 0) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? UNION ";
            array_push($params, $vehicle_id, $start_time);
        } elseif ($i == $count - 1) {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $end_time);
        } else {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? UNION ";
            array_push($params, $vehicle_id);
        }
    }

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);

    if ($stmt && sqlsrv_execute($stmt)) {
        $vehicle_zone_tracker = [];
        $inactivity_start = null; // NEW: For tracking inactivity
        $last_inactive_time = null;

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $vehicleCoords = [(float)$row['X'], (float)$row['Y']];
            $gpsTime = $row['GpsTime'];
            $vehicleKey = $vehicle_number;
            $is_stationary = ($row['Speed'] == 0 && $row['Ignition'] == 0);

            // Get current zone
            $currentZone = null;
            foreach ($zones as $zone) {
                if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
                    $currentZone = $zone['name'];
                    break;
                }
            }

            // Inactivity logic start
            if ($is_stationary) {
                if ($inactivity_start === null) {
                    $inactivity_start = $gpsTime;
                }
                $last_inactive_time = $gpsTime;
            } else {
                if ($inactivity_start !== null && $last_inactive_time !== null) {
                    $inactivity_duration = $last_inactive_time->getTimestamp() - $inactivity_start->getTimestamp();
					if ($inactivity_duration >= 3600) {
						$formatted_duration = gmdate("H:i:s", $inactivity_duration);
						$data[] = [
							'zone' => getGeocodedLocation($row['Y'],$row['X']),
							'entry_time' => '-',
							'exit_time' => '-',
							'duration' => '',
							'status' => "Vehicle $vehicle_number did not move for $formatted_duration"
						];
					}
                }
                $inactivity_start = null;
                $last_inactive_time = null;
            }
            // Inactivity logic end

            // Initialize zone tracker
            if (!isset($vehicle_zone_tracker[$vehicleKey])) {
                $vehicle_zone_tracker[$vehicleKey] = [
                    'last_zone' => null,
                    'entry_time' => null
                ];
            }

            $lastZone = $vehicle_zone_tracker[$vehicleKey]['last_zone'];
            $entryTime = $vehicle_zone_tracker[$vehicleKey]['entry_time'];

            // Entry
            if ($lastZone === null && $currentZone !== null) {
                $vehicle_zone_tracker[$vehicleKey]['last_zone'] = $currentZone;
                $vehicle_zone_tracker[$vehicleKey]['entry_time'] = $gpsTime;

            // Exit
            } elseif ($lastZone !== null && $currentZone === null) {
                $exitTime = $gpsTime;
                $timeInZone = $exitTime->getTimestamp() - $entryTime->getTimestamp();

                if ($timeInZone >= 120) {
                    $data[] = [
                        'zone' => $lastZone,
                        'entry_time' => $entryTime->format('Y-m-d H:i:s'),
                        'exit_time' => $exitTime->format('Y-m-d H:i:s'),
                        'duration' => gmdate("H:i:s", $timeInZone),
                        'location' => $row['Y'] . ',' . $row['X'],
						'status' =>'-'
                    ];
                }

                $vehicle_zone_tracker[$vehicleKey] = [
                    'last_zone' => null,
                    'entry_time' => null
                ];

            // Zone switch
            } elseif ($lastZone !== null && $currentZone !== null && $lastZone !== $currentZone) {
                $exitTime = $gpsTime;
                $timeInZone = $exitTime->getTimestamp() - $entryTime->getTimestamp();

                if ($timeInZone >= 120) {
                    $data[] = [
                        'zone' => $lastZone,
                        'entry_time' => $entryTime->format('Y-m-d H:i:s'),
                        'exit_time' => $exitTime->format('Y-m-d H:i:s'),
                        'duration' => gmdate("H:i:s", $timeInZone),
                        'location' => $row['Y'] . ',' . $row['X'],
						'status' =>'-'
                    ];
                }

                $vehicle_zone_tracker[$vehicleKey]['last_zone'] = $currentZone;
                $vehicle_zone_tracker[$vehicleKey]['entry_time'] = $gpsTime;
            }
        }

        // Final inactivity check after loop ends
        if ($inactivity_start !== null && $last_inactive_time !== null) {
            $inactivity_duration = $last_inactive_time->getTimestamp() - $inactivity_start->getTimestamp();
			if ($inactivity_duration >= 3600) {
				$formatted_duration = gmdate("H:i:s", $inactivity_duration);
				$data[] = [
					'zone' => getGeocodedLocation($row['Y'],$row['X']),
					'entry_time' => '-',
					'exit_time' => '-',
					'duration' => '',
					'status' => "Vehicle $vehicle_number did not move for $formatted_duration"
				];
			}
        }
    }

    return $data;
}

function haversineDistance($lat1, $lon1, $lat2, $lon2) {
    $earth_radius = 6371; // Radius in km

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earth_radius * $c;
}

function lucktextile_Geofence($connection, $connection_crm, $connection_tavl, $objectid, $start_time, $end_time, $vehicle_id, $dates, $FleetId, $vehicle_number){
	

	
	$s = explode(" ", $start_time);					
    $e = explode(" ", $end_time);
    $count = count($dates);
    $params = array();
    $sub_query = "";

	
    // Get zones for the fleet
    $zoneQuery = " SELECT 
                z.Name,
                '[' + STRING_AGG('[' + CAST(pz.X AS VARCHAR) + ', ' + CAST(pz.Y AS VARCHAR) + ']', ', ') + ']' AS PolygonList,
                z.Fleetid,
                PZA.vehicle_id,
                z.ZoneId,
                v.VEH_REG,
				v.OBJECTIDINT
            FROM dbo.Fleetzone AS z
            INNER JOIN dbo.PolygonZone AS pz ON pz.FleetZoneId = z.ZoneId
            INNER JOIN dbo.FleetZoneAssigned as PZA on PZA.route_id = z.ZoneId
            INNER JOIN dbo.VEHICLES as v on v.V_ID = PZA.vehicle_id
            WHERE PZA.vehicle_id = ?
            GROUP BY z.Name, z.Fleetid, PZA.vehicle_id, z.ZoneId, v.VEH_REG,v.OBJECTIDINT";
    $stmt1 = sqlsrv_query($connection_crm, $zoneQuery, array($vehicle_id));
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zoneName = $row['Name'];
        $polygonPoints = json_decode($row['PolygonList'], true);
        $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
    }

	// var_dump($zones);
	// die;

	for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
        if ($i == 0 && $count == 1) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $start_time, $end_time);
        } elseif ($i == 0) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? UNION ";
            array_push($params, $vehicle_id, $start_time);
        } elseif ($i == $count - 1) {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $end_time);
        } else {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? UNION ";
            array_push($params, $vehicle_id);
        }
    }

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    $trips = [];
    $data = [];
	$currentZoneName = null;
			
    if ($stmt && sqlsrv_execute($stmt)) {
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			$vehicleCoords = [(float)$row['X'], (float)$row['Y']];
			$gpsTime = $row['GpsTime'];
			foreach ($zones as $zone) {
				if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
					$currentZoneName = $zone['name'];
					echo $currentZone;
					die;
					break;
				}
			}

		}
	}


}

function geofence_report_test1($connection, $connection_crm, $connection_tavl, $objectid, $start_time, $end_time, $vehicle_id, $dates, $FleetId, $vehicle_number) {
    $s = explode(" ", $start_time);					
    $e = explode(" ", $end_time);
    $count = count($dates);
    $params = array();
    $sub_query = "";

    // Get zones for the fleet
    $zoneQuery = "SELECT [Name], [PolygonList] FROM [ERP_Tracking].[dbo].[FLeet_PolygoneZone] WHERE Fleetid = ?";
    $stmt1 = sqlsrv_query($connection_tavl, $zoneQuery, array($FleetId));
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zoneName = $row['Name'];
        $polygonPoints = json_decode($row['PolygonList'], true);
        $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
    }
	// var_dump($zones);
	// die;

    // Build the tracking data query dynamically
    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
        if ($i == 0 && $count == 1) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $start_time, $end_time);
        } elseif ($i == 0) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? UNION ";
            array_push($params, $vehicle_id, $start_time);
        } elseif ($i == $count - 1) {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $end_time);
        } else {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? UNION ";
            array_push($params, $vehicle_id);
        }
    }

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    $trips = [];
    $data = [];

    if ($stmt && sqlsrv_execute($stmt)) {
        $last_zone = null;
        $last_time = null;
        $last_coords = null;
        $total_distance = 0;



while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $vehicleCoords = [(float)$row['X'], (float)$row['Y']];
    $gpsTime = $row['GpsTime'];

    // Get current zone
    $currentZone = null;
    foreach ($zones as $zone) {
        if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
            $currentZone = $zone['name'];
            break;
        }
    }

    // If entering a new zone (and it's not null)
    if ($currentZone !== null && $currentZone !== $last_zone) {
        if ($last_zone !== null) {
            // To or from Lucky Textile
            if (
                ($last_zone !== 'Lucky Textile Mills Ltd' && $currentZone === 'Lucky Textile Mills Ltd') || 
                ($last_zone === 'Lucky Textile Mills Ltd' && $currentZone !== 'Lucky Textile Mills Ltd')
            ) {
                $distance = haversineDistance(
                    $last_coords[1], $last_coords[0],
                    $vehicleCoords[1], $vehicleCoords[0]
                );

                $trips[] = [
                    'from_zone' => $last_zone,
                    'from_time' => $last_time->format('Y-m-d H:i:s'),
                    'to_zone' => $currentZone,
                    'to_time' => $gpsTime->format('Y-m-d H:i:s'),
                    'distance_km' => round($distance, 2)
                ];

                $total_distance += $distance;
                
                // ONLY update last_zone after recording a trip
                $last_zone = $currentZone;
                $last_time = $gpsTime;
                $last_coords = $vehicleCoords;
            }
            // If no trip recorded, DON'T update $last_zone
        } else {
            // First zone entry - initialize tracking
            $last_zone = $currentZone;
            $last_time = $gpsTime;
            $last_coords = $vehicleCoords;
        }
    } elseif ($currentZone !== null && $currentZone === $last_zone) {
        // Still in same zone - update time/coords for accuracy
        $last_time = $gpsTime;
        $last_coords = $vehicleCoords;
    }
}
        // Format the trips into round-trip rows
        for ($i = 0; $i < count($trips); $i += 2) {
            $trip1 = $trips[$i];
            $trip2 = $trips[$i + 1] ?? null;

            $row = [
                'vehicle_number' => $vehicle_number,
                'source_zone_1' => $trip1['from_zone'],
                'source_time_1' => $trip1['from_time'],
                'dest_zone_1'   => $trip1['to_zone'],
                'dest_time_1'   => $trip1['to_time'],
                'km_1'          => $trip1['distance_km'],
            ];

            if ($trip2) {
                $row['source_zone_2'] = $trip2['from_zone'];
                $row['source_time_2'] = $trip2['from_time'];
                $row['dest_zone_2']   = $trip2['to_zone'];
                $row['dest_time_2']   = $trip2['to_time'];
                $row['km_2']          = $trip2['distance_km'];
                $row['total_km'] = round($trip1['distance_km'] + $trip2['distance_km'], 2);
            } else {
                $row['source_zone_2'] = '-';
                $row['source_time_2'] = '-';
                $row['dest_zone_2']   = '-';
                $row['dest_time_2']   = '-';
                $row['km_2']          = '-';
                $row['total_km']      = $trip1['distance_km'];
            }

            $data[] = $row;
        }

        // Add Grand Total at the end
        // $data[] = [
        //     'vehicle_number' => $vehicle_number,
        //     'source_zone_1' => '',
        //     'source_time_1' => '',
        //     'dest_zone_1' => '',
        //     'dest_time_1' => '',
        //     'km_1' => '',
        //     'source_zone_2' => '',
        //     'source_time_2' => '',
        //     'dest_zone_2' => '',
        //     'dest_time_2' => '',
        //     'km_2' => '',
        //     'total_km' => 'Grand Total: ' . round($total_distance, 2) . ' km'
        // ];
    }

	if (empty($data)) {
        $data[] = [
            'vehicle_number' => $vehicle_number,
            'source_zone_1' => '-',
            'source_time_1' => '-',
            'dest_zone_1' => '-',
            'dest_time_1' => '-',
            'km_1' => '-',
            'source_zone_2' => '-',
            'source_time_2' => '-',
            'dest_zone_2' => '-',
            'dest_time_2' => '-',
            'km_2' => '-',
            'total_km' => '-'
        ];
    }
	
    return $data;

}


function geofence_report_with_duration($connection,$connection_crm, $connection_tavl, $objectid, $start_time, $end_time, $vehicle_id, $dates, $FleetId, $vehicle_number) {
    $s = explode(" ", $start_time);					
    $e = explode(" ", $end_time);
    $count = count($dates);
    $params = array();
    $sub_query = "";

    // Get zones for the fleet
    $zoneQuery = "SELECT [Name], [PolygonList] FROM [ERP_Tracking].[dbo].[FLeet_PolygoneZone] WHERE Fleetid = ?";
    $stmt1 = sqlsrv_query($connection_crm, $zoneQuery, array($FleetId));
    $zones = [];
    while ($row = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_ASSOC)) {
        $zoneName = $row['Name'];
        $polygonPoints = json_decode($row['PolygonList'], true);
        $zones[] = ['name' => $zoneName, 'polygon' => $polygonPoints];
    }
	
	// var_dump($zones);
	// die;
    // Build the tracking data query dynamically
    for ($i = 0; $i < $count; $i++) {
        $d1 = explode("-", $dates[$i]);
        $tdate = "TrackData" . $d1[0] . $d1[1] . $d1[2];
        if ($i == 0 && $count == 1) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $start_time, $end_time);
        } elseif ($i == 0) {
            $sub_query = "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime >= ? UNION ";
            array_push($params, $vehicle_id, $start_time);
        } elseif ($i == $count - 1) {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? AND GpsTime <= ? ORDER BY GpsTime ASC";
            array_push($params, $vehicle_id, $end_time);
        } else {
            $sub_query .= "SELECT * FROM [Tracking].[dbo].[$tdate] WITH(NOLOCK) WHERE V_Id = ? UNION ";
            array_push($params, $vehicle_id);
        }
    }

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    $data = [];

    if ($stmt && sqlsrv_execute($stmt)) {
        $last_zone = null;
        $last_coords = null;
        $zoneEntryTime = null;
        $zoneDistance = 0;
        $totalStay = 0;
        $totalKm = 0;

        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $vehicleCoords = [(float)$row['X'], (float)$row['Y']];
            $gpsTime = $row['GpsTime'];

            // Detect current zone
            $currentZone = null;
            foreach ($zones as $zone) {
                if (isPointInPolygonSC($vehicleCoords, $zone['polygon'])) {
                    $currentZone = $zone['name'];
                    break;
                }
            }

            // Zone change (exit old → enter new)
            if ($currentZone !== $last_zone) {
                if ($last_zone !== null && $zoneEntryTime !== null) {
                    // Calculate stay duration
                    $duration = $gpsTime->diff($zoneEntryTime);
                    $minutes = ($duration->h * 60) + $duration->i + ($duration->s / 60);

                    $data[] = [
                        'vehicle_number' => $vehicle_number,
                        'zone'           => $last_zone,
                        'entry_time'     => $zoneEntryTime->format('Y-m-d H:i:s'),
                        'exit_time'      => $gpsTime->format('Y-m-d H:i:s'),
                        'duration_min'   => round($minutes, 2),
                        'distance_km'    => round($zoneDistance, 2),
                    ];

                    $totalStay += $minutes;
                    $totalKm   += $zoneDistance;
                }

                // Reset trackers for new zone
                $zoneEntryTime = $gpsTime;
                $zoneDistance = 0;
            } else {
                // Still inside same zone → accumulate distance
                if ($last_coords !== null) {
                    $zoneDistance += haversineDistance(
                        $last_coords[1], $last_coords[0],
                        $vehicleCoords[1], $vehicleCoords[0]
                    );
                }
            }

            $last_zone = $currentZone;
            $last_coords = $vehicleCoords;
        }

        // Finalize if still in zone at end_time
        if ($last_zone !== null && $zoneEntryTime !== null) {

			// make sure both are DateTime objects
			if (!($zoneEntryTime instanceof DateTime)) {
				$zoneEntryTime = new DateTime($zoneEntryTime);
			}
			if (!($end_time instanceof DateTime)) {
				$end_time = new DateTime($end_time);
			}
		
			$duration = $end_time->diff($zoneEntryTime);
			$minutes = ($duration->h * 60) + $duration->i + ($duration->s / 60);
		
			$data[] = [
				'vehicle_number' => $vehicle_number,
				'zone'           => $last_zone,
				'entry_time'     => $zoneEntryTime->format('Y-m-d H:i:s'),
				'exit_time'      => $end_time->format('Y-m-d H:i:s'),
				'duration_min'   => round($minutes, 2),
				'distance_km'    => round($zoneDistance, 2),
			];
		
			$totalStay += $minutes;
			$totalKm   += $zoneDistance;
		}

        // Add daily totals
        $data[] = [
            'vehicle_number' => $vehicle_number,
            'zone'           => '-',
            'entry_time'     => '',
            'exit_time'      => '',
            'duration_min'   => round($totalStay, 2),
            'distance_km'    => round($totalKm, 2),
        ];
    }

    return $data;
}


function getGeofenceReportsummary($connection,$objectid,$st,$et)
{
	global $total_distance, $total_driving, $total_idle, $total_os, $total_eng, $total_fence;
	$motorway_ids = array('N5','M5-ZONE','BEAT-IMDC','BEAT1-N5','BEAT10-N5','BEAT11-N5','BEAT2-N5','BEAT23-M5','BEAT24-M5','BEAT25-M5','BEAT26-M5','BEAT27-M5','BEAT28-M5','BEAT29-M5','BEAT3-N5','BEAT30-M5','BEAT4-N5','BEAT5-N5','BEAT6-N5','BEAT7-N5','BEAT8-N5','BEAT9-N5','SECTOR-M3','SECTOR-M4','SECTOR1-M5','SECTOR1-N5','SECTOR2-M5','SECTOR2-N5','SECTOR3-N5');
	//$username = $_SESSION['username'];
	$fences =array();
    $inside = false;
    $fence = array();
	$fence_key=array();
    // $fence['st'] = "HELLO";
    // var_dump($fence);die;
	// $fence = ['et' => NULL,'m2' => NULL,'st' => NULL,'m1' => NULL,'ZoneId' => NULL,'Name' => NULL];

	$distance = 0;
    $driving = 0;
    $idle = 0;
    $os = 0;
    $eng = 0;
    // $fence = 0;



    // $tsql = "SELECT ZSE.ObjectId,ZSE.DateTime,ZSE.ZoneId,ZSE.MessageId,ZSE.Inside,Z.Name FROM tavl.ZoneStateEntries ZSE with (NOLOCK)
	// INNER JOIN tavl.Zone Z ON ZSE.ZoneId = Z.ZoneId
	// WHERE  ZSE.ObjectId = ".$objectid." AND ZSE.DateTime >= '".$st."' AND ZSE.DateTime <= '".$et."' ORDER BY ZoneId";  


	$tsql = "SELECT [WarningId]
		,cw.VehicleId
		,cw.ObjectId
		,cw.MessageText
		,cw.CreationTime
		,cw.Confirmation
		,cw.SourceTime
		,cw.ZoneName
		,cw.GpsTime
		,cw.Speed
		,cw.Altitude
		,cw.X
		,cw.Y
		,cw.Angle
		,cw.Satelites
		,cw.Number
		,cw.ZoneId,
		zs.Inside
		,zs.MessageId 
	FROM [Tracking].[dbo].[ConsoleWarning] cw left join [Tracking].[dbo].ZoneStateEntries zs on zs.id = cw.ZSEID where cw.ObjectId =".$objectid ." 
	and cw.GpsTime >='".$st."'and cw.GpsTime <='".$et."' order by cw.GpsTime Asc"; 
	
	// echo $tsql;
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
    $res = '';
    if ( $stmt )  
    {  


		$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;
		$result = array();
		$res = '<table>
			<thead>
			<tr>
				<th scope="col" class="border-left bg-primary text-white">
				Date<br/><span class="span">dd/mm/yy hh:mm</span>
				</th>\
				
				<th scope="col" class="border-left bg-primary text-white">
				Fence Name
				</th>
				<th scope="col" class="border-left bg-primary text-white">
				Transition 
				</th>
				<th scope="col" class="border-left bg-primary text-white">
				Location 
				</th>
				<th scope="col" class="border-left bg-primary text-white">
					Speed
				</th>

			</tr>
			</thead>
			<tbody id="data">';
 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			$total_fence++;
			$status="";
        	if ($row['Inside'] == 1)
        	{
        		$status = "Entry";
        	}
        	else if ($row['Inside'] == 0)
        	{
				$status = "Exit";
        	}   
			$res .= '<tr><td>'.$row['GpsTime']->format('d/m/Y h:i A').'</td><td>'.$row['ZoneName'].'</td><td>'.$status.'</td><td>'.getGeocodedLocation($row['Y'],$row['X']).'</td><td>'.$row['Speed'].'</td></tr>';			        
        } 
		$res .= '</tbody></table>';
		$output['res'] = $res;
		$output['fence_key'] = $fence_key;
		// echo $res;
		// die;
       	return $output;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

    
 
}


function dib_carpool($connection,$objectid,$st,$et,$vehicle_id,$dates){
	global $fuel_prices,$fuel_avg_array;
	$day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	$stmt = sqlsrv_query( $connection, $sub_query, $params);  

    if ( $stmt )  
    {  	$max_speed = 0;	
    	$response =array();
		$speeds  = array();
		$distance = 0.0;
		$mile =array();
		$lat = -1.0;
		$lon = -1.0;
		$overspeed = false;
		$harsh_brake=0;
		$harsh_acc=0;
		$seat_belt=0;
		$overspeedcount=0;
		$excess_idling=0;
		$gps="";
		$dis=0;
		$avg_speed=0;
		$prev_speed = null;
		// $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
		$count=0;
		$total_summ=0;
		$idling = 0;
		$idling_start_time = '';
		$idling_end_time = '';
		$idling_loc = '';
		$prev_time  = '';
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
			// mileages Calculate
			if (array_key_exists($row['GpsTime']->format('d/m/Y'),$mile))
			{
				
				if($row['Speed'] > 0){
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
						}

						$lat = $row['Y'];
						$lon = $row['X'];
					}
				}				
			}
			else
			{
				if($row['Speed'] > 0){
					$mile[$row['GpsTime']->format('d/m/Y')] = 0.0;
					if ($lat < 0.0 && $lon < 0.0) //first packet
					{
						$mile[$row['GpsTime']->format('d/m/Y')] = 0.0; 
						$lat = $row['Y'];
						$lon = $row['X'];
					}
					else{
						if ($row['Ignition'] == 1){
							$total_summ +=  getDistance($lat,$lon,$row['Y'], $row['X']);
							$mile[$row['GpsTime']->format('d/m/Y')] += getDistance($lat,$lon,$row['Y'], $row['X']);
							
						}
						$lat = $row['Y'];
						$lon = $row['X'];
						
					}
				}		

			}

			if ($row['Ignition'] == 1 && $row['Speed']>0)
			{
				array_push($speeds,$row['Speed']);
			}


			// Overspeed 
			if($row['Ignition'] == 1 ){
				if ($row['Speed'] >= 80 && !$overspeed) //overspeed start
				{
					
					$overspeed = true;
				}
				else if($row['Speed'] < 80 && $overspeed) // overspeed end
				{
					
					$overspeedcount=$overspeedcount+1;
					
					
					$max_speed = 0;	
					$overspeed = false;
				}
				else if($row['Speed'] > 80 && $overspeed)
				{
					if($row['Speed']>$max_speed){
						$max_speed = $row['Speed'];
					}
					
				} 
			}


			if ($row['Ignition'] == 1 ) // ign On
    		{

    			if ($row['Speed'] == 0 && $idling == 0)  //idling start
    			{
    				
				    $idling = 1;
				    $idling_loc = [$row['Y'],$row['X']];
				    $idling_start_time = $row['GpsTime'];
				
    			}
    			else if ($row['Speed'] > 0 && $idling == 1) // idling end
    			{
    				$idling_end_time = $last_packet['GpsTime'];
    				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);
    				if ($idle_dur > 9000)
					{
						
						// $total_idle += $idle_dur;
						$excess_idling+=1;
	    				
					}
					$idle_dur = 0;
    				$idling = 0;
    				$idling_start_time = '';
			        $idling_end_time = '';
			        $idling_loc = '';
			        
    			}

    			$last_packet = $row;
    		
    		}
    		else if ($row['Ignition'] == 0 && $idling == 1) //idling end
    		{
    			$idling_end_time = $last_packet['GpsTime'];
				$idle_dur = getDatetimeDifference($idling_start_time,$last_packet['GpsTime']);

				if ($idle_dur > 1800)
				{
					
					// $total_idle += $idle_dur;
					$excess_idling+=1;
    				
				}
				$idle_dur = 0;
				$idling = 0;

    			$idling_start_time = '';
		        $idling_end_time = '';
		        $idling_loc = '';
		        

    		}

			// Harsh Violation
			if ($row['Ignition'] == 1) {
				if ($prev_speed == null) {
					$prev_speed = $row['Speed'];
					$prev_time = $row['GpsTime']; // Use the DateTime object directly
				} else {
					$current_speed = $row['Speed'];
					$current_time = $row['GpsTime']; // Use the DateTime object directly
			
					$time_diff = $current_time->getTimestamp() - $prev_time->getTimestamp();
					
			
					if (($prev_speed - $current_speed < -20) && $time_diff <= 60) {
						$harsh_acc += 1;
						$prev_speed = $current_speed;
						$prev_time = $current_time;
					} else if (($prev_speed - $current_speed > 30) && $time_diff <= 60) {
						$harsh_brake += 1;
						$prev_speed = $current_speed;
						$prev_time = $current_time;
					}
				}
			}



		}

		if(count($speeds)<=0)
		{
			$avg_speed=0;
		}
		
		else
		{
			$avg_speed = array_sum($speeds)/count($speeds);
		}
	}


	

	// Driver scored

	
	$allow_event_km=0.02/100; // 0.2
	$dis = $total_summ*$allow_event_km; // 105.8
	$sum = $harsh_acc+$harsh_brake+$overspeedcount+$excess_idling; //6
	if($sum>0){
		$div = $sum / $dis;
		$score = 10/$div;
	}
	else{
		$score = 10;
	}





	$fuel_consumed = 0;
	$fuel_amount = 0;
	if ($fuel_avg_array['petrol'] != 0)
	{
		$fuel_consumed  = round(($total_summ/$fuel_avg_array['petrol']),2);
		$fuel_amount = round($fuel_consumed*$fuel_prices['petrol'],2);
		// array_push($data,[round($total_summ,2),round(($total_summ/$fuel_avg_array['petrol']),2),round(($total_summ/$fuel_avg_array['petrol'])*$fuel_prices['petrol'],2)]);
		// $distance += round($total_summ,2);
	}
	else if ($fuel_avg_array['diesel'] != 0)
	{
		$fuel_consumed  = round(($total_summ/$fuel_avg_array['diesel']),2);
		$fuel_amount = round($fuel_consumed*$fuel_prices['diesel'],2);
		// array_push($data,[$x, round($total_summ,2),round(($total_summ/$fuel_avg_array['diesel']),2),round(($total_summ/$fuel_avg_array['diesel'])*$fuel_prices['diesel'],2)]);
		// $distance += round($total_summ,2);
	}
	else if ($fuel_avg_array['cng'] != 0)
	{
		$fuel_consumed  = round(($total_summ/$fuel_avg_array['cng']),2);
		$fuel_amount = round($fuel_consumed*$fuel_prices['cng'],2);
		// array_push($data,[$x, round($total_summ,2),round(($total_summ/$fuel_avg['cng']),2),round(($total_summ/$fuel_avg['cng'])*$fuel_prices['cng'],2)]);
		// $distance += round($total_summ,2);
	}
	
	if(count($speeds)>0){
		$topSpeed = max($speeds);
	}
	else{
		$topSpeed = 0;
	}
	

	$response['fuel_consumed'] = round($fuel_consumed,2);
	$response['fuel_amount'] = round($fuel_amount,2);
	$response['distance'] = round($total_summ,2);
	$response['avg_speed'] = round($avg_speed);
	$response['topSpeed'] = round($topSpeed,2);
	$response['driverscored'] = round($score,2);

	return $response;
}



function getCustomReport_Excel($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	// for ($i=0;$i<$count;$i++){
	// 	if ($i==0){
	// 		if($count==1){
	// 			$d1 = explode("-",$dates[$i]);
	// 			$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
	// 			$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
	// 		}
	// 		else{

	// 			$d1 = explode("-",$dates[$i]);
	// 			$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
	// 			$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
	// 		}

	// 	}
	// 	else if ($i==$count-1){
	// 		$d1 = explode("-",$dates[$i]);
	// 		$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
	// 		$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 		[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
	// 	}
	// 	else{
	// 		$d1 = explode("-",$dates[$i]);
	// 		$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
	// 		$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
	// 		from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
	// 	}

	// }

	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo json_encode($sub_query);
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query, $params);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
		$elat = -1.0;
        $elon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        //  print_r($row);
		//  die;
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
						// $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
							{
								$f_ign = $row['GpsTime'];
								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
								$day[$row['GpsTime']->format('d/m/Y')]['f_location'] =getGeocodedLocation($row['Y'], $row['X']);
							}
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '' && $f_ign!='')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
							$elat = $row['Y'];
							$elon = $row['X']; 

							
							
                        }
                            
                    }
                    else
                    {

						if ($l_ign != ''){
							
							$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
						}
						
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }

		if ($l_ign != ''){				
			$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
		}

		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}


function getReportFromPostgres($pg_connection, $vehicle_id, $start_date, $end_date) {
    $day = array();

    // Prepare the query
    $sql = "SELECT vehicle_id, datekey, distance_km, first_ignition, last_ignition, first_location, last_location, areas
            FROM one_pages_report
            WHERE vehicle_id = $1
            AND datekey BETWEEN $2 AND $3
            ORDER BY datekey ASC";

    // Use pg_query_params to safely pass parameters
    $result = pg_query_params($pg_connection, $sql, array($vehicle_id, $start_date, $end_date));

    if (!$result) {
        echo "Error fetching data from PostgreSQL.\n";
        return array();
    }

    while ($row = pg_fetch_assoc($result)) {
        $date_str = date("d/m/Y", strtotime($row['datekey']));

        $day[$date_str] = array(
            'dis'        => (float)$row['distance_km'],
            'f_ign'      => $row['first_ignition'] ? new DateTime($row['first_ignition']) : '',
            'l_ign'      => $row['last_ignition']  ? new DateTime($row['last_ignition'])  : '',
            'f_location' => $row['first_location'],
            'l_location' => $row['last_location'],
            'area'       => $row['areas'] != '-' ? explode(',', $row['areas']) : array(),
            'date'       => new DateTime($row['datekey'])
        );
    }

    return $day;
}



function getCustomReport_Excelbulk($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	

	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query, $params);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
		$elat = -1.0;
        $elon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        //  print_r($row);
		//  die;
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
						// $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
							{
								$f_ign = $row['GpsTime'];
								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
								// $day[$row['GpsTime']->format('d/m/Y')]['f_location'] =getGeocodedLocation($row['Y'], $row['X']);
								$f_lat = $row['Y'];
								$f_lon = $row['X'];
								$f_coordinates[] = [
									'lat' => $f_lat,
									'lng' => $f_lon,
									'vId' => "1",
									'date' => $row['GpsTime']->format('d/m/Y')
								];
							}
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '' && $f_ign!='')   
                        {	
                            // if ($prev_ign == 1)
                            // {
                        		// $area = getNearestArea($row['Y'],$row['X']);
                                // if ((float)$area[0] < 5.0 )
                                // {
								// 	$area = $area[1];
                                //     array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                // }
								// else if((float)$area[0] < 9.0){
								// 	$area = $area[1];
                                //     array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								// }
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            // }
							if ($prev_ign == 1) {
								$area_coordinates[] = [
									'lat' => $row['Y'],
									'lng' => $row['X'],
									'vId' => "1",
									'date' => $row['GpsTime']->format('d/m/Y')
								];
							}
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
							$elat = $row['Y'];
							$elon = $row['X']; 

							
							
                        }
                            
                    }
                    else
                    {

						if ($l_ign != ''){
							
							// $day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
					
							$l_coordinates[] = [
								'lat' => $elat, 
								'lng' => $elon,
								'vId' => "1",
    							'date' => $l_ign->format('d/m/Y')
							];
						}
						
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }

		if ($l_ign != ''){				
			// $day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
			
			$l_coordinates[] = [
				'lat' => $elat, 
				'lng' => $elon,
				'vId' => "1",
				'date' => $l_ign->format('d/m/Y')
			];
		}

		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
		// echo json_encode($day);
		// die;

    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  

	$f_locationData = $l_locationData = array();
		// if (!empty($f_coordinates)) {
		// 	$ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
		// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// 	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => $f_coordinates]));
		// 	curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		// 	$apiResponse = curl_exec($ch);
		// 	curl_close($ch);

		// 	$decoded = json_decode($apiResponse, true);
		// 	if (!empty($decoded['locations'])) {
		// 		$f_locationData = $decoded['locations'];
		// 	}
		// }

		// if (!empty($l_coordinates)) {

		// 	$ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
		// 	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		// 	curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => $l_coordinates]));
		// 	curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		// 	$apiResponse = curl_exec($ch);
		// 	curl_close($ch);

		// 	$decoded = json_decode($apiResponse, true);
		// 	if (!empty($decoded['locations'])) {
		// 		$l_locationData = $decoded['locations'];
		// 	}
		// }

		if (!empty($area_coordinates)) {
			$ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => $area_coordinates]));
			curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
			$apiResponse = curl_exec($ch);
			curl_close($ch);

			$decoded = json_decode($apiResponse, true);
			if (!empty($decoded['locations'])) {
				$area_locationData = $decoded['locations'];
			}
		}

		// foreach ($f_locationData as $coordKey => $loc) {
		// 	$parts = explode(',', $coordKey);
		// 	$lat = (float) trim($parts[0]);
		// 	$lng = (float) trim($parts[1]);

		// 	foreach ($f_coordinates as $f_coord) {
		// 		$f_lat = (float) $f_coord['lat'];
		// 		$f_lng = (float) $f_coord['lng'];

		// 		if (abs($f_lat - $lat) < 0.0001 && abs($f_lng - $lng) < 0.0001) {
		// 			$date = $f_coord['date'];
		// 			if (isset($day[$date])) {
		// 				$day[$date]['f_location'] = is_array($loc) ? ($loc['address'] ?? '') : $loc;
		// 			}
		// 			break;
		// 		}
		// 	}
		// }


		// foreach ($l_locationData as $coordKey => $loc) {
		// 	$parts = explode(',', $coordKey);
		// 	$lat =(float) trim($parts[0]);
		// 	$lng =(float) trim($parts[1]);

		// 	foreach ($l_coordinates as $l_coord) {
		// 		$l_lat = (float) $l_coord['lat'];
		// 		$l_lng = (float) $l_coord['lng'];
		// 		if (abs($l_lat - $lat) < 0.0001 && abs($l_lng - $lng) < 0.0001) {
		// 			$date = $l_coord['date'];
		// 			if (isset($day[$date])) {
		// 				$day[$date]['l_location'] = is_array($loc) ? ($loc['address'] ?? '') : $loc;
		// 			}
		// 			break;
		// 		}
		// 	}
		// }

		if (!empty($area_locationData)) {
			foreach ($area_locationData as $coordKey => $loc) {
				$parts = explode(',', $coordKey);
				$lat = (float) trim($parts[0]);
				$lng = (float) trim($parts[1]);

				foreach ($area_coordinates as $a_coord) {
					$a_lat = (float) $a_coord['lat'];
					$a_lng = (float) $a_coord['lng'];

					if (abs($a_lat - $lat) < 0.0001 && abs($a_lng - $lng) < 0.0001) {
						$date = $a_coord['date'];
						if (isset($day[$date])) {
							$areaText = is_array($loc) ? ($loc['address'] ?? '') : $loc;
							// Add area only if not already present
							if (!in_array($areaText, $day[$date]['area'])) {
								$day[$date]['area'][] = $areaText;
							}
						}
						break;
					}
				}
			}
		}


        return $day;

}


function getCustomReport_Excel1($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	// for ($i=0;$i<$count;$i++){
	// 	if ($i==0){
	// 		if($count==1){
	// 			$d1 = explode("-",$dates[$i]);
	// 			$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
	// 			$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
	// 		}
	// 		else{

	// 			$d1 = explode("-",$dates[$i]);
	// 			$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
	// 			$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
	// 		}

	// 	}
	// 	else if ($i==$count-1){
	// 		$d1 = explode("-",$dates[$i]);
	// 		$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
	// 		$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
	// 		[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
	// 	}
	// 	else{
	// 		$d1 = explode("-",$dates[$i]);
	// 		$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
	// 		$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
	// 		from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
	// 	}

	// }

	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query, $params);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
		$elat = -1.0;
        $elon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        //  print_r($row);
		//  die;
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
						// $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
							{
								$f_ign = $row['GpsTime'];
								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
								// $day[$row['GpsTime']->format('d/m/Y')]['f_location'] =getGeocodedLocation($row['Y'], $row['X']);
							}
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '' && $f_ign!='')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
							$elat = $row['Y'];
							$elon = $row['X']; 

							
							
                        }
                            
                    }
                    else
                    {

						// if ($l_ign != ''){
							
						// 	$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
						// }
						
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }

		// if ($l_ign != ''){				
		// 	$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
		// }

		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}

function getCustomReport_Excel_for_RYK($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";


	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	// echo $sub_query;
	// die;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query, $params);  

	if ($stmt) {
		$distance      = 0.0;
		$prevLat       = null;
		$prevLon       = null;
		$engineSeconds = 0;
		$prevTime      = null;
		$prevIgnition  = 0;
		$prevSpeed     = 0;
		$maxSpeed      = 0;
		
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
			$lat     = $row['Y'];
			$lon     = $row['X'];
			$ign     = $row['Ignition'];
			$speed   = $row['Speed'];
			$gpsTime = $row['GpsTime']; // DateTime object
		
			// --- 1. Distance ---
			if ($prevLat !== null && $prevLon !== null) {
				$distance += getDistanceInMeters($prevLat, $prevLon, $lat, $lon);
			}
			$prevLat = $lat;
			$prevLon = $lon;
		
			// --- 2. Movement time (engine on + moving) ---
			if ($prevTime !== null) {
				$diff = $gpsTime->getTimestamp() - $prevTime->getTimestamp();
				if ($prevIgnition == 1 && $prevSpeed > 0) {
					$engineSeconds += $diff;
				}
			}
			
			$prevTime     = $gpsTime;
			$prevIgnition = $ign;
			$prevSpeed    = $speed;
		
			// --- 3. Max speed ---
			if ($speed > $maxSpeed) {
				$maxSpeed = $speed;
			}
		}

        // Convert seconds to HH:MM:SS
        $engineTime = gmdate("H:i:s", $engineSeconds);
		$hours   = floor($engineSeconds / 3600);
		$minutes = floor(($engineSeconds % 3600) / 60);
		$secs    = $engineSeconds % 60;
        return [
            'dis' => $distance,
            'engine_time' =>  sprintf("%02d hr: %02d min: %02d sec", $hours, $minutes, $secs),
            'max_speed'   => $maxSpeed,
			'engine_seconds'=> $engineSeconds,
        ];
    } else {
        echo "Error in statement execution.\n";
        die(print_r(sqlsrv_errors(), true));
    }


}
// function getCustomReport_Excel_for_RYK($connection,$objectid,$st,$et,$vehicle_id,$dates)
// {
// 	global $distance,$fuel_prices,$fuel_avg;
//     $day =array();

//     $s = explode(" ",$st);
                            
// 	$e = explode(" ",$et);

// 	$count = count($dates);
// 	$sub_query="";

// 	$params = array();
// 	for ($i=0;$i<$count;$i++){
// 		if ($i==0){
// 			if($count==1){

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$st);
// 				array_push( $params,$et);
// 			}
// 			else{

// 				$d1 = explode("-",$dates[$i]);
// 				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
// 				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

// 				array_push( $params,$vehicle_id);
// 				array_push( $params,$st);
				
// 			}

// 		}
// 		else if ($i==$count-1){
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
// 			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

// 			array_push( $params,$vehicle_id);
// 			array_push( $params,$et);
// 		}
// 		else{
// 			$d1 = explode("-",$dates[$i]);
// 			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
// 			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
// 			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
// 			array_push( $params,$vehicle_id);
// 		}
// 	}

//     /* Execute the query. */  
//     $stmt = sqlsrv_query( $connection, $sub_query, $params);  

//     if ( $stmt )  
//     {  
//     	$distance = 0.0;
//     	$lat = -1.0;
//         $lon = -1.0;
// 		$elat = -1.0;
//         $elon = -1.0;
//         $f_ign = '';
//         $l_ign = '';
//         $prev_time = '';
//         $prev_ign = 0;
        
//         // Engine runtime tracking variables
//         $ignition_start_time = null;
//         $total_engine_runtime = 0; // in seconds
        
//         while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
//         {  
//             // Skip rows with null GpsTime
//             if ($row['GpsTime'] == null) {
//                 continue;
//             }
            
//             if ($lat < 0.0 && $lon < 0.0) //first packet
//             {
//                 if ($row['Y']>0.0 && $row['X']>0.0){
//                     $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
//                     $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
//                     $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
// 					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
// 					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
//                     $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
//                     $day[$row['GpsTime']->format('d/m/Y')]['area'] = array();
//                     $day[$row['GpsTime']->format('d/m/Y')]['engine_runtime'] = 0; // Initialize engine runtime
//                     $day[$row['GpsTime']->format('d/m/Y')]['max_speed'] = 0; // Initialize max speed
                    
//                     $prev_time = $row['GpsTime']->format('d/m/Y');
//                     $lat = $row['Y'];
//                     $lon = $row['X'];
//                     $f_ign = '';
                    
//                     // Check if engine is already on in first packet
//                     if ($row['Ignition'] == 1) {
//                         $ignition_start_time = $row['GpsTime'];
//                     }
                    
//                     // Track max speed from first packet
//                     if ($row['Speed'] > $day[$row['GpsTime']->format('d/m/Y')]['max_speed']) {
//                         $day[$row['GpsTime']->format('d/m/Y')]['max_speed'] = $row['Speed'];
//                     }
//                 }
//             }
//             else 
//             {
//                 if ($row['Y']>0.0 && $row['X']>0.0){
//                     if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
//                     {
//                         // Engine runtime calculation - add null check
//                         if ($row['GpsTime'] != null) {
//                             if ($row['Ignition'] == 1 && $prev_ign == 0) {
//                                 // Ignition turned ON
//                                 $ignition_start_time = $row['GpsTime'];
//                             }
//                             else if ($row['Ignition'] == 0 && $prev_ign == 1 && $ignition_start_time != null) {
//                                 // Ignition turned OFF - calculate runtime for this cycle
//                                 $runtime_seconds = $row['GpsTime']->getTimestamp() - $ignition_start_time->getTimestamp();
//                                 $day[$row['GpsTime']->format('d/m/Y')]['engine_runtime'] += $runtime_seconds;
//                                 $ignition_start_time = null;
//                             }
//                         }
                        
//                         // Track max speed for the day
//                         if ($row['Speed'] > $day[$row['GpsTime']->format('d/m/Y')]['max_speed']) {
//                             $day[$row['GpsTime']->format('d/m/Y')]['max_speed'] = $row['Speed'];
//                         }
                        
//                         if ($row['Ignition'] == 1)   //packet with ignition
//                         {
//                             $l_ign = '';
//                             if ($f_ign == '')
// 							{
// 								$f_ign = $row['GpsTime'];
// 								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
// 								$day[$row['GpsTime']->format('d/m/Y')]['f_location'] =getGeocodedLocation($row['Y'], $row['X']);
// 							}
//                             $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

// 							$lat = $row['Y'];
// 							$lon = $row['X'];    
//                         }
//                         else if ($row['Ignition'] == 0 && $l_ign == '' && $f_ign!='')   
//                         {	
//                             if ($prev_ign == 1)
//                             {
//                                 $area = getNearestArea($row['Y'],$row['X']);
//                                 if ((float)$area[0] < 5.0 )
//                                 {
// 									$area = $area[1];
//                                     array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
//                                 }
// 								else if((float)$area[0] < 9.0){
// 									$area = $area[1];
//                                     array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
// 								}
//                             }
//                             $l_ign = $row['GpsTime'];
//                             $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
// 							$elat = $row['Y'];
// 							$elon = $row['X']; 
//                         }
//                     }
//                     else
//                     {
//                         // Handle day change - finalize previous day's runtime if engine was still running
//                         if ($ignition_start_time != null && $prev_ign == 1 && $row['GpsTime'] != null) {
//                             // Get the last timestamp of previous day (approximate)
//                             $prev_day_end = clone $ignition_start_time;
//                             $prev_day_end->setTime(23, 59, 59);
//                             $runtime_seconds = $prev_day_end->getTimestamp() - $ignition_start_time->getTimestamp();
//                             $day[$prev_time]['engine_runtime'] += $runtime_seconds;
//                         }

// 						if ($l_ign != ''){
// 							$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
// 						}
						
//                         $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
//                         $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        
//                         // Initialize new day
//                         $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
//                         $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
//                         $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
// 						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
// 						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
//                         $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
//                         $day[$row['GpsTime']->format('d/m/Y')]['area'] = array();
//                         $day[$row['GpsTime']->format('d/m/Y')]['engine_runtime'] = 0;
//                         $day[$row['GpsTime']->format('d/m/Y')]['max_speed'] = 0; // Initialize max speed for new day
                        
// 						$lat = $row['Y'];
// 						$lon = $row['X'];
//                         $f_ign = '';
//                         $prev_time = $row['GpsTime']->format('d/m/Y');
                        
//                         // Track max speed for new day
//                         if ($row['Speed'] > $day[$row['GpsTime']->format('d/m/Y')]['max_speed']) {
//                             $day[$row['GpsTime']->format('d/m/Y')]['max_speed'] = $row['Speed'];
//                         }
                        
//                         // Reset ignition tracking for new day
//                         if ($row['Ignition'] == 1) {
//                             $ignition_start_time = $row['GpsTime'];
//                         } else {
//                             $ignition_start_time = null;
//                         }
//                     }
//                 }
//             }
//            	$prev_ign = $row['Ignition'];  
//         }

//         // Handle final ignition cycle if engine is still running at the end
//         if ($ignition_start_time != null && $prev_ign == 1 && isset($row['GpsTime']) && $row['GpsTime'] != null) {
//             // Use the last GPS time as end time
//             $runtime_seconds = $row['GpsTime']->getTimestamp() - $ignition_start_time->getTimestamp();
//             $day[$prev_time]['engine_runtime'] += $runtime_seconds;
//         }

// 		if ($l_ign != ''){				
// 			$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
// 		}

// 		if ($day == null)
// 			return '';

//         $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
//         $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        
//         // Convert runtime to hours:minutes:seconds format for each day
//         foreach ($day as $date => &$dayData) {
//             $hours = floor($dayData['engine_runtime'] / 3600);
//             $minutes = floor(($dayData['engine_runtime'] % 3600) / 60);
//             $seconds = $dayData['engine_runtime'] % 60;
                        
//             // HH:MM:SS format (with seconds)
//             $dayData['engine_runtime_formatted'] = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            
//             // Separate values for easier access
//             $dayData['engine_runtime_hours'] = $hours;
//             $dayData['engine_runtime_minutes'] = $minutes;
//             $dayData['engine_runtime_seconds'] = $seconds;
            
//             // Round max speed to 2 decimal places
//             $dayData['max_speed'] = round($dayData['max_speed'], 2);
//         }
        
//         return $day;
//     }   
//     else   
//     {  
//          echo "Error in statement execution.\n";  
//          die( print_r( sqlsrv_errors(), true));  
//     }  
// }

function getCustomReport_Excel_arch($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking_Archive2024].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking_Archive2024].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking_Archive2024].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking_Archive2024].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
		$elat = -1.0;
        $elon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
         // print_r($row);
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
                                {
                                    $f_ign = $row['GpsTime'];
                                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
									$day[$row['GpsTime']->format('d/m/Y')]['f_location'] =getGeocodedLocation($row['Y'], $row['X']);
                                }
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
							$elat = $row['Y'];
							$elon = $row['X']; 

							
							
                        }
                            
                    }
                    else
                    {

						if ($l_ign != ''){
							
							$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
						}
						
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }

		if ($l_ign != ''){				
			$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
		}

		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}

function getCustomReport_LeaderAG($connection,$objectid,$st,$et,$vehicle_id,$dates){
	
	$start = (date("Y-m-d", strtotime($st)));
	$end = (date("Y-m-d", strtotime($et)));
	// echo 'http://192.168.20.244:999/one_pages_report?vehicle_id='.$vehicle_id.'&start='.$start.'&end='.$end;
	// die;
	$ch = curl_init('http://192.168.20.244:999/one_pages_report?vehicle_id='.$vehicle_id.'&start='.$start.'&end='.$end);

	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
	$apiResponse = curl_exec($ch);
	curl_close($ch);
	$test = json_decode($apiResponse, true);
	return $test;

}

function getCustomReport_LeaderAG1($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
         // print_r($row);
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
							{
								$f_ign = $row['GpsTime'];
								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
							}
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
                        }
                            
                    }
                    else
                    {

						// if ($l_ign != ''){
							
						// 	$day[$l_ign->format('d/m/Y')]['l_location'] =getGeocodedLocation($elat, $elon);
						// }


                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }
		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
		
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}
function convertDateFormat($date) {
    $dateTime = DateTime::createFromFormat('Y-m-d', $date);
    return $dateTime ? $dateTime->format('d/m/Y') : null;
}

function createNewDataForDate(string $dateST) {
	$date = DateTime::createFromFormat('d/m/Y',$dateST);
    return [
        'dis' => '', // Random distance for example
        'l_ign' => '',
        'f_ign' => '',
        'l_location' => '', // Example default location
        'f_location' => '', // Example default location
        'date' => $date->format('Y-m-d H:i:s'), // Format the DateTime object
        'area' => '' // Example default area
    ];
}
function getCustomReport_Nuchem($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();
	// var_dump($dates);
	// die;
    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}
	// echo $sub_query;

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
		$elat = -1.0;
        $elon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
			
         // print_r($row);
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
					$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }
				

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
							
                            if ($f_ign == '')
							{
								$l_ign='';
								$f_ign = $row['GpsTime'];
								$day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
								$location = get_city_as_location($row['Y'], $row['X']);
								
								$day[$row['GpsTime']->format('d/m/Y')]['f_location'] =$location[0]; # this part
								
								// $loc = getNearestArea($row['Y'], $row['X']);
								// $day[$row['GpsTime']->format('d/m/Y')]['f_location'] =$loc[1]; # this part
							}
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0)   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
							$elat = $row['Y'];
							$elon = $row['X']; 

							
							
                        }
                            
                    }
                    else
                    {	
						if ($l_ign != ''){
							$location = get_city_as_location($elat, $elon);
							// $day[$row['GpsTime']->format('d/m/Y')]['f_location'] =$location[0]; # this part
							// $loc = getNearestArea($elat, $elon);
				
							$day[$l_ign->format('d/m/Y')]['l_location'] =$location[0];  # this part
							
						}
						
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['l_location'] = '';
						$day[$row['GpsTime']->format('d/m/Y')]['f_location'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
						
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }
		// var_dump($day);
		// die;
	
		
		if ($l_ign != ''){	
				
			$location = get_city_as_location($elat, $elon);
			// $day[$row['GpsTime']->format('d/m/Y')]['f_location'] =$location[0]; # this part
			// $loc = getNearestArea($elat, $elon);		
			
			
				$day[$l_ign->format('d/m/Y')]['l_location'] =$location[0]; # this part
		}

		if ($day == null)
			return '';
		
		// var_dump("i want",$day);
		// die;
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
		if (count($day) != count($dates)){
			$existingDates = array_keys($day);
			$convertedDatesToCheck = array_map('convertDateFormat', $dates);
			$missingDates = array_diff($convertedDatesToCheck, $existingDates);
			// print_r($missingDates);
			foreach ($missingDates as $missingDate) {
				$dateTime = DateTime::createFromFormat('d/m/Y', $missingDate);
    
					$day[$missingDate]['dis'] = 0.0;
					$day[$missingDate]['l_ign'] = '';
					$day[$missingDate]['f_ign'] = '';
					$day[$missingDate]['l_location'] = '';
					$day[$missingDate]['f_location'] = '';
					$day[$missingDate]['date'] = $dateTime;
					$day[$missingDate]['area'] = [];
					// echo "mein chala";
					
			}
			// print_r($day);
			
		}
		// print_r($day);
		// die;
		ksort($day);
		// print_r($day);
		// die;
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}




function getCustomReport_LeaderAG_Archive($connection,$objectid,$st,$et,$vehicle_id,$dates)
{
	global $distance,$fuel_prices,$fuel_avg;
    $day =array();

    $s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){
				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' and GpsTime <= '".$et."' order by GpsTime Asc";
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id." and GpsTime >= '".$st."' union";
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."  and GpsTime <= '".$et."' order by GpsTime Asc ";
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [].[dbo].[".$tdate."]  with(nolock) where V_Id = ".$vehicle_id."   union";
	
		}

	}

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $sub_query);  

    if ( $stmt )  
    {  
    	$distance = 0.0;
    	$lat = -1.0;
        $lon = -1.0;
        $f_ign = '';
        $l_ign = '';
        $prev_time = '';
        $prev_ign = 0;
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
         // print_r($row);
            if ($lat < 0.0 && $lon < 0.0) //first packet
            {
                if ($row['Y']>0.0 && $row['X']>0.0){

                    
                    $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0; 
                    $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                    $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                    $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
                    $prev_time = $row['GpsTime']->format('d/m/Y');
                    $lat = $row['Y'];
                    $lon = $row['X'];
                    $f_ign = '';
                }

            }
            else 
            {
                if ($row['Y']>0.0 && $row['X']>0.0){
                    if (array_key_exists($row['GpsTime']->format('d/m/Y'),$day))
                    {
                        if ($row['Ignition'] == 1 && $row['Speed'] > 0)   //packet with ignition
                        {
                            $l_ign = '';
                            if ($f_ign == '')
                                {
                                    $f_ign = $row['GpsTime'];
                                    $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = $f_ign;
                                }
                            $day[$row['GpsTime']->format('d/m/Y')]['dis'] += getDistance($lat,$lon,$row['Y'], $row['X']);

							$lat = $row['Y'];
							$lon = $row['X'];    
                        }
                        else if ($row['Ignition'] == 0 && $l_ign == '')   
                        {	
                            if ($prev_ign == 1)
                            {
                                $area = getNearestArea($row['Y'],$row['X']);
                                if ((float)$area[0] < 5.0 )
                                {
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
                                }
								else if((float)$area[0] < 9.0){
									$area = $area[1];
                                    array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area );
								}
								// array_push($day[$row['GpsTime']->format('d/m/Y')]['area'],$area[0]);
                            }
                            $l_ign = $row['GpsTime'];
                            $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = $l_ign;
                        }
                            
                    }
                    else
                    {
                        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);

                        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']); 
                        // var_dump($day[$prev_time]['area']);
                        // do insert record into report before this line
                        $day[$row['GpsTime']->format('d/m/Y')]['dis'] = 0.0;
                        $day[$row['GpsTime']->format('d/m/Y')]['l_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['f_ign'] = '';
                        $day[$row['GpsTime']->format('d/m/Y')]['date'] = $row['GpsTime'];
                        $day[$row['GpsTime']->format('d/m/Y')]['area'] = array(); 
						$lat = $row['Y'];
						$lon = $row['X'];
                        $f_ign = '';
                        $prev_time = $row['GpsTime']->format('d/m/Y');


                    }
                }
                
            }
           	$prev_ign = $row['Ignition'];  
        }
		if ($day == null)
			return '';
		//var_dump($day);
        $day[$prev_time]['dis'] = round($day[$prev_time]['dis'],2);
        $day[$prev_time]['area'] = array_unique($day[$prev_time]['area']);
        return $day;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  


}


function seconds2day($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor(($ss%86400)/3600);
	$d = floor(($ss%2592000)/86400);
	$M = floor($ss/2592000);
	if ($ss < 60)
		return "$s seconds";
	else if ($ss >= 60 && $ss < 3600)
		return "$m minutes, $s seconds";
	else if ($ss >= 3600 && $ss < 86400)
		return "$h hours, $m minutes, $s seconds";
	else if ($ss >= 86400 && $ss < 2678400)
		return "$d days, $h hours, $m minutes, $s seconds";
	else
		return "$M months, $d days, $h hours, $m minutes, $s seconds";
}



function seconds2DHMS($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor($ss/3600);
	// $d = floor(($ss%2592000)/86400);
	// $M = floor($ss/2592000);
	if ($ss < 60)
		return sprintf("%02d", $s);
	else if ($ss >= 60 && $ss < 3600)
		return sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 3600 && $ss < 86400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 86400 && $ss < 2678400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
}


function seconds2human($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor($ss/3600);
	// $d = floor(($ss%2592000)/86400);
	// $M = floor($ss/2592000);
	if ($ss < 60)
		return "$s sec";
	else if ($ss >= 60 && $ss < 3600)
		return "$m min, $s sec";
	else if ($ss >= 3600 && $ss < 86400)
		return "$h hours, $m min, $s sec";
	else if ($ss >= 86400 && $ss < 2678400)
		return "$h hours, $m min, $s sec";
	else
		return "$h hours, $m min, $s sec";
}



function getCustomerDetails1($connection, $v_id) {
	$cust_detail =array();
	$tsql = "SELECT C.FNAME ,A.VEH_REG,C.LNAME FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.V_ID = ?";  
	 /* Execute the query. */  

	$params=array($v_id);
	$stmt = sqlsrv_prepare($connection, $tsql, $params);
	if($stmt && sqlsrv_execute($stmt))
	{ 
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $cust_detail['FNAME'] = $row['FNAME'];
            $cust_detail['REG'] = $row['VEH_REG'];
			$cust_detail['LNAME'] = $row['LNAME'];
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


function getCompiledDataBwTimes($connection,$m1,$m2,$objectId)
{

	//$tsql = "SELECT * FROM [tavl].[Message] AS M LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
	//		LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
	//		where DS.Name like 'Ignition%' AND M.ObjectId = '".$objectId."' AND M.GpsTime >= '".$t1->format('Y-m-d H:i:s')."' AND M.GpsTime <= '".$t2->format('Y-m-d H:i:s')."' AND Valid = 1 ORDER BY M.GpsTime"; 
	$tsql = "SELECT * FROM [tavl].[Message] AS M with (NOLOCK) LEFT JOIN [tavl].[MessageData] AS MD on M.MessageID = MD.MessageId
			LEFT JOIN [tavl].[DataSource] AS DS ON MD.DataSourceId = DS.DataSourceId
			where DS.Name like 'Ignition%' AND M.ObjectId = ".$objectId." AND M.MessageId >= ".$m1." AND M.VisibleSatelites <> 0 AND M.MessageId <= ".$m2." AND Valid = 1 ORDER BY M.GpsTime"; 
	//echo $tsql."<br>";
	$stmt = sqlsrv_query( $connection, $tsql);  
    $result = array();
    if ( $stmt )  
    {  
    	$distance = 0.0;      
        $os_duration = 0;
        $mov_duration = 0;
        $eng_duration =0;
        $idle_duration = 0;

        $prev_os_time = '';
        $prev_eng_time = '';
        $prev_mov_time = '';
        $prev_idle_time = '';
        
        $prev_time = '';

        $lat = -1.0;
        $lon = -1.0;

        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {  
        	// echo "hello";
        	if (!array_key_exists('sl', $result))
        	{
        		// echo "hello";
        		$result['sl'][0] = $row['Y'];
        		$result['sl'][1] = $row['X'];
        	}
        	$result['el'][0] = $row['Y'];
        	$result['el'][1] = $row['X'];
        		if ($row['Value'] == 1)
        		{
					// array_push($speeds,$row['VectorSpeed']);
        			if ($row['VectorSpeed'] > 100 && $row['VectorSpeed'] < 150 && $prev_os_time != '')
        			{
        				$os_duration += getDatetimeDifference($prev_os_time,$row['GpsTime']);
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['VectorSpeed'] > 100 && $row['VectorSpeed'] < 150 && $prev_os_time == '')
        			{
        				$prev_os_time = $row['GpsTime'];
        			}
        			else if ($row['VectorSpeed'] < 100)
        			{
        				$prev_os_time = "";
        			}

        			if ($lat < 0.0 && $lon < 0.0)
					{
					    $lat = $row['Y'];
					    $lon = $row['X'];       
					}
					else 
					{


						$distance += getDistance($lat,$lon,$row['Y'], $row['X']); 
						$lat = $row['Y'];
					    $lon = $row['X']; 

					}
        			

    				if ($prev_eng_time!= '')
        			{
        				$eng_duration += getDatetimeDifference($prev_eng_time,$row['GpsTime']);
        				$prev_eng_time = $row['GpsTime'];
        			}
        			else
        			{
        				$prev_eng_time = $row['GpsTime'];
        			}
        			
        			if ($prev_mov_time!= '' && $row['VectorSpeed'] > 0)
        			{

        				$mov_duration += getDatetimeDifference($prev_mov_time,$row['GpsTime']);
        				$prev_mov_time = $row['GpsTime'];

        			}
        			else if($prev_mov_time == '')
        			{
        				$prev_mov_time = $row['GpsTime'];
        			}
        			if ($prev_idle_time!= '' && $row['VectorSpeed'] == 0)
        			{

        				$idle_duration += getDatetimeDifference($prev_idle_time,$row['GpsTime']);
        				$prev_idle_time = $row['GpsTime'];

        			}
        			else if($prev_idle_time == '')
        			{
        				$prev_idle_time = $row['GpsTime'];
        			}
					$lat = $row['Y'];
					$lon = $row['X']; 
        		}
        		else if ($row['Value'] == 0)
        		{
        			$prev_eng_time = '';
        			$prev_mov_time = '';
        			$prev_idle_time = '';
        			$prev_os_time = "";
        		}
        		


        	
        	
           

            
        } 
        $result['dis'] = $distance;
        $result['eng_dur'] = $eng_duration;
        $result['mov_dur'] = $mov_duration;
        $result['idle_dur'] = $idle_duration;
        $result['os_dur'] = $os_duration;

        return $result;
        // echo $distance."<br>";
        // echo $eng_duration."<br>";
        // echo $mov_duration."<br>";
        // echo $idle_duration."<br>";
        // echo $os_duration."<br>";
    }
}
function seconds2DHMS1($ss) {
	$s = $ss%60;
	$m = floor(($ss%3600)/60);
	$h = floor(($ss%86400)/3600);
	$d = floor(($ss%2592000)/86400);
	$M = floor($ss/2592000);
	if ($ss < 60)
		return sprintf("%02d", $s);
	else if ($ss >= 60 && $ss < 3600)
		return sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 3600 && $ss < 86400)
		return sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else if ($ss >= 86400 && $ss < 2678400)
		return sprintf("%02d", $d).":".sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
	else
		return sprintf("%02d", $M).":".sprintf("%02d", $d).":".sprintf("%02d", $h).":".sprintf("%02d", $m).":".sprintf("%02d", $s);
}






function getDistance($latitude1, $longitude1, $latitude2, $longitude2) {
	if(($latitude1 == 0 or  $latitude1 == -1 ) and ($longitude1 == 0 or $longitude1 == -1))
	{
		return 0;
	}
    $earth_radius = 6371;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    

    // $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $a = (sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) *
            sin($dLon / 2) * sin($dLon / 2));
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

  


    return $d;
}

function getDistanceInMeters($latitude1, $longitude1, $latitude2, $longitude2) {
	if(($latitude1 == 0 or  $latitude1 == -1 ) and ($longitude1 == 0 or $longitude1 == -1))
	{
		return 0;
	}
    $earth_radius = 6371000;

    $dLat = deg2rad($latitude2 - $latitude1);
    $dLon = deg2rad($longitude2 - $longitude1);

    

    // $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($dLon/2) * sin($dLon/2);
    $a = (sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) *
            sin($dLon / 2) * sin($dLon / 2));
    $c = 2 * asin(sqrt($a));
    $d = $earth_radius * $c;

  


    return $d;
}
function getGeocodedLocation($lat, $long) {
    try {
      // Initialize cURL
      $curl = curl_init();
  
      // Set the request URL
      $url = 'http://192.168.20.244:777/geopoint?lat='.$lat.'&lng='.$long;
      curl_setopt($curl, CURLOPT_URL, $url);
  
      // Set the request method to GET
      curl_setopt($curl, CURLOPT_HTTPGET, true);
  
      // Set the expected response as JSON
      curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
      ));
  
      // Set cURL option to return the response as a string
      curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
  
      // Execute the cURL request
      $response = curl_exec($curl);
  
      // Check if cURL request was successful
      if ($response === false) {
          throw new Exception(curl_error($curl));
      } else {
          // Process the JSON response
          $data = json_decode($response, true);
          // Handle the data as needed
          return $data['location'];
      }
  
      // Close cURL
      curl_close($curl);
  } catch (Exception $e) {
      // Handle any exceptions
      echo "Error: " . $e->getMessage();
      
  }
  
      
}

function getCityFromAddress($address) {
    // URL encode the address
    $address_encoded = urlencode($address);

    // Nominatim forward geocoding
    $url = "https://nominatim.openstreetmap.org/search?q=$address_encoded&format=json&addressdetails=1&limit=1";

    // Set user agent (required by Nominatim)
    $opts = [
        "http" => [
            "header" => "User-Agent: MyFleetApp/1.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);

    $response = @file_get_contents($url, false, $context);
    if (!$response) return '';

    $data = json_decode($response, true);
    if (empty($data)) return '';

    $address_info = $data[0]['address'];

    // Get city / town / village
    if (isset($address_info['city'])) {
        return $address_info['city'];
    } elseif (isset($address_info['town'])) {
        return $address_info['town'];
    } elseif (isset($address_info['village'])) {
        return $address_info['village'];
    } else {
        return ''; // fallback
    }
}



function get_city_as_location($lat,$long){
	try{
		// echo "http://192.168.20.244:777/get_city_province?lat=" . $lat . "&lon=" . $long;
		// die;
		// Get the JSON response from the API
        $response = file_get_contents("http://192.168.20.244:777/get_city_province?lat=" . $lat . "&lng=" . $long);
        
        // Decode the JSON response into a PHP associative array
        $data = json_decode($response, true);
		// var_dump($data);
		// die;
        
        // Check if the response contains the expected data
        if (isset($data['city']) && isset($data['province'])) {
            return [$data['city'], $data['province']];
        } else {
            throw new Exception("Unexpected response format");
        }
    } catch (Exception $e) {
        echo 'Message: ' . $e->getMessage();
    }
}

function getNearestArea($lat, $long) {
	try{
		$resp = file_get_contents("http://192.168.20.251/near_by_area.php?lat=".$lat."&lon=".$long);
			$resp = explode(",", $resp);
			return $resp;
		}
		//catch exception
		catch(Exception $e) {
		echo 'Message: ' .$e->getMessage();
		}
}


// function getGeocodedLocation($lat, $long) {
// 	try
// 	{
// 		$resp = file_get_contents("http://192.168.20.244:777/geopoint?lat=".$lat."&lng=".$long);
// 	  	return $resp;	
// 	}
//     //catch exception
//   catch(Exception $e) {
//     // echo 'Message: ' .$e->getMessage();
//     return "NA";
//   }
// }

function getVehicleDetails($connection, $objectid) {
   $detail =array();
    // echo "OK";die;
            $tsql = "SELECT vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,vd.BRANCH_NAME,vd.FatherName ,vd.Vehicle_Id,vd.City
                FROM VehiclesDetails vd 
                WHERE vd.OBJECTID=".$objectid."";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
    {  
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $detail['REG'] = $row['Vehicle_RegistrationNo'];
            $detail['MAKE'] = $row['Vehicle_Make'];
            $detail['MODEL'] = $row['Vehicle_Model'];
            $detail['YEAR'] = $row['Vehicle_Year'];
            $detail['COLOR'] = $row['Vehicle_Color'];
            $detail['ENG'] = $row['Vehicle_EngineNo'];
            $detail['CHS'] = $row['Vehicle_ChasisNo'];
			$detail['City'] = $row['City'];

		
	

            $detail['CN'] = $row['CustomerName'];
            $detail['DOI'] = $row['Vehicle_DateOfInstallation'];
			$detail['CORP_BRANCH'] = $row['BRANCH_NAME'];
			$Vid = $row['Vehicle_Id'];
			$sub_query1 = "select dbo.[GetVehiclesUserName]($Vid)";
			
			// $params=array();
			$stmt1 = sqlsrv_query($connection, $sub_query1);
			$row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			if ($row1 !== null) {
				$detail['FatherNameuser'] = $row1[0];
			} else {
				$detail['FatherNameuser'] = $row['FatherName']; // or some default value
			}


			$detail['FatherName'] = $row['FatherName'];
			// $detail['FatherNameuser'] = $row1[0];
        }  
         return $detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}



function getVehicleDetails_V_ID($connection, $vehicleid) {
	$detail =array();
	 // echo "OK";die;
			 $tsql = "SELECT vd.Vehicle_RegistrationNo,vd.Vehicle_Make , vd.Vehicle_Model , vd.Vehicle_Year , vd.Vehicle_Color, vd.Vehicle_EngineNo ,vd.Vehicle_ChasisNo ,vd.CustomerName,vd.Vehicle_DateOfInstallation ,vd.BRANCH_NAME,vd.FatherName ,vd.Vehicle_Id
				 FROM VehiclesDetails vd 
				 WHERE vd.Vehicle_Id=".$vehicleid."";  
	
	 /* Execute the query. */  
 
	 $stmt = sqlsrv_query( $connection, $tsql);  
		
	 if ( $stmt )  
	 {  
		 while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
		 {
			 // print_r($row);
			 $detail['REG'] = $row['Vehicle_RegistrationNo'];
			 $detail['MAKE'] = $row['Vehicle_Make'];
			 $detail['MODEL'] = $row['Vehicle_Model'];
			 $detail['YEAR'] = $row['Vehicle_Year'];
			 $detail['COLOR'] = $row['Vehicle_Color'];
			 $detail['ENG'] = $row['Vehicle_EngineNo'];
			 $detail['CHS'] = $row['Vehicle_ChasisNo'];
 
		 
	 
 
			 $detail['CN'] = $row['CustomerName'];
			 $detail['DOI'] = $row['Vehicle_DateOfInstallation'];
			 $detail['CORP_BRANCH'] = $row['BRANCH_NAME'];
			 $Vid = $row['Vehicle_Id'];
			 $sub_query1 = "select dbo.[GetVehiclesUserName]($Vid)";
			 
			 // $params=array();
			 $stmt1 = sqlsrv_query($connection, $sub_query1);
			 $row1=sqlsrv_fetch_array( $stmt1, SQLSRV_FETCH_NUMERIC);
			 if ($row1 !== null) {
				 $detail['FatherNameuser'] = $row1[0];
			 } else {
				 $detail['FatherNameuser'] = 'No Name Found'; // or some default value
			 }
 
 
			 $detail['FatherName'] = $row['FatherName'];
			 // $detail['FatherNameuser'] = $row1[0];
		 }  

		//  var_dump($detail);
		//  die;
		  return $detail;
	 }   
	 else   
	 {  
		  echo "Error in statement execution.\n";  
		  die( print_r( sqlsrv_errors(), true));  
	 }  
 }

function getVehicleDetails2($connection, $vid) {
   $detail =array();
    // echo "OK";die;
            $tsql = "SELECT cdv.Vehicle_RegistrationNo,cdv.Vehicle_Make , cdv.Vehicle_Model , cdv.Vehicle_Year , cdv.Vehicle_Color, cdv.Vehicle_EngineNo ,cdv.Vehicle_ChasisNo,cdv.CustomerName,cdv.Vehicle_DateOfInstallation 
                FROM CRMVehiclesDetails_V cdv 
                WHERE Vehicle_Id = ".$vid."";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
    {  
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $detail['REG'] = $row['Vehicle_RegistrationNo'];
            $detail['MAKE'] = $row['Vehicle_Make'];
            $detail['MODEL'] = $row['Vehicle_Model'];
            $detail['YEAR'] = $row['Vehicle_Year'];
            $detail['COLOR'] = $row['Vehicle_Color'];
            $detail['ENG'] = $row['Vehicle_EngineNo'];
            $detail['CHS'] = $row['Vehicle_ChasisNo'];
            $detail['CN'] = $row['CustomerName'];
            $detail['DOI'] = $row['Vehicle_DateOfInstallation'];
        }  
         return $detail;
    }   
    else   
    {  
         echo "Error in statement execution.\n";  
         die( print_r( sqlsrv_errors(), true));  
    }  
}

function getCustomerDetails($connection, $objectid) {
	$cust_detail =array();
	 $tsql = "SELECT C.FNAME ,A.VEH_REG FROM dbo.VEHICLES AS A INNER JOIN
		dbo.INSTALLATION AS B ON A.V_ID = B.V_ID INNER JOIN
		dbo.CUSTOMER AS C ON B.CUST_ID = C.CUST_ID WHERE A.OBJECTID = ".$objectid;  
	 /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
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


function get_vehicle_summary($connection,$vehicle_id ,$st,$et,$dates)
{
	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}

	$total_distance = 0;
    $max_speed = 0;
    $speed_sum = 0;
    $packet_count = 0;
    $moving_duration = 0;
    $idle_duration = 0;
    $parked_duration = 0;

    $prev_lat = null;
    $prev_lng = null;
    $prev_time = null;
    $flag = 'parked'; // initial state

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    if ($stmt && sqlsrv_execute($stmt)) {
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            $current_time = $row['GpsTime'];
            $speed = floatval($row['Speed']);
            $ignition = intval($row['Ignition']);
            $lat = floatval($row['Y']);
            $lng = floatval($row['X']);

            // Distance calculation
            if ($prev_lat !== null && $prev_lng !== null && $speed > 0 && $ignition == 1) {
                $total_distance += getDistance($prev_lat, $prev_lng, $lat, $lng);
            }
            $prev_lat = $lat;
            $prev_lng = $lng;

            // Duration calculation
            if ($prev_time !== null) {
                $interval_seconds = ($current_time->getTimestamp() - $prev_time->getTimestamp());

                if ($flag === 'running') {
                    $moving_duration += $interval_seconds;
                } elseif ($flag === 'idle') {
                    $idle_duration += $interval_seconds;
                } else {
                    $parked_duration += $interval_seconds;
                }
            }

            // Update max speed and sum for average
            if ($speed > 5 && $ignition == 1) {
                $flag = 'running';
                $max_speed = max($max_speed, $speed);
                $speed_sum += $speed;
                $packet_count++;
            } elseif ($speed == 0 && $ignition == 1) {
                $flag = 'idle';
            } else {
                $flag = 'parked';
            }

            $prev_time = $current_time;
        }
    }

    $avg_speed = $packet_count > 0 ? $speed_sum / $packet_count : 0;

    return [
        "total_distance" => round($total_distance, 2),  // KM
        "max_speed" => $max_speed,                       // KPH
        "avg_speed" => round($avg_speed, 2),            // KPH
        "moving_duration" => seconds2human($moving_duration),          
        "idle_duration" => seconds2human($idle_duration),             
        "parked_duration" => seconds2human($parked_duration)          
    ];
}

function get_vehicle_timeline($connection, $vehicle_id, $st, $et, $dates)
{

	$s = explode(" ",$st);
                            
	$e = explode(" ",$et);

	$count = count($dates);
	$sub_query="";
	$params = array();
	for ($i=0;$i<$count;$i++){
		if ($i==0){
			if($count==1){

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? and GpsTime <= ? order by GpsTime Asc";
			
				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				array_push( $params,$et);
			}
			else{

				$d1 = explode("-",$dates[$i]);
				$tdate = "TrackData".$d1[0].$d1[1].$d1[2]."";
				
				$sub_query  = "select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
				[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ? and GpsTime >= ? union";

				array_push( $params,$vehicle_id);
				array_push( $params,$st);
				
			}

		}
		else if ($i==$count-1){
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal] from 
			[Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?  and GpsTime <= ? order by GpsTime Asc ";

			array_push( $params,$vehicle_id);
			array_push( $params,$et);
		}
		else{
			$d1 = explode("-",$dates[$i]);
			$tdate = 'TrackData'.$d1[0].$d1[1].$d1[2].'';
			$sub_query  .= " select [V_Id]      ,[ServerTime]      ,[GpsTime]      ,[Y]      ,[X]      ,[Angle]      ,[Speed]      ,[Altitude]      ,[Valid],[Satelites],[Ignition],[EngineCut],[Battery],[BackupBattery],[PowerVolt],[GSMSignal]
			from [Tracking].[dbo].[".$tdate."]  with(nolock) where V_Id = ?   union";
			array_push( $params,$vehicle_id);
			

		}

	}


	$rows = [];
	$currentState = null;
	$stateStartTime = null;
	$startLat = $startLng = null;
	$latLngs = []; // Keyed by a unique ID
	$stateBlocks = [];

	$counter = 0; // Unique index for each lat/lng

    $stmt = sqlsrv_prepare($connection, $sub_query, $params);
    if ($stmt && sqlsrv_execute($stmt)) {
		while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

			// Determine state
			if ($row['Ignition'] == 1 && $row['Speed'] > 5) $state = 'MOVING';
			elseif ($row['Ignition'] == 1 && $row['Speed'] == 0) $state = 'IDLE';
			else $state = 'PARKED';

			if ($currentState === null) {
				$currentState = $state;
				$stateStartTime = $row['GpsTime'];
				$startLat = $row['Y'];
				$startLng = $row['X'];
				continue;
			}

			if ($state !== $currentState) {
				$duration = gmdate("H:i:s", $row['GpsTime']->getTimestamp() - $stateStartTime->getTimestamp());

				$block = [
					'status'       => $currentState,
					'start_time'   => $stateStartTime->format('Y-m-d h:i:s A'),
					'start_key'    => $counter,
					'start_lat'    => $startLat,
					'start_lng'    => $startLng,
					'end_time'     => $row['GpsTime']->format('Y-m-d h:i:s A'),
					'end_key'      => $counter + 1,
					'end_lat'      => $row['Y'],
					'end_lng'      => $row['X'],
					'duration'     => $duration
				];

				$latLngs[$counter]     = ['lat' => $startLat, 'lng' => $startLng];
				$latLngs[$counter + 1] = ['lat' => $row['Y'], 'lng' => $row['X']];

				$stateBlocks[] = $block;
				$counter += 2;

				$currentState = $state;
				$stateStartTime = $row['GpsTime'];
				$startLat = $row['Y'];
				$startLng = $row['X'];
			}
		}
	}


	$area_locationData = [];
	if (!empty($latLngs)) {
		$ch = curl_init('http://192.168.20.244:778/bulkgeopoints1');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['coordinates' => array_values($latLngs)]));
		curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
		$apiResponse = curl_exec($ch);
		curl_close($ch);

		$decoded = json_decode($apiResponse, true);
		if (!empty($decoded['locations'])) {
			$area_locationData = $decoded['locations'];
		}
	}

	$rows = [];
	foreach ($stateBlocks as $block) {
		// construct key strings as returned by API
		$startKey = $block['start_lat'] . ',' . $block['start_lng'];
		$endKey   = $block['end_lat'] . ',' . $block['end_lng'];

		$rows[] = [
			'status'        => $block['status'],
			'start_time'    => $block['start_time'],
			'start_address' => $area_locationData[$startKey] ?? $startKey,
			'end_time'      => $block['end_time'],
			'end_address'   => $area_locationData[$endKey] ?? $endKey,
			'duration'      => $block['duration']
		];
	}

	return $rows;

}


function get_load_customer_data($connection, $vehicle_id){
	$detail =array();
    // echo "OK";die;
            $tsql = "Select FNAME , CONT1,CONT3 from ERP_Tracking.dbo.LoadCustomerData where V_ID = $vehicle_id ";  

    /* Execute the query. */  

    $stmt = sqlsrv_query( $connection, $tsql);  
       
    if ( $stmt )  
    {  
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
        	// print_r($row);
            $detail['FNAME'] = $row['FNAME'];
            $detail['CONT1'] = $row['CONT1'];
            $detail['CONT3'] = $row['CONT3'];
          
		}
	}

	$stmt = sqlsrv_query($connection,"SELECT SECONDARY_USER
		FROM [ERP_Tracking].[dbo].[SECURITYS] where VEH_ID = ?", [$vehicle_id]);
	if($stmt){
		while($row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC))  
        {
            $detail['CONT4'] = $row['SECONDARY_USER'];
		}
	}	
	return $detail;
}

