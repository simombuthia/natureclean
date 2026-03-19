<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Waste by Type - Use prepared statement
$type_stmt = mysqli_prepare($conn, "
    SELECT waste_type, COUNT(*) as total 
    FROM waste_records 
    WHERE user_id = ?
    GROUP BY waste_type
");
mysqli_stmt_bind_param($type_stmt, "i", $user_id);
mysqli_stmt_execute($type_stmt);
$type_query = mysqli_stmt_get_result($type_stmt);

$types = [];
$type_counts = [];

while ($row = mysqli_fetch_assoc($type_query)) {
    $types[] = htmlspecialchars($row['waste_type']);
    $type_counts[] = $row['total'];
}

mysqli_stmt_close($type_stmt);

if(empty($types)) {
    $types = ['No Data'];
    $type_counts = [0];
}

// Waste by Location - Use prepared statement
$loc_stmt = mysqli_prepare($conn, "
    SELECT location, COUNT(*) as total 
    FROM waste_records 
    WHERE user_id = ?
    GROUP BY location
");
mysqli_stmt_bind_param($loc_stmt, "i", $user_id);
mysqli_stmt_execute($loc_stmt);
$loc_query = mysqli_stmt_get_result($loc_stmt);

$locations = [];
$loc_counts = [];

while ($row = mysqli_fetch_assoc($loc_query)) {
    $locations[] = htmlspecialchars($row['location']);
    $loc_counts[] = $row['total'];
}

mysqli_stmt_close($loc_stmt);

if(empty($locations)) {
    $locations = ['No Data'];
    $loc_counts = [0];
}
?>
?>

<!DOCTYPE html>
<html>
<head>
    <title>Waste Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h2>📊 Waste Reports</h2>

<canvas id="typeChart" width="400" height="200"></canvas>
<br><br>
<canvas id="locationChart" width="400" height="200"></canvas>
<br><br>
<a href="dashboard.php">Back to Dashboard</a>

<script>
const typeChart = new Chart(document.getElementById('typeChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($types); ?>,
        datasets: [{
            label: 'Waste by Type',
            data: <?php echo json_encode($type_counts); ?>,
            backgroundColor: 'green'
        }]
    }
});

const locationChart = new Chart(document.getElementById('locationChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($locations); ?>,
        datasets: [{
            label: 'Waste by Location',
            data: <?php echo json_encode($loc_counts); ?>,
            backgroundColor: ['green','blue','orange','purple','red']
        }]
    }
});
</script>

</body>
</html>