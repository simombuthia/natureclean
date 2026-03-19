<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Get total users using prepared statement
$user_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total_users FROM users");
mysqli_stmt_execute($user_stmt);
$user_result = mysqli_stmt_get_result($user_stmt);
$user_data = mysqli_fetch_assoc($user_result);
mysqli_stmt_close($user_stmt);

// Get total waste records using prepared statement
$waste_stmt = mysqli_prepare($conn, "SELECT COUNT(*) as total_waste FROM waste_records");
mysqli_stmt_execute($waste_stmt);
$waste_result = mysqli_stmt_get_result($waste_stmt);
$waste_data = mysqli_fetch_assoc($waste_result);
mysqli_stmt_close($waste_stmt);

// Get total locations using prepared statement
$location_stmt = mysqli_prepare($conn, "SELECT COUNT(DISTINCT location) as total_locations FROM waste_records");
mysqli_stmt_execute($location_stmt);
$location_result = mysqli_stmt_get_result($location_stmt);
$location_data = mysqli_fetch_assoc($location_result);
mysqli_stmt_close($location_stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>NatureClean Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .dashboard-chart {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-top: 30px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .chart-container {
        position: relative;
        width: 100%;
        height: 400px;
        margin-bottom: 30px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
</style>
</head>
<body>

<div class="container">
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <h2>🌱 NatureClean</h2>
        <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
        <a href="add_waste.php"><i class="fa fa-plus"></i> Add Waste</a>
        <a href="view_waste.php"><i class="fa fa-list"></i> View Waste</a>
        <a href="schedule.php"><i class="fa fa-calendar"></i> Schedule</a>
        <a href="reports.php"><i class="fa fa-chart-bar"></i> Reports</a>
        <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
        <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>
        <p style="color: #666; margin-bottom: 20px;">Here's an overview of your waste management activity</p>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="card">
                <h3>👥 Total Users</h3>
                <p><?php echo $user_data['total_users']; ?></p>
            </div>
            <div class="card">
                <h3>♻️ Total Waste Records</h3>
                <p><?php echo $waste_data['total_waste']; ?></p>
            </div>
            <div class="card">
                <h3>📍 Waste Locations</h3>
                <p><?php echo $location_data['total_locations']; ?></p>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="dashboard-chart">
            <h3>📊 System Overview</h3>
            <div class="chart-container">
                <canvas id="wasteChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Chart.js configuration with responsive settings
const ctx = document.getElementById('wasteChart').getContext('2d');

const wasteChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Total Users', 'Waste Records', 'Locations'],
        datasets: [{
            label: 'System Statistics',
            data: [
                <?php echo $user_data['total_users']; ?>,
                <?php echo $waste_data['total_waste']; ?>,
                <?php echo $location_data['total_locations']; ?>
            ],
            backgroundColor: [
                'rgba(46, 139, 87, 0.8)',
                'rgba(60, 179, 113, 0.8)',
                'rgba(100, 200, 150, 0.8)'
            ],
            borderColor: [
                'rgba(46, 139, 87, 1)',
                'rgba(60, 179, 113, 1)',
                'rgba(100, 200, 150, 1)'
            ],
            borderWidth: 2,
            borderRadius: 5,
            hoverBackgroundColor: 'rgba(46, 139, 87, 1)'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'bottom'
            },
            title: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>

</body>
</html>

