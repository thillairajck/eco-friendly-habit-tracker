<?php
session_start();
include 'db.php';

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$id = (int)$_GET['id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM habits
     WHERE id='$id'
     AND user_email='$email'"
);

$row = mysqli_fetch_assoc($result);

if(!$row)
{
    die("Habit not found.");
}

if(isset($_POST['update']))
{
    $habit = mysqli_real_escape_string(
        $conn,
        $_POST['habit_name']
    );

    mysqli_query(
        $conn,
        "UPDATE habits
         SET habit_name='$habit'
         WHERE id='$id'
         AND user_email='$email'"
    );

    header("Location: habits.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Habit</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f5;
}

.card{
    width:500px;
    margin:80px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:12px;
    margin-top:15px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    margin-top:20px;
    padding:12px 20px;
    background:#2E7D32;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
</style>

</head>
<body>

<div class="card">

<h2>Edit Habit</h2>

<form method="POST">

<input
type="text"
name="habit_name"
value="<?php echo htmlspecialchars($row['habit_name']); ?>"
required>

<button type="submit" name="update">
Update Habit
</button>

</form>

</div>

</body>
</html>