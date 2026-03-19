<?php
session_start();
include __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Use prepared statement to prevent SQL injection
if ($search != '') {
    $search_term = "%$search%";
    $stmt = mysqli_prepare($conn, "
        SELECT id, waste_type, quantity, location, date FROM waste_records 
        WHERE user_id = ? 
        AND (waste_type LIKE ? OR location LIKE ?) 
        ORDER BY date DESC
    ");
    mysqli_stmt_bind_param($stmt, "iss", $user_id, $search_term, $search_term);
} else {
    $stmt = mysqli_prepare($conn, "
        SELECT id, waste_type, quantity, location, date FROM waste_records 
        WHERE user_id = ? 
        ORDER BY date DESC
    ");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Waste - NatureClean</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; }
        th { background: #2E8B57; color: white; }
        a { margin: 0 5px; }
    </style>
</head>
<body>

<h2>Your Waste Records</h2>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success-message">
        <p>Waste record deleted successfully!</p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="error-message">
        <p>
            <?php 
                if ($_GET['error'] == 'invalid_id') {
                    echo "Invalid record ID.";
                } elseif ($_GET['error'] == 'not_found') {
                    echo "Record not found or you don't have permission to delete it.";
                } elseif ($_GET['error'] == 'db_error') {
                    echo "An error occurred while deleting the record. Please try again.";
                }
            ?>
        </p>
    </div>
<?php endif; ?>

<form method="GET">
    <input type="text" name="search" placeholder="Search by type or location..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>
<br>

<table>
    <tr>
        <th>#</th>
        <th>Waste Type</th>
        <th>Quantity</th>
        <th>Location</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>" . $i . "</td>
                <td>" . htmlspecialchars($row['waste_type']) . "</td>
                <td>" . htmlspecialchars($row['quantity']) . "</td>
                <td>" . htmlspecialchars($row['location']) . "</td>
                <td>" . htmlspecialchars($row['date']) . "</td>
                <td>
                    <a href='edit_waste.php?id=" . $row['id'] . "'>Edit</a> |
                    <a href='delete_waste.php?id=" . $row['id'] . "' 
                       onclick=\"return confirm('Are you sure you want to delete this record?')\">
                       Delete
                    </a>
                </td>
            </tr>";

            $i++;
        }
    } else {
        echo "<tr><td colspan='6'>No records found.</td></tr>";
    }
    ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>

<?php mysqli_stmt_close($stmt); ?>
