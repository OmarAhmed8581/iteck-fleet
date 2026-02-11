<?php
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="Movement_Report.pdf"');
header('Cache-Control: max-age=0');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use Mpdf\Mpdf;
use setasign\Fpdi\PdfReader\Page;
// var_dump($_POST);
// die;
// $jsonData1 = file_get_contents("php://input");
// file_put_contents("debug.log", "Received JSON: " . $jsonData1 . "\n", FILE_APPEND); // Debugging

$data = json_decode($_POST['data'], true);

// var_dump($data);
// die;
// if (!$data) {
//     file_put_contents("debug.log", "JSON Decoding Failed\n", FILE_APPEND);
//     die("Error: Invalid JSON received");
// }
// var_dump($data);
// die;

require_once __DIR__ . '/vendor/autoload.php';
$mpdf = new \Mpdf\Mpdf([
'margin_top' => 45,
'margin_left' => 1,
'margin_right' => 1,
'default_font' => 'sans-serif',
'margin_header' => 0,
]);

// // Load and apply CSS correctly
$style = file_get_contents('style.css');
$date = date('l, d F, Y');
list($start, $end) = explode(' - ', $data['duration']);
$startDate = DateTime::createFromFormat('m/d/Y h:i A', trim($start));
$endDate = DateTime::createFromFormat('m/d/Y h:i A', trim($end));
$formattedStart = $startDate->format('d-F-Y h:i A');
$formattedEnd = $endDate->format('d-F-Y h:i A');

$mpdf->WriteHTML('<style>' . $style . '</style>', \Mpdf\HTMLParserMode::HEADER_CSS);
$mpdf->SetHTMLHeader('<div class="flex-container" style="margin-top:500px;">
    <div class="flex-item-left">
        <img src="./assets/Images/download.png" alt="" width="150" />
    </div>
    <div class="flex-item-center">
        <p>Report Generated On ' . $date . '</p>
        <h4>Consolidated Report</h4>
    </div>
    <div class="flex-item-right">
        <img src="./assets/Images/download 1.png" alt="" width="150" />
    </div>
</div>
');
// var_dump($_POST);
// die;

$mpdf->AddPage('L');
$mpdf->WriteHTML('
<!DOCTYPE html>
<html lang="en">
  <head>  
    <title>Movement Report</title>
  </head>
  <body>
    <div class="container">
      <div class="report-container">
        <p class="report">
          Report For: <span>'.$formattedStart.' - '.$formattedEnd.'</span>
        </p>
        <div class="row">
          
          <div class="box">
            <span class="total">
              Total Vehicles <br/><span class="price">'.$data['Total Distance'].'</span>           
              <div class="empty_space"><img src="./assets/images/icon/car.png" alt="" class="icon" /></div>
            </span>
          </div>

          <div class="box">
            <span class="total">
              Total Distance<br/><span class="price" >'.$data['Vehicle Count'].'</span>
              <div class="empty_space"><img src="./assets/images/icon/mileage.png" alt="" class="icon" /></div>
            </span>
          </div>
          
        </div>
        
      </div>
    </div>
  </body>
</html>');




// **Process vehicle data in chunks**
foreach ($data['data'] as $vehicleId => $jsonData) {
  $vehicles = $jsonData;
  // var_dump($data);

  $html = '
        <div class="row">
          <div class="box2">
            <span class="model">
              Vehicle # '.$vehicles['Reg'].' <br/><span class="model1">Engine # '.$vehicles['Engine'].'</span>
            </span>
          </div>
          <div class="box2">
            <span class="model">
              Make: '.$vehicles['Make'].' <br/><span class="model1">Chassis # '.$vehicles['Chassis'].'</span>
            </span>
          </div>
          <div class="box2">
            <span class="model">
              Model: '.$vehicles['Model'].' <br/><span class="model1">Year '.$vehicles['Color'].' </span>
            </span>
          </div>
          <div class="box2">
            <span class="model">
            Color: '.$vehicles['Color'].'  <br/> 
            </span>
          </div>
        </div>
        <div class="row">
          <div class="box">
            <span class="total">
              Distance<br/><span class="price">'.$vehicles['distance'].'</span>
                <div class="empty_space2"><img src="./assets/images/icon/mileage.png" alt="" class="icon" /></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Max Speed<br/><span class="price">'.$vehicles['max_speed'].'</span>
              <div class="empty_space2"><img src="./assets/images/icon/maxspeed.png" alt="" class="icon" /></div>
            </span>
          </div>
          <div class="box">
            <span class="total">
              Average Speed<br/><span class="price">'.$vehicles['avg_speed'].'</span>            
              <div class="empty_space2"><img src="./assets/images/icon/maxspeed.png" alt="" class="icon"/></div>
            </span>
          </div>
        </div>

        <table border="0" cellspacing="0" cellpadding="5" width="100%">
          <thead>
            <tr>
                <th>Date<br/><span class="span">dd/mm/yy</span></th>
                <th>First Ignition<br/><span class="span">hh:mm:ss</span></th>
                <th>Last Ignition<br/><span class="span">hh:mm:ss</span></th>
                <th>First Location </th>
                <th>Last Location </th>
                <th>Stop Duration<br/><span class="span">hh:mm:ss</span></th>
                <th>Movement Duration<br/><span class="span">dd:hh:mm:ss</span></th>
                <th>Avg Speed<br/><span class="span">km/hr</span></th>
                <th>Max Speed<br/><span class="span">km/hr</span></th>
                <th>Distance<br/><span class="span">km</span></th>
            </tr>
          </thead>
          <tbody>';

  // **Write each row separately to avoid large memory usage**
  foreach ($vehicles['data'] as $vehicle) {
  //  var_dump($vehicles);
  // die;
      $html .= '<tr>
                  <td>' . htmlspecialchars($vehicle['Date']) . '</td>
                  <td>' . htmlspecialchars($vehicle['First Ignition']) . '</td>
                  <td>' . htmlspecialchars($vehicle['Last Ignition']) . '</td>
                  <td>' . htmlspecialchars($vehicle['First location']) . '</td>
                  <td>' . htmlspecialchars($vehicle['last location']) . '</td>
                  <td>' . htmlspecialchars($vehicle['stop Duration']) . '</td>
                  <td>' . htmlspecialchars($vehicle['Movement Duration']) . '</td>
                  <td>' . htmlspecialchars($vehicle['Avg Speed']) . '</td>
                  <td>' . htmlspecialchars($vehicle['Max Speed']) . '</td>
                  <td>' . htmlspecialchars($vehicle['Distance']) . '</td>
                </tr>';

                

      // **Write rows in chunks (prevents large HTML errors)**
      if (strlen($html) > 8000000000) { 
          $html .= '</tbody></table>';
          $mpdf->WriteHTML($html);
          $html = '<table border="1" cellspacing="0" cellpadding="5" width="100%"><tbody>';
      }
  }

  $html .= '</tbody></table><pagebreak />';
  
  // **Write smaller chunks to mPDF**
  $mpdf->WriteHTML($html);
}

$mpdf->Output();
