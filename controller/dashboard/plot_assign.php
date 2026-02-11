<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$date = date('Y-m-d'); 
$type = $_POST['type'];

if($type == 'add'){
$revenue_ids = $_POST['revenue_ids'] ?? ''; 

if (empty($revenue_ids)) {
    echo json_encode(['status' => 'error', 'message' => 'Revenue_ids are required']);
    exit;
}

$revenueArray = array_map('trim', explode(',', $revenue_ids));

$filePath = 'plot_assign.json';
if (file_exists($filePath)) {
    $json = file_get_contents($filePath);
    $data = json_decode($json, true);
    if (!is_array($data)) $data = [];
} else {
    $data = [];
}

$data[$date] = $revenueArray;

file_put_contents($filePath, json_encode($data, JSON_PRETTY_PRINT));

echo json_encode(['status' => 'success', 'message' => 'Plot assigned successfully']);

}else if ($type == 'get') {
    $filePath = 'plot_assign.json';
    if (file_exists($filePath)) {
        $json = file_get_contents($filePath);
        $data = json_decode($json, true);
        if (!is_array($data)) $data = [];
    } else {
        $data = [];
    }

    echo json_encode(['status' => 'success', 'data' => $data[$date] ?? []]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid type']);
}
?>