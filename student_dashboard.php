<?php
session_start();
include('config.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check session
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];

// Fetch student info
$student_query = "SELECT * FROM students WHERE id='$student_id'";
$student_result = mysqli_query($conn, $student_query);
$student = mysqli_fetch_assoc($student_result);

// Fee details
$total_fee = $student['course_fee'] ?? 0;

// Total paid
$paid_query = "SELECT SUM(amount_paid) AS total_paid FROM payments WHERE student_id='$student_id'";
$paid_result = mysqli_query($conn, $paid_query);
$paid_row = mysqli_fetch_assoc($paid_result);
$paid_fee = $paid_row['total_paid'] ?? 0;
$balance_fee = $total_fee - $paid_fee;

// Payment history
$payments = mysqli_query($conn, "SELECT * FROM payments WHERE student_id='$student_id' ORDER BY payment_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {font-family: Arial; background:#f3f3f3; padding:20px;}
        .card {background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px #ccc; margin-bottom:20px;}
        h2, h3 {color:#333;}
        table {border-collapse: collapse; width:100%; background:white;}
        th, td {padding:10px; border:1px solid #ddd;}
        th {background:#007BFF; color:white;}
        a {text-decoration:none; color:#007bff;}
    </style>
</head>
<body>

<div class="card">
    <h2>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></h2>
    <p><b>Roll No:</b> <?php echo htmlspecialchars($student['roll_no']); ?></p>
    <p><b>Course:</b> <?php echo htmlspecialchars($student['course']); ?></p>
</div>

<div class="card">
    <h3>Fee Summary</h3>
    <p><b>Total Fee:</b> ₹<?php echo number_format($total_fee, 2); ?></p>
    <p><b>Paid Fee:</b> ₹<?php echo number_format($paid_fee, 2); ?></p>
    <p><b>Balance Fee:</b> ₹<?php echo number_format($balance_fee, 2); ?></p>
</div>

<div class="card">
    <h3>Payment History</h3>
    <table>
        <tr><th>Amount Paid</th><th>Year</th><th>Date</th></tr>
        <?php if(mysqli_num_rows($payments) > 0): ?>
            <?php while($pay = mysqli_fetch_assoc($payments)): ?>
                <tr>
                    <td>₹<?php echo number_format($pay['amount_paid'], 2); ?></td>
                    <td><?php echo $pay['payment_year']; ?></td>
                    <td><?php echo $pay['payment_date']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No payments found.</td></tr>
        <?php endif; ?>
    </table>
</div>
<br>
<button onclick="window.print()">Print / Download Statement</button>
<br><br>
<a href="logout.php">Logout</a>

</body>
</html>
