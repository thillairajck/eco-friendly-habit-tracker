<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

/* ===========================
   ADD HABIT + ECO POINTS + STREAK
=========================== */

if (isset($_POST['add_habit'])) {

    $habit = mysqli_real_escape_string($conn, $_POST['habit_name']);

    // Insert Habit
    mysqli_query($conn,
        "INSERT INTO habits(user_email, habit_name)
         VALUES('$email','$habit')");

    // Get current user details
    $userResult = mysqli_query($conn,
        "SELECT eco_points, streak, last_habit_date
         FROM users
         WHERE email='$email'");

    $user = mysqli_fetch_assoc($userResult);

    $today = date("Y-m-d");
    $yesterday = date("Y-m-d", strtotime("-1 day"));

    $newStreak = $user['streak'];

    if ($user['last_habit_date'] == $today) {

        // Same day → keep streak

    } elseif ($user['last_habit_date'] == $yesterday) {

        $newStreak++;

    } else {

        $newStreak = 1;

    }

    mysqli_query($conn,
        "UPDATE users
         SET eco_points = eco_points + 10,
             streak='$newStreak',
             last_habit_date='$today'
         WHERE email='$email'");

    echo "<script>
            alert('Habit Added Successfully! +10 Eco Points');
            window.location='habits.php';
          </script>";
    exit();
}

/* ===========================
   DELETE HABIT
=========================== */

if(isset($_GET['delete']))
{
    $id = (int)$_GET['delete'];

    mysqli_query($conn,
        "DELETE FROM habits
         WHERE id='$id'
         AND user_email='$email'");

    header("Location: habits.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Eco Habit Tracker</title>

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
width:240px;
height:100vh;
background:#2E7D32;
padding:20px;
position:fixed;
color:white;
}

.sidebar h2{
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:12px;
margin:8px 0;
background:rgba(255,255,255,.1);
color:white;
text-decoration:none;
border-radius:8px;
}

.sidebar a:hover{
background:rgba(255,255,255,.2);
}

.main{
margin-left:260px;
width:100%;
padding:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
margin-bottom:25px;
}

input{
width:100%;
padding:12px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
}

button{
padding:12px 20px;
margin-top:15px;
background:#2E7D32;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1B5E20;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

th{
background:#2E7D32;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

.edit-btn{
background:#1976D2;
color:white;
padding:8px 12px;
text-decoration:none;
border-radius:5px;
margin-right:5px;
}

.delete-btn{
background:#D32F2F;
color:white;
padding:8px 12px;
text-decoration:none;
border-radius:5px;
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

<div class="card">

<h2>Add Eco-Friendly Habit</h2>

<form method="POST">

<input
type="text"
name="habit_name"
placeholder="Enter Habit Name"
required>

<button
type="submit"
name="add_habit">

Add Habit

</button>

</form>

</div>

<div class="card">

<h2>My Habits</h2>

<table>

<tr>

<th>ID</th>

<th>Habit Name</th>

<th>Action</th>

</tr>
<?php

$result = mysqli_query(
    $conn,
    "SELECT * FROM habits
     WHERE user_email='$email'
     ORDER BY id DESC"
);

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['habit_name']); ?></td>

<td>

<a
href="edit_habit.php?id=<?php echo $row['id']; ?>"
class="edit-btn">

✏ Edit

</a>

<a
href="habits.php?delete=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Are you sure you want to delete this habit?');">

🗑 Delete

</a>

</td>

</tr>

<?php
    }
}
else
{
?>

<tr>

<td colspan="3">

No habits found.
Start by adding your first eco-friendly habit! 🌱

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>

</html>