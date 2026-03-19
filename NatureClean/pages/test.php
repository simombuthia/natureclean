<?php
include __DIR__ . "/../config/db.php";

if ($conn) {
    echo "Database connected successfully!";
} else {
    echo "Failed to connect!";
}
?>
