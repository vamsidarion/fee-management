<?php include('includes/header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random College Fee Portal</title>
    <style>
        /* Reset & Base */
        * {margin:0; padding:0; box-sizing:border-box; font-family: 'Arial', sans-serif;}
        body {background:#f4f6f8; color:#333;}
        a {text-decoration:none; color:inherit;}
        
        /* Header */
        header {background:#004080; color:#fff; padding:20px 0; text-align:center;}
        header h1 {font-size:2.5rem; margin-bottom:10px;}
        header p {font-size:1.1rem; margin-bottom:0;}
        
        /* Hero Section */
        .hero {display:flex; flex-direction:column; align-items:center; justify-content:center; padding:100px 20px; background: linear-gradient(to right, #0059b3, #0080ff); color:#fff; text-align:center;}
        .hero h2 {font-size:2rem; margin-bottom:20px;}
        .hero p {font-size:1.2rem; margin-bottom:30px;}
        .hero .btn {background:#fff; color:#004080; padding:12px 25px; margin:5px; border-radius:5px; font-weight:bold; transition:0.3s;}
        .hero .btn:hover {background:#e6e6e6;}
        
        /* Departments Section */
        .departments {padding:60px 20px; text-align:center;}
        .departments h3 {font-size:1.8rem; margin-bottom:40px; color:#004080;}
        .dept-cards {display:flex; flex-wrap:wrap; justify-content:center; gap:20px;}
        .dept-card {background:#fff; padding:30px 20px; width:220px; border-radius:8px; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:0.3s;}
        .dept-card:hover {transform: translateY(-5px); box-shadow:0 6px 20px rgba(0,0,0,0.15);}
        .dept-card h4 {margin-bottom:10px; color:#004080;}
        
        /* Footer */
        footer {background:#004080; color:#fff; text-align:center; padding:20px 0; margin-top:50px;}
        footer p {font-size:0.9rem;}
        
        /* Responsive */
        @media(max-width:768px){
            .dept-cards {flex-direction:column; align-items:center;}
            .hero {padding:60px 20px;}
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <h1>Random College</h1>
    <p>Excellence in Education | Innovation | Opportunity</p>
</header>

<!-- Hero Section -->
<section class="hero">
    <h2>Welcome to the School Fee Management Portal</h2>
    <p>Manage your fees, view payment history, and stay updated with all transactions.</p>
    <div>
        <a href="student_login.php" class="btn">Student Login</a>
        <a href="admin_dashboard.php" class="btn">Admin Dashboard</a>
    </div>
</section>

<!-- Departments Section -->
<section class="departments">
    <h3>Our Departments</h3>
    <div class="dept-cards">
        <div class="dept-card"><h4>Computer Science</h4><p>Innovative learning and research in technology.</p></div>
        <div class="dept-card"><h4>Physics</h4><p>Explore the universe with fundamental science.</p></div>
        <div class="dept-card"><h4>Mathematics</h4><p>Strengthen analytical and problem-solving skills.</p></div>
        <div class="dept-card"><h4>Chemistry</h4><p>Learn the science behind materials and reactions.</p></div>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; <?php echo date('Y'); ?> Random College. All rights reserved.</p>
</footer>

</body>
</html>
<?php include('includes/footer.php'); ?>
