<?php
include('config.php');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));
}

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $department = $_POST['department'];
    $roll_no = $_POST['roll_no'];
    $course = $_POST['course'];
    $course_fee = $_POST['course_fee'];

    mysqli_query($conn, "UPDATE students SET full_name='$full_name', department='$department', roll_no='$roll_no', course='$course', course_fee='$course_fee' WHERE id='$id'");
    header("Location: admin_dashboard.php");
    exit;
}
?>
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
    Full Name: <input type="text" name="full_name" value="<?php echo $student['full_name']; ?>"><br>
    Department: <input type="text" name="department" value="<?php echo $student['department']; ?>"><br>
    Roll No: <input type="text" name="roll_no" value="<?php echo $student['roll_no']; ?>"><br>
    Course: <input type="text" name="course" value="<?php echo $student['course']; ?>"><br>
    Course Fee: <input type="number" step="0.01" name="course_fee" value="<?php echo $student['course_fee']; ?>"><br>
    <input type="submit" name="update" value="Update Student">
</form>
