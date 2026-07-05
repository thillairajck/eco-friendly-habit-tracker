<?php
session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Reports - Eco Habit Tracker</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    display:flex;
    background:#f4f6f5;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#2E7D32;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin:8px 0;
    border-radius:8px;
    background:rgba(255,255,255,0.1);
}

.main{
    flex:1;
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-top:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}
</style>

</head>
<body>

<div class="sidebar">
    <h2>🌱 Eco Tracker</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="habits.php">🌿 Habits</a>
    <a href="reports.php">📊 Reports</a>
    <a href="profile.php">👤 Profile</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">

    <h1>Reports</h1>

    <div class="card">
        <h3>Weekly Progress</h3>
        <p>Habits Completed: 12</p>
    </div>

    <div class="card">
        <h3>Eco Points</h3>
        <p>Total Points Earned: 250</p>
    </div>

    <div class="card">
        <h3>Current Streak</h3>
        <p>7 Days</p>
    </div>

</div>

</body>
</html>