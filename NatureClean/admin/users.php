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
    SELECT id, fullname, email, role, created_at FROM users 
    WHERE fullname LIKE ? OR email LIKE ?
    ORDER BY created_at DESC
");
mysqli_stmt_bind_param($result_stmt, "ss", $search_term, $search_term);
mysqli_stmt_execute($result_stmt);
$result = mysqli_stmt_get_result($result_stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Users</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<h2>All Registered Users</h2>

<?php if (isset($_GET['deleted'])): ?>
    <div class="success-message">
        <p>User deleted successfully!</p>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error']) && $_GET['error'] == 'cannot_delete_self'): ?>
    <div class="error-message">
        <p>You cannot delete your own account!</p>
    </div>
<?php endif; ?>

<form method="GET">
<input type="text" name="search" placeholder="Search by name or email" value="<?php echo htmlspecialchars($search); ?>">
<button type="submit">Search</button>
</form>

<br>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['fullname']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['role']); ?></td>
<td><?php echo htmlspecialchars($row['created_at']); ?></td>
<td>
<a href="delete_user.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>

<?php } ?>

</table>

<br>
<a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>

<?php mysqli_stmt_close($result_stmt); ?>
