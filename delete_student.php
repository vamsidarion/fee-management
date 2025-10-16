<?php
include('config.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete related payments first (to avoid foreign key constraint errors)
    $conn->query("DELETE FROM payments WHERE student_id = '$id'");

    // Then delete student record
    $conn->query("DELETE FROM students WHERE id = '$id'");

    header("Location: admin_dashboard.php?deleted=1");
    exit;
} else {
    echo "Invalid request!";
}
?>
