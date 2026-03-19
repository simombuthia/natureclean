<?php
session_start();
include __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$msg = "";
$msg_type = "";

if (isset($_POST['save'])) {
    $type     = trim($_POST['waste_type'] ?? "");
    $qty      = trim($_POST['quantity'] ?? "");
    $location = trim($_POST['location'] ?? "");
    $user_id  = $_SESSION['user_id'];

    // Input validation
    if (empty($type) || empty($qty) || empty($location)) {
        $msg = "All fields are required.";
        $msg_type = "error";
    } else if (strlen($type) < 2 || strlen($type) > 100) {
        $msg = "Waste type must be between 2 and 100 characters.";
        $msg_type = "error";
    } else if (!is_numeric($qty) || $qty <= 0) {
        $msg = "Quantity must be a positive number.";
        $msg_type = "error";
    } else if (strlen($location) < 2 || strlen($location) > 100) {
        $msg = "Location must be between 2 and 100 characters.";
        $msg_type = "error";
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = mysqli_prepare($conn, "INSERT INTO waste_records(user_id, waste_type, quantity, location) VALUES(?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $type, $qty, $location);

        if (mysqli_stmt_execute($stmt)) {
            $msg = "Waste record saved successfully!";
            $msg_type = "success";
            // Clear form data
            $type = $qty = $location = "";
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Waste - NatureClean</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Add Waste Record</h2>

<?php if (!empty($msg)): ?>
    <div class="<?php echo $msg_type === 'success' ? 'success-message' : 'error-message'; ?>">
        <p><?php echo htmlspecialchars($msg); ?></p>
    </div>
<?php endif; ?>

<form method="POST">
    <input type="text" name="waste_type" placeholder="Waste Type (e.g., Plastic, Paper)" value="<?php echo htmlspecialchars($type ?? ''); ?>" required><br><br>
    <input type="number" name="quantity" placeholder="Quantity (kg)" step="0.01" min="0" value="<?php echo htmlspecialchars($qty ?? ''); ?>" required><br><br>
    <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($location ?? ''); ?>" required><br><br>
    <button type="submit" name="save">Save Waste Record</button>
</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
