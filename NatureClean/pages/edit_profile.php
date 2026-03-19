<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Use prepared statement to fetch user data
$result_stmt = mysqli_prepare($conn, "SELECT id, fullname, email FROM users WHERE id = ?");
mysqli_stmt_bind_param($result_stmt, "i", $user_id);
mysqli_stmt_execute($result_stmt);
$result = mysqli_stmt_get_result($result_stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($result_stmt);

if(!$user) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['update'])){
    $fullname = trim($_POST['fullname'] ?? "");
    $email = trim($_POST['email'] ?? "");

    // Input validation
    if (empty($fullname) || empty($email)) {
        $message = "All fields are required.";
        $message_type = "error";
    } else if (strlen($fullname) < 2 || strlen($fullname) > 100) {
        $message = "Full name must be between 2 and 100 characters.";
        $message_type = "error";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } else {
        // Check if email is already used by another user
        $check_email_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($check_email_stmt, "si", $email, $user_id);
        mysqli_stmt_execute($check_email_stmt);
        $email_check = mysqli_stmt_get_result($check_email_stmt);
        mysqli_stmt_close($check_email_stmt);

        if (mysqli_num_rows($email_check) > 0) {
            $message = "Email is already in use by another account.";
            $message_type = "error";
        } else {
            // Use prepared statement to update profile
            $update_stmt = mysqli_prepare($conn, "UPDATE users SET fullname = ?, email = ? WHERE id = ?");
            mysqli_stmt_bind_param($update_stmt, "ssi", $fullname, $email, $user_id);

            if(mysqli_stmt_execute($update_stmt)){
                // Update session variables
                $_SESSION['name'] = $fullname;
                $message = "Profile updated successfully! ✅";
                $message_type = "success";
                // Refresh user data
                $user['fullname'] = $fullname;
                $user['email'] = $email;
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
<title>Edit Profile</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<h2>Edit Profile</h2>

<?php if (!empty($message)): ?>
    <div class="<?php echo $message_type === 'success' ? 'success-message' : 'error-message'; ?>">
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>
<?php endif; ?>

<form method="POST">
<label>Full Name</label><br>
<input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required><br><br>
<label>Email</label><br>
<input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>

<button type="submit" name="update">Update Profile</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
