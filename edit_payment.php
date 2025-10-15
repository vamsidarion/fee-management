<?php
include('config.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $payment = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM payments WHERE id='$id'"));
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_year = $_POST['payment_year'];

    mysqli_query($conn, "UPDATE payments SET amount_paid='$amount_paid', payment_year='$payment_year' WHERE id='$id'");
    header("Location: admin_dashboard.php");
    exit;
}
?>
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $payment['id']; ?>">
    Amount Paid: <input type="number" step="0.01" name="amount_paid" value="<?php echo $payment['amount_paid']; ?>"><br>
    Payment Year: <input type="number" name="payment_year" value="<?php echo $payment['payment_year']; ?>"><br>
    <input type="submit" name="update" value="Update Payment">
</form>
