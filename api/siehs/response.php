<?php

function success($data, $code = 200){
    echo json_encode(['success' => true, 'code' => $code ,"data" => $data], JSON_UNESCAPED_UNICODE);
    exit;
}


function error($message, $code = 400){
    http_response_code($code);
    echo json_encode(['success' => false,'code' => $code, "error" => $message], JSON_UNESCAPED_UNICODE);
    exit;

}