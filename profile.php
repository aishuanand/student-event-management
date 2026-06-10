<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];

    $update = "UPDATE users
               SET name='$name', email='$email'
               WHERE id='$id'";

    mysqli_query($conn,$update);

    $_SESSION['name'] = $name;

    echo "<script>alert('Profile Updated Successfully');</script>";
}

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:500px;
    background:white;
    padding:40px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h1{
    text-align:center;
    margin-bottom:30px;
    color:#333;
}

label{
    display:block;
    margin-top:15px;
    margin-bottom:5px;
    font-weight:600;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:15px;
}

.update-btn{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:8px;
    background:#667eea;
    color:white;
    font-size:16px;
    cursor:pointer;
}

.update-btn:hover{
    background:#5a67d8;
}

.dashboard-btn{
    display:block;
    width:100%;
    text-align:center;
    margin-top:15px;
    padding:12px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-size:16px;
}

.dashboard-btn:hover{
    background:#218838;
}

</style>
</head>

<body>

<div class="card">

<h1>👤 My Profile</h1>

<form method="POST">

<label>Name</label>

<input
type="text"
name="name"
value="<?php echo $user['name']; ?>"
required>

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo $user['email']; ?>"
required>

<button type="submit" name="update" class="update-btn">
Update Profile
</button>

</form>

<a href="dashboard.php" class="dashboard-btn">
⬅ Back to Dashboard
</a>

</div>

</body>
</html>