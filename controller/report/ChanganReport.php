<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set("pcre.backtrack_limit", "5000000");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000); 
require_once('../database.php');
include('func_excel.php');
include('route.php');
require_once __DIR__ . '/vendor/autoload.php';
include './Classes/PHPExcel.php';

$result = sqlsrv_query($connection_crm,"
SELECT B.V_ID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
inner join INSTALLATION i on i.V_ID = B.V_ID 
inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
WHERE A.[FleetId] = 882 AND B.OBJECTID <> 0 ORDER BY VEH_REG
");
$veh_arr = array();
while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
    array_push($veh_arr,(string) $row[0]);   
}

// $vehicle_id = filter($_GET['vehicle_id']);
// $veh_arr = explode(",", $vehicle_id);

$st = $_GET['st'];
$et = $_GET['et'];
$s = explode(" ",$st);               
$e = explode(" ",$et);
$zones = load_polygon_zones($connection_tavl);
if($_GET['type']=='daily'){

    $dates = getBetweenDates($s[0], $e[0]);

    $objPHPExcel = new PHPExcel();

    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => 'FFFFFF') // Set text color to white
        ),
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => '425385') // Yellow background color
        )
    );

    $borderStyleArray = array(
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => array('rgb' => '000000'), // Black color
            ),
        ),
    );

        // Define style for centering data
        $centerStyle = [
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ],
    ];
  
    $sheetcount=0;
    foreach($dates as $date){
        $cell_count = 2;
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($sheetcount);
        $objPHPExcel->getActiveSheet()->setTitle($date); 
        $sheetcount+=1;
        $objPHPExcel->getActiveSheet()->mergeCells('B1:M1');
        $objPHPExcel->getActiveSheet()->getStyle("B1")->getFont()->setSize(16);
        $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        // Set vertical alignment to center
        $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // Set horizontal alignment to center
        $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1', "Daily MCML/KTS Fleet Vehicles Violation Report");
        
        $cell_count+=1;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  'Date of Report :');
        $objPHPExcel->getActiveSheet()->getStyle("B".$cell_count)->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  $date);
        $cell_count+=2;

        // Set column widths
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15); // S.No
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Registration No
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Arrival Violation
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20); // Exit Violation
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15); // Overspeeding
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20); // Harsh acceleration
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15); // Harsh brake
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15); // Excess Idling
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20); // Arrival time
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(20); // Exit time
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(25); // Vehicle start ignition time
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20); // KMs from start to plant
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(25); // Kms from plant to last drop
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20); // Total Violation Count
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(20); 
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(20); 
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20); 


        // Table
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  'S.No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  'Registration No');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$cell_count,  'Tracker Reporting');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$cell_count,  'Arrival Violation');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$cell_count,  'Exit Violation');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$cell_count,  'Overspeeding');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$cell_count,  'Harsh acceleration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$cell_count,  'Harsh brake');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$cell_count,  'Excess Idling');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$cell_count,  'Plant Arrival time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$cell_count,  'Plant Exit time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$cell_count,  'Vehicle start ignition time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$cell_count,  'KMs from start to plant');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$cell_count,  'Kms from plant to last drop');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('P'.$cell_count,  'Total Violation Count');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$cell_count,  'First pickup time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$cell_count,  'Plant location');
        $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':R'.$cell_count)->applyFromArray($styleArray);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':R'.$cell_count)->applyFromArray($borderStyleArray);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':R'.$cell_count)->applyFromArray($centerStyle);

        $cell_count+=1;
        $count = 1;
        foreach($veh_arr as $v_id){

            [$veh_reg,$objectid] = getvehicleregister($connection_crm,$v_id);
            $cordinates='';
            if (array_key_exists($veh_reg,$route)){
                $cordinates=$route[$veh_reg];
            }
            [$gps_time,$NR] = getvehiclelocaton($connection_tracking,$v_id);
            $report = getchanganReport($connection_tracking,$date,$v_id,$cordinates,$NR,$objectid,$connection_tavl,$zones);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  $count);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  $veh_reg);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$cell_count,  $gps_time);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$cell_count,  $report['lateViolation']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$cell_count,  $report['lateExitViolation']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$cell_count,  $report['Overspeeding']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$cell_count,  $report['Harsh acceleration']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$cell_count,  $report['Harsh brake']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$cell_count,  $report['Excess idling']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$cell_count,  $report['Arrival time']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$cell_count,  $report['Exit time']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$cell_count,  $report['Vehicle start ignition time']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$cell_count,  $report['KMs from start to plant']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$cell_count,  $report['Kms from plant to last drop']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('P'.$cell_count,  $report['countviolation']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$cell_count,  $report['First_pickup_time']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$cell_count,  $report['Head office']);
            
            // Violation color
            if ($report['lateViolation'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('E'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }
            if ($report['lateExitViolation'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('F'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }
            if ($report['Overspeeding'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('G'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }
            if ($report['Harsh acceleration'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('H'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }
            if ($report['Harsh brake'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('I'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }
            if ($report['Excess idling'] > 0) {
                $objPHPExcel->getActiveSheet()->getStyle('J'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }

            if ($report['Head office'] == 'Not Reached' || $report['Head office'] == 'NA') {
                $objPHPExcel->getActiveSheet()->getStyle('R'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
            }

            // $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':O'.$cell_count)->applyFromArray($styleArray);
            $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':R'.$cell_count)->applyFromArray($borderStyleArray);
            $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':R'.$cell_count)->applyFromArray($centerStyle);

            $cell_count+=1;
            $count+=1;
            // die;

        }
        
    }

    // Set vertical alignment to middle for merged cells
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'MCML.xlsx';

    // Clear any previously buffered output
    ob_end_clean();

    // Set headers for file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'. $filename .'"');
    header('Cache-Control: max-age=0');

    // Save the Excel file directly to the browser
    $objWriter->save('php://output');
    // Terminate the script to prevent any additional output
    exit;
}
else if($_GET['type']=='montly'){
    $dates = getBetweenDates1($s[0], $e[0]);

    $objPHPExcel = new PHPExcel();

    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => 'FFFFFF') // Set text color to white
        ),
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => '425385') // Yellow background color
        )
    );

    $borderStyleArray = array(
        'borders' => array(
            'allborders' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
                'color' => array('rgb' => '000000'), // Black color
            ),
        ),
    );

    // Define style for centering data
    $centerStyle = [
        'alignment' => [
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
            'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        ],
    ];


    $sheetcount=0;
    $count = 1;
    $cell_count = 2;
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($sheetcount);


    $objPHPExcel->getActiveSheet()->mergeCells('B1:M1');
    $objPHPExcel->getActiveSheet()->getStyle("B1")->getFont()->setSize(16);
    $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    // Set vertical alignment to center
    $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    // Set horizontal alignment to center
    $objPHPExcel->getActiveSheet()->getStyle('B1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B1', "Montly MCML/KTS Fleet Vehicles Violation Report");
    
    $cell_count+=1;
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  'Date of Report :');
    $objPHPExcel->getActiveSheet()->getStyle("B".$cell_count)->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  $st." to ".$et);
    $cell_count+=2;
    // Set column widths
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15); // S.No
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Registration No
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Arrival Violation
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20); // Exit Violation
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15); // Overspeeding
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20); // Harsh acceleration
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15); // Harsh brake
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15); // Excess Idling
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(25); // Arrival time
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(25); // Exit time
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);


    // Table
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  'S.No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  'Registration No');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$cell_count,  'Total Arrival Violation');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$cell_count,  'Total Exit Violation');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$cell_count,  'Total Overspeeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$cell_count,  'Total Harsh acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$cell_count,  'Total Harsh brake');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$cell_count,  'Total Excess Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$cell_count,  'KMs from start to plant');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$cell_count,  'Kms from plant to last drop');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$cell_count,  'Total Violation Count');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$cell_count,  'Total Not Reached');
    $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':M'.$cell_count)->applyFromArray($styleArray);
    $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':M'.$cell_count)->applyFromArray($borderStyleArray);
    $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':M'.$cell_count)->applyFromArray($centerStyle);



    $vehiclesData = [];
    // $cell_count += 1;

foreach($veh_arr as $v_id){


    [$veh_reg,$objectid] = getvehicleregister($connection_crm, $v_id);
    $cordinates = '';
    
    if (array_key_exists($veh_reg, $route)) {
        $cordinates = $route[$veh_reg];
    }
    
    [$gps_time, $NR] = getvehiclelocaton($connection_tracking, $v_id);
    
    $TotalArrivalViolation = 0;
    $TotallateExitViolation = 0;
    $TotalOverspeeding = 0;
    $TotalHarsh_acceleration = 0;
    $TotalHarsh_brake = 0;
    $TotalExcess_idling = 0;
    $TotalKMs_from_start_to_plant = 0;
    $TotalKMs_from_plant_to_last_drop = 0;
    $Totalcountviolation = 0;
    $TotalNotReached = 0;
    
    foreach($dates as $date){
        // $report = getchanganReport($connection_tracking, $date, $v_id, $cordinates, $NR);
        $report = getchanganReport($connection_tracking,$date,$v_id,$cordinates,$NR,$objectid,$connection_tavl,$zones);
        
        $TotalArrivalViolation += $report['lateViolation'];
        $TotallateExitViolation += $report['lateExitViolation'];
        $TotalOverspeeding += $report['Overspeeding'];
        $TotalHarsh_acceleration += $report['Harsh acceleration'];
        $TotalHarsh_brake += $report['Harsh brake'];
        $TotalExcess_idling += $report['Excess idling'];
        $TotalKMs_from_start_to_plant += $report['KMs from start to plant'];
        $TotalKMs_from_plant_to_last_drop += $report['Kms from plant to last drop'];
        $Totalcountviolation += $report['countviolation'];
        if ($report['Head office'] == 'Not Reached') {
            $TotalNotReached += 1;
        }
    }
    
    $vehiclesData[] = [
        'veh_reg' => $veh_reg,
        'TotalArrivalViolation' => $TotalArrivalViolation,
        'TotallateExitViolation' => $TotallateExitViolation,
        'TotalOverspeeding' => $TotalOverspeeding,
        'TotalHarsh_acceleration' => $TotalHarsh_acceleration,
        'TotalHarsh_brake' => $TotalHarsh_brake,
        'TotalExcess_idling' => $TotalExcess_idling,
        'TotalKMs_from_start_to_plant' => $TotalKMs_from_start_to_plant,
        'TotalKMs_from_plant_to_last_drop' => $TotalKMs_from_plant_to_last_drop,
        'Totalcountviolation' => $Totalcountviolation,
        'TotalNotReached' => $TotalNotReached
    ];
}

usort($vehiclesData, function($a, $b) {
    return $b['Totalcountviolation'] <=> $a['Totalcountviolation'];
});
$sheetcount=1;
foreach ($vehiclesData as $data) {
    $cell_count++;
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$cell_count,  $sheetcount);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$cell_count,  $data['veh_reg']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$cell_count,  $data['TotalArrivalViolation']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$cell_count,  $data['TotallateExitViolation']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$cell_count,  $data['TotalOverspeeding']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$cell_count,  $data['TotalHarsh_acceleration']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$cell_count,  $data['TotalHarsh_brake']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$cell_count,  $data['TotalExcess_idling']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$cell_count,  $data['TotalKMs_from_start_to_plant']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.$cell_count,  $data['TotalKMs_from_plant_to_last_drop']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$cell_count,  $data['Totalcountviolation']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$cell_count,  $data['TotalNotReached']);

    if ($data['TotalArrivalViolation'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('D'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotallateExitViolation'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('E'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotalOverspeeding'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('F'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotalHarsh_acceleration'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('G'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotalHarsh_brake'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('H'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotalExcess_idling'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('I'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    if ($data['TotalNotReached'] > 0) {
        $objPHPExcel->getActiveSheet()->getStyle('M'.$cell_count)->getFont()->getColor()->setRGB('FF0000');
    }
    $sheetcount+=1;
    $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':M'.$cell_count)->applyFromArray($borderStyleArray);
    $objPHPExcel->getActiveSheet()->getStyle('B'.$cell_count.':M'.$cell_count)->applyFromArray($centerStyle);
}


    // Set vertical alignment to middle for merged cells
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'MCML.xlsx';
    // Clear any previously buffered output
    ob_end_clean();

    // Set headers for file download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'. $filename .'"');
    header('Cache-Control: max-age=0');

    // Save the Excel file directly to the browser
    $objWriter->save('php://output');
    // Terminate the script to prevent any additional output
    exit;


   
   

}















?>