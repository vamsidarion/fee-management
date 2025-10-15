<?php
include('config.php');
if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM payments WHERE id='$id'");
    header("Location: admin_dashboard.php");
    exit;
}
