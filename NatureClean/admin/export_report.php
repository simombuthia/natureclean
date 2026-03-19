<?php
session_start();
include("../config/db.php");

// Verify admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("HTTP/1.1 403 Forbidden");
    die("Access denied. Admin privileges required.");
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment;filename=waste_report_' . date('Y-m-d') . '.csv');

$output = fopen("php://output", "w");

// Add BOM for UTF-8 CSV compatibility
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, array('ID', 'User', 'Waste Type', 'Quantity', 'Location', 'Date'));

// Use prepared statement to fetch all waste records
$result_stmt = mysqli_prepare($conn, "
    SELECT waste_records.id, users.fullname, waste_records.waste_type, 
           waste_records.quantity, waste_records.location, waste_records.date
    FROM waste_records
    JOIN users ON waste_records.user_id = users.id
    ORDER BY waste_records.date DESC
");
mysqli_stmt_execute($result_stmt);
$result = mysqli_stmt_get_result($result_stmt);

while($row = mysqli_fetch_assoc($result)){
    fputcsv($output, array(
        $row['id'],
        $row['fullname'],
        $row['waste_type'],
        $row['quantity'],
        $row['location'],
        $row['date']
    ));
}

mysqli_stmt_close($result_stmt);
fclose($output);
exit();
?>