<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Input validation
    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = mysqli_prepare($conn, "SELECT id, fullname, password, role FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {
                // Regenerate session ID for security
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['fullname'];
                $_SESSION['role']    = $user['role'];

                // Redirect depending on role
                if ($user['role'] == 'admin') {
                    header("Location: ../admin/admin_dashboard.php");
                    exit();
                } else {
                    header("Location: dashboard.php");
                    exit();
                }
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - NatureClean</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<h2>Login</h2>

<?php if (!empty($error)): ?>
    <div class="error-message">
        <p><?php echo htmlspecialchars($error); ?></p>
    </div>
<?php endif; ?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit" name="login">Login</button>
</form>

<br>

<p>Don't have an account? <a href="register.php">Register here</a></p>

</body>
</html>