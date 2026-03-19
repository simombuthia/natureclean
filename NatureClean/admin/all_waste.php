<?php
session_start();
include("../config/db.php");

// Verify admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

$search = "";

// Use prepared statement to prevent SQL injection
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// Use prepared statement with LIKE wildcards
$search_term = "%$search%";
$result_stmt = mysqli_prepare($conn, "
    SELECT waste_records.id, waste_records.waste_type, waste_records.quantity, 
           waste_records.location, waste_records.date, users.fullname
    FROM waste_records
    JOIN users ON waste_records.user_id = users.id
    WHERE waste_records.waste_type LIKE ? OR waste_records.location LIKE ?
    ORDER BY waste_records.date DESC
");
mysqli_stmt_bind_param($result_stmt, "ss", $search_term, $search_term);
mysqli_stmt_execute($result_stmt);
$result = mysqli_stmt_get_result($result_stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Waste Records</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>All Waste Records</h2>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success-message">
        <p>Waste record deleted successfully!</p>
    </div>
<?php endif; ?>

<form method="GET">
    <input type="text" name="search" placeholder="Search waste type or location" value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
    <a href="export_report.php" style="margin-left: 20px;">Export to CSV</a>
</form>

<br>

<table border="1">
<tr>
<th>ID</th>
<th>User</th>
<th>Waste Type</th>
<th>Quantity</th>
<th>Location</th>
<th>Date</th>
<th>Edit</th>
<th>Delete</th>
</tr>

<?php
$count = 0;
while($row = mysqli_fetch_assoc($result)) { 
    $count++;
?>

<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['waste_type']); ?></td>
<td><?php echo htmlspecialchars($row['quantity']); ?></td>
<td><?php echo htmlspecialchars($row['location']); ?></td>
<td><?php echo htmlspecialchars($row['date']); ?></td>
<td>
<a href="edit_waste.php?id=<?php echo $row['id']; ?>">Edit</a>
</td>
<td>
<a href="delete_waste.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>

<?php } ?>

</table>

<?php if ($count == 0): ?>
    <p style="margin-top: 20px;">No waste records found.</p>
<?php endif; ?>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>

<?php mysqli_stmt_close($result_stmt); ?>