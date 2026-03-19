<?php
session_start();
include("../config/db.php");

// Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

// Get total users using prepared statement
$user_result = mysqli_prepare($conn, "SELECT COUNT(*) as total_users FROM users");
mysqli_stmt_execute($user_result);
$user_data = mysqli_fetch_assoc(mysqli_stmt_get_result($user_result));
$total_users = $user_data['total_users'];
mysqli_stmt_close($user_result);

// Get total waste records
$waste_result = mysqli_prepare($conn, "SELECT COUNT(*) as total_waste FROM waste_records");
mysqli_stmt_execute($waste_result);
$waste_data = mysqli_fetch_assoc(mysqli_stmt_get_result($waste_result));
$total_waste = $waste_data['total_waste'];
mysqli_stmt_close($waste_result);

// Get waste types
$type_result = mysqli_prepare($conn, "SELECT COUNT(DISTINCT waste_type) as total_types FROM waste_records");
mysqli_stmt_execute($type_result);
$type_data = mysqli_fetch_assoc(mysqli_stmt_get_result($type_result));
$total_types = $type_data['total_types'];
mysqli_stmt_close($type_result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - NatureClean</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>🌱 Admin Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</p>

<h3>📊 System Statistics</h3>
<div class="stats">
    <div class="stat-card">
        <h3><?php echo $total_users; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_waste; ?></h3>
        <p>Total Waste Records</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_types; ?></h3>
        <p>Total Waste Types</p>
    </div>
</div>

<h3>⚙️ Management Options</h3>
<div class="dashboard-cards">
    <div class="card">
        <h3>📋 View All Users</h3>
        <p>Manage user accounts and permissions</p>
        <a href="users.php" class="btn">Go</a>
    </div>

    <div class="card">
        <h3>♻️ View All Waste Records</h3>
        <p>View and manage waste records</p>
        <a href="all_waste.php" class="btn">Go</a>
    </div>

    <div class="card">
        <h3>📥 Export Waste Report</h3>
        <p>Export all waste data to CSV</p>
        <a href="export_report.php" class="btn">Download</a>
    </div>

    <div class="card">
        <h3>📊 View Reports</h3>
        <p>View detailed reports and analytics</p>
        <a href="reports.php" class="btn">Go</a>
    </div>

    <div class="card">
        <h3>🚪 Logout</h3>
        <p>Sign out of your account</p>
        <a href="../pages/logout.php" class="btn">Logout</a>
    </div>
</div>

</body>
</html>