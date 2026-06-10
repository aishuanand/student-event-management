<?php
session_start();
include 'db/connection.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['add']))
{
    $event_name = $_POST['event_name'];
    $description = $_POST['description'];
    $event_date = $_POST['event_date'];

    $sql = "INSERT INTO events(event_name,description,event_date)
            VALUES('$event_name','$description','$event_date')";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>alert('Event Added Successfully');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Event</title>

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
}

.navbar{
    background:white;
    padding:20px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.navbar a{
    text-decoration:none;
    margin:0 20px;
    color:#333;
    font-weight:bold;
}

.navbar a:hover{
    color:#667eea;
}

.container{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-top:60px;
}

.card{
    width:500px;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input,
textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#667eea;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#5a67d8;
}

</style>

</head>

<body>

<div class="navbar">

<a href="dashboard.php">🏠 Home</a>

<a href="events.php">📅 Events</a>

<a href="profile.php">👤 Profile</a>

<a href="logout.php">🚪 Logout</a>

</div>

<div class="container">

<div class="card">

<h2>➕ Add New Event</h2>

<form method="POST">

<input
type="text"
name="event_name"
placeholder="Enter Event Name"
required>

<textarea
name="description"
placeholder="Enter Event Description"
rows="5"
required></textarea>

<input
type="date"
name="event_date"
required>

<button type="submit" name="add">
Add Event
</button>

</form>

</div>

</div>

</body>
</html>