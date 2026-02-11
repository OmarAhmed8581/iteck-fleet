<?php 
require_once('../database.php'); 
header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$expenseid = $_POST['expenseid'];

if (!$expenseid) {
    echo json_encode(['status' => FALSE, 'message' => 'No expense ID provided']);
    die;
}

$dbhandle = crm_connection();
$connection_tracking = track_connection();

// Step 1: Retrieve the file path (invoice) for the given expense ID
$sql_select = "SELECT invoicedocument FROM [Tracking].[dbo].[VehicleExpense] WHERE expenseid = ?";
$params = [$expenseid];
$stmt_select = sqlsrv_query($connection_tracking, $sql_select, $params);

if ($stmt_select === false || sqlsrv_has_rows($stmt_select) === false) {
    echo json_encode(['status' => FALSE, 'message' => 'Expense ID not found']);
    die;
}

$row = sqlsrv_fetch_array($stmt_select, SQLSRV_FETCH_ASSOC);
$file_path = $row['invoicedocument'];  // The path to the invoice file

// Step 2: Delete the file if it exists
if (!empty($file_path) && file_exists($file_path)) {
    if (!unlink($file_path)) {
        echo json_encode(['status' => FALSE, 'message' => 'Failed to delete the file']);
        die;
    }
}

// Step 3: Delete the record from the database
$sql_delete = "DELETE FROM [Tracking].[dbo].[VehicleExpense] WHERE expenseid = ?";
$stmt_delete = sqlsrv_query($connection_tracking, $sql_delete, $params);

if ($stmt_delete === false) {
    echo json_encode(['status' => FALSE, 'message' => 'Failed to delete expense record']);
    die;
}

// Step 4: Return success response
echo json_encode(['status' => TRUE, 'message' => 'Expense and file deleted successfully']);

sqlsrv_free_stmt($stmt_select);
sqlsrv_free_stmt($stmt_delete);
sqlsrv_close($connection_tracking);
?>
