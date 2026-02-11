<?php

function get_movement_track_API($objectid,$st,$et,$vehicle_id,$dates){

    $fastapi_url = "http://192.168.20.244/movement_track";
    $params = http_build_query([
        'object_id' => $objectid,
        'start_time' => $st,
        'end_time' => $et,
        'vehicle_id' => $vehicle_id,
        'dates' => json_encode($dates)
    ]);
    
    $response = file_get_contents($fastapi_url . '?' . $params);
    $body = json_decode($response, true);

    return $body;
}


?>