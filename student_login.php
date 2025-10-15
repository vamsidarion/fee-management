<?php
session_start();
include('config.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(isset($_POST['login'])){
    $user_id = trim($_POST['user_id']);      // Roll number
    $password = trim($_POST['password']);    // Roll number (initially)

    // Check login table
    $login_query = "SELECT * FROM login WHERE user_id='$user_id' AND password='$password'";
    $login_result = mysqli_query($conn, $login_query);

    if(mysqli_num_rows($login_result) == 1){
        // Fetch student info from students table
        $student_query = "SELECT * FROM students WHERE roll_no='$user_id'";
        $student_result = mysqli_query($conn, $student_query);

        if(mysqli_num_rows($student_result) == 1){
            $student = mysqli_fetch_assoc($student_result);

            // Set session variables
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['full_name'];

            // Redirect to student dashboard
            header("Location: student_dashboard.php");
            exit;
        } else {
            $error = "Student record not found!";
        }
    } else {
        $error = "Invalid user ID or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <style>
        body {font-family: Arial; background:#f3f3f3; display:flex; justify-content:center; align-items:center; height:100vh;}
        .login-box {background:white; padding:30px; border-radius:8px; box-shadow:0 0 10px #ccc; width:300px;}
        input {width:100%; padding:10px; margin:10px 0; box-sizing:border-box;}
        input[type="submit"] {background:#007bff; color:white; border:none; cursor:pointer;}
        input[type="submit"]:hover {background:#0056b3;}
        h2 {text-align:center;}
        .error {color:red; text-align:center;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>Student Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="user_id" placeholder="User ID (Roll No)" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" name="login" value="Login">
    </form>
</div>
</body>
</html>
