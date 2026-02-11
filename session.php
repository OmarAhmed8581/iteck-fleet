<?php
header('Access-Control-Allow-Origin: *');
ini_set('session.gc_maxlifetime', 3600);
session_start();

// require_once('connection.php'); 
// require_once('database.php'); 


$data=array();
$group_id=0;
if(array_key_exists('username',$_SESSION)){



    if(!$_SESSION["username"] && !$_SESSION["FleetId"]) {
        $data['FleetId'] = "";
        $data['username'] = "";
        $data['status'] = false;
    }
    else{
        
        $data['FleetId'] = $_SESSION["FleetId"];
        $data['Report'] = $_SESSION["Report"];
        $data['username'] = $_SESSION["username"];
        $data['decson'] = $_SESSION["decson"];
        $data['sector'] = $_SESSION["sector"];
        $data['GroupLimit'] = $_SESSION["GroupLimit"];
        $data['FleetuserEnable'] = $_SESSION["FleetuserEnable"];
        $data['status'] = true;
       

    }
}
else{
    $data['FleetId'] = "";
    $data['username'] = "";
    $data['status'] = false;
}

echo json_encode($data);












?>