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
ini_set('max_execution_time', '3600');
session_start();
date_default_timezone_set("Asia/Karachi");
$date1 = date("y-m-d H:i:s");

if(!array_key_exists('date1',$_SESSION)){
    $_SESSION["date1"] = $date1;

        $response = array();
        // var_dump($_GET);
        if (isset($_GET['id']) && isset($_GET['pwd']) && isset($_GET['Veh_Reg']))
        {

            try {
                        $reponse = array();
                    $id = filter($_GET['id']);
                    $pwd = filter($_GET['pwd']);
                    $Veh_Reg = $_GET['Veh_Reg'];
                    //   echo $Veh_Reg;
                    //   die;
                    //   $lat = filter($_GET['lat']);
                    //   $lng = filter($_GET['lng']);

                    $login  = login($connection_crm,$id,$pwd);

                    if ($login != NULL)
                    {
                            $vehicle = check_vehicle_list($connection_crm,$login,$Veh_Reg);

                            if($vehicle!=Null){

                                

                                // print_r($vehicle);
                                // die;
                            
                                $loc = get_vehicle_loc($connection_tracking,$vehicle[0][2]);
                                // print_r($loc);
                                // die;
                                $detail = getVehicleDetails($connection_crm,$vehicle[0][2]);
                                $time = null;
                                if($loc['GpsTime']!=null){
                                $time = $loc['GpsTime']->format('Y-m-d H:i:s');
                                }
                                $data=array();
                                array_push($data, [
                                'VRN'=>$vehicle[0][1],
                                'Lat'=>$loc['Y'],
                                'Lng'=>$loc['X'],
                                'Angle'=>$loc['Angle'],
                                'Speed'=>$loc['Speed'],
                                'Time'=>$time, 
                                'Ign'=>$loc['Ignition'],
                                'Color'=>$detail['COLOR'],'Make'=>$detail['MAKE'],'Model'=>$detail['MODEL']
                                ]);
                                

                            
                                header('Content-type: application/json');
                                $response['Success']=TRUE;
                                $response['Data']=$data;
                                echo json_encode($response);
                            }
                            else{
                                header('Content-type: application/json');
                                $response['Success']=FALSE;
                                $response['Reason']='Vehicle Not Found';
                                echo json_encode($response);
                            }
                    }
                    else
                    {
                        header('Content-type: application/json');
                        $response['Success']=FALSE;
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
        $response['Success']=FALSE;
        $response['Reason']='Not enough parameter';
        echo json_encode($response);
        }
}
else{
    
  $date2 = $_SESSION["date1"];
 
  $timestamp1 = strtotime($date1);
  $timestamp2 = strtotime($date2);
  $diff = $timestamp1 - $timestamp2;
  if($diff >= 60){
    $_SESSION["date1"] = $date1;
    $response = array();
    // var_dump($_GET);
    if (isset($_GET['id']) && isset($_GET['pwd']) && isset($_GET['Veh_Reg']))
    {

        try {
                $reponse = array();
                $id = filter($_GET['id']);
                $pwd = filter($_GET['pwd']);
                $Veh_Reg = $_GET['Veh_Reg'];
                //   echo $Veh_Reg;
                //   die;
                //   $lat = filter($_GET['lat']);
                //   $lng = filter($_GET['lng']);

                $login  = login($connection_crm,$id,$pwd);

                if ($login != NULL)
                {
                        $vehicle = check_vehicle_list($connection_crm,$login,$Veh_Reg);

                        if($vehicle!=Null){

                            

                            // print_r($vehicle);
                            // die;
                        
                            $loc = get_vehicle_loc($connection_tracking,$vehicle[0][2]);
                            // print_r($loc);
                            // die;
                            $detail = getVehicleDetails($connection_crm,$vehicle[0][2]);
                            $time = null;
                            if($loc['GpsTime']!=null){
                            $time = $loc['GpsTime']->format('Y-m-d H:i:s');
                            }
                            $data=array();
                            array_push($data, [
                            'VRN'=>$vehicle[0][1],
                            'Lat'=>$loc['Y'],
                            'Lng'=>$loc['X'],
                            'Angle'=>$loc['Angle'],
                            'Speed'=>$loc['Speed'],
                            'Time'=>$time, 
                            'Ign'=>$loc['Ignition'],
                            'Color'=>$detail['COLOR'],'Make'=>$detail['MAKE'],'Model'=>$detail['MODEL']
                            ]);
                            

                        
                            header('Content-type: application/json');
                            $response['Success']=TRUE;
                            $response['Data']=$data;
                            echo json_encode($response);
                        }
                        else{
                            header('Content-type: application/json');
                            $response['Success']=FALSE;
                            $response['Reason']='Vehicle Not Found';
                            echo json_encode($response);
                        }
                }
                else
                {
                    header('Content-type: application/json');
                    $response['Success']=FALSE;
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
    $response['Success']=FALSE;
    $response['Reason']='Not enough parameter';
    echo json_encode($response);
    }

  }
  else{
    header('Content-type: application/json');
    $response['Success']=FALSE;
    $response['Reason']='Time Limit Exceeded!';
    echo json_encode($response);
  }
}
?>  