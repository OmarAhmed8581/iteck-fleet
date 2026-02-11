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
ini_set('error_reporting', E_ALL);
ini_set('error_reporting', E_ALL);
ini_set('max_execution_time', '3600');
ini_set('memory_limit', 2048000000); 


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
if (isset($_GET['engine']) && isset($_GET['chassis']) && isset($_GET['st']) && isset($_GET['et']))
{

    try {
          $reponse = array();
              $engine = filter($_GET['engine']);
              $chassis = filter($_GET['chassis']);
              $st = filter($_GET['st']);
              $et = filter($_GET['et']);

              $s = explode(" ",$st);               
                $e = explode(" ",$et);


                $dates = getBetweenDates($s[0], $e[0]);
                

                if(count($dates)>33){
                  echo "At least less then 7 days data should be fetch";
                  die;
                }

                $dates=tablecheck($connection_tracking,$dates,"Tracking");

                $vehicle_id  = getVehicle($connection_crm,$engine,$chassis);
                // var_dump($dates);
                // var_dump($vehicle_id);
                // die;

              

              if ($vehicle_id != NULL)
              {
                  // $vehicle_id = get_vehicle_id($connection_crm,$objectId['objectId']);
                 
                  $response = get_daywise_mileage($connection_tracking,$vehicle_id['V_ID'],$st,$et,$dates,$vehicle_id['V_ID']);
                  
                    

                  
                  header('Content-type: application/json');
                    echo json_encode($response);
              }
              else
              {
                header('Content-type: application/json');
                $response['Status']='Failure';
                $response['Reason']='Vehicle Not Found';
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