<?php
session_start();
include("../config/db.php");

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

$msg = "";
$msg_type = "";

// Handle form submission to add a new schedule
if(isset($_POST['add_schedule'])){
    $location = trim($_POST['location'] ?? "");
    $day = trim($_POST['day'] ?? "");
    $time = trim($_POST['time'] ?? "");

    // Input validation
    if (empty($location) || empty($day) || empty($time)) {
        $msg = "All fields are required.";
        $msg_type = "error";
    } else if (strlen($location) < 2 || strlen($location) > 100) {
        $msg = "Location must be between 2 and 100 characters.";
        $msg_type = "error";
    } else {
        // Use prepared statement to prevent SQL injection
        $add_stmt = mysqli_prepare($conn, "INSERT INTO collection_schedule (location, day, time) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($add_stmt, "sss", $location, $day, $time);

        if (mysqli_stmt_execute($add_stmt)) {
            $msg = "Schedule added successfully!";
            $msg_type = "success";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
        mysqli_stmt_close($add_stmt);
    }
}

// Handle deletion
if(isset($_GET['delete'])){
    if (!is_numeric($_GET['delete'])) {
        header("Location: manage_schedule.php");
        exit();
    }
    
    $id = (int)$_GET['delete'];
    
    // Use prepared statement to prevent SQL injection
    $delete_stmt = mysqli_prepare($conn, "DELETE FROM collection_schedule WHERE id = ?");
    mysqli_stmt_bind_param($delete_stmt, "i", $id);
    mysqli_stmt_execute($delete_stmt);
    mysqli_stmt_close($delete_stmt);
    
    header("Location: manage_schedule.php?deleted=1");
    exit();
}

// Fetch all schedules
$result_stmt = mysqli_prepare($conn, "SELECT id, location, day, time FROM collection_schedule ORDER BY day, time ASC");
mysqli_stmt_execute($result_stmt);
$result = mysqli_stmt_get_result($result_stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Waste Collection Schedule</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>🌱 Manage Collection Schedule</h2>

<!-- Add Schedule Form -->
<h3>Add New Schedule</h3>
<form method="POST">
<label>Location:</label><br>
<input type="text" name="location" required><br><br>

<label>Day:</label><br>
<select name="day" required>
    <option value="Monday">Monday</option>
    <option value="Tuesday">Tuesday</option>
    <option value="Wednesday">Wednesday