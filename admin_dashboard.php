<?php
session_start();
include('config.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ---------- OVERVIEW ----------
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM students"))['cnt'] ?? 0;
$total_collected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount_paid) AS sum_paid FROM payments"))['sum_paid'] ?? 0;
$total_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(course_fee) AS total_fee FROM students"))['total_fee'] ?? 0;
$total_balance = $total_fees - $total_collected;

// Today's transactions
$today = date('Y-m-d');
$today_total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount_paid) AS total_today FROM payments WHERE payment_date='$today'"))['total_today'] ?? 0;

// ---------- ADD STUDENT ----------
if(isset($_POST['add_student'])){
    $full_name = $_POST['full_name'];
    $department = $_POST['department'];
    $roll_no = $_POST['roll_no'];
    $doj = $_POST['doj'];
    $year_of_study = $_POST['year_of_study'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $course_fee = $_POST['course_fee'];

    // Check for duplicate roll number
    $check_roll = mysqli_query($conn, "SELECT * FROM students WHERE roll_no='$roll_no'");
    if(mysqli_num_rows($check_roll) > 0){
        $error_msg = "Roll Number '$roll_no' already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (full_name, department, roll_no, date_of_joining, year_of_study, mobile_number, email, course, course_fee) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssisssssd", $full_name, $department, $roll_no, $doj, $year_of_study, $mobile, $email, $course, $course_fee);

        if($stmt->execute()){
            // Create login automatically
            mysqli_query($conn, "INSERT IGNORE INTO login (student_name, user_id, password) VALUES ('$full_name','$roll_no','$roll_no')");

            // Redirect to avoid duplicate submission
            header("Location: admin_dashboard.php?success=student_added");
            exit;
        } else {
            $error_msg = $stmt->error;
        }
        $stmt->close();
    }
}

// ---------- FEE COLLECTION ----------
if(isset($_POST['collect_fee'])){
    $student_id = $_POST['student_id'];
    $amount_paid = $_POST['amount_paid'];
    $payment_year = $_POST['payment_year'];
    $collected_by = 'Admin';

    if($student_id && $amount_paid > 0 && $payment_year){
        $stmt = $conn->prepare("INSERT INTO payments (student_id, amount_paid, payment_year, collected_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idss", $student_id, $amount_paid, $payment_year, $collected_by);

        if($stmt->execute()){
            // Redirect to avoid duplicate submission
            header("Location: admin_dashboard.php?success=payment_recorded");
            exit;
        } else {
            $error_msg2 = $stmt->error;
        }
        $stmt->close();
    } else {
        $error_msg2 = "Please fill in all fee collection fields correctly.";
    }
}

// ---------- SUCCESS MESSAGES ----------
$success_msg = '';
$success_msg2 = '';
if(isset($_GET['success'])){
    if($_GET['success'] == 'student_added') $success_msg = "Student added successfully!";
    if($_GET['success'] == 'payment_recorded') $success_msg2 = "Payment recorded successfully!";
}

// ---------- FETCH DATA ----------
$students_result = mysqli_query($conn, "SELECT id, full_name, roll_no FROM students ORDER BY full_name ASC");
$students_list = mysqli_query($conn, "SELECT * FROM students ORDER BY full_name ASC");
$all_payments = mysqli_query($conn, "
    SELECT p.*, s.full_name, s.roll_no 
    FROM payments p
    JOIN students s ON p.student_id = s.id
    ORDER BY p.payment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {font-family: Arial,sans-serif;background:#f5f5f5;margin:0;padding:0;}
        .container {width:95%;margin:auto;padding:20px;}
        h1,h2,h3 {color:#333;}
        .card {background:#fff;padding:20px;margin-bottom:20px;border-radius:8px;box-shadow:0 0 10px #ccc;}
        table {border-collapse: collapse;width:100%;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 0 10px #ccc;}
        th, td {padding:10px;border:1px solid #ddd;text-align:left;}
        th {background:#007BFF;color:#fff;}
        input, select {padding:8px;width:100%;margin:5px 0;box-sizing:border-box;}
        input[type="submit"] {background:#007BFF;color:#fff;border:none;padding:10px 20px;border-radius:4px;cursor:pointer;}
        input[type="submit"]:hover {background:#0056b3;}
        .success {background:#d4edda;color:#155724;padding:10px;margin-bottom:15px;border-radius:5px;}
        .error {background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:5px;}
    </style>
</head>
<body>
<div class="container">
<h1>Admin Dashboard</h1>

<!-- OVERVIEW -->
<div class="card">
<h2>Overview</h2>
<p>Total Students: <?php echo $total_students; ?></p>
<p>Total Fees Collected: ₹<?php echo number_format($total_collected,2); ?></p>
<p>Total Balance Fees: ₹<?php echo number_format($total_balance,2); ?></p>
<p>Today's Collections: ₹<?php echo number_format($today_total,2); ?></p>
</div>

<!-- ADD STUDENT -->
<div class="card">
<h2>Add Student</h2>
<?php if($success_msg) echo "<div class='success'>$success_msg</div>"; ?>
<?php if(isset($error_msg)) echo "<div class='error'>$error_msg</div>"; ?>
<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="text" name="department" placeholder="Department" required>
    <input type="text" name="roll_no" placeholder="Roll Number" required>
    <input type="date" name="doj" placeholder="Date of Joining" required>
    <input type="number" name="year_of_study" placeholder="Year of Study" required>
    <input type="text" name="mobile" placeholder="Mobile Number" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="course" placeholder="Course Name" required>
    <input type="number" name="course_fee" placeholder="Course Fee" step="0.01" required>
    <input type="submit" name="add_student" value="Add Student">
</form>
</div>

<!-- FEE COLLECTION -->
<div class="card">
<h2>Fee Collection</h2>
<?php if($success_msg2) echo "<div class='success'>$success_msg2</div>"; ?>
<?php if(isset($error_msg2)) echo "<div class='error'>$error_msg2</div>"; ?>
<form method="POST">
    <select name="student_id" required>
        <option value="">-- Select Student --</option>
        <?php while($stu = mysqli_fetch_assoc($students_result)): ?>
            <option value="<?php echo $stu['id']; ?>"><?php echo htmlspecialchars($stu['full_name'] . " (" . $stu['roll_no'] . ")"); ?></option>
        <?php endwhile; ?>
    </select>
    <input type="number" name="amount_paid" step="0.01" min="0" placeholder="Amount Paid" required>
    <input type="number" name="payment_year" value="<?php echo date('Y'); ?>" placeholder="Payment Year" required>
    <input type="submit" name="collect_fee" value="Record Payment">
</form>
</div>

<!-- STUDENTS LIST -->
<div class="card">
<h2>All Students</h2>
<table>
<tr>
    <th>Full Name</th>
    <th>Roll No</th>
    <th>Department</th>
    <th>Course</th>
    <th>Course Fee</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>
<?php while($stu = mysqli_fetch_assoc($students_list)): ?>
<tr>
    <td><?php echo htmlspecialchars($stu['full_name']); ?></td>
    <td><?php echo $stu['roll_no']; ?></td>
    <td><?php echo $stu['department']; ?></td>
    <td><?php echo $stu['course']; ?></td>
    <td>₹<?php echo number_format($stu['course_fee'],2); ?></td>
    <td><a href="edit_student.php?id=<?php echo $stu['id']; ?>">Edit</a></td>
    <td><a href="delete_student.php?id=<?php echo $stu['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- PAYMENT HISTORY -->
<div class="card">
<h2>Payment History</h2>
<table>
<tr>
    <th>Student Name</th>
    <th>Roll No</th>
    <th>Amount Paid (₹)</th>
    <th>Payment Year</th>
    <th>Payment Date</th>
    <th>Collected By</th>
</tr>
<?php if(mysqli_num_rows($all_payments) > 0): ?>
    <?php while($p = mysqli_fetch_assoc($all_payments)): ?>
        <tr>
            <td><?php echo htmlspecialchars($p['full_name']); ?></td>
            <td><?php echo $p['roll_no']; ?></td>
            <td><?php echo number_format($p['amount_paid'], 2); ?></td>
            <td><?php echo $p['payment_year']; ?></td>
            <td><?php echo $p['payment_date']; ?></td>
            <td><?php echo htmlspecialchars($p['collected_by']); ?></td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr><td colspan="6">No payments found.</td></tr>
<?php endif; ?>
</table>
</div>

</div>
</body>
</html>
