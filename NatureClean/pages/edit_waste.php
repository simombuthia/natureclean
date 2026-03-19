<?php
session_start();
include __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_waste.php");
    exit();
}

$id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

// Fetch record using prepared statement
$fetch_stmt = mysqli_prepare($conn, "SELECT id, waste_type, quantity, location FROM waste_records WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($fetch_stmt, "ii", $id, $user_id);
mysqli_stmt_execute($fetch_stmt);
$result = mysqli_stmt_get_result($fetch_stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($fetch_stmt);

if (!$data) {
    echo "Record not found or you don't have permission to edit it.";
    exit();
}

// Update record
if (isset($_POST['update'])) {
    $type = trim($_POST['waste_type'] ?? "");
    $qty  = trim($_POST['quantity'] ?? "");
    $loc  = trim($_POST['location'] ?? "");

    // Input validation
    if (empty($type) || empty($qty) || empty($loc)) {
        $msg = "All fields are required.";
        $msg_type = "error";
    } else if (strlen($type) < 2 || strlen($type) > 100) {
        $msg = "Waste type must be between 2 and 100 characters.";
        $msg_type = "error";
    } else if (!is_numeric($qty) || $qty <= 0) {
        $msg = "Quantity must be a positive number.";
        $msg_type = "error";
    } else if (strlen($loc) < 2 || strlen($loc) > 100) {
        $msg = "Location must be between 2 and 100 characters.";
        $msg_type = "error";
    } else {
        // Use prepared statement to prevent SQL injection
        $update_stmt = mysqli_prepare($conn, "UPDATE waste_records SET waste_type = ?, quantity = ?, location = ? WHERE id = ? AND user_id = ?");
        mysqli_stmt_bind_param($update_stmt, "sssii", $type, $qty, $loc, $id, $user_id);

        if (mysqli_stmt_execute($update_stmt)) {
            header("Location: view_waste.php?success=1");
            exit();
        } else {
            $msg = "Error: " . mysqli_error($conn);
            $msg_type = "error";
        }
        mysqli_stmt_close($update_stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Waste - NatureClean</title>
      <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Edit Waste Record</h2>

<?php if (!empty($msg)): ?>
    <div class="<?php echo $msg_type === 'success' ? 'success-message' : 'error-message'; ?>">
        <p><?php echo htmlspecialchars($msg); ?></p>
    </div>
<?php endif; ?>

<form method="POST">
    <input type="text" name="waste_type" placeholder="Waste Type" value="<?php echo htmlspecialchars($data['waste_type']); ?>" required><br><br>
    <input type="number" name="quantity" placeholder="Quantity (kg)" step="0.01" min="0" value="<?php echo htmlspecialchars($data['quantity']); ?>" required><br><br>
    <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($data['location']); ?>" required><br><br>
    <button type="submit" name="update">Update Waste Record</button>
</form>

<br>
<a href="view_waste.php">Back</a>

</body>
</html>
