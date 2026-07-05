<?php
session_start();
include 'db.php';

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Update Profile
if(isset($_POST['update_profile']))
{
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Keep existing image by default
    $profile_image = $user['profile_image'];

    // Upload new image if selected
    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0)
    {
        $filename = time() . "_" . basename($_FILES['profile_image']['name']);

        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            "uploads/" . $filename
        );

        $profile_image = $filename;
    }

    mysqli_query(
        $conn,
        "UPDATE users
         SET fullname='$fullname',
             phone='$phone',
             profile_image='$profile_image'
         WHERE email='$email'"
    );

    echo "<script>
            alert('Profile Updated Successfully');
            window.location='profile.php';
          </script>";
}

// Fetch User Details
$result = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE email='$email'"
);

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Profile - Eco Habit Tracker</title>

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
padding:20px;
color:white;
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

.sidebar a:hover{
background:rgba(255,255,255,0.2);
}

.main{
flex:1;
padding:30px;
}

.card{
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
max-width:700px;
}

label{
display:block;
margin-top:15px;
font-weight:bold;
}

input{
width:100%;
padding:12px;
margin-top:6px;
border:1px solid #ccc;
border-radius:6px;
}

button{
margin-top:25px;
padding:12px 20px;
background:#2E7D32;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#1B5E20;
}

.profile-icon{
width:120px;
height:120px;
border-radius:50%;
background:#C8E6C9;
display:flex;
align-items:center;
justify-content:center;
font-size:60px;
margin:auto;
margin-bottom:20px;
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

<div style="text-align:center; margin-bottom:20px;">

<?php
if(!empty($user['profile_image']) && file_exists("uploads/".$user['profile_image']))
{
?>
    <img src="uploads/<?php echo htmlspecialchars($user['profile_image']); ?>"
         alt="Profile Picture"
         width="120"
         height="120"
         style="border-radius:50%; object-fit:cover; border:4px solid #2E7D32;">
<?php
}
else
{
?>
    <div class="profile-icon">👤</div>
<?php
}
?>

</div>

<h2 style="text-align:center;margin-bottom:20px;">
My Profile
</h2>

<form method="POST" enctype="multipart/form-data">
<label>Full Name</label>

<input
type="text"
name="fullname"
value="<?php echo htmlspecialchars($user['fullname']); ?>"
required>

<label>Email</label>

<input
type="email"
value="<?php echo htmlspecialchars($user['email']); ?>"
readonly>

<label>Phone Number</label>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user['phone']); ?>">

<label>Profile Picture</label>

<input
type="file"
name="profile_image"
accept="image/*">

<button
type="submit"
name="update_profile">

Update Profile

</button>

</form>

</div>

</div>

</body>
</html>