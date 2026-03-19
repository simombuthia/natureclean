<?php
session_start();
include("../config/db.php");

// Verify admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

// Validate ID parameter
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: all_waste.php");
    exit();
}

$id = (int)$_GET['id'];

// Use prepared statement to prevent SQL injection
$delete_stmt = mysqli_prepare($conn, "DELETE FROM waste_records WHERE id = ?");
mysqli_stmt_bind_param($delete_stmt, "i", $id);
mysqli_stmt_execute($delete_stmt);
mysqli_stmt_close($delete_stmt);

header("Location: all_waste.php?deleted=1");
exit();
?>
