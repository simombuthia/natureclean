<?php
session_start();
include __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Validate that ID exists and is numeric
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_waste.php?error=invalid_id");
    exit();
}

$id = (int)$_GET['id'];  // Convert to integer - removes any special characters
$user_id = $_SESSION['user_id'];

// Use prepared statement to prevent SQL injection
$delete_stmt = mysqli_prepare($conn, "DELETE FROM waste_records WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($delete_stmt, "ii", $id, $user_id);

if (mysqli_stmt_execute($delete_stmt)) {
    // Check if a record was actually deleted
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: view_waste.php?deleted=1");
    } else {
        // Record not found or doesn't belong to user
        header("Location: view_waste.php?error=not_found");
    }
} else {
    // Database error
    header("Location: view_waste.php?error=db_error");
}

mysqli_stmt_close($delete_stmt);
exit();
?>
