<?php
session_start();
include('config.php');

// Handle payment submission
if(isset($_POST['collect_fee'])){
    $student_id = $_POST['student_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_year = $_POST['payment_year'];
    $collected_by = 'Admin'; // can also fetch from admin session

    // Insert payment
    $insert_payment = "INSERT INTO payments (student_id, amount_paid, payment_year, collected_by)
                       VALUES ('$student_id', '$amount_paid', '$payment_year', '$collected_by')";
    mysqli_query($conn, $insert_payment);
    $success_msg = "Payment recorded successfully!";
}

// Fetch all students for dropdown
$students_result = mysqli_query($conn, "SELECT * FROM students ORDER BY full_name");

// Calculate today's total transactions
$today = date('Y-m-d');
$today_total_query = "SELECT SUM(amount_paid) as total_today FROM payments WHERE payment_date='$today'";
$today_total_result = mysqli_query($conn, $today_total_query);
$today_total = mysqli_fetch_assoc($today_total_result)['total_today'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head><title>Fee Collection</title></head>
<body>
<h2>Fee Collection Management</h2>

<?php if(isset($success_msg)) echo "<p style='color:green;'>$success_msg</p>"; ?>

<form method="POST">
    Student: 
    <select name="student_id" required>
        <option value="">Select Student</option>
        <?php
        while($stu = mysqli_fetch_assoc($students_result)){
            echo "<option value='{$stu['id']}'>{$stu['full_name']} ({$stu['roll_no']})</option>";
        }
        ?>
    </select><br><br>

    Amount Paid: <input type="number" name="amount_paid" required step="0.01"><br><br>
    Payment Year: <input type="number" name="payment_year" value="<?php echo date('Y'); ?>" required><br><br>
    <input type="submit" name="collect_fee" value="Record Payment">
</form>

<h3>Today's Transactions</h3>
<p>Total Collected Today: <?php echo number_format($today_total,2); ?></p>

<h3>All Payments</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Amount Paid</th>
    <th>Payment Year</th>
    <th>Payment Date</th>
    <th>Collected By</th>
</tr>
<?php
$all_payments = mysqli_query($conn, "
    SELECT p.*, s.full_name, s.roll_no 
    FROM payments p
    JOIN students s ON p.student_id = s.id
    ORDER BY p.payment_date DESC
");
while($p = mysqli_fetch_assoc($all_payments)){
    echo "<tr>
            <td>{$p['full_name']}</td>
            <td>{$p['roll_no']}</td>
            <td>".number_format($p['amount_paid'],2)."</td>
            <td>{$p['payment_year']}</td>
            <td>{$p['payment_date']}</td>
            <td>{$p['collected_by']}</td>
          </tr>";
}
?>
</table>
</body>
</html>
