<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include __DIR__ . "/../config/db.php";

$msg = "";
$msg_type = ""; // "success" or "error"

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password'] ?? "");

    // Input validation
    if (empty($fullname) || empty($email) || empty($password)) {
        $msg = "All fields are required.";
        $msg_type = "error";
    } else if (strlen($fullname) < 2 || strlen($fullname) > 100) {
        $msg = "Full name must be between 2 and 100 characters.";
        $msg_type = "error";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format.";
        $msg_type = "error";
    } else if (strlen($password) < 6) {
        $msg = "Password must be at least 6 characters long.";
        $msg_type = "error";
    } else if ($password !== $confirm_password) {
        $msg = "Passwords do not match.";
        $msg_type = "error";
    } else {
        // Check if email already exists using prepared statement
        $check_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {
            $msg = "Email already exists. Please try another.";
            $msg_type = "error";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user using prepared statement
            $insert_stmt = mysqli_prepare($conn, "INSERT INTO users(fullname, email, password, role) VALUES(?, ?, ?, 'user')");
            mysqli_stmt_bind_param($insert_stmt, "sss", $fullname, $email, $hashed_password);

            if (mysqli_stmt_execute($insert_stmt)) {
                $msg = "Registration successful! <a href='login.php'>Click here to login</a>";
                $msg_type = "success";
            } else {
                $msg = "Error: " . mysqli_error($conn);
                $msg_type = "error";
            }
            mysqli_stmt_close($insert_stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - NatureClean</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Register - NatureClean</h2>

    <?php if (!empty($msg)): ?>
        <div class="<?php echo $msg_type === 'success' ? 'success-message' : 'error-message'; ?>">
            <p><?php echo $msg; ?></p>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password (min 6 characters)" required><br><br>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login</a></p>
</body>
</html>
