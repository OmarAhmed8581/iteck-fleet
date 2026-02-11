<?php  

include('database.php');
include('func.php');

// include('html2pdf.php');
// require_once 'dompdf/autoload.inc.php';
// var_dump($connection);
// phpinfo();
// print_r(get_loaded_extensions());
// die;
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);

// $objid = filter($_GET['objid']);

// $fuel_prices = get_fuel_prices($connection_crm);
// // echo "<br>";
// $fuel_avg = get_fuel_avg($connection_crm,$objid );
// // echo "<br>";
// $mileages = get_daywise_mileage($connection_tavl,$objid ,'2021-12-01 00:00:00','2021-12-31 23:59:59');
// foreach($mileages as $x => $x_value) {
//   echo "" . $x . "," . round($x_value,2)."Km,".round(($x_value/$fuel_avg['petrol']),2)."ltrs,Rs.".round(($x_value/$fuel_avg['petrol'])*$fuel_prices['petrol'],2);
//   echo "<br>";
// }


// getEventsReport($connection_tavl,'36658','2021-12-30 00:00:00','2021-12-30 23:59:59');
// getOverspeedingReport($connection_tavl,'36658','2021-12-30 00:00:00','2021-12-30 23:59:59','30');
// die;
$response = array();
// var_dump($_GET);
if (isset($_GET['id']) && isset($_GET['pwd']) && isset($_GET['lat']) && isset($_GET['lng']))
{

    try {
          $reponse = array();
              $id = filter($_GET['id']);
              $pwd = filter($_GET['pwd']);
              $lat = filter($_GET['lat']);
              $lng = filter($_GET['lng']);

              $login  = login($connection_crm,$id,$pwd);
              

              if ($login != NULL)
              {
                  $vehicles = get_vehicle_list($connection_crm,$login);
                 
                  foreach ($vehicles as $vehicle) 
                  {
                    $loc = get_vehicle_loc($connection_tracking,$vehicle[2]);
                    $detail = getVehicleDetails($connection_crm,$vehicle[2]);
                    $time = null;
                    if($loc['GpsTime']!=null){
                      $time = $loc['GpsTime']->format('Y-m-d H:i:s');
                    }
                    array_push($response, [
                      'Distance'=>getDistance($lat,$lng,$loc['Y'],$loc['X']),
                      // 'VRN'=>$detail['REG'],
                      'VRN'=>$vehicle[1],
                      'Lat'=>$loc['Y'],
                      'Lng'=>$loc['X'],
                      'Angle'=>$loc['Angle'],
                      'Speed'=>$loc['Speed'],
                      'Time'=>$time,
                      
                      'Ign'=>$loc['Ignition'],
                      'Color'=>$detail['COLOR'],'Make'=>$detail['MAKE'],'Model'=>$detail['MODEL']
                    ]);
                    // var_dump(get_vehicle_loc($connection_tavl,$vehicle));

                    

                  }
                  header('Content-type: application/json');
                    echo json_encode($response);
              }
              else
              {
                header('Content-type: application/json');
                $response['Status']='Failure';
                $response['Reason']='Invalid Id or Password';
                echo json_encode($response);
             }
        }

    //catch exception
    catch(Exception $e) {
      echo 'Message: ' .$e->getMessage();
    }
 
    
}
else
{
  header('Content-type: application/json');
  $response['Status']='Failure';
  $response['Reason']='Not enough parameter';
  echo json_encode($response);
}
?>  