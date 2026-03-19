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
    header("Location: users.php");
    exit();
}

$id = (int)$_GET['id'];

// Prevent admin from deleting themselves
if ($id == $_SESSION['user_id']) {
    header("Location: users.php?error=cannot_delete_self");
    exit();
}

// Use prepared statement to prevent SQL injection
$delete_stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($delete_stmt, "i", $id);
mysqli_stmt_execute($delete_stmt);
mysqli_stmt_close($delete_stmt);

header("Location: users.php?deleted=1");
exit();
?>
