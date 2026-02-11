<?php 


session_start();
include('database.php');
include('func_excel.php');
require_once __DIR__ . '/vendor/autoload.php';
include './Classes/PHPExcel.php';

if(!array_key_exists('FleetId',$_SESSION)){
  echo "Session timeout please login again";
  die;
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;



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

$type = $_POST['type'];
$objPHPExcel = new PHPExcel();

if($type=='geofenceEntry'){
    $objectids = $_POST['objectids'];
    $obj_arr = explode(",", $objectids);
    $st = $_POST['st'];
    $et = $_POST['et'];


   $url = 'http://iot.itecknologi.com:8000/report/geofence_report';

    // JSON data to be sent in the request
    $data = array(
        "st" => $st,
        "et" => $et,
        "objects" => $obj_arr
    );

    // Convert the data to JSON format
    $json_data = json_encode($data);

    // Set the appropriate headers for JSON content
    $headers = array(
        'Content-Type: application/json'
    );

    // Make the POST request
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true); // Include headers in response
   

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);    
    $respond = array();
    if ($http_code == 200) {

        // echo $response;
        // die;
        list($responseHeaders, $responseBody) = explode("\r\n\r\n", $response, 2);

        // Find and parse the Content-Disposition header
        $contentDisposition = null;
        foreach (explode("\r\n", $responseHeaders) as $header) {
            if (stripos($header, 'Content-Disposition:') !== false) {
                $contentDisposition = trim($header);
                break;
            }
        }
        $filename=null;
        if ($contentDisposition !== null) {
            // Extract filename from the header
            preg_match('/filename=([\'"]?)([^\'"]+)\1/', $contentDisposition, $matches);
            $filename = isset($matches[2]) ? $matches[2] : 'unknown_filename';
        } 
        // $filename="test.xlsx";
       
        $result = file_put_contents('geofence/'.$filename, $responseBody);

        if ($result !== false) {
            // echo "Excel file saved successfully!";
            $respond['filename']=$filename;
            $respond['status']=true;
            $respond['messages']="Excel file saved successfully!";
        } else {
            $respond['filename']=$filename;
            $respond['status']=false;
            $respond['messages']="Error saving Excel file.";
        }
        
    } else {
        // echo "Request failed with status code: " . $http_code;
        $respond['status']=false;
        $respond['messages']="Request failed with status code: " . $http_code;
    }

    ob_start();
		header('Content-type: application/json');
		echo json_encode($respond);
		header("Connection: close");
		header("Content-length: " . (string)ob_get_length());
		ob_end_flush();
		die;

}
else if($type=='trip_report'){
  $vehicle_id = $_POST['vehicle_id']; // Comma-separated string
  $objectids = $_POST['objectids'];   // Comma-separated string
  $st = $_POST['st'];
  $et = $_POST['et'];
  
  $url = 'http://192.168.20.239:802/trip_report';

  $data = array(
      "vehicle_ids" => $vehicle_id,
      "object_ids" => $objectids,
      "start_date" => $st,
      "end_date" => $et
  );

  $json_data = json_encode($data);

  $headers = array(
      'Content-Type: application/json'
  );

  // Initialize cURL
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_HEADER, true); // Include headers in response

  $response = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

  // Get header size to split headers and body properly
  $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
  $responseHeaders = substr($response, 0, $header_size);
  $responseBody = substr($response, $header_size);

  curl_close($ch);

  $respond = array();

  if ($http_code == 200) {
      // Create a safe filename
      $filename = 'trip_report_' . date('Ymd_His') . '.xlsx';
      $savePath = 'tripreport/' . $filename;

      // Ensure 'downloads/' directory exists
      if (!is_dir('tripreport')) {
          mkdir('tripreport', 0755, true);
      }

      $result = file_put_contents($savePath, $responseBody);

      if ($result !== false) {
          $respond['filename'] = $savePath;
          $respond['status'] = true;
          $respond['messages'] = "Excel file saved successfully!";
      } else {
          $respond['status'] = false;
          $respond['messages'] = "Error saving Excel file.";
      }
  } else {
      $respond['status'] = false;
      $respond['messages'] = "Request failed with status code: " . $http_code;
  }

  header('Content-type: application/json');
  echo json_encode($respond);
  die;



}

else if($type == 'monthlyJourney'){
    
  $spreadsheet = new PHPExcel();
  $sheet = $spreadsheet->getActiveSheet();

  // === Insert Logo ===
  $drawing = new PHPExcel_Worksheet_Drawing();
  $drawing->setPath('./assets/images/download.png');
  $drawing->setCoordinates('A2');
  $drawing->setHeight(100);
  $drawing->setWorksheet($sheet);
  $sheet->getRowDimension(2)->setRowHeight(100); // Matches the image height
  $sheet->getColumnDimension('A')->setWidth(20);
  $drawing->setOffsetX(25); 
  $drawing->setOffsetY(10);
  // Alignment and Styles
  $sheet->mergeCells('C2:G2');
  $sheet->setCellValue('C2', 'Monthly Journey Fleet Report');
  $sheet->getStyle('C2')->applyFromArray([
      'font' => ['bold' => true, 'size' => 24],
      'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
  ]);
  // === Report Meta ===
  $sheet->setCellValue('B4', 'Total Vehicles');
  $sheet->mergeCells('B4:D4');
  $sheet->mergeCells('B5:D5');
  $sheet->setCellValue('B5', 'Report For :');
  $sheet->mergeCells('E4:G4');
  $sheet->mergeCells('E5:G5');
  // Set header row
  $headers = ['S#', 'Vehicle #', 'User Name / Under Use', 'Distance Covered', 'AVG.', 'Fuel Burned In Ltrs'];
  $sheet->fromArray($headers, NULL, 'B7');

  // Style for header row
  $sheet->getStyle('B7:G7')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => [
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => ['rgb' => 'D9E1F2'],
      ],
      'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
      'alignment' => [
          'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
          'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      ],
  ]);



  $grandtotaldistance=0;
  $grandtotalavg_speed=0;
  $grandtotalfuel_burned=0;

  $st = $_POST['st'];
  $et = $_POST['et'];
  $s = explode(" ", $st);
  $e = explode(" ", $et);
  $dates = getBetweenDates($s[0], $e[0]);


  $st_obj = new DateTime($st);
  $et_obj = new DateTime($et);

  // Modify the times to match your requirement
  $st_obj->setTime(12, 1, 0);   // 12:01:00
  $et_obj->setTime(11, 59, 59); // 11:59:59

  $formatted_st = $st_obj->format('d-F-Y H:i:s');
  $formatted_et = $et_obj->format('d-F-Y H:i:s');

  $final_report_time = "$formatted_st - $formatted_et";


  $vehicle_id = $_POST['vehicle_id'];
  $vehicle_id_arr = explode(",", $vehicle_id);
      
  $objectids = $_POST['objectids'];
  $obj_arr = explode(",", $objectids);

  $vehiclecount = 0;

  $row = 8;

  $details = getVehicleDetails_list($connection_crm,$objectids);

  foreach ($obj_arr as $obj)
    {
        $vehicle_id = $vehicle_id_arr[$vehiclecount];
        $vehiclecount+=1;

        $sheet->setCellValue("B$row", $row - 7); // S#
        $sheet->setCellValue("C$row", $details[$obj]['REG']);  // VEH_REG
        $sheet->setCellValue("D$row", $details[$obj]['username']);

        $cr = get_summary_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      
        $sheet->setCellValue("E$row", $cr['total_distance']);
        $sheet->setCellValue("F$row", $cr['avg']);
        $sheet->setCellValue("G$row", $cr['fuel_burned']);

        $row++;
    }

  // foreach ($vehicle_id_arr as $vId) {
  //     $vId = trim($vId);
  //     if (empty($vId)) continue;

  //     // 1. Get V_ID for the current reg number
  //     $stmt = sqlsrv_prepare(
  //     $connection_crm,
  //     "SELECT VEH_REG, OBJECTIDINT FROM [ERP_Tracking].[dbo].[VEHICLES] WHERE [V_ID] = ?",
  //     array($vId)
  //     );

  //     if (!sqlsrv_execute($stmt)) {
  //         echo "Error executing query: " . print_r(sqlsrv_errors(), true);
  //         continue;
  //     }

  //     $Vids = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

  //     if (!$Vids || !isset($Vids['VEH_REG']) || !isset($Vids['OBJECTIDINT'])) continue;

  //     $regNum = $Vids['VEH_REG'];
  //     $obj = $Vids['OBJECTIDINT'];

  //     // 2. Get user name using the V_ID
  //     $sub_query1 = "SELECT dbo.[GetVehiclesUserName](?)";
  //     $stmt1 = sqlsrv_prepare($connection_crm, $sub_query1, array($vId));

  //     if (!sqlsrv_execute($stmt1)) {
  //         echo "Error executing GetVehiclesUserName: " . print_r(sqlsrv_errors(), true);
  //         continue;
  //     }

  //     $row1 = sqlsrv_fetch_array($stmt1, SQLSRV_FETCH_NUMERIC);

  //     // 3. Prepare your result data
  //     $username = 'No Name Found';

  //     if ($row1[0] != '-' && isset($row1[0]) && !empty($row1[0])) {
  //         $username = $row1[0];
  //     } else {
  //         $stmt2 = sqlsrv_prepare($connection_crm, "SELECT TOP 1 
  //         [CustomerName]
  //         FROM [ERP_Tracking].[dbo].[VehiclesDetails] where Vehicle_Id = ?", [$vId]);
  //         if (sqlsrv_execute($stmt2)) {
  //             $row2 = sqlsrv_fetch_array($stmt2, SQLSRV_FETCH_NUMERIC);
  //             if ($row2 !== null && isset($row2[0])) {
  //                 $username = strtoupper($row2[0]);
  //             }
  //         }
  //     }

  //     $sheet->setCellValue("B$row", $row - 7); // S#
  //     $sheet->setCellValue("C$row", $regNum);  // VEH_REG
  //     $sheet->setCellValue("D$row", $username);

  //     $cr = get_summary_report($connection_tracking,$connection_crm,$obj,$st,$et,$vId,$dates);
    
  //     $sheet->setCellValue("E$row", $cr['total_distance']);
  //     $sheet->setCellValue("F$row", $cr['avg']);
  //     $sheet->setCellValue("G$row", $cr['fuel_burned']);

  //     $row++;
  //     $vehiclecount++;
  // }

  $sheet->setCellValue('E4', $vehiclecount); 
  $sheet->setCellValue('E5', $final_report_time);


  $sheet->getStyle('B4:G5')->applyFromArray([
      'font' => ['bold' => true],
      'fill' => [
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startColor' => ['rgb' => 'D9E1F2']
      ],
      'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
      'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
  ]);


  $sheet->setCellValue('D' . $row, 'Grand Total');
  $sheet->setCellValue('E' . $row, '=SUM(E8:E' . ($row - 1) . ')');
  $sheet->setCellValue('F' . $row, '-');
  $sheet->setCellValue('G' . $row, '=SUM(G8:G' . ($row - 1) . ')');
  $sheet->getStyle('D'.$row .':G'.$row)->applyFromArray([
      'font' => ['bold' => true],
  ]);
  $sheet->getStyle("B8:G$row")->applyFromArray([
      'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
  ]);

  // === Column Widths ===
  foreach (range('B', 'G') as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
  }
  // Freeze pane
  $sheet->freezePane('B8');

  // === Download File ===
  $filename = 'Monthly Journey Fleet Report.xlsx';
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header("Content-Disposition: attachment; filename=\"$filename\"");
  header('Cache-Control: max-age=0');
  ob_clean();

  $writer = new PHPExcel_Writer_Excel2007($spreadsheet);
  ob_end_clean();
  $writer->save('php://output');

  // $writer->save('php://output');
  exit;

}

// else if ($type == 'Agri'){
  

//   $objectids = $_POST['objectids'];
//   $obj_arr = explode(",", $objectids);
  
//   $vehicle_id = filter($_POST['vehicle_id']);
//   $vehicle_id_arr = explode(",", $vehicle_id);

//   // $result = sqlsrv_query($connection_crm,"
            
//   //   SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
//   //   INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
//   //   inner join INSTALLATION i on i.V_ID = B.V_ID 
//   //   inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
//   //   LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
//   //   LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
//   //   WHERE A.[FleetId] = 1036  AND B.OBJECTID <> 0 ORDER BY VEH_REG

//   // ");
//   //   $obj_arr = array();
//   //   $vehicle_id_arr = array();
//   //   while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        
//   //       array_push($obj_arr,(string) $row[0]);
//   //       array_push($vehicle_id_arr,(string) $row[11]);
        
        
//   //   }

  
//   $movements = array();
//   $st = filter($_POST['st']);
//   $et = filter($_POST['et']);


//   $count=0;
//   $s = explode(" ",$st);               
//   $e = explode(" ",$et);
//   $dates = getBetweenDates($s[0], $e[0]);
//   $vehicle_count=0;
//   // $vehicle_id = filter($_POST['vehicle_id']);
//   // $vehicle_id_arr = explode(",", $vehicle_id);
//   $dates=tablecheck($connection_tracking,$dates);
 
//   $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//   $filename = 'Agri.xlsx';
//   $objPHPExcel->createSheet();
//   $objPHPExcel->setActiveSheetIndex(0);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Gomajee Agri Science (Pvt) Limited");
//   $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
//   $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
//   $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
//   $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);


//   $headerStyle = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '51b454'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,

//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );



 

//   $headerStyle1 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'e5b93c'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//   ),
//   'borders' => array(
//       'allborders' => array(
//           'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//           'color' => array('rgb' => '000000') // Black border color
//       ),
//   ),
//   );


//   $headerStyle2 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'a3c7d5'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//   ),
//   'borders' => array(
//       'allborders' => array(
//           'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//           'color' => array('rgb' => '000000') // Black border color
//       ),
//   ),
//   );
//   $headerStyle3 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '000000'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );


//   $headerStyle4 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '2e86c1'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 10
//     ),
//   );

//   $headerStyle5 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'ed7c31'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 9,
//     ),
//   );

//   $headerStyle6 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'FF0000'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );
//   $headerStyle7 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'f2aeaa'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 9,
//     ),
//   );
//   $headerStyle8 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '548235'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'bold' => true,
//         'color' => array('rgb' => 'FFFFFF')
//     ),
    
//   );
//   $headerStyle9 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'e2f3ce'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'bold' => true,
        
//     ),
    
//   );
//   $headerStyle10 = array(
    
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
    
//   );



//   // Time slot

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L4', "Time Slot 1");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('M4', "Time Slot 2");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('N4', "Time Slot 3");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('T4', "10:00:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('U4', "8:30:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('V4', "B/W");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('W4', "9:30:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('X4', "12:00:00 PM");

//   // Heading
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', "Regions  / Zones");
//   $objPHPExcel->getActiveSheet()->mergeCells('A5:A6');
//   $objPHPExcel->getActiveSheet()->getStyle('A5:A6')->applyFromArray($headerStyle);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', "Territories");
//   $objPHPExcel->getActiveSheet()->mergeCells('B5:B6'); 
//   $objPHPExcel->getActiveSheet()->getStyle('B5:B6')->applyFromArray($headerStyle);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5', "Vehicles Reg #");
//   $objPHPExcel->getActiveSheet()->mergeCells('C5:C6');
//   $objPHPExcel->getActiveSheet()->getStyle('C5:C6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', "User Name");
//   $objPHPExcel->getActiveSheet()->mergeCells('D5:D6');
//   $objPHPExcel->getActiveSheet()->getStyle('D5:D6')->applyFromArray($headerStyle);


 


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5', "Contact #");
//   $objPHPExcel->getActiveSheet()->mergeCells('E5:E6'); 
//   $objPHPExcel->getActiveSheet()->getStyle('E5:E6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5', "Vehicle Make & Model ");
//   $objPHPExcel->getActiveSheet()->mergeCells('F5:F6');
//   $objPHPExcel->getActiveSheet()->getStyle('F5:F6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->getStyle('G5:G6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5', "First Ignition ON Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('H5:H6');
//   $objPHPExcel->getActiveSheet()->getStyle('H5:H6')->applyFromArray($headerStyle1);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('I5', "Last Ignition OFF Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('I5:I6');
//   $objPHPExcel->getActiveSheet()->getStyle('I5:I6')->applyFromArray($headerStyle1);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5', "Working Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('J5:J6');
//   $objPHPExcel->getActiveSheet()->getStyle('J5:J6')->applyFromArray($headerStyle1);

//   $objPHPExcel->getActiveSheet()->getStyle('K5:K6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->mergeCells('L5:O5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5', "Daily Mileage in Slots");
//   $objPHPExcel->getActiveSheet()->getStyle('L5')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6', "W.H ( 6:00 AM 08:00 PM )");
//   $objPHPExcel->getActiveSheet()->getStyle('L6')->applyFromArray($headerStyle2);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6', "N.H  (08:00PM-12:00PM)");
//   $objPHPExcel->getActiveSheet()->getStyle('M6')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6', "L.N.H (00:01 AM 06:00AM)");
//   $objPHPExcel->getActiveSheet()->getStyle('N6')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('O6', "Total  ( WH + NH+ LNH )");
//   $objPHPExcel->getActiveSheet()->getStyle('O6')->applyFromArray($headerStyle1);


//   $objPHPExcel->getActiveSheet()->getStyle('P5:P6')->applyFromArray($headerStyle3);


//   $objPHPExcel->getActiveSheet()->mergeCells('Q5:R5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q5', "Mileage Other Breakup");
//   $objPHPExcel->getActiveSheet()->getStyle('Q5')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q6', "KMs runs out of Territory");
//   $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('R6', "KMs run Sunday and Public Holidays");
//   $objPHPExcel->getActiveSheet()->getStyle('R6')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->getStyle('S5:S6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('T5', "Working hours (Yes) | if Above 10 Hours");
//   $objPHPExcel->getActiveSheet()->mergeCells('T5:T6');
//   $objPHPExcel->getActiveSheet()->getStyle('T5:T6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('U5', "On Time If Till  8:30 am");
//   $objPHPExcel->getActiveSheet()->mergeCells('U5:U6');
//   $objPHPExcel->getActiveSheet()->getStyle('U5:U6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('V5', "Late| B/W 8:30  am to 9:30 am");
//   $objPHPExcel->getActiveSheet()->mergeCells('V5:V6');
//   $objPHPExcel->getActiveSheet()->getStyle('V5:V6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('W5', "Leave| B/w 9:30 am to 12  PM");
//   $objPHPExcel->getActiveSheet()->mergeCells('W5:W6');
//   $objPHPExcel->getActiveSheet()->getStyle('W5:W6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('X5', "Absent | After 12 PM");
//   $objPHPExcel->getActiveSheet()->mergeCells('X5:X6');
//   $objPHPExcel->getActiveSheet()->getStyle('X5:X6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->getStyle('Y5:Y6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->mergeCells('Z5:AF5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z5', "PAYMENT PROCEDURE");
//   $objPHPExcel->getActiveSheet()->getStyle('Z5')->applyFromArray($headerStyle6);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z6', "Average");
//   $objPHPExcel->getActiveSheet()->getStyle('Z6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "KM Allowed");
//   $objPHPExcel->getActiveSheet()->getStyle('AA6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB6', "LTRs Availed");
//   $objPHPExcel->getActiveSheet()->getStyle('AB6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC6', "Fuel Rate");
//   $objPHPExcel->getActiveSheet()->getStyle('AC6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD6', "Fuel Amount");
//   $objPHPExcel->getActiveSheet()->getStyle('AD6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE6', "Other Expenses @ Rs. 3 / Allowed KMs");
//   $objPHPExcel->getActiveSheet()->getStyle('AE6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF6', "Total");
//   $objPHPExcel->getActiveSheet()->getStyle('AF6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->getStyle('AG5:AG6')->applyFromArray($headerStyle3);






//   // $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "A");
//   // $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle7);





//   $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
//   $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
//   $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
//   $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Set width for column D
//   $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15); // Set width for column E
//   $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30); // Set width for column F
//   $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(1);

//   $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);

//   // Data load
//   $count=7;
//   $fuel_prices = get_fuel_prices($connection_crm,$st);
//   $sheet = $objPHPExcel->getActiveSheet();
//   foreach ($obj_arr as $obj) 
//   {


      
//       $details = getVehicleDetails($connection_crm,$obj);
//       $vehicle_id = $vehicle_id_arr[$vehicle_count];
//       $zone_territory = getzone_territory($connection_crm,$vehicle_id);
//       $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);
     
//       // if($vehicle_id ==314379 ){
//       // echo json_encode($polygon);
//       // echo  json_encode($zone_territory['zoneID']);
//       // die;
//       // }
//       $vehicle_count+=1;
//       $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates,$polygon,$zone_territory['zoneID']);

      
//       $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
//       $fuel_avg=0;
//       $fuel_price_value=0;
//       $fuel_type='';
//       if($fuel_avg_array["petrol"] != 0)
//       {
//         $fuel_avg = $fuel_avg_array["petrol"];
//         $fuel_price_value = $fuel_prices["petrol"];
//       }
//       else if($fuel_avg_array["cng"]!=0)
//       {
//         $fuel_avg=$fuel_avg_array["cng"];
//         $fuel_price_value = $fuel_prices["cng"];
//       }
//       else
//       {
//         $fuel_avg = $fuel_avg_array["diesel"];
//         $fuel_price_value = $fuel_prices["diesel"];
//       }

//       $data[] = [
//         'zone' => $zone_territory['zone'],
//         'territory' => $zone_territory['territory'],
//         'username' => $zone_territory['username'],
//         'REG' => $details['REG'],
//         'CN' => $details['CN'],
//         'CellNo' => $details['CellNo'],
//         'MAKE' => $details['MAKE'],
//         'MODEL' => $details['MODEL'],
//         'CellNo' => $details['CellNo'],
//         'First Ignition On Time' => $body['First Ignition On Time'],
//         'Last Ignition Off Time' => $body['Last Ignition Off Time'],
//         'Work Duration' => $body['Work Duration'],
//         'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
//         'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
//         'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
//         'Sunday' => $body['Sunday'],
//         'Working hours Exceeds 10 Hours' => $body['Working hours Exceeds 10 Hours'],
//         'On Time If Till  8:30 am' => $body['On Time If Till  8:30 am'],
//         '8:30  am to 9:30 am' => $body['8:30  am to 9:30 am'],
//         '9:30  am to 12 pm' => $body['9:30  am to 12 pm'],
//         'After 12 PM' => $body['After 12 PM'],
//         'fuel_avg' => $fuel_avg,
//         'fuel_price_value' => $fuel_price_value,
//         'out_of_territory' => $body['out_of_territory']
//     ];
  
//   }

//     usort($data, function ($a, $b) {
//       return strcmp($a['zone'], $b['zone']);  // Sort alphabetically by zone
//     });


//   $L_Grand_total =0;
//   $M_Grand_total = 0;
//   $N_Grand_total = 0;
//   $O_Grand_total = 0;
//   $Q_Grand_total = 0;
//   $AA_Grand_total = 0;
//   $AB_Grand_total = 0;
//   $AD_Grand_total = 0;
//   $AE_Grand_total = 0;
//   $AF_Grand_total = 0;
//   $count_for_total = 7;
//     foreach ($data as $row) 
//     {

//       // $not_including = [93058,92553,92810,90331,92972,89842,93023];
//       $not_including = ["CAA-413","CAB-167","BN-0167","BN-0902","BZC-167","BYD-167","LC-3193","BPC-878","BWG-167","BZG-167","BWF-167"];
//       if (in_array($row['REG'], $not_including)) {
//           continue;
//       }
      
//       if (isset($check_zone)) {    
//       if ($check_zone != $row['zone'] ){
//         $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
//         $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
//         $L_Grand_total =  $L_Grand_total + $L;
//         $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
//         $M_Grand_total =  $M_Grand_total + $M;
//         $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
//         $N_Grand_total =  $N_Grand_total + $N;
//         $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
//         $O_Grand_total =  $O_Grand_total + $O;
//         $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
//         $Q_Grand_total =  $Q_Grand_total + $Q;
//         $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
//         $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
//         $AA_Grand_total =  $AA_Grand_total + $AA;
//         $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
//         $AB_Grand_total =  $AB_Grand_total + $AB;
//         $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AD' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
//         $AD_Grand_total =  $AD_Grand_total + $AD;
//         $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AE' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
//         $AE_Grand_total =  $AE_Grand_total + $AE;
//         $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AF' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
//         $AF_Grand_total =  $AF_Grand_total + $AF;
//         $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

//         $count+=1;
//         $count_for_total = $count;

//       } 
//     }
//       $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':AG'.$count)->applyFromArray($headerStyle10);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $row['zone']);
//       $objPHPExcel->getActiveSheet()->getStyle('A'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $row['territory']);
//       $objPHPExcel->getActiveSheet()->getStyle('B'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count, $row['REG']);
//       $objPHPExcel->getActiveSheet()->getStyle('C'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $row['username']);
//       $objPHPExcel->getActiveSheet()->getStyle('D'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $row['CellNo']);
//       $objPHPExcel->getActiveSheet()->getStyle('E'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $row['MAKE']." & ".$row['MODEL']);
//       $objPHPExcel->getActiveSheet()->getStyle('F'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//       // $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$count, $row['First Ignition On Time']);
//       $objPHPExcel->getActiveSheet()->getStyle('H'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$count, $row['Last Ignition Off Time']);
//       $objPHPExcel->getActiveSheet()->getStyle('I'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$count, $row['Work Duration']);
//       $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$count, round($row['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('L'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$count, round($row['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('M'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$count, round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$count, round($row['W.H ( 6:00 AM 08:00 PM )'])+round($row['N.H  (08:00PM-12:00PM)'])+round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$count, round($row['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$count, round($row['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
      

      

//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$count, $row['Working hours Exceeds 10 Hours']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$count, $row['On Time If Till  8:30 am']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$count, $row['8:30  am to 9:30 am']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('W'.$count, $row['9:30  am to 12 pm']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('X'.$count, $row['After 12 PM']);

//       $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);



//       // echo $fuel_avg;
//       // die;
      

//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z'.$count, $row['fuel_avg'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC'.$count, $row['fuel_price_value'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('L' . $count)->getValue())-($sheet->getCell('Q' . $count)->getValue())-($sheet->getCell('R' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('AA' . $count)->getValue())/($sheet->getCell('Z' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$count,round($val,2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('AC' . $count)->getValue())*($sheet->getCell('AB' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AD' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $val=($sheet->getCell('AA' . $count)->getValue())*3;
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AE' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $val=($sheet->getCell('AD' . $count)->getValue())+($sheet->getCell('AE' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AF' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $objPHPExcel->getActiveSheet()->getStyle('N'.$count.':AF'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

//       $count+=1;
//       // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
//       // echo '<pre>'; // Optional: Adds better readability with line breaks
//       // print_r($body['data']);
//       // echo '</pre>';

//       $check_zone = $row['zone'];
  
//   }

//   $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
//   $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
//   $L_Grand_total =  $L_Grand_total + $L;
//   $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
//   $M_Grand_total =  $M_Grand_total + $M;
//   $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
//   $N_Grand_total =  $N_Grand_total + $N;
//   $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
//   $O_Grand_total =  $O_Grand_total + $O;
//   $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
//   $Q_Grand_total =  $Q_Grand_total + $Q;
//   $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
//   $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
//   $AA_Grand_total =  $AA_Grand_total + $AA;
//   $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
//   $AB_Grand_total =  $AB_Grand_total + $AB;
//   $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AD' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
//   $AD_Grand_total =  $AD_Grand_total + $AD;
//   $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AE' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
//   $AE_Grand_total =  $AE_Grand_total + $AE;
//   $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AF' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
//   $AF_Grand_total =  $AF_Grand_total + $AF;

  
//   $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

//   $count += 1;


//   $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//   $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);






//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,'Grand Total');


//   $objPHPExcel->getActiveSheet()->setCellValue('L'.$count,$L_Grand_total );
//   $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, $M_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, $N_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('O'.$count,$O_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count,$Q_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, $AA_Grand_total);                                          
//   $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, $AB_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, number_format($AD_Grand_total));
//   $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count,number_format($AE_Grand_total) );
//   $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count,number_format($AF_Grand_total) );


//   // die;


 



//   // Clear any previously buffered output
//   ob_end_clean();

//   // Set headers for file download
//   header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//   header('Content-Disposition: attachment;filename="'. $filename .'"');
//   header('Cache-Control: max-age=0');

//   // Save the Excel file directly to the browser
//   $objWriter->save('php://output');
//   // Terminate the script to prevent any additional output
//   exit;

// }
else if ($type == 'Agri'){
  
  // $result = sqlsrv_query($connection_crm,"
            
    // SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
    // INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
    // inner join INSTALLATION i on i.V_ID = B.V_ID 
    // inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
    // LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
    // LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
    // WHERE A.[FleetId] = 1036  AND B.OBJECTID <> 0 ORDER BY VEH_REG

  // ");
  //   $obj_arr = array();
  //   $vehicle_id_arr = array();
  //   while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        
  //       array_push($obj_arr,(string) $row[0]);
  //       array_push($vehicle_id_arr,(string) $row[11]);
        
        
  //   }


  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);


  $objectids = $_POST['objectids'];
  $obj_arr = explode(",", $objectids);
  

  

  
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);


  $count=0;
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);


 
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Agri.xlsx';




  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Gomajee Agri Science (Pvt) Limited");
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);


  $headerStyle = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '51b454'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,

      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );



 

  $headerStyle1 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'e5b93c'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
  ),
  'borders' => array(
      'allborders' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
          'color' => array('rgb' => '000000') // Black border color
      ),
  ),
  );


  $headerStyle2 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'a3c7d5'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
  ),
  'borders' => array(
      'allborders' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
          'color' => array('rgb' => '000000') // Black border color
      ),
  ),
  );
  $headerStyle3 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '000000'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );


  $headerStyle4 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '2e86c1'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 10
    ),
  );

  $headerStyle5 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'ed7c31'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 9,
    ),
  );

  $headerStyle6 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'FF0000'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );
  $headerStyle7 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'f2aeaa'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 9,
    ),
  );
  $headerStyle8 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '548235'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'bold' => true,
        'color' => array('rgb' => 'FFFFFF')
    ),
    
  );
  $headerStyle9 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'e2f3ce'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'bold' => true,
        
    ),
    
  );
  $headerStyle10 = array(
    
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    
  );



  // Time slot

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L4', "Time Slot 1");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('M4', "Time Slot 2");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('N4', "Time Slot 3");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('T4', "10:00:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('U4', "8:30:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('V4', "B/W");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('W4', "9:30:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('X4', "12:00:00 PM");

  // Heading
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', "Regions  / Zones");
  $objPHPExcel->getActiveSheet()->mergeCells('A5:A6');
  $objPHPExcel->getActiveSheet()->getStyle('A5:A6')->applyFromArray($headerStyle);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', "Territories");
  $objPHPExcel->getActiveSheet()->mergeCells('B5:B6'); 
  $objPHPExcel->getActiveSheet()->getStyle('B5:B6')->applyFromArray($headerStyle);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5', "Vehicles Reg #");
  $objPHPExcel->getActiveSheet()->mergeCells('C5:C6');
  $objPHPExcel->getActiveSheet()->getStyle('C5:C6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', "User Name");
  $objPHPExcel->getActiveSheet()->mergeCells('D5:D6');
  $objPHPExcel->getActiveSheet()->getStyle('D5:D6')->applyFromArray($headerStyle);


 


  // $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5', "Contact #");
  // $objPHPExcel->getActiveSheet()->mergeCells('E5:E6'); 
  // $objPHPExcel->getActiveSheet()->getStyle('E5:E6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5', "Vehicle Make & Model ");
  $objPHPExcel->getActiveSheet()->mergeCells('F5:F6');
  $objPHPExcel->getActiveSheet()->getStyle('F5:F6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->getStyle('G5:G6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5', "First Ignition ON Time");
  $objPHPExcel->getActiveSheet()->mergeCells('H5:H6');
  $objPHPExcel->getActiveSheet()->getStyle('H5:H6')->applyFromArray($headerStyle1);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('I5', "Last Ignition OFF Time");
  $objPHPExcel->getActiveSheet()->mergeCells('I5:I6');
  $objPHPExcel->getActiveSheet()->getStyle('I5:I6')->applyFromArray($headerStyle1);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5', "Working Time");
  $objPHPExcel->getActiveSheet()->mergeCells('J5:J6');
  $objPHPExcel->getActiveSheet()->getStyle('J5:J6')->applyFromArray($headerStyle1);

  $objPHPExcel->getActiveSheet()->getStyle('K5:K6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->mergeCells('L5:O5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5', "Daily Mileage in Slots");
  $objPHPExcel->getActiveSheet()->getStyle('L5')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6', "W.H ( 6:00 AM 08:00 PM )");
  $objPHPExcel->getActiveSheet()->getStyle('L6')->applyFromArray($headerStyle2);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6', "N.H  (08:00PM-12:00PM)");
  $objPHPExcel->getActiveSheet()->getStyle('M6')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6', "L.N.H (00:01 AM 06:00AM)");
  $objPHPExcel->getActiveSheet()->getStyle('N6')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('O6', "Total  ( WH + NH+ LNH )");
  $objPHPExcel->getActiveSheet()->getStyle('O6')->applyFromArray($headerStyle1);


  $objPHPExcel->getActiveSheet()->getStyle('P5:P6')->applyFromArray($headerStyle3);


  $objPHPExcel->getActiveSheet()->mergeCells('Q5:R5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q5', "Mileage Other Breakup");
  $objPHPExcel->getActiveSheet()->getStyle('Q5')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q6', "KMs runs out of Territory");
  $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('R6', "KMs run Sunday and Public Holidays");
  $objPHPExcel->getActiveSheet()->getStyle('R6')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->getStyle('S5:S6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('T5', "Working hours (Yes) | if Above 10 Hours");
  $objPHPExcel->getActiveSheet()->mergeCells('T5:T6');
  $objPHPExcel->getActiveSheet()->getStyle('T5:T6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('U5', "On Time If Till  8:30 am");
  $objPHPExcel->getActiveSheet()->mergeCells('U5:U6');
  $objPHPExcel->getActiveSheet()->getStyle('U5:U6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('V5', "Late| B/W 8:30  am to 9:30 am");
  $objPHPExcel->getActiveSheet()->mergeCells('V5:V6');
  $objPHPExcel->getActiveSheet()->getStyle('V5:V6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('W5', "Leave| B/w 9:30 am to 12  PM");
  $objPHPExcel->getActiveSheet()->mergeCells('W5:W6');
  $objPHPExcel->getActiveSheet()->getStyle('W5:W6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('X5', "Absent | After 12 PM");
  $objPHPExcel->getActiveSheet()->mergeCells('X5:X6');
  $objPHPExcel->getActiveSheet()->getStyle('X5:X6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->getStyle('Y5:Y6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->mergeCells('Z5:AF5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z5', "PAYMENT PROCEDURE");
  $objPHPExcel->getActiveSheet()->getStyle('Z5')->applyFromArray($headerStyle6);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z6', "Average");
  $objPHPExcel->getActiveSheet()->getStyle('Z6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "KM Allowed");
  $objPHPExcel->getActiveSheet()->getStyle('AA6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB6', "LTRs Availed");
  $objPHPExcel->getActiveSheet()->getStyle('AB6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC6', "Fuel Rate");
  $objPHPExcel->getActiveSheet()->getStyle('AC6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD6', "Fuel Amount");
  $objPHPExcel->getActiveSheet()->getStyle('AD6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE6', "Other Expenses @ Rs. 3 / Allowed KMs");
  $objPHPExcel->getActiveSheet()->getStyle('AE6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF6', "Total");
  $objPHPExcel->getActiveSheet()->getStyle('AF6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->getStyle('AG5:AG6')->applyFromArray($headerStyle3);






  // $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "A");
  // $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle7);





  $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Set width for column D
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(0); // Set width for column E
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30); // Set width for column F
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
  $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
  $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
  $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(1);

  $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);

  // Data load
  $count=7;
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  $sheet = $objPHPExcel->getActiveSheet();

  foreach ($obj_arr as $obj) 
  {


      
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $zone_territory = getzone_territory($connection_crm,$vehicle_id);
      $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);
     
      // if($vehicle_id ==314379 ){
      // echo json_encode($polygon);
      // echo  json_encode($zone_territory['zoneID']);
      // die;
      // }
      $vehicle_count+=1;
      $qholiday = "SELECT holiday FROM PublicHolidays WHERE date = ?";
			$holiday_params = [$s[0]];
			$result = sqlsrv_prepare($connection_crm, $qholiday, $holiday_params);
			if ($result && sqlsrv_execute($result)) {
				// Check if any rows were returned
				if (sqlsrv_has_rows($result)) {
					// Fetch the holiday name
					$holiday_row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
					$ph = $holiday_row['holiday'];
          $found = $s[0];
					
				} else {
					// No holiday found for the specified date
					
					$ph = '';
          $found = '';
				}
			} 
			else {
				// Handle error if the holiday query fails
				$ph =  '';
        $found = '';
				
			} 
      $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates,$polygon,$zone_territory['zoneID'],$found);

      
      $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
      $fuel_avg=0;
      $fuel_price_value=0;
      $fuel_type='';
      if($fuel_avg_array["petrol"] != 0)
      {
        $fuel_avg = $fuel_avg_array["petrol"];
        $fuel_price_value = $fuel_prices["petrol"];
      }
      else if($fuel_avg_array["cng"]!=0)
      {
        $fuel_avg=$fuel_avg_array["cng"];
        $fuel_price_value = $fuel_prices["cng"];
      }
      else
      {
        $fuel_avg = $fuel_avg_array["diesel"];
        $fuel_price_value = $fuel_prices["diesel"];
      }
      $make = strtolower( $details['MAKE']);
      $make = ucwords($make);

      $model = strtolower( $details['MODEL']);
      $model = ucwords($model);

      $data[] = [
        'zone' => $zone_territory['zone'],
        'territory' => ucfirst(preg_replace('/\d/', '', $zone_territory['territory'])),
        'username' => $zone_territory['username'],
        'REG' => $details['REG'],
        'CN' => $details['CN'],
        
        'MAKE' => $make,
        'MODEL' => $model,
        'CellNo' => $details['CellNo'],
        'First Ignition On Time' => $body['First Ignition On Time'],
        'Last Ignition Off Time' => $body['Last Ignition Off Time'],
        'Work Duration' => $body['Work Duration'],
        'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
        'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
        'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
        'Sunday' => $body['Sunday'],
        'Working hours Exceeds 10 Hours' => $body['Working hours Exceeds 10 Hours'],
        'On Time If Till  8:30 am' => $body['On Time If Till  8:30 am'],
        '8:30  am to 9:30 am' => $body['8:30  am to 9:30 am'],
        '9:30  am to 12 pm' => $body['9:30  am to 12 pm'],
        'After 12 PM' => $body['After 12 PM'],
        'fuel_avg' => $fuel_avg,
        'fuel_price_value' => $fuel_price_value,
        'out_of_territory' => $body['out_of_territory']
    ];
  
  }

    usort($data, function ($a, $b) {
      return strcmp($a['zone'], $b['zone']);  // Sort alphabetically by zone
    });


  $L_Grand_total =0;
  $M_Grand_total = 0;
  $N_Grand_total = 0;
  $O_Grand_total = 0;
  $Q_Grand_total = 0;
  $AA_Grand_total = 0;
  $AB_Grand_total = 0;
  $AD_Grand_total = 0;
  $AE_Grand_total = 0;
  $AF_Grand_total = 0;
  $count_for_total = 7;
    foreach ($data as $row) 
    {

      // $not_including = [93058,92553,92810,90331,92972,89842,93023];
      $not_including = ["BZR-167","BZX-167","BZW-167","BZE-167","BZM-167","BWJ-167","BZT-167","LE-2167","CAK-040","CAA-413","CAB-167","BN-0167","BN-0902","BZC-167","BYD-167","LC-3193","BPC-878","BWG-167","BZG-167","BWF-167","BVP-167","BVN-167","BVM-167","BVL-167"];
      if (in_array($row['REG'], $not_including)) {
          continue;
      }
      
      if (isset($check_zone)) {    
      if ($check_zone != $row['zone'] ){
        $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
        $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
        $L_Grand_total =  $L_Grand_total + $L;
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
        $M_Grand_total =  $M_Grand_total + $M;
        $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
        $N_Grand_total =  $N_Grand_total + $N;
        $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
        $O_Grand_total =  $O_Grand_total + $O;
        $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
        $Q_Grand_total =  $Q_Grand_total + $Q;
        $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
        $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
        $AA_Grand_total =  $AA_Grand_total + $AA;
        $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
        $AB_Grand_total =  $AB_Grand_total + $AB;
        $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AD' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
        $AD_Grand_total =  $AD_Grand_total + $AD;
        $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AE' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
        $AE_Grand_total =  $AE_Grand_total + $AE;
        $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AF' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
        $AF_Grand_total =  $AF_Grand_total + $AF;
        $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

        $count+=1;
        $count_for_total = $count;

      } 
    }
      $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':AG'.$count)->applyFromArray($headerStyle10);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $row['zone']);
      $objPHPExcel->getActiveSheet()->getStyle('A'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $row['territory']);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count, $row['REG']);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $row['username']);
      $objPHPExcel->getActiveSheet()->getStyle('D'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      // $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $row['CellNo']);
      // $objPHPExcel->getActiveSheet()->getStyle('E'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $row['MAKE']." & ".$row['MODEL']);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
      // $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$count, $row['First Ignition On Time']);
      $objPHPExcel->getActiveSheet()->getStyle('H'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$count, $row['Last Ignition Off Time']);
      $objPHPExcel->getActiveSheet()->getStyle('I'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $timeValue = $row['Work Duration'];
      list($hours, $minutes) = explode(':', $timeValue);
      $excelTimeValue = ($hours / 24) + ($minutes / 1440);
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$count, $excelTimeValue);
      $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
      ->getNumberFormat()
      ->setFormatCode('[hh]:mm');
      $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$count, round($row['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('L'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$count, round($row['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('M'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$count, round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$count, round($row['W.H ( 6:00 AM 08:00 PM )'])+round($row['N.H  (08:00PM-12:00PM)'])+round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$count, round($row['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$count, round($row['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
      // if($row['Sunday'] != 0){
      //   $row['Working hours Exceeds 10 Hours']='';
      //   $row['On Time If Till  8:30 am']='';
      //   $row['8:30  am to 9:30 am']='';
      //   $row['9:30  am to 12 pm']='';
      //   $row['After 12 PM']='';
      // }

      
      if ($row['First Ignition On Time'] == ''){
        $row['Working hours Exceeds 10 Hours'] = 'N';
        $row['On Time If Till  8:30 am'] = 'N';
        $row['8:30  am to 9:30 am'] = 'N';
        $row['9:30  am to 12 pm'] = 'N';
        $row['After 12 PM'] = 'Y';
      }

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$count, $row['Working hours Exceeds 10 Hours']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$count, $row['On Time If Till  8:30 am']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$count, $row['8:30  am to 9:30 am']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('W'.$count, $row['9:30  am to 12 pm']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('X'.$count, $row['After 12 PM']);

      $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);



      // echo $fuel_avg;
      // die;
      

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z'.$count, $row['fuel_avg'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC'.$count, $row['fuel_price_value'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('L' . $count)->getValue())-($sheet->getCell('Q' . $count)->getValue())-($sheet->getCell('R' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('AA' . $count)->getValue())/($sheet->getCell('Z' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$count,round($val,2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('AC' . $count)->getValue())*($sheet->getCell('AB' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AD' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $val=($sheet->getCell('AA' . $count)->getValue())*3;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AE' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $val=($sheet->getCell('AD' . $count)->getValue())+($sheet->getCell('AE' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AF' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $objPHPExcel->getActiveSheet()->getStyle('N'.$count.':AF'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

      $count+=1;
      // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      // echo '<pre>'; // Optional: Adds better readability with line breaks
      // print_r($body['data']);
      // echo '</pre>';

      $check_zone = $row['zone'];
  
  }

  $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
  $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
  $L_Grand_total =  $L_Grand_total + $L;
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
  $M_Grand_total =  $M_Grand_total + $M;
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
  $N_Grand_total =  $N_Grand_total + $N;
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
  $O_Grand_total =  $O_Grand_total + $O;
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
  $Q_Grand_total =  $Q_Grand_total + $Q;
  $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
  $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
  $AA_Grand_total =  $AA_Grand_total + $AA;
  $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
  $AB_Grand_total =  $AB_Grand_total + $AB;
  $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AD' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
  $AD_Grand_total =  $AD_Grand_total + $AD;
  $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AE' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
  $AE_Grand_total =  $AE_Grand_total + $AE;
  $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AF' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
  $AF_Grand_total =  $AF_Grand_total + $AF;

  
  $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

  $count += 1;


  $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
  $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);






  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,'Grand Total');
  $objPHPExcel->getActiveSheet()->setCellValue('J' . $count, '=SUM(J7:J' . ($count - 1) . ')');
  $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
  ->getNumberFormat()
  ->setFormatCode('[hh]:mm');

  $objPHPExcel->getActiveSheet()->setCellValue('L'.$count,$L_Grand_total );
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, $M_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, $N_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$count,$O_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count,$Q_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, $AA_Grand_total);                                          
  $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, $AB_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, number_format($AD_Grand_total));
  $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count,number_format($AE_Grand_total) );
  $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count,number_format($AF_Grand_total) );


  // die;


 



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
else if ($type == 'Agri_car_wise'){
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  // $veh_reg = filter($_POST['veh_reg']);
  $vehicle_id = filter($_POST['vehicle_id']);
  $object_id = $_POST['objectids'];

  $vehicle_id_arr = explode(",", $vehicle_id);
  $object_id_arr = explode(",", $object_id);
 
  // $sql = "
  //   SELECT [V_ID], [OBJECTID]
  //   FROM [ERP_Tracking].[dbo].[VEHICLES]
  //   WHERE VEH_REG = ? AND OBJECTID <> 0
  // ";
  // $params = array($veh_reg);
  // $result = sqlsrv_query($connection_crm, $sql, $params);

  // $vehicle_id = null;
  // $object_id = null;

  // if ($row = sqlsrv_fetch_array($result, SQLSRV_FETCH_NUMERIC)) {
  //     $vehicle_id = (string) $row[0];
  //     $object_id = (string) $row[1];
  // }




  $count=0;
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Agri_CAR.xlsx';


  $sheetcount=0;
  $total_sheet_data = [];
  $total_sheet_AA =0;
  $total_sheet_AB =0;
  $total_sheet_AD =0;
  $total_sheet_AE =0;
  $total_sheet_AF =0;

  foreach ($object_id_arr as $object_id) 
  {
    
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $details = getVehicleDetails($connection_crm,$object_id);
    $vehicle_count+=1;
   


    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($sheetcount);
    $sheetcount+=1;
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Gomajee Agri Science (Pvt) Limited");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I1', "Summary Count in the Period");
    $objPHPExcel->getActiveSheet()->getStyle("I1")->getFont()->setBold(true);

    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1', "KM Analysis");
    $objPHPExcel->getActiveSheet()->getStyle("N1")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1', "Fuel & Amount");
    $objPHPExcel->getActiveSheet()->getStyle("Q1")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->getStyle('A1:AF1')
      ->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);


    $headerStyle = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => '51b454'), // Yellow background color (replace 'FFFF00' with any hex color code)
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,

        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
    );



  

    $headerStyle1 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'e5b93c'), // Yellow background color (replace 'FFFF00' with any hex color code)
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    );


    $headerStyle2 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'a3c7d5'), // Yellow background color (replace 'FFFF00' with any hex color code)
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    );
    $headerStyle3 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => '000000'), // Yellow background color (replace 'FFFF00' with any hex color code)
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
    );


    $headerStyle4 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => '2e86c1'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      'font' => array(
          'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
          'size' => 10
      ),
    );

    $headerStyle5 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'ed7c31'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      'font' => array(
          'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
          'size' => 9,
      ),
    );

    $headerStyle6 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'FF0000'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
    );
    $headerStyle7 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'f2aeaa'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      'font' => array(
          'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
          'size' => 9,
      ),
    );
    $headerStyle8 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => '548235'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      'font' => array(
          'bold' => true,
          'color' => array('rgb' => 'FFFFFF')
      ),
      
    );
    $headerStyle9 = array(
      'fill' => array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'color' => array('rgb' => 'e2f3ce'), // blue background color 
      ),
      'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
        'wrap' => true, // Enable text wrapping
      ),
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      'font' => array(
          'bold' => true,
          
      ),
      
    );
    $headerStyle10 = array(
      
      'borders' => array(
          'allborders' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
              'color' => array('rgb' => '000000') // Black border color
          ),
      ),
      
    );



    // Time slot

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L12', "Time Slot 1");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M12', "Time Slot 2");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N12', "Time Slot 3");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T12', "10:00:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('U12', "8:30:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V12', "B/W");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W12', "9:30:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X12', "12:00:00 PM");

    // Heading
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A13', "Dates");
    $objPHPExcel->getActiveSheet()->mergeCells('A13:A14');
    $objPHPExcel->getActiveSheet()->getStyle('A13:A14')->applyFromArray($headerStyle);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B13', "Days");
    $objPHPExcel->getActiveSheet()->mergeCells('B13:B14'); 
    $objPHPExcel->getActiveSheet()->getStyle('B13:B14')->applyFromArray($headerStyle);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C13', "Public Holidays");
    $objPHPExcel->getActiveSheet()->mergeCells('C13:C14');
    $objPHPExcel->getActiveSheet()->getStyle('C13:C14')->applyFromArray($headerStyle);


    $objPHPExcel->getActiveSheet()->getStyle('G13:G14')->applyFromArray($headerStyle3);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H13', "First Ignition ON Time");
    $objPHPExcel->getActiveSheet()->mergeCells('H13:H14');
    $objPHPExcel->getActiveSheet()->getStyle('H13:H14')->applyFromArray($headerStyle1);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I13', "Last Ignition OFF Time");
    $objPHPExcel->getActiveSheet()->mergeCells('I13:I14');
    $objPHPExcel->getActiveSheet()->getStyle('I13:I14')->applyFromArray($headerStyle1);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J13', "Working Time");
    $objPHPExcel->getActiveSheet()->mergeCells('J13:J14');
    $objPHPExcel->getActiveSheet()->getStyle('J13:J14')->applyFromArray($headerStyle1);

    $objPHPExcel->getActiveSheet()->getStyle('K13:K14')->applyFromArray($headerStyle3);

    $objPHPExcel->getActiveSheet()->mergeCells('L13:O13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L13', "Daily Mileage in Slots");
    $objPHPExcel->getActiveSheet()->getStyle('L13')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L14', "W.H ( 6:00 AM 08:00 PM )");
    $objPHPExcel->getActiveSheet()->getStyle('L14')->applyFromArray($headerStyle2);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M14', "N.H  (08:00PM-12:00PM)");
    $objPHPExcel->getActiveSheet()->getStyle('M14')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N14', "L.N.H (00:01 AM 06:00AM)");
    $objPHPExcel->getActiveSheet()->getStyle('N14')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O14', "Total  ( WH + NH+ LNH )");
    $objPHPExcel->getActiveSheet()->getStyle('O14')->applyFromArray($headerStyle1);


    $objPHPExcel->getActiveSheet()->getStyle('P13:P14')->applyFromArray($headerStyle3);


    $objPHPExcel->getActiveSheet()->mergeCells('Q13:R13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q13', "Mileage Other Breakup");
    $objPHPExcel->getActiveSheet()->getStyle('Q13')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q14', "KMs runs out of Territory");
    $objPHPExcel->getActiveSheet()->getStyle('Q14')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('R14', "KMs run Sunday and Public Holidays");
    $objPHPExcel->getActiveSheet()->getStyle('R14')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->getStyle('S13:S14')->applyFromArray($headerStyle3);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T13', "Working hours (Yes) | if Above 10 Hours");
    $objPHPExcel->getActiveSheet()->mergeCells('T13:T14');
    $objPHPExcel->getActiveSheet()->getStyle('T13:T14')->applyFromArray($headerStyle5);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('U13', "On Time If Till  8:30 am");
    $objPHPExcel->getActiveSheet()->mergeCells('U13:U14');
    $objPHPExcel->getActiveSheet()->getStyle('U13:U14')->applyFromArray($headerStyle5);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V13', "Late| B/W 8:30  am to 9:30 am");
    $objPHPExcel->getActiveSheet()->mergeCells('V13:V14');
    $objPHPExcel->getActiveSheet()->getStyle('V13:V14')->applyFromArray($headerStyle5);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W13', "Leave| B/w 9:30 am to 12  PM");
    $objPHPExcel->getActiveSheet()->mergeCells('W13:W14');
    $objPHPExcel->getActiveSheet()->getStyle('W13:W14')->applyFromArray($headerStyle5);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X13', "Absent | After 12 PM");
    $objPHPExcel->getActiveSheet()->mergeCells('X13:X14');
    $objPHPExcel->getActiveSheet()->getStyle('X13:X14')->applyFromArray($headerStyle5);

    $objPHPExcel->getActiveSheet()->getStyle('Y13:Y14')->applyFromArray($headerStyle3);

    $objPHPExcel->getActiveSheet()->mergeCells('Z13:AF13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z13', "PAYMENT PROCEDURE");
    $objPHPExcel->getActiveSheet()->getStyle('Z13')->applyFromArray($headerStyle6);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z14', "Average");
    $objPHPExcel->getActiveSheet()->getStyle('Z14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA14', "KM Allowed");
    $objPHPExcel->getActiveSheet()->getStyle('AA14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB14', "LTRs Availed");
    $objPHPExcel->getActiveSheet()->getStyle('AB14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC14', "Fuel Rate");
    $objPHPExcel->getActiveSheet()->getStyle('AC14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD14', "Fuel Amount");
    $objPHPExcel->getActiveSheet()->getStyle('AD14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE14', "Other Expenses @ Rs. 3 / Allowed KMs");
    $objPHPExcel->getActiveSheet()->getStyle('AE14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF14', "Total");
    $objPHPExcel->getActiveSheet()->getStyle('AF14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->getStyle('AG13:AG14')->applyFromArray($headerStyle3);






    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "A");
    // $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle7);





    // $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(0); // Set width for column D
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(0); // Set width for column E
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(0); // Set width for column F
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(1); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
    $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(16);
    $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(16);
    $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(16);
    $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(16);
    $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(16);
    $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(1);

    $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);

    // Data load
    $count=15;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    $sheet = $objPHPExcel->getActiveSheet();
    $index = 0;

    $dc = count($dates);
    // echo json_encode($dates);
    // die;
   
    // $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $zone_territory = getzone_territory($connection_crm,$vehicle_id);
    $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);
    
    $data = [];
    foreach ($dates as $d) 
    {
       
        $start = $d . ' 06:00:00';
        if ($index == $dc-1){
        // $date = "2024-10-31";                     // Your initial date
        $end = date('Y-m-d', strtotime($d . ' +1 day'));
        $dates_two = [$d, $end];
        $end = $end . ' 05:59:59';

        }
        else{
          $end = $dates[$index+1] . ' 05:59:59';
          $dates_two = [$d, $dates[$index+1]];
        }
        
        $index += 1;
        // echo json_encode($dates_two);
        // die;
        // $details = getVehicleDetails($connection_crm,$object_id);
        // // $vehicle_id = $vehicle_id_arr[$vehicle_count];
        // $zone_territory = getzone_territory($connection_crm,$vehicle_id);
        // $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);

        // if($vehicle_id ==314379 ){
        // echo json_encode($polygon);
        // echo  json_encode($zone_territory['zoneID']);
        // die;
        // }
        // $vehicle_count+=1;

        // checking holidays
        $qholiday = "SELECT holiday FROM PublicHolidays WHERE date = ?";
        $holiday_params = [$d];
        $result = sqlsrv_prepare($connection_crm, $qholiday, $holiday_params);
        if ($result && sqlsrv_execute($result)) {
          // Check if any rows were returned
          if (sqlsrv_has_rows($result)) {
            // Fetch the holiday name
            $holiday_row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
            $ph = $holiday_row['holiday'];
            $found = $d;
            
          } else {
            // No holiday found for the specified date
            
            $ph = '';
            $found = '';
          }
        } 
        else {
          // Handle error if the holiday query fails
          $ph =  '';
          $found = '';
          
        }


        $body = get_agri_report($connection_tracking,$connection_crm,$object_id,$start,$end,$vehicle_id,$dates_two,$polygon,$zone_territory['zoneID'],$found);

        
        $fuel_avg_array = get_fuel_avg($connection_crm,$object_id);
        $fuel_avg=0;
        $fuel_price_value=0;
        $fuel_type='';
        if($fuel_avg_array["petrol"] != 0)
        {
          $fuel_avg = $fuel_avg_array["petrol"];
          $fuel_price_value = $fuel_prices["petrol"];
        }
        else if($fuel_avg_array["cng"]!=0)
        {
          $fuel_avg=$fuel_avg_array["cng"];
          $fuel_price_value = $fuel_prices["cng"];
        }
        else
        {
          $fuel_avg = $fuel_avg_array["diesel"];
          $fuel_price_value = $fuel_prices["diesel"];
        }

        $day = new DateTime($d);
        $day = $day->format('l');

        $make = strtolower( $details['MAKE']);
        $make = ucwords($make);
  
        $model = strtolower( $details['MODEL']);
        $model = ucwords($model);
       
        
       

      
        
            if (!isset($total_sheet_data[$d])) {
                // Initialize if the date key doesn't exist
                $total_sheet_data[$d] = [
                    
                    'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
                    'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
                    'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
                    'Sunday' => $body['Sunday'],
                    'out_of_territory' => $body['out_of_territory'],
                    
                ];
            } else {
                // Sum up numeric fields if the date key already exists
                $total_sheet_data[$d]['W.H ( 6:00 AM 08:00 PM )'] += $body['W.H ( 6:00 AM 08:00 PM )'];
                $total_sheet_data[$d]['N.H  (08:00PM-12:00PM)'] += $body['N.H  (08:00PM-12:00PM)'];
                $total_sheet_data[$d]['L.N.H (00:01 AM 06:00 AM)'] += $body['L.N.H (00:01 AM 06:00 AM)'];
                $total_sheet_data[$d]['Sunday'] += $body['Sunday'];
                $total_sheet_data[$d]['out_of_territory'] += $body['out_of_territory'];
                
            }
        
        
        $data[] = [
          'date' => $d,
          'zone' => $zone_territory['zone'],
          'territory' => ucfirst(preg_replace('/\d/', '', $zone_territory['territory'])),
          'username' => $zone_territory['username'],
          'REG' => $details['REG'],
          'CN' => $details['CN'],
          'CellNo' => $details['CellNo'],
          'MAKE' => $make,
          'MODEL' => $model,
          'CellNo' => $details['CellNo'],
          'First Ignition On Time' => $body['First Ignition On Time'],
          'Last Ignition Off Time' => $body['Last Ignition Off Time'],
          'Work Duration' => $body['Work Duration'],
          'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
          'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
          'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
          'Sunday' => $body['Sunday'],
          'day' => $day,
          'Working hours Exceeds 10 Hours' => $body['Working hours Exceeds 10 Hours'],
          'On Time If Till  8:30 am' => $body['On Time If Till  8:30 am'],
          '8:30  am to 9:30 am' => $body['8:30  am to 9:30 am'],
          '9:30  am to 12 pm' => $body['9:30  am to 12 pm'],
          'After 12 PM' => $body['After 12 PM'],
          'fuel_avg' => $fuel_avg,
          'fuel_price_value' => $fuel_price_value,
          'out_of_territory' => $body['out_of_territory'],
          'holiday' => $ph
      ];
      
      // echo $d;
    }


      // usort($data, function ($a, $b) {
      //   return strcmp($a['zone'], $b['zone']);  // Sort alphabetically by zone
      // });
    // echo json_encode($data);
    // die;

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', 'Region: '.$zone_territory['zone']);
    $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6', 'Territory: '.ucfirst(preg_replace('/\d/', '', $zone_territory['territory'])));
    $objPHPExcel->getActiveSheet()->getStyle("A6")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7', 'Vehicle Reg: '.$details['REG']);
    $objPHPExcel->getActiveSheet()->getStyle("A7")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8', 'Username: '.$zone_territory['username']);
    $objPHPExcel->getActiveSheet()->getStyle("A8")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9', 'Vehicle Reg: '.$details['MAKE']. '&' .$details['MODEL']);
    $objPHPExcel->getActiveSheet()->getStyle("A9")->getFont()->setBold(true);

    $L_Grand_total =0;
    $M_Grand_total = 0;
    $N_Grand_total = 0;
    $O_Grand_total = 0;
    $Q_Grand_total = 0;
    $AA_Grand_total = 0;
    $AB_Grand_total = 0;
    $AD_Grand_total = 0;
    $AE_Grand_total = 0;
    $AF_Grand_total = 0;
    $count_for_total = 15;
      foreach ($data as $row) 
      {
      
        $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':AG'.$count)->applyFromArray($headerStyle10);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $row['date']);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        if( $row['day'] == 'Sunday' or $row['holiday'] != '' ){
          $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':C'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');

          $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');

          $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');

          $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');

          $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');

          $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setARGB('FFBFBFBF');
          
          
      
          $row['Working hours Exceeds 10 Hours']='';
          $row['On Time If Till  8:30 am']='';
          $row['8:30  am to 9:30 am']='';
          $row['9:30  am to 12 pm']='';
          $row['After 12 PM']='';
        }
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $row['day']);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count, $row['holiday']);
        $objPHPExcel->getActiveSheet()->getStyle('C'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $row['username']);
        // $objPHPExcel->getActiveSheet()->getStyle('D'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $row['CellNo']);
        // $objPHPExcel->getActiveSheet()->getStyle('E'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        // $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $row['MAKE']." & ".$row['MODEL']);
        // $objPHPExcel->getActiveSheet()->getStyle('F'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
        // $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$count, $row['First Ignition On Time']);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$count, $row['Last Ignition Off Time']);
        $objPHPExcel->getActiveSheet()->getStyle('I'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $timeValue = $row['Work Duration'];
        list($hours, $minutes) = explode(':', $timeValue);
        $excelTimeValue = ($hours / 24) + ($minutes / 1440);
        $objPHPExcel->getActiveSheet()->setCellValue('J'.$count, $excelTimeValue);
        $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
        ->getNumberFormat()
        ->setFormatCode('[hh]:mm');
        $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$count, round($row['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('L'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$count, round($row['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('M'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$count, round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$count, round($row['W.H ( 6:00 AM 08:00 PM )'])+round($row['N.H  (08:00PM-12:00PM)'])+round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$count, round($row['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$count, round($row['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
        

        if ($row['First Ignition On Time'] == ''){
          $row['Working hours Exceeds 10 Hours'] = 'N';
          $row['On Time If Till  8:30 am'] = 'N';
          $row['8:30  am to 9:30 am'] = 'N';
          $row['9:30  am to 12 pm'] = 'N';
          $row['After 12 PM'] = 'Y';
        }


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$count, $row['Working hours Exceeds 10 Hours']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$count, $row['On Time If Till  8:30 am']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$count, $row['8:30  am to 9:30 am']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('W'.$count, $row['9:30  am to 12 pm']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('X'.$count, $row['After 12 PM']);

        $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);



        // echo $fuel_avg;
        // die;
        

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z'.$count, $row['fuel_avg'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC'.$count, $row['fuel_price_value'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $val=($sheet->getCell('L' . $count)->getValue())-($sheet->getCell('Q' . $count)->getValue())-($sheet->getCell('R' . $count)->getValue());
        $total_sheet_AA = $total_sheet_AA + $val; 
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $val=($sheet->getCell('AA' . $count)->getValue())/($sheet->getCell('Z' . $count)->getValue());
        $total_sheet_AB = $total_sheet_AB + $val;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$count,round($val,2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $val=($sheet->getCell('AC' . $count)->getValue())*($sheet->getCell('AB' . $count)->getValue());
        $total_sheet_AD = $total_sheet_AD + $val;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AD' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $val=($sheet->getCell('AA' . $count)->getValue())*3;
        $total_sheet_AE = $total_sheet_AE + $val;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AE' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $val=($sheet->getCell('AD' . $count)->getValue())+($sheet->getCell('AE' . $count)->getValue());
        $total_sheet_AF = $total_sheet_AF + $val;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AF' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->getStyle('N'.$count.':AF'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $count+=1;
        // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
        // echo '<pre>'; // Optional: Adds better readability with line breaks
        // print_r($body['data']);
        // echo '</pre>';

        $check_zone = $row['zone'];
    
    }

    $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
    $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
    $L_Grand_total =  $L_Grand_total + $L;
    $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
    $M_Grand_total =  $M_Grand_total + $M;
    $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
    $N_Grand_total =  $N_Grand_total + $N;
    $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
    $O_Grand_total =  $O_Grand_total + $O;
    $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
    $Q_Grand_total =  $Q_Grand_total + $Q;
    $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
    $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
    $AA_Grand_total =  $AA_Grand_total + $AA;
    $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
    $AB_Grand_total =  $AB_Grand_total + $AB;
    $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()
    ->getStyle('AD' . $count)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
    $AD_Grand_total =  $AD_Grand_total + $AD;
    $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()
    ->getStyle('AE' . $count)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
    $AE_Grand_total =  $AE_Grand_total + $AE;
    $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()
    ->getStyle('AF' . $count)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
    $AF_Grand_total =  $AF_Grand_total + $AF;

    
    $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
    $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

    $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    
    // =COUNTIF(Q15:Q45,"Y")
    $objPHPExcel->getActiveSheet()->setCellValue('I2', 'WH > 10 Hours');
    $objPHPExcel->getActiveSheet()->setCellValue('J2', '=COUNTIF(T15:T' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('I3', 'On Time < 8:30 AM');
    $objPHPExcel->getActiveSheet()->setCellValue('J3', '=COUNTIF(U15:U' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('I4', 'Late 8:31 to 9:30 AM');
    $objPHPExcel->getActiveSheet()->setCellValue('J4', '=COUNTIF(V15:V' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('I5', 'Leave 9:30 to 12 PM');
    $objPHPExcel->getActiveSheet()->setCellValue('J5', '=COUNTIF(W15:W' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('I6', 'Absent > 12 PM');
    $objPHPExcel->getActiveSheet()->setCellValue('J6', '=COUNTIF(X15:X' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('I7', 'Working days');
    $objPHPExcel->getActiveSheet()->setCellValue('J7', '=NETWORKDAYS.INTL(A15,A'. ($count - 1).',11)');
    $objPHPExcel->getActiveSheet()->setCellValue('I8', 'Total Drive');
  


    
    $objPHPExcel->getActiveSheet()->setCellValue('N2', 'KM Travelled');
    $objPHPExcel->getActiveSheet()->setCellValue('O2', $O_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N3', 'W.H');
    $objPHPExcel->getActiveSheet()->setCellValue('O3', $L_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N4', 'N.H');
    $objPHPExcel->getActiveSheet()->setCellValue('O4', $M_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N5', 'L.N.H');
    $objPHPExcel->getActiveSheet()->setCellValue('O5', $N_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N6', 'Out of Territory');
    $objPHPExcel->getActiveSheet()->setCellValue('O6', $Q_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N7', 'Holiday KM');
    $objPHPExcel->getActiveSheet()->setCellValue('O7',  '=SUM(R15:R' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
    $objPHPExcel->getActiveSheet()->setCellValue('N8', 'Allowed KM');
    $objPHPExcel->getActiveSheet()->setCellValue('O8',$AA_Grand_total);
    $objPHPExcel->getActiveSheet()
    ->getStyle('O8')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()
      ->getStyle('O8')
      ->getFont()
      ->getColor()
      ->setRGB('FF0000');


    $objPHPExcel->getActiveSheet()->setCellValue('Q2', 'LTR Availed');
    $objPHPExcel->getActiveSheet()->setCellValue('R2', $AB_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('Q3', 'Fuel Amount');

    $objPHPExcel->getActiveSheet()->setCellValue('R3', $AD_Grand_total);
    $objPHPExcel->getActiveSheet()
    ->getStyle('R3')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()->setCellValue('Q4', 'Other Expenses');
    $objPHPExcel->getActiveSheet()->setCellValue('R4', $AE_Grand_total);
    $objPHPExcel->getActiveSheet()
    ->getStyle('R4')
    ->getNumberFormat()
    ->setFormatCode('#,##0');

    $objPHPExcel->getActiveSheet()->setCellValue('Q5', 'Total Reimbursement');
    $objPHPExcel->getActiveSheet()->setCellValue('R5', '=SUM(R3:R4)');
    $objPHPExcel->getActiveSheet()
    ->getStyle('R5')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    
    $objPHPExcel->getActiveSheet()->getStyle('R5')->applyFromArray([
      'borders' => [
          'top' => [
              'style' => PHPExcel_Style_Border::BORDER_THIN,
              'color' => ['rgb' => '000000'], // Black color
          ],
          'bottom' => [
              'style' => PHPExcel_Style_Border::BORDER_DOUBLE,
              'color' => ['rgb' => '000000'], // Black color
          ],
      ],
      'font' => [
          'color' => ['rgb' => 'FF0000'], // Red font color
      ],
  ]);


    
    $count += 1;


    $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);






    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,'Grand Total');
    $objPHPExcel->getActiveSheet()->setCellValue('J' . $count, '=SUM(J15:J' . ($count - 1) . ')');
    $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
    ->getNumberFormat()
    ->setFormatCode('[hh]:mm');
    $objPHPExcel->getActiveSheet()->setCellValue('J8', '=TEXT(J'.$count.',"[HH]")&" Hours"');
    $objPHPExcel->getActiveSheet()
      ->getStyle('J8')
      ->getFont()
      ->getColor()
      ->setRGB('FF0000');
    $objPHPExcel->getActiveSheet()->getStyle('J8')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

    $objPHPExcel->getActiveSheet()->setCellValue('L'.$count,$L_Grand_total );
    $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, $M_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, $N_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('O'.$count,$O_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count,$Q_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, $AA_Grand_total);                                          
    $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, $AB_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, number_format($AD_Grand_total));
    $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count,number_format($AE_Grand_total) );
    $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count,number_format($AF_Grand_total) );
    $objPHPExcel->getActiveSheet()->setCellValue('T'.$count, '=COUNTIF(T15:T' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('U'.$count, '=COUNTIF(U15:U' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('V'.$count, '=COUNTIF(V15:V' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('W'.$count, '=COUNTIF(W15:W' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('X'.$count, '=COUNTIF(X15:X' . ($count - 1) . ', "Y")');
    $objPHPExcel->getActiveSheet()->setCellValue('R'.$count,  '=SUM(R15:R' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);


  }


    //  grand  SHEET
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($sheetcount);
    $sheetcount+=1;
    $objPHPExcel->getActiveSheet()->setTitle("Grand Total"); 

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Gomajee Agri Science (Pvt) Limited");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N1', "KM Analysis");
    $objPHPExcel->getActiveSheet()->getStyle("N1")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q1', "Fuel & Amount");
    $objPHPExcel->getActiveSheet()->getStyle("Q1")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->getStyle('A1:AF1')
      ->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_NONE);
    // Time slot

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L12', "Time Slot 1");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M12', "Time Slot 2");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N12', "Time Slot 3");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('T12', "10:00:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('U12', "8:30:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('V12', "B/W");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('W12', "9:30:00 AM");
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('X12', "12:00:00 PM");

    // Heading
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A13', "Dates");
    $objPHPExcel->getActiveSheet()->mergeCells('A13:A14');
    $objPHPExcel->getActiveSheet()->getStyle('A13:A14')->applyFromArray($headerStyle);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B13', "Days");
    $objPHPExcel->getActiveSheet()->mergeCells('B13:B14'); 
    $objPHPExcel->getActiveSheet()->getStyle('B13:B14')->applyFromArray($headerStyle);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C13', "Public Holidays");
    $objPHPExcel->getActiveSheet()->mergeCells('C13:C14');
    $objPHPExcel->getActiveSheet()->getStyle('C13:C14')->applyFromArray($headerStyle);


    $objPHPExcel->getActiveSheet()->getStyle('G13:G14')->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->mergeCells('L13:O13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L13', "Daily Mileage in Slots");
    $objPHPExcel->getActiveSheet()->getStyle('L13')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L14', "W.H ( 6:00 AM 08:00 PM )");
    $objPHPExcel->getActiveSheet()->getStyle('L14')->applyFromArray($headerStyle2);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M14', "N.H  (08:00PM-12:00PM)");
    $objPHPExcel->getActiveSheet()->getStyle('M14')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N14', "L.N.H (00:01 AM 06:00AM)");
    $objPHPExcel->getActiveSheet()->getStyle('N14')->applyFromArray($headerStyle2);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O14', "Total  ( WH + NH+ LNH )");
    $objPHPExcel->getActiveSheet()->getStyle('O14')->applyFromArray($headerStyle1);
    $objPHPExcel->getActiveSheet()->getStyle('P13:P14')->applyFromArray($headerStyle3);


    $objPHPExcel->getActiveSheet()->mergeCells('Q13:R13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q13', "Mileage Other Breakup");
    $objPHPExcel->getActiveSheet()->getStyle('Q13')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q14', "KMs runs out of Territory");
    $objPHPExcel->getActiveSheet()->getStyle('Q14')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('R14', "KMs run Sunday and Public Holidays");
    $objPHPExcel->getActiveSheet()->getStyle('R14')->applyFromArray($headerStyle4);

    $objPHPExcel->getActiveSheet()->getStyle('S13:S14')->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->mergeCells('Z13:AF13');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z13', "PAYMENT PROCEDURE");
    $objPHPExcel->getActiveSheet()->getStyle('Z13')->applyFromArray($headerStyle6);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z14', "Average");
    $objPHPExcel->getActiveSheet()->getStyle('Z14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA14', "KM Allowed");
    $objPHPExcel->getActiveSheet()->getStyle('AA14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB14', "LTRs Availed");
    $objPHPExcel->getActiveSheet()->getStyle('AB14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC14', "Fuel Rate");
    $objPHPExcel->getActiveSheet()->getStyle('AC14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD14', "Fuel Amount");
    $objPHPExcel->getActiveSheet()->getStyle('AD14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE14', "Other Expenses @ Rs. 3 / Allowed KMs");
    $objPHPExcel->getActiveSheet()->getStyle('AE14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF14', "Total");
    $objPHPExcel->getActiveSheet()->getStyle('AF14')->applyFromArray($headerStyle7);

    $objPHPExcel->getActiveSheet()->getStyle('AG13:AG14')->applyFromArray($headerStyle3);

    // $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(0); // Set width for column D
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(0); // Set width for column E
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(0); // Set width for column F
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(0); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(0); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(0); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(0); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
    $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
    $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AC')->setWidth(0);
    $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);
    $summaryData = [];

    for ($i = 0; $i < count($vehicle_id_arr); $i++) {
      $sheet = $objPHPExcel->getSheet($i);
  
      // Loop through each row
      for ($row = 15; $row <= $count-2; $row++) {
          // Ensure the row exists in summaryData
          if (!isset($summaryData[$row])) {
              $summaryData[$row] = ['AF' => 0, 'AE' => 0,'AA' => 0,'AB' => 0,'AD' => 0];
          }
  
          // Sum values for columns B and C
          $summaryData[$row]['AF'] += (float) $sheet->getCell("AF$row")->getValue();
          $summaryData[$row]['AE'] += (float) $sheet->getCell("AE$row")->getValue();
          $summaryData[$row]['AA'] += (float) $sheet->getCell("AA$row")->getValue();
          $summaryData[$row]['AB'] += (float) $sheet->getCell("AB$row")->getValue();
          $summaryData[$row]['AD'] += (float) $sheet->getCell("AD$row")->getValue();

      }
  }

    $grandcount=15;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    $sheet = $objPHPExcel->getActiveSheet();
    $index = 0;

    $dc = count($dates);
    $data = [];
    foreach ($dates as $d) 
    {
      $qholiday = "SELECT holiday FROM PublicHolidays WHERE date = ?";
        $holiday_params = [$d];
        $result = sqlsrv_prepare($connection_crm, $qholiday, $holiday_params);
        if ($result && sqlsrv_execute($result)) {
          // Check if any rows were returned
          if (sqlsrv_has_rows($result)) {
            // Fetch the holiday name
            $holiday_row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
            $ph = $holiday_row['holiday'];
            $found = $d;
            
          } else {
            // No holiday found for the specified date
            
            $ph = '';
            $found = '';
          }
        } 
        else {
          // Handle error if the holiday query fails
          $ph =  '';
          $found = '';
          
        }
        $day = new DateTime($d);
        $day = $day->format('l');
        $data[] = [
          'date' => $d,
          'day' => $day,
          'holiday' => $ph
        ];


    }
    foreach ($data as $row) 
      {
        $objPHPExcel->getActiveSheet()->getStyle('A'.$grandcount.':AG'.$grandcount)->applyFromArray($headerStyle10);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$grandcount, $row['date']);
        $objPHPExcel->getActiveSheet()->getStyle('A'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$grandcount, $row['day']);
        $objPHPExcel->getActiveSheet()->getStyle('B'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$grandcount, $row['holiday']);
        $objPHPExcel->getActiveSheet()->getStyle('C'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$grandcount)->applyFromArray($headerStyle3);
        
        $objPHPExcel->getActiveSheet()->getStyle('J'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('K'.$grandcount)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$grandcount, round($total_sheet_data[$row['date']]['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('L'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$grandcount, round($total_sheet_data[$row['date']]['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('M'.$grandcount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$grandcount, round($total_sheet_data[$row['date']]['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$grandcount, round($total_sheet_data[$row['date']]['W.H ( 6:00 AM 08:00 PM )'])+round($total_sheet_data[$row['date']]['N.H  (08:00PM-12:00PM)'])+round($total_sheet_data[$row['date']]['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('P'.$grandcount)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$grandcount, round($total_sheet_data[$row['date']]['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$grandcount, round($total_sheet_data[$row['date']]['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->getStyle('S'.$grandcount)->applyFromArray($headerStyle3);

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$grandcount,round($summaryData[$grandcount]['AA']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AA' . $grandcount)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$grandcount,round($summaryData[$grandcount]['AB'],2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AB' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$grandcount,round($summaryData[$grandcount]['AD']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AD' . $grandcount)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$grandcount,round($summaryData[$grandcount]['AE']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AE' . $grandcount)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$grandcount,round($summaryData[$grandcount]['AF']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AF' . $grandcount)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $objPHPExcel->getActiveSheet()->getStyle('AG'.$grandcount)->applyFromArray($headerStyle3);
       
        $grandcount+=1;
      
      
      }
    $objPHPExcel->getActiveSheet()->getRowDimension($grandcount)->setRowHeight(15);
    $objPHPExcel->getActiveSheet()->getStyle('A'.$grandcount.':F'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('G'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('H'.$grandcount.':J'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('K'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('L'.$grandcount.':O'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('P'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Q'.$grandcount.':R'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('S'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('T'.$grandcount.':X'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('Y'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->getStyle('Z'.$grandcount.':AF'.$grandcount)->applyFromArray($headerStyle8);
    $objPHPExcel->getActiveSheet()->getStyle('AG'.$grandcount)->applyFromArray($headerStyle3);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$grandcount,'Grand Total');
    

    $objPHPExcel->getActiveSheet()->setCellValue('L'.$grandcount,  '=SUM(L15:L' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('M'.$grandcount,  '=SUM(M15:M' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('N'.$grandcount,  '=SUM(N15:N' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('O'.$grandcount,  '=SUM(O15:O' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('Q'.$grandcount,  '=SUM(Q15:Q' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('AA'.$grandcount,  '=SUM(AA15:AA' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('AB'.$grandcount,  '=SUM(AB15:AB' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('AD'.$grandcount,  '=SUM(AD15:AD' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->getStyle('AD'.$grandcount)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()->setCellValue('AE'.$grandcount,  '=SUM(AE15:AE' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->getStyle('AE'.$grandcount)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()->setCellValue('AF'.$grandcount,  '=SUM(AF15:AF' . ($grandcount-1) . ')');
    $objPHPExcel->getActiveSheet()->getStyle('AF'.$grandcount)
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()->setCellValue('R'.$grandcount,  '=SUM(R15:R' . ($grandcount-1) . ')');


    $objPHPExcel->getActiveSheet()->setCellValue('N2', 'KM Travelled');
    $O_summary = $objPHPExcel->getActiveSheet()->getCell('O'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O2',$O_summary);
    $objPHPExcel->getActiveSheet()->setCellValue('N3', 'W.H');
    $L_summary = $objPHPExcel->getActiveSheet()->getCell('L'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O3', $L_summary);
    $objPHPExcel->getActiveSheet()->setCellValue('N4', 'N.H');
    $M_summary = $objPHPExcel->getActiveSheet()->getCell('M'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O4', $M_summary);
    $objPHPExcel->getActiveSheet()->setCellValue('N5', 'L.N.H');
    $N_summary = $objPHPExcel->getActiveSheet()->getCell('N'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O5', $N_summary);
    $objPHPExcel->getActiveSheet()->setCellValue('N6', 'Out of Territory');
    $Q_summary = $objPHPExcel->getActiveSheet()->getCell('Q'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O6', $Q_summary);
    $objPHPExcel->getActiveSheet()->setCellValue('N7', 'Holiday KM');
    $objPHPExcel->getActiveSheet()->setCellValue('O7',  '=SUM(R15:R' . ($count-1) . ')');
    $objPHPExcel->getActiveSheet()->setCellValue('N8', 'Allowed KM');
    $AA_summary = $objPHPExcel->getActiveSheet()->getCell('AA'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('O8',$AA_summary);
    $objPHPExcel->getActiveSheet()
    ->getStyle('O8')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $objPHPExcel->getActiveSheet()
      ->getStyle('O8')
      ->getFont()
      ->getColor()
      ->setRGB('FF0000');


    $AB_Grand_total =  $objPHPExcel->getActiveSheet()->getCell('AB'.$grandcount)->getValue();
    $objPHPExcel->getActiveSheet()->setCellValue('Q2', 'LTR Availed');
    $objPHPExcel->getActiveSheet()->setCellValue('R2', $AB_Grand_total);
    $objPHPExcel->getActiveSheet()->setCellValue('Q3', 'Fuel Amount');
    $AD_Grand_total =  $objPHPExcel->getActiveSheet()->getCell('AD'.$grandcount)->getValue();

    $objPHPExcel->getActiveSheet()->setCellValue('R3', $AD_Grand_total);
    $objPHPExcel->getActiveSheet()
    ->getStyle('R3')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    $AE_Grand_total =  $objPHPExcel->getActiveSheet()->getCell('AE'.$grandcount)->getValue();

    $objPHPExcel->getActiveSheet()->setCellValue('Q4', 'Other Expenses');
    $objPHPExcel->getActiveSheet()->setCellValue('R4', $AE_Grand_total);
    $objPHPExcel->getActiveSheet()
    ->getStyle('R4')
    ->getNumberFormat()
    ->setFormatCode('#,##0');

    $objPHPExcel->getActiveSheet()->setCellValue('Q5', 'Total Reimbursement');
    $objPHPExcel->getActiveSheet()->setCellValue('R5', '=SUM(R3:R4)');
    $objPHPExcel->getActiveSheet()
    ->getStyle('R5')
    ->getNumberFormat()
    ->setFormatCode('#,##0');
    
    $objPHPExcel->getActiveSheet()->getStyle('R5')->applyFromArray([
      'borders' => [
          'top' => [
              'style' => PHPExcel_Style_Border::BORDER_THIN,
              'color' => ['rgb' => '000000'], // Black color
          ],
          'bottom' => [
              'style' => PHPExcel_Style_Border::BORDER_DOUBLE,
              'color' => ['rgb' => '000000'], // Black color
          ],
      ],
      'font' => [
          'color' => ['rgb' => 'FF0000'], // Red font color
      ],
  ]);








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
// else if ($type == 'Optimum'){
  
//   $result = sqlsrv_query($connection_crm,"
            
//     SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
//     INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
//     inner join INSTALLATION i on i.V_ID = B.V_ID 
//     inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
//     LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
//     LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
//     WHERE A.[FleetId] = 1036  AND B.OBJECTID <> 0 ORDER BY VEH_REG

//   ");
//     $obj_arr = array();
//     $vehicle_id_arr = array();
//     while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        
//         array_push($obj_arr,(string) $row[0]);
//         array_push($vehicle_id_arr,(string) $row[11]);
        
        
//     }

  
//   $movements = array();
//   $st = filter($_POST['st']);
//   $et = filter($_POST['et']);


//   $count=0;
//   $s = explode(" ",$st);               
//   $e = explode(" ",$et);
//   $dates = getBetweenDates($s[0], $e[0]);
//   $vehicle_count=0;
//   // $vehicle_id = filter($_POST['vehicle_id']);
//   // $vehicle_id_arr = explode(",", $vehicle_id);
//   $dates=tablecheck($connection_tracking,$dates);
 
//   $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//   $filename = 'Optimum.xlsx';
//   $objPHPExcel->createSheet();
//   $objPHPExcel->setActiveSheetIndex(0);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Optimum");
//   $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
//   $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
//   $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
//   $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);


//   $headerStyle = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '51b454'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,

//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );



 

//   $headerStyle1 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'e5b93c'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//   ),
//   'borders' => array(
//       'allborders' => array(
//           'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//           'color' => array('rgb' => '000000') // Black border color
//       ),
//   ),
//   );


//   $headerStyle2 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'a3c7d5'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//   ),
//   'borders' => array(
//       'allborders' => array(
//           'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//           'color' => array('rgb' => '000000') // Black border color
//       ),
//   ),
//   );
//   $headerStyle3 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '000000'), // Yellow background color (replace 'FFFF00' with any hex color code)
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );


//   $headerStyle4 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '2e86c1'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 10
//     ),
//   );

//   $headerStyle5 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'ed7c31'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 9,
//     ),
//   );

//   $headerStyle6 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'FF0000'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//   );
//   $headerStyle7 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'f2aeaa'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
//         'size' => 9,
//     ),
//   );
//   $headerStyle8 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => '548235'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'bold' => true,
//         'color' => array('rgb' => 'FFFFFF')
//     ),
    
//   );
//   $headerStyle9 = array(
//     'fill' => array(
//         'type' => PHPExcel_Style_Fill::FILL_SOLID,
//         'color' => array('rgb' => 'e2f3ce'), // blue background color 
//     ),
//     'alignment' => array(
//       'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
//       'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
//       'wrap' => true, // Enable text wrapping
//     ),
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
//     'font' => array(
//         'bold' => true,
        
//     ),
    
//   );
//   $headerStyle10 = array(
    
//     'borders' => array(
//         'allborders' => array(
//             'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
//             'color' => array('rgb' => '000000') // Black border color
//         ),
//     ),
    
//   );



//   // Time slot

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L4', "Time Slot 1");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('M4', "Time Slot 2");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('N4', "Time Slot 3");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('T4', "10:00:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('U4', "8:30:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('V4', "B/W");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('W4', "9:30:00 AM");
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('X4', "12:00:00 PM");

//   // Heading
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', "Regions  / Zones");
//   $objPHPExcel->getActiveSheet()->mergeCells('A5:A6');
//   $objPHPExcel->getActiveSheet()->getStyle('A5:A6')->applyFromArray($headerStyle);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', "Territories");
//   $objPHPExcel->getActiveSheet()->mergeCells('B5:B6'); 
//   $objPHPExcel->getActiveSheet()->getStyle('B5:B6')->applyFromArray($headerStyle);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5', "Vehicles Reg #");
//   $objPHPExcel->getActiveSheet()->mergeCells('C5:C6');
//   $objPHPExcel->getActiveSheet()->getStyle('C5:C6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', "User Name");
//   $objPHPExcel->getActiveSheet()->mergeCells('D5:D6');
//   $objPHPExcel->getActiveSheet()->getStyle('D5:D6')->applyFromArray($headerStyle);


 


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5', "Contact #");
//   $objPHPExcel->getActiveSheet()->mergeCells('E5:E6'); 
//   $objPHPExcel->getActiveSheet()->getStyle('E5:E6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5', "Vehicle Make & Model ");
//   $objPHPExcel->getActiveSheet()->mergeCells('F5:F6');
//   $objPHPExcel->getActiveSheet()->getStyle('F5:F6')->applyFromArray($headerStyle);


//   $objPHPExcel->getActiveSheet()->getStyle('G5:G6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5', "First Ignition ON Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('H5:H6');
//   $objPHPExcel->getActiveSheet()->getStyle('H5:H6')->applyFromArray($headerStyle1);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('I5', "Last Ignition OFF Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('I5:I6');
//   $objPHPExcel->getActiveSheet()->getStyle('I5:I6')->applyFromArray($headerStyle1);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5', "Working Time");
//   $objPHPExcel->getActiveSheet()->mergeCells('J5:J6');
//   $objPHPExcel->getActiveSheet()->getStyle('J5:J6')->applyFromArray($headerStyle1);

//   $objPHPExcel->getActiveSheet()->getStyle('K5:K6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->mergeCells('L5:O5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5', "Daily Mileage in Slots");
//   $objPHPExcel->getActiveSheet()->getStyle('L5')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6', "W.H ( 6:00 AM 08:00 PM )");
//   $objPHPExcel->getActiveSheet()->getStyle('L6')->applyFromArray($headerStyle2);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6', "N.H  (08:00PM-12:00PM)");
//   $objPHPExcel->getActiveSheet()->getStyle('M6')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6', "L.N.H (00:01 AM 06:00AM)");
//   $objPHPExcel->getActiveSheet()->getStyle('N6')->applyFromArray($headerStyle2);


//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('O6', "Total  ( WH + NH+ LNH )");
//   $objPHPExcel->getActiveSheet()->getStyle('O6')->applyFromArray($headerStyle1);


//   $objPHPExcel->getActiveSheet()->getStyle('P5:P6')->applyFromArray($headerStyle3);


//   $objPHPExcel->getActiveSheet()->mergeCells('Q5:R5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q5', "Mileage Other Breakup");
//   $objPHPExcel->getActiveSheet()->getStyle('Q5')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q6', "KMs runs out of Territory");
//   $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('R6', "KMs run Sunday and Public Holidays");
//   $objPHPExcel->getActiveSheet()->getStyle('R6')->applyFromArray($headerStyle4);

//   $objPHPExcel->getActiveSheet()->getStyle('S5:S6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('T5', "Working hours (Yes) | if Above 10 Hours");
//   $objPHPExcel->getActiveSheet()->mergeCells('T5:T6');
//   $objPHPExcel->getActiveSheet()->getStyle('T5:T6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('U5', "On Time If Till  8:30 am");
//   $objPHPExcel->getActiveSheet()->mergeCells('U5:U6');
//   $objPHPExcel->getActiveSheet()->getStyle('U5:U6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('V5', "Late| B/W 8:30  am to 9:30 am");
//   $objPHPExcel->getActiveSheet()->mergeCells('V5:V6');
//   $objPHPExcel->getActiveSheet()->getStyle('V5:V6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('W5', "Leave| B/w 9:30 am to 12  PM");
//   $objPHPExcel->getActiveSheet()->mergeCells('W5:W6');
//   $objPHPExcel->getActiveSheet()->getStyle('W5:W6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('X5', "Absent | After 12 PM");
//   $objPHPExcel->getActiveSheet()->mergeCells('X5:X6');
//   $objPHPExcel->getActiveSheet()->getStyle('X5:X6')->applyFromArray($headerStyle5);

//   $objPHPExcel->getActiveSheet()->getStyle('Y5:Y6')->applyFromArray($headerStyle3);

//   $objPHPExcel->getActiveSheet()->mergeCells('Z5:AF5');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z5', "PAYMENT PROCEDURE");
//   $objPHPExcel->getActiveSheet()->getStyle('Z5')->applyFromArray($headerStyle6);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z6', "Average");
//   $objPHPExcel->getActiveSheet()->getStyle('Z6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "KM Allowed");
//   $objPHPExcel->getActiveSheet()->getStyle('AA6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB6', "LTRs Availed");
//   $objPHPExcel->getActiveSheet()->getStyle('AB6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC6', "Fuel Rate");
//   $objPHPExcel->getActiveSheet()->getStyle('AC6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD6', "Fuel Amount");
//   $objPHPExcel->getActiveSheet()->getStyle('AD6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE6', "Other Expenses @ Rs. 3 / Allowed KMs");
//   $objPHPExcel->getActiveSheet()->getStyle('AE6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF6', "Total");
//   $objPHPExcel->getActiveSheet()->getStyle('AF6')->applyFromArray($headerStyle7);

//   $objPHPExcel->getActiveSheet()->getStyle('AG5:AG6')->applyFromArray($headerStyle3);






//   // $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "A");
//   // $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle7);





//   $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
//   $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
//   $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
//   $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Set width for column D
//   $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15); // Set width for column E
//   $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30); // Set width for column F
//   $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
//   $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(16);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(1);

//   $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);

//   // Data load
//   $count=7;
//   $fuel_prices = get_fuel_prices($connection_crm,$st);
//   $sheet = $objPHPExcel->getActiveSheet();

//   foreach ($obj_arr as $obj) 
//   {


      
//       $details = getVehicleDetails($connection_crm,$obj);
//       $vehicle_id = $vehicle_id_arr[$vehicle_count];
//       $zone_territory = getzone_territory($connection_crm,$vehicle_id);
//       $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);
     
//       // if($vehicle_id ==314379 ){
//       // echo json_encode($polygon);
//       // echo  json_encode($zone_territory['zoneID']);
//       // die;
//       // }
//       $vehicle_count+=1;
//       $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates,$polygon,$zone_territory['zoneID']);

      
//       $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
//       $fuel_avg=0;
//       $fuel_price_value=0;
//       $fuel_type='';
//       if($fuel_avg_array["petrol"] != 0)
//       {
//         $fuel_avg = $fuel_avg_array["petrol"];
//         $fuel_price_value = $fuel_prices["petrol"];
//       }
//       else if($fuel_avg_array["cng"]!=0)
//       {
//         $fuel_avg=$fuel_avg_array["cng"];
//         $fuel_price_value = $fuel_prices["cng"];
//       }
//       else
//       {
//         $fuel_avg = $fuel_avg_array["diesel"];
//         $fuel_price_value = $fuel_prices["diesel"];
//       }

//       $data[] = [
//         'zone' => $zone_territory['zone'],
//         'territory' => $zone_territory['territory'],
//         'username' => $zone_territory['username'],
//         'REG' => $details['REG'],
//         'CN' => $details['CN'],
//         'CellNo' => $details['CellNo'],
//         'MAKE' => $details['MAKE'],
//         'MODEL' => $details['MODEL'],
//         'CellNo' => $details['CellNo'],
//         'First Ignition On Time' => $body['First Ignition On Time'],
//         'Last Ignition Off Time' => $body['Last Ignition Off Time'],
//         'Work Duration' => $body['Work Duration'],
//         'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
//         'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
//         'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
//         'Sunday' => $body['Sunday'],
//         'Working hours Exceeds 10 Hours' => $body['Working hours Exceeds 10 Hours'],
//         'On Time If Till  8:30 am' => $body['On Time If Till  8:30 am'],
//         '8:30  am to 9:30 am' => $body['8:30  am to 9:30 am'],
//         '9:30  am to 12 pm' => $body['9:30  am to 12 pm'],
//         'After 12 PM' => $body['After 12 PM'],
//         'fuel_avg' => $fuel_avg,
//         'fuel_price_value' => $fuel_price_value,
//         'out_of_territory' => $body['out_of_territory']
//     ];
  
//   }

//     usort($data, function ($a, $b) {
//       return strcmp($a['zone'], $b['zone']);  // Sort alphabetically by zone
//     });


//   $L_Grand_total =0;
//   $M_Grand_total = 0;
//   $N_Grand_total = 0;
//   $O_Grand_total = 0;
//   $Q_Grand_total = 0;
//   $AA_Grand_total = 0;
//   $AB_Grand_total = 0;
//   $AD_Grand_total = 0;
//   $AE_Grand_total = 0;
//   $AF_Grand_total = 0;
//   $count_for_total = 7;
//     foreach ($data as $row) 
//     {

//       // $not_including = [93058,92553,92810,90331,92972,89842,93023];
//       $not_including = ["BZG-167","BVP-167","BVM-167","BWF-167","BVN-167","BVL-167"];
//       if (!in_array($row['REG'], $not_including)) {
//           continue;
//       }
      
//       if (isset($check_zone)) {    
//       if ($check_zone != $row['zone'] ){
//         $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
//         $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
//         $L_Grand_total =  $L_Grand_total + $L;
//         $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
//         $M_Grand_total =  $M_Grand_total + $M;
//         $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
//         $N_Grand_total =  $N_Grand_total + $N;
//         $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
//         $O_Grand_total =  $O_Grand_total + $O;
//         $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
//         $Q_Grand_total =  $Q_Grand_total + $Q;
//         $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
//         $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
//         $AA_Grand_total =  $AA_Grand_total + $AA;
//         $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
//         $AB_Grand_total =  $AB_Grand_total + $AB;
//         $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AD' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
//         $AD_Grand_total =  $AD_Grand_total + $AD;
//         $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AE' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
//         $AE_Grand_total =  $AE_Grand_total + $AE;
//         $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//         $objPHPExcel->getActiveSheet()
//         ->getStyle('AF' . $count)
//         ->getNumberFormat()
//         ->setFormatCode('#,##0');
//         $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
//         $AF_Grand_total =  $AF_Grand_total + $AF;
//         $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//         $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
//         $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

//         $count+=1;
//         $count_for_total = $count;

//       } 
//     }
//       $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':AG'.$count)->applyFromArray($headerStyle10);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $row['zone']);
//       $objPHPExcel->getActiveSheet()->getStyle('A'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $row['territory']);
//       $objPHPExcel->getActiveSheet()->getStyle('B'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count, $row['REG']);
//       $objPHPExcel->getActiveSheet()->getStyle('C'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $row['username']);
//       $objPHPExcel->getActiveSheet()->getStyle('D'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $row['CellNo']);
//       $objPHPExcel->getActiveSheet()->getStyle('E'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $row['MAKE']." & ".$row['MODEL']);
//       $objPHPExcel->getActiveSheet()->getStyle('F'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//       // $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$count, $row['First Ignition On Time']);
//       $objPHPExcel->getActiveSheet()->getStyle('H'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$count, $row['Last Ignition Off Time']);
//       $objPHPExcel->getActiveSheet()->getStyle('I'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.$count, $row['Work Duration']);
//       $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$count, round($row['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('L'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$count, round($row['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('M'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$count, round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$count, round($row['W.H ( 6:00 AM 08:00 PM )'])+round($row['N.H  (08:00PM-12:00PM)'])+round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$count, round($row['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$count, round($row['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
      

      

//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$count, $row['Working hours Exceeds 10 Hours']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$count, $row['On Time If Till  8:30 am']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$count, $row['8:30  am to 9:30 am']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('W'.$count, $row['9:30  am to 12 pm']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('X'.$count, $row['After 12 PM']);

//       $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//       $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);



//       // echo $fuel_avg;
//       // die;
      

//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z'.$count, $row['fuel_avg'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC'.$count, $row['fuel_price_value'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('L' . $count)->getValue())-($sheet->getCell('Q' . $count)->getValue())-($sheet->getCell('R' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('AA' . $count)->getValue())/($sheet->getCell('Z' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$count,round($val,2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $val=($sheet->getCell('AC' . $count)->getValue())*($sheet->getCell('AB' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AD' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $val=($sheet->getCell('AA' . $count)->getValue())*3;
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AE' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $val=($sheet->getCell('AD' . $count)->getValue())+($sheet->getCell('AE' . $count)->getValue());
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
//       $objPHPExcel->getActiveSheet()
//       ->getStyle('AF' . $count)
//       ->getNumberFormat()
//       ->setFormatCode('#,##0');
//       $objPHPExcel->getActiveSheet()->getStyle('N'.$count.':AF'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

//       $count+=1;
//       // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
//       // echo '<pre>'; // Optional: Adds better readability with line breaks
//       // print_r($body['data']);
//       // echo '</pre>';

//       $check_zone = $row['zone'];
  
//   }

//   $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
//   $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
//   $L_Grand_total =  $L_Grand_total + $L;
//   $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
//   $M_Grand_total =  $M_Grand_total + $M;
//   $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
//   $N_Grand_total =  $N_Grand_total + $N;
//   $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
//   $O_Grand_total =  $O_Grand_total + $O;
//   $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
//   $Q_Grand_total =  $Q_Grand_total + $Q;
//   $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
//   $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
//   $AA_Grand_total =  $AA_Grand_total + $AA;
//   $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
//   $AB_Grand_total =  $AB_Grand_total + $AB;
//   $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AD' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
//   $AD_Grand_total =  $AD_Grand_total + $AD;
//   $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AE' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
//   $AE_Grand_total =  $AE_Grand_total + $AE;
//   $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
//   $objPHPExcel->getActiveSheet()
//   ->getStyle('AF' . $count)
//   ->getNumberFormat()
//   ->setFormatCode('#,##0');
//   $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
//   $AF_Grand_total =  $AF_Grand_total + $AF;

  
//   $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
//   $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

//   $count += 1;


//   $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
//   $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
//   $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle8);
//   $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);






//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,'Grand Total');


//   $objPHPExcel->getActiveSheet()->setCellValue('L'.$count,$L_Grand_total );
//   $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, $M_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, $N_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('O'.$count,$O_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count,$Q_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, $AA_Grand_total);                                          
//   $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, $AB_Grand_total);
//   $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, number_format($AD_Grand_total));
//   $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count,number_format($AE_Grand_total) );
//   $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count,number_format($AF_Grand_total) );


//   // die;


 



//   // Clear any previously buffered output
//   ob_end_clean();

//   // Set headers for file download
//   header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//   header('Content-Disposition: attachment;filename="'. $filename .'"');
//   header('Cache-Control: max-age=0');

//   // Save the Excel file directly to the browser
//   $objWriter->save('php://output');
//   // Terminate the script to prevent any additional output
//   exit;

// }

else if ($type == 'Optimum'){
  
  // $result = sqlsrv_query($connection_crm,"
            
  //   SELECT B.OBJECTID,B.VEH_REG AS [VEHICLE #],B.CORP_ID,c.CORP_NAME ,B.BANK_ID,B.ENGINE ,B.CHASIS,s.SEC_QUE ,s.SEC_ANS,cust.LNAME ,cust.FNAME,B.V_ID FROM [ERP_Tracking].[dbo].[FleetVehicles] A with (NOLOCK)
  //   INNER JOIN VEHICLES B ON A.VehicleId = B.V_ID 
  //   inner join INSTALLATION i on i.V_ID = B.V_ID 
  //   inner join CUSTOMER cust on i.CUST_ID =cust.CUST_ID  
  //   LEFT JOIN CORPORATES c ON B.CORP_ID = c.CORP_ID 
  //   LEFT JOIN SECURITYS s ON B.V_ID =s.VEH_ID 
  //   WHERE A.[FleetId] = 1036  AND B.OBJECTID <> 0 ORDER BY VEH_REG

  // ");
  //   $obj_arr = array();
  //   $vehicle_id_arr = array();
  //   while($row=sqlsrv_fetch_array( $result, SQLSRV_FETCH_NUMERIC)){
        
  //       array_push($obj_arr,(string) $row[0]);
  //       array_push($vehicle_id_arr,(string) $row[11]);
        
        
  //   }


  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);


  $objectids = $_POST['objectids'];
  $obj_arr = explode(",", $objectids);
  

  

  
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);


  $count=0;
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);


 
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Agri.xlsx';
  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Optimum");
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2', "Tracking Report");
  $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Generated Report Date: '.date('l, F j, Y'));
  $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Duration of Report:'.$st.' to '.$et);
  $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);


  $headerStyle = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '51b454'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,

      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );



 

  $headerStyle1 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'e5b93c'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
  ),
  'borders' => array(
      'allborders' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
          'color' => array('rgb' => '000000') // Black border color
      ),
  ),
  );


  $headerStyle2 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'a3c7d5'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
  ),
  'borders' => array(
      'allborders' => array(
          'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
          'color' => array('rgb' => '000000') // Black border color
      ),
  ),
  );
  $headerStyle3 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '000000'), // Yellow background color (replace 'FFFF00' with any hex color code)
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );


  $headerStyle4 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '2e86c1'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 10
    ),
  );

  $headerStyle5 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'ed7c31'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 9,
    ),
  );

  $headerStyle6 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'FF0000'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
  );
  $headerStyle7 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'f2aeaa'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'color' => array('rgb' => 'ffffff'), // Red text color (change the color as needed)
        'size' => 9,
    ),
  );
  $headerStyle8 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => '548235'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'bold' => true,
        'color' => array('rgb' => 'FFFFFF')
    ),
    
  );
  $headerStyle9 = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'e2f3ce'), // blue background color 
    ),
    'alignment' => array(
      'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
      'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
      'wrap' => true, // Enable text wrapping
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    'font' => array(
        'bold' => true,
        
    ),
    
  );
  $headerStyle10 = array(
    
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN, // Thin border style
            'color' => array('rgb' => '000000') // Black border color
        ),
    ),
    
  );



  // Time slot

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L4', "Time Slot 1");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('M4', "Time Slot 2");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('N4', "Time Slot 3");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('T4', "10:00:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('U4', "8:30:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('V4', "B/W");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('W4', "9:30:00 AM");
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('X4', "12:00:00 PM");

  // Heading
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', "Regions  / Zones");
  $objPHPExcel->getActiveSheet()->mergeCells('A5:A6');
  $objPHPExcel->getActiveSheet()->getStyle('A5:A6')->applyFromArray($headerStyle);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', "Territories");
  $objPHPExcel->getActiveSheet()->mergeCells('B5:B6'); 
  $objPHPExcel->getActiveSheet()->getStyle('B5:B6')->applyFromArray($headerStyle);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5', "Vehicles Reg #");
  $objPHPExcel->getActiveSheet()->mergeCells('C5:C6');
  $objPHPExcel->getActiveSheet()->getStyle('C5:C6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', "User Name");
  $objPHPExcel->getActiveSheet()->mergeCells('D5:D6');
  $objPHPExcel->getActiveSheet()->getStyle('D5:D6')->applyFromArray($headerStyle);


 


  // $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5', "Contact #");
  // $objPHPExcel->getActiveSheet()->mergeCells('E5:E6'); 
  // $objPHPExcel->getActiveSheet()->getStyle('E5:E6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5', "Vehicle Make & Model ");
  $objPHPExcel->getActiveSheet()->mergeCells('F5:F6');
  $objPHPExcel->getActiveSheet()->getStyle('F5:F6')->applyFromArray($headerStyle);


  $objPHPExcel->getActiveSheet()->getStyle('G5:G6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5', "First Ignition ON Time");
  $objPHPExcel->getActiveSheet()->mergeCells('H5:H6');
  $objPHPExcel->getActiveSheet()->getStyle('H5:H6')->applyFromArray($headerStyle1);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('I5', "Last Ignition OFF Time");
  $objPHPExcel->getActiveSheet()->mergeCells('I5:I6');
  $objPHPExcel->getActiveSheet()->getStyle('I5:I6')->applyFromArray($headerStyle1);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5', "Working Time");
  $objPHPExcel->getActiveSheet()->mergeCells('J5:J6');
  $objPHPExcel->getActiveSheet()->getStyle('J5:J6')->applyFromArray($headerStyle1);

  $objPHPExcel->getActiveSheet()->getStyle('K5:K6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->mergeCells('L5:O5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5', "Daily Mileage in Slots");
  $objPHPExcel->getActiveSheet()->getStyle('L5')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6', "W.H ( 6:00 AM 08:00 PM )");
  $objPHPExcel->getActiveSheet()->getStyle('L6')->applyFromArray($headerStyle2);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6', "N.H  (08:00PM-12:00PM)");
  $objPHPExcel->getActiveSheet()->getStyle('M6')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6', "L.N.H (00:01 AM 06:00AM)");
  $objPHPExcel->getActiveSheet()->getStyle('N6')->applyFromArray($headerStyle2);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('O6', "Total  ( WH + NH+ LNH )");
  $objPHPExcel->getActiveSheet()->getStyle('O6')->applyFromArray($headerStyle1);


  $objPHPExcel->getActiveSheet()->getStyle('P5:P6')->applyFromArray($headerStyle3);


  $objPHPExcel->getActiveSheet()->mergeCells('Q5:R5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q5', "Mileage Other Breakup");
  $objPHPExcel->getActiveSheet()->getStyle('Q5')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q6', "KMs runs out of Territory");
  $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('R6', "KMs run Sunday and Public Holidays");
  $objPHPExcel->getActiveSheet()->getStyle('R6')->applyFromArray($headerStyle4);

  $objPHPExcel->getActiveSheet()->getStyle('S5:S6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('T5', "Working hours (Yes) | if Above 10 Hours");
  $objPHPExcel->getActiveSheet()->mergeCells('T5:T6');
  $objPHPExcel->getActiveSheet()->getStyle('T5:T6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('U5', "On Time If Till  8:30 am");
  $objPHPExcel->getActiveSheet()->mergeCells('U5:U6');
  $objPHPExcel->getActiveSheet()->getStyle('U5:U6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('V5', "Late| B/W 8:30  am to 9:30 am");
  $objPHPExcel->getActiveSheet()->mergeCells('V5:V6');
  $objPHPExcel->getActiveSheet()->getStyle('V5:V6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('W5', "Leave| B/w 9:30 am to 12  PM");
  $objPHPExcel->getActiveSheet()->mergeCells('W5:W6');
  $objPHPExcel->getActiveSheet()->getStyle('W5:W6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('X5', "Absent | After 12 PM");
  $objPHPExcel->getActiveSheet()->mergeCells('X5:X6');
  $objPHPExcel->getActiveSheet()->getStyle('X5:X6')->applyFromArray($headerStyle5);

  $objPHPExcel->getActiveSheet()->getStyle('Y5:Y6')->applyFromArray($headerStyle3);

  $objPHPExcel->getActiveSheet()->mergeCells('Z5:AF5');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z5', "PAYMENT PROCEDURE");
  $objPHPExcel->getActiveSheet()->getStyle('Z5')->applyFromArray($headerStyle6);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z6', "Average");
  $objPHPExcel->getActiveSheet()->getStyle('Z6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "KM Allowed");
  $objPHPExcel->getActiveSheet()->getStyle('AA6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB6', "LTRs Availed");
  $objPHPExcel->getActiveSheet()->getStyle('AB6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC6', "Fuel Rate");
  $objPHPExcel->getActiveSheet()->getStyle('AC6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD6', "Fuel Amount");
  $objPHPExcel->getActiveSheet()->getStyle('AD6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE6', "Other Expenses @ Rs. 3 / Allowed KMs");
  $objPHPExcel->getActiveSheet()->getStyle('AE6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF6', "Total");
  $objPHPExcel->getActiveSheet()->getStyle('AF6')->applyFromArray($headerStyle7);

  $objPHPExcel->getActiveSheet()->getStyle('AG5:AG6')->applyFromArray($headerStyle3);






  // $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA6', "A");
  // $objPHPExcel->getActiveSheet()->getStyle('Q6')->applyFromArray($headerStyle7);





  $objPHPExcel->getActiveSheet()->getRowDimension(6)->setRowHeight(35); // Set row 6 height to 30 (adjust as needed)
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(10); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(25); // Set width for column B
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20); // Set width for column C
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20); // Set width for column D
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(0); // Set width for column E
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30); // Set width for column F
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(13); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(1); // Set width for column A
  $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(13);
  $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth(17);
  $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth(1);
  $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth(16);
  $objPHPExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(1);

  $objPHPExcel->getActiveSheet()->getColumnDimension('AG')->setWidth(1);

  // Data load
  $count=7;
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  $sheet = $objPHPExcel->getActiveSheet();

  foreach ($obj_arr as $obj) 
  {


      
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $zone_territory = getzone_territory($connection_crm,$vehicle_id);
      $polygon = load_polygon_zones_agri($connection_crm,$zone_territory['zoneID']);
     
      // if($vehicle_id ==314379 ){
      // echo json_encode($polygon);
      // echo  json_encode($zone_territory['zoneID']);
      // die;
      // }
      $vehicle_count+=1;
      $qholiday = "SELECT holiday FROM PublicHolidays WHERE date = ?";
			$holiday_params = [$s[0]];
			$result = sqlsrv_prepare($connection_crm, $qholiday, $holiday_params);
			if ($result && sqlsrv_execute($result)) {
				// Check if any rows were returned
				if (sqlsrv_has_rows($result)) {
					// Fetch the holiday name
					$holiday_row = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC);
					$ph = $holiday_row['holiday'];
          $found = $s[0];
					
				} else {
					// No holiday found for the specified date
					
					$ph = '';
          $found = '';
				}
			} 
			else {
				// Handle error if the holiday query fails
				$ph =  '';
        $found = '';
				
			} 
      $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates,$polygon,$zone_territory['zoneID'],$found);

      
      $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
      $fuel_avg=0;
      $fuel_price_value=0;
      $fuel_type='';
      if($fuel_avg_array["petrol"] != 0)
      {
        $fuel_avg = $fuel_avg_array["petrol"];
        $fuel_price_value = $fuel_prices["petrol"];
      }
      else if($fuel_avg_array["cng"]!=0)
      {
        $fuel_avg=$fuel_avg_array["cng"];
        $fuel_price_value = $fuel_prices["cng"];
      }
      else
      {
        $fuel_avg = $fuel_avg_array["diesel"];
        $fuel_price_value = $fuel_prices["diesel"];
      }

      $make = strtolower( $details['MAKE']);
      $make = ucwords($make);

      $model = strtolower( $details['MODEL']);
      $model = ucwords($model);

      $data[] = [
        'zone' => $zone_territory['zone'],
        'territory' => ucfirst(preg_replace('/\d/', '', $zone_territory['territory'])),
        'username' => $zone_territory['username'],
        'REG' => $details['REG'],
        'CN' => $details['CN'],
        'CellNo' => $details['CellNo'],
        'MAKE' => $make,
        'MODEL' => $model,
        'CellNo' => $details['CellNo'],
        'First Ignition On Time' => $body['First Ignition On Time'],
        'Last Ignition Off Time' => $body['Last Ignition Off Time'],
        'Work Duration' => $body['Work Duration'],
        'W.H ( 6:00 AM 08:00 PM )' => $body['W.H ( 6:00 AM 08:00 PM )'],
        'N.H  (08:00PM-12:00PM)' => $body['N.H  (08:00PM-12:00PM)'],
        'L.N.H (00:01 AM 06:00 AM)' => $body['L.N.H (00:01 AM 06:00 AM)'],
        'Sunday' => $body['Sunday'],
        'Working hours Exceeds 10 Hours' => $body['Working hours Exceeds 10 Hours'],
        'On Time If Till  8:30 am' => $body['On Time If Till  8:30 am'],
        '8:30  am to 9:30 am' => $body['8:30  am to 9:30 am'],
        '9:30  am to 12 pm' => $body['9:30  am to 12 pm'],
        'After 12 PM' => $body['After 12 PM'],
        'fuel_avg' => $fuel_avg,
        'fuel_price_value' => $fuel_price_value,
        'out_of_territory' => $body['out_of_territory']
    ];
  
  }

    usort($data, function ($a, $b) {
      return strcmp($a['zone'], $b['zone']);  // Sort alphabetically by zone
    });


  $L_Grand_total =0;
  $M_Grand_total = 0;
  $N_Grand_total = 0;
  $O_Grand_total = 0;
  $Q_Grand_total = 0;
  $AA_Grand_total = 0;
  $AB_Grand_total = 0;
  $AD_Grand_total = 0;
  $AE_Grand_total = 0;
  $AF_Grand_total = 0;
  $count_for_total = 7;
    foreach ($data as $row) 
    {

      // $not_including = [93058,92553,92810,90331,92972,89842,93023];
      $including = ["BZG-167","BVM-167","BVL-167","BZR-167","BZX-167","BZW-167"];
      if (!in_array($row['REG'], $including)) {
          continue;
      }
      
      if (isset($check_zone)) {    
      if ($check_zone != $row['zone'] ){
        $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
        $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
        $L_Grand_total =  $L_Grand_total + $L;
        $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
        $M_Grand_total =  $M_Grand_total + $M;
        $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
        $N_Grand_total =  $N_Grand_total + $N;
        $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
        $O_Grand_total =  $O_Grand_total + $O;
        $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
        $Q_Grand_total =  $Q_Grand_total + $Q;
        $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
        $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
        $AA_Grand_total =  $AA_Grand_total + $AA;
        $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
        $AB_Grand_total =  $AB_Grand_total + $AB;
        $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AD' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
        $AD_Grand_total =  $AD_Grand_total + $AD;
        $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AE' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
        $AE_Grand_total =  $AE_Grand_total + $AE;
        $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()
        ->getStyle('AF' . $count)
        ->getNumberFormat()
        ->setFormatCode('#,##0');
        $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
        $AF_Grand_total =  $AF_Grand_total + $AF;
        $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
        $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
        $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

        $count+=1;
        $count_for_total = $count;

      } 
    }
      $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':AG'.$count)->applyFromArray($headerStyle10);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $row['zone']);
      $objPHPExcel->getActiveSheet()->getStyle('A'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $row['territory']);
      $objPHPExcel->getActiveSheet()->getStyle('B'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count, $row['REG']);
      $objPHPExcel->getActiveSheet()->getStyle('C'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $row['username']);
      $objPHPExcel->getActiveSheet()->getStyle('D'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $row['CellNo']);
      $objPHPExcel->getActiveSheet()->getStyle('E'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $row['MAKE']." & ".$row['MODEL']);
      $objPHPExcel->getActiveSheet()->getStyle('F'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
      // $body = get_agri_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$count, $row['First Ignition On Time']);
      $objPHPExcel->getActiveSheet()->getStyle('H'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.$count, $row['Last Ignition Off Time']);
      $objPHPExcel->getActiveSheet()->getStyle('I'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $timeValue = $row['Work Duration'];
      list($hours, $minutes) = explode(':', $timeValue);
      $excelTimeValue = ($hours / 24) + ($minutes / 1440);
      $objPHPExcel->getActiveSheet()->setCellValue('J'.$count, $excelTimeValue);
      $objPHPExcel->getActiveSheet()->getStyle('J'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
      ->getNumberFormat()
      ->setFormatCode('[hh]:mm');
      $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.$count, round($row['W.H ( 6:00 AM 08:00 PM )']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('L'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.$count, round($row['N.H  (08:00PM-12:00PM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('M'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.$count, round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.$count, round($row['W.H ( 6:00 AM 08:00 PM )'])+round($row['N.H  (08:00PM-12:00PM)'])+round($row['L.N.H (00:01 AM 06:00 AM)']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('Q'.$count, round($row['out_of_territory']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('R'.$count, round($row['Sunday']),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
      // if($row['Sunday'] != 0){
      //   $row['Working hours Exceeds 10 Hours']='';
      //   $row['On Time If Till  8:30 am']='';
      //   $row['8:30  am to 9:30 am']='';
      //   $row['9:30  am to 12 pm']='';
      //   $row['After 12 PM']='';
      // }

      
      if ($row['First Ignition On Time'] == ''){
        $row['Working hours Exceeds 10 Hours'] = 'N';
        $row['On Time If Till  8:30 am'] = 'N';
        $row['8:30  am to 9:30 am'] = 'N';
        $row['9:30  am to 12 pm'] = 'N';
        $row['After 12 PM'] = 'Y';
      }

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('T'.$count, $row['Working hours Exceeds 10 Hours']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('U'.$count, $row['On Time If Till  8:30 am']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('V'.$count, $row['8:30  am to 9:30 am']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('W'.$count, $row['9:30  am to 12 pm']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('X'.$count, $row['After 12 PM']);

      $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
      $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);



      // echo $fuel_avg;
      // die;
      

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('Z'.$count, $row['fuel_avg'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AC'.$count, $row['fuel_price_value'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('L' . $count)->getValue())-($sheet->getCell('Q' . $count)->getValue())-($sheet->getCell('R' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('AA' . $count)->getValue())/($sheet->getCell('Z' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AB'.$count,round($val,2),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $val=($sheet->getCell('AC' . $count)->getValue())*($sheet->getCell('AB' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AD'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AD' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $val=($sheet->getCell('AA' . $count)->getValue())*3;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AE' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $val=($sheet->getCell('AD' . $count)->getValue())+($sheet->getCell('AE' . $count)->getValue());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('AF'.$count,round($val),PHPExcel_Cell_DataType::TYPE_NUMERIC);
      $objPHPExcel->getActiveSheet()
      ->getStyle('AF' . $count)
      ->getNumberFormat()
      ->setFormatCode('#,##0');
      $objPHPExcel->getActiveSheet()->getStyle('N'.$count.':AF'.$count)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

      $count+=1;
      // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      // echo '<pre>'; // Optional: Adds better readability with line breaks
      // print_r($body['data']);
      // echo '</pre>';

      $check_zone = $row['zone'];
  
  }

  $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,$check_zone.' Total');
  $objPHPExcel->getActiveSheet()->setCellValue('L'.$count, '=SUM(L' . ($count_for_total) . ':L' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $L = ($sheet->getCell('L' . $count)->getCalculatedValue());
  $L_Grand_total =  $L_Grand_total + $L;
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, '=SUM(M' . ($count_for_total) . ':M' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $M  = ($sheet->getCell('M' . $count)->getCalculatedValue());
  $M_Grand_total =  $M_Grand_total + $M;
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, '=SUM(N' . ($count_for_total) . ':N' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $N  =($sheet->getCell('N' . $count)->getCalculatedValue());
  $N_Grand_total =  $N_Grand_total + $N;
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$count, '=SUM(O' . ($count_for_total) . ':O' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $O  =($sheet->getCell('O' . $count)->getCalculatedValue());
  $O_Grand_total =  $O_Grand_total + $O;
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count, '=SUM(Q' . ($count_for_total) . ':Q' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $Q  = $sheet->getCell('Q' . $count)->getCalculatedValue();
  $Q_Grand_total =  $Q_Grand_total + $Q;
  $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, '=SUM(AA' . ($count_for_total) . ':AA' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);         
  $AA = ($sheet->getCell('AA' . $count)->getCalculatedValue());
  $AA_Grand_total =  $AA_Grand_total + $AA;
  $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, '=SUM(AB' . ($count_for_total) . ':AB' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $AB=($sheet->getCell('AB' . $count)->getCalculatedValue());
  $AB_Grand_total =  $AB_Grand_total + $AB;
  $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, '=SUM(AD' . ($count_for_total) . ':AD' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AD' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AD = ($sheet->getCell('AD' . $count)->getCalculatedValue());
  $AD_Grand_total =  $AD_Grand_total + $AD;
  $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count, '=SUM(AE' . ($count_for_total) . ':AE' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AE' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AE  = ($sheet->getCell('AE' . $count)->getCalculatedValue());
  $AE_Grand_total =  $AE_Grand_total + $AE;
  $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count, '=SUM(AF' . ($count_for_total) . ':AF' . ($count-1) . ')',PHPExcel_Cell_DataType::TYPE_NUMERIC);
  $objPHPExcel->getActiveSheet()
  ->getStyle('AF' . $count)
  ->getNumberFormat()
  ->setFormatCode('#,##0');
  $AF =  ($sheet->getCell('AF' . $count)->getCalculatedValue());
  $AF_Grand_total =  $AF_Grand_total + $AF;

  
  $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle9);
  $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);

  $count += 1;


  $objPHPExcel->getActiveSheet()->getRowDimension($count)->setRowHeight(15);
  $objPHPExcel->getActiveSheet()->getStyle('A'.$count.':F'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('G'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('H'.$count.':J'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('K'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('L'.$count.':O'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('P'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Q'.$count.':R'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('S'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('T'.$count.':X'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('Y'.$count)->applyFromArray($headerStyle3);
  $objPHPExcel->getActiveSheet()->getStyle('Z'.$count.':AF'.$count)->applyFromArray($headerStyle8);
  $objPHPExcel->getActiveSheet()->getStyle('AG'.$count)->applyFromArray($headerStyle3);






  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,'Grand Total');
  $objPHPExcel->getActiveSheet()->setCellValue('J' . $count, '=SUM(J7:J' . ($count - 1) . ')');
  $objPHPExcel->getActiveSheet()->getStyle('J' . $count)
  ->getNumberFormat()
  ->setFormatCode('[hh]:mm');

  $objPHPExcel->getActiveSheet()->setCellValue('L'.$count,$L_Grand_total );
  $objPHPExcel->getActiveSheet()->setCellValue('M'.$count, $M_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('N'.$count, $N_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('O'.$count,$O_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('Q'.$count,$Q_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('AA'.$count, $AA_Grand_total);                                          
  $objPHPExcel->getActiveSheet()->setCellValue('AB'.$count, $AB_Grand_total);
  $objPHPExcel->getActiveSheet()->setCellValue('AD'.$count, number_format($AD_Grand_total));
  $objPHPExcel->getActiveSheet()->setCellValue('AE'.$count,number_format($AE_Grand_total) );
  $objPHPExcel->getActiveSheet()->setCellValue('AF'.$count,number_format($AF_Grand_total) );


  // die;


 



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

else if($type=='kml'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);


  $objectids = $_POST['objectids'];
  $obj_arr = explode(",", $objectids);
  $st = $_POST['st'];
  $et = $_POST['et'];
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $dates = getBetweenDates($s[0], $e[0]);
  $dates=tablecheck($connection_tracking,$dates);
  $kml = '<?xml version="1.0" encoding="UTF-8"?>';
  $kml .= '<kml xmlns="http://www.opengis.net/kml/2.2">';
  $kml .= '<Document>';
  $count=0;
  $vehicle_count=0;
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $coordinates = kmlreport($connection_tracking,$vehicle_id ,$st,$et,$dates);
    
    if (!empty($coordinates)) {
      $kml .= '<Placemark>';
      $kml .= '<name>'.$details['REG'].'</name>';
      $kml .= '<LineString>';
      $kml .= '<tessellate>1</tessellate>'; // Ensures line is smooth
      $kml .= '<coordinates>';
      foreach ($coordinates as $coordinate) {
          $latitude = $coordinate[0];
          $longitude = $coordinate[1];
          $kml .= "$longitude,$latitude,0 ";
      }
      $kml .= '</coordinates>';
      $kml .= '</LineString>';
      $kml .= '</Placemark>';
    }
  }

  $kml .= '</Document>';
  $kml .= '</kml>';

  // Set headers for file download
  header('Content-type: application/vnd.google-earth.kml+xml');
  header('Content-Disposition: attachment; filename="path.kml"');

  // Output the KML content
  // echo $kml;
  $save_directory = 'kml_files';
  // Ensure the directory exists and is writable
  if (!file_exists($save_directory)) {
    mkdir($save_directory, 0777, true);
  }
  $headers = array(
    'Content-Type: application/json'
  );
  $respond = array();
  // Define the file path
  $file_name = "path_" . date("Ymd_His") . ".kml";
  $file_path = $save_directory . '/' . $file_name;
  if (file_put_contents($file_path, $kml) === false) {
    // echo "Error saving KML file.";
    $respond['filename']=$file_name;
    $respond['status']=false;
    $respond['messages']="Error saving KML file!";
    exit;
  }
  else{ 
    $respond['filename']=$file_name;
    $respond['status']=true;
    $respond['messages']="Excel file saved successfully!";
  }
  // exit;
  ob_start();
  header('Content-type: application/json');
  echo json_encode($respond);
  header("Connection: close");
  header("Content-length: " . (string)ob_get_length());
  ob_end_flush();
  die;



}
else if($type=='FenceToFenceTrip'){
  $objectids = $_POST['objectids'];
  $obj_arr = explode(",", $objectids);
  $st = $_POST['st'];
  $et = $_POST['et'];


 $url = 'http://iot.itecknologi.com:8000/report/trip_report_fence2fence_trip';

  // JSON data to be sent in the request
  $data = array(
      "st" => $st,
      "et" => $et,
      "objects" => $obj_arr
  );

  // Convert the data to JSON format
  $json_data = json_encode($data);

  // Set the appropriate headers for JSON content
  $headers = array(
      'Content-Type: application/json'
  );

  // Make the POST request
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_POST, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_HEADER, true); // Include headers in response
 

  $response = curl_exec($ch);
  $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);    
  $respond = array();
  if ($http_code == 200) {


      list($responseHeaders, $responseBody) = explode("\r\n\r\n", $response, 2);

      // Find and parse the Content-Disposition header
      $contentDisposition = null;
      foreach (explode("\r\n", $responseHeaders) as $header) {
          if (stripos($header, 'Content-Disposition:') !== false) {
              $contentDisposition = trim($header);
              break;
          }
      }
      $filename=null;
      if ($contentDisposition !== null) {
          // Extract filename from the header
          preg_match('/filename=([\'"]?)([^\'"]+)\1/', $contentDisposition, $matches);
          $filename = isset($matches[2]) ? $matches[2] : 'unknown_filename';
      } 
      // $filename="test.xlsx";
      $result = file_put_contents($filename, $responseBody);

      if ($result !== false) {
          // echo "Excel file saved successfully!";
          $respond['filename']=$filename;
          $respond['status']=true;
          $respond['messages']="Excel file saved successfully!";
      } else {
          $respond['filename']=$filename;
          $respond['status']=false;
          $respond['messages']="Error saving Excel file.";
      }
      
  } else {
      // echo "Request failed with status code: " . $http_code;
      $respond['status']=false;
      $respond['messages']="Request failed with status code: " . $http_code;
  }

  ob_start();
  header('Content-type: application/json');
  echo json_encode($respond);
  header("Connection: close");
  header("Content-length: " . (string)ob_get_length());
  ob_end_flush();
  die;

}
// else if($type =='trip_SC'){
//   ini_set('display_errors', 1);
//   ini_set('display_startup_errors', 1);
//   error_reporting(E_ALL);
//   error_reporting(E_ALL);
//   error_reporting(1);
//   ini_set('error_reporting', E_ALL);
//   $report = '';
//   $mileages = array();
//   $st = filter($_POST['st']);
//   $et = filter($_POST['et']);

//   //yeah change
//   $s = explode(" ",$st);               
//   $e = explode(" ",$et);

//   $objectids = filter($_POST['objectids']);
//   $obj_arr = explode(",", $objectids);

//   $dates = getBetweenDates($s[0], $e[0]);

//   // $dates=tablecheck($connection_tracking,$dates);
   
//   $distance_total = 0.0;
//   $fuel_burn_total = 0.0;
//   $fuel_cost_total = 0.0;
  
//   $fuel_prices = get_fuel_prices($connection_crm,$st);
//   // require('excel_writer.class.php');
//   $fname='distance_report.xls';
//   $header1 = [ 'Date' => 'string',
//                'Mileage (km)' => 'string',
//                'Fuel Burned' => 'string',
//                'Fuel Cost' => 'string',
//               ];

//   $objPHPExcel = new PHPExcel();
//   $vehicle_count=0;
//   $vehicle_id = filter($_POST['vehicle_id']);
//   $vehicle_id_arr = explode(",", $vehicle_id);
//   $count=0;
//   $details = getVehicleDetails_list($connection_crm,$objectids);
//   $fuel_prices = get_fuel_prices($connection_crm,$st);


//   $objPHPExcel->createSheet();
//   $objPHPExcel->setActiveSheetIndex(0);
  
//   $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
//   $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
//   $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
//   // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
//   // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

//   // Set vertical alignment to middle for merged cells
//   $company  ='';
//   $town = '';
//   if($_SESSION['FleetId']  == 1233){
//     $company = 'Salem and company Pvt Ltd-RYK';
//     $town = 'RYK';
//   }
//   else if($_SESSION['FleetId']  == 1237){
//     $company = 'M/s Arshad & Co.-Khanpur';
//     $town = 'Khanpur';
//   }
//   else{
//     $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT) LTD. (SARCO)';
//     $town = 'okara';
//   }
//   $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Distance Report");
//   $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//   $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3','Company');
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',$company);
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
//   $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4','From');
//   $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
//   $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
//   // var_dump($details);
//   // die;
//   $count=7;
//   foreach ($obj_arr as $obj)
//   {
//       // $vehicle_id =get_vehicle_id($connection_crm,$obj);
//       $vehicle_id = $vehicle_id_arr[$vehicle_count];
//       $vehicle_count+=1;

//       // $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
//       $fuel_avg=1;
//       $fuel_type='';
//       $fuel_accol = 0;
     
//       $body = get_daywise_mileage_trip($connection_tracking,$vehicle_id ,$st,$et,$dates,$details[$obj]['REG']);
    
//       if($details[$obj]["PETROL_AVG"] != 0)
//       {
//         $fuel_avg = $details[$obj]["PETROL_AVG"];
//         $fuel_type='petrol';
//         $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//       }
//       else if($details[$obj]["CNG_AVG"]!=0)
//       {
//         $fuel_avg=$details[$obj]["CNG_AVG"];
//         $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//         $fuel_type='cng';
//       }
//       else
//       {
//         $fuel_avg = $details[$obj]["DIESAL_AVG"];
//         $fuel_type='diesel';
//         $fuel_accol =  round(($body[0][0]/$fuel_avg),2);
//       }
//       $distance_total += $distance;
//       $distance = round($distance,2);
//       $fuel_burn = round(($distance/$fuel_avg),2);
//       $fuel_burn_total += $fuel_burn;
//       $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
//       $fuel_cost_total += $fuelcost;
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $vehicle_count);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle Reg Number');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $details[$obj]['REG']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle Reg Number');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $details[$obj]['REG']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Town');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count,$town);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Mileage');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $body[0][0]);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'FuelAllocated');
//        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $fuel_accol);
//       $count+1;

//       $objPHPExcel->getActiveSheet()->getStyle("A6:D6")->getFont()->setBold(true);
//       // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
   
//       // $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
//       // $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
//       // $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
//       $gdImage = ImageCreateFromPng('./assets/images/download.png');
//       $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
//       $objDrawing->setName('Sample image');
//       $objDrawing->setDescription('Sample image');
//       $objDrawing->setImageResource($gdImage);
//       $objDrawing->setHeight(120);
//       $objDrawing->setCoordinates('A1');
//       $objDrawing->setResizeProportional(true);
//       $objDrawing->setOffsetX(20);    
//       $objDrawing->setOffsetY(0);
    
//       $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
//       $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
//       $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

//       $total_mileage=0;
//       $total_cost=0;
//       $total_fuel=0;
    
//       // $sum = 13+$i;
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  $body[$i][0]);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   $body[$i][1]);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body[$i][2]);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body[$i][3]);  
//       // $total_mileage+=$body[$i][1]; 
//       // $total_fuel+=$body[$i][2]; 
//       // $total_cost+=$body[$i][3]; 
  
//       // $objPHPExcel->getActiveSheet()->getStyle('A1:D12')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $total_fuel);
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $total_cost);

//       $count+=1;
//   }
//   $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//   $filename = 'Distance Report.xlsx';

//   // Clear any previously buffered output
//   ob_end_clean();

//   // Set headers for file download
//   header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//   header('Content-Disposition: attachment;filename="'. $filename .'"');
//   header('Cache-Control: max-age=0');

//   // Save the Excel file directly to the browser
//   $objWriter->save('php://output');
//   // Terminate the script to prevent any additional output
//   exit;

// }

// else if($type =='trip_SC'){
//   ini_set('display_errors', 1);
//   ini_set('display_startup_errors', 1);
//   error_reporting(E_ALL);
//   error_reporting(E_ALL);
//   error_reporting(1);
//   ini_set('error_reporting', E_ALL);
//   $report = '';
//   $mileages = array();
//   $st = filter($_POST['st']);
//   $et = filter($_POST['et']);

//   $s = explode(" ",$st);               
//   $e = explode(" ",$et);

//   $objectids = filter($_POST['objectids']);
//   $obj_arr = explode(",", $objectids);

//   $dates = getBetweenDates($s[0], $e[0]);
//   $objPHPExcel = new PHPExcel();

//   $sheetIndex = 0;
//   foreach ($dates as $i => $date) {
//     if ($sheetIndex == 0) {
//         $sheet = $objPHPExcel->setActiveSheetIndex(0);
//     } else {
//         $sheet = $objPHPExcel->createSheet($sheetIndex);
//         $objPHPExcel->setActiveSheetIndex($sheetIndex);
//     }

//    if ($date == $s[0]) {
//         $dayStart = $st;
//         $dayEnd   = $date . " 23:59:59";
//     } elseif ($date == $e[0]) {
//         $dayStart = $date . " 00:00:00";
//         $dayEnd   = $et;
//     } else {
//         $dayStart = $date . " 00:00:00";
//         $dayEnd   = $date . " 23:59:59";
//     }
//     $sheet->setTitle($date);
    
//     $distance_total = 0.0;
//     $fuel_burn_total = 0.0;
//     $fuel_cost_total = 0.0;
    
//     $fuel_prices = get_fuel_prices($connection_crm,$st);
//     // require('excel_writer.class.php');
//     $fname='distance_report.xls';
//     $header1 = [ 'Date' => 'string',
//                 'Mileage (km)' => 'string',
//                 'Fuel Burned' => 'string',
//                 'Fuel Cost' => 'string',
//                 ];

//     $vehicle_count=0;
//     $vehicle_id = filter($_POST['vehicle_id']);
//     $vehicle_id_arr = explode(",", $vehicle_id);
//     $details = getVehicleDetails_list($connection_crm,$objectids);
//     $fuel_prices = get_fuel_prices($connection_crm,$st);

//     $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
//     $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
//     $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
   
//     $company  ='';
//     $town = '';
//     if(isset($_SESSION['FleetId'])){
//       if($_SESSION['FleetId']  == 1233){
//           $company = 'Salem and company Pvt Ltd-RYK';
//           $town = 'RYK';
//         }else if($_SESSION['FleetId']  == 1237){
//           $company = 'M/s Arshad & Co.-Khanpur';
//           $town = 'Khanpur';
//         }else{
//           $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT)LTD.(SARCO)';
//           $town = 'okara';
//         }
//     }else{
//       $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT)LTD.(SARCO)';
//       $town = 'okara';
//     }
//     //styling
//       $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Distance Report");
//       $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3','Company');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',$company);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4','From');
//       $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle Reg Number');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Town');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Mileage');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'FuelAllocated');
//       // $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Working Hours');
//       $objPHPExcel->getActiveSheet()->getStyle("A6:F6")->getFont()->setBold(true);

//       $gdImage = ImageCreateFromPng('./assets/images/download.png');
//       $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
//       $objDrawing->setName('Sample image');
//       $objDrawing->setDescription('Sample image');
//       $objDrawing->setImageResource($gdImage);
//       $objDrawing->setHeight(120);
//       $objDrawing->setCoordinates('A1');
//       $objDrawing->setResizeProportional(true);
//       $objDrawing->setOffsetX(20);    
//       $objDrawing->setOffsetY(0);
    
//       $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
//       $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

//       $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    
//     $body = get_daywise_mileage_trip_bulk($connection_tracking,$vehicle_id_arr ,$dayStart, $dayEnd, [$date]);

//     $count=7;
//     foreach ($obj_arr as $obj)
//     {
//         $vehicle_id = $vehicle_id_arr[$vehicle_count];
//         $vehicle_count++;

//         if (!$vehicle_id || !isset($details[$obj])) {
//             continue;
//         }

//         $vehicleData = $body[$vehicle_id] ?? [0,0,0];
//         // $workinghours = $body[$vehicle_id]['working_hours'][0];
//         // echo $workinghours;
//         // die;

//         $fuel_avg = 0;
//         $fuel_type = '';
//         $fuel_accol = 0;

//         if (!empty($details[$obj]["PETROL_AVG"])) {
//             $fuel_avg = $details[$obj]["PETROL_AVG"];
//             $fuel_type = 'petrol';
//         } elseif (!empty($details[$obj]["CNG_AVG"])) {
//             $fuel_avg = $details[$obj]["CNG_AVG"];
//             $fuel_type = 'cng';
//         } elseif (!empty($details[$obj]["DIESAL_AVG"])) {
//             $fuel_avg = $details[$obj]["DIESAL_AVG"];
//             $fuel_type = 'diesel';
//         }

//         if ($fuel_avg > 0) {
//             $fuel_accol = round(($vehicleData[0] / $fuel_avg), 2);
//         }


//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $vehicle_count);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $details[$obj]['REG']);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count,$town);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $vehicleData[0]);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $fuel_accol );

//         $count++;
//     }
    
//     $sheetIndex++;
//   }

//   $objPHPExcel->setActiveSheetIndex(0);

//   $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//   $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//   $filename = 'Distance Report.xlsx';

//   // Clear any previously buffered output
//   ob_end_clean();

//   // Set headers for file download
//   header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//   header('Content-Disposition: attachment;filename="'. $filename .'"');
//   header('Cache-Control: max-age=0');

//   // Save the Excel file directly to the browser
//   $objWriter->save('php://output');
//   // Terminate the script to prevent any additional output
//   exit;

// }

else if($type =='trip_SC'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  $mileages = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);

  $dates = getBetweenDates($s[0], $e[0]);
  $objPHPExcel = new PHPExcel();
 
  $sheetIndex = 0;

  foreach ($dates as $i => $date) {
      // if $date is known to be Y-m-d:
    $dayTime = DateTime::createFromFormat('Y-m-d', $date);



    if ($dayTime === false) {
        // handle parse failure
    }

    $dayTimestamp = $dayTime->getTimestamp();
    // $cutoff = strtotime('-45 days');

    // if ($dayTimestamp < $cutoff) {
    //     $year       = date('Y', strtotime($date));
    //     $archiveDB  = "Tracking_Archive{$year}";
    
    //     $connectionInfo = array(
    //         "Database" => $archiveDB,
    //         "UID"      => $myUser,
    //         "PWD"      => $myPass
    //     );
    
    //     $conn = sqlsrv_connect($myServer, $connectionInfo);
    //     if (!$conn) {
    //         die(print_r(sqlsrv_errors(), true));
    //     }
    // } else {
    //     $conn = $connection_tracking;  // current DB
    // }

    if ($sheetIndex == 0) {
        $sheet = $objPHPExcel->setActiveSheetIndex(0);
    } else {
        $sheet = $objPHPExcel->createSheet($sheetIndex);
        $objPHPExcel->setActiveSheetIndex($sheetIndex);
    }

   if ($date == $s[0]) {
        $dayStart = $st;
        $dayEnd   = $date . " 23:59:59";
    } elseif ($date == $e[0]) {
        $dayStart = $date . " 00:00:00";
        $dayEnd   = $et;
    } else {
        $dayStart = $date . " 00:00:00";
        $dayEnd   = $date . " 23:59:59";
    }
    $sheet->setTitle($date);
    
    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    // require('excel_writer.class.php');
    $fname='distance_report.xls';
    $header1 = [ 'Date' => 'string',
                'Mileage (km)' => 'string',
                'Fuel Burned' => 'string',
                'Fuel Cost' => 'string',
                ];

    $vehicle_count=$vehicles=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $details = getVehicleDetails_list($connection_crm,$objectids);
    $fuel_prices = get_fuel_prices($connection_crm,$st);

    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
   
    $company  ='';
    $town = '';
    if(isset($_SESSION['FleetId'])){
      if($_SESSION['FleetId']  == 1233){
          $company = 'Salem and company Pvt Ltd-RYK';
          $town = 'RYK';
        }else if($_SESSION['FleetId']  == 1237){
          $company = 'M/s Arshad & Co.-Khanpur';
          $town = 'Khanpur';
        }
        else if($_SESSION['FleetId']  == 1659){
          $company = 'SB ENGINEERING JV';
          $town = 'Liaqatpur';
        }
        else{
          $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT)LTD.(SARCO)';
          $town = 'okara';
        }
    }else{
      $company = 'SHEIKH ABDUR RAZZAQ & COMPANY (PVT)LTD.(SARCO)';
      $town = 'okara';
    }

    $reg=array();

    // foreach($obj_arr as $obj){
    //   $vehicle_id = $vehicle_id_arr[$vehicles];
    //   $vehicles++;
    //   $reg[$vehicle_id][] = $details[$obj]['REG'];
    // }
    foreach ($obj_arr as $i => $obj) {
      if (isset($vehicle_id_arr[$i])) {   // prevent undefined offset
          $vehicle_id = $vehicle_id_arr[$i];
          $reg[$vehicle_id][] = $details[$obj]['REG'];
      }
  }
  
    //styling
      $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Distance Report");
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3','Company');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',$company);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  date("d-F-Y h:i:s A", strtotime($st)).' - '.date("d-F-Y h:i:s A", strtotime($et)));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4','From');
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle Reg Number');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Town');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Mileage');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'IgOnTime');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'FuelAllocated');
      $objPHPExcel->getActiveSheet()->getStyle("A6:F6")->getFont()->setBold(true);

      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(20);    
      $objDrawing->setOffsetY(0);
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


    $current = date("Y-m-d");
    // $body = [];

    if ($date == $current) {   
        $body = get_daywise_mileage_trip_bulk($connection_tracking, $vehicle_id_arr, $dayStart, $dayEnd, [$date], $reg);
  
    }
    else{    
      $body = get_daywise_mileage_trip_archive($connection_tracking, $vehicle_id_arr, $date , $dayEnd, [$date], $reg);
    }
    
    // $body = array_merge($body, $body2);

    $count=7;
    foreach ($obj_arr as $obj)
    {
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count++;

        if (!$vehicle_id || !isset($details[$obj])) {
            continue;
        }

        $vehicleData = $body[$vehicle_id] ?? [0,0];
        
        $workinghours = $body[$vehicle_id][1]  ?? 0;
       

        // if (in_array($details[$obj]['REG'], $okr_list) && $vehicleData[0] != 0 ) {
        //   $workinghours = 1400;
        // }


        $fuel_avg = 0;
        $fuel_type = '';
        $fuel_accol = 0;

        if (!empty($details[$obj]["PETROL_AVG"])) {
            $fuel_avg = $details[$obj]["PETROL_AVG"];
            $fuel_type = 'petrol';
        } elseif (!empty($details[$obj]["CNG_AVG"])) {
            $fuel_avg = $details[$obj]["CNG_AVG"];
            $fuel_type = 'cng';
        } elseif (!empty($details[$obj]["DIESAL_AVG"])) {
            $fuel_avg = $details[$obj]["DIESAL_AVG"];
            $fuel_type = 'diesel';
        }

        if ($fuel_avg > 0) {
            $fuel_accol = round(($vehicleData[0] / $fuel_avg), 2);
        }

        // if ($details[$obj]['REG'] == 'LRHRT-219'){
        //   echo $vehicleData[0];
        //   exit;
        // }
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count, $vehicle_count);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count, $details[$obj]['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count,$town);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count, $vehicleData[0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$count, $workinghours );
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$count, $fuel_accol );

        $count++;
    }
    
    $sheetIndex++;
  }

  $objPHPExcel->setActiveSheetIndex(0);

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Distance Report.xlsx';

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

else if($type == 'customize_geofence'){

  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);

  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(',', $objectids);

  $vehicle_id = filter($_POST['vehicle_id']);
  $veh_id_arr = explode(',', $vehicle_id);
  
  $dates = getBetweenDates($s[0], $e[0]);
  $dates = tablecheck($connection_tracking,$dates);

  $fname = 'Customized_Geofence.xlsx';

  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );

  foreach ($veh_id_arr as $index => $veh_id) {
      // Create new sheet for each vehicle
      if ($index == 0) {
          $sheet = $objPHPExcel->getActiveSheet();
      } else {
          $sheet = $objPHPExcel->createSheet();
      }
      $obj = $obj_arr[$index];
      // Give sheet a name (vehicle ID or registration number)
      $details = getVehicleDetails($connection_crm,$obj);

      // Report title
      $sheet->mergeCells('A1:K1');
      $sheet->mergeCells('A2:K2');
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
      $sheet->setCellValueExplicit('A1', "Customized Geofence Report");
      $sheet->getStyle("A1")->getFont()->setSize(24)->setBold(true);
      $sheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $sheet->getColumnDimension('A')->setWidth(20);
      $sheet->getRowDimension('1')->setRowHeight(100);
      $gdImage = ImageCreateFromPng('assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($sheet);

      $sheet->setCellValueExplicit('A3',  'Vehicle');
      $sheet->setCellValueExplicit('C3', 'Make');
      $sheet->setCellValueExplicit('E3',  'Model');
      $sheet->setCellValueExplicit('A4',  'Color');
      $sheet->setCellValueExplicit('C4',  'Engine');
      $sheet->setCellValueExplicit('E4',  'Chassis');
      $sheet->setCellValueExplicit('A5',  'Year');
      $sheet->setCellValueExplicit('C5',  'Report For');
      $sheet->setCellValueExplicit('C5',  'Report For');
      $sheet->getStyle("A3:A10")->getFont()->setBold(true);
      $sheet->getStyle("C3:C10")->getFont()->setBold(true);
      $sheet->getStyle("E3:E10")->getFont()->setBold(true);
      $sheet->getStyle("A10:K10")->getFont()->setBold(true);

      $sheet->setCellValueExplicit('B3',  $details['REG']);
      $sheet->setCellValueExplicit('D3',  $details['MAKE']);
      $sheet->setCellValueExplicit('F3',  $details['MODEL']);
      $sheet->setCellValueExplicit('B4',  $details['COLOR']);
      $sheet->setCellValueExplicit('D4',$details['ENG']);
      $sheet->setCellValueExplicit('F4', $details['CHS']);
      $sheet->setCellValueExplicit('B5',  $details['YEAR']);
      $sheet->setCellValueExplicit('D5',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
      $sheet->mergeCells('A6:F6');


      $sheet->setCellValueExplicit('A10', 'Zone Name');
      $sheet->setCellValueExplicit('B10', 'Entry Time');
      $sheet->setCellValueExplicit('C10', 'Entry Location');
      $sheet->setCellValueExplicit('D10', 'Exit Time');
      $sheet->setCellValueExplicit('E10', 'Exit Location');
      $sheet->setCellValueExplicit('F10', 'Fence-In Duration');
      $sheet->setCellValueExplicit('G10', 'Idle Duration');
      $sheet->setCellValueExplicit('H10', 'Driving Duration');
      $sheet->setCellValueExplicit('I10', 'Engine Duration');
      $sheet->setCellValueExplicit('J10', 'Distance');

      $sheet->getStyle("A10:J10")->getFont()->setBold(true);
      $sheet->getStyle("A10:J10")->applyFromArray($styleArray);

      $entered_count = 0;
      $exit_count = 0;
      $data_count = 11; // start after header

      // Query per vehicle
      $data_query = "SELECT 
                        [MessageText],
                        [ZoneName],
                        [GpsTime],
                        [Speed],
                        [Number],[X],[Y]
                     FROM [Tracking].[dbo].[CustomizeZoneAlert] 
                     WHERE [VehicleId] = ? and  [GpsTime] >= ? and [GpsTime] <= ?";
      $data_params = array($veh_id,$st,$et);
      $data = sqlsrv_query($connection_tracking, $data_query, $data_params);

      while ($data && $data_row = sqlsrv_fetch_array($data, SQLSRV_FETCH_ASSOC)) {
         
          $MessageText = $data_row['MessageText'];
          $ZoneName    = $data_row['ZoneName'];
          $GpsTime     = $data_row['GpsTime']->format('Y-m-d H:i:s');
          $Speed       = $data_row['Speed'];
          $Reg         = $data_row['Number'];

          if (strpos($MessageText, 'entered') !== false) {
              $entered_count++;
              $entry_time = $GpsTime;
              $entry_time_object =  $data_row['GpsTime'];

              // Add row
              $sheet->setCellValueExplicit("A{$data_count}", $ZoneName);
              $sheet->setCellValueExplicit("B{$data_count}", $GpsTime);
              $sheet->setCellValueExplicit("C{$data_count}", getGeocodedLocation($data_row['Y'],$data_row['X']));
              $sheet->setCellValueExplicit("D{$data_count}", '-');
              $sheet->setCellValueExplicit("E{$data_count}", '-');
              $sheet->setCellValueExplicit("F{$data_count}", '-');
              $sheet->setCellValueExplicit("G{$data_count}", '-');
              $sheet->setCellValueExplicit("H{$data_count}", '-');
              $sheet->setCellValueExplicit("I{$data_count}", '-');
              $sheet->setCellValueExplicit("J{$data_count}", '-');
            
          

          

          
          } else {
              $exit_count++;
           
              $result = getCompiledDataBwTimestrack($connection_tracking,$entry_time,$GpsTime,$veh_id);

              $sheet->setCellValueExplicit("D{$data_count}", $GpsTime);
              $sheet->setCellValueExplicit("E{$data_count}", getGeocodedLocation($data_row['Y'],$data_row['X']));
              $sheet->setCellValueExplicit("F{$data_count}", seconds2human(getDatetimeDifference($entry_time_object,$data_row['GpsTime'])));
              $sheet->setCellValueExplicit("G{$data_count}", seconds2human($result['idle_dur']));
              $sheet->setCellValueExplicit("H{$data_count}", seconds2human($result['mov_dur']));
              $sheet->setCellValueExplicit("I{$data_count}", seconds2human($result['eng_dur']));
              $sheet->setCellValueExplicit("J{$data_count}", round($result['dis'],2));
              $data_count++;
          }

          $sheet->getStyle("A{$data_count}:J{$data_count}")->applyFromArray($styleArray);
      }
      
      // Summary row
      $sheet->setCellValueExplicit('A7',  'Total Entered');
      $sheet->setCellValueExplicit('C7',  'Total Exited');
      $sheet->mergeCells('A9:F9');

      $sheet->setCellValueExplicit('B7',  $entered_count);
      $sheet->setCellValueExplicit('D7', $exit_count);
    

      // Auto-size columns
      foreach (range('A', 'E') as $column) {
          $sheet->getColumnDimension($column)->setAutoSize(true);
      }
      $sheet->setTitle($Reg);
  }

  // Set first sheet active
  $objPHPExcel->setActiveSheetIndex(0);

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Customized_Geofence.xlsx';

  ob_end_clean();
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header("Content-Disposition: attachment;filename=\"$filename\"");
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}
else if($type =='basic_mileage_SC'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  $mileages = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);

  $dates = getBetweenDates($s[0], $e[0]);

  // $dates=tablecheck($connection_tracking,$dates);
   
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='basic_mileage.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

  $objPHPExcel = new PHPExcel();
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $details = getVehicleDetails_list($connection_crm,$objectids);
  $fuel_prices = get_fuel_prices($connection_crm,$st);
      
  // var_dump($details);
  // die;
  foreach ($obj_arr as $obj)
  {
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;

      // $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
      $fuel_avg=1;
      $fuel_type='';
      if($details[$obj]["PETROL_AVG"] != 0)
      {
        $fuel_avg = $details[$obj]["PETROL_AVG"];
        $fuel_type='petrol';
      }
      else if($details[$obj]["CNG_AVG"]!=0)
      {
        $fuel_avg=$details[$obj]["CNG_AVG"];
        $fuel_type='cng';
      }
      else
      {
        $fuel_avg = $details[$obj]["DIESAL_AVG"];
        $fuel_type='diesel';
      }
      $body = get_daywise_mileage($connection_tracking,$connection_crm,$connection_crm,$vehicle_id ,$st,$et,$dates);
      // var_dump($body);
      // die;
      $distance_total += $distance;
      $distance = round($distance,2);
      $fuel_burn = round(($distance/$fuel_avg),2);
      $fuel_burn_total += $fuel_burn;
      $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
      $fuel_cost_total += $fuelcost;
      // $details = getVehicleDetails($connection_crm,$obj);
      // $body = get_daywise_mileage($connection_tavl,$obj ,$st,$et,"excel",$connection_crm);
  
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details[$obj]['REG']); 
      $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

      // Set vertical alignment to middle for merged cells
      $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Basic Mileage Report");
      // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

      //<--------------------   Heading center -----------------------------------> 
      
      // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details[$obj]['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details[$obj]['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details[$obj]['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details[$obj]['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details[$obj]['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details[$obj]['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details[$obj]['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
      $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Distance');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Total fuel Cost');
      // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->mergeCells('A11:D11');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'Mileage (km)');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'Fuel Cost');
      $objPHPExcel->getActiveSheet()->getStyle("A12:D12")->getFont()->setBold(true);
      // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(20);    
      $objDrawing->setOffsetY(0);
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

      $total_mileage=0;
      $total_cost=0;
      $total_fuel=0;
      for($i=0;$i<count($body);$i++){
        $sum = 13+$i;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  $body[$i][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   $body[$i][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body[$i][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body[$i][3]);  
        $total_mileage+=$body[$i][1]; 
        $total_fuel+=$body[$i][2]; 
        $total_cost+=$body[$i][3]; 
      }
      // $objPHPExcel->getActiveSheet()->getStyle('A1:D12')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $total_fuel);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $total_cost);

      $count+=1;
  }
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Basic Mileage Report.xlsx';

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

else if ($type == 'basic_mileage')
{
       ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);
      error_reporting(E_ALL);
      error_reporting(1);
      ini_set('error_reporting', E_ALL);
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      $mileages = array();
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);

      //yeah change
      $s = explode(" ",$st);               
      $e = explode(" ",$et);

      $dates = getBetweenDates($s[0], $e[0]);
      // var_dump($e);
      // die;
      $dates=tablecheck($connection_tracking,$dates);
     
      $distance_total = 0.0;
      $fuel_burn_total = 0.0;
      $fuel_cost_total = 0.0;
      
      $fuel_prices = get_fuel_prices($connection_crm,$st);
      // require('excel_writer.class.php');
      $fname='basic_mileage.xls';
      $header1 = [ 'Date' => 'string',
                   'Mileage (km)' => 'string',
                   'Fuel Burned' => 'string',
                   'Fuel Cost' => 'string',
                  ];

      $objPHPExcel = new PHPExcel();
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);
      $count=0;
      foreach ($obj_arr as $obj)
      {

        $details = getVehicleDetails($connection_crm,$obj);
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;

        $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
        $fuel_avg=1;
        $fuel_type='';
        if($fuel_avg_array["petrol"] != 0)
        {
          $fuel_avg = $fuel_avg_array["petrol"];
          $fuel_type='petrol';
        }
        else if($fuel_avg_array["cng"]!=0)
        {
          $fuel_avg=$fuel_avg_array["cng"];
          $fuel_type='cng';
        }
        else
        {
          $fuel_avg = $fuel_avg_array["diesel"];
          $fuel_type='diesel';
        }
        $fuel_prices = get_fuel_prices($connection_crm,$st);
        $body = get_daywise_mileage($connection_tracking,$connection_crm,$vehicle_id ,$st,$et,$dates);
        $distance_total += $distance;
        $distance = round($distance,2);
        $fuel_burn = round(($distance/$fuel_avg),2);
        $fuel_burn_total += $fuel_burn;
        $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
        $fuel_cost_total += $fuelcost;
        // $details = getVehicleDetails($connection_crm,$obj);
        // $body = get_daywise_mileage($connection_tavl,$obj ,$st,$et,"excel",$connection_crm);
    
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

        // Set vertical alignment to middle for merged cells
        $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Basic Mileage Report");
        // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));



        $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Distance');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total fuel Burned');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Total fuel Cost');
        // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A11:D11');

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'Mileage (km)');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Fuel Burned');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'Fuel Cost');
        $objPHPExcel->getActiveSheet()->getStyle("A12:D12")->getFont()->setBold(true);
        // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(20);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

        $total_mileage=0;
        $total_cost=0;
        $total_fuel=0;
        for($i=0;$i<count($body);$i++){
          $sum = 13+$i;
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  $body[$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   $body[$i][1]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body[$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body[$i][3]);  
          $total_mileage+=$body[$i][1]; 
          $total_fuel+=$body[$i][2]; 
          $total_cost+=$body[$i][3]; 
        }
        // $objPHPExcel->getActiveSheet()->getStyle('A1:D12')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $total_fuel);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $total_cost);

        $count+=1;
      }
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Basic Mileage Report.xlsx';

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

else if ($type == 'alert')
{
       ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);
      error_reporting(E_ALL);
      error_reporting(1);
      ini_set('error_reporting', E_ALL);
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      $mileages = array();
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);

      $fname='alert.xls';
      $header1 = [ 'Date' => 'string',
                   'Mileage (km)' => 'string',
                   'Fuel Burned' => 'string',
                   'Fuel Cost' => 'string',
                  ];

      $objPHPExcel = new PHPExcel();
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $details=getAlarmAert($connection_tracking , $vehicle_id,$st,$et);
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex(0);
      $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1:D2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Alert Report");
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(20);    
      $objDrawing->setOffsetY(0);
     
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Geofence');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['total_nogo']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Battery');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['total_battery']);
      $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);

      $objPHPExcel->getActiveSheet()->mergeCells('A4:D4');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Reg');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'Phone Number');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Call Place');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Alert Type');
      $objPHPExcel->getActiveSheet()->getStyle("A5:D5")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
      $count=6;
      for($i=0;$i<count($details['detail']);$i++){
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,  $details['detail'][$i]['RegNum']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count,  $details['detail'][$i]['PhoneNumber']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count,  $details['detail'][$i]['Callstatus']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$count,  $details['detail'][$i]['Alert']);
        $count+=1;
      }
    
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Alert_Report.xlsx';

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

else if ($type == 'notification')
{
       ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);
      error_reporting(E_ALL);
      error_reporting(1);
      ini_set('error_reporting', E_ALL);
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      $mileages = array();
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);

      $fname='alert.xls';
      $header1 = [ 'Date' => 'string',
                   'Mileage (km)' => 'string',
                   'Fuel Burned' => 'string',
                   'Fuel Cost' => 'string',
                  ];

      $objPHPExcel = new PHPExcel();
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $details=getNotifications($connection_tracking , $vehicle_id,$st,$et,$connection_crm);
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex(0);
      $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1:D2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Notification Report");
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(20);    
      $objDrawing->setOffsetY(0);
     
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Reg');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  'Notification Title');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3',  'Notification');
      
      $objPHPExcel->getActiveSheet()->getStyle("A3:C3")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
      $count=4;
      for($i=0;$i<count($details['detail']);$i++){
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$count,  $details['detail'][$i]['VehicleRegistration']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$count,  $details['detail'][$i]['NotificationTitle']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$count,  $details['detail'][$i]['NotificationText']);

        $count+=1;
      }
    
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Notification_Report.xlsx';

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


/*
    * Report No 2
*/ 
else if ($type == 'consolidated')
{
    $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      $consolidated = array();
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $distance_grand_total = 0.0;
      $distance_total = 0.0;
      // $fuel_prices = get_fuel_prices($connection_crm,$st);
      $totalvehiclecount=0;
      $count=0;
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      $dates=tablecheck($connection_tracking,$dates);
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);
     
      $vehicle_count=0;

      foreach ($obj_arr as $obj)
      {
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;


        $distance_total = 0.0;
        $max_speeds = array();
        $avg_speeds = array();


        $details = getVehicleDetails($connection_crm,$obj);
        $body = get_consolidated_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
        $objPHPExcel->getActiveSheet()->getStyle('A1:j2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Consolidated Report");
        



        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);






        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));



        $objPHPExcel->getActiveSheet()->mergeCells('A7:J7');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Distance KM');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Max Speed Km/Hr');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Average Speed Km/Hr');
        // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A11:J11');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'First Ignition');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Last Ignition');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'First Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'Last Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Stop Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Movement Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Avg Speed');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I12',  'Max Speed');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J12',  'Distance');
        $objPHPExcel->getActiveSheet()->getStyle("A12:J12")->getFont()->setBold(true);
        // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(16);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(38);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(38);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(18);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(18);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(18);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

        $total_mileage=0;

        if(count($body)>0){

        
          for($i=0;$i<count($body['data']);$i++){
            $sum = 13+$i;
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,  $body['data'][$i][8]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][9]);  
            $total_mileage+=$body['data'][$i][9];

          }

          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $body['max speed']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $body['avg speed']);
        }



        $count+=1;

      }

      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Consolidated Report.xlsx';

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

/*
    * Report No 3
*/ 

else if ($type == 'continuous_driving')
{
    $cont_driv = array();
      $distance_grand_total = 0.0;
      $objectIds = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectIds);
      
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $dur = filter($_POST['sl']);
      $s = explode(" ",$st);               
      $e = explode(" ",$et);
      $dates = getBetweenDates($s[0], $e[0]);
      $vehicle_id = filter($_POST['vehicle_id']);
      $vehicle_id_arr = explode(",", $vehicle_id);
      $dates=tablecheck($connection_tracking,$dates);
      
      $vehiclecount_continousdriving=0;
      $count=0;
      $vehicle_count=0;

      foreach ($obj_arr as $obj)
      {
          
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;

        $distance_total = 0.0;
        $details = getVehicleDetails($connection_crm,$obj);
        $body = get_continous_driving_report($connection_tracking,$obj,$st,$et,$dur,$vehicle_id,$dates);

        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:G1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:G2');

        $objPHPExcel->getActiveSheet()->getStyle('A1:G2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

       
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
        
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Continuous Driving Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);

        // Logo added

        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(18);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();

        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_PNG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
  
        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
  
  
  
  
  
  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));

        $objPHPExcel->getActiveSheet()->mergeCells('A7:G7');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Distance KM');
     
        $objPHPExcel->getActiveSheet()->mergeCells('A9:G9');
        

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  'Start Time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'End Time');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  'Start Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  'End Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10',  'Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G10',  'Distance');
        $objPHPExcel->getActiveSheet()->getStyle("A10:G10")->getFont()->setBold(true);


       


        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
        $total_mileage = 0;
       
        if(count($body['data'])>0){

        

          for($i=0;$i<count($body['data']);$i++){
            $sum = 11+$i;
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
            
            $total_mileage+=$body['data'][$i][6];

          }
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);

     
        $count+=1;

      }

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $filename = 'Continuous Driving Report.xlsx';
  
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

/*
    * Report No 4
*/ 

else if ($type == 'current_fleet')
{
    $objectIds = filter($_POST['vehicle_id']);
    $obj_arr = explode(",", $objectIds);
    $body =  getCurrentFleetReport($connection_tracking,$connection_crm,$obj_arr);
    
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);

    // Heading
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Current Fleet Report");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);



    // Logo added

    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


    $objPHPExcel->getActiveSheet()->mergeCells('A1:K1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:K2');


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Vehicles');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3',  'Total Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Total Moving');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G3',  'Total Stopped');

    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G3")->getFont()->setBold(true);
  

    $objPHPExcel->getActiveSheet()->mergeCells('A4:L4');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Tracker unit report');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'User Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Chassis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G5',  'Model');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Year');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I5',  'Color');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5',  'DOI');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K5',  'Status');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5',  'Location');
    $objPHPExcel->getActiveSheet()->getStyle("A5:L5")->getFont()->setBold(true);
    $total_vehicle=0;
    for($i=0;$i<count($body['data']);$i++){
      $sum = 6+$i;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $body['data'][$i][8]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][11]);    
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   $body['data'][$i][9]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.(string)$sum,   $body['data'][$i][10]);
      $total_vehicle+=1;
    }


  if($moving!=""){
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $moving);
  }
  else{
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  0);
  }

  if($idle!=""){
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $idle);
  }
  else{
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  0);
  }

  if($stop!=""){
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  $stop);
  }
  else{
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  0);
  }


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicle);


    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Current Fleet Report.xlsx';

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

/*
    * Report No 5
*/

else if($type=='trip')
{
    $report = '';
       $objectids = filter($_POST['objectids']);
       $obj_arr = explode(",", $objectids);
       $mileages = array();
       $st = filter($_POST['st']);
       $et = filter($_POST['et']);
       $distance_total = 0.0;
       $driving_total = 0.0;
       $idle_total = 0.0;
       $stop_total = 0.0;
       $fuel_burn_total = 0.0;
       $fuel_cost_total = 0.0;
       $fuel_prices = get_fuel_prices($connection_crm,$st);
       $s = explode(" ",$st);               
       $e = explode(" ",$et);
       $dates = getBetweenDates($s[0], $e[0]);
   
       $dates=tablecheck($connection_tracking,$dates);
       $vehicle_count=0;
       $vehicle_id = filter($_POST['vehicle_id']);
       $vehicle_id_arr = explode(",", $vehicle_id);
       $count=0;
         foreach ($obj_arr as $obj){
           $distance = 0.0;
           $fuel_burn = 0.0;
           $fuel_cost = 0.0;
           $details = getVehicleDetails($connection_crm,$obj);
   
           // var_dump($details);
           // die;
           $vehicle_id = $vehicle_id_arr[$vehicle_count];
           $vehicle_count+=1;
   
   
   
           $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
           $fuel_avg=1;
           $fuel_type='';
           if($fuel_avg_array["petrol"] != 0)
           {
             $fuel_avg = $fuel_avg_array["petrol"];
             $fuel_type='petrol';
           }
           else if($fuel_avg_array["cng"]!=0)
           {
             $fuel_avg=$fuel_avg_array["cng"];
             $fuel_type='cng';
           }
           else
           {
             $fuel_avg = $fuel_avg_array["diesel"];
             $fuel_type='diesel';
           }
           $fuel_prices = get_fuel_prices($connection_crm,$st);
          //  $body = get_trips($connection_tracking,$vehicle_id ,$st,$et,$dates);
            $body = get_tripsAPI($obj ,$st,$et  , $vehicle_id,$dates);
           
           $distance_total += round($body['total distance'],1);
           $idle_total += round($body['total idle'],1);
           $stop_total += round($body['total stop'],1);
           $driving_total += round($body['total driving'],1);
   
   
           $distance = round($distance,2);
           $fuel_burn = round(($distance/$fuel_avg),2);
           $fuel_burn_total += $fuel_burn;
           $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
           $fuel_cost_total += $fuelcost;
   
   
           $objPHPExcel->createSheet();
           $objPHPExcel->setActiveSheetIndex($count);
           $count+=1;
           $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
   
            // Heading
           $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Trip Report");
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
   
   
           // Logo added
   
           $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
           $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
           $gdImage = ImageCreateFromPng('./assets/images/download.png');
           $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
           $objDrawing->setName('Sample image');
           $objDrawing->setDescription('Sample image');
           $objDrawing->setImageResource($gdImage);
           $objDrawing->setHeight(120);
           $objDrawing->setCoordinates('A1');
           $objDrawing->setResizeProportional(true);
           $objDrawing->setOffsetX(18);    
           $objDrawing->setOffsetY(0);
           $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
           $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
           $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
   
   
           $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
           $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
   
           // Total value
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'UserName');
           $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
   
   
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('b7',  $details['FatherName']);
   
           $objPHPExcel->getActiveSheet()->mergeCells('A8:K8');
   
            // Total value
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Distance');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9', 'Driving Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Stop Time');
   
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', round($body['total distance'],1).' km');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  seconds2DHMS(round($body['total driving'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  seconds2DHMS(round($body['total idle'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  seconds2DHMS(round($body['total stop'],0)));
   
            $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');
   
   
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Start Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'End Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Start Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'End Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'Drive Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Stop Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Distance Travelled');
            $objPHPExcel->getActiveSheet()->getStyle("A12:H12")->getFont()->setBold(true);
   
   
   
           //  $total_mileage = 0;
          
           if(count($body['data'])>0){
   
             for($i=0;$i<count($body['data']);$i++){
               $sum = 13+$i;


               if($body['data'][$i][8]=='stop'){
                $celrange= 'A'.(string)$sum.':H'.(string)$sum;
                $activeSheet = $objPHPExcel->getActiveSheet();
                $headerStyle = $activeSheet->getStyle($celrange);
                // $headerStyle->getFont()->setBold(true);
                $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ECA9A9');
               }
               // var_dump($body['data']);
               // die;
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
               
               // $total_mileage+=$body[$i][6];
   
             }
           }
           // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
   
         }
   
   
         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
         $filename = 'Trip Report.xlsx';
   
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
else if($type=='trip1')
{
    $report = '';
       $objectids = filter($_POST['objectids']);
       $obj_arr = explode(",", $objectids);
       $mileages = array();
       $st = filter($_POST['st']);
       $et = filter($_POST['et']);
       $distance_total = 0.0;
       $driving_total = 0.0;
       $idle_total = 0.0;
       $stop_total = 0.0;
       $fuel_burn_total = 0.0;
       $fuel_cost_total = 0.0;
      //  $fuel_prices = get_fuel_prices($connection_crm,$st);
       $s = explode(" ",$st);               
       $e = explode(" ",$et);
       $dates = getBetweenDates($s[0], $e[0]);
   
       $dates=tablecheck($connection_tracking,$dates);
       $vehicle_count=0;
       $vehicle_id = filter($_POST['vehicle_id']);
       $vehicle_id_arr = explode(",", $vehicle_id);
       $count=0;
        //  $fuel_prices = get_fuel_prices($connection_crm,$st);
          $details = getVehicleDetails_list($connection_crm,$objectids);

          // var_dump($details);
          // die;
         foreach ($obj_arr as $obj){
           $distance = 0.0;
           $fuel_burn = 0.0;
           $fuel_cost = 0.0;
        
   
           // var_dump($details);
           // die;
           $vehicle_id = $vehicle_id_arr[$vehicle_count];
           $vehicle_count+=1;
   
   
   
          //  $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
           $fuel_avg=1;
           $fuel_type='';
          //  if($details[$obj]["PETROL_AVG"] != 0)
          //  {
          //    $fuel_avg = $details[$obj]["PETROL_AVG"];
          //    $fuel_type='petrol';
          //  }
          //  else if($details[$obj]["CNG_AVG"]!=0)
          //  {
          //    $fuel_avg=$details[$obj]["CNG_AVG"];
          //    $fuel_type='cng';
          //  }
          //  else
          //  {
          //    $fuel_avg = $details[$obj]["DIESAL_AVG"];
          //    $fuel_type='diesel';
          //  }
          
           $body = get_trips1($connection_tracking,$vehicle_id ,$st,$et,$dates);
           
           $distance_total += round($body['total distance'],1);
           $idle_total += round($body['total idle'],1);
           $stop_total += round($body['total stop'],1);
           $driving_total += round($body['total driving'],1);
   
   
           $distance = round($distance,2);
          //  $fuel_burn = round(($distance/$fuel_avg),2);
          //  $fuel_burn_total += $fuel_burn;
          //  $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
          //  $fuel_cost_total += $fuelcost;
   
   
           $objPHPExcel->createSheet();
           $objPHPExcel->setActiveSheetIndex($count);
           $count+=1;
           $objPHPExcel->getActiveSheet()->setTitle($details[$obj]['REG']); 
   
            // Heading
           $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Trip Report");
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
   
   
           // Logo added
   
           $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
           $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
           $gdImage = ImageCreateFromPng('./assets/images/download.png');
           $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
           $objDrawing->setName('Sample image');
           $objDrawing->setDescription('Sample image');
           $objDrawing->setImageResource($gdImage);
           $objDrawing->setHeight(120);
           $objDrawing->setCoordinates('A1');
           $objDrawing->setResizeProportional(true);
           $objDrawing->setOffsetX(18);    
           $objDrawing->setOffsetY(0);
           $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
           $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
           $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
   
   
           $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
           $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
   
           // Total value
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'UserName');
           $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
   
   
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details[$obj]['REG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details[$obj]['MAKE']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details[$obj]['MODEL']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details[$obj]['COLOR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details[$obj]['ENG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details[$obj]['CHS']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details[$obj]['YEAR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('b7',  $details[$obj]['CN']);
   
           $objPHPExcel->getActiveSheet()->mergeCells('A8:K8');
   
            // Total value
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Distance');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9', 'Driving Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Stop Time');
   
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', round($body['total distance'],1).' km');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  seconds2DHMS(round($body['total driving'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  seconds2DHMS(round($body['total idle'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  seconds2DHMS(round($body['total stop'],0)));
   
            $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');
   
   
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Start Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'End Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Start Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'End Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'Drive Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Stop Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Distance Travelled');
            $objPHPExcel->getActiveSheet()->getStyle("A12:H12")->getFont()->setBold(true);
   
   
   
           //  $total_mileage = 0;
          
           if(count($body['data'])>0){
   
             for($i=0;$i<count($body['data']);$i++){
               $sum = 13+$i;


               if($body['data'][$i][8]=='stop'){
                $celrange= 'A'.(string)$sum.':H'.(string)$sum;
                $activeSheet = $objPHPExcel->getActiveSheet();
                $headerStyle = $activeSheet->getStyle($celrange);
                // $headerStyle->getFont()->setBold(true);
                $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ECA9A9');
               }
               // var_dump($body['data']);
               // die;
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
               
               // $total_mileage+=$body[$i][6];
   
             }
           }
           // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
   
         }
   
   
         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
         $filename = 'Trip Report.xlsx';
   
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
else if($type=='trip2')
{
    $report = '';
       $objectids = filter($_POST['objectids']);
       $obj_arr = explode(",", $objectids);
       $mileages = array();
       $st = filter($_POST['st']);
       $et = filter($_POST['et']);
       $distance_total = 0.0;
       $driving_total = 0.0;
       $idle_total = 0.0;
       $stop_total = 0.0;
       $fuel_burn_total = 0.0;
       $fuel_cost_total = 0.0;
      //  $fuel_prices = get_fuel_prices($connection_crm,$st);
       $s = explode(" ",$st);               
       $e = explode(" ",$et);
       $dates = getBetweenDates($s[0], $e[0]);
   
       $dates=tablecheck($connection_tracking,$dates);
       $vehicle_count=0;
       $vehicle_id = filter($_POST['vehicle_id']);
       $vehicle_id_arr = explode(",", $vehicle_id);
       $count=0;
       $coordinates_list1=[];
       $object_list = [];
       $unique_coords = [];
       $seen = [];
        //  $fuel_prices = get_fuel_prices($connection_crm,$st);
          $details = getVehicleDetails_list($connection_crm,$objectids);  // bulk vehicle details
          $body_list=array();
          // var_dump($details);
          // die;
         foreach ($obj_arr as $obj){
            $vehicle_id = $vehicle_id_arr[$vehicle_count];
            $vehicle_count+=1;
            $body = get_trips2($connection_tracking,$vehicle_id ,$st,$et,$dates);
            $body_list[$vehicle_id]= $body;
            $object_list[$vehicle_id] = $obj;
         }
      

        //  getGeocodedLocation_bulk
        $locations = getGeocodedLocation_bulk($coordinates_list1);
        
        foreach ($body_list as $vehicle_id => $body) {
          $obj =   $object_list[$vehicle_id];
          $distance = 0.0;
          $fuel_burn = 0.0;
          $fuel_cost = 0.0;
       
         
          $distance_total += round($body['total distance'],1);
          $idle_total += round($body['total idle'],1);
          $stop_total += round($body['total stop'],1);
          $driving_total += round($body['total driving'],1);
  
  
          $distance = round($distance,2);
         //  $fuel_burn = round(($distance/$fuel_avg),2);
         //  $fuel_burn_total += $fuel_burn;
         //  $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
         //  $fuel_cost_total += $fuelcost;
  
  
          $objPHPExcel->createSheet();
          $objPHPExcel->setActiveSheetIndex($count);
          $count+=1;
          $objPHPExcel->getActiveSheet()->setTitle($details[$obj]['REG']); 
  
           // Heading
          $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Trip Report");
          $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
          $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
          $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
          $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
          $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
  
  
          // Logo added
  
          $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
          $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
          $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
          $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
          $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
          $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
          $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
          $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
          $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
          $gdImage = ImageCreateFromPng('./assets/images/download.png');
          $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
          $objDrawing->setName('Sample image');
          $objDrawing->setDescription('Sample image');
          $objDrawing->setImageResource($gdImage);
          $objDrawing->setHeight(120);
          $objDrawing->setCoordinates('A1');
          $objDrawing->setResizeProportional(true);
          $objDrawing->setOffsetX(18);    
          $objDrawing->setOffsetY(0);
          $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
          $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
          $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
  
          $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
          $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
  
          // Total value
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'UserName');
          $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
          $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
  
  
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details[$obj]['REG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details[$obj]['MAKE']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details[$obj]['MODEL']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details[$obj]['COLOR']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details[$obj]['ENG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details[$obj]['CHS']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details[$obj]['YEAR']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('b7',  $details[$obj]['CN']);
  
          $objPHPExcel->getActiveSheet()->mergeCells('A8:K8');
  
           // Total value
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Distance');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9', 'Driving Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Idle Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Stop Time');
  
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', round($body['total distance'],1).' km');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  seconds2DHMS(round($body['total driving'],0)));
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  seconds2DHMS(round($body['total idle'],0)));
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  seconds2DHMS(round($body['total stop'],0)));
  
           $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');
  
  
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Start Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'End Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Start Location');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'End Location');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'Drive Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Idle Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Stop Time');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Distance Travelled');
           $objPHPExcel->getActiveSheet()->getStyle("A12:H12")->getFont()->setBold(true);
  
  
  
           $total_mileage = 0;
         
          if(count($body['data'])>0){
  
            for($i=0;$i<count($body['data']);$i++){
              $sum = 13+$i;


              if($body['data'][$i][8]=='stop'){
               $celrange= 'A'.(string)$sum.':H'.(string)$sum;
               $activeSheet = $objPHPExcel->getActiveSheet();
               $headerStyle = $activeSheet->getStyle($celrange);
               // $headerStyle->getFont()->setBold(true);
               $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ECA9A9');
              }
              // var_dump($body['data']);
              // die;
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);

              $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $locations[$body['data'][$i][9]]);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $locations[$body['data'][$i][10]]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
              
              // $total_mileage+=$body[$i][6];
  
            }
          }

         
        }
         
       
   
         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
         $filename = 'Trip Report.xlsx';
   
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
else if($type=='trip_indus')
{
    $report = '';
       $objectids = filter($_POST['objectids']);
       $obj_arr = explode(",", $objectids);
       $mileages = array();
       $st = filter($_POST['st']);
       $et = filter($_POST['et']);
       $distance_total = 0.0;
       $driving_total = 0.0;
       $idle_total = 0.0;
       $stop_total = 0.0;
       $fuel_burn_total = 0.0;
       $fuel_cost_total = 0.0;
       $fuel_prices = get_fuel_prices($connection_crm,$st);
       $s = explode(" ",$st);               
       $e = explode(" ",$et);
       $dates = getBetweenDates($s[0], $e[0]);
   
       $dates=tablecheck($connection_tracking,$dates);
       $vehicle_count=0;
       $vehicle_id = filter($_POST['vehicle_id']);
       $vehicle_id_arr = explode(",", $vehicle_id);
       $count=0;

       $objPHPExcel->createSheet();
       //  $objPHPExcel->setActiveSheetIndex($count);
       //  $count+=1;
       //  $objPHPExcel->getActiveSheet()->setTitle($details[$obj]['REG']); 

         // Heading
        $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Trip Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);



        // Logo added

        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
        $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
         // Total value
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Distance');
         $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Driving Time');
         $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Total Idle Time');
         $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Total Stop Time');
         $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setBold(true);

        

        //  $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');

         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Dealership');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Chassis');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Tracking Number');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Start Time');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'End Time');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Start Location');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('G6',  'End Location');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  'Drive Time');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('I6',  'Idle Time');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  'Stop Time');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('K6',  'Distance Travelled');
         $objPHPExcel->getActiveSheet()->getStyle("A6:K6")->getFont()->setBold(true);

         $activeSheet = $objPHPExcel->getActiveSheet();
        $headerStyle = $activeSheet->getStyle("A6:K6");
        // $headerStyle->getFont()->setBold(true);
        $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('8BC5EC');

         $sum = 7;



         foreach ($obj_arr as $obj){
           $distance = 0.0;
           $fuel_burn = 0.0;
           $fuel_cost = 0.0;
           $details = getVehicleDetails($connection_crm,$obj);
   
           // var_dump($details);
           // die;
           $vehicle_id = $vehicle_id_arr[$vehicle_count];
           $vehicle_count+=1;
   
   
   
           $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
           $fuel_avg=1;
           $fuel_type='';
           if($fuel_avg_array["petrol"] != 0)
           {
             $fuel_avg = $fuel_avg_array["petrol"];
             $fuel_type='petrol';
           }
           else if($fuel_avg_array["cng"]!=0)
           {
             $fuel_avg=$fuel_avg_array["cng"];
             $fuel_type='cng';
           }
           else
           {
             $fuel_avg = $fuel_avg_array["diesel"];
             $fuel_type='diesel';
           }
           $fuel_prices = get_fuel_prices($connection_crm,$st);
           $body = get_trips_indus($connection_tracking,$vehicle_id ,$st,$et,$dates);
          
           
           $distance_total += round($body['total distance'],1);
           $idle_total += round($body['total idle'],1);
           $stop_total += round($body['total stop'],1);
           $driving_total += round($body['total driving'],1);
   
   
          //  $distance = round($distance,2);
          //  $fuel_burn = round(($distance/$fuel_avg),2);
          //  $fuel_burn_total += $fuel_burn;
          //  $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
          //  $fuel_cost_total += $fuelcost;
   
           $dealership = get_dealership($connection_crm,$vehicle_id);
          
           //  $total_mileage = 0;
          
        
   
            for($i=0;$i<count($body['data']);$i++){
              


              if($body['data'][$i][8]=='stop'){
                $celrange= 'A'.(string)$sum.':K'.(string)$sum;
                $activeSheet = $objPHPExcel->getActiveSheet();
                $headerStyle = $activeSheet->getStyle($celrange);
                // $headerStyle->getFont()->setBold(true);
                $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ECA9A9');
              }


              $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $dealership);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum, $details['CHS']);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum, $details['REG']);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum, $body['data'][$i][0]);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,  $body['data'][$i][1]);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][2]);
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][3]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][4]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $body['data'][$i][5]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][6]);  
              $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   $body['data'][$i][7]);  
              
              // $total_mileage+=$body[$i][6];
              $sum+=1;
            }
          

         
           // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
   
         }

         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', round($distance_total,1).' km');
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  seconds2DHMS(round($driving_total,0)));
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  seconds2DHMS(round($idle_total,0)));
         $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  seconds2DHMS(round($stop_total,0)));
   
   
         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
         $filename = 'Trip Report.xlsx';
   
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

else if($type=='calibrateFuelReading')
{
    $report = '';
       $objectids = filter($_POST['objectids']);
       $obj_arr = explode(",", $objectids);
       $mileages = array();
       $st = filter($_POST['st']);
       $et = filter($_POST['et']);
       $distance_total = 0.0;
       $driving_total = 0.0;
       $idle_total = 0.0;
       $stop_total = 0.0;
       $fuel_burn_total = 0.0;
       $fuel_cost_total = 0.0;
       $fuel_prices = get_fuel_prices($connection_crm,$st);
       $s = explode(" ",$st);               
       $e = explode(" ",$et);
       $dates = getBetweenDates($s[0], $e[0]);
   
       $dates=tablecheck($connection_tracking,$dates);
       $vehicle_count=0;
       $vehicle_id = filter($_POST['vehicle_id']);
       $vehicle_id_arr = explode(",", $vehicle_id);
       $count=0;
         foreach ($obj_arr as $obj){
           $distance = 0.0;
           $fuel_burn = 0.0;
           $fuel_cost = 0.0;
           $details = getVehicleDetails($connection_crm,$obj);
   
           // var_dump($details);
           // die;
           $vehicle_id = $vehicle_id_arr[$vehicle_count];
           $vehicle_count+=1;
   
   
   
           $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
           $fuel_avg=1;
           $fuel_type='';
           if($fuel_avg_array["petrol"] != 0)
           {
             $fuel_avg = $fuel_avg_array["petrol"];
             $fuel_type='petrol';
           }
           else if($fuel_avg_array["cng"]!=0)
           {
             $fuel_avg=$fuel_avg_array["cng"];
             $fuel_type='cng';
           }
           else
           {
             $fuel_avg = $fuel_avg_array["diesel"];
             $fuel_type='diesel';
           }
           $fuel_prices = get_fuel_prices($connection_crm,$st);
           $calibrationData = get_vehicle_sensor($connection_crm,$vehicle_id);
           $body = get_calibrateFuelReading($connection_tracking,$vehicle_id ,$st,$et,$dates,$calibrationData);
           
           $distance_total += round($body['total distance'],1);
           $idle_total += round($body['total idle'],1);
           $stop_total += round($body['total stop'],1);
           $driving_total += round($body['total driving'],1);
   
   
           $distance = round($distance,2);
           $fuel_burn = round(($distance/$fuel_avg),2);
           $fuel_burn_total += $fuel_burn;
           $fuelcost = ceil($fuel_burn * $fuel_prices[$fuel_type]);  
           $fuel_cost_total += $fuelcost;
   
   
           $objPHPExcel->createSheet();
           $objPHPExcel->setActiveSheetIndex($count);
           $count+=1;
           $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
   
            // Heading
           $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Trip Report with Fuel");
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
           $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
           $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
   
   
   
           // Logo added
   
           $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
           $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
           $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
           $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
           $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
           $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(22);
           $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(22);
           $gdImage = ImageCreateFromPng('./assets/images/download.png');
           $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
           $objDrawing->setName('Sample image');
           $objDrawing->setDescription('Sample image');
           $objDrawing->setImageResource($gdImage);
           $objDrawing->setHeight(120);
           $objDrawing->setCoordinates('A1');
           $objDrawing->setResizeProportional(true);
           $objDrawing->setOffsetX(18);    
           $objDrawing->setOffsetY(0);
           $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
           $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
           $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
   
   
           $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
           $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');


   
           // Total value
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'UserName');
           $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
           $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
   
   
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
           $objPHPExcel->getActiveSheet()->setCellValueExplicit('b7',  $details['CN']);
   
           $objPHPExcel->getActiveSheet()->mergeCells('A8:K8');
   
            // Total value
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Distance');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9', 'Driving Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Stop Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  'Fuel Consumed');
            $objPHPExcel->getActiveSheet()->getStyle("E9")->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  'Fuel Filling');
            $objPHPExcel->getActiveSheet()->getStyle("E10")->getFont()->setBold(true);

            
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', round($body['total distance'],1).' km');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  seconds2DHMS(round($body['total driving'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  seconds2DHMS(round($body['total idle'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  seconds2DHMS(round($body['total stop'],0)));
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F9', round($body['total fuel consumed'],2).' ltr');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10', round($body['total fuel filling'],2).' ltr');
   
            $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');
   
   
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Start Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'End Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Start Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'End Location');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'Drive Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Idle Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Stop Time');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Distance Travelled');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I12',  'Fuel Consumed');
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('J12',  'Fuel Filling');
            $objPHPExcel->getActiveSheet()->getStyle("A12:J12")->getFont()->setBold(true);


            $styleArray = array(
              'borders' => array(
                  'outline' => array(
                      'style' => PHPExcel_Style_Border::BORDER_THIN,
                  ),
              ),
          );
        
        
        
          $objPHPExcel->getActiveSheet()->getStyle("A12:J12")->applyFromArray($styleArray);
   
   
   
           //  $total_mileage = 0;
          
           if(count($body['data'])>0){
   
             for($i=0;$i<count($body['data']);$i++){
               $sum = 13+$i;


               if($body['data'][$i][10]=='stop'){
                $celrange= 'A'.(string)$sum.':J'.(string)$sum;
                $activeSheet = $objPHPExcel->getActiveSheet();
                $headerStyle = $activeSheet->getStyle($celrange);
                // $headerStyle->getFont()->setBold(true);
                $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('ECA9A9');
               }
               // var_dump($body['data']);
               // die;
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $body['data'][$i][8]);  
               $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][9]);  
               
               // $total_mileage+=$body[$i][6];
   
             }
           }
           // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
   
         }
   
        //  $objPHPExcel->removeSheetByIndex(1)
         $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
         $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
         $filename = 'Trip Report with Fuel.xlsx';
   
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

/*
    * Report No 6
*/ 

// else if ($type == 'events')
// {
//     $objectids = filter($_POST['objectids']);
//     $obj_arr = explode(",", $objectids);
//     $events = array();
//     $st = filter($_POST['st']);
//     $et = filter($_POST['et']);
//     $battery_total = 0;
//     $ignition_total = 0;
//     $overspeed_total = 0;
//     $vehiclecount_eventreport=0;
//     $count=0;
//     $battery = 0;
//     $ignition = 0;
//     $overspeed = 0;
//     foreach ($obj_arr as $obj) {
//       $details = getVehicleDetails($connection_crm,$obj);

//       $objPHPExcel->createSheet();
//       $objPHPExcel->setActiveSheetIndex($count);
//       $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

//       // Heading
//       $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Events Report");
//       $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
//       $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
//       $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);



//       // Logo added

//       $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(18);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(18);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(18);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(18);
//       $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
//       $gdImage = ImageCreateFromPng('./assets/images/download.png');
//       $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
//       $objDrawing->setName('Sample image');
//       $objDrawing->setDescription('Sample image');
//       $objDrawing->setImageResource($gdImage);
//       $objDrawing->setHeight(120);
//       $objDrawing->setCoordinates('A1');
//       $objDrawing->setResizeProportional(true);
//       $objDrawing->setOffsetX(18);    
//       $objDrawing->setOffsetY(0);
//       $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
//       $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
//       $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


//       $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
//       $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');

//       // Total value
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
//       $objPHPExcel->getActiveSheet()->getStyle("A3:A9")->getFont()->setBold(true);
//       $objPHPExcel->getActiveSheet()->getStyle("C3:C9")->getFont()->setBold(true);
//       $objPHPExcel->getActiveSheet()->getStyle("E3:E9")->getFont()->setBold(true);





//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
//       $objPHPExcel->getActiveSheet()->mergeCells('A7:G7');


//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Battery');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Ignition');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Over Speed');

//       $objPHPExcel->getActiveSheet()->mergeCells('A9:G9');


//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Date');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10', 'Alert Name');
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Location Name');
//       $objPHPExcel->getActiveSheet()->getStyle("A10:G10")->getFont()->setBold(true);
//       $body = getEventsReport($connection_tracking,$obj,$st,$et);

//       for($i=0;$i<count($body['data']);$i++){
//         $sum = 11+$i;
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
//         $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
//         // $total_mileage+=$body[$i][6];
//       }



//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $battery);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $ignition);
//       $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  $overspeed);



//       $count+=1;


//     }

//     // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicle);


//     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
//     $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
//     $filename = 'Events Report.xlsx';

//     // Clear any previously buffered output
//     ob_end_clean();

//     // Set headers for file download
//     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
//     header('Content-Disposition: attachment;filename="'. $filename .'"');
//     header('Cache-Control: max-age=0');

//     // Save the Excel file directly to the browser
//     $objWriter->save('php://output');
//     // Terminate the script to prevent any additional output
//     exit;   
// }


else if ($type == 'events')
{
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $events = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $battery_total = 0;
    $ignition_total = 0;
    $overspeed_total = 0;
    $vehiclecount_eventreport=0;
    $count=0;
    $battery = 0;
    $ignition = 0;
    $overspeed = 0;
    $obj_arr = explode(",", $objectids);
    $body = getEventsReportBulk($connection_tracking,$obj_arr,$st,$et);
  
    foreach ($obj_arr as $obj) {
      $details = getVehicleDetails($connection_crm,$obj);

      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

      // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Events Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);



      // Logo added

      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');

      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("E3:E9")->getFont()->setBold(true);





      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      $objPHPExcel->getActiveSheet()->mergeCells('A7:G7');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Battery');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Ignition');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Over Speed');

      $objPHPExcel->getActiveSheet()->mergeCells('A9:G9');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10', 'Alert Name');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Location Name');
      $objPHPExcel->getActiveSheet()->getStyle("A10:G10")->getFont()->setBold(true);
      // $body = getEventsReport($connection_tracking,$obj,$st,$et);
      if (empty($body[$obj]['data'])) {
        continue; // skip this vehicle if no data
    }
      for($i=0;$i<count($body[$obj]['data']);$i++){
        $sum = 11+$i;
        $data = $body[$obj]['data'][$i];
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $data['date']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $data['Name']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $data['location']);
        // $total_mileage+=$body[$i][6];
      }

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8', $body[$obj]['battery']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $body[$obj]['ignition']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  $overspeed);


      $count+=1;


    }

    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicle);


    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Events Report.xlsx';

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
/*
    * Report No 7
*/ 

else if ($type == 'fleet_summary')
{
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $total_vehicles=0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $dates=tablecheck($connection_tracking,$dates);
    $count=0;

  


      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle('fleet Summary Report'); 

      // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Fleet Summary Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(25);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
      $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');


      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3', 'Total Vehicles');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Engine On');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4', 'Total Engine Off');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4', 'Total Driving');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5', 'Total Idle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5', 'Total Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6', 'Total Fuel Cost');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6', 'Total Distance (kms)');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7', 'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A7")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C7")->getFont()->setBold(true);
      $sum=9;
      foreach ($obj_arr as $obj) 
      {
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        $car_records = getFleetSummaryReport($connection_tracking,$st,$et,$obj,$vehicle_id,$dates);
        $sum+=1;
        $report=$car_records['data'];
        $grand_total_fuelburned+=$car_records['total_fuelburned'];
        $grand_total_fuelcost+=$car_records['total_fuelcost'];
        $grand_total_engine_running_time+=$car_records['total_engine_runtime'];
        $grand_total_engine_idle_time+=$car_records['total_engine_idletime'];
        $grand_total_engine_stop_time+=$car_records['total_engine_stoptime'];
        $grand_total_distance+=$car_records['total_mileage'];

        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $car_records["data"][0][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $car_records["data"][0][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $car_records["data"][0][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $car_records["data"][0][3]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $car_records["data"][0][4]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $car_records["data"][0][5]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $car_records["data"][0][6]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $car_records["data"][0][7]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $car_records["data"][0][8]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $car_records["data"][0][9]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   $car_records["data"][0][10]);

      }
    


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', count($obj_arr) );
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3', seconds2DHMS($grand_total_engine_running_time + $grand_total_engine_idle_time));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', seconds2DHMS($grand_total_engine_stop_time));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4', seconds2DHMS($grand_total_engine_running_time));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', seconds2DHMS($grand_total_engine_idle_time));
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $grand_total_fuelburned);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $grand_total_fuelcost);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  $grand_total_distance);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B7', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      $objPHPExcel->getActiveSheet()->mergeCells('A8:G8');

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Vehicle #');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', 'Active Days');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  'Engine On Duration');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  'Engine Off Duration');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  'Driving Duration');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F9',  'Engine Idle Duration');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G9',  'Max. Speed');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H9',  'Total Stops');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I9',  'Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J9',  'Fuel Cost');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('K9',  'Distance (Kms)');
      $objPHPExcel->getActiveSheet()->getStyle("A9:K9")->getFont()->setBold(true);


      $count+=1;
    
      

      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Fleet Summary Report.xlsx';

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

/*
    ! Report No 8
*/ 

else if ($type == 'geofence')
{

  $grand_total_distance = 0;
  $grand_total_driving = 0;
  $grand_total_idle = 0;
  $grand_total_os = 0;
  $grand_total_eng = 0;
  $grand_total_fence = 0;
  $fence_rows =array();

  $objectIds = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectIds);

  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $vehiclecount_geofence=0;
  $count=0;
  
  foreach ($obj_arr as $obj) {
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $total_distance = 0;
      $total_driving = 0;
      $total_idle = 0;
      $total_os = 0;
      $total_eng = 0;
      $total_fence = 0;
      $details = getVehicleDetails($connection_crm,$obj);
      $vehiclecount_geofence++;
      $body = getGeofenceReport($connection_tracking,$obj,$st,$et);
      $grand_total_distance += $total_distance;
      $grand_total_driving += $total_driving;
      $grand_total_idle += $total_idle;
      $grand_total_os += $total_os;
      $grand_total_eng += $total_eng;
      $grand_total_fence += $total_fence;

      if (sizeof($details) == 0)
        continue;
        
        // var_dump($body);
        // die;
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:K1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:K2');

        $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

       
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
        
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Geo Fence Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);

        // Logo added

        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("E3:E10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("A10:K10")->getFont()->setBold(true);
  
  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
        $objPHPExcel->getActiveSheet()->mergeCells('A6:F6');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'Distance');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C7',  'Driving');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E7',  'Stop Idle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Fence Overspeed');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Fence');
        // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A9:F9');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B7',  round($total_distance,2));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D7',  seconds2DHMS($total_driving));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7',  seconds2DHMS($total_idle));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  seconds2DHMS($total_os));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8',  seconds2DHMS($total_eng));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  seconds2DHMS($total_fence));


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Entry Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  'Exit Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Entry Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  'Exit Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  'Geo Fence');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10',  'Distance');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G10',  'Engine Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H10',  'Driving Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I10',  'Stop Idle Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J10',  'Fence Duration');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K10',  'Fence Over Speed Duration');

        $sum1 = 0;
        for($i=0;$i<count($body['data']);$i++){
          $sum = 11+$i;
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum, $body['data'][$i][5]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,  $body['data'][$i][6]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $body['data'][$i][8]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][9]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum, $body['data'][$i][10]);
          $sum1 = $sum;

         // $total_mileage+=$body[$i][6];
        }


        $sum1 +=2;
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum1.':B'.(string)$sum1)->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum1, 'Geo fence');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum1,  'Count');
        $sum1 +=1;
       
        foreach($body['fence_key'] as $x => $val) {
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum1, $x);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum1,  $val);
          $sum1 +=1;
        }



        

        

        
   
    $count+=1;

  }


    
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Geo Fence Report.xlsx';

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



else if ($type == 'geofencedetail')
{

  $grand_total_distance = 0;
  $grand_total_driving = 0;
  $grand_total_idle = 0;
  $grand_total_os = 0;
  $grand_total_eng = 0;
  $grand_total_fence = 0;
  $fence_rows =array();

  $objectIds = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectIds);

  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $vehiclecount_geofence=0;
  
   
  $count=0;
  
  foreach ($obj_arr as $obj) {
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $total_distance = 0;
      $total_driving = 0;
      $total_idle = 0;
      $total_os = 0;
      $total_eng = 0;
      $total_fence = 0;
      $details = getVehicleDetails($connection_crm,$obj);
      $vehiclecount_geofence++;
      $body = getGeofenceReportsummary($connection_tracking,$obj,$st,$et);
        
      $grand_total_distance += $total_distance;
      $grand_total_driving += $total_driving;
      $grand_total_idle += $total_idle;
      $grand_total_os += $total_os;
      $grand_total_eng += $total_eng;
      $grand_total_fence += $total_fence;

   
        // continue;
        
        // var_dump($body);
        // die;
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:K1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:K2');

        $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

       
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
        
        
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Geo Fence Detail Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);

        // Logo added

        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(40);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("E3:E10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("A10:K10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("A9:E9")->getFont()->setBold(true);
  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
        $objPHPExcel->getActiveSheet()->mergeCells('A6:F6');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'Transitions');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  'Transitions');
       
        $objPHPExcel->getActiveSheet()->mergeCells('A8:F8');
       


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  'Fence Name');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  'Transitions');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  'Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  'Speed');
        $sum1 = 0;
        for($i=0;$i<count($body['data']);$i++){
          $sum = 10+$i;
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
          $sum1 = $sum;

         // $total_mileage+=$body[$i][6];
        }
      $count+=1;
    } 
  


    
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Geo Fence Detail Report.xlsx';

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

/*
    * Report No 9
*/ 

else if ($type == 'idling'){
  $objectIds = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectIds);
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);


  $grand_total_idle = 0;
  $grand_total_sev_low = 0;
  $grand_total_sev_med = 0;
  $grand_total_sev_high = 0;
  $vehiclecount_idle=0;
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $dates=tablecheck($connection_tracking,$dates);
  $count=0;

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    $total_idle = 0;
    $total_sev_low = 0;
    $total_sev_med = 0;
    $total_sev_high = 0;
    $body = getIdlingReport($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);

    
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

    // Heading
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Idling Report");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

    // Logo added

    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(50);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


    $objPHPExcel->getActiveSheet()->mergeCells('A1:E1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:E2');

    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
    $objPHPExcel->getActiveSheet()->getStyle("A3:A9")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C9")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E3:E9")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
    $objPHPExcel->getActiveSheet()->mergeCells('A7:E7');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8', 'Total Major Severity');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Total Medium Severity');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total Low Severity');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  'Total Low Severity');

    $objPHPExcel->getActiveSheet()->mergeCells('A10:E10');

    $vehiclecount_idle++;
    $grand_total_idle += $total_idle;
    $grand_total_sev_high += $total_sev_high;
    $grand_total_sev_med += $total_sev_med;
    $grand_total_sev_low += $total_sev_low;
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8', $vehiclecount_idle);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $grand_total_sev_high);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', $grand_total_sev_med);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  $grand_total_sev_low);


    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A11', 'Start Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B11', 'End Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C11', 'Location');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D11', 'Idling Duration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E11', 'Severity');
    $objPHPExcel->getActiveSheet()->getStyle("A11:E11")->getFont()->setBold(true);


    for($i=0;$i<count($body['data']);$i++){
      $sum = 12+$i;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
      // $total_mileage+=$body[$i][6];
    }
    $count+=1;

  }  
    
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Idling Report.xlsx';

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

/*
    * Report No 10
*/ 

else if ($type == 'journey')
{
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  //grand total of all cars
  $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
  $granddistance=0; $grandignition=0; $grandoverspeed=0; 
  $granddriving=0; $grandidle=0;
  $count=0;
  
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  
  $dates = getBetweenDates($s[0], $e[0]);
  $dates=tablecheck($connection_tracking,$dates);
  foreach ($obj_arr as $obj) 
  {
    // $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $details = getVehicleDetails($connection_crm,$obj);
    $cr = get_journey_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);;
    $Totalrunning=$cr['gt_eng_running'];
    $fuelburned=$cr['gt_fuelburn'];
    $fuelcost=$cr['gt_fuelcost'];
    $distance=$cr['gt_distance'];
    $ignition=$cr['gt_ignition'];
    $overspeed=$cr['gt_overspeed'];
    $driving=$cr['gt_driving'];
    $idle=$cr['gt_idle'];

   
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Journey Report");
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
    
    // Logo added

    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(93);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);


    // detail vehicle

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');

    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A6")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C6")->getFont()->setBold(true);
    // $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
    // $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);






    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));

    $objPHPExcel->getActiveSheet()->mergeCells('A7:J7');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Engine Running');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Total Fuel Burned');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Total Fuel Cost');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G8',  'Total Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total Ignition');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  'Total Overspeed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  'Total Driving');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G9',  'Total Idle');
    $objPHPExcel->getActiveSheet()->getStyle("A8")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C8")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E8")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G8")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A9")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C9")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E9")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G9")->getFont()->setBold(true);
   

    $objPHPExcel->getActiveSheet()->mergeCells('A10:J10');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A11',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B11', 'Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C11',  'Max Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D11',  'Avg. Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E11',  'Overspeed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F11',  'Idle Duration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G11',  'Driving Duration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H11',  'Engine Running duration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I11',  'Fuel Burned');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J11',  'Fuel Cost');
    $objPHPExcel->getActiveSheet()->getStyle("A11:J11")->getFont()->setBold(true);

    // width 

    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('j')->setWidth(20);


    $total_vehicle=0;

   

  
    for($i=0;$i<count($cr['data']);$i++){
      $sum = 12+$i;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $cr['data'][$i][0]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $cr['data'][$i][1]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $cr['data'][$i][2]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $cr['data'][$i][3]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $cr['data'][$i][4]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $cr['data'][$i][5]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $cr['data'][$i][6]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $cr['data'][$i][7]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   $cr['data'][$i][8]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $cr['data'][$i][9]);  
      $total_vehicle+=1;
      
      // $total_mileage+=$body[$i][6];

    }


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8', seconds2DHMS($Totalrunning));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $fuelburned);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  $fuelcost);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H8',  $distance);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $ignition);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  $overspeed);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F9',  seconds2DHMS($driving));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H9',  seconds2DHMS($idle));

    $count+=1;
  }

  // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicle);


  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Journey Report.xlsx';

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

else if ($type == 'United_super_crops')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
  $dates=tablecheck($connection_tracking,$dates);
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='United_super_crops.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
 

  
  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



 
  

  foreach ($obj_arr as $obj)
  {

    $details = getVehicleDetails($connection_crm,$obj);

    
    // var_dump($details);
    // die;
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg($connection_crm,$obj);
    $fuel_avg=1;
    $fuel_type='';
    if($fuel_avg_array["petrol"] != 0)
    {
      $fuel_avg = $fuel_avg_array["petrol"];
      $fuel_type='petrol';
    }
    else if($fuel_avg_array["cng"]!=0)
    {
      $fuel_avg=$fuel_avg_array["cng"];
      $fuel_type='cng';
    }
    else
    {
      $fuel_avg = $fuel_avg_array["diesel"];
      $fuel_type='diesel';
    }
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    $body = getCustomReport_Excel($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  'REG #');
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',  $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2',  'Engine #');
    $objPHPExcel->getActiveSheet()->getStyle("C2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D2',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E2',  'Make & Model');
    $objPHPExcel->getActiveSheet()->getStyle("E2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F2',  $details['MAKE']." & ".$details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G2',  'DOI');
    $objPHPExcel->getActiveSheet()->getStyle("G2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H2',  $details['DOI']->format("d-m-Y"));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'User Name');
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $details['FatherName']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Day');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Last Igniton of (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:F5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    if ($body == null)
    {
      
    }
    else
    {
      foreach($body as $t => $t_val) {
        if ($t_val['f_ign'] == '')
        {
          $f_ign = '';
        }
        else {
          $f_ign = $t_val['f_ign']->format('h:i A');
        }
        if ($t_val['l_ign'] == '')
        {
          $l_ign = '';
        }
        else {
          $l_ign = $t_val['l_ign']->format('h:i A');
        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $t_val['date']->format('j'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $t_val['date']->format('l'));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count,  $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  join(", ",$t_val['area']));
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);






      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'Track_Master_United_super_crops_Report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}


/*
    * Report No 11
*/ 

else if ($type == 'mileage')
{
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);

    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $count=0;
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $FLEET_IDS = [1505, 1447, 786, 788, 622];

    if (!in_array($_SESSION['FleetId'], $FLEET_IDS)){
      $dates=tablecheck($connection_tracking,$dates);
    } 
    // echo json_encode($dates);
    // die;
    foreach ($obj_arr as $obj) 
    {
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      // $body = get_mileage_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      $body = get_mileage_report_API($obj,$st,$et,$vehicle_id,$dates);
      // $car_records = 


      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
      $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
      
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Mileage Report");
      



      //<--------------------   Heading center -----------------------------------> 
      
      // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);






      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));



      $objPHPExcel->getActiveSheet()->mergeCells('A7:H7');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Distance');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Total fuel Cost');
      // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->mergeCells('A11:H11');

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'Start Ignition');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Start Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'End Ignition');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E12',  'End Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F12',  'Mileage (km)');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G12',  'Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H12',  'Fuel Cost');
      $objPHPExcel->getActiveSheet()->getStyle("A12:H12")->getFont()->setBold(true);
      // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(17);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(13);
      $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(13);


      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      // var_dump($body['data']);
      // die;


      for ($i = 0; $i < count($body['daily_report']); $i++) {

          $sum = 13 + $i;
          $row = $body['daily_report'][$i];

          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$sum, $row['date'] ?? '');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$sum, $row['start_ignition'] ?? '');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$sum, $row['start_location'] ?? '');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$sum, $row['end_ignition'] ?? '');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$sum, $row['end_location'] ?? '');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$sum, (float)($row['mileage'] ?? 0));
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$sum, (float)($row['fuel_burned'] ?? 0));
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$sum, round((float)($row['fuel_cost'] ?? 0), 2));
      }

      // $objPHPExcel->getActiveSheet()->getStyle('A1:D12')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $body['total_mileage']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', $body['total_fuel_burned']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10', $body['total_fuel_cost']);

      $count+=1;
  
    }      

      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Mileage Report.xlsx';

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

/*
    * Report No 12
*/ 



else if ($type == 'driverscored_report')
{
    
    // echo 'abc';
    // die;

    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "DriverScored Report");
    
    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);

  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Vehicles');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Total Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G3',  'Total Harsh Braking');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Total Excessive Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Total Over Speeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Total SeatBelt Violation');
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E4")->getFont()->setBold(true);
  
    $objPHPExcel->getActiveSheet()->mergeCells('A5:J5');
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Company');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Chassis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Model');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G6',  'Year');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  'Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I6',  'Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  'Harsh Braking');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K6',  'Excessive Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6',  'Over Speeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6',  'SeatBelt Violation');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6',  'Total Score');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('O6',  'Total Grade');
    $objPHPExcel->getActiveSheet()->getStyle("A6:O6")->getFont()->setBold(true);
  
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);


    $sum=7;
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_excessiveIdling=0.0;
    $grand_total_HarshAcceleration=0.0;
    $grand_total_Harshbrake=0.0;
    $grand_total_OverSpeeding=0.0;
    $grand_total_seatbelt=0.0;
    



    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) 
    {

      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $speedlimit = 0;
      if($_SESSION['FleetId'] == '780' ){
        $speedlimit = 50;
      }
      else if($_SESSION['FleetId'] == '700' ){
        $speedlimit = 75;
      }
      $vehicle_count+=1;
      $car_records = driverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates,$speedlimit);
     
      // $car_records = get_mileage_summary_report($connection_tavl,$connection_crm,$obj,$st,$et,$format);
      // $report=$car_records['data'];
      
      
      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  (string)$details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   (string)$details['CN']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,  (string)$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,  (string)$details['CHS']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   (string)$details['MAKE']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   (string)$details['MODEL']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   (string)$details['YEAR']); 
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   (string)$car_records['total_distance']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   (string)$car_records['harsh_acc']);   
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   (string)$car_records['harsh_brake']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   (string)$car_records['excess_idling']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.(string)$sum,   (string)$car_records['overspeedcount']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.(string)$sum,   (string)$car_records['seat_belt']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.(string)$sum,   (string)$car_records['score']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('O'.(string)$sum,   (string)$car_records['grade']);



      $grand_total_mileage+=$car_records['total_distance'];
      $grand_total_HarshAcceleration+=$car_records['harsh_acc'];
      $grand_total_Harshbrake+=$car_records['harsh_brake'];
      $grand_total_excessiveIdling+=$car_records['excess_idling'];
      $grand_total_OverSpeeding+=$car_records['overspeedcount'];
      $grand_total_seatbelt+=$car_records['seat_belt'];
      $total_vehicles+=1;
      
      // var_dump($report);
      // die;
      $sum+=1;
  
  
  
    }

    // die;
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicles);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $grand_total_mileage);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $grand_total_HarshAcceleration);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  $grand_total_Harshbrake);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $grand_total_excessiveIdling);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $grand_total_OverSpeeding);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4',  $grand_total_seatbelt);
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Driverscore Report.xlsx';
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
else if ($type == 'alldriverscored_report')
{
    
    // echo 'abc';
    // die;

    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "DriverScored Report");
    
    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);

  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Vehicles');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Total Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G3',  'Total Harsh Braking');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Total Excessive Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Total Over Speeding');
   
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setBold(true);
    
  
    $objPHPExcel->getActiveSheet()->mergeCells('A5:J5');
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Company');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Chassis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Model');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G6',  'Year');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  'Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I6',  'Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  'Harsh Braking');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K6',  'Excessive Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6',  'Over Speeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M6',  'Total Score');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('N6',  'Total Grade');
    $objPHPExcel->getActiveSheet()->getStyle("A6:N6")->getFont()->setBold(true);
  
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);



    $sum=7;
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_excessiveIdling=0.0;
    $grand_total_HarshAcceleration=0.0;
    $grand_total_Harshbrake=0.0;
    $grand_total_OverSpeeding=0.0;
    $grand_total_seatbelt=0.0;
    



    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) 
    {

      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $details = getVehicleDetails($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $speedlimit = 0;
      // if($_SESSION['FleetId'] == '780' ){
      //   $speedlimit = 50;
      // }
      // else if($_SESSION['FleetId'] == '700' ){
      //   $speedlimit = 70;
      // }
      $vehicle_count+=1;
     
      $speedlimit = 100;
      

      $car_records = alldriverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates,$speedlimit);
     
      // $car_records = get_mileage_summary_report($connection_tavl,$connection_crm,$obj,$st,$et,$format);
      // $report=$car_records['data'];
      
      
      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  (string)$details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   (string)$details['CN']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,  (string)$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,  (string)$details['CHS']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   (string)$details['MAKE']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   (string)$details['MODEL']);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   (string)$details['YEAR']); 
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   (string)$car_records['total_distance']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   (string)$car_records['harsh_acc']);   
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   (string)$car_records['harsh_brake']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   (string)$car_records['excess_idling']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.(string)$sum,   (string)$car_records['overspeedcount']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('M'.(string)$sum,   (string)$car_records['score']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('N'.(string)$sum,   (string)$car_records['grade']);



      $grand_total_mileage+=$car_records['total_distance'];
      $grand_total_HarshAcceleration+=$car_records['harsh_acc'];
      $grand_total_Harshbrake+=$car_records['harsh_brake'];
      $grand_total_excessiveIdling+=$car_records['excess_idling'];
      $grand_total_OverSpeeding+=$car_records['overspeedcount'];
      $grand_total_seatbelt+=$car_records['seat_belt'];
      $total_vehicles+=1;
      
      // var_dump($report);
      // die;
      $sum+=1;
  
  
  
    }

    // die;
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicles);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $grand_total_mileage);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $grand_total_HarshAcceleration);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  $grand_total_Harshbrake);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $grand_total_excessiveIdling);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $grand_total_OverSpeeding);

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Driverscore Report.xlsx';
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

else if ($type == 'mileage_summary')
{
    


    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
    
    $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Mileage Summary Report");
    
  
  
  
    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
  
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);

  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
  
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Total Vehicles');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Total Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'Total Engine Running');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G3',  'Total Engine Idle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'TotalTotal Engine Stop');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Total Fuel Burned');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E4',  'Total Fuel Cost');
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("G3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("E4")->getFont()->setBold(true);
  
    $objPHPExcel->getActiveSheet()->mergeCells('A5:J5');
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Chassis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Distance');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Total Engine Running');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Total Engine Idle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G6',  'Total Engine Stop');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  'Max. Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I6',  'Fuel Burned');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  'Fuel Cost');
    $objPHPExcel->getActiveSheet()->getStyle("A6:J6")->getFont()->setBold(true);
  
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(22);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(25);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
  
    $sum=7;
    $total_vehicles=0;
    $grand_total_mileage=0.0;
    $grand_total_fuelburned=0.0;
    $grand_total_fuelcost=0.0;
    $grand_total_engine_idle_time=0.0;
    $grand_total_engine_running_time=0.0;
    $grand_total_engine_stop_time=0.0;

    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) 
    {

      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $car_records = get_mileage_summary_report($connection_tracking,$connection_crm,$obj,$st,$et,$vehicle_id,$dates);
      // $car_records = get_mileage_summary_report($connection_tavl,$connection_crm,$obj,$st,$et,$format);
      $report=$car_records['data'];
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  (string)$report[0][0]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   (string)$report[0][1]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,  (string)$report[0][2]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,  (string)$report[0][3]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   (string)$report[0][4]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   (string)$report[0][5]);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   (string)$report[0][6]); 
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   (string)$report[0][7]);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,   (string)$report[0][8]);   
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   (string)$report[0][9]); 
      $grand_total_mileage+=$car_records['total_mileage'];
      $grand_total_fuelburned+=$car_records['total_fuelburned'];
      $grand_total_fuelburned+=$car_records['total_fuelcost'];
      $grand_total_engine_running_time+=$car_records['total_engine_runtime'];
      $grand_total_engine_idle_time+=$car_records['total_engine_idletime'];
      $grand_total_engine_stop_time+=$car_records['total_engine_stoptime'];
      $total_vehicles+=1;
      
      // var_dump($report);
      // die;
      $sum+=1;
  
  
  
    }
  
  
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $total_vehicles);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3', $grand_total_mileage);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  seconds2DHMS($grand_total_engine_running_time));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H3',  seconds2DHMS($grand_total_engine_idle_time));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',   seconds2DHMS($grand_total_engine_stop_time));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $grand_total_fuelburned);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F4',  $grand_total_fuelburned);
  




    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Mileage Report Summary.xlsx';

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

/*
    * Report No 13
*/ 

else if ($type == 'movement')
{
    $report = '';
    $mrtime = $_POST['mrTime'];
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $count=0;
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);



    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    


    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);


    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) {
      $distance = 0.0;
      $fuel_burn = 0.0;
      $fuel_cost = 0.0;
      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

      $body = get_movement_track_API($obj,$st,$et,$vehicle_id,$dates,$mrtime);

      // var_dump($body);
      // die;


      $fuel_avg = get_fuel_avg($connection_crm,$obj);
      // echo $body."<br>";
      
      // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Movement Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

      // Logo added
  
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');

      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("E3:E9")->getFont()->setBold(true);





      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      $objPHPExcel->getActiveSheet()->mergeCells('A7:G7');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Distance');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Fuel Cost');

      $objPHPExcel->getActiveSheet()->mergeCells('A9:G9');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Start Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10', 'Ignition');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Speed');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  'Status');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  'Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10',  'Latitude');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G10',  'Longitude');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H10',  'Distance');
      $objPHPExcel->getActiveSheet()->getStyle("A10:h10")->getFont()->setBold(true);


      for($i=0;$i<count($body['data']);$i++){
        $sum = 11+$i;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);
        $distance = $body['data'][$i][7];
      }


      $distance_total += $distance;
      $distance = round($distance,2);
      if($fuel_avg['petrol']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
        $fuel_cost_total += $fuel_cost;
      }
      if($fuel_avg['diesel']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['diesel']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
        $fuel_cost_total += $fuel_cost;
      }
      if($fuel_avg['cng']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['cng']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
        $fuel_cost_total += $fuel_cost;
      }




      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $distance);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $fuel_burn);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  $fuel_cost);







      $count+=1;

    }



  
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Movement Report.xlsx';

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
else if ($type == 'movementshort')
{
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $count=0;
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);



    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    


    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);


    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) {
      $distance = 0.0;
      $fuel_burn = 0.0;
      $fuel_cost = 0.0;
      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
      $body = get_movement_track_short($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);

      // var_dump($body);
      // die;


      $fuel_avg = get_fuel_avg($connection_crm,$obj);
      // echo $body."<br>";
      $distance_total += $distance;
      $distance = round($distance,2);
      if($fuel_avg['petrol']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['petrol']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['petrol'],2);
        $fuel_cost_total += $fuel_cost;
      }
      if($fuel_avg['diesel']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['diesel']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['diesel'],2);
        $fuel_cost_total += $fuel_cost;
      }
      if($fuel_avg['cng']!=0)
      {
        $fuel_burn = round(($distance/$fuel_avg['cng']),2);
        $fuel_burn_total += $fuel_burn;
        $fuel_cost = round($fuel_burn*$fuel_prices['cng'],2);
        $fuel_cost_total += $fuel_cost;
      }

      // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Movement Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

      // Logo added
  
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(18);
      $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');

      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C9")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("E3:E9")->getFont()->setBold(true);





      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      $objPHPExcel->getActiveSheet()->mergeCells('A7:G7');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Distance');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8', 'Fuel Burned');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Fuel Cost');

      $objPHPExcel->getActiveSheet()->mergeCells('A9:G9');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Start Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10', 'Ignition');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  'Speed');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  'Status');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  'Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10',  'Latitude');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G10',  'Longitude');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('H10',  'Distance');
      $objPHPExcel->getActiveSheet()->getStyle("A10:h10")->getFont()->setBold(true);

      // var_dump($body['data']);
      // die;

      for($i=0;$i<count($body['data']);$i++){
        $sum = 11+$i;

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);
      
      }



      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $distance);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8', $fuel_burn);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  $fuel_cost);







      $count+=1;

    }



  
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Movement Report.xlsx';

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


/*
    * Report No 14
*/ 

else if ($type == 'overspeeding')
{
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    
    // $distance_total = 0.0;
    // $fuel_burn_total = 0.0;
    // $fuel_cost_total = 0.0;
    // $fuel_prices = get_fuel_prices($connection_crm,$st);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $sl = filter($_POST['sl']); // speed limit
    $count=0;
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) {
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        $details = getCustomerDetails($connection_crm,$obj);
        echo $details['FNAME'];
        $body = getOverspeedingReport($connection_tracking,$obj,$st,$et,$sl,$vehicle_id,$dates);

        // var_dump($body);
        // die;
        
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $invalid_characters = '/[\/\\\*\?\[\]]/'; // Define the pattern for invalid characters
        $clean_title = preg_replace($invalid_characters, '', $details['REG']); // Remove invalid characters from $details['REG']
        $objPHPExcel->getActiveSheet()->setTitle($clean_title); 
        // $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
        // $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        
         // Heading
        $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Overspeeding Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

        // Logo added
    
        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(22);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


        $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Transporter Name');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Vehicle');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A6")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C6")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      // $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', $details['FNAME'] );
      // $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4', $details['REG'] );
      $objPHPExcel->getActiveSheet()->mergeCells('A5:F5');

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'StartAt');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'EndAt');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Start Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'End Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Duration');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Maximum Speed');
      $objPHPExcel->getActiveSheet()->getStyle("A6:F6")->getFont()->setBold(true);

      for($i=0;$i<count($body['data']);$i++){
        $sum = 7+$i;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);
      }
      $count+=1;

    }
      
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Overspeeding Report.xlsx';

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

/*
    ! Report No 15
*/ 

else if ($type == 'harsh_violation')
{
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $count=0;
  $dates = getBetweenDates($s[0], $e[0]);

  if(count($dates)>15){
    echo "Time duration should not be more than 15 days";
    die;
  }

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $top = 5000 * count($dates);

  foreach ($obj_arr as $obj) {
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $details = getCustomerDetails($connection_crm,$obj);
      echo $details['FNAME'];
      $body = get_harsh_violation($connection_tracking,$obj,$st,$et,$top,$dates,$vehicle_id);

      // var_dump($body);
      // die;
      
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
      $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      
       // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Harsh Violation Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

      // Logo added
  
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(22);
      $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');






    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Transporter Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Vehicle');
    $objPHPExcel->getActiveSheet()->getStyle("A3:A6")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C6")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', $details['FNAME'] );
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4', $details['REG'] );
    $objPHPExcel->getActiveSheet()->mergeCells('A5:F5');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Total Harsh Brake');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  count($body['harsh brake']));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Total Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  count($body['harsh accel']));
    
    $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');

    if(count($body['harsh brake']) > 0 || count($body['harsh accel']) >0){
      $sum = 8;
      if(count($body['harsh brake']) > 0){
         // Heading
        $objPHPExcel->getActiveSheet()->mergeCells('A'.(string)$sum.':C'.(string)$sum);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum.':C'.(string)$sum)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  "Harsh Brake");
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getFont()->setSize(12);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getFont()->setBold(true);
        $sum+=1;

      
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, "Time");
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum, "Location");
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,  "Coordinates");
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum.':C'.(string)$sum)->getFont()->setBold(true);
        $sum+=1;


        for($i=0;$i<count($body['harsh brake']);$i++){        
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['harsh brake'][$i][3]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['harsh brake'][$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['harsh brake'][$i][1].'-'.$body['harsh brake'][$i][2]);
          $sum+=1;
          }
        $sum+=1;

        
      }
      if(count($body['harsh accel']) > 0){
        $objPHPExcel->getActiveSheet()->mergeCells('A'.(string)$sum.':C'.(string)$sum);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum.':C'.(string)$sum)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  "Harsh Acceleration");
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getFont()->setSize(12);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum)->getFont()->setBold(true);
        $sum+=1;

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, "Time");
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum, "Location");
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,  "Coordinates");
        $objPHPExcel->getActiveSheet()->getStyle('A'.(string)$sum.':C'.(string)$sum)->getFont()->setBold(true);
        $sum+=1;

        for($i=0;$i<count($body['harsh accel']);$i++){        
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['harsh accel'][$i][3]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['harsh accel'][$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['harsh accel'][$i][1].'-'.$body['harsh accel'][$i][2]);
          $sum+=1;
        }

      }

    }
   
    $count+=1;

  }


    
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Harsh Violation Report.xlsx';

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
/*
    ! Report No 16
*/ 

else if ($type == 'seat_Belt')
{
  $reports = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);


  $s = explode(" ",$st);               
  $e = explode(" ",$et);


  $dates = getBetweenDates($s[0], $e[0]);

  if(count($dates)>15){
    echo "Time duration should not be more than 15 days";
    die;
  }

  $top = 5000 * count($dates);

  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $count=0;
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  
  foreach ($obj_arr as $obj) {
  
    $details = getCustomerDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $body = get_Seatbelt($connection_tracking,$obj,$st,$et,$top,$dates,$vehicle_id);

      // var_dump($body);
      // // die;
      
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
      $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      
       // Heading
      $objPHPExcel->getActiveSheet()->getStyle('A1:K2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);  
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Seat Belt Violation Report");
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);

      // Logo added
  
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(40);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
      $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(22);
      $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


      $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Transporter Name');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Vehicle');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A6")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C6")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)) );
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4', $details['FNAME'] );
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4', $details['REG'] );
      $objPHPExcel->getActiveSheet()->mergeCells('A5:F5');

      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Total Seatbelt');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  count($body));


      if(count($body)  >0){


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'StartAt');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'EndAt');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Start Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'End Location');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Duration');
        $objPHPExcel->getActiveSheet()->getStyle("A6:E6")->getFont()->setBold(true);
        $activeSheet = $objPHPExcel->getActiveSheet();
        $headerStyle = $activeSheet->getStyle('A6:E6');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('B0E0E6');
        $cellRange = 'A6:E6';
        $objPHPExcel->getActiveSheet()->getStyle($cellRange)->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        

        for($i=0;$i<count($body);$i++){
          $sum = 7+$i;
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body[$i]['starttime']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body[$i]['endtime']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body[$i]['location1']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body[$i]['location2']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   seconds2DHMS(round($body[$i]["duration"],0)));

          $cellRange = 'A' . $sum . ':E' . $sum;
          $objPHPExcel->getActiveSheet()->getStyle($cellRange)
              ->getBorders()
              ->getTop()
              ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
          $objPHPExcel->getActiveSheet()->getStyle($cellRange)
              ->getBorders()
              ->getLeft()
              ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
          $objPHPExcel->getActiveSheet()->getStyle($cellRange)
              ->getBorders()
              ->getRight()
              ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

        }

      }
      $count+=1;

    }


      
  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Seat Belt Violation Report.xlsx';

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
/*
    ! Report No 17
*/ 

else if ($type == 'stop_over')
{
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);
  $dates = getBetweenDates($s[0], $e[0]);
  $count = 0;
  $dates=tablecheck($connection_tracking,$dates);

  $grand_total_duration=0.0;
  $grand_total_stops=0.0;

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  foreach ($obj_arr as $obj) 
    {
      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $body = get_stopover_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
      //These are Total of Each car all dates mileages,fuelburn and fuelcost
      $total_stops=$car_records['total_stop'];
      $total_duration=$car_records['total_duration'];
      $grand_total_duration+=$total_duration;
      $grand_total_stops+=$total_stops;

      // $body = get_consolidated_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates,$format);
      $objPHPExcel->createSheet();
      $objPHPExcel->setActiveSheetIndex($count);
      $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
      $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
      $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
      // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
      $objPHPExcel->getActiveSheet()->getStyle('A1:j2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
      
      
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Stop Over Report");
      



      //<--------------------   Heading center -----------------------------------> 
      
      // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
      $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
      $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





      // Total value
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
      $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);






      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));



      $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Stops');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total Duration');
      // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->mergeCells('A11:D11');


      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Start Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'End Date');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Location');
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D12',  'Duration');
      $objPHPExcel->getActiveSheet()->getStyle("A12:D12")->getFont()->setBold(true);
      // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
      $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
      $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(16);
      $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(24);
      $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(150);
      $gdImage = ImageCreateFromPng('./assets/images/download.png');
      $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
      $objDrawing->setName('Sample image');
      $objDrawing->setDescription('Sample image');
      $objDrawing->setImageResource($gdImage);
      $objDrawing->setHeight(120);
      $objDrawing->setCoordinates('A1');
      $objDrawing->setResizeProportional(true);
      $objDrawing->setOffsetX(18);    
      $objDrawing->setOffsetY(0);
    
      $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
      $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
  
      $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

      $total_mileage=0;
      $total_stops = $body['total_stop'];
      $total_duration = $body['total_duration'];

      if(count($body)>0){

      
        for($i=0;$i<count($body['data']);$i++){
          $sum = 13+$i;
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $body['data'][$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]); 

        }

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_stops);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9', seconds2DHMS($total_duration));
      }



      $count+=1;

    }

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Stop Over Report.xlsx';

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

/*
    * Report No 18
*/ 

else if ($type == 'stop_time_violation')
{
  // echo 'test';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $movements = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);
    $s = explode(" ",$st);               
    $e = explode(" ",$et);
    $dates = getBetweenDates($s[0], $e[0]);
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $count=0;
    $dates=tablecheck($connection_tracking,$dates);
    foreach ($obj_arr as $obj) 
      {
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;
        $details = getVehicleDetails($connection_crm,$obj);

        $car_records = get_stopoverviolation_report($connection_tracking,$obj,$st,$et,$vehicle_id,$dates);
        // // echo 'test';
        // var_dump($car_records);
        // die;
        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($count);
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

         // Heading
        $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Stop Time Violation Report");
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(22);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(18);    
        $objDrawing->setOffsetY(0);
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

        $objPHPExcel->getActiveSheet()->mergeCells('A1:D1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');


        // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Owner Name');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Vehicle #');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Chassis #');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A5")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C5")->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->mergeCells('A2:D2');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));

        $objPHPExcel->getActiveSheet()->mergeCells('A6:D6');
        // $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');
        // $objPHPExcel->getActiveSheet()->getStyle('A7:D7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        // $objPHPExcel->getActiveSheet()->getStyle('A7:D7')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);




        // var_dump($car_records['data']);
        // die;
        
        $keyCount=7;

        foreach($car_records['data'] as $key => $value) {
          
          $objPHPExcel->getActiveSheet()->mergeCells('A'.$keyCount.':D'.$keyCount);
          $objPHPExcel->getActiveSheet()->getStyle('A'.$keyCount.':D'.$keyCount)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
          $objPHPExcel->getActiveSheet()->getStyle('A'.$keyCount.':D'.$keyCount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

          $objPHPExcel->getActiveSheet()->getStyle('A'.$keyCount.':D'.$keyCount)->getFont()->setBold(true);

          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$keyCount,  $key);
          // $objPHPExcel->getActiveSheet()->mergeCells("A".(string)$keyCount.":D".(string)$keyCount);
          // $objPHPExcel->getActiveSheet()->getStyle("A".(string)$keyCount.":D".(string)$keyCount)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
          // $objPHPExcel->getActiveSheet()->getStyle("A".(string)$keyCount.":D".(string)$keyCount)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  
  
          $keyCount+=1;
          
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$keyCount,  'Start Date');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$keyCount,  'End Date');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$keyCount,  'Duration');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$keyCount,  'Location');
          $objPHPExcel->getActiveSheet()->getStyle('A'.$keyCount.':D'.$keyCount)->getFont()->setBold(true);

          
          $keyCount+=1;

      
          for($i=0;$i<count($value);$i++){
            $sum = $keyCount;
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum,  (string)$value[$i][0]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,   (string)$value[$i][1]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,    (string)$value[$i][2]);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,    (string)$value[$i][3]);    
            $keyCount+=1;
          }
          
          $keyCount+=2;
        }



        $count+=1;

        
      }
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Stop Time Violation Report.xlsx';

      // Clear any previously buffered output
      ob_end_clean();

      // Set headers for file download
      header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
      header('Content-Disposition: attachment;filename="'. $filename .'"');
      header('Cache-Control: max-age=0');

      // Save the Excel file directly to the browser
      $objWriter->save('php://output');
      exit;
}


else if($type == 'descon_report'){
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  $s = explode(" ",$st);               
  $e = explode(" ",$et);


  $dates = getBetweenDates($s[0], $e[0]);

  if(count($dates)>15){
    echo "Time duration should not be more than 15 days";
    die;
  }
  $count=0;
  $top = 5000 * count($dates);
  $grandtotalstop=0;
  //grand total of all cars
  $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
  $granddistance=0; $grandignition=0; $grandoverspeed=0; 
  $granddriving=0; $grandidle=0;
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  
  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;

    // var_dump($details['FatherName']);
    // die;
    
  //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
    $cr = get_descon_report($connection_tavl,$connection_crm,$obj,$st,$et,$details['FatherName'],$vehicle_id,$connection_tracking,$dates);
    //These are Total of Each car all dates mileages,fuelburn and fuelcost
    // var_dump($cr);
    // die;

    $fuelburned=round($cr['gt_fuelburn'],2);
    $fuelcost=round($cr['gt_fuelcost'],2);
    $distance=round($cr['gt_distance'],2);
    $ignition=$cr['gt_ignition'];
    $overspeed=$cr['gt_overspeed'];
    $driving=round($cr['gt_driving'],2);
    $idle=seconds2human(round($cr['gt_idle'],0));
    $stop=seconds2human(round($cr['gt_eng_running'],0));
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getStyle('A1:j2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Descon Report");
    



    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    $objPHPExcel->getActiveSheet()->getStyle("A3:A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C4")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->mergeCells('A5:C5');
    $objPHPExcel->getActiveSheet()->getStyle('A5:C5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('D5:E5');
    $objPHPExcel->getActiveSheet()->getStyle('D5:E5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F5:G5');
    $objPHPExcel->getActiveSheet()->getStyle('F5:G5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('H5:I5');
    $objPHPExcel->getActiveSheet()->getStyle('H5:I5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('J5:K5');
    $objPHPExcel->getActiveSheet()->getStyle('J5:K5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('L5:M5');
    $objPHPExcel->getActiveSheet()->getStyle('L5:M5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->mergeCells('A6:C6');
    $objPHPExcel->getActiveSheet()->getStyle('A6:C6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('D6:E6');
    $objPHPExcel->getActiveSheet()->getStyle('D6:E6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F6:G6');
    $objPHPExcel->getActiveSheet()->getStyle('F6:G6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('H6:I6');
    $objPHPExcel->getActiveSheet()->getStyle('H6:I6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('J6:K6');
    $objPHPExcel->getActiveSheet()->getStyle('J6:K6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('L6:M6');
    $objPHPExcel->getActiveSheet()->getStyle('L6:M6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Company Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Chasis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5',  'Modal');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5',  'Year');
    $objPHPExcel->getActiveSheet()->getStyle("A5:M5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A8:M8")->getFont()->setBold(true);



    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Descon Engineering Limited');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  $details['CHS']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  $details['MAKE']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  $details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6',   $details['YEAR']);
    
    $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');
    $objPHPExcel->getActiveSheet()->getStyle('A7:D7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('E7:G7');
    $objPHPExcel->getActiveSheet()->getStyle('E7:G7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('H7:M7');
    $objPHPExcel->getActiveSheet()->getStyle('H7:M7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  $details['REG'].' ('.$details['CORP_BRANCH'].')');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E7',  'Engine Report');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H7',  'Drivers Report');
    // $objPHPExcel->getActiveSheet()->getStyle("A12:J12")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:M7")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:M7")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Driven');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  'Ignition');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8',  'Fuel');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8',  'Fuel Cost');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Stopped');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  'Running');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G8',  'Idle');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H8',  'Driver Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I8',  'Over Speeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J8',  'Max Speed');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K8',  'Harsh Brake');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L8',  'Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M8',  'Seat Belt Unfasteneds');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  $cr['report'][0][0]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $cr['report'][0][1]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  $cr['report'][0][2]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  $cr['report'][0][3]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  $cr['report'][0][4]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F9',  $cr['report'][0][5]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G9',  $cr['report'][0][6]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H9',  $cr['report'][0][7]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I9',  $cr['report'][0][8]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J9',  $cr['report'][0][9]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K9',  $cr['report'][0][10]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L9',  $cr['report'][0][11]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('M9',  $cr['report'][0][12]);
    


    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

    $total_mileage=0;

    // if(count($body)>0){

    
    //   for($i=0;$i<count($body['data']);$i++){
    //     $sum = 13+$i;
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $cr['data'][$i][0]);
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $body['data'][$i][1]);
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $body['data'][$i][2]);
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $body['data'][$i][3]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $body['data'][$i][4]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $body['data'][$i][5]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $body['data'][$i][6]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $body['data'][$i][7]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,  $body['data'][$i][8]);  
    //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $body['data'][$i][9]);  
    //     $total_mileage+=$body['data'][$i][9];

    //   }

    //   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  $total_mileage);
    //   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  $body['max speed']);
    //   $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $body['avg speed']);
    // }



    $count+=1;

  }

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Descon Report.xlsx';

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

else if($type == 'descon_driver_report')
{
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $movements = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $s = explode(" ",$st);               
  $e = explode(" ",$et);


  $dates = getBetweenDates($s[0], $e[0]);

  if(count($dates)>15){
    echo "Time duration should not be more than 15 days";
    die;
  }

  $top = 5000 * count($dates);
  $count=0;

  //grand total of all cars
  $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
  $granddistance=0; $grandignition=0; $grandoverspeed=0; 
  $granddriving=0; $grandidle=0;

  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $vehicle_id_arr = explode(",", $vehicle_id);

  foreach ($obj_arr as $obj) 
  {
    $details = getVehicleDetails($connection_crm,$obj);
   //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
   //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
    $cr = get_descon_driver_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking);
    //These are Total of Each car all dates mileages,fuelburn and fuelcost
    $fuelburned=round($cr['gt_fuelburn'],2);
    $fuelcost=round($cr['gt_fuelcost'],2);
    $distance=round($cr['gt_distance'],2);
    $ignition=$cr['gt_ignition'];
    $overspeed=$cr['gt_overspeed'];
    $driving=round($cr['gt_driving'],2);
    $idle=seconds2human(round($cr['gt_idle'],0));
    $stop=seconds2human(round($cr['gt_eng_running'],0));



    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:J2');
    $objPHPExcel->getActiveSheet()->getStyle('A1:j2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Descon Driver Report");
    



    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    $objPHPExcel->getActiveSheet()->getStyle("A3:A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C4")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->mergeCells('A5:C5');
    $objPHPExcel->getActiveSheet()->getStyle('A5:C5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('D5:E5');
    $objPHPExcel->getActiveSheet()->getStyle('D5:E5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F5:G5');
    $objPHPExcel->getActiveSheet()->getStyle('F5:G5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('H5:I5');
    $objPHPExcel->getActiveSheet()->getStyle('H5:I5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('J5:K5');
    $objPHPExcel->getActiveSheet()->getStyle('J5:K5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('L5:M5');
    $objPHPExcel->getActiveSheet()->getStyle('L5:M5')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->mergeCells('A6:C6');
    $objPHPExcel->getActiveSheet()->getStyle('A6:C6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('D6:E6');
    $objPHPExcel->getActiveSheet()->getStyle('D6:E6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F6:G6');
    $objPHPExcel->getActiveSheet()->getStyle('F6:G6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('H6:I6');
    $objPHPExcel->getActiveSheet()->getStyle('H6:I6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('J6:K6');
    $objPHPExcel->getActiveSheet()->getStyle('J6:K6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    // $objPHPExcel->getActiveSheet()->mergeCells('L6:M6');
    // $objPHPExcel->getActiveSheet()->getStyle('L6:M6')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Company Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Chasis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J5',  'Modal');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L5',  'Year');
    $objPHPExcel->getActiveSheet()->getStyle("A5:M5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A8:M8")->getFont()->setBold(true);



    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Descon Engineering Limited');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  $details['CHS']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  $details['MAKE']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J6',  $details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L6',   $details['YEAR']);
    
    $objPHPExcel->getActiveSheet()->mergeCells('A7:E7');
    $objPHPExcel->getActiveSheet()->getStyle('A7:E7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F7:J7');
    $objPHPExcel->getActiveSheet()->getStyle('F7:J7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('K7:l7');
    $objPHPExcel->getActiveSheet()->getStyle('K7:l7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A7',  $details['REG'].' ('.$details['CORP_BRANCH'].')');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F7',  'DRIVER REPORT');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K7',  'DRIVER SCORE');
    // $objPHPExcel->getActiveSheet()->getStyle("A12:J12")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:M7")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:M7")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  'Driven');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8',  'Ignition');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D8',  'Fuel');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E8',  'Fuel Cost');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F8',  'Harsh Acceleration');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G8',  'Harsh Brake');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H8',  'Over Speeding');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I8',  'Seat Belt Unfastened');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('J8',  'Excess Idling');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('K8',  'Total Score');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('L8',  'Total Grade');

   
     if(count($cr)>0){

    
      for($i=0;$i<count($cr['data']);$i++){
        $sum = 9+$i;
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.(string)$sum, $cr['data'][$i][0]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.(string)$sum,  $cr['data'][$i][1]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.(string)$sum,   $cr['data'][$i][2]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.(string)$sum,   $cr['data'][$i][3]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.(string)$sum,   $cr['data'][$i][4]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.(string)$sum,   $cr['data'][$i][5]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.(string)$sum,   $cr['data'][$i][6]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.(string)$sum,   $cr['data'][$i][7]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('I'.(string)$sum,  $cr['data'][$i][8]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('J'.(string)$sum,   $cr['data'][$i][9]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('K'.(string)$sum,   $cr['data'][$i][10]);  
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('L'.(string)$sum,   $cr['data'][$i][11]);  
       
      }
      
    }


    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(30);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());





    $count+=1;

  }

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Descon Driver Report.xlsx';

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


else if($type == 'descon_report_scorecard')
{
  $report = '';
     $objectids = filter($_POST['objectids']);
     $obj_arr = explode(",", $objectids);
     $movements = array();
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
     $s = explode(" ",$st);               
     $e = explode(" ",$et);
      $count=0;

     $dates = getBetweenDates($s[0], $e[0]);

     if(count($dates)>15){
       echo "Time duration should not be more than 15 days";
       die;
     }

     $top = 5000 * count($dates);
     //grand total of all cars
     $grandTotalrunning=0; $grandfuelburned=0; $grandfuelcost=0; 
     $granddistance=0; $grandignition=0; $grandoverspeed=0; 
     $granddriving=0; $grandidle=0;

     $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
     foreach ($obj_arr as $obj) 
     {
       $details = getVehicleDetails($connection_crm,$obj);
      //  $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
     $vehicle_count+=1;
      //  $top = get_total($connection_tracking,$vehicle_id ,$st,$et,$dates,$obj,$connection_tavl,$top);
       $cr = get_descon_driverscored_report($connection_tavl,$connection_crm,$obj,$st,$et,$vehicle_id,$connection_tracking,$dates);



    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
    $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Driver Score Report");
    



    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    $objPHPExcel->getActiveSheet()->getStyle("A3:A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C4")->getFont()->setBold(true);

    

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Company Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'Engine #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chasis #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Make');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Modal');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Year');
    $objPHPExcel->getActiveSheet()->getStyle("A5:M5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A8:M8")->getFont()->setBold(true);



    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Descon Engineering Limited');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  $details['CHS']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  $details['MAKE']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  $details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',   $details['YEAR']);
    
    $objPHPExcel->getActiveSheet()->mergeCells('A7:E7');
    $objPHPExcel->getActiveSheet()->getStyle('A7:E7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('F7:J7');
    $objPHPExcel->getActiveSheet()->getStyle('F7:J7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('K7:l7');
    $objPHPExcel->getActiveSheet()->getStyle('K7:l7')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    
    // $objPHPExcel->getActiveSheet()->mergeCells('A8:H8');
    
    // $objPHPExcel->getActiveSheet()->getStyle("A12:H2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A7:M7")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A8:M8")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A9:M9")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->mergeCells('A8:F8');
    $objPHPExcel->getActiveSheet()->getStyle('A8:F8')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->mergeCells('G8:H8');
    $objPHPExcel->getActiveSheet()->getStyle('G8:H8')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'DRIVER REPORT');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G8',  'DRIVER SCORE');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'HARSH ACCELERATION');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B9',  'HARSH BRAKING');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C9',  'OVER SPEEDING');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D9',  'EXCESSIVE IDLING');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E9',  'SEATBELT VIOLATION');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F9',  'TOTAL DISTANCE');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G9',  'TOTAL SCORE');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H9',  'TOTAL GRADE');

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  $cr["harsh_acc"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B10',  $cr["harsh_brake"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C10',  $cr["overspeedcount"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D10',  $cr["excess_idling"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E10',  $cr["seat_belt"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F10',  $cr["total_distance"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G10',  $cr["score"]);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H10',  $cr["grade"]);
    
    // var_dump($cr);
    // die;


    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(17);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());





    $count+=1;

  }

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Driver Score Report.xlsx';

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


else if($type ==  'container_report')
{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    error_reporting(E_ALL);
    error_reporting(1);
    ini_set('error_reporting', E_ALL);
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $mileages = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);

    //yeah change
    $s = explode(" ",$st);               
    $e = explode(" ",$et);

    $dates = getBetweenDates($s[0], $e[0]);
    // var_dump($e);
    // die;
    $dates=tablecheck($connection_tracking,$dates);

    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    // require('excel_writer.class.php');
    $fname='container_report.xls';
    $header1 = [ 'Vehicle #' => 'string','Zone Name' => 'string',
                  'Lat & Long' => 'string',
                  'Alert Date and Time' => 'string',
                  'Duration' => 'string',
                ];

    $objPHPExcel = new PHPExcel();
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $count=0;

    
    $objPHPExcel->createSheet();
    // $objPHPExcel->setActiveSheetIndex($count);
    // $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

    // Set vertical alignment to middle for merged cells
    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Container Lift Report");
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');

    $objPHPExcel->getActiveSheet()->getStyle("A3:A5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C5")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));


    // $objPHPExcel->getActiveSheet()->mergeCells('A5:D7');


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Zone Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Lat and Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Alert Date and Time');
    
    $objPHPExcel->getActiveSheet()->getStyle("A6:E6")->getFont()->setBold(true);
    // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(20);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    $rowNum = 7; // Start filling from row 13
    $count = 1;
    // $
    foreach ($obj_arr as $obj)
    {

      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;

      
      $body = get_container_report1($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'],$details['REG']);
      
      foreach ($body as $index => $item) {
        // Set the row number
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum,  $count); // S#
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $item['vehiclenumber']); // Vehicle #
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $item['zonename']); // Zone Name
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $item['X'] . ', ' . $item['Y']); // Lat and Long
        if (isset($item['alertentrytime']) && $item['alertentrytime'] !== null) {
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $item['alertentrytime']->format('Y-m-d H:i:s'));
      } else {
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, 'N/A'); // or any default value you prefer
      }
    
        $rowNum++; // Move to the next row
        $count++;
    }
      
     


      // $count+=1;
    }
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'Container Lift Report.xlsx';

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



else if($type ==  'otc_report')
{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    error_reporting(E_ALL);
    error_reporting(1);
    ini_set('error_reporting', E_ALL);
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $mileages = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);

    //yeah change
    $s = explode(" ",$st);               
    $e = explode(" ",$et);

    $dates = getBetweenDates($s[0], $e[0]);
    // var_dump($e);
    // die;
    $dates=tablecheck($connection_tracking,$dates);

    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    // require('excel_writer.class.php');
    $fname='container_report.xls';
    $header1 = [ 'Vehicle #' => 'string','Zone Name' => 'string',
                  'Lat & Long' => 'string',
                  'Alert Date and Time' => 'string',
                  'Duration' => 'string',
                ];

    $objPHPExcel = new PHPExcel();
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $count=0;

    
    $objPHPExcel->createSheet();
    // $objPHPExcel->setActiveSheetIndex($count);
    // $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

    // Set vertical alignment to middle for merged cells
    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "OTC Report");
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');

    $objPHPExcel->getActiveSheet()->getStyle("A3:A5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C5")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));


    // $objPHPExcel->getActiveSheet()->mergeCells('A5:D7');


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Zone Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'Lat and Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Alert Date and Time');
   
    $objPHPExcel->getActiveSheet()->getStyle("A6:E6")->getFont()->setBold(true);
    // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(20);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    $rowNum = 7; // Start filling from row 13
    $count = 1;
    foreach ($obj_arr as $obj)
    {

      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $including = [];
      if($_SESSION['FleetId']  == 1233){
        $including = ["SAW-RD20-01","SAW-RD20-02","SAW-RD20-03","SAW-REXC-01"];
      }else if($_SESSION['FleetId']  == 1292){
        $including = ['OKR-CP-01', 'OKR-CP-02', 'OKR-CP-03', 'OKR-CP-04', 'OKR-CP-05', 'OKR-CP-06',
        'OKR-AR-01', 'OKR-AR-02', 'OKR-AR-03', 'OKR-AR-04', 'OKR-AR-05', 'OKR-AR-06'];
      }
      else{
        $including = ["ARAAT-77","ARMCT-108"];
      }

      if (in_array($details['REG'], $including)) {
        $body = get_otc_report2($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'], $details['REG']);
        // var_dump($body);
        // die;
        for($i=0;$i<count($body);$i++){
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $body[$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $body[$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $body[$i][1]);
          
          $rowNum++; // Move to the next row
          $count++;
        }
        
      
        if(count($body) == 0){
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, '-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, '-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, '-');
          
  
          $rowNum++; // Move to the next row
          $count++;
        }
      }
     

      // $including = ["SAW-RD20-01","SAW-RD20-02","SAW-RD20-03","SAW-REXC-01"];
      // if (in_array($details['REG'], $including)) {
      //   $body = get_otc_report($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates);
      //   echo json_encode($body);
      //   die;
      //   foreach ($body as $date => $zones) {
      //       foreach ($zones as $zoneName => $data) {
              
      //             $latLong = $data['locations']['lat'] . ', ' . $data['locations']['long'];
      //             $alertTime = $data['locations']['gps_time'];
      //             $duration = $data['duration'];
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $zoneName);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $latLong);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $alertTime);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, $duration);
          
      //             $rowNum++; // Move to the next row
      //             $count++;
              
              
      //       }
      //   }
       
      //   if(count($body) == 0){
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, '0 sec');
  
      //     $rowNum++; // Move to the next row
      //     $count++;
      //   }
      // }


      // $count+=1;
    }
   
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'OTC Report.xlsx';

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

else if($type ==  'otc_report_distance')
{
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    error_reporting(E_ALL);
    error_reporting(1);
    ini_set('error_reporting', E_ALL);
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $mileages = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);

    //yeah change
    $s = explode(" ",$st);               
    $e = explode(" ",$et);

    $dates = getBetweenDates($s[0], $e[0]);
    // var_dump($e);
    // die;
    $dates=tablecheck($connection_tracking,$dates);

    $distance_total = 0.0;
    $fuel_burn_total = 0.0;
    $fuel_cost_total = 0.0;
    
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    // require('excel_writer.class.php');
    $fname='container_report.xls';
    $header1 = [ 'Vehicle #' => 'string','Zone Name' => 'string',
                  'Lat & Long' => 'string',
                  'Alert Date and Time' => 'string',
                  'Duration' => 'string',
                ];

    $objPHPExcel = new PHPExcel();
    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $count=0;

    
    $objPHPExcel->createSheet();
    // $objPHPExcel->setActiveSheetIndex($count);
    // $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
    $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

    // Set vertical alignment to middle for merged cells
    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "OTC Trip report");
    // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');

    $objPHPExcel->getActiveSheet()->getStyle("A3:A5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C5")->getFont()->setBold(true);


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));


    // $objPHPExcel->getActiveSheet()->mergeCells('A5:D7');


    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'S#');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  'Vehicle #');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'OTC Zone Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  'OTC Lat & Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E6',  'Alert Date and Time (OTC OUT)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F6',  'Dumpsite Zone Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G6',  'Dumpsite Lat & Long');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H6',  'Alert Date and Time ( DAMPSITE  IN )');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('I6',  'Distance Covered B/W OTC & DUMPSITE');

   
    $objPHPExcel->getActiveSheet()->getStyle("A6:I6")->getFont()->setBold(true);
    // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(20);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
    $rowNum = 7; // Start filling from row 13
    $count = 1;
    foreach ($obj_arr as $obj)
    {

      $details = getVehicleDetails($connection_crm,$obj);
      // $vehicle_id =get_vehicle_id($connection_crm,$obj);
      $vehicle_id = $vehicle_id_arr[$vehicle_count];
      $vehicle_count+=1;
      $including = [];
      if($_SESSION['FleetId']  == 1233){
        $including = ["SAW-RD20-01","SAW-RD20-02","SAW-RD20-03","SAW-REXC-01"];
      }else if($_SESSION['FleetId']  == 1292){
        $including = [ 'OKR-OTC-DT-07',
        'OKR-OTC-DT-03',
        'OKR-OTC-DT-04',
        'OKR-OTC-DT-05',
        'OKR-OTC-DT-06',
        'OKR-OTC-DT-01',
        'OKR-OTC-DT-02',
        ];
      }
      else{
        $including = ["ARAAT-77","ARMCT-108"];
      }

      if (in_array($details['REG'], $including)) {
        $body = get_otc_report_distance($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates,$_SESSION['FleetId'], $details['REG']);
        
        for($i=0;$i<count($body);$i++){
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $body[$i][0]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $body[$i][1]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $body[$i][2]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, $body[$i][3]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $rowNum, $body[$i][4]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $rowNum, $body[$i][5]);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $rowNum, $body[$i][6]);
          
          $rowNum++; // Move to the next row
          $count++;
        }
        
      
        if(count($body) == 0){
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, '-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, '-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, '-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum,'-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $rowNum,'-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $rowNum,'-');
          $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $rowNum,'0');
          
  
          $rowNum++; // Move to the next row
          $count++;
        }
      }
     

      // $including = ["SAW-RD20-01","SAW-RD20-02","SAW-RD20-03","SAW-REXC-01"];
      // if (in_array($details['REG'], $including)) {
      //   $body = get_otc_report($connection_tracking,$connection_crm,$connection_tavl,$obj,$st,$et,$vehicle_id,$dates);
      //   echo json_encode($body);
      //   die;
      //   foreach ($body as $date => $zones) {
      //       foreach ($zones as $zoneName => $data) {
              
      //             $latLong = $data['locations']['lat'] . ', ' . $data['locations']['long'];
      //             $alertTime = $data['locations']['gps_time'];
      //             $duration = $data['duration'];
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $zoneName);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $latLong);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $alertTime);
      //             $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, $duration);
          
      //             $rowNum++; // Move to the next row
      //             $count++;
              
              
      //       }
      //   }
       
      //   if(count($body) == 0){
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, '-');
      //     $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, '0 sec');
  
      //     $rowNum++; // Move to the next row
      //     $count++;
      //   }
      // }


      // $count+=1;
    }
   
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
    $filename = 'OTC Report.xlsx';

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


else if ($type == 'sanitation')
{
      ini_set('display_errors', 1);
      ini_set('display_startup_errors', 1);
      error_reporting(E_ALL);
      error_reporting(E_ALL);
      error_reporting(1);
      ini_set('error_reporting', E_ALL);
      $report = '';
      $objectids = filter($_POST['objectids']);
      $obj_arr = explode(",", $objectids);
      $mileages = array();
      $fname='sanitation.xls';
      $header1 = [ 'Date' => 'string',
                    'Vehicle number' => 'string',
                    'Zone name' => 'string',
                  ];

      $objPHPExcel = new PHPExcel();
      $vehicle_count=0;
      $vehicle_id = filter($_POST['vehicle_id']);
      $st = filter($_POST['st']);
      $et = filter($_POST['et']);
      $vehicle_id_arr = explode(",", $vehicle_id);
      $sheet=0;
      foreach ($obj_arr as $obj)
      {

        $details = getVehicleDetails($connection_crm,$obj);
        // $vehicle_id =get_vehicle_id($connection_crm,$obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count];
        $vehicle_count+=1;

        $body = get_sanitation_summary($connection_crm,$vehicle_id ,$st,$et);
        
        $cemented = $body['zone']['Cemented'];
        $ironbin = $body['zone']['Iron Bin'];
        $openpoint = $body['zone']['Open Point'];


        $objPHPExcel->createSheet();
        $objPHPExcel->setActiveSheetIndex($sheet);
        $objPHPExcel->setActiveSheetIndex($objPHPExcel->getSheetCount() - 1);
        
        $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 
        $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
        $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
        // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

        // Set vertical alignment to middle for merged cells
        $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Sanitation Report");
        // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Basic Mileage Report");

        //<--------------------   Heading center -----------------------------------> 
        
        // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
        $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);





      // Total value
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Vehicle');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'Make');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A4',  'Model');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C4',  'Color');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Engine');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Chassis');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A6',  'Year');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C6',  'Report For');
        $objPHPExcel->getActiveSheet()->getStyle("A3:A10")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("C3:C10")->getFont()->setBold(true);


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3',  $details['MAKE']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B4',  $details['MODEL']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D4',  $details['COLOR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',$details['ENG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5', $details['CHS']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B6',  $details['YEAR']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D6',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));

      //


        $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Total Cemented');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A9',  'Total Iron Bin');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A10',  'Total Open Point');
        // $objPHPExcel->getActiveSheet()->getStyle("A1:A11")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->mergeCells('A11:D11');

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A12',  'Date');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B12',  'Vehicle number');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C12',  'Zone name');
        $objPHPExcel->getActiveSheet()->getStyle("A12:D12")->getFont()->setBold(true);
        // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
        $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(24);
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(13);
        $gdImage = ImageCreateFromPng('./assets/images/download.png');
        $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
        $objDrawing->setName('Sample image');
        $objDrawing->setDescription('Sample image');
        $objDrawing->setImageResource($gdImage);
        $objDrawing->setHeight(120);
        $objDrawing->setCoordinates('A1');
        $objDrawing->setResizeProportional(true);
        $objDrawing->setOffsetX(20);    
        $objDrawing->setOffsetY(0);
      
        $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
        $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);
    
        $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

          
        $total_cemented = 0;
        $total_ironbin = 0;
        $total_openpoint = 0;
        $rowNum = 8;

        foreach ($body['zone'] as $zoneName => $count) {
            // $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $zoneName);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $count);
            $rowNum++;
        }

        $rowNum = 13;

        if(!empty($body['data'])){
          foreach ($body['data'] as $entry) {
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $entry['alertentrytime']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $entry['vehiclenumber']);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $entry['zonename']);
            $rowNum++;
          }
        }
        
        
        $sheet+=1;
      }
      $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
      $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
      $filename = 'Sanitation Report.xlsx';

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
else if ($type =='Hydrant_report1'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $mileages = array();
  $fname='Hydrant_report1.xls';
  $header1 = [ 'Date' => 'string',
                'Vehicle number' => 'string',
                'Zone name' => 'string',
              ];

  $objPHPExcel = new PHPExcel();
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $sheet=0;

  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
  $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

  // Set vertical alignment to middle for merged cells
  $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Hydrant Plant Report");
  
  // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
  $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
  
  // $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'S.no');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'Water Bowser');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Plant Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Plant Exit Time');
 

  $objPHPExcel->getActiveSheet()->getStyle("A5:D5")->getFont()->setBold(true);
  // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
  $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
  $gdImage = ImageCreateFromPng('./assets/images/download.png');
  $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
  $objDrawing->setName('Sample image');
  $objDrawing->setDescription('Sample image');
  $objDrawing->setImageResource($gdImage);
  $objDrawing->setHeight(120);
  $objDrawing->setCoordinates('A1');
  $objDrawing->setResizeProportional(true);
  $objDrawing->setOffsetX(20);    
  $objDrawing->setOffsetY(0);

  $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
  $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

  $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $dates = getBetweenDates($s[0], $e[0]);
  $rowNum = 6;
  $count = 1;
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $body = get_Hydrant_report1($connection_tracking,$vehicle_id ,$st,$et,$dates,$connection_tavl);
   
    for($i=0;$i<count($body);$i++){
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $body[$i]['zone']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $body[$i]['exit_time']);
      
      $rowNum++; // Move to the next row
      $count++;
    }

  }


  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Hydrant Plant Report.xlsx';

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
if ($type =='Hydrant_report3'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $mileages = array();
  $fname='Hydrant_report3.xls';
  $header1 = [ 'Date' => 'string',
                'Vehicle number' => 'string',
                'Zone name' => 'string',
              ];

  $objPHPExcel = new PHPExcel();
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $sheet=0;

  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
  $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

  // Set vertical alignment to middle for merged cells
  $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Water Units Delivery Report");
  
  // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
  $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
  
  // $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'S.no');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'VRN');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Plant Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Plant Exit Time');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Plot Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Plot Entry Time');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('G5',  'Distance (km)');
 

  $objPHPExcel->getActiveSheet()->getStyle("A5:G5")->getFont()->setBold(true);
  // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
  $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
  $gdImage = ImageCreateFromPng('./assets/images/download.png');
  $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
  $objDrawing->setName('Sample image');
  $objDrawing->setDescription('Sample image');
  $objDrawing->setImageResource($gdImage);
  $objDrawing->setHeight(120);
  $objDrawing->setCoordinates('A1');
  $objDrawing->setResizeProportional(true);
  $objDrawing->setOffsetX(20);    
  $objDrawing->setOffsetY(0);

  $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
  $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

  $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $dates = getBetweenDates($s[0], $e[0]);
  $rowNum = 6;
  $count = 1;
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $body = get_Hydrant_report3($connection_tracking,$vehicle_id ,$st,$et,$dates,$connection_tavl);
   
    for($i=0;$i<count($body);$i++){
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $body[$i]['hydrant_name']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $body[$i]['hydrant_exit_time']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $body[$i]['plot_name']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('F' . $rowNum, $body[$i]['plot_entry_time']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('G' . $rowNum, $body[$i]['distance_km']);
      
      $rowNum++; // Move to the next row
      $count++;
    }

  }

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Hydrant Plant Report.xlsx';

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

else if ($type =='BowserFillingReport'){
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  $objectids = filter($_POST['objectids']);
  $obj_arr = explode(",", $objectids);
  $mileages = array();
  $fname='Hydrant_report1.xls';
  $header1 = [ 'Date' => 'string',
                'Vehicle number' => 'string',
                'Zone name' => 'string',
              ];

  $objPHPExcel = new PHPExcel();
  $vehicle_count=0;
  $vehicle_id = filter($_POST['vehicle_id']);
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);
  $vehicle_id_arr = explode(",", $vehicle_id);
  $sheet=0;

  $objPHPExcel->createSheet();
  $objPHPExcel->setActiveSheetIndex(0);
  $objPHPExcel->getActiveSheet()->mergeCells('A1:F1');
  $objPHPExcel->getActiveSheet()->mergeCells('A2:F2');
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
  // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);

  // Set vertical alignment to middle for merged cells
  $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1', "Bowser Filling Report");
  
  // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
  $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
  $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3',  date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
  
  // $objPHPExcel->getActiveSheet()->mergeCells('A7:D7');


  $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'S.no');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5',  'VRN');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  'Plant Name');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Plant Exit Time');
  $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Times');

  $objPHPExcel->getActiveSheet()->getStyle("A5:E5")->getFont()->setBold(true);
  // $objPHPExcel->getActiveSheet()->getStyle("A13:D13")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
  $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(90);
  $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(12);
  $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
  $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
  $gdImage = ImageCreateFromPng('./assets/images/download.png');
  $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
  $objDrawing->setName('Sample image');
  $objDrawing->setDescription('Sample image');
  $objDrawing->setImageResource($gdImage);
  $objDrawing->setHeight(120);
  $objDrawing->setCoordinates('A1');
  $objDrawing->setResizeProportional(true);
  $objDrawing->setOffsetX(20);    
  $objDrawing->setOffsetY(0);

  $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
  $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

  $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $dates = getBetweenDates($s[0], $e[0]);
  $rowNum = 6;
  $count = 1;
  foreach ($obj_arr as $obj)
  {
    $details = getVehicleDetails($connection_crm,$obj);
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $vehicle_count+=1;
    $body = get_Hydrant_report1($connection_tracking,$vehicle_id ,$st,$et,$dates,$connection_tavl);
    $zonecount = 0;
    for($i=0;$i<count($body);$i++){
      $zonecount++;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('A' . $rowNum, $count);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, $details['REG']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowNum, $body[$i]['zone']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowNum, $body[$i]['exit_time']);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, '1');
      $rowNum++; // Move to the next row
      $count++;
    }
    if($zonecount>0){    
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $rowNum, 'Total times vehicle filled in hydrant');
        $objPHPExcel->getActiveSheet()->getStyle('B'.$rowNum)->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objPHPExcel->getActiveSheet()->mergeCells('B'.$rowNum.':D'.$rowNum.''); 
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $rowNum, $zonecount);
        // $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNum.':D'.$rowNum)->getFill()->applyFromArray([
        //   'fillType' => PHPExcel_Style_Fill::FILL_SOLID,
        //   'startColor' => ['rgb' => 'FF0000'] // Red color
        // ]);

        $objPHPExcel->getActiveSheet()->getStyle('A'.$rowNum.':E'.$rowNum)->applyFromArray([
          'font' => ['bold' => true],
          'fill' => [
              'type' => PHPExcel_Style_Fill::FILL_SOLID,
              'startColor' => ['rgb' => 'D9E1F2']
          ],
          'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
          'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
      ]);
      $rowNum++;
    }


  
  }


  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Bowser Filling Report.xlsx';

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
else if($type == 'Hydrant_reportcopy'){
  ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    error_reporting(E_ALL);
    error_reporting(1);
    ini_set('error_reporting', E_ALL);
    $report = '';
    $objectids = filter($_POST['objectids']);
    $obj_arr = explode(",", $objectids);
    $hydraplant = array();
    $st = filter($_POST['st']);
    $et = filter($_POST['et']);

    $s = explode(" ",$st);               
    $e = explode(" ",$et);

    $dates = getBetweenDates($s[0], $e[0]);
    $dates=tablecheck($connection_tracking,$dates);
    
    $plant=$plot=array();
    $stmt = sqlsrv_prepare($connection_crm, "SELECT [ZoneId]
        ,[Name]
        ,[Fleetid]
        ,[Route]
        ,[DateCreated]
        ,[LastUpdated]
        ,[ZoneColor]
    FROM [ERP_Tracking].[dbo].[Fleetzone] where Fleetid = 1378 and Name like '%Hydrant%'");

    $hydrantNames = [
        "Ph-2 Hydrant-2 Ext",
        "WW-5 Hydrant",
        "Hydrant Zamzama",
        "Dehli Colony Hydrant"
    ];

    //get plants and plots
    if($stmt && sqlsrv_execute($stmt)){
        while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_ASSOC) ){
            if(in_array($row['Name'], $hydrantNames)){
                $plant[] = [
                    "zoneid" => $row['ZoneId'],
                    "Name" => $row['Name'],
                    "coordinates" => []
                ];
            }
        }
    }else{  
            echo "Error in statement execution.\n";  
            die( print_r( sqlsrv_errors(), true));  
    }  

    $plant = fetchZoneCoordinates($connection_crm, $plant);
    
   
 
    $fname='hydraplant.xls';
    $header1 = [ 'S.no' => 'string',
                'VRN' => 'string',
                'Plant Exit Time' => 'string',
                'Plant Name' => 'string',
                ];

    $vehicle_count=0;
    $vehicle_id = filter($_POST['vehicle_id']);
    $vehicle_id_arr = explode(",", $vehicle_id);
    $count=0;
    
    $objPHPExcel = new PHPExcel();

    // Define styles
    $thinBorderStyle = [
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_THIN
            ]
        ]
    ];

    $boldBorderStyle = [
        'borders' => [
            'allborders' => [
                'style' => PHPExcel_Style_Border::BORDER_MEDIUM
            ]
        ]
    ];

    // ===================== Report 1 =====================
    $objPHPExcel->getActiveSheet()->setTitle('Report 1'); 
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    $objPHPExcel->getActiveSheet()->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2', "CBC Report to Count how many\nvehicles filled in the plant");
    $objPHPExcel->getActiveSheet()->getStyle('C2')->getAlignment()->setWrapText(true);
    $objPHPExcel->getActiveSheet()->getStyle('C2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle('C2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);


    $objPHPExcel->getActiveSheet()->getStyle('C2')->applyFromArray($boldBorderStyle);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', 'S.no');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C3', 'VRN');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D3', 'Plant Exit Time');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3', 'Plant Name');

    $objPHPExcel->getActiveSheet()->getRowDimension('2')->setRowHeight(40);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(13);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(24);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(24);

    $row = 4;
    $sno = 0;
    $vehicle_count = 0;
    $finalData = [];
    foreach ($obj_arr as $obj) {
        $vehicle_id = $vehicle_id_arr[$vehicle_count++];
        $body = get_Hydrant_report1($connection_tracking, $vehicle_id, $st, $et, $dates, $plant);
        var_dump($body);
        die;
        // print_r($body[$vehicle_id]);
        if(isset($body[$vehicle_id])){
            $details = getVehicleDetails($connection_crm, $obj);
            foreach($body[$vehicle_id] as $data){
                $finalData[] = [
                "s.no" => $sno++,
                "VRN" => $details['REG'],
                "plant_exit_time" => $data['plant_exit_time'],
                "Hydrant" => $data['Hydrant'],
                ];
            }
        }        
    }
    // exit;
    foreach ($finalData as $entry) {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $sno);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $entry['VRN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $entry['plant_exit_time']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, $entry['Hydrant']);
        $row++;
    }

    // Borders for Report 1
    $lastDataRow = $row - 1;
    $objPHPExcel->getActiveSheet()->getStyle("B3:E$lastDataRow")->applyFromArray($thinBorderStyle);

    // ===================== Report 2 =====================
    $sheet2 = $objPHPExcel->createSheet(); 
    $sheet2->setTitle('Report 2'); 
    $sheet2->getStyle("A1")->getFont()->setSize(24);
    $sheet2->getStyle('A1:F2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

    $sheet2->setCellValueExplicit('C2', "CBC Report to get the count of How many vehicle filled in the\nwater hydrant plant");
    $sheet2->getStyle('C2')->getAlignment()->setWrapText(true);
    $sheet2->getStyle('C2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet2->getStyle('C2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $sheet2->getStyle('C2')->applyFromArray($boldBorderStyle);

    $sheet2->setCellValueExplicit('B3', 'S.no');
    $sheet2->setCellValueExplicit('C3', 'VRN');
    $sheet2->setCellValueExplicit('D3', 'Plant Exit Time');
    $sheet2->setCellValueExplicit('E3', 'Times');

    $sheet2->getRowDimension('2')->setRowHeight(40);
    $sheet2->getColumnDimension('B')->setWidth(13);
    $sheet2->getColumnDimension('C')->setWidth(40);
    $sheet2->getColumnDimension('D')->setWidth(24);
    $sheet2->getColumnDimension('E')->setWidth(24);

    $row = 4;
    $sno = 0;
    $totalEntries = 0;
    $vehicle_count = 0;
    $finalData = [];
    foreach ($obj_arr as $obj) {
        $details = getVehicleDetails($connection_crm, $obj);
        $vehicle_id = $vehicle_id_arr[$vehicle_count++];
        $body = get_locations($connection_tracking, $vehicle_id, $st, $et, $dates, $plant, $plot);
        $entryCount = 1;
        if(isset($body[$vehicle_id])){
            foreach($body[$vehicle_id] as $data){
                $finalData[] = [
                "s.no" => $sno++,
                "VRN" => $details['REG'],
                "plant_exit_time" => $data['plant_exit_time'],
                ];
            }
        }        
    }

    foreach ($finalData as $entry) {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B' . $row, $sno);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $row, $entry['VRN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $row, $entry['plant_exit_time']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E' . $row, $entryCount);
        $row++;
    }

    // Total row in Report 2
    $sheet2->setCellValueExplicit('C' . $row, "Total times vehicle filled in hydrant");
    $sheet2->setCellValueExplicit('E' . $row, $totalEntries);

    // Borders for Report 2
    $lastDataRow = $row - 1;
    $sheet2->getStyle("B3:E$lastDataRow")->applyFromArray($thinBorderStyle);     // Data rows
    $sheet2->getStyle("C$row:E$row")->applyFromArray($boldBorderStyle);         // Total row

    // Set Report 1 as default active sheet
    $objPHPExcel->setActiveSheetIndex(0);

    // Output the file
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $filename = 'HydraPlant Report.xlsx';
                // exit;

    ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="'. $filename .'"');
    header('Cache-Control: max-age=0');
    $objWriter->save('php://output');
    exit;
}

else if($type == 'alertReport')
{
    $report = '';
     $st = filter($_POST['st']);
     $et = filter($_POST['et']);
    $vehicle_id = filter($_POST['vehicle_id']);
       
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->mergeCells('A1:H1');
    $objPHPExcel->getActiveSheet()->mergeCells('A2:H2');
    $objPHPExcel->getActiveSheet()->getStyle('A1:H2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setSize(24);
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetX(10);    
    // $objPHPExcel->getActiveSheet()->getStyle("A1")->setOffsetY(5);
    
    
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A1',  "Plot Assigned Alert Report");
    
    //<--------------------   Heading center -----------------------------------> 
    
    // $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setIndent(1);
    $objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);


    // Total value
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A3',  'Report For');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B3', date("d-F-Y h:i:s", strtotime($st)).' - '.date("d-F-Y h:i:s", strtotime($et)));
    $objPHPExcel->getActiveSheet()->getStyle("A3:A4")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("C3:C4")->getFont()->setBold(true);

    $body = get_alert_report($connection_crm,$vehicle_id,$st,$et);
    // $objPHPExcel->getActiveSheet()->mergeCells('A8:H8');
    
    // $objPHPExcel->getActiveSheet()->getStyle("A12:H2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A8:C8")->getFont()->setBold(true);

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A8',  'Vehicle Number');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B8',  'Plot Name');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C8',  'Alert Entry Time');

    $row = 9;
    if(count($body)>0){
      foreach($body as $body){
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$row,  $body["vehiclenumber"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$row,  $body["zonename"]);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$row,  $body["alertentrytime"]);
        $row++;
      }       
    }

    $objPHPExcel->getActiveSheet()->getRowDimension('1')->setRowHeight(100);
    $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(17);
    $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(17);
    $gdImage = ImageCreateFromPng('./assets/images/download.png');
    $objDrawing = new PHPExcel_Worksheet_MemoryDrawing();
    $objDrawing->setName('Sample image');
    $objDrawing->setDescription('Sample image');
    $objDrawing->setImageResource($gdImage);
    $objDrawing->setHeight(120);
    $objDrawing->setCoordinates('A1');
    $objDrawing->setResizeProportional(true);
    $objDrawing->setOffsetX(18);    
    $objDrawing->setOffsetY(0);
  
    $objDrawing->setRenderingFunction(PHPExcel_Worksheet_MemoryDrawing::RENDERING_JPEG);
    $objDrawing->setMimeType(PHPExcel_Worksheet_MemoryDrawing::MIMETYPE_DEFAULT);

    $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());


  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
  $filename = 'Alert Report.xlsx';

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
else if ($type == 'custom_one_page_report')
{
  $objPHPExcel = new PHPExcel();
  ini_set('display_errors', 1);
  ini_set('display_startup_errors', 1);
  error_reporting(E_ALL);
  error_reporting(E_ALL);
  error_reporting(1);
  ini_set('error_reporting', E_ALL);
  $report = '';
  // $objectids = filter($_POST['objectids']);
  // $obj_arr = explode(",", $objectids);

  $mileages = array();
  $st = filter($_POST['st']);
  $et = filter($_POST['et']);

  //yeah change
  $s = explode(" ",$st);               
  $e = explode(" ",$et);

  $obj_arr = $_POST['objectids'];
  $obj_arr = explode(",", $obj_arr);
  $vehicle_id_arr = $_POST['vehicle_id']; 
  $vehicle_id_arr = explode(",", $vehicle_id_arr);

  $dates = getBetweenDates($s[0], $e[0]);
  // var_dump($e);
  // die;
 
  $distance_total = 0.0;
  $fuel_burn_total = 0.0;
  $fuel_cost_total = 0.0;
  
  $fuel_prices = get_fuel_prices($connection_crm,$st);
  // require('excel_writer.class.php');
  $fname='One Page Report.xls';
  $header1 = [ 'Date' => 'string',
               'Mileage (km)' => 'string',
               'Fuel Burned' => 'string',
               'Fuel Cost' => 'string',
              ];

 
  $vehicle_count=0;
  // $vehicle_id = filter($_POST['vehicle_id']);
  // $vehicle_id_arr = explode(",", $vehicle_id);
  $count=0;
  $objPHPExcel = new PHPExcel();
  // $objPHPExcel->setActiveSheetIndex(0);
 

  
  $styleArray = array(
      'borders' => array(
          'outline' => array(
              'style' => PHPExcel_Style_Border::BORDER_THIN,
          ),
      ),
  );



 
  

  foreach ($obj_arr as $obj)
  {
    $vehicle_id = $vehicle_id_arr[$vehicle_count];
    $details = getVehicleDetails_V_ID($connection_crm,$vehicle_id);

    
    // var_dump($details);
    // die;
  
    $vehicle_count+=1;

    $fuel_avg_array = get_fuel_avg_VID($connection_crm,$vehicle_id);

    
    $fuel_avg=1;
    $fuel_type='';
    if($fuel_avg_array["petrol"] != 0)
    {
      $fuel_avg = $fuel_avg_array["petrol"];
      $fuel_type='petrol';
    }
    else if($fuel_avg_array["cng"]!=0)
    {
      $fuel_avg=$fuel_avg_array["cng"];
      $fuel_type='cng';
    }
    else
    {
      $fuel_avg = $fuel_avg_array["diesel"];
      $fuel_type='diesel';
    }
    $fuel_prices = get_fuel_prices($connection_crm,$st);
    // var_dump($dates);
    // die;
   
    // $body = getCustomReport_Excel($connection_tracking, $obj , $st,$et,$vehicle_id , $dates);
    $start = (date("Y-m-d", strtotime($st)));
    $end = (date("Y-m-d", strtotime($et)));
    $ch = curl_init('http://192.168.20.244:999/one_pages_report?vehicle_id='.$vehicle_id.'&start='.$start.'&end='.$end);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $apiResponse = curl_exec($ch);
    curl_close($ch);

    $body = json_decode($apiResponse, true);
    $objPHPExcel->createSheet();
    $objPHPExcel->setActiveSheetIndex($count);
    $objPHPExcel->getActiveSheet()->setTitle($details['REG']); 

    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A2',  'REG #');
    $objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B2',  $details['REG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C2',  'Engine #');
    $objPHPExcel->getActiveSheet()->getStyle("C2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D2',  $details['ENG']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E2',  'Make & Model');
    $objPHPExcel->getActiveSheet()->getStyle("E2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F2',  $details['MAKE']." & ".$details['MODEL']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G2',  'DOI');
    $objPHPExcel->getActiveSheet()->getStyle("G2")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H2',  $details['DOI']->format("d-m-Y"));
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E3',  'User Name');
    $objPHPExcel->getActiveSheet()->getStyle("E3")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F3',  $details['FatherName']);
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('A5',  'Date');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('B5', 'Day');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('C5',  '1st Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('D5',  'Location');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('E5',  'Last Ignition On (Time)');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('F5',  'Location');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('G5',  'Mileage');
    $objPHPExcel->getActiveSheet()->setCellValueExplicit('H5',  'Major Area');
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle("A5:H5")->applyFromArray($styleArray);
    $count+=1;
    $total_distance=0;
    $data_count=6;
    
    
    if ($body == null)
    {
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, $details['CN']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, $details['REG']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, '-');
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  0,PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  '-');
    }
    else
    {

      foreach($body as $t => $t_val) {
        if ($t_val['f_ign'] == '' || $t_val['f_ign'] == null)
          {
              $f_ign = '';
          }
          else {
              $f_ign = date('h:i A', strtotime($t_val['f_ign']));
          }
          if ($t_val['l_ign'] == '' || $t_val['l_ign'] == null)
          {
              $l_ign = '';
          }
          else {
              $l_ign = date('h:i A', strtotime($t_val['l_ign']));
          }
        $area = is_array($t_val['area'] ?? null)
          ? implode(', ', $t_val['area'])
          : ($t_val['area'] ?? '');

        $objPHPExcel->getActiveSheet()->setCellValueExplicit('A'.$data_count, date('j', strtotime($t_val['date'])));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('B'.$data_count, date('l', strtotime($t_val['date'])));
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('C'.$data_count, $f_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, $t_val['f_location']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count, $l_ign);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('F'.$data_count,  $t_val['l_location']);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('G'.$data_count,  $t_val['dis'],PHPExcel_Cell_DataType::TYPE_NUMERIC);
        $objPHPExcel->getActiveSheet()->setCellValueExplicit('H'.$data_count,  $area);
        $total_distance += $t_val['dis'];
        $data_count+=1;

      }
      $data_count+=1;
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('D'.$data_count, 'Total Distance');
      $objPHPExcel->getActiveSheet()->getStyle('D'.$data_count)->getFont()->setBold(true);
      $objPHPExcel->getActiveSheet()->setCellValueExplicit('E'.$data_count,  $total_distance,PHPExcel_Cell_DataType::TYPE_NUMERIC);


      
    }
  
  }
  // Assuming $objPHPExcel has multiple sheets and you want to set a specific active sheet
  $objPHPExcel->setActiveSheetIndex(0); // Change 0 to the index of the sheet you want to be active

  $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
  $filename = 'One_page_report.xlsx'; // Removed spaces from filename

  // Clear any previously buffered output
  ob_end_clean();

  // Set headers for file download
  header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
  header('Content-Disposition: attachment;filename="'.$filename.'"');
  header('Cache-Control: max-age=0');

  $objWriter->save('php://output');
  exit();
}


?>