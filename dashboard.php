<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Get user details
$userQuery = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($userQuery);

$fullname = $user['fullname'];
$ecoPoints = $user['eco_points'];
$streak = $user['streak'];
$profileImage = $user['profile_image'];

// Total Habits
$totalHabitQuery = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM habits WHERE user_email='$email'");
$totalHabits = mysqli_fetch_assoc($totalHabitQuery)['total'];

// Today's Habits
$today = date("Y-m-d");

$todayHabitQuery = mysqli_query($conn,
"SELECT COUNT(*) AS todayCount
 FROM habits
 WHERE user_email='$email'
 AND DATE(created_at)='$today'");

$todayHabits = mysqli_fetch_assoc($todayHabitQuery)['todayCount'];

// Recent Habits
$recentHabits = mysqli_query($conn,
"SELECT *
 FROM habits
 WHERE user_email='$email'
 ORDER BY id DESC
 LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Dashboard | Eco-Friendly Habit Tracker</title>

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
}

body{
background:#eef5ef;
display:flex;
}

.sidebar{

width:250px;
height:100vh;
background:#1B5E20;
position:fixed;
left:0;
top:0;
padding:25px;
color:white;

}

.sidebar h2{

text-align:center;
margin-bottom:35px;

}

.sidebar a{

display:block;
padding:15px;
margin-bottom:12px;
text-decoration:none;
color:white;
border-radius:10px;
transition:.3s;

}

.sidebar a:hover{

background:#2E7D32;

}

.main{

margin-left:250px;
width:calc(100% - 250px);
padding:30px;

}

.header{

display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;

}

.user{

display:flex;
align-items:center;
gap:15px;

}

.user img{

width:60px;
height:60px;
border-radius:50%;
object-fit:cover;
border:3px solid #4CAF50;

}

.default-avatar{

width:60px;
height:60px;
border-radius:50%;
background:#4CAF50;
display:flex;
align-items:center;
justify-content:center;
font-size:28px;
color:white;

}

.cards{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;

}

.card{

background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.08);
transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

.card h3{

margin-bottom:10px;
color:#2E7D32;

}

.card h1{

font-size:32px;
color:#1B5E20;

}

.section{

margin-top:35px;
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.08);

}

table{

width:100%;
border-collapse:collapse;
margin-top:20px;

}

table th{

background:#2E7D32;
color:white;
padding:12px;

}

table td{

padding:12px;
border-bottom:1px solid #ddd;

}

.action-btn{

display:inline-block;
padding:10px 18px;
background:#2E7D32;
color:white;
text-decoration:none;
border-radius:8px;
margin-right:10px;

}

.action-btn:hover{

background:#1B5E20;

}

</style>
</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h2>🌱 Eco Tracker</h2>

    <a href="dashboard.php">
        <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="habits.php">
        <i class="fas fa-leaf"></i> Habits
    </a>

    <a href="reports.php">
        <i class="fas fa-chart-bar"></i> Reports
    </a>

    <a href="profile.php">
        <i class="fas fa-user"></i> Profile
    </a>

    <a href="logout.php">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</div>

<!-- Main Content -->

<div class="main">

<div class="header">

<div>

<h1>Dashboard</h1>

<p>Welcome back,
<b><?php echo htmlspecialchars($fullname); ?></b> 🌿</p>

</div>

<div class="user">

<?php

if(!empty($profileImage) && file_exists("uploads/".$profileImage))
{
?>

<img src="uploads/<?php echo htmlspecialchars($profileImage); ?>">

<?php
}
else
{
?>

<div class="default-avatar">
<i class="fas fa-user"></i>
</div>

<?php
}
?>

</div>

</div>

<!-- Statistics Cards -->

<div class="cards">

<div class="card">

<h3>
<i class="fas fa-star"></i>
Eco Points
</h3>

<h1>

<?php echo $ecoPoints; ?>

</h1>

</div>

<div class="card">

<h3>
🔥 Current Streak
</h3>

<h1>

<?php echo $streak; ?>

</h1>

</div>

<div class="card">

<h3>
🌿 Total Habits
</h3>

<h1>

<?php echo $totalHabits; ?>

</h1>

</div>

<div class="card">

<h3>
📅 Today's Habits
</h3>

<h1>

<?php echo $todayHabits; ?>

</h1>

</div>

</div>

<!-- Quick Actions -->

<div class="section">

<h2>⚡ Quick Actions</h2>

<br>

<a class="action-btn" href="habits.php">
➕ Add Habit
</a>

<a class="action-btn" href="reports.php">
📊 View Reports
</a>

<a class="action-btn" href="profile.php">
👤 My Profile
</a>

</div>
<!-- Recent Habits -->

<div class="section">

<h2>🌿 Recent Habits</h2>

<table>

<tr>
<th>ID</th>
<th>Habit Name</th>
<th>Date Added</th>
</tr>

<?php

if(mysqli_num_rows($recentHabits) > 0)
{
    while($row = mysqli_fetch_assoc($recentHabits))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['habit_name']); ?></td>

<td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="3" style="text-align:center;">
No habits found. Start adding eco-friendly habits! 🌱
</td>

</tr>

<?php
}
?>

</table>

</div>

<!-- Progress Summary -->

<div class="section">

<h2>📈 Progress Summary</h2>

<br>

<p><strong>👤 User:</strong> <?php echo htmlspecialchars($fullname); ?></p>

<p><strong>🌟 Eco Points:</strong> <?php echo $ecoPoints; ?></p>

<p><strong>🔥 Current Streak:</strong> <?php echo $streak; ?> Day(s)</p>

<p><strong>🌿 Total Habits:</strong> <?php echo $totalHabits; ?></p>

<p><strong>📅 Today's Habits:</strong> <?php echo $todayHabits; ?></p>

<?php

$progress = 0;

if($totalHabits > 0)
{
    $progress = min(($ecoPoints / 100) * 100, 100);
}

?>

<br>

<div style="
width:100%;
height:22px;
background:#ddd;
border-radius:20px;
overflow:hidden;">

<div style="
width:<?php echo $progress; ?>%;
height:22px;
background:#4CAF50;
text-align:center;
color:white;
font-weight:bold;">

<?php echo round($progress); ?>%

</div>

</div>

<p style="margin-top:10px;">
🎯 Goal: Reach <strong>100 Eco Points</strong> to become an <strong>Eco Champion!</strong>
</p>

</div>
<!-- Footer -->

<footer style="
margin-top:40px;
padding:20px;
text-align:center;
color:#666;
font-size:15px;
">

🌱 Eco-Friendly Habit Tracker © <?php echo date("Y"); ?><br>
Developed using <strong>PHP, MySQL, HTML, CSS & JavaScript</strong>

</footer>

</div>

<style>

/* Responsive Design */

@media (max-width:991px){

.cards{

grid-template-columns:repeat(2,1fr);

}

.sidebar{

width:200px;

}

.main{

margin-left:200px;
width:calc(100% - 200px);

}

}

@media (max-width:768px){

body{

display:block;

}

.sidebar{

position:relative;
width:100%;
height:auto;

}

.main{

margin-left:0;
width:100%;
padding:20px;

}

.cards{

grid-template-columns:1fr;

}

.header{

flex-direction:column;
align-items:flex-start;
gap:20px;

}

table{

display:block;
overflow-x:auto;

}

.action-btn{

display:block;
margin-bottom:10px;
text-align:center;

}

}

/* Hover Animation */

.card{

transition:0.3s ease;

}

.card:hover{

transform:translateY(-8px);
box-shadow:0 10px 20px rgba(0,0,0,.15);

}

.sidebar a{

transition:0.3s;

}

.sidebar a:hover{

padding-left:22px;

}

.action-btn{

transition:0.3s;

}

.action-btn:hover{

transform:scale(1.05);

}

</style>

</body>

</html>