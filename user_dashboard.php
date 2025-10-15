<?php
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit;
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include('config.php');

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit;
}

$student_login_id = $_SESSION['student_id'];

// Get student info
$student_query = "
    SELECT s.*, l.id AS login_id
    FROM students s
    JOIN login l ON s.roll_no = l.user_id
    WHERE l.id = '$student_login_id'
";
$student_result = mysqli_query($conn, $student_query);
if(!$student_result || mysqli_num_rows($student_result) == 0){
    die("Student not found.");
}

$student = mysqli_fetch_assoc($student_result);
$student_id = $student['id'];
$total_fee = $student['course_fee'] ?? 0;

// Current and previous year
$current_year = date('Y');
$previous_year = $current_year - 1;

// Total paid this year
$paid_query_current = "SELECT SUM(amount_paid) AS total_paid FROM payments WHERE student_id='$student_id' AND payment_year='$current_year'";
$paid_result_current = mysqli_query($conn, $paid_query_current);
$paid_current = mysqli_fetch_assoc($paid_result_current)['total_paid'] ?? 0;

// Total paid previous year
$paid_query_prev = "SELECT SUM(amount_paid) AS total_paid FROM payments WHERE student_id='$student_id' AND payment_year='$previous_year'";
$paid_result_prev = mysqli_query($conn, $paid_query_prev);
$paid_prev = mysqli_fetch_assoc($paid_result_prev)['total_paid'] ?? 0;

// Balance fee
$balance_fee = $total_fee - ($paid_current + $paid_prev);
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
</head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($student['full_name']); ?></h2>

<h3>Fee Details</h3>
<p><strong>Total Fee:</strong> <?php echo number_format($total_fee, 2); ?></p>
<p><strong>Paid Fee (Current Year <?php echo $current_year; ?>):</strong> <?php echo number_format($paid_current, 2); ?></p>
<p><strong>Paid Fee (Previous Year <?php echo $previous_year; ?>):</strong> <?php echo number_format($paid_prev, 2); ?></p>
<p><strong>Balance Fee:</strong> <?php echo number_format($balance_fee, 2); ?></p>

<h3>Payment History</h3>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
    <th>Amount Paid</th>
    <th>Year</th>
    <th>Date</th>
</tr>
<?php
$payments = mysqli_query($conn, "SELECT * FROM payments WHERE student_id='$student_id' ORDER BY payment_date DESC");
if(mysqli_num_rows($payments) > 0){
    while($pay = mysqli_fetch_assoc($payments)){
        echo "<tr>
                <td>".number_format($pay['amount_paid'],2)."</td>
                <td>{$pay['payment_year']}</td>
                <td>{$pay['payment_date']}</td>
              </tr>";
    }
}else{
    echo "<tr><td colspan='3'>No payments found.</td></tr>";
}
?>
</table>

<br>
<button onclick="window.print()">Print / Download Statement</button>
<br><br>
<a href="logout.php">Logout</a>
</body>
</html>
