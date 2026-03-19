<?php
session_start();
include("../config/db.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$id = $_SESSION['user_id'];
// Use prepared statement to fetch user data
$query_stmt = mysqli_prepare($conn, "SELECT id, fullname, email, created_at FROM users WHERE id = ?");
mysqli_stmt_bind_param($query_stmt, "i", $id);
mysqli_stmt_execute($query_stmt);
$query = mysqli_stmt_get_result($query_stmt);
$user = mysqli_fetch_assoc($query);
mysqli_stmt_close($query_stmt);
if (!$user) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - NatureClean</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>👤 My Profile</h2>
<div class="profile-box">
    <p><strong>Name:</strong> <?php echo htmlspecialchars($user['fullname']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><strong>Member Since:</strong> <?php echo htmlspecialchars($user['created_at']); ?></p>
    <br>
    <a href="edit_profile.php" class="btn">Edit Profile</a>
    <a href="change_password.php" class="btn">Change Password</a>
    <a href="dashboard.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
