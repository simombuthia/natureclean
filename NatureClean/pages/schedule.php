<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Fetch all collection schedules using prepared statement
$schedule_stmt = mysqli_prepare($conn, "
    SELECT id, location, day, time FROM collection_schedule 
    ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), time ASC
");
mysqli_stmt_execute($schedule_stmt);
$schedule_result = mysqli_stmt_get_result($schedule_stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>Waste Collection Schedule</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<h2>♻️ Waste Collection Schedule</h2>

<p>Here are the scheduled waste collection times in your area:</p>

<table>
    <tr>
        <th>Location</th>
        <th>Day</th>
        <th>Time</th>
    </tr>
    
    <?php
    $count = 0;
    while ($row = mysqli_fetch_assoc($schedule_result)) {
        $count++;
        echo "<tr>
            <td>" . htmlspecialchars($row['location']) . "</td>
            <td>" . htmlspecialchars($row['day']) . "</td>
            <td>" . htmlspecialchars($row['time']) . "</td>
        </tr>";
    }
    
    if ($count == 0) {
        echo "<tr><td colspan='3'>No schedules available yet.</td></tr>";
    }
    ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>

<?php mysqli_stmt_close($schedule_stmt); ?>
