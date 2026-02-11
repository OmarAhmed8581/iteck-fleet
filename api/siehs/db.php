<?php
require_once 'config.php';

function db() {
       $connectionInfo = [
        "Database" => DB_DATABASE,
        "UID"      => DB_USERNAME,
        "PWD"      => DB_PASSWORD,
    ];


    $conn = sqlsrv_connect(DB_SERVER, $connectionInfo);

    if(!$conn){
        http_response_code(500);
        echo json_encode(["success" => false, "error" => "DB_CONNECTION_ERROR"]);
        exit;
    }

    return $conn;
}