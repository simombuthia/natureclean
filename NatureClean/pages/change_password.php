<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$message = "";
$message_type = ""; // "success" or "error"

if (isset($_POST['change'])) {
    $old = trim($_POST['old_password'] ?? "");
    $new = trim($_POST['new_password'] ?? "");
    $confirm = trim($_POST['confirm_password'] ?? "");

    // Input validation
    if (empty($old) || empty($new) || empty($confirm)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else if (strlen($new) < 6) {
        $message = "New password must be at least 6 characters long.";
        $message_type = "error";
    } else if ($new != $confirm) {
        $message = "New passwords do not match!";
        $message_type = "error";
    } else {
        // Use prepared statement to fetch user password
        $query_stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE id = ?");
        mysqli_stmt_bind_param($query_stmt, "i", $id);
        mysqli_stmt_execute($query_stmt);
        $query_result = mysqli_stmt_get_result($query_stmt);
        $user = mysqli_fetch_assoc($query_result);
        mysqli_stmt_close($query_stmt);

        if (!password_verify($old, $user['password'])) {
            $message = "Old password is incorrect!";
            $message_type = "error";
        } else {
            // Hash new password
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            
            // Use prepared statement to update password
            $update_stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stmt, "si", $hashed, $id);
            
            if (mysqli_stmt_execute($update_stmt)) {
                $message = "Password updated successfully! ✅";
                $message_type = "success";
            } else {
                $message = "Error: " . mysqli_error($conn);
                $message_type = "error";
            }
            mysqli_stmt_close($update_stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>🔐 Change Password</h2>

<?php if (!empty($message)): ?>
    <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>">
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>
<?php endif; ?>

<form method="POST">
    <input type="password" name="old_password" placeholder="Current Password" required><br><br>
    <input type="password" name="new_password" placeholder="New Password (min 6 characters)" required><br><br>
    <input type="password" name="confirm_password" placeholder="Confirm New Password" required><br><br>
    <button type="submit" name="change">Update Password</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>

<br>
<a href="profile.php">Back</a>

</body>
</html>
