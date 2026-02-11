<?php

include('database.php');
include('func.php');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Access-Control-Allow-Origin, Accept");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_reporting(E_ALL);
error_reporting(1);
ini_set('error_reporting', E_ALL);


if (isset($_GET['engine']) && isset($_GET['chassis']) && isset($_GET['st']) && isset($_GET['et']))
{

    try {
          $reponse = array();
              $engine = filter($_GET['engine']);
              $chassis = filter($_GET['chassis']);
              $st = filter($_GET['st']);
              $et = filter($_GET['et']);

              $vehicle_details  = getVehicle($connection_crm,$engine,$chassis);

              if ($vehicle_details != NULL)
              {
                  $response = getEventsLog($connection_tavl,$vehicle_details['objectId'],$st,$et);
                  header('Content-type: application/json');
                  ob_clean();
                  echo json_encode($response, JSON_FORCE_OBJECT);
                  die();
              }
              else
              {
                header('Content-type: application/json');
                $response['Status']='Failure';
                $response['Reason']='Vehicle Not Found';
                ob_clean();
                echo json_encode($response, JSON_FORCE_OBJECT);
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