<?php
require_once('../database.php');
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$dbhandle = crm_connection();

$datekey = $_GET['date'] ?? '';
$revenueid = $_GET['revenueid'] ?? '';

// echo $datekey;
// echo " ".$revenueid;
// die;
$sql = "
IF EXISTS (SELECT 1 FROM plot_assigned WHERE datekey = ?)
BEGIN
    UPDATE plot_assigned
    SET revenueid = 
        CASE 
            WHEN revenueid IS NULL OR revenueid = '' THEN ?
            ELSE CAST(revenueid AS VARCHAR(100)) + ',' + ?
        END
    WHERE datekey = ?
END
ELSE
BEGIN
    INSERT INTO plot_assigned (datekey, revenueid)
    VALUES (?, ?)
END
";

$params = [
    $datekey,      // exists check
    $revenueid,    // if empty, set
    $revenueid,    // if not empty, append
    $datekey,      // update where
    $datekey,      // insert datekey
    $revenueid     // insert revenueid
];

$stmt = sqlsrv_query($dbhandle, $sql, $params);

if ($stmt) {
    echo json_encode(['status'=>true, "message"=>"Updated Successfully"]);
} else {
    echo json_encode(['status'=>false, "message"=>"Updation Failed", 'error'=>sqlsrv_errors()]);
}

?>
