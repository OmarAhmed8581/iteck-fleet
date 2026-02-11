<?php

function validat_api_key() {
    $headers = getallheaders();
    $key = $headers['Authorization'] ?? '';

    if ($key !== 'Bearer ' . API_KEY){
        http_response_code(401);
        echo json_encode(["success" => false, "error" => "INVALID_API_KEY"]);
        exit;
    }
}